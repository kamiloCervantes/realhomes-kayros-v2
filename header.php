<?php
/**
 * Encabezado Kayros v2 (marcado de la app kayros_web_new).
 * Conserva el contrato de WordPress: wp_head(), body_class(), wp_body_open().
 * Las plantillas del dashboard y OTP de RealHomes siguen usando su propio encabezado.
 */
$kayros_is_app_screen = is_page_template('templates/dashboard.php') || is_page_template('templates/otp.php');
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="http://gmpg.org/xfn/11">
    <meta name="format-detection" content="telephone=no">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php
wp_body_open();

if ($kayros_is_app_screen) {
    if (is_page_template('templates/dashboard.php')) {
        get_template_part('common/dashboard/header');
    }
    return;
}

$chevron = 'M5 12h14m-6-6 6 6-6 6';
?>
<a class="skip-link" href="#contenido"><?php esc_html_e('Ir al contenido', 'framework'); ?></a>
<header class="site-header has-global-search">
    <div class="wrap header-row">
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Kayros, inicio">
            <img src="<?php echo kayros_v2_img('kayros-logo.png'); ?>" alt="Kayros · En el tiempo oportuno" width="164" height="49">
        </a>
        <form class="global-search" action="<?php echo esc_url(home_url('/buscar-v2/')); ?>" method="get" role="search" aria-label="Búsqueda permanente de Kayros">
            <div class="global-search-input">
                <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 21l-5-5M10.5 17a6.5 6.5 0 1 0 0-13 6.5 6.5 0 0 0 0 13Z"/></svg>
                <input type="search" id="global-q" class="no-autocomplete" name="q" aria-label="Buscar inmuebles, proyectos, barrios o códigos" placeholder="Busca un inmueble, proyecto, barrio o código" autocomplete="off">
                <input type="hidden" name="operacion" value="venta">
                <input type="hidden" name="ciudad" value="">
                <input type="hidden" name="tipo" value="">
                <input type="hidden" name="max" value="">
                <input type="hidden" name="zona" value="">
                <input type="hidden" name="orden" value="featured">
                <button type="submit" aria-label="Buscar inmuebles">
                    <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 21l-5-5M10.5 17a6.5 6.5 0 1 0 0-13 6.5 6.5 0 0 0 0 13Z"/></svg>
                    <span>Buscar</span>
                </button>
            </div>
            <div class="global-suggestions" id="global-suggestions" role="listbox" aria-label="Sugerencias de búsqueda" hidden></div>
        </form>
        <div class="header-actions">
            <?php kayros_v2_header_cta(); // Botón de contacto: Apariencia → Menús (ubicación «Cabecera · botón de contacto»). ?>
            <button class="menu-toggle icon-button" type="button" aria-label="Abrir menú" aria-expanded="false" aria-controls="mobile-menu">
                <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
            </button>
        </div>
    </div>
    <div class="global-nav-row">
        <div class="wrap">
            <nav class="desktop-nav" aria-label="Principal">
                <?php kayros_v2_menu_links('main-menu'); // Menú principal: Apariencia → Menús («Main Menu»). ?>
            </nav>
        </div>
    </div>
    <nav id="mobile-menu" class="mobile-menu" aria-label="Menú móvil" hidden>
        <?php kayros_v2_menu_links('main-menu', $chevron); // El mismo menú principal, con flecha. ?>
    </nav>
</header>
<main id="contenido">
