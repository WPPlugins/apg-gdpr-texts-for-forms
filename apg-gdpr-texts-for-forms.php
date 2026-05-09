<?php
/*
Plugin Name: APG GDPR texts for forms
Version: 0.9.0
Plugin URI: https://artprojectgroup.es/plugins-para-wordpress/apg-textos-rgpd-para-formularios
Description: Add GDPR texts for WordPress and WooCommerce forms.
Author URI: https://artprojectgroup.es/
Author: Art Project Group
License: GNU General Public License v2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
Requires at least: 5.0
Tested up to: 7.0
WC requires at least: 5.6
WC tested up to: 10.8.0

Text Domain: apg-gdpr-texts-for-forms
Domain Path: /languages

@package APG_GDPR_texts_for_forms
@category Core
@author Art Project Group
*/

// Igual no deberías poder abrirme.
defined( 'ABSPATH' ) || exit;

// Definimos constantes.
define( 'DIRECCION_apg_rgpd', plugin_basename( __FILE__ ) );
define( 'VERSION_apg_rgpd', '0.9.0' );

// Funciones generales de APG.
include_once( 'includes/admin/funciones-apg.php' );

/**
 * Carga el dominio de traducción del plugin desde la carpeta de idiomas propia.
 *
 * @return void
 */
function apg_rgpd_load_textdomain() {
	if ( ! function_exists( 'load_textdomain' ) ) {
		return;
	}

	$locale = function_exists( 'determine_locale' ) ? determine_locale() : get_locale();
	$locale = apply_filters( 'plugin_locale', $locale, 'apg-gdpr-texts-for-forms' );

	$mofile = dirname( __FILE__ ) . '/languages/apg-gdpr-texts-for-forms-' . $locale . '.mo';
	if ( is_readable( $mofile ) ) {
		load_textdomain( 'apg-gdpr-texts-for-forms', $mofile );
	}
}
add_action( 'plugins_loaded', 'apg_rgpd_load_textdomain' );

/**
 * Registra la opción de ajustes del plugin en el grupo 'apg_rgpd_settings_group'.
 *
 * @return void
 */
function apg_rgpd_registra_opciones() {
	register_setting(
		'apg_rgpd_settings_group',
		'apg_rgpd',
		array(
			'type'              => 'array',
			'sanitize_callback' => 'apg_rgpd_limpia_opciones',
		)
	);
}
add_action( 'admin_init', 'apg_rgpd_registra_opciones' );

/**
 * Sanitiza en profundidad los campos de opciones.
 *
 * @param mixed $campos Valores recibidos desde el formulario de ajustes.
 * @return array Valores saneados.
 */
function apg_rgpd_limpia_opciones( $campos ) {
	if ( ! is_array( $campos ) ) {
		return array();
	}

	$limpios = map_deep( $campos, 'sanitize_textarea_field' );

	if ( isset( $campos['privacy_page_id'] ) ) {
		$limpios['privacy_page_id'] = absint( $campos['privacy_page_id'] );
	}

	if ( isset( $campos['privacy_custom_url'] ) ) {
		$limpios['privacy_custom_url'] = esc_url_raw( $campos['privacy_custom_url'] );
	}

	$limpios['mostrar_textos'] = isset( $campos['mostrar_textos'] ) ? 1 : 0;

	return $limpios;
}

/**
 * Añade la página de ajustes del plugin al menú de Administración.
 *
 * @return void
 */
function apg_rgpd_menu_administrador() {
	add_options_page( esc_attr__( 'Adaptation to GDPR', 'apg-gdpr-texts-for-forms' ), esc_attr__( 'Adaptation to GDPR', 'apg-gdpr-texts-for-forms' ), 'manage_options', 'apg-gdpr-texts-for-forms', 'apg_rgpd_formulario' );
}
add_action( 'admin_menu', 'apg_rgpd_menu_administrador' );

