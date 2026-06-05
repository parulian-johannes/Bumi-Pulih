<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BPL_THEME_VERSION', '1.0.0' );
define( 'BPL_THEME_DIR', get_stylesheet_directory() );
define( 'BPL_THEME_URI', get_stylesheet_directory_uri() );

require_once BPL_THEME_DIR . '/inc/helpers.php';
require_once BPL_THEME_DIR . '/inc/custom-post-types.php';
require_once BPL_THEME_DIR . '/inc/customizer.php';
require_once BPL_THEME_DIR . '/inc/starter-content.php';

function bpl_theme_setup() {
	load_child_theme_textdomain( 'bumi-pulih-lestari', BPL_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style' ) );
	add_theme_support( 'custom-logo', array( 'height' => 120, 'width' => 360, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'bumi-pulih-lestari' ),
			'footer'  => __( 'Footer Menu', 'bumi-pulih-lestari' ),
		)
	);

	add_image_size( 'bpl-card', 900, 650, true );
	add_image_size( 'bpl-portrait', 700, 900, true );
}
add_action( 'after_setup_theme', 'bpl_theme_setup' );
add_action( 'after_switch_theme', 'bpl_seed_starter_content' );

function bpl_enqueue_assets() {
	$parent_version = wp_get_theme( get_template() )->get( 'Version' );

	wp_enqueue_style( 'bpl-parent-style', get_template_directory_uri() . '/style.css', array(), $parent_version );
	$main_css_path = BPL_THEME_DIR . '/assets/css/main.css';
	$main_css_version = file_exists( $main_css_path ) ? filemtime( $main_css_path ) : BPL_THEME_VERSION;
	wp_enqueue_style( 'bpl-main-style', BPL_THEME_URI . '/assets/css/main.css', array( 'bpl-parent-style' ), $main_css_version );

	wp_enqueue_script( 'jquery' );
	$main_js_path = BPL_THEME_DIR . '/assets/js/main.js';
	$main_js_version = file_exists( $main_js_path ) ? filemtime( $main_js_path ) : BPL_THEME_VERSION;
	wp_enqueue_script( 'bpl-main-script', BPL_THEME_URI . '/assets/js/main.js', array( 'jquery' ), $main_js_version, true );

	wp_localize_script(
		'bpl-main-script',
		'bplTheme',
		array(
			'ajaxUrl'          => admin_url( 'admin-post.php' ),
			'homeUrl'          => home_url( '/' ),
			'whatsappLink'     => bpl_get_whatsapp_link(),
			'scrollOffset'     => 84,
			'contactAnchor'    => '#contact-us',
			'primaryColor'     => '#1c2fb4',
			'successMessage'   => __( 'Terima kasih. Pesan Anda sudah terkirim.', 'bumi-pulih-lestari' ),
			'errorMessage'     => __( 'Maaf, pesan belum bisa dikirim. Silakan coba lagi.', 'bumi-pulih-lestari' ),
			'projectFilterText' => __( 'Filter proyek', 'bumi-pulih-lestari' ),
			'showAllText'      => __( 'Semua', 'bumi-pulih-lestari' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'bpl_enqueue_assets' );

function bpl_handle_contact_form() {
	if ( ! isset( $_POST['bpl_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bpl_contact_nonce'] ) ), 'bpl_contact_form' ) ) {
		bpl_redirect_contact_form( 'error', __( 'Validasi form gagal.', 'bumi-pulih-lestari' ) );
	}

	$name     = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email    = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone    = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$company  = isset( $_POST['company'] ) ? sanitize_text_field( wp_unslash( $_POST['company'] ) ) : '';
	$message  = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';
	$website  = isset( $_POST['website'] ) ? sanitize_text_field( wp_unslash( $_POST['website'] ) ) : '';
	$referrer = wp_get_referer() ? wp_get_referer() : home_url( '/' );

	if ( '' !== $website ) {
		bpl_redirect_contact_form( 'success', __( 'Terima kasih. Pesan Anda sudah diproses.', 'bumi-pulih-lestari' ), $referrer );
	}

	if ( '' === $name || '' === $email || '' === $message ) {
		bpl_redirect_contact_form( 'error', __( 'Nama, email, dan pesan wajib diisi.', 'bumi-pulih-lestari' ), $referrer );
	}

	$to      = bpl_get_contact_email();
	$subject = sprintf( '[%s] Pesan baru dari formulir kontak', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) );
	$body    = '<h2>Pesan Baru Website</h2>';
	$body   .= '<p><strong>Nama:</strong> ' . esc_html( $name ) . '</p>';
	$body   .= '<p><strong>Email:</strong> ' . esc_html( $email ) . '</p>';
	$body   .= '<p><strong>Telepon/WA:</strong> ' . esc_html( $phone ) . '</p>';
	$body   .= '<p><strong>Perusahaan:</strong> ' . esc_html( $company ) . '</p>';
	$body   .= '<p><strong>Pesan:</strong><br>' . nl2br( esc_html( $message ) ) . '</p>';

	$headers = array(
		'Content-Type: text/html; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	$sent = wp_mail( $to, $subject, $body, $headers );

	if ( $sent ) {
		bpl_redirect_contact_form( 'success', __( 'Terima kasih. Pesan Anda sudah terkirim.', 'bumi-pulih-lestari' ), $referrer );
	}

	bpl_redirect_contact_form( 'error', __( 'Email gagal dikirim. Silakan coba lagi.', 'bumi-pulih-lestari' ), $referrer );
}
add_action( 'admin_post_nopriv_bpl_contact_submit', 'bpl_handle_contact_form' );
add_action( 'admin_post_bpl_contact_submit', 'bpl_handle_contact_form' );

function bpl_redirect_contact_form( $status, $message, $redirect_to = '' ) {
	if ( '' === $redirect_to ) {
		$redirect_to = wp_get_referer() ? wp_get_referer() : home_url( '/' );
	}

	$url = add_query_arg(
		array(
			'bpl_status'  => rawurlencode( $status ),
			'bpl_message' => rawurlencode( $message ),
		),
		$redirect_to
	);

	wp_safe_redirect( $url );
	exit;
}
