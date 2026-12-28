<?php
/**
 * Ficha del inmueble Kayros v2 (diseño de inmueble-XXXXX.html de la app).
 *
 * El contenido lo pinta el plugin kayros-propiedades. Sin formulario de contacto ni contador de vistas de RealHomes.
 * Si el plugin no está activo, o el inmueble no se puede mostrar con este diseño (borrador, protegido con contraseña…),
 * se usa la plantilla del tema padre como hasta ahora.
 */
$kayros_detail_id = (int) get_queried_object_id();

if ($kayros_detail_id && class_exists('Kayros_Props_Detail') && Kayros_Props_Detail::can_render($kayros_detail_id)) {
    get_header();
    Kayros_Props_Detail::render($kayros_detail_id);
    get_footer();
    return;
}

get_template_part('assets/' . INSPIRY_DESIGN_VARIATION . '/partials/property/single');
