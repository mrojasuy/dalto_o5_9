<?php
/**
 * Handler del formulario de configuración (CSRF + validación).
 *
 * @package ModoDaltonico
 */

require_api('access_api.php');
require_api('authentication_api.php');
require_api('form_api.php');
require_api('gpc_api.php');
require_api('print_api.php');

form_security_validate('plugin_ModoDaltonico_config_update');

auth_ensure_user_authenticated();
access_ensure_global_level(plugin_config_get('manage_threshold'));

$f_enabled = gpc_get_int('plugin_enabled', ON) == OFF ? OFF : ON;
$f_default_active = gpc_get_int('default_active', OFF) == ON ? ON : OFF;
$f_default_mode = gpc_get_string('default_mode', 'protanopia');

if (!in_array($f_default_mode, ModoDaltonicoPlugin::$modes, true)) {
	error_parameters('default_mode');
	trigger_error(ERROR_GPC_VAR_NOT_FOUND, ERROR);
}

if (plugin_config_get('plugin_enabled') != $f_enabled) {
	plugin_config_set('plugin_enabled', $f_enabled);
}
if (plugin_config_get('default_active') != $f_default_active) {
	plugin_config_set('default_active', $f_default_active);
}
if (plugin_config_get('default_mode') !== $f_default_mode) {
	plugin_config_set('default_mode', $f_default_mode);
}

form_security_purge('plugin_ModoDaltonico_config_update');

print_successful_redirect(plugin_page('config', true));
