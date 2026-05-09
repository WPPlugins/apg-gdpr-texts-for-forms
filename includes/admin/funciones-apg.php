<?php
/**
 * Core admin functions for APG GDPR texts for forms.
 *
 * Contiene las funciones auxiliares para cargar textos, estilos, enlaces y validaciones del plugin.
 *
 * @package APG_GDPR_texts_for_forms
 */

// Igual no deberías poder abrirme.
defined( 'ABSPATH' ) || exit;

// CSS predeterminado.
$apg_rgpd_css   = '
/* APG GDPR texts for forms */
.RGPD li {
	font-size: 80%;
}
.RGPD .datos {
	font-size: 100%;
}
.RGPD .datos > span {
	cursor: pointer;
}
.RGPD .informacion {
	display: none;  
}
';

// Configuración del plugin.
$apg_rgpd_settings  = get_option( 'apg_rgpd' );

/**
 * Devuelve una versión traducida de un valor guardado en opciones a través de WPML.
 *
 * @param string $valor Valor original almacenado.
 * @param string $clave Clave dentro de la opción 'apg_rgpd'.
 * @return string Valor traducido si existe, o el original.
 */
function apg_rgpd_traducir_opcion( $valor, $clave ) {
	// WPML registra las cadenas de opciones en el dominio admin_texts_{option}.
	$nombre = "[apg_rgpd]{$clave}";

	// Si WPML no está activo, apply_filters devolverá el mismo valor.
	return apply_filters( 'wpml_translate_single_string', $valor, 'admin_texts_apg_rgpd', $nombre );
}

/**
 * Devuelve los datos básicos del plugin (nombre, URLs, soporte).
 *
 * @return array Datos del plugin.
 */
function apg_rgpd_textos() {
	return array(
		'plugin'      => esc_attr__( 'APG GDPR texts for forms', 'apg-gdpr-texts-for-forms' ),
		'plugin_uri'  => 'apg-gdpr-texts-for-forms',
		'donacion'    => 'https://artprojectgroup.es/tienda/donacion',
		'soporte'     => 'https://artprojectgroup.es/tienda/soporte-tecnico',
		'plugin_url'  => 'https://artprojectgroup.es/plugins-para-wordpress/apg-textos-rgpd-para-formularios',
		'ajustes'     => 'options-general.php?page=apg-gdpr-texts-for-forms',
		'puntuacion'  => 'https://wordpress.org/support/view/plugin-reviews/apg-gdpr-texts-for-forms',
	);
}

/**
 * Devuelve los textos por defecto o los configurados por el usuario para el bloque RGPD.
 *
 * @global array $apg_rgpd_settings Configuración almacenada del plugin.
 * @return array Lista de textos traducibles para los diferentes contextos (comentarios, woocommerce, contacto, etc.).
 */
