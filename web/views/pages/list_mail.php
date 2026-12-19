<?php
	$search_query = $_GET['q'] ?? '';
	if (!is_scalar($search_query)) {
		http_response_code(400);
		echo tohtml(sprintf("Solicitud incorrecta: el parámetro q debe ser escalar, tiene %s.", gettype($search_query)));
		return;
	}
	$search_query = (string) $search_query;
?>
<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<?php if ($read_only !== true) { ?>
				<a href="/add/mail/" class="button button-secondary js-button-create">
					<i class="bi bi-plus-circle icon-green"></i><?= tohtml( "Añadir Dominio de Correo") ?>
				</a>
			<?php } ?>
		</div>
		<div class="toolbar-right">
			<div class="toolbar-sorting">
				<button class="toolbar-sorting-toggle js-toggle-sorting-menu" type="button" title="<?= tohtml( "Ordenar elementos") ?>">
					<?= tohtml( "Ordenar por") ?>:
					<span class="u-text-bold">
						<?php if ($_SESSION['userSortOrder'] === 'name') { $label = 'Nombre'; } else { $label = 'Fecha'; } ?>
						<?= tohtml($label) ?> <i class="bi bi-sort-alpha-down"></i>
					</span>
				</button>
				<ul class="toolbar-sorting-menu js-sorting-menu u-hidden">
					<li data-entity="sort-accounts" data-sort-as-int="1">
						<span class="name"><?= tohtml( "Cuentas") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-date" data-sort-as-int="1">
						<span class="name <?php if ($_SESSION['userSortOrder'] === 'date') { echo 'active'; } ?>"><?= tohtml( "Fecha") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-disk" data-sort-as-int="1">
						<span class="name"><?= tohtml( "Disco") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
					<li data-entity="sort-name">
						<span class="name <?php if ($_SESSION['userSortOrder'] === 'name') { echo 'active'; } ?>"><?= tohtml( "Nombre") ?> <i class="bi bi-sort-alpha-down"></i></span><span class="up"><i class="bi bi-sort-alpha-up"></i></span>
					</li>
				</ul>
				<?php if ($read_only !== true) { ?>
					<form x-data x-bind="BulkEdit" action="/bulk/mail/" method="post">
						<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
						<select class="form-select" name="action">
							<option value=""><?= tohtml( "Aplicar a lo seleccionado") ?></option>
							<?php if ($_SESSION["userContext"] === "admin") { ?>
								<option value="rebuild"><?= tohtml( "Reconstruir Todo") ?></option>
							<?php } ?>
							<option value="suspend"><?= tohtml( "Suspender") ?></option>
							<option value="unsuspend"><?= tohtml( "Quitar suspensión") ?></option>
							<option value="delete"><?= tohtml( "Borrar") ?></option>
						</select>
						<button type="submit" class="toolbar-input-submit" title="<?= tohtml( "Aplicar a lo seleccionado") ?>">
							<i class="bi bi-arrow-right"></i>
						</button>
					</form>
				<?php } ?>
			</div>
				<div class="toolbar-search">
					<form action="/search/" method="get">
						<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
						<input type="search" class="form-control js-search-input" name="q" value="<?= tohtml($search_query) ?>" title="<?= tohtml( "Buscar") ?>">
						<button type="submit" class="toolbar-input-submit" title="<?= tohtml( "Buscar") ?>">
							<i class="bi bi-search"></i>
						</button>
					</form>
			</div>
		</div>
	</div>
</div>
<!-- End toolbar -->

