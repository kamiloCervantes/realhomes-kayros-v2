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

/**
 * Walker que imprime los elementos del menú como enlaces planos (<a>), como en la app.
 * - Un elemento cuya URL es «#» o está vacía se imprime como texto (<span>): sirve, por ejemplo, para la dirección del footer.
 * - Con $chevron_path se añade el icono de flecha del menú móvil.
 */
class Kayros_V2_Flat_Walker extends Walker_Nav_Menu
{
    /** @var string */
    private $chevron_path;

    public function __construct($chevron_path = '')
    {
        $this->chevron_path = (string) $chevron_path;
    }

    public function start_lvl(&$output, $depth = 0, $args = null) {}
    public function end_lvl(&$output, $depth = 0, $args = null) {}
    public function end_el(&$output, $item, $depth = 0, $args = null) {}

    public function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {
        $url = trim((string) $item->url);
        if ($url === '' || $url === '#') {
            $output .= sprintf('<span>%s</span>', esc_html($item->title));
            return;
        }
        $classes = (array) $item->classes;
        $active  = in_array('current-menu-item', $classes, true) || in_array('current-menu-ancestor', $classes, true);
        $attrs   = $active ? ' class="active"' : '';
        if (!empty($item->target)) {
            $attrs .= ' target="' . esc_attr($item->target) . '"';
            $attrs .= ' rel="noopener' . ($item->target === '_blank' ? ' noreferrer' : '') . '"';
        }
        $icon = '';
        if ($this->chevron_path !== '') {
            $icon = ' <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . esc_attr($this->chevron_path) . '"/></svg>';
        }
        $output .= sprintf('<a href="%s"%s>%s%s</a>', esc_url($url), $attrs, esc_html($item->title), $icon);
    }
}

/**
 * Ubicaciones de menú: ningún enlace de navegación está escrito en el código; todos se administran en
 * Apariencia → Menús → «Ajustes del menú → Ubicación de visualización».
 */
add_action('after_setup_theme', function () {
    register_nav_menus(array(
        'kayros-header-cta' => 'Cabecera · botón de contacto (se usa el primer elemento)',
        'kayros-footer-1'   => 'Footer · columna 1',
        'kayros-footer-2'   => 'Footer · columna 2',
        'kayros-footer-3'   => 'Footer · columna 3 (contacto)',
        'kayros-footer-legal' => 'Footer · enlaces legales (barra inferior)',
    ));
}, 20);

/** Menú asignado a una ubicación, o null si no hay ninguno. */
function kayros_v2_location_menu($location)
{
    if (!has_nav_menu($location)) {
        return null;
    }
    $locations = get_nav_menu_locations();
    $menu      = isset($locations[$location]) ? wp_get_nav_menu_object($locations[$location]) : null;

    return ($menu && !is_wp_error($menu)) ? $menu : null;
}

/** Imprime los elementos (primer nivel) del menú de una ubicación como enlaces planos. Sin menú no imprime nada. */
function kayros_v2_menu_links($location, $chevron_path = '')
{
    if (!kayros_v2_location_menu($location)) {
        return;
    }
    wp_nav_menu(array(
        'theme_location' => $location,
        'container'      => false,
        'items_wrap'     => '%3$s',
        'depth'          => 1,
        'walker'         => new Kayros_V2_Flat_Walker($chevron_path),
        'fallback_cb'    => false,
    ));
}

/** Columna del footer: el título es el nombre del menú y los enlaces son sus elementos. Sin menú no se imprime la columna. */
function kayros_v2_footer_column($location)
{
    $menu = kayros_v2_location_menu($location);
    if (!$menu) {
        return;
    }
    echo '<div><h3>' . esc_html($menu->name) . '</h3>';
    kayros_v2_menu_links($location);
    echo '</div>';
}

/** Botón de contacto de la cabecera: usa el primer elemento del menú de la ubicación. Sin menú no se imprime. */
function kayros_v2_header_cta()
{
    $menu = kayros_v2_location_menu('kayros-header-cta');
    if (!$menu) {
        return;
    }
    $items = wp_get_nav_menu_items($menu->term_id);
    if (empty($items)) {
        return;
    }
    $item = $items[0];
    $url  = trim((string) $item->url);
    if ($url === '' || $url === '#') {
        return;
    }
    $attrs = '';
    if (!empty($item->target)) {
        $attrs = ' target="' . esc_attr($item->target) . '" rel="noopener' . ($item->target === '_blank' ? ' noreferrer' : '') . '"';
    }
    printf(
        '<a class="btn btn-dark global-contact" href="%s"%s><svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 4h18v13H9l-6 4V4Zm4 5h10M7 13h6"/></svg><span>%s</span></a>',
        esc_url($url),
        $attrs,
        esc_html($item->title)
    );
}

/**
 * Ficha del inmueble: usa single-property.php de este tema aunque RealHomes tenga activado «Plantilla de detalle: ancho completo».
 *
 * Con ese ajuste, RealHomes redirige los inmuebles a templates/property-full-width-layout.php mediante el filtro single_template
 * (prioridad 10) y la plantilla del tema no llega a ejecutarse. Este filtro corre después. Se respeta una plantilla elegida de forma
 * explícita en el inmueble y los casos que el diseño no cubre (kayros-propiedades inactivo, borrador, contraseña…).
 */
function kayros_v2_single_property_template($template)
{
    if (!is_singular('property') || !class_exists('Kayros_Props_Detail')) {
        return $template;
    }
    $id     = (int) get_queried_object_id();
    $chosen = (string) get_post_meta($id, '_wp_page_template', true);
    if ($chosen !== '' && $chosen !== 'default') {
        return $template;
    }
    $own = get_stylesheet_directory() . '/single-property.php';
    return ($id && file_exists($own) && Kayros_Props_Detail::can_render($id)) ? $own : $template;
}
add_filter('single_template', 'kayros_v2_single_property_template', 20);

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
