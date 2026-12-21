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
            <div>
                <h3>Tu próximo lugar</h3>
                <a href="<?php echo esc_url(home_url('/comprar/')); ?>">Comprar un inmueble</a>
                <a href="<?php echo esc_url(home_url('/arrendar/')); ?>">Buscar arriendo</a>
                <a href="<?php echo esc_url(home_url('/proyectos/')); ?>">Proyectos nuevos</a>
            </div>
            <div>
                <h3>Crece con Kayros</h3>
                <a href="<?php echo esc_url(home_url('/propietarios/')); ?>">Vender o arrendar</a>
                <a href="<?php echo esc_url(home_url('/constructores/')); ?>">Comercializar mi proyecto</a>
                <a href="<?php echo esc_url(home_url('/nosotros/')); ?>">Conoce Kayros</a>
            </div>
            <div>
                <h3>Hablemos</h3>
                <a href="<?php echo esc_url(kayros_v2_whatsapp_url()); ?>">+57 312 304 9859</a>
                <a href="mailto:callcenter@kayros.in">callcenter@kayros.in</a>
                <span>Montería, Córdoba, Colombia.</span>
            </div>
        </div>
        <div class="footer-bottom">
            <span>© <?php echo esc_html(date_i18n('Y')); ?> Kayros. Todos los derechos reservados.</span>
            <a href="<?php echo esc_url(get_privacy_policy_url() ?: home_url('/privacidad/')); ?>">Privacidad y uso de datos</a>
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
