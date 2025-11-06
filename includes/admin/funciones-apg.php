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
 * Devuelve los datos básicos del plugin (nombre, URLs, soporte).
 *
 * @return array Datos del plugin.
 */
function apg_rgpd_textos() {
    return [ 	
        'plugin' 		=> esc_attr__( 'APG GDPR texts for forms', 'apg-gdpr-texts-for-forms' ), 
        'plugin_uri' 	=> 'apg-gdpr-texts-for-forms', 
        'donacion' 		=> 'https://artprojectgroup.es/tienda/donacion',
        'soporte' 		=> 'https://artprojectgroup.es/tienda/soporte-tecnico',
        'plugin_url' 	=> 'https://artprojectgroup.es/plugins-para-wordpress/apg-textos-rgpd-para-formularios', 
        'ajustes' 		=> 'options-general.php?page=apg-gdpr-texts-for-forms', 
        'puntuacion' 	=> 'https://wordpress.org/support/view/plugin-reviews/apg-gdpr-texts-for-forms'
    ];    
}

/**
 * Devuelve los textos por defecto o los configurados por el usuario para el bloque RGPD.
 *
 * @global array $apg_rgpd_settings Configuración almacenada del plugin.
 * @return array Lista de textos traducibles para los diferentes contextos (comentarios, woocommerce, contacto, etc.).
 */
function apg_rgpd_dame_textos() {
    global $apg_rgpd_settings;
    
    return [
        'titulo'        => ( isset( $apg_rgpd_settings[ 'titulo' ] ) ) ? esc_attr( $apg_rgpd_settings[ 'titulo' ] ) : esc_attr__( 'DATA PROTECTION', 'apg-gdpr-texts-for-forms' ),
        'conformidad'   => ( isset( $apg_rgpd_settings[ 'conformidad' ] ) ) ? esc_attr( $apg_rgpd_settings[ 'conformidad' ] ) : esc_attr__( 'In accordance with data protection regulations, we provide you with the following processing information', 'apg-gdpr-texts-for-forms' ),
        'responsable'   => ( isset( $apg_rgpd_settings[ 'responsable' ] ) ) ? esc_attr( $apg_rgpd_settings[ 'responsable' ] ) : esc_attr__( 'Responsible', 'apg-gdpr-texts-for-forms' ),
        'empresa'       => ( isset( $apg_rgpd_settings[ 'empresa' ] ) ) ? esc_attr( $apg_rgpd_settings[ 'empresa' ] ) : get_bloginfo( 'name' ),
        'fines'         => ( isset( $apg_rgpd_settings[ 'fines' ] ) ) ? esc_attr( $apg_rgpd_settings[ 'fines' ] ) : esc_attr__( 'Treatment purposes', 'apg-gdpr-texts-for-forms' ),
        'comentarios'   => ( isset( $apg_rgpd_settings[ 'comentarios' ] ) ) ? esc_attr( $apg_rgpd_settings[ 'comentarios' ] ) : esc_attr__( 'blog subscription management and comment moderation.', 'apg-gdpr-texts-for-forms' ),
        'woocommerce'   => ( isset( $apg_rgpd_settings[ 'woocommerce' ] ) ) ? esc_attr( $apg_rgpd_settings[ 'woocommerce' ] ) : esc_attr__( 'order processing or service activation, as well as related information.', 'apg-gdpr-texts-for-forms' ),
        'contacto'      => ( isset( $apg_rgpd_settings[ 'contacto' ] ) ) ? esc_attr( $apg_rgpd_settings[ 'contacto' ] ) : esc_attr__( 'To respond to queries or any type of request made by the user through any of the forms of contact that are made available on the website. Sending communications of products or services (with your consent).', 'apg-gdpr-texts-for-forms' ),
        'derechos'      => ( isset( $apg_rgpd_settings[ 'derechos' ] ) ) ? esc_attr( $apg_rgpd_settings[ 'derechos' ] ) : esc_attr__( 'Your rights', 'apg-gdpr-texts-for-forms' ),
        'acceso'        => ( isset( $apg_rgpd_settings[ 'acceso' ] ) ) ? esc_attr( $apg_rgpd_settings[ 'acceso' ] ) : /* translators: Privacy Policy. */ sprintf( esc_attr__( 'access, rectification, portability, deletion, limitation and opposition. More information about the treatment in the %s.', 'apg-gdpr-texts-for-forms' ), '[privacy_policy]' ),
        'checkbox'		=> ( isset( $apg_rgpd_settings[ 'checkbox' ] ) ) ? esc_attr( $apg_rgpd_settings[ 'checkbox' ] ) : esc_attr__( 'I accept the processing of my data for the purposes described.', 'apg-gdpr-texts-for-forms' ),
        'validacion'	=> ( isset( $apg_rgpd_settings[ 'validacion' ] ) ) ? esc_attr( $apg_rgpd_settings[ 'validacion' ] ) : esc_attr__( 'You must accept the Privacy Policy.', 'apg-gdpr-texts-for-forms' ),
        'cuenta'		=> ( isset( $apg_rgpd_settings[ 'cuenta' ] ) ) ? esc_attr( $apg_rgpd_settings[ 'cuenta' ] ) : esc_attr__( 'Delete account', 'apg-gdpr-texts-for-forms' ),
        'seguro'		=> ( isset( $apg_rgpd_settings[ 'seguro' ] ) ) ? esc_attr( $apg_rgpd_settings[ 'seguro' ] ) : esc_attr__( 'Are you sure you want to delete your account? Remember that this action is irreversible.', 'apg-gdpr-texts-for-forms' ),
    ];
}

