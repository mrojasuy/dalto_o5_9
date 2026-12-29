# Modo Daltónico — Plugin para MantisBT

## Español

### Archivos y variables

| Ruta | Contenido |
|---|---|
| `ModoDaltonico.php` | Clase `ModoDaltonicoPlugin`: `register()`, `config()`, `events()`, `hooks()` (`EVENT_LAYOUT_RESOURCES`, `EVENT_MENU_MAIN`), `install()`, `uninstall()`. |
| `pages/config.php` | Página de configuración global (formulario con CSRF). |
| `pages/config_update.php` | Procesa el formulario: `form_security_validate/purge`, `gpc_get_*`, `plugin_config_set`. |
| `pages/toggle.php` | Endpoint del botón flotante: recibe `activo=on/off` + token, responde `{"ok": true/false}`. No guarda nada en el servidor. |
| `files/modoDaltonico.css` | Filtros de corrección, ayudas visuales, widget flotante. Variables CSS `--md-*`. |
| `files/modoDaltonico.js` | Lee la configuración, crea los filtros SVG y el widget, persiste en `localStorage`. |
| `lang/strings_spanish.txt`, `lang/strings_english.txt` | Textos con prefijo `$s_plugin_ModoDaltonico_*`. |

Configuración del servidor (`plugin_config_get/set`):

| Clave | Por defecto | Uso |
|---|---|---|
| `plugin_enabled` | `ON` | RF6: Activar / Desactivar el plugin (botón y estilos). |
| `default_active` | `OFF` | Estado inicial si el navegador no tiene preferencia guardada. |
| `default_mode` | `protanopia` | Tipo de contraste inicial (`protanopia`, `deuteranopia`, `tritanopia`). |
| `manage_threshold` | `ADMINISTRATOR` | Nivel para ver el menú y editar la configuración. |

Navegador (`localStorage`): `md_active` (`'1'`/`'0'`) y `md_mode`.

### Instalación
1. Copiar la carpeta `ModoDaltonico` a `mantisbt/plugins/`.
2. Ingresar como administrador → **Administración → Complementos (Manage Plugins)**.
3. En *Complementos disponibles*, pulsar **Instalar** junto a "Modo Daltónico".

### Configuración
- En *Complementos instalados*, pulsar el nombre **Modo Daltónico**, o usar la entrada **Modo Daltónico** del menú lateral.
- Opciones: estado del plugin (Activar/Desactivar), activación por defecto y tipo de contraste. Pulsar **Guardar**.

### Uso
- Abajo a la izquierda aparece un botón flotante (◐) con un selector de modo.
- El botón enciende/apaga el modo; el selector cambia entre Protanopia, Deuteranopia y Tritanopia y se aplica al instante.
- Con el modo encendido se ve el indicador **"Modo Daltónico activo: …"**.
- La elección se recuerda entre pestañas y sesiones del navegador (`localStorage`).

### Compatibilidad
- MantisBT 2.0 o superior.
- Últimas versiones de Google Chrome, Safari y Microsoft Edge.
- Cumple la CSP de MantisBT (sin JavaScript inline). Si el JS o los filtros no cargan, la página se ve normal (fallback seguro).

---

## English

### Installation
1. Copy the `ModoDaltonico` folder into `mantisbt/plugins/`.
2. Log in as administrator → **Manage → Manage Plugins**.
3. Under *Available Plugins*, click **Install** next to "Color Blind Mode".

### Configuration
- In *Installed Plugins*, click the **Color Blind Mode** name, or use the **Color Blind Mode** entry in the sidebar menu.
- Options: plugin status (Enable/Disable), default activation and contrast type. Click **Save**.

### Usage
- A floating button (◐) with a mode selector appears at the bottom left.
- The button turns the mode on/off; the selector switches between Protanopia, Deuteranopia and Tritanopia instantly.
- While on, the **"Color Blind Mode active: …"** indicator is shown.
- The choice is remembered across tabs and browser sessions (`localStorage`).

### Compatibility
- MantisBT 2.0 or later.
- Latest Google Chrome, Safari and Microsoft Edge.
- CSP compliant (no inline JavaScript). If the script or filters fail to load, the page renders normally (safe fallback).