/**
 * Carga la plantilla del formulario de ajustes del plugin.
 *
 * @return void
 */
function apg_rgpd_formulario() {
	include 'includes/formulario.php';
}

/**
 * Genera el bloque HTML con textos RGPD para formularios.
 *
 * @param string $tipo     Tipo de formulario ('comments'|'woocommerce'|'contact').
 * @param bool   $checkout Si se muestra en contexto de Checkout.
 * @param string $clase    Clase CSS adicional para el contenedor.
 * @return string HTML del bloque RGPD.
 */
function apg_carga_texto_rgpd( $tipo = 'contact', $checkout = false, $clase = '' ) {
	global $apg_rgpd_settings;

	$mostrar_textos = ! isset( $apg_rgpd_settings['mostrar_textos'] ) || (bool) $apg_rgpd_settings['mostrar_textos'];
	if ( ! $mostrar_textos ) {
		return '';
	}

	// Variables.
	$textos = apg_rgpd_dame_textos();

	// Carga el CSS y JavaScript necesario.
	add_action( 'wp_enqueue_scripts', 'apg_rgpd_enqueue_assets' );

	// Clases.
	$checkout = $checkout ? ' checkout' : '';
	$clase    = $clase ? " $clase" : '';

	// Texto común.
	$rgpd  = '<div class="RGPD' . $clase . '">';
	$rgpd .= '<p class="datos' . $checkout . '"><strong>' . esc_attr( $textos['titulo'] ) . ':</strong> ' . esc_attr( $textos['conformidad'] ) . ': <span>(+)</span></p>';
	$rgpd .= '<ul class="informacion' . $checkout . '"><li><strong>' . esc_attr( $textos['responsable'] ) . ': </strong>' . esc_attr( $textos['empresa'] ) . '.</li>';
	// Cambia la línea según el tipo de formulario.
	if ( 'comments' === $tipo ) {
		$rgpd .= '<li><strong>' . esc_attr( $textos['fines'] ) . ': </strong>' . esc_attr( $textos['comentarios'] ) . '</li>';
	} elseif ( 'woocommerce' === $tipo ) {
		$rgpd .= '<li><strong>' . esc_attr( $textos['fines'] ) . ': </strong>' . esc_attr( $textos['woocommerce'] ) . '</li>';
	} elseif ( 'contact' === $tipo ) {
		$rgpd .= '<li><strong>' . esc_attr( $textos['fines'] ) . ': </strong>' . esc_attr( $textos['contacto'] ) . '</li>';
	}
	// Texto común.
	$rgpd .= '<li><strong>' . esc_attr( $textos['derechos'] ) . ': </strong>' . apg_rgpd_reemplaza_enlace( esc_attr( $textos['acceso'] ) ) . '</li></ul>';
	$rgpd .= '</div>';

	return $rgpd;
}
add_action( 'after_setup_theme', 'apg_carga_texto_rgpd' );

/**
 * Devuelve el enlace HTML a la política de privacidad según la configuración.
 *
 * @return string Enlace HTML o cadena vacía si no hay URL disponible.
 */
function apg_rgpd_privacy_link() {
	global $apg_rgpd_settings;

	$default_link = get_the_privacy_policy_link();
	if ( ! empty( $default_link ) ) {
		return $default_link;
	}

	$custom_url = isset( $apg_rgpd_settings['privacy_custom_url'] ) ? esc_url( $apg_rgpd_settings['privacy_custom_url'] ) : '';
	$page_id    = isset( $apg_rgpd_settings['privacy_page_id'] ) ? absint( $apg_rgpd_settings['privacy_page_id'] ) : 0;

	if ( ! empty( $custom_url ) ) {
		return '<a href="' . $custom_url . '">' . esc_html__( 'Privacy Policy', 'apg-gdpr-texts-for-forms' ) . '</a>';
	}

	if ( $page_id ) {
		$page_url = get_permalink( $page_id );
		if ( $page_url ) {
			$label = get_the_title( $page_id );
			$label = $label ? $label : esc_html__( 'Privacy Policy', 'apg-gdpr-texts-for-forms' );

			return '<a href="' . esc_url( $page_url ) . '">' . esc_html( $label ) . '</a>';
		}
	}

	return '';
}