/**
 * Muestra un aviso de error si no se ha configurado la página de privacidad.
 *
 * @return void
 */
function apg_rgpd_requiere_pagina() {
	if ( empty( get_privacy_policy_url() ) ) {
        // Variables.
        $apg_rgpd   = apg_rgpd_textos();

        echo '<div class="notice notice-error is-dismissible" id="wc-apg-nifcifnie-field"><h3>' . esc_attr( $apg_rgpd[ 'plugin' ] ) . '</h3><h4>';
        /* translators: Privacy option. */
        echo sprintf( esc_attr__( 'Please configure the privacy page under %s', 'apg-gdpr-texts-for-forms' ), '<a href="' . esc_url( admin_url( 'options-privacy.php' ) ) . '">' . esc_attr__( 'Privacy', 'apg-gdpr-texts-for-forms' ) . '</a> and make sure it\'s published before setting up this plugin.' );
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
    $apg_rgpd   = apg_rgpd_textos();

	if ( $archivo == DIRECCION_apg_rgpd ) {
		$plugin		= apg_rgpd_plugin( $apg_rgpd[ 'plugin_uri' ] );
		$enlaces[]	= '<a href="' . $apg_rgpd[ 'donacion' ] . '" target="_blank" title="' . esc_attr__( 'Make a donation by ', 'apg-gdpr-texts-for-forms' ) . 'APG"><span class="genericon genericon-cart"></span></a>';
		$enlaces[]	= '<a href="'. $apg_rgpd[ 'plugin_url' ] . '" target="_blank" title="' . $apg_rgpd[ 'plugin' ] . '"><strong class="artprojectgroup">APG</strong></a>';
		$enlaces[]	= '<a href="https://www.facebook.com/artprojectgroup" title="' . esc_attr__( 'Follow us on ', 'apg-gdpr-texts-for-forms' ) . 'Facebook" target="_blank"><span class="genericon genericon-facebook-alt"></span></a> <a href="https://twitter.com/artprojectgroup" title="' . esc_attr__( 'Follow us on ', 'apg-gdpr-texts-for-forms' ) . 'Twitter" target="_blank"><span class="genericon genericon-twitter"></span></a> <a href="https://es.linkedin.com/in/artprojectgroup" title="' . esc_attr__( 'Follow us on ', 'apg-gdpr-texts-for-forms' ) . 'LinkedIn" target="_blank"><span class="genericon genericon-linkedin"></span></a>';
		$enlaces[]	= '<a href="https://profiles.wordpress.org/artprojectgroup/" title="' . esc_attr__( 'More plugins on ', 'apg-gdpr-texts-for-forms' ) . 'WordPress" target="_blank"><span class="genericon genericon-wordpress"></span></a>';
		$enlaces[]	= '<a href="mailto:info@artprojectgroup.es" title="' . esc_attr__( 'Contact with us by ', 'apg-gdpr-texts-for-forms' ) . 'e-mail"><span class="genericon genericon-mail"></span></a>';
		$enlaces[]	= apg_rgpd_plugin( $apg_rgpd[ 'plugin_uri' ] );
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
    $apg_rgpd   = apg_rgpd_textos();

	$enlaces_de_ajustes = [
		'<a href="' . $apg_rgpd[ 'ajustes' ] . '" title="' . esc_attr__( 'Settings of ', 'apg-gdpr-texts-for-forms' ) . $apg_rgpd[ 'plugin' ] .'">' . esc_attr__( 'Settings', 'apg-gdpr-texts-for-forms' ) . '</a>', 
		'<a href="' . $apg_rgpd[ 'soporte' ] . '" title="' . esc_attr__( 'Support of ', 'apg-gdpr-texts-for-forms' ) . $apg_rgpd[ 'plugin' ] .'">' . esc_attr__( 'Support', 'apg-gdpr-texts-for-forms' ) . '</a>'
	];
	foreach ( $enlaces_de_ajustes as $enlace_de_ajustes )	{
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
    $apg_rgpd   = apg_rgpd_textos();

	$respuesta	= get_transient( 'apg_rgpd_plugin' );
	if ( $respuesta === false ) {
		$respuesta = wp_remote_get( 'https://api.wordpress.org/plugins/info/1.2/?action=plugin_information&request[slug]=' . $nombre  );
		set_transient( 'apg_rgpd_plugin', $respuesta, 24 * HOUR_IN_SECONDS );
	}
	if ( ! is_wp_error( $respuesta ) ) {
        $plugin = json_decode( wp_remote_retrieve_body( $respuesta ) );
	} else {
        /* translators: Plugin name. */
        return '<a title="' . sprintf( esc_attr__( 'Please, rate %s:', 'apg-gdpr-texts-for-forms' ), $apg_rgpd[ 'plugin' ] ) . '" href="' . $apg_rgpd[ 'puntuacion' ] . '?rate=5#postform" class="estrellas">' . esc_attr__( 'Unknown rating', 'apg-gdpr-texts-for-forms' ) . '</a>';
	}

    $rating = [
	   'rating'		=> ( isset( $plugin->rating ) ) ? $plugin->rating : 0,
	   'type'		=> 'percent',
	   'number'		=> ( isset( $plugin->num_ratings ) ) ? $plugin->num_ratings : 0,
	];
	ob_start();
	wp_star_rating( $rating );
	$estrellas = ob_get_contents();
	ob_end_clean();
    /* translators: Plugin name. */
	return '<a title="' . sprintf( esc_attr__( 'Please, rate %s:', 'apg-gdpr-texts-for-forms' ), $apg_rgpd[ 'plugin' ] ) . '" href="' . $apg_rgpd[ 'puntuacion' ] . '?rate=5#postform" class="estrellas">' . $estrellas . '</a>';
}

/**
 * Encola la hoja de estilo y habilita el editor de código CSS en la página de ajustes del plugin.
 *
 * @return void
 */
function apg_rgpd_estilo() {
    if ( isset( $_SERVER[ 'REQUEST_URI' ] ) ) {
        $request_uri = sanitize_text_field( wp_unslash( $_SERVER[ 'REQUEST_URI' ] ) );

        if ( strpos( $request_uri, 'apg-gdpr-texts-for-forms' ) !== false || strpos( $request_uri, 'plugins.php' ) !== false ) {
            wp_register_style( 'apg_rgpd_hoja_de_estilo', plugins_url( 'assets/css/style.css', DIRECCION_apg_rgpd ), [], VERSION_apg_rgpd ); // Carga la hoja de estilo.
            wp_enqueue_style( 'apg_rgpd_hoja_de_estilo' ); // Carga la hoja de estilo global.
        }
        
        if ( strpos( $request_uri, 'apg-gdpr-texts-for-forms' ) !== false ) { // Añade el editor de código CSS.
            $configuracion  = wp_enqueue_code_editor( [ 'type' => 'text/css' ] );
            if ( false === $configuracion ) {
                return;
            }
            wp_add_inline_script( 
                'code-editor',
                sprintf( 'jQuery( function() { wp.codeEditor.initialize( "code_editor_page_css", %s ); } );', wp_json_encode( $configuracion ) )  
            );
        }
    }
}
add_action( 'admin_enqueue_scripts', 'apg_rgpd_estilo' );