function apg_rgpd_dame_textos() {
	global $apg_rgpd_settings;

	// Resolver valor guardado o fallback y traducirlo si WPML tiene una versión.
	$valor = static function ( $clave, $fallback ) use ( $apg_rgpd_settings ) {
		$guardado = isset( $apg_rgpd_settings[ $clave ] ) ? $apg_rgpd_settings[ $clave ] : $fallback;

		return apg_rgpd_traducir_opcion( $guardado, $clave );
	};

	return array(
		'titulo'      => esc_attr( $valor( 'titulo', esc_attr__( 'DATA PROTECTION', 'apg-gdpr-texts-for-forms' ) ) ),
		'conformidad' => esc_attr( $valor( 'conformidad', esc_attr__( 'In accordance with data protection regulations, we provide you with the following processing information', 'apg-gdpr-texts-for-forms' ) ) ),
		'responsable' => esc_attr( $valor( 'responsable', esc_attr__( 'Responsible', 'apg-gdpr-texts-for-forms' ) ) ),
		'empresa'     => esc_attr( $valor( 'empresa', get_bloginfo( 'name' ) ) ),
		'fines'       => esc_attr( $valor( 'fines', esc_attr__( 'Treatment purposes', 'apg-gdpr-texts-for-forms' ) ) ),
		'comentarios' => esc_attr( $valor( 'comentarios', esc_attr__( 'blog subscription management and comment moderation.', 'apg-gdpr-texts-for-forms' ) ) ),
		'woocommerce' => esc_attr( $valor( 'woocommerce', esc_attr__( 'order processing or service activation, as well as related information.', 'apg-gdpr-texts-for-forms' ) ) ),
		'contacto'    => esc_attr( $valor( 'contacto', esc_attr__( 'to respond to queries or any type of request made by the user through any of the forms of contact that are made available on the website. Sending communications of products or services (with your consent).', 'apg-gdpr-texts-for-forms' ) ) ),
		'derechos'    => esc_attr( $valor( 'derechos', esc_attr__( 'Your rights', 'apg-gdpr-texts-for-forms' ) ) ),
		'acceso'      => esc_attr(
			$valor(
				'acceso',
				/* translators: Privacy Policy. */
				sprintf( esc_attr__( 'access, rectification, portability, deletion, limitation and opposition. More information about the treatment in the %s.', 'apg-gdpr-texts-for-forms' ), '[privacy_policy]' )
			)
		),
		'checkbox'    => esc_attr( $valor( 'checkbox', esc_attr__( 'I accept the processing of my data for the purposes described.', 'apg-gdpr-texts-for-forms' ) ) ),
		'validacion'  => esc_attr( $valor( 'validacion', esc_attr__( 'You must accept the Privacy Policy.', 'apg-gdpr-texts-for-forms' ) ) ),
		'cuenta'      => esc_attr( $valor( 'cuenta', esc_attr__( 'Delete account', 'apg-gdpr-texts-for-forms' ) ) ),
		'seguro'      => esc_attr( $valor( 'seguro', esc_attr__( 'Are you sure you want to delete your account? Remember that this action is irreversible.', 'apg-gdpr-texts-for-forms' ) ) ),
	);
}

/**
 * Muestra un aviso de error si no se ha configurado la página de privacidad.
 *
 * @return void
 */
function apg_rgpd_requiere_pagina() {
	if ( empty( apg_rgpd_privacy_link() ) ) {
		// Variables.
		$apg_rgpd = apg_rgpd_textos();

		echo '<div class="notice notice-error is-dismissible" id="wc-apg-nifcifnie-field"><h3>' . esc_attr( $apg_rgpd['plugin'] ) . '</h3><h4>';
		echo sprintf(
			/* translators: 1: Privacy settings link. 2: Plugin settings link. */
			esc_attr__( 'Please configure the privacy page under %1$s or set a page/URL in %2$s.', 'apg-gdpr-texts-for-forms' ),
			'<a href="' . esc_url( admin_url( 'options-privacy.php' ) ) . '">' . esc_attr__( 'Privacy', 'apg-gdpr-texts-for-forms' ) . '</a>',
			'<a href="' . esc_url( admin_url( 'options-general.php?page=apg-gdpr-texts-for-forms' ) ) . '">' . esc_attr__( 'this plugin', 'apg-gdpr-texts-for-forms' ) . '</a>'
		);
		echo '</h4></div>';
	}
}
add_action( 'admin_notices', 'apg_rgpd_requiere_pagina' );

/**
 * Añade enlaces personalizados (donación, redes, soporte) en la fila del plugin en la lista de plugins.
 *
 * @param array  $enlaces Enlaces existentes del plugin.
 * @param string $archivo Archivo base del plugin.
 * @return array Enlaces actualizados.
 */
