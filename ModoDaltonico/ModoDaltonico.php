<?php
/**
 * Plugin "Modo Daltónico" para MantisBT.
 *
 * Aplica filtros de corrección de color (daltonización) para protanopia,
 * deuteranopia y tritanopia mediante un botón flotante. El estado visual
 * se guarda solo en localStorage del navegador (RF8).
 *
 * @package ModoDaltonico
 */

/**
 * Clase principal del plugin.
 */
class ModoDaltonicoPlugin extends MantisPlugin
{
	/** Modos de contraste válidos (RF3). */
	public static $modes = array('protanopia', 'deuteranopia', 'tritanopia');

	/**
	 * Información del plugin.
	 *
	 * @return void
	 */
	public function register()
	{
		$this->name = plugin_lang_get('nombre');
		$this->description = plugin_lang_get('descripcion');
		$this->page = 'config';

		$this->version = '1.0.0';
		$this->requires = array(
			'MantisCore' => '2.0.0',
		);

		$this->author = 'Equipo Modo Daltónico';
		$this->contact = '';
		$this->url = 'https://mantisbt.org';
	}

	/**
	 * Valores por defecto de configuración.
	 *
	 * @return array
	 */
	public function config()
	{
		return array(
			// RF6: Activar (por defecto) / Desactivar.
			'plugin_enabled' => ON,
			// Estado inicial del modo si el navegador no tiene nada guardado.
			'default_active' => OFF,
			// RF3: tipo de contraste inicial.
			'default_mode' => 'protanopia',
			// Nivel requerido para ver/editar la configuración.
			'manage_threshold' => ADMINISTRATOR,
		);
	}

	/**
	 * Eventos propios (no se declaran eventos nuevos).
	 *
	 * @return array
	 */
	public function events()
	{
		return array();
	}

	/**
	 * Suscripción a eventos del núcleo.
	 *
	 * @return array
	 */
	public function hooks()
	{
		return array(
			'EVENT_LAYOUT_RESOURCES' => 'resources',
			'EVENT_MENU_MAIN' => 'menu_main',
		);
	}

	/**
	 * Instalación.
	 *
	 * @return boolean
	 */
	public function install()
	{
		return true;
	}

	/**
	 * Desinstalación: elimina la configuración guardada.
	 *
	 * @return void
	 */
	public function uninstall()
	{
		foreach (array_keys($this->config()) as $t_key) {
			plugin_config_delete($t_key);
		}
	}

	/**
	 * Devuelve un modo válido (fallback seguro a protanopia).
	 *
	 * @param string $p_mode Modo a validar.
	 * @return string
	 */
	public static function sanitize_mode($p_mode)
	{
		return in_array($p_mode, self::$modes, true) ? $p_mode : self::$modes[0];
	}

	/**
	 * EVENT_LAYOUT_RESOURCES: inserta CSS y JS (CSP: sin script inline).
	 * Los datos PHP->JS viajan en el atributo data-config del <script src>.
	 *
	 * @param string $p_event Nombre del evento.
	 * @return void
	 */
	public function resources($p_event)
	{
		if (ON != plugin_config_get('plugin_enabled')) {
			return;
		}

		$t_config = array(
			'initialActive' => ON == plugin_config_get('default_active'),
			'contrastType' => self::sanitize_mode(plugin_config_get('default_mode')),
			'toggleUrl' => plugin_page('toggle'),
			'toggleToken' => form_security_token('plugin_ModoDaltonico_toggle'),
			'activeLabel' => plugin_lang_get('modo_activo'),
			'inactiveLabel' => plugin_lang_get('modo_inactivo'),
			'strings' => array(
				'nombre' => plugin_lang_get('nombre'),
				'activar' => plugin_lang_get('activar'),
				'desactivar' => plugin_lang_get('desactivar'),
				'indicador_activo' => plugin_lang_get('indicador_activo'),
				'tipo_contraste' => plugin_lang_get('tipo_contraste'),
				'ayuda_boton' => plugin_lang_get('ayuda_boton'),
				'protanopia' => plugin_lang_get('protanopia'),
				'deuteranopia' => plugin_lang_get('deuteranopia'),
				'tritanopia' => plugin_lang_get('tritanopia'),
			),
		);

		$t_json = json_encode(
			$t_config,
			JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT
		);

		echo '<link rel="stylesheet" type="text/css" href="'
			. string_attribute(plugin_file('modoDaltonico.css')) . '" />' . "\n";
		echo '<script type="text/javascript" id="modo-daltonico-script" src="'
			. string_attribute(plugin_file('modoDaltonico.js')) . '" data-config="'
			. string_attribute($t_json) . '"></script>' . "\n";
	}

	/**
	 * EVENT_MENU_MAIN: enlace a la configuración del plugin.
	 *
	 * @param string $p_event Nombre del evento.
	 * @return array
	 */
	public function menu_main($p_event)
	{
		return array(
			array(
				'title' => plugin_lang_get('configuracion'),
				'access_level' => plugin_config_get('manage_threshold'),
				'url' => plugin_page('config'),
				'icon' => 'fa-adjust',
			),
		);
	}
}
