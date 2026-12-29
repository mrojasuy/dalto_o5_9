<?php
/**
 * Handler del botón flotante (RF2/RF8).
 *
 * Recibe "activo" = on|off con token CSRF y responde JSON {ok: bool}.
 * No persiste nada en el servidor: el estado vive solo en localStorage.
 *
 * @package ModoDaltonico
 */

require_api('authentication_api.php');
require_api('form_api.php');
require_api('gpc_api.php');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$t_ok = false;

if (
	$_SERVER['REQUEST_METHOD'] === 'POST'
	&& ON == plugin_config_get('plugin_enabled')
) {
	$f_activo = gpc_get_string('activo', '');
	$f_token = gpc_get_string('plugin_ModoDaltonico_toggle_token', '');

	// Misma comprobación que form_security_validate(), pero sin trigger_error
	// (que devolvería HTML en vez de JSON) y sin purgar el token, para que el
	// botón siga funcionando mientras la página esté abierta.
	$t_valid_token = false;
	if (OFF == config_get_global('form_security_validation')) {
		$t_valid_token = true;
	} elseif ($f_token !== '') {
		$t_tokens = session_get('form_security_tokens', array());
		$t_date = utf8_substr($f_token, 0, 8);
		$t_valid_token = isset($t_tokens['plugin_ModoDaltonico_toggle'][$t_date][$f_token]);
	}

	$t_ok = $t_valid_token && in_array($f_activo, array('on', 'off'), true);
}

echo json_encode(array('ok' => $t_ok));