/**
 * Sustituye el placeholder [privacy_policy] por el enlace a la política de privacidad.
 *
 * @param string $texto Texto de entrada que puede contener el marcador.
 * @return string Texto con el enlace sustituido.
 */
function apg_rgpd_reemplaza_enlace( $texto ) {
	return str_replace( '[privacy_policy]', apg_rgpd_privacy_link(), $texto );
}

/**
 * Registra y encola assets (CSS/JS) y añade estilos/scripts en línea para los textos RGPD.
 *
 * @return void
 */
function apg_rgpd_enqueue_assets() {
	global $apg_rgpd_settings, $apg_rgpd_css;

	// Variables.
	$textos   = apg_rgpd_dame_textos();
	$cabecera = '<strong>' . esc_attr( $textos['titulo'] ) . ':</strong> ' . esc_attr( $textos['conformidad'] ) . ':';

	// Registra el CSS.
	wp_register_style( 'apg-rgpd-style', false, array(), VERSION_apg_rgpd );

	// Registra el JavaScript.
	wp_register_script( 'apg-rgpd-script', false, array( 'jquery' ), VERSION_apg_rgpd, true );

	// Encola.
	wp_enqueue_style( 'apg-rgpd-style' );
	wp_enqueue_script( 'apg-rgpd-script' );

	// Añade el CSS en línea.
	// $apg_rgpd_css = isset( $apg_rgpd_settings['css'] ) && ! empty( $apg_rgpd_settings['css'] ) ? wp_unslash( $apg_rgpd_settings['css'] ) : wp_unslash( $apg_rgpd_css );
	wp_add_inline_style( 'apg-rgpd-style', wp_unslash( $apg_rgpd_css ) );

	// Añade el JavaScript en línea.
	$js = "
    // RGPD en los formularios.
    jQuery(document).ready(function($) {
        $('.RGPD p.datos').off('click').on('click', function() {
            // General.
            $(this).next('.RGPD ul.informacion').toggle();
            $(this).html($(this).next('.RGPD ul.informacion').is(':visible') || $(this).parent().next('.RGPD ul.informacion').is(':visible') ? '{$cabecera} <span>(-)</span>' : '{$cabecera} <span>(+)</span>');
            // Comentarios y valoraciones de productos.
            $(this).parent().next('.RGPD ul.informacion').toggle();
        });
    });
    ";
	wp_add_inline_script( 'apg-rgpd-script', $js );
}

/**
 * Guarda en un transitorio semanal el HTML del formulario de Jetpack para reutilizarlo.
 *
 * @param string $jetpack Marcup original de Jetpack.
 * @return void
 */
function apg_rgpd_sobrescribiendo_jetpack( $jetpack ) {
	// Genera un temporal semanal.
	if ( false === get_transient( 'apg_rgpd_jetpack' ) ) {
		set_transient( 'apg_rgpd_jetpack', $jetpack, WEEK_IN_SECONDS );
	}
}
add_filter( 'jetpack_comment_subscription_form', 'apg_rgpd_sobrescribiendo_jetpack' );

/**
 * Indica si la integración de comentarios nativa debe desactivarse por wpDiscuz.
 *
 * @return bool True cuando se detecta wpDiscuz activo o en el contexto de envío.
 */
