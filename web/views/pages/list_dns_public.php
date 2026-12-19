<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<?php if ($read_only !== true) { ?>
				<a href="/add/dns/" class="button button-secondary js-button-create">
					<i class="bi bi-plus-circle icon-green"></i><?= tohtml( "Añadir Dominio DNS") ?>
				</a>
			<?php } ?>
		</div>
		<div class="toolbar-right">
			<div class="toolbar-search">
				<form action="/search/" method="get">
					<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>" />
					<input type="search" class="form-control js-search-input" name="q" value="<?= tohtml($_POST['q'] ?? '') ?>" title="<?= tohtml( "Buscar") ?>">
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

	<div class="form-container">
		<h1 class="u-mb20"><?= tohtml( "Ver clave pública DNSSEC") ?></h1>
		<div class="u-mb10">
			<label class="form-label"><?= tohtml( "Registro DNSKEY") ?></label>
			<input type="text" class="form-control" value="<?= tohtml($data[$domain]["RECORD"]) ?>" readonly>
		</div>
		<div class="u-mb10">
			<label class="form-label"><?= tohtml( "Registro DS") ?></label>
			<input type="text" class="form-control" value="<?= tohtml($data[$domain]["DS"]) ?>" readonly>
		</div>
		<div class="u-mb10">
			<label class="form-label"><?= tohtml( "Clave Pública") ?></label>
			<input type="text" class="form-control" value="<?= tohtml($data[$domain]["KEY"]) ?>" readonly>
		</div>
		<div class="u-mb10">
			<label class="form-label"><?= tohtml( "Tipo de Clave / Bandera") ?></label>
			<input type="text" class="form-control" value="<?= tohtml($flag) ?>" readonly>
		</div>
		<div class="u-mb10">
			<label class="form-label"><?= tohtml( "Etiqueta") ?></label>
			<input type="text" class="form-control" value="<?= tohtml($data[$domain]["KEYTAG"]) ?>" readonly>
		</div>
		<div class="u-mb10">
			<label class="form-label"><?= tohtml( "Bandera") ?></label>
			<input type="text" class="form-control" value="<?= tohtml($data[$domain]["FLAG"]) ?>" readonly>
		</div>
		<div class="u-mb10">
			<label class="form-label"><?= tohtml( "Algoritmo") ?></label>
			<input type="text" class="form-control" value="<?= tohtml($algorithm) ?>" readonly>
		</div>
	</div>

</div>
