<?php
/**
 * RealHomes Kayros v2: subtema de RealHomes con el diseño de kayros_web_new.
 */
if (!defined('ABSPATH')) {
    exit;
}

define('KAYROS_V2_VERSION', '0.1.0');

// Personalizaciones heredadas de realhomes-kayros (campos de constructor, rango de precio, etc.).
require_once get_stylesheet_directory() . '/inc/legacy-functions.php';

/**
 * Estilos y scripts del sistema de diseño Kayros.
 */
function kayros_v2_assets()
{
    $uri = get_stylesheet_directory_uri();
    $dir = get_stylesheet_directory();

    // Prioridad alta para cargar después del tema padre y de Elementor.
    wp_enqueue_style('kayros-qanelas', $uri . '/assets/css/qanelas.css', array(), filemtime($dir . '/assets/css/qanelas.css'));
    wp_enqueue_style('kayros-experience', $uri . '/assets/css/experience.css', array('kayros-qanelas'), filemtime($dir . '/assets/css/experience.css'));
    // portals.css contiene los estilos del buscador global del encabezado (.global-search, .global-nav-row…); la app lo carga en todas las páginas.
    wp_enqueue_style('kayros-portals', $uri . '/assets/css/portals.css', array('kayros-experience'), filemtime($dir . '/assets/css/portals.css'));
    wp_enqueue_style('kayros-v2-style', get_stylesheet_uri(), array('kayros-portals'), filemtime($dir . '/style.css'));

    wp_enqueue_script('kayros-ui', $uri . '/assets/js/kayros-ui.js', array(), filemtime($dir . '/assets/js/kayros-ui.js'), true);

    // Sugerencias del buscador del encabezado con Meilisearch (sustituye al autocompletado de Algolia).
    $meili = kayros_v2_meili_config();
    if ($meili) {
        wp_enqueue_script('kayros-meili-search', $uri . '/assets/js/kayros-meili-search.js', array(), filemtime($dir . '/assets/js/kayros-meili-search.js'), true);
        wp_add_inline_script('kayros-meili-search', 'window.KayrosMeili = ' . wp_json_encode($meili) . ';', 'before');
    }
}
add_action('wp_enqueue_scripts', 'kayros_v2_assets', 100);

/** Precarga de las dos variantes de Qanelas más usadas. */
function kayros_v2_preload_fonts()
{
    $uri = get_stylesheet_directory_uri() . '/assets/fonts/';
    foreach (array('Qanelas-Regular', 'Qanelas-Bold') as $font) {
        printf('<link rel="preload" href="%s%s.woff2" as="font" type="font/woff2" crossorigin>' . "\n", esc_url($uri), esc_attr($font));
    }
}
add_action('wp_head', 'kayros_v2_preload_fonts', 1);

/** Favicon de la marca. */
function kayros_v2_favicon()
{
    printf('<link rel="icon" href="%s">' . "\n", esc_url(get_stylesheet_directory_uri() . '/assets/img/favicon.png'));
}
add_action('wp_head', 'kayros_v2_favicon', 2);

/** Ruta de un recurso del tema. */
function kayros_v2_img($file)
{
    return esc_url(get_stylesheet_directory_uri() . '/assets/img/' . $file);
}

/** Enlaces principales usados cuando el menú "Main Menu" aún no está configurado. */
function kayros_v2_fallback_links()
{
    return array(
        'Comprar'       => home_url('/comprar/'),
        'Arrendar'      => home_url('/arrendar/'),
        'Proyectos'     => home_url('/proyectos/'),
        'Propietarios'  => home_url('/propietarios/'),
        'Constructores' => home_url('/constructores/'),
    );
}

/** WhatsApp de asesoría (mismo número y texto que la app). */
function kayros_v2_whatsapp_url()
{
    return 'https://wa.me/573123049859?text=' . rawurlencode('Hola Kayros. Quiero recibir asesoría inmobiliaria.');
}

/**
 * Walker que imprime los elementos del menú como enlaces planos (<a>), como en la app.
 */
class Kayros_V2_Flat_Walker extends Walker_Nav_Menu
{
    public function start_lvl(&$output, $depth = 0, $args = null) {}
    public function end_lvl(&$output, $depth = 0, $args = null) {}
    public function end_el(&$output, $item, $depth = 0, $args = null) {}

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $active = in_array('current-menu-item', (array) $item->classes, true) || in_array('current-menu-ancestor', (array) $item->classes, true);
        $output .= sprintf(
            '<a href="%s"%s>%s</a>',
            esc_url($item->url),
            $active ? ' class="active"' : '',
            esc_html($item->title)
        );
    }
}

/**
 * Configuración pública de Meilisearch para el frontend.
 * Lee las constantes MEILI_FRONTEND_URL, MEILI_SEARCH_PUBLIC_KEY y MEILI_SEARCH_INDEX (las define el snippet
 * del buscador o wp-config.php). Debe ser SIEMPRE la Search API Key pública, nunca la Master/Admin Key.
 * Devuelve null si falta algo: en ese caso no se carga el script y la búsqueda de WordPress sigue funcionando.
 */
function kayros_v2_meili_config()
{
    $url = defined('MEILI_FRONTEND_URL') ? trim((string) MEILI_FRONTEND_URL) : '';
    $key = defined('MEILI_SEARCH_PUBLIC_KEY') ? trim((string) MEILI_SEARCH_PUBLIC_KEY) : '';
    $idx = defined('MEILI_SEARCH_INDEX') ? trim((string) MEILI_SEARCH_INDEX) : 'properties';

    // Ignora valores sin completar (plantillas con {llaves}).
    if ($url === '' || $key === '' || $idx === '' || strpos($url . $key, '{') !== false) {
        return null;
    }

    return apply_filters('kayros_meili_config', array(
        'url'       => untrailingslashit($url),
        'key'       => $key,
        'index'     => $idx,
        'limit'     => 6,
        'searchUrl' => home_url('/'),
    ));
}
