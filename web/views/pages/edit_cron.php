<!-- Begin toolbar -->
<div class="toolbar">
	<div class="toolbar-inner">
		<div class="toolbar-buttons">
			<a class="button button-secondary button-back js-button-back" href="/list/cron/">
				<i class="bi bi-arrow-left icon-blue"></i><?= tohtml( "Atrás") ?>
			</a>
		</div>
		<div class="toolbar-buttons">
			<button type="submit" class="button" form="main-form">
				<i class="bi bi-floppy icon-purple"></i><?= tohtml( "Guardar") ?>
			</button>
		</div>
	</div>
</div>
<!-- End toolbar -->

<div class="container">

	<form id="main-form" name="v_edit_cron" method="post" class="<?= tohtml($v_status) ?>">
		<input type="hidden" name="token" value="<?= tohtml($_SESSION["token"]) ?>">
		<input type="hidden" name="save" value="save">

		<div class="form-container form-container-wide">
			<div class="u-side-by-side-tablet u-mb20">
				<h1><?= tohtml( "Editar Trabajo Cron") ?></h1>
				<p>
					<?= tohtml( "Hora del sistema") ?>:
					<time datetime="<?= tohtml(date("c", $current_timestamp)) ?>" class="u-text-bold">
						<?= tohtml(date("d M Y, H:i", $current_timestamp)) ?>
					</time>
				</p>
			</div>
			<?php show_alert_message($_SESSION); ?>
			<div class="u-mb20">
				<label for="v_cmd" class="form-label"><?= tohtml( "Comando") ?></label>
				<input type="text" class="form-control" name="v_cmd" id="v_cmd" value="<?= tohtml($v_cmd) ?>">
			</div>
			<div class="sidebar-left-grid">
				<div class="sidebar-left-grid-sidebar">
					<div class="u-mb10">
						<label for="v_min" class="form-label"><?= tohtml( "Minuto") ?></label>
						<input type="text" class="form-control" name="v_min" id="v_min" value="<?= tohtml(trim($v_min, "'")) ?>">
					</div>
					<div class="u-mb10">
						<label for="v_hour" class="form-label"><?= tohtml( "Hora") ?></label>
						<input type="text" class="form-control" name="v_hour" id="v_hour" value="<?= tohtml(trim($v_hour, "'")) ?>">
					</div>
					<div class="u-mb10">
						<label for="v_day" class="form-label"><?= tohtml( "Día") ?></label>
						<input type="text" class="form-control" name="v_day" id="v_day" value="<?= tohtml(trim($v_day, "'")) ?>">
					</div>
					<div class="u-mb10">
						<label for="v_month" class="form-label"><?= tohtml( "Mes") ?></label>
						<input type="text" class="form-control" name="v_month" id="v_month" value="<?= tohtml(trim($v_month, "'")) ?>">
					</div>
					<div class="u-mb10">
						<label for="v_wday" class="form-label"><?= tohtml( "Día de la semana") ?></label>
						<input type="text" class="form-control" name="v_wday" id="v_wday" value="<?= tohtml(trim($v_wday, "'")) ?>">
					</div>
				</div>
				<div class="sidebar-left-grid-content">
					<div class="tabs cron-tabs js-tabs">
						<div class="tabs-items" role="tablist">
							<button type="button" class="tabs-item" id="tab-one" role="tab" tabindex="0" aria-selected="true"><?= tohtml( "Minutos") ?></button>
							<button type="button" class="tabs-item" id="tab-two" role="tab" tabindex="-1"><?= tohtml( "Cada hora") ?></button>
							<button type="button" class="tabs-item" id="tab-three" role="tab" tabindex="-1"><?= tohtml( "Diariamente") ?></button>
							<button type="button" class="tabs-item" id="tab-four" role="tab" tabindex="-1"><?= tohtml( "Semanalmente") ?></button>
							<button type="button" class="tabs-item" id="tab-five" role="tab" tabindex="-1"><?= tohtml( "Mensualmente") ?></button>
						</div>
						<div class="tabs-panel" role="tabpanel" aria-labelledby="tab-one" tabindex="0">
							<fieldset>
								<input type="hidden" name="h_hour" value="*" form="">
								<input type="hidden" name="h_day" value="*" form="">
								<input type="hidden" name="h_month" value="*" form="">
								<input type="hidden" name="h_wday" value="*" form="">
								<div class="u-mt10 u-mb20">
									<label for="h_min_1" class="form-label first"><?= tohtml( "Ejecutar Comando") ?>:</label>
									<select class="form-select" name="h_min" id="h_min_1" form="">
										<option value="*" selected="selected"><?= tohtml( "Cada minuto") ?></option>
										<option value="*/2"><?= tohtml(sprintf("Cada %s minutos", 2)) ?></option>
										<option value="*/5"><?= tohtml(sprintf("Cada %s minutos", 5)) ?></option>
										<option value="*/10"><?= tohtml(sprintf("Cada %s minutos", 10)) ?></option>
										<option value="*/15"><?= tohtml(sprintf("Cada %s minutos", 15)) ?></option>
										<option value="*/30"><?= tohtml(sprintf("Cada %s minutos", 30)) ?></option>
									</select>
								</div>
								<div class="u-pt10">
									<button type="button" class="button button-secondary js-generate-cron">
										<?= tohtml( "Generar") ?>
									</button>
								</div>
							</fieldset>
						</div>
						<div class="tabs-panel" role="tabpanel" aria-labelledby="tab-two" tabindex="0" hidden>
							<fieldset>
								<input type="hidden" name="h_day" value="*" form="">
								<input type="hidden" name="h_month" value="*" form="">
								<input type="hidden" name="h_wday" value="*" form="">
								<div class="u-mt10 u-mb10">
									<label for="h_hour_2" class="form-label first"><?= tohtml( "Ejecutar Comando") ?>:</label>
									<select class="form-select" name="h_hour" id="h_hour_2" form="">
										<option value="*" selected="selected"><?= tohtml( "Cada hora") ?></option>
										<option value="*/2"><?= tohtml(sprintf("Cada %s horas", 2)) ?></option>
										<option value="*/6"><?= tohtml(sprintf("Cada %s horas", 6)) ?></option>
										<option value="*/12"><?= tohtml(sprintf("Cada %s horas", 12)) ?></option>
									</select>
								</div>
								<div class="u-mb20">
									<label for="h_min_2" class="form-label first"><?= tohtml( "Minuto") ?>:</label>
									<select class="form-select" name="h_min" id="h_min_2" style="width:70px;" form="">
										<option value="0" selected="selected">00</option>
										<option value="15">15</option>
										<option value="30">30</option>
										<option value="45">45</option>
									</select>
								</div>
								<div class="u-pt10">
									<button type="button" class="button button-secondary js-generate-cron">
										<?= tohtml( "Generar") ?>
									</button>
								</div>
							</fieldset>
						</div>
						<div class="tabs-panel" role="tabpanel" aria-labelledby="tab-three" tabindex="0" hidden>
							<fieldset>
								<input type="hidden" name="h_month" value="*" form="">
								<input type="hidden" name="h_wday" value="*" form="">
								<div class="u-mt10 u-mb10">
									<label for="h_day_3" class="form-label first"><?= tohtml( "Ejecutar Comando") ?>:</label>
									<select class="form-select" name="h_day" id="h_day_3" form="">
										<option value="*" selected="selected"><?= tohtml( "Cada día") ?></option>
										<option value="1-31/2"><?= tohtml( "Cada día impar") ?></option>
										<option value="*/2"><?= tohtml( "Cada día par") ?></option>
										<option value="*/3"><?= tohtml(sprintf("Cada %s días", 2)) ?></option>
										<option value="*/5"><?= tohtml(sprintf("Cada %s días", 5)) ?></option>
										<option value="*/10"><?= tohtml(sprintf("Cada %s días", 10)) ?></option>
										<option value="*/15"><?= tohtml(sprintf("Cada %s días", 15)) ?></option>
									</select>
								</div>
								<div class="u-mb20">
									<label for="h_hour_3" class="form-label first"><?= tohtml( "Hora") ?>:</label>
									<select class="form-select" name="h_hour" id="h_hour_3" style="width:70px;" form="">
										<option value="0">00</option>
										<option value="1">01</option>
										<option value="2">02</option>
										<option value="3">03</option>
										<option value="4">04</option>
										<option value="5">05</option>
										<option value="6">06</option>
										<option value="7">07</option>
										<option value="8">08</option>
										<option value="9">09</option>
										<option value="10">10</option>
										<option value="11">11</option>
										<option value="12" selected="selected">12</option>
										<option value="13">13</option>
										<option value="14">14</option>
										<option value="15">15</option>
										<option value="16">16</option>
										<option value="17">17</option>
										<option value="18">18</option>
										<option value="19">19</option>
										<option value="20">20</option>
										<option value="21">21</option>
										<option value="22">22</option>
										<option value="23">23</option>
									</select>
									<label for="h_min_3" class="form-label"><?= tohtml( "Minuto") ?>:</label>
									<select class="form-select" name="h_min" id="h_min_3" style="width:70px;" form="">
										<option value="0" selected="selected">00</option>
										<option value="1">01</option>
										<option value="2">02</option>
										<option value="5">05</option>
										<option value="10">10</option>
										<option value="15">15</option>
										<option value="20">20</option>
										<option value="25">25</option>
										<option value="30">30</option>
										<option value="35">35</option>
										<option value="40">40</option>
										<option value="45">45</option>
										<option value="50">50</option>
										<option value="55">55</option>
									</select>
								</div>
								<div class="u-pt10">
									<button type="button" class="button button-secondary js-generate-cron">
										<?= tohtml( "Generar") ?>
									</button>
								</div>
							</fieldset>
						</div>
						<div class="tabs-panel" role="tabpanel" aria-labelledby="tab-four" tabindex="0" hidden>
							<fieldset>
								<input type="hidden" name="h_month" value="*" form="">
								<input type="hidden" name="h_day" value="*" form="">
								<div class="u-mt10 u-mb10">
									<label for="h_wday_4" class="form-label first"><?= tohtml( "Ejecutar Comando") ?>:</label>
									<select class="form-select" name="h_wday" id="h_wday_4" form="">
										<option value="*" selected="selected"><?= tohtml( "Cada día") ?></option>
										<option value="1,2,3,4,5"><?= tohtml( "Días entre semana (5 días)") ?></option>
										<option value="0,6"><?= tohtml( "Fin de semana (2 días)") ?></option>
										<option value="1"><?= tohtml( "Lunes") ?></option>
										<option value="2"><?= tohtml( "Martes") ?></option>
										<option value="3"><?= tohtml( "Miércoles") ?></option>
										<option value="4"><?= tohtml( "Jueves") ?></option>
										<option value="5"><?= tohtml( "Viernes") ?></option>
										<option value="6"><?= tohtml( "Sábado") ?></option>
										<option value="0"><?= tohtml( "Domingo") ?></option>
									</select>
								</div>
								<div class="u-mb20">
									<label for="h_hour_4" class="form-label first"><?= tohtml( "Hora") ?>:</label>
									<select class="form-select" name="h_hour" id="h_hour_4" style="width:70px;" form="">
										<option value="0">00</option>
										<option value="1">01</option>
										<option value="2">02</option>
										<option value="3">03</option>
										<option value="4">04</option>
										<option value="5">05</option>
										<option value="6">06</option>
										<option value="7">07</option>
										<option value="8">08</option>
										<option value="9">09</option>
										<option value="10">10</option>
										<option value="11">11</option>
										<option value="12" selected="selected">12</option>
										<option value="13">13</option>
										<option value="14">14</option>
										<option value="15">15</option>
										<option value="16">16</option>
										<option value="17">17</option>
										<option value="18">18</option>
										<option value="19">19</option>
										<option value="20">20</option>
										<option value="21">21</option>
										<option value="22">22</option>
										<option value="23">23</option>
									</select>
									<label for="h_min_4" class="form-label"><?= tohtml( "Minuto") ?>:</label>
									<select class="form-select" name="h_min" id="h_min_4" style="width:70px;" form="">
										<option value="0" selected="selected">00</option>
										<option value="1">01</option>
										<option value="2">02</option>
										<option value="5">05</option>
										<option value="10">10</option>
										<option value="15">15</option>
										<option value="20">20</option>
										<option value="25">25</option>
										<option value="30">30</option>
										<option value="35">35</option>
										<option value="40">40</option>
										<option value="45">45</option>
										<option value="50">50</option>
										<option value="55">55</option>
									</select>
								</div>
								<div class="u-pt10">
									<button type="button" class="button button-secondary js-generate-cron">
										<?= tohtml( "Generar") ?>
									</button>
								</div>
							</fieldset>
						</div>
						<div class="tabs-panel" role="tabpanel" aria-labelledby="tab-five" tabindex="0" hidden>
							<fieldset>
								<input type="hidden" name="h_wday" value="*" form="">
								<div class="u-mt10 u-mb10">
									<label for="h_month_5" class="form-label first"><?= tohtml( "Ejecutar Comando") ?>:</label>
									<select class="form-select" name="h_month" id="h_month_5" form="">
										<option value="*" selected="selected"><?= tohtml( "Cada mes") ?></option>
										<option value="1-11/2"><?= tohtml( "Cada mes impar") ?></option>
										<option value="*/2"><?= tohtml( "Cada mes par") ?></option>
										<option value="*/3"><?= tohtml(sprintf("Cada %s meses", 3)) ?></option>
										<option value="*/6"><?= tohtml(sprintf("Cada %s meses", 6)) ?></option>
										<option value="1"><?= tohtml( "Ene") ?></option>
										<option value="2"><?= tohtml( "Feb") ?></option>
										<option value="3"><?= tohtml( "Mar") ?></option>
										<option value="4"><?= tohtml( "Abr") ?></option>
										<option value="5"><?= tohtml( "May") ?></option>
										<option value="6"><?= tohtml( "Jun") ?></option>
										<option value="7"><?= tohtml( "Jul") ?></option>
										<option value="8"><?= tohtml( "Ago") ?></option>
										<option value="9"><?= tohtml( "Sep") ?></option>
										<option value="10"><?= tohtml( "Oct") ?></option>
										<option value="11"><?= tohtml( "Nov") ?></option>
										<option value="12"><?= tohtml( "Dic") ?></option>
									</select>
								</div>
								<div class="u-mb20">
									<label for="h_day_5" class="form-label first"><?= tohtml( "Día") ?>:</label>
									<select class="form-select" name="h_day" id="h_day_5" style="width:70px;" form="">
										<option value="1" selected="selected">01</option>
										<option value="2">02</option>
										<option value="3">03</option>
										<option value="4">04</option>
										<option value="5">05</option>
										<option value="6">06</option>
										<option value="7">07</option>
										<option value="8">08</option>
										<option value="9">09</option>
										<option value="10">10</option>
										<option value="11">11</option>
										<option value="12">12</option>
										<option value="13">13</option>
										<option value="14">14</option>
										<option value="15">15</option>
										<option value="16">16</option>
										<option value="17">17</option>
										<option value="18">18</option>
										<option value="19">19</option>
										<option value="20">20</option>
										<option value="21">21</option>
										<option value="22">22</option>
										<option value="23">23</option>
										<option value="24">24</option>
										<option value="25">25</option>
										<option value="26">26</option>
										<option value="27">27</option>
										<option value="28">28</option>
										<option value="29">29</option>
										<option value="30">30</option>
										<option value="31">31</option>
									</select>
									<label for="h_hour_5" class="form-label"><?= tohtml( "Hora") ?>:</label>
									<select class="form-select" name="h_hour" id="h_hour_5" style="width:70px;" form="">
										<option value="0">00</option>
										<option value="1">01</option>
										<option value="2">02</option>
										<option value="3">03</option>
										<option value="4">04</option>
										<option value="5">05</option>
										<option value="6">06</option>
										<option value="7">07</option>
										<option value="8">08</option>
										<option value="9">09</option>
										<option value="10">10</option>
										<option value="11">11</option>
										<option value="12" selected="selected">12</option>
										<option value="13">13</option>
										<option value="14">14</option>
										<option value="15">15</option>
										<option value="16">16</option>
										<option value="17">17</option>
										<option value="18">18</option>
										<option value="19">19</option>
										<option value="20">20</option>
										<option value="21">21</option>
										<option value="22">22</option>
										<option value="23">23</option>
									</select>
									<label for="h_min_5" class="form-label"><?= tohtml( "Minuto") ?>:</label>
									<select class="form-select" name="h_min" id="h_min_5" style="width:70px;" form="">
										<option value="0" selected="selected">00</option>
										<option value="1">01</option>
										<option value="2">02</option>
										<option value="5">05</option>
										<option value="10">10</option>
										<option value="15">15</option>
										<option value="20">20</option>
										<option value="25">25</option>
										<option value="30">30</option>
										<option value="35">35</option>
										<option value="40">40</option>
										<option value="45">45</option>
										<option value="50">50</option>
										<option value="55">55</option>
									</select>
								</div>
								<div class="u-pt10">
									<button type="button" class="button button-secondary js-generate-cron">
										<?= tohtml( "Generar") ?>
									</button>
								</div>
							</fieldset>
						</div>
					</div>
				</div>
			</div>
		</div>

	</form>

</div>