function apg_rgpd_usa_wpdiscuz() {
	// Detección por constantes/clases del plugin.
	if ( defined( 'WPDISCUZ_VERSION' ) || defined( 'WPDISCUZ_DIR_PATH' ) || class_exists( 'WpdiscuzCore' ) ) {
		return true;
	}

	// Detección por petición AJAX típica de wpDiscuz.
	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- Detección de contexto, sin persistencia.
	$action = isset( $_POST['action'] ) ? sanitize_key( wp_unslash( $_POST['action'] ) ) : '';
	if ( 'wpdaddcomment' === $action ) {
		return true;
	}

	return false;
}

/**
 * Indica si APG debe gestionar los comentarios nativos de WordPress.
 *
 * @return bool
 */
function apg_rgpd_gestiona_comentarios_nativos() {
	$gestiona = ! apg_rgpd_usa_wpdiscuz();

	/**
	 * Permite forzar (o desactivar) la integración en comentarios nativos.
	 *
	 * @param bool $gestiona Estado calculado.
	 */
	return (bool) apply_filters( 'apg_rgpd_gestiona_comentarios_nativos', $gestiona );
}

/**
 * Inserta textos y checkbox de privacidad en el formulario de comentarios.
 *
 * @param string $boton HTML del botón de enviar del formulario.
 * @return string HTML de campos de privacidad seguido del botón original.
 */
function apg_rgpd_campos_comentarios( $boton ) {
	if ( ! apg_rgpd_gestiona_comentarios_nativos() ) {
		return $boton;
	}

	// Variables.
	$textos = apg_rgpd_dame_textos();

	$campos  = get_transient( 'apg_rgpd_jetpack' );
	$campos .= apg_carga_texto_rgpd( 'comments' );
	$campos .= '<p class="comment-form-privacy"><input type="checkbox" name="privacy" id="privacy" value="privacy-key" style="width: auto; -moz-appearance: checkbox; -webkit-appearance: checkbox;" class="privacyBox" aria-required="true" required="required" /> ';
	$campos .= '<label class="privacy-label" id="privacy-label" for="privacy">' . esc_attr( $textos['checkbox'] ) . ' <span class="required">*</span></label></label>';
	$campos .= '</p>';

	return $campos . $boton;
}
add_filter( 'comment_form_submit_field', 'apg_rgpd_campos_comentarios' );

/**
 * Valida que el usuario haya aceptado la política de privacidad en comentarios.
 *
 * @return void
 */
function apg_valida_comentario() {
	if ( ! apg_rgpd_gestiona_comentarios_nativos() ) {
		return;
	}

	// Variables.
	$textos = apg_rgpd_dame_textos();

	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- No se puede usar nonce en este contexto controlado
	if ( ! isset( $_POST['privacy'] ) || 'privacy-key' !== $_POST['privacy'] ) {
		wp_die(
			'<p><strong>Error</strong>: ' . esc_attr( $textos['validacion'] ) . '</p>',
			esc_attr__( 'Comment Submission Failure', 'apg-gdpr-texts-for-forms' ),
			array(
				'response'  => 'require_valid_privacy',
				'back_link' => true,
			)
		);
	}
}
add_action( 'pre_comment_on_post', 'apg_valida_comentario', 10 );

