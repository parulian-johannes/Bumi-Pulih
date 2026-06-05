<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bpl_default_settings() {
	return array(
		'company_name'     => 'Bumi Pulih Lestari',
		'company_tagline'   => 'Environment consulting, advisory, dan dukungan proyek untuk membantu klien membangun dengan lebih aman, patuh, dan berkelanjutan.',
		'founded_year'     => '2025',
		'office_city'      => 'Jakarta, Indonesia',
		'contact_email'    => 'info@bumipulihlestari.com',
		'whatsapp_number'  => '6281234567890',
		'whatsapp_message' => 'Halo Bumi Pulih Lestari, saya ingin konsultasi terkait project.',
		'office_address'   => 'Jl. Contoh No. 123, Jakarta Selatan',
		'office_phone'     => '+62 21 1234 5678',
		'office_email'     => 'info@bumipulihlestari.com',
		'maps_embed_url'   => 'https://www.google.com/maps?q=Jakarta&output=embed',
		'hero_image_url'   => '',
		'hero_video_url'   => '',
		'linkedin_url'     => 'https://www.linkedin.com/',
		'instagram_url'    => 'https://www.instagram.com/',
		'youtube_url'      => 'https://www.youtube.com/',
		'year_stats'       => '15+',
		'project_stats'    => '50+',
		'city_stats'       => '3',
		'client_stats'     => '200+',
	);
}

function bpl_get_setting( $key, $fallback = '' ) {
	$defaults = bpl_default_settings();
	$value    = get_theme_mod( 'bpl_' . $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : $fallback );

	if ( '' === $value && isset( $defaults[ $key ] ) ) {
		return $defaults[ $key ];
	}

	return $value;
}

function bpl_get_contact_email() {
	$email = bpl_get_setting( 'contact_email' );
	if ( ! is_email( $email ) ) {
		$email = get_option( 'admin_email' );
	}
	return $email;
}

function bpl_get_whatsapp_number() {
	$number = preg_replace( '/[^0-9]/', '', (string) bpl_get_setting( 'whatsapp_number' ) );
	if ( '' === $number ) {
		$number = '6281234567890';
	}
	return $number;
}

function bpl_get_whatsapp_link( $message = '' ) {
	if ( '' === $message ) {
		$message = bpl_get_setting( 'whatsapp_message' );
	}

	return 'https://wa.me/' . bpl_get_whatsapp_number() . '?text=' . rawurlencode( $message );
}

function bpl_get_company_name() {
	return bpl_get_setting( 'company_name', get_bloginfo( 'name' ) );
}

function bpl_get_company_tagline() {
	return bpl_get_setting( 'company_tagline' );
}

function bpl_get_hero_media_attributes() {
	return array(
		'image' => bpl_get_setting( 'hero_image_url' ),
		'video' => bpl_get_setting( 'hero_video_url' ),
	);
}

function bpl_get_project_fallbacks() {
	return array(
		array( 'title' => 'Kajian AMDAL Kawasan Industri', 'location' => 'Karawang', 'category' => 'Environmental Advisory', 'image' => '', 'tags' => array( 'environment', 'industrial' ) ),
		array( 'title' => 'Rencana Pengelolaan Air Hujan', 'location' => 'Semarang', 'category' => 'Water & Civil', 'image' => '', 'tags' => array( 'water', 'civil' ) ),
		array( 'title' => 'Program Pemantauan Lingkungan Operasional', 'location' => 'Bekasi', 'category' => 'Monitoring', 'image' => '', 'tags' => array( 'monitoring', 'environment' ) ),
		array( 'title' => 'Roadmap ESG untuk Pengembang', 'location' => 'Jakarta', 'category' => 'Strategy', 'image' => '', 'tags' => array( 'strategy', 'sustainability' ) ),
		array( 'title' => 'Analisis Kualitas Air Sungai dan Drainase', 'location' => 'Bandung', 'category' => 'Water', 'image' => '', 'tags' => array( 'water', 'analysis' ) ),
		array( 'title' => 'Rencana Teknis Reklamasi Lahan', 'location' => 'Surabaya', 'category' => 'Reclamation', 'image' => '', 'tags' => array( 'reclamation', 'environment' ) ),
		array( 'title' => 'Due Diligence Lingkungan Akuisisi Lahan', 'location' => 'Tangerang', 'category' => 'Due Diligence', 'image' => '', 'tags' => array( 'environment', 'strategy' ) ),
		array( 'title' => 'Pendampingan Kepatuhan Operasional Pabrik', 'location' => 'Cikarang', 'category' => 'Compliance', 'image' => '', 'tags' => array( 'monitoring', 'industrial' ) ),
	);
}

