<?php
// Exit if accessed directly
if (!defined('ABSPATH'))
    exit;

// BEGIN ENQUEUE PARENT ACTION
// AUTO GENERATED - Do not modify or remove comment markers above or below:

if (!function_exists('chld_thm_cfg_locale_css')):
    function chld_thm_cfg_locale_css($uri)
    {
        if (empty($uri) && is_rtl() && file_exists(get_template_directory() . '/rtl.css'))
            $uri = get_template_directory_uri() . '/rtl.css';
        return $uri;
    }
endif;
add_filter('locale_stylesheet_uri', 'chld_thm_cfg_locale_css');

// END ENQUEUE PARENT ACTION

/**
 * Add constructor and phone meta fields to property details.
 */
function kayros_add_constructor_meta_fields($property_id)
{
    $nombre_propietario = get_post_meta($property_id, 'inspiry_nombre_del_constructor/propietario', true);
    $telefono_propietario = get_post_meta($property_id, 'inspiry_nombre_del_constructor/propietario', true);
    $is_logged_in = is_user_logged_in();

    if (empty($nombre_propietario)) {
        $nombre_propietario = 'N/A';
    }

    if (empty($telefono_propietario)) {
        $telefono_propietario = 'N/A';
    }
    ?>
    <?php if ($is_logged_in): ?>
        <div class="rh_property__meta prop_constructor">
            <span class="rh_meta_titles"><?php esc_html_e('Constructor', 'framework'); ?></span>
            <div>
                <?php realhomes_property_meta_icon('inspiry_nombre_propietario/constructor', '/images/icons/icon-area.svg'); ?>
                <span class="figure"><?php echo esc_html($nombre_propietario); ?></span>
            </div>
        </div>
        <div class="rh_property__meta prop_telefono_propietario">
            <span class="rh_meta_titles"><?php esc_html_e('Teléfono', 'framework'); ?></span>
            <div>
                <?php realhomes_property_meta_icon('inspiry_teléfono_propietario/constructor', '/images/icons/icon-phone.svg'); ?>
                <span class="figure"><?php echo esc_html($telefono_propietario); ?></span>
            </div>
        </div>
    <?php endif; ?>
<?php
}
add_action('inspiry_additional_property_meta_fields', 'kayros_add_constructor_meta_fields');


function kayros_agregar_boton_whatsapp_dinamico()
{
    // Solo mostrar en la página de detalle de propiedad
    if (is_singular('property')) {
        global $post;
        $prop_title = get_the_title();
        $prop_url = get_permalink();
        $prop_id = get_the_ID();
        //obtener el tipo de propiedad
        $prop_type = get_the_terms($prop_id, 'property-type')[0]->name;

        //obtener el precio
        $prop_price = get_post_meta($prop_id, 'REAL_HOMES_property_price', true);

        // Obtener el rango de precios
        $rango_precio = kayros_obtener_rango_precio($prop_price);

        // Número de WhatsApp (Cámbialo por el tuyo con código de país, sin el +)
        $telefono = "573104158368";

        $mensaje = urlencode("Hola, me interesa conocer más información de la propiedad: " . $prop_title . " - " . $prop_url . " - ID: " . $prop_id . " - tipo: " . $prop_type . " - presupuesto: " . $rango_precio . " - origen:kayrosweb ");
        $whatsapp_url = "https://wa.me/" . $telefono . "?text=" . $mensaje;
        ?>

        <a href="<?php echo $whatsapp_url; ?>" class="whatsapp-float" target="_blank" rel="noopener noreferrer">
            <i class="fab fa-whatsapp"></i>
            <span>¿Deseas más información?</span>
        </a>

        <style>
            .whatsapp-float {
                position: fixed;
                bottom: 20px;
                right: 20px;
                background-color: #25d366;
                color: #FFF !important;
                border-radius: 50px;
                padding: 12px 20px;
                font-weight: bold;
                display: flex;
                align-items: center;
                box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
                z-index: 9999;
                text-decoration: none;
                transition: transform 0.3s ease;
            }

            .whatsapp-float:hover {
                transform: scale(1.05);
                background-color: #128c7e;
            }

            .whatsapp-float i {
                font-size: 24px;
                margin-right: 10px;
            }

            @media (max-width: 768px) {
                .whatsapp-float span {
                    display: none;
                }

                /* En móvil solo el icono para no estorbar */
                .whatsapp-float {
                    padding: 15px;
                    border-radius: 50%;
                }

                .whatsapp-float i {
                    margin-right: 0;
                }
            }
        </style>
        <?php
    }
}
//add_action('wp_footer', 'kayros_agregar_boton_whatsapp_dinamico');

/**
 * Obtiene el rango de precios correspondiente.
 */
function kayros_obtener_rango_precio($precio)
{
    $precio = floatval($precio);

    if ($precio < 250000000) {
        return "Menos de $250 millones";
    } elseif ($precio >= 250000000 && $precio < 450000000) {
        return "Entre $250 y $450 millones";
    } elseif ($precio >= 450000000 && $precio < 800000000) {
        return "Entre $450 y $800 millones";
    } else {
        return "Más de $800 millones";
    }
}