/*
WooCommerce
*/
// ¿Está activo WooCommerce?
include_once( ABSPATH . 'wp-admin/includes/plugin.php' );
if ( is_plugin_active( 'woocommerce/woocommerce.php' ) || ( is_multisite() && is_network_only_plugin( 'woocommerce/woocommerce.php' ) ) ) {
    /**
     * Declara compatibilidad con HPOS y bloques de carrito/checkout.
     *
     * @return void
     */
	add_action(
		'before_woocommerce_init',
		function() {
			if ( class_exists( '\Automattic\WooCommerce\Utilities\FeaturesUtil' ) ) {
				\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
				\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
			}
		}
	);

    /**
     * Añade el bloque de textos RGPD y checkbox en el registro de WooCommerce.
     *
     * @return void
     */
	function apg_rgpd_registro_woocommerce() {
		// Variables.
		$textos = apg_rgpd_dame_textos();

		echo wp_kses_post( apg_carga_texto_rgpd( 'woocommerce' ) ) .
		'<p class="form-row">
            <label class="woocommerce-form__label woocommerce-form__label-for-checkbox">
                <input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox" name="privacy" id="privacy" value="privacy-key"> <span>' . esc_attr( $textos['checkbox'] ) . '</span> <abbr class="required" title="' . esc_attr__( 'required', 'apg-gdpr-texts-for-forms' ). '" style="text-decoration: none;">*</abbr>
            </label>
        </p>';
	}
	add_action( 'woocommerce_register_form', 'apg_rgpd_registro_woocommerce', 30 );

    /**
     * Valida la aceptación de privacidad en el registro de WooCommerce.
     *
     * @param WP_Error|string $validation_errors Errores previos o cadena vacía.
     * @param string          $username          Nombre de usuario propuesto.
     * @param string          $email             Email del usuario.
     * @return WP_Error Errores de validación (puede estar vacío).
     */
	function apg_rgpd_valida_registro( $validation_errors, $username, $email ) {
		// Variables.
		$textos = apg_rgpd_dame_textos();

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- No se puede usar nonce en este contexto controlado
		if ( ! isset( $_POST['privacy'] ) || 'privacy-key' !== $_POST['privacy'] ) {
			$validation_errors = new WP_Error( 'failed_verification', esc_attr( $textos['validacion'] ) );
		}

		return $validation_errors;
	}
	add_filter( 'woocommerce_registration_errors', 'apg_rgpd_valida_registro', 10, 3 );

    /**
     * Inserta textos y checkbox de privacidad en el checkout de WooCommerce (shortcode clásico).
     *
     * @return void
     */
	function apg_rgpd_checkout() {
		// Variables.
		$textos = apg_rgpd_dame_textos();

		echo wp_kses_post( apg_carga_texto_rgpd( 'woocommerce', true ) ) .
		'<div class="woocommerce-terms-and-conditions-wrapper">
            <p class="form-row validate-required">
                <label class="woocommerce-form__label woocommerce-form__label-for-checkbox checkbox">
                <input type="checkbox" class="woocommerce-form__input woocommerce-form__input-checkbox input-checkbox" name="privacy" id="privacy" value="privacy-key">
                    <span class="woocommerce-terms-and-conditions-checkbox-text">' . esc_attr( $textos['checkbox'] ) . '</span> <abbr class="required" title="' . esc_attr__( 'required', 'apg-gdpr-texts-for-forms' ). '">*</abbr>
                </label>
            </p>
        </div>';
	}
	add_action( 'woocommerce_checkout_after_terms_and_conditions', 'apg_rgpd_checkout' );

    /**
     * Valida la aceptación de privacidad en el checkout clásico de WooCommerce.
     *
     * @return void
     */
	function apg_rgpd_valida_checkout() {
		// Variables.
		$textos = apg_rgpd_dame_textos();

		// phpcs:ignore WordPress.Security.NonceVerification.Missing -- No se puede usar nonce en este contexto controlado
		if ( is_checkout() && ( ! isset( $_POST['privacy'] ) || 'privacy-key' !== $_POST['privacy'] ) ) {
			wc_add_notice( esc_attr( $textos['validacion'] ), 'error' );
		}
	}
	add_action( 'woocommerce_checkout_process', 'apg_rgpd_valida_checkout' );

    /**
     * Encola el script que gestiona el despliegue del bloque RGPD en Finalizar compra clásico.
     *
     * @return void
     */
	function apg_rgpd_enqueue_checkout_script() {
		global $apg_rgpd_settings;
		$mostrar_textos = ! isset( $apg_rgpd_settings['mostrar_textos'] ) || (bool) $apg_rgpd_settings['mostrar_textos'];
		if ( is_checkout() && $mostrar_textos ) {
			// Variables.
			$textos   = apg_rgpd_dame_textos();
			$cabecera = '<strong>' . esc_attr( $textos['titulo'] ) . ':</strong> ' . esc_attr( $textos['conformidad'] ) . ':';

			// Registra el JavaScript.
			wp_register_script( 'apg-rgpd-script-checkout', false, array( 'jquery' ), VERSION_apg_rgpd, true );

			// Añade el JavaScript en línea.
			$js = "
            // RGPD en Finalizar compra.
            function apg_rgpd_init_checkout() {
                jQuery(document.body).on('updated_checkout', function() { // Re-inicializa después de recarga AJAX.
                    apg_rgpd_bind_events();
                });

                // Inicializa en carga normal.
                apg_rgpd_bind_events();
            }
            
            function apg_rgpd_bind_events() {
                jQuery('p.checkout').off('click').on('click', function() {
                    jQuery('ul.checkout').toggle();
                    jQuery('p.checkout').html($('ul.checkout').is(':visible') ? '{$cabecera} <span>(-)</span>' : '{$cabecera} <span>(+)</span>');
                });
            }
            
            jQuery(document).ready(apg_rgpd_init_checkout);
            ";
			wp_add_inline_script( 'apg-rgpd-script-checkout', $js );

			// Encola el JavaScript en Finalizar compra.
			wp_enqueue_script( 'apg-rgpd-script-checkout' );
		}
	}
	add_action( 'wp_enqueue_scripts', 'apg_rgpd_enqueue_checkout_script' );

    /**
     * Encola y localiza el script para el checkout basado en bloques de WooCommerce.
     *
     * @return void
     */
	function apg_rgpd_checkout_block() {
		if ( is_checkout() ) {
			// Variables.
			$textos = apg_rgpd_dame_textos();

			// Registra el JavaScript.
			wp_register_script( 'apg-rgpd-script-blocks', plugin_dir_url( DIRECCION_apg_rgpd ) . 'assets/js/rgpd.js', array( 'jquery', 'wc-blocks-checkout' ), VERSION_apg_rgpd, true );

			$checkbox = apg_carga_texto_rgpd( 'woocommerce', true ) .
			'<div id="privacy-policy-checkbox" class="wc-block-components-checkbox">
                <label for="privacy_policy_checkbox">
                    <input id="privacy_policy_checkbox" name="privacy_policy_checkbox" class="wc-block-components-checkbox__input" type="checkbox" aria-invalid="false" required><svg class="wc-block-components-checkbox__mark" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 20"><path d="M9 16.2L4.8 12l-1.4 1.4L9 19 21 7l-1.4-1.4L9 16.2z"></path></svg>
                    <span class="wc-block-components-checkbox__label">' . esc_attr( $textos['checkbox'] ) . '</span>
                </label>
            </div>';

			// Pasa el contenido del checkout.
			wp_localize_script(
				'apg-rgpd-script-blocks',
				'apg_rgpd',
				array(
					'html'     => $checkbox,
					'cabecera' => '<strong>' . esc_attr( $textos['titulo'] ) . ':</strong> ' . esc_attr( $textos['conformidad'] ) . ':',
				)
			);

			// Encola el JavaScript en Bloque Finalizar compra.
			wp_enqueue_script( 'apg-rgpd-script-blocks' );
		}
	}
	add_action(
		'woocommerce_init',
		function() {
			if ( has_block( 'woocommerce/checkout', wc_get_page_id( 'checkout' ) ) ) {
				add_action( 'wp_enqueue_scripts', 'apg_rgpd_checkout_block' );
			}
		}
	);
}

