<?php
declare(strict_types=1);

namespace Hestia\Controllers;

use Hestia\Http\Request;
use Hestia\Http\Response;

class CronController extends BaseController
{
	public function index(Request $request): Response
	{
		$ctx = $this->resolveUserContext($request);
		$res = $this->cmd->json("v-list-cron-jobs", [$ctx["user_plain"], "json"]);

		return $this->render($ctx["user_arg"], "CRON", "list_cron", [
			"data" => $this->sortData($res["data"]),
		], true);
	}

	public function files(Request $request): Response
	{
		$ctx = $this->resolveUserContext($request);
		$userPlain = $ctx["user_plain"];
		session_write_close();

		if ($userPlain === "" || !preg_match("/^[a-zA-Z0-9_-]+$/", $userPlain)) {
			return $this->json([
				"status" => "error",
				"message" => "Usuario invalido.",
			], 400);
		}

		$homePath = "/home/" . $userPlain;
		$rawPath = trim((string) $request->query("path", ""));
		if ($rawPath === "") {
			$targetPath = $homePath;
		} else {
			if (str_contains($rawPath, "\0")) {
				return $this->json([
					"status" => "error",
					"message" => "Ruta invalida.",
				], 400);
			}

			$normalized = str_replace("\\", "/", $rawPath);
			$normalized = (string) preg_replace("#/+#", "/", $normalized);
			$normalized = rtrim($normalized, "/");
			if ($normalized === "") {
				$normalized = $homePath;
			}

			$segments = explode("/", ltrim($normalized, "/"));
			foreach ($segments as $seg) {
				if ($seg === "." || $seg === "..") {
					return $this->json([
						"status" => "error",
						"message" => "Ruta no permitida.",
					], 400);
				}
			}

			if ($normalized !== $homePath && !str_starts_with($normalized, $homePath . "/")) {
				return $this->json([
					"status" => "error",
					"message" => "La ruta debe estar dentro del directorio personal del usuario.",
				], 403);
			}

			$targetPath = $normalized;
		}

		$res = $this->cmd->run("v-list-fs-directory", [$userPlain, $targetPath]);
		if ($res["code"] !== 0) {
			$errMsg = trim($res["raw"]);
			return $this->json([
				"status" => "error",
				"message" => $errMsg !== "" ? $errMsg : "No se pudo leer el directorio solicitado.",
			], 400);
		}

		$items = [];
		foreach ($res["output"] as $line) {
			if ($line === "") {
				continue;
			}
			$parts = explode("|", $line, 8);
			if (count($parts) < 8) {
				continue;
			}
			[$typeCode, , $date, $time, , , $size, $name] = $parts;
			$name = trim($name);
			if ($name === "" || $name === "." || $name === "..") {
				continue;
			}

			$isDir = $typeCode === "d";
			$itemPath = $targetPath . "/" . $name;
			$ext = $isDir ? "" : strtolower((string) pathinfo($name, PATHINFO_EXTENSION));

			$items[] = [
				"name" => $name,
				"path" => $itemPath,
				"type" => $isDir ? "dir" : ($typeCode === "l" ? "link" : "file"),
				"size" => is_numeric($size) ? (int) $size : 0,
				"modified" => trim($date . " " . $time),
				"ext" => $ext,
			];
		}

		usort($items, static function (array $a, array $b): int {
			$aDir = $a["type"] === "dir" ? 0 : 1;
			$bDir = $b["type"] === "dir" ? 0 : 1;
			if ($aDir !== $bDir) {
				return $aDir <=> $bDir;
			}
			return strcasecmp((string) $a["name"], (string) $b["name"]);
		});

		$parentPath = "";
		if ($targetPath !== $homePath) {
			$parent = dirname($targetPath);
			if ($parent === $homePath || str_starts_with($parent, $homePath . "/")) {
				$parentPath = $parent;
			}
		}

		return $this->json([
			"status" => "success",
			"home_path" => $homePath,
			"current_path" => $targetPath,
			"parent_path" => $parentPath,
			"items" => $items,
		]);
	}
}