<div class="container">

	<h1 class="u-text-center u-hide-desktop u-mt20 u-pr30 u-mb20 u-pl30"><?= tohtml( "Dominios de Correo") ?></h1>

	<div class="units-table js-units-container">
		<div class="units-table-header">
			<div class="units-table-cell">
				<input type="checkbox" class="js-toggle-all-checkbox" title="<?= tohtml( "Seleccionar todo") ?>" <?= tohtml($display_mode) ?>>
			</div>
			<div class="units-table-cell"><?= tohtml( "Nombre") ?></div>
			<div class="units-table-cell"></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Cuentas") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Disco") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Antivirus") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "Filtro de Spam") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "DKIM") ?></div>
			<div class="units-table-cell u-text-center"><?= tohtml( "SSL") ?></div>
		</div>

		<!-- Begin mail domain list item loop -->
		<?php
			list($http_host, $port) = explode(':', $_SERVER["HTTP_HOST"].":");
			$webmail = "webmail";
			if (!empty($_SESSION['WEBMAIL_ALIAS'])) $webmail = $_SESSION['WEBMAIL_ALIAS'];
			foreach ($data as $key => $value) {
				++$i;
				if ($data[$key]['SUSPENDED'] == 'yes') {
					$status = 'suspended';
					$spnd_action = 'unsuspend';
					$spnd_action_title = 'Quitar suspensión';
					$spnd_icon = 'bi-play-fill';
					$spnd_icon_class = 'icon-green';
					$spnd_confirmation = '¿Estás seguro de quitar la suspensión del dominio %s?';
					if ($data[$key]['ANTIVIRUS'] == 'no') {
						$antivirus_icon = 'bi-x-circle';
						$antivirus_title = 'Desactivado';
					} else {
						$antivirus_icon = 'bi-check-circle';
						$antivirus_title = 'Activado';
					}
					if ($data[$key]['ANTISPAM'] == 'no') {
						$antispam_icon = 'bi-x-circle';
						$antispam_title = 'Desactivado';
					} else {
						$antispam_icon = 'bi-check-circle';
						$antispam_title = 'Activado';
					}
					if ($data[$key]['DKIM'] == 'no') {
						$dkim_icon = 'bi-x-circle';
						$dkim_title = 'Desactivado';
					} else {
						$dkim_icon = 'bi-check-circle';
						$dkim_title = 'Activado';
					}
					if ($data[$key]['SSL'] == 'no') {
						$ssl_icon = 'bi-x-circle';
						$ssl_title = 'Desactivado';
					} else {
						$ssl_icon = 'bi-check-circle';
						$ssl_title = 'Activado';
					}
				} else {
					$status = 'active';
					$spnd_action = 'suspend';
					$spnd_action_title = 'Suspender';
					$spnd_icon = 'bi-pause-fill';
					$spnd_icon_class = 'icon-yellow';
					$spnd_confirmation = '¿Estás seguro de suspender el dominio %s?';
					if ($data[$key]['ANTIVIRUS'] == 'no') {
						$antivirus_icon = 'bi-x-circle icon-red';
						$antivirus_title = 'Desactivado';
					} else {
						$antivirus_icon = 'bi-check-circle icon-green';
						$antivirus_title = 'Activado';
					}
					if ($data[$key]['ANTISPAM'] == 'no') {
						$antispam_icon = 'bi-x-circle icon-red';
						$antispam_title = 'Desactivado';
					} else {
						$antispam_icon = 'bi-check-circle icon-green';
						$antispam_title = 'Activado';
					}
					if ($data[$key]['DKIM'] == 'no') {
						$dkim_icon = 'bi-x-circle icon-red';
						$dkim_title = 'Desactivado';
					} else {
						$dkim_icon = 'bi-check-circle icon-green';
						$dkim_title = 'Activado';
					}
					if ($data[$key]['SSL'] == 'no') {
						$ssl_icon = 'bi-x-circle icon-red';
						$ssl_title = 'Desactivado';
					} else {
						$ssl_icon = 'bi-check-circle icon-green';
						$ssl_title = 'Activado';
					}
				}
				if (empty($data[$key]['CATCHALL'])) {
					$data[$key]['CATCHALL'] = '/dev/null';
				}
			?>
			<div class="units-table-row <?php if ($status == 'suspended') echo 'disabled'; ?> js-unit"
				data-sort-date="<?= tohtml(strtotime($data[$key]['DATE'].' '.$data[$key]['TIME'])) ?>"
				data-sort-name="<?= tohtml($key) ?>"
				data-sort-disk="<?= tohtml($data[$key]["U_DISK"]) ?>"
				data-sort-accounts="<?= tohtml($data[$key]["ACCOUNTS"]) ?>">
				<div class="units-table-cell">
					<div>
						<input id="check<?= tohtml($i) ?>" class="js-unit-checkbox" type="checkbox" title="<?= tohtml( "Seleccionar") ?>" name="domain[]" value="<?= tohtml($key) ?>" <?= tohtml($display_mode) ?>>
						<label for="check<?= tohtml($i) ?>" class="u-hide-desktop"><?= tohtml( "Seleccionar") ?></label>
					</div>
				</div>
				<div class="units-table-cell units-table-heading-cell u-text-bold">
					<span class="u-hide-desktop"><?= tohtml( "Nombre") ?>:</span>
					<a href="?<?= tohtml(http_build_query(["domain" => $key, "token" => $_SESSION["token"]])) ?>" title="<?= tohtml( "Cuentas de Correo") ?>: <?= tohtml($key) ?>">
						<?= tohtml($key) ?>
					</a>
				</div>
				<div class="units-table-cell">
					<ul class="units-table-row-actions">
						<?php if ($read_only === true) { ?>
							<li class="units-table-row-action shortcut-l" data-key-action="href">
								<a
									class="units-table-row-action-link"
									href="?<?= tohtml(http_build_query(["domain" => $key, "token" => $_SESSION["token"]])) ?>"
									title="<?= tohtml( "Cuentas de Correo") ?>"
								>
									<i class="bi bi-people icon-blue"></i>
									<span class="u-hide-desktop"><?= tohtml( "Cuentas de Correo") ?></span>
								</a>
							</li>
							<li class="units-table-row-action shortcut-l" data-key-action="href">
								<a
									class="units-table-row-action-link"
									href="?<?= tohtml(http_build_query(["domain" => $key, "dns" => '1', "token" => $_SESSION["token"]])) ?>"
									title="<?= tohtml( "Registros DNS") ?>"
								>
									<i class="bi bi-journal-bookmark icon-blue"></i>
									<span class="u-hide-desktop"><?= tohtml( "Registros DNS") ?></span>
								</a>
							</li>
							<?php if ($data[$key]["SUSPENDED"] == "no") { ?>
									<li class="units-table-row-action" data-key-action="href">
										<a
											class="units-table-row-action-link"
											href="https://<?= tohtml($webmail) ?>.<?= tohtml($key) ?>/"
											target="_blank"
											title="<?= tohtml( "Abrir Webmail") ?>"
										>
										<i class="bi bi-send icon-lightblue"></i>
										<span class="u-hide-desktop"><?= tohtml( "Abrir Webmail") ?></span>
									</a>
								</li>
							<?php } ?>
						<?php } else { ?>
							<?php if ($data[$key]["SUSPENDED"] == "no") { ?>
								<li class="units-table-row-action shortcut-n" data-key-action="href">
									<a
										class="units-table-row-action-link"
										href="/add/mail/?<?= tohtml(http_build_query(["domain" => $key, "token" => $_SESSION["token"]])) ?>"
										title="<?= tohtml( "Añadir Cuenta de Correo") ?>"
									>
										<i class="bi bi-plus-circle icon-green"></i>
										<span class="u-hide-desktop"><?= tohtml( "Añadir Cuenta de Correo") ?></span>
									</a>
								</li>
								<?php if ($_SESSION["WEBMAIL_SYSTEM"]) { ?>
									<?php if (!empty($data[$key]["WEBMAIL"])) { ?>
											<li class="units-table-row-action" data-key-action="href">
												<a
													class="units-table-row-action-link"
													href="https://<?= tohtml($webmail) ?>.<?= tohtml($key) ?>/"
													target="_blank"
													title="<?= tohtml( "Abrir Webmail") ?>"
												>
												<i class="bi bi-send icon-lightblue"></i>
												<span class="u-hide-desktop"><?= tohtml( "Abrir Webmail") ?></span>
											</a>
										</li>
									<?php } ?>
								<?php } ?>
								<li class="units-table-row-action shortcut-enter" data-key-action="href">
									<a
										class="units-table-row-action-link"
										href="/edit/mail/?<?= tohtml(http_build_query(["domain" => $key, "token" => $_SESSION["token"]])) ?>"
										title="<?= tohtml( "Editar Dominio de Correo") ?>"
									>
										<i class="bi bi-pencil icon-orange"></i>
										<span class="u-hide-desktop"><?= tohtml( "Editar Dominio de Correo") ?></span>
									</a>
								</li>
							<?php } ?>
							<li class="units-table-row-action shortcut-l" data-key-action="href">
								<a
									class="units-table-row-action-link"
									href="?<?= tohtml(http_build_query(["domain" => $key, "dns" => '1', "token" => $_SESSION["token"]])) ?>"
									title="<?= tohtml( "Registros DNS") ?>"
								>
									<i class="bi bi-journal-bookmark icon-blue"></i>
									<span class="u-hide-desktop"><?= tohtml( "Registros DNS") ?></span>
								</a>
							</li>
							<li class="units-table-row-action shortcut-s" data-key-action="js">
								<a
									class="units-table-row-action-link data-controls js-confirm-action"
									href="/<?= tohtml($spnd_action) ?>/mail/?<?= tohtml(http_build_query(["domain" => $key, "token" => $_SESSION["token"]])) ?>"
									title="<?= tohtml($spnd_action_title) ?>"
									data-confirm-title="<?= tohtml($spnd_action_title) ?>"
									data-confirm-message="<?= tohtml(sprintf($spnd_confirmation, $key)) ?>"
								>
									<i class="bi <?= tohtml($spnd_icon) ?> <?= tohtml($spnd_icon_class) ?>"></i>
									<span class="u-hide-desktop"><?= tohtml($spnd_action_title) ?></span>
								</a>
							</li>
							<li class="units-table-row-action shortcut-delete" data-key-action="js">
								<a
									class="units-table-row-action-link data-controls js-confirm-action"
									href="/delete/mail/?<?= tohtml(http_build_query(["domain" => $key, "token" => $_SESSION["token"]])) ?>"
									title="<?= tohtml( "Borrar") ?>"
									data-confirm-title="<?= tohtml( "Borrar") ?>"
									data-confirm-message="<?= tohtml(sprintf("¿Estás seguro de borrar el dominio %s?", $key)) ?>"
								>
									<i class="bi bi-trash3 icon-red"></i>
									<span class="u-hide-desktop"><?= tohtml( "Borrar") ?></span>
								</a>
							</li>
						<?php } ?>
					</ul>
				</div>
					<div class="units-table-cell u-text-center-desktop">
						<span class="u-hide-desktop u-text-bold"><?= tohtml( "Cuentas") ?>:</span>
						<?php
							if ($data[$key]['ACCOUNTS']) {
								$mail_accounts = $data[$key]['ACCOUNTS'];
							} else {
								$mail_accounts = '0';
							}
						?>
					<?= tohtml($mail_accounts) ?>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Disco") ?>:</span>
					<span class="u-text-bold">
						<?= tohtml(humanize_usage_size($data[$key]["U_DISK"])) ?>
					</span>
					<span class="u-text-small">
						<?= tohtml(humanize_usage_measure($data[$key]["U_DISK"])) ?>
					</span>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Antivirus") ?>:</span>
					<i class="bi <?= tohtml($antivirus_icon) ?>" title="<?= tohtml($antivirus_title) ?>"></i>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "Filtro de Spam") ?>:</span>
					<i class="bi <?= tohtml($antispam_icon) ?>" title="<?= tohtml($antispam_title) ?>"></i>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "DKIM") ?>:</span>
					<i class="bi <?= tohtml($dkim_icon) ?>" title="<?= tohtml($dkim_title) ?>"></i>
				</div>
				<div class="units-table-cell u-text-center-desktop">
					<span class="u-hide-desktop u-text-bold"><?= tohtml( "SSL") ?>:</span>
					<i class="bi <?= tohtml($ssl_icon) ?>" title="<?= tohtml($ssl_title) ?>"></i>
				</div>
			</div>
		<?php } ?>
	</div>

	<div class="units-table-footer">
		<p>
			<?php printf(((($i) == 1) ? "%d dominio de correo" : "%d dominios de correo"), $i); ?>
		</p>
	</div>

</div>
