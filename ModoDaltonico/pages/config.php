<?php
/**
 * Página de configuración global del plugin Modo Daltónico (RF1, RF6).
 *
 * @package ModoDaltonico
 */

require_api('access_api.php');
require_api('authentication_api.php');
require_api('form_api.php');
require_api('lang_api.php');
require_api('string_api.php');

auth_ensure_user_authenticated();
access_ensure_global_level(plugin_config_get('manage_threshold'));

$t_enabled = (int)plugin_config_get('plugin_enabled');
$t_default_active = (int)plugin_config_get('default_active');
$t_default_mode = ModoDaltonicoPlugin::sanitize_mode(plugin_config_get('default_mode'));

layout_page_header(plugin_lang_get('configuracion'));
layout_page_begin('manage_overview_page.php');
print_manage_menu('manage_plugin_page.php');
?>
<div class="col-md-12 col-xs-12">
	<div class="space-10"></div>
	<div class="form-container">
		<form id="modo-daltonico-config-form" method="post" action="<?php echo plugin_page('config_update') ?>">
			<?php echo form_security_field('plugin_ModoDaltonico_config_update') ?>
			<div class="widget-box widget-color-blue2">
				<div class="widget-header widget-header-small">
					<h4 class="widget-title lighter">
						<?php print_icon('fa-adjust', 'ace-icon'); ?>
						<?php echo plugin_lang_get('nombre') . ': ' . plugin_lang_get('configuracion') ?>
					</h4>
				</div>
				<div class="widget-body">
					<div class="widget-main no-padding">
						<div class="table-responsive">
							<table class="table table-bordered table-condensed table-striped">
								<tr>
									<th class="category width-40">
										<?php echo plugin_lang_get('estado_plugin') ?>
										<br><span class="small"><?php echo plugin_lang_get('ayuda_estado_plugin') ?></span>
									</th>
									<td>
										<label class="inline">
											<input type="radio" class="ace" name="plugin_enabled" value="<?php echo ON ?>" <?php check_checked($t_enabled, ON) ?> />
											<span class="lbl padding-6"><?php echo plugin_lang_get('activar') ?></span>
										</label>
										<label class="inline">
											<input type="radio" class="ace" name="plugin_enabled" value="<?php echo OFF ?>" <?php check_checked($t_enabled, OFF) ?> />
											<span class="lbl padding-6"><?php echo plugin_lang_get('desactivar') ?></span>
										</label>
									</td>
								</tr>
								<tr>
									<th class="category">
										<?php echo plugin_lang_get('activacion_defecto') ?>
										<br><span class="small"><?php echo plugin_lang_get('ayuda_activacion_defecto') ?></span>
									</th>
									<td>
										<label class="inline">
											<input type="radio" class="ace" name="default_active" value="<?php echo ON ?>" <?php check_checked($t_default_active, ON) ?> />
											<span class="lbl padding-6"><?php echo plugin_lang_get('activado') ?></span>
										</label>
										<label class="inline">
											<input type="radio" class="ace" name="default_active" value="<?php echo OFF ?>" <?php check_checked($t_default_active, OFF) ?> />
											<span class="lbl padding-6"><?php echo plugin_lang_get('desactivado') ?></span>
										</label>
									</td>
								</tr>
								<tr>
									<th class="category">
										<label for="default_mode"><?php echo plugin_lang_get('tipo_contraste') ?></label>
										<br><span class="small"><?php echo plugin_lang_get('ayuda_tipo_contraste') ?></span>
									</th>
									<td>
										<select id="default_mode" name="default_mode" class="input-sm">
											<?php foreach (ModoDaltonicoPlugin::$modes as $t_mode) { ?>
												<option value="<?php echo string_attribute($t_mode) ?>" <?php check_selected($t_default_mode, $t_mode) ?>>
													<?php echo string_display_line(plugin_lang_get($t_mode)) ?>
												</option>
											<?php } ?>
										</select>
									</td>
								</tr>
							</table>
						</div>
					</div>
					<div class="widget-toolbox padding-8 clearfix">
						<input type="submit" class="btn btn-primary btn-white btn-round" value="<?php echo string_attribute(plugin_lang_get('guardar')) ?>" />
						<a class="btn btn-white btn-round" href="<?php echo string_attribute(helper_mantis_url('manage_plugin_page.php')) ?>"><?php echo plugin_lang_get('cancelar') ?></a>
					</div>
				</div>
			</div>
		</form>
	</div>
</div>
<?php
layout_page_end();