function bpl_get_insight_fallbacks() {
	return array(
		array( 'title' => 'Kenapa environmental advisory mempercepat approval proyek', 'date' => '2026-04-18', 'excerpt' => 'Pendampingan sejak awal membantu tim proyek mengurangi revisi, memperjelas risiko, dan menjaga jadwal tetap realistis.', 'image' => '', 'link' => '#' ),
		array( 'title' => '5 data penting sebelum memulai studi lingkungan', 'date' => '2026-03-28', 'excerpt' => 'Baseline yang rapi membuat proses kajian lebih cepat, lebih presisi, dan lebih mudah dipresentasikan ke pemangku kepentingan.', 'image' => '', 'link' => '#' ),
		array( 'title' => 'Cara memilih strategi konsultasi untuk site industri', 'date' => '2026-03-06', 'excerpt' => 'Setiap lokasi punya risiko unik. Pendekatan terbaik dimulai dari data lapangan dan tujuan bisnis yang jelas.', 'image' => '', 'link' => '#' ),
		array( 'title' => 'Menyatukan target bisnis dan target keberlanjutan', 'date' => '2026-02-17', 'excerpt' => 'Solusi yang paling efektif biasanya bukan yang paling rumit, tetapi yang paling bisa dijalankan oleh tim proyek.', 'image' => '', 'link' => '#' ),
		array( 'title' => 'Mengelola isu lingkungan tanpa mengganggu timeline konstruksi', 'date' => '2026-01-24', 'excerpt' => 'Kuncinya ada pada perencanaan dini, data yang rapi, dan pembagian tanggung jawab yang jelas antar tim.', 'image' => '', 'link' => '#' ),
		array( 'title' => 'Apa yang perlu diawasi setelah proyek masuk fase operasional', 'date' => '2025-12-09', 'excerpt' => 'Setelah konstruksi selesai, pengawasan yang konsisten membantu menjaga performa lingkungan tetap stabil.', 'image' => '', 'link' => '#' ),
	);
}

function bpl_get_service_cards() {
	return array(
		array( 'icon' => '⟡', 'title' => 'Kajian Lingkungan', 'description' => 'Penyusunan studi, dokumen, dan baseline lingkungan yang rapi, relevan, dan siap dipakai untuk pengambilan keputusan.' ),
		array( 'icon' => '◌', 'title' => 'Manajemen Proyek', 'description' => 'Koordinasi scope, jadwal, biaya, dan risiko agar implementasi berjalan efisien dari awal sampai selesai.' ),
		array( 'icon' => '⟊', 'title' => 'Civil & Infrastructure', 'description' => 'Dukungan teknis untuk infrastruktur air, drainase, akses, utilitas, dan pengendalian dampak proyek.' ),
		array( 'icon' => '⋔', 'title' => 'ESG & Sustainability', 'description' => 'Strategi keberlanjutan, indikator prioritas, dan roadmap implementasi yang selaras dengan target bisnis.' ),
		array( 'icon' => '⧈', 'title' => 'Monitoring & Audit', 'description' => 'Pemantauan berkala, audit kepatuhan, dan rekomendasi perbaikan berbasis data lapangan.' ),
		array( 'icon' => '✦', 'title' => 'Stakeholder Engagement', 'description' => 'Pendekatan komunikasi yang membantu proyek lebih diterima, lebih jelas, dan lebih cepat bergerak.' ),
	);
}

function bpl_get_choose_cards() {
	return array(
		array( 'title' => 'Berpengalaman lintas sektor', 'description' => 'Menangani industri, infrastruktur, dan kepatuhan lingkungan dengan sudut pandang yang seimbang.' ),
		array( 'title' => 'Tim multidisiplin', 'description' => 'Konsultan teknis, analis lingkungan, dan pengelola proyek bekerja dalam satu alur kerja yang rapi.' ),
		array( 'title' => 'Tepat waktu dan anggaran', 'description' => 'Metode kerja yang ringkas membantu menjaga deliverable tetap realistis dan mudah dieksekusi.' ),
		array( 'title' => 'Standar yang terukur', 'description' => 'Output disusun agar mudah dipahami oleh klien, regulator, dan pemangku kepentingan lain.' ),
	);
}

function bpl_get_partner_logos() {
	return array(
		'PUPR',
		'PLN',
		'Jasa Marga',
		'Astra Infra',
		'Wika',
		'Pertamina',
		'Kementerian LHK',
		'Sinarmas Land',
		'PIS',
		'Angkasa Pura',
		'Pelindo',
		'Telkom',
		'BRI',
		'BCA',
		'Mandiri',
		'KAI',
	);
}

function bpl_post_excerpt( $post_id, $fallback = '' ) {
	$excerpt = get_the_excerpt( $post_id );
	if ( ! $excerpt ) {
		$excerpt = $fallback ? $fallback : wp_trim_words( wp_strip_all_tags( get_post_field( 'post_content', $post_id ) ), 22 );
	}
	return $excerpt;
}

function bpl_primary_menu_fallback() {
	$items = array(
		'#about'      => 'About',
		'#expertise'  => 'Expertise',
		'#projects'   => 'Projects',
		'#insights'   => 'Insights',
		'#contact-us' => 'Contact Us',
	);

	echo '<ul class="site-nav__menu">';
	foreach ( $items as $url => $label ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}

function bpl_footer_menu_fallback() {
	$items = array(
		'#about'         => 'About',
		'#expertise'     => 'Expertise',
		'#projects'      => 'Projects',
		'#why-choose-us' => 'Why Choose Us',
		'#contact-us'    => 'Contact Us',
	);

	echo '<ul class="footer-menu">';
	foreach ( $items as $url => $label ) {
		echo '<li><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}