function apg_rgpd_enlaces( $enlaces, $archivo ) {
	// Variables.
	$apg_rgpd = apg_rgpd_textos();

	if ( $archivo === DIRECCION_apg_rgpd ) {
		$plugin     = apg_rgpd_plugin( $apg_rgpd['plugin_uri'] );
		$enlaces[]  = '<a href="' . esc_url( $apg_rgpd['donacion'] ) . '" target="_blank" title="' . esc_attr__( 'Make a donation by ', 'apg-gdpr-texts-for-forms' ) . 'APG"><span class="genericon genericon-cart"></span></a>';
		$enlaces[]  = '<a href="' . esc_url( $apg_rgpd['plugin_url'] ) . '" target="_blank" title="' . esc_attr( $apg_rgpd['plugin'] ) . '"><strong class="artprojectgroup">APG</strong></a>';
		$enlaces[]  = '<a href="https://www.facebook.com/artprojectgroup" title="' . esc_attr__( 'Follow us on ', 'apg-gdpr-texts-for-forms' ) . 'Facebook" target="_blank"><span class="genericon genericon-facebook-alt"></span></a> <a href="https://x.com/artprojectgroup" title="' . esc_attr__( 'Follow us on ', 'apg-gdpr-texts-for-forms' ) . 'X" target="_blank"><span class="genericon genericon-x"></span></a> <a href="https://es.linkedin.com/in/artprojectgroup" title="' . esc_attr__( 'Follow us on ', 'apg-gdpr-texts-for-forms' ) . 'LinkedIn" target="_blank"><span class="genericon genericon-linkedin"></span></a>';
		$enlaces[]  = '<a href="https://profiles.wordpress.org/artprojectgroup/" title="' . esc_attr__( 'More plugins on ', 'apg-gdpr-texts-for-forms' ) . 'WordPress" target="_blank"><span class="genericon genericon-wordpress"></span></a>';
		$enlaces[]  = '<a href="mailto:info@artprojectgroup.es" title="' . esc_attr__( 'Contact with us by ', 'apg-gdpr-texts-for-forms' ) . 'e-mail"><span class="genericon genericon-mail"></span></a>';
		$enlaces[]  = $plugin;
	}

	return $enlaces;
}
add_filter( 'plugin_row_meta', 'apg_rgpd_enlaces', 10, 2 );

/**
 * Añade enlaces directos a Ajustes y Soporte en la página de plugins.
 *
 * @param array $enlaces Enlaces actuales.
 * @return array Enlaces con los accesos añadidos.
 */
function apg_rgpd_enlace_de_ajustes( $enlaces ) { 
	// Variables.
	$apg_rgpd = apg_rgpd_textos();

	$enlaces_de_ajustes = array(
		'<a href="' . esc_url( $apg_rgpd['ajustes'] ) . '" title="' . esc_attr__( 'Settings of ', 'apg-gdpr-texts-for-forms' ) . esc_attr( $apg_rgpd['plugin'] ) . '">' . esc_attr__( 'Settings', 'apg-gdpr-texts-for-forms' ) . '</a>',
		'<a href="' . esc_url( $apg_rgpd['soporte'] ) . '" title="' . esc_attr__( 'Support of ', 'apg-gdpr-texts-for-forms' ) . esc_attr( $apg_rgpd['plugin'] ) . '">' . esc_attr__( 'Support', 'apg-gdpr-texts-for-forms' ) . '</a>',
	);
	foreach ( $enlaces_de_ajustes as $enlace_de_ajustes ) {
		array_unshift( $enlaces, $enlace_de_ajustes );
	}

	return $enlaces;
}
$plugin = DIRECCION_apg_rgpd;
add_filter( "plugin_action_links_$plugin", 'apg_rgpd_enlace_de_ajustes' );

/**
 * Recupera información del plugin desde la API de WordPress.org, incluyendo valoración y número de votos.
 *
 * @param string $nombre Slug del plugin en WordPress.org.
 * @return string HTML con las estrellas de valoración.
 */
function apg_rgpd_plugin( $nombre ) {
	// Variables.
	$apg_rgpd = apg_rgpd_textos();

	$respuesta = get_transient( 'apg_rgpd_plugin' );
	if ( $respuesta === false ) {
		$respuesta = wp_remote_get( 'https://api.wordpress.org/plugins/info/1.2/?action=plugin_information&request[slug]=' . $nombre  );
		set_transient( 'apg_rgpd_plugin', $respuesta, 24 * HOUR_IN_SECONDS );
	}
	if ( ! is_wp_error( $respuesta ) ) {
		$plugin = json_decode( wp_remote_retrieve_body( $respuesta ) );
	} else {
		/* translators: Plugin name. */
		return '<a title="' . sprintf( esc_attr__( 'Please, rate %s:', 'apg-gdpr-texts-for-forms' ), $apg_rgpd['plugin'] ) . '" href="' . esc_url( $apg_rgpd['puntuacion'] ) . '?rate=5#postform" class="estrellas">' . esc_attr__( 'Unknown rating', 'apg-gdpr-texts-for-forms' ) . '</a>';
	}

	$rating = array(
		'rating' => isset( $plugin->rating ) ? $plugin->rating : 0,
		'type'   => 'percent',
		'number' => isset( $plugin->num_ratings ) ? $plugin->num_ratings : 0,
	);
	ob_start();
	wp_star_rating( $rating );
	$estrellas = ob_get_contents();
	ob_end_clean();
	/* translators: Plugin name. */
	return '<a title="' . sprintf( esc_attr__( 'Please, rate %s:', 'apg-gdpr-texts-for-forms' ), $apg_rgpd['plugin'] ) . '" href="' . esc_url( $apg_rgpd['puntuacion'] ) . '?rate=5#postform" class="estrellas">' . $estrellas . '</a>';
}