/**
 * Muestra el botón de borrado de cuenta para clientes (no administradores).
 *
 * @return void
 */
function apg_rgpd_boton_borra_cuenta() {
	// Variables.
	$textos = apg_rgpd_dame_textos();

	if ( ! current_user_can( 'manage_options' ) ) {
		// Carga el JavaScript sólo si no se ha cargado antes.
		if ( ! wp_script_is( 'apg-rgpd-cuenta', 'enqueued' ) ) {
			apg_rgpd_enqueue_cuenta_script( $textos );
		}

		$borra_cuenta = add_query_arg( 'wc-api', 'wc-delete-account', home_url( '/' ) );
		$borra_cuenta = wp_nonce_url( $borra_cuenta, 'wc_delete_user' );
		?>
<a href="<?php echo esc_url( $borra_cuenta ); ?>" class="button borrar-cuenta"><?php echo esc_attr( $textos['cuenta'] ); ?></a> 
		<?php
	}
}
add_action( 'woocommerce_edit_account_form_end', 'apg_rgpd_boton_borra_cuenta', 10 );

/**
 * Encola el script que confirma el borrado de cuenta en la página de Mi cuenta.
 *
 * @param array $textos Conjunto de textos del plugin.
 * @return void
 */
function apg_rgpd_enqueue_cuenta_script( $textos ) {
	// Registra el JavaScript.
	wp_register_script( 'apg-rgpd-cuenta', false, array( 'jquery' ), VERSION_apg_rgpd, true );

	// Añade el JavaScript en línea.
	$js = "
    // Borrar cuenta.
    jQuery(document).ready(function($) {
        $('a.borrar-cuenta').on('click', function(e) {
            if (!confirm('" . esc_js( $textos['seguro'] ) . "')) {
                e.preventDefault();
            }
        });
    });
    ";
	wp_add_inline_script( 'apg-rgpd-cuenta', $js );

	// Encola.
	wp_enqueue_script( 'apg-rgpd-cuenta' );
}

