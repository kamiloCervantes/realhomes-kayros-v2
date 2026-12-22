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

$links = kayros_v2_fallback_links();
$chevron = 'M5 12h14m-6-6 6 6-6 6';
?>
<a class="skip-link" href="#contenido"><?php esc_html_e('Ir al contenido', 'framework'); ?></a>
<header class="site-header has-global-search">
    <div class="wrap header-row">
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Kayros, inicio">
            <img src="<?php echo kayros_v2_img('kayros-logo.png'); ?>" alt="Kayros · En el tiempo oportuno" width="164" height="49">
        </a>
        <form class="global-search" action="<?php echo esc_url(home_url('/')); ?>" method="get" role="search" aria-label="Búsqueda permanente de Kayros">
            <div class="global-search-input">
                <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 21l-5-5M10.5 17a6.5 6.5 0 1 0 0-13 6.5 6.5 0 0 0 0 13Z"/></svg>
                <input type="search" id="global-q" class="no-autocomplete" name="s" aria-label="Buscar inmuebles, proyectos, barrios o códigos" placeholder="Busca un inmueble, proyecto, barrio o código" autocomplete="off">
                <input type="hidden" name="post_type" value="property">
                <button type="submit" aria-label="Buscar inmuebles">
                    <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 21l-5-5M10.5 17a6.5 6.5 0 1 0 0-13 6.5 6.5 0 0 0 0 13Z"/></svg>
                    <span>Buscar</span>
                </button>
            </div>
            <div class="global-suggestions" id="global-suggestions" role="listbox" aria-label="Sugerencias de búsqueda" hidden></div>
        </form>
        <div class="header-actions">
            <a class="btn btn-dark global-contact" href="<?php echo esc_url(kayros_v2_whatsapp_url()); ?>">
                <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 4h18v13H9l-6 4V4Zm4 5h10M7 13h6"/></svg>
                <span>Hablar con un asesor</span>
            </a>
            <button class="menu-toggle icon-button" type="button" aria-label="Abrir menú" aria-expanded="false" aria-controls="mobile-menu">
                <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
            </button>
        </div>
    </div>
    <div class="global-nav-row">
        <div class="wrap">
            <nav class="desktop-nav" aria-label="Principal">
                <?php
                if (has_nav_menu('main-menu')) {
                    wp_nav_menu(array(
                        'theme_location' => 'main-menu',
                        'container'      => false,
                        'items_wrap'     => '%3$s',
                        'depth'          => 1,
                        'walker'         => new Kayros_V2_Flat_Walker(),
                    ));
                } else {
                    foreach ($links as $label => $url) {
                        printf('<a href="%s">%s</a>', esc_url($url), esc_html($label));
                    }
                }
                ?>
            </nav>
        </div>
    </div>
    <nav id="mobile-menu" class="mobile-menu" aria-label="Menú móvil" hidden>
        <?php foreach ($links as $label => $url) : ?>
            <a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?>
                <svg class="icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="<?php echo esc_attr($chevron); ?>"/></svg>
            </a>
        <?php endforeach; ?>
    </nav>
</header>
<main id="contenido">