/**
 * Encola la hoja de estilo y habilita el editor de código CSS en la página de ajustes del plugin.
 *
 * @return void
 */
function apg_rgpd_estilo() {
	if ( isset( $_SERVER['REQUEST_URI'] ) ) {
		$request_uri = sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) );

		if ( strpos( $request_uri, 'apg-gdpr-texts-for-forms' ) !== false || strpos( $request_uri, 'plugins.php' ) !== false ) {
			wp_register_style( 'apg_rgpd_hoja_de_estilo', plugins_url( 'assets/css/style.css', DIRECCION_apg_rgpd ), array(), VERSION_apg_rgpd ); // Carga la hoja de estilo.
			wp_enqueue_style( 'apg_rgpd_hoja_de_estilo' ); // Carga la hoja de estilo global.
		}

		if ( strpos( $request_uri, 'apg-gdpr-texts-for-forms' ) !== false ) { // Añade el editor de código CSS.
			if ( wp_script_is( 'selectWoo', 'registered' ) ) {
				$select_handle = 'selectWoo';
			} else {
				if ( ! wp_script_is( 'select2', 'registered' ) ) {
					wp_register_script( 'select2', plugins_url( 'assets/js/select2.min.js', DIRECCION_apg_rgpd ), array( 'jquery' ), '4.0.13', true );
				}
				$select_handle = 'select2';
			}
			wp_enqueue_script( $select_handle );

			if ( ! wp_style_is( 'select2', 'registered' ) ) {
				wp_register_style( 'select2', plugins_url( 'assets/css/select2.min.css', DIRECCION_apg_rgpd ), array(), '4.0.13' );
			}
			wp_enqueue_style( 'select2' );

			$js = "
			jQuery(document).ready(function($) {
				var \$select = $('#apg_rgpd_privacy_page_id');
				var \$customRow = $('.apg-privacy-custom-url');

				if (\$select.length) {
					if (\$.fn.selectWoo) {
						\$select.selectWoo({ width: 'resolve' });
					} else if (\$.fn.select2) {
						\$select.select2({ width: 'resolve' });
					}

					\$select.on('change', function() {
						\$customRow.toggle(\$(this).val() === 'custom');
					});
				}

				var \$mostrarTextos  = $('#apg_rgpd_mostrar_textos');
				var \$textosRows    = $('.apg-textos-row');
				var \$cssInfo       = $('#apg-css-info');
				var \$shortcodeInfo = $('#apg-shortcode-info');

				function apg_toggle_textos() {
					var on = \$mostrarTextos.is(':checked');
					\$textosRows.toggle(on);
					\$cssInfo.toggle(on);
					\$shortcodeInfo.toggle(on);
				}

				if (\$mostrarTextos.length) {
					apg_toggle_textos();
					\$mostrarTextos.on('change', apg_toggle_textos);
				}
			});
			";

			wp_add_inline_script( 'jquery', $js );

			$configuracion = wp_enqueue_code_editor( array( 'type' => 'text/css' ) );
			if ( false === $configuracion ) {
				return;
			}
			wp_add_inline_script(
				'code-editor',
				sprintf( 'jQuery( function() { if ( document.getElementById( "code_editor_page_css" ) ) { wp.codeEditor.initialize( "code_editor_page_css", %s ); } } );', wp_json_encode( $configuracion ) )
			);
		}
	}
}
add_action( 'admin_enqueue_scripts', 'apg_rgpd_estilo', 20 );
