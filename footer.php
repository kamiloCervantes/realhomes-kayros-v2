<?php
/**
 * Pie Kayros v2 (marcado de la app kayros_web_new).
 * Cierra <main> abierto en header.php y conserva wp_footer().
 */
if (is_page_template('templates/dashboard.php') || is_page_template('templates/otp.php')) {
    wp_footer();
    echo '</body></html>';
    return;
}
?>
</main>
<footer class="site-footer">
    <div class="wrap">
        <div class="footer-top">
            <div class="footer-brand">
                <img src="<?php echo kayros_v2_img('kayros-logo-blanco.png'); ?>" alt="Kayros" width="188" height="60">
                <p>Lugares para vivir.<br>Oportunidades para crecer.</p>
                <div class="brand-bars"><i></i><i></i><i></i><i></i></div>
            </div>
            <?php
            // Las tres columnas se administran en Apariencia → Menús (ubicaciones «Footer · columna 1, 2 y 3»).
            // El título de cada columna es el nombre del menú. En la columna 3 un elemento con URL «#» se muestra como texto.
            kayros_v2_footer_column('kayros-footer-1');
            kayros_v2_footer_column('kayros-footer-2');
            kayros_v2_footer_column('kayros-footer-3');
            ?>
        </div>
        <div class="footer-bottom">
            <span>© <?php echo esc_html(date_i18n('Y')); ?> Kayros. Todos los derechos reservados.</span>
            <?php kayros_v2_menu_links('kayros-footer-legal'); // Enlaces legales: Apariencia → Menús. ?>
            <span class="slogan">EN EL TIEMPO <b>OPORTUNO</b></span>
        </div>
    </div>
</footer>
<?php
// Modal de login de RealHomes cuando no hay página de login configurada (igual que el padre).
if (!is_user_logged_in() && function_exists('inspiry_get_login_register_url')) {
    $login_url = inspiry_get_login_register_url();
    if (empty($login_url) && !is_page_template('templates/login-register.php')) {
        get_template_part('common/partials/login-modal');
    }
}
wp_footer();
?>
</body>
</html>