/**
 * Borra la cuenta del usuario actual si supera validaciones y nonce.
 *
 * @return void
 */
function apg_rgpd_borra_cuenta() {
	if ( ! current_user_can( 'manage_options' ) ) {
		if ( check_admin_referer( 'wc_delete_user' ) ) {
			if ( file_exists( ABSPATH . 'wp-admin/includes/user.php' ) ) {
				require_once ABSPATH . 'wp-admin/includes/user.php';
			}
			wp_delete_user( get_current_user_id() );
			wp_safe_redirect( home_url() );
			exit;
		}
	} else {
		wp_safe_redirect( wc_get_page_permalink( 'myaccount' ) );
		exit;
	}
}
add_action( 'woocommerce_api_' . strtolower( 'wc-delete-account' ), 'apg_rgpd_borra_cuenta' );

/**
 * Shortcode [apg_rgpd] que renderiza el bloque de textos RGPD.
 *
 * @param array $atributos Atributos del shortcode: 'type' y 'class'.
 * @return string HTML del bloque RGPD.
 */
function apg_rgpd_shortcode( $atributos ) {
	$atributos = shortcode_atts(
		array(
		'type'    => 'contact',
		'class'   => '',
		),
		$atributos,
		'rgpd'
	);

	return apg_carga_texto_rgpd( $atributos['type'], false, $atributos['class'] );
}
add_shortcode( 'apg_rgpd', 'apg_rgpd_shortcode' );

// Hack para Contact Form 7.
add_filter( 'wpcf7_form_elements', 'do_shortcode' );

/**
 * Registra el hook de desinstalación del plugin en la activación.
 *
 * @return void
 */
function apg_rgpd_instalar() {
	register_uninstall_hook( __FILE__, 'apg_rgpd_desinstalar' );
}
register_activation_hook( __FILE__, 'apg_rgpd_instalar' );

/**
 * Limpia transitorios y borra la opción persistida del plugin.
 *
 * @return void
 */
function apg_rgpd_desinstalar() {
	delete_transient( 'apg_rgpd_plugin' );
	delete_option( 'apg_rgpd' );
}
register_uninstall_hook( __FILE__, 'apg_rgpd_desinstalar' );
