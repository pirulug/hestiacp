		</main>
		<?php require $_SERVER["HESTIA"] . "/web/views/includes/app-footer.php"; ?>
	</div> <?php // Closes `<div class="app">` in header.php ?>
<?php if (
	$_SESSION["userContext"] === "admin" &&
	$_SESSION["POLICY_SYSTEM_HIDE_SERVICES"] !== "yes" &&
	$_SESSION["UPDATE_AVAILABLE"] === "yes"
) {
?>
	<p x-data="{ open: true }" x-cloak x-show="open" class="updates-banner">
		<span class="u-text-bold">Hay actualizaciones disponibles.</span> Puedes actualizar PirulugCP desde
		<a href="/list/updates/">Actualizaciones</a> o desde la terminal del servidor.
		(<button type="button" class="u-text-bold" x-on:click="open = false">
			Ocultar
		</button>)
	</p>
<?php } ?>
	<div class="spinner-overlay js-spinner">
		<i class="bi bi-arrow-repeat bi-spin"></i>
	</div>

	<?php require $_SERVER["HESTIA"] . "/web/views/includes/jump-to-top-link.php"; ?>

	<?php if ($_SESSION["DEBUG_MODE"] == "true") {
		require $_SERVER["HESTIA"] . "/web/views/pages/server/debug_panel.php";
	} ?>

</body>
</html>
