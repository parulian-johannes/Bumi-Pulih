<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function bpl_seed_starter_content() {
	bpl_ensure_project_terms();
	bpl_seed_projects();
	bpl_seed_insights();
	bpl_seed_client_logos();

	update_option( 'bpl_starter_content_seeded', current_time( 'mysql' ) );
}

function bpl_ensure_project_terms() {
	$terms = array(
		'environment'    => 'Environmental Advisory',
		'civil'          => 'Civil',
		'water'          => 'Water',
		'strategy'       => 'Strategy',
		'monitoring'     => 'Monitoring',
		'industrial'     => 'Industrial',
		'analysis'       => 'Analysis',
		'reclamation'    => 'Reclamation',
		'due-diligence'  => 'Due Diligence',
		'compliance'     => 'Compliance',
	);

	foreach ( $terms as $slug => $label ) {
		if ( ! term_exists( $slug, 'project_category' ) ) {
			wp_insert_term( $label, 'project_category', array( 'slug' => $slug ) );
		}
	}
}

function bpl_seed_projects() {
	$projects = array(
		array(
			'title'   => 'Kajian AMDAL Kawasan Industri',
			'excerpt' => 'Pendampingan kajian lingkungan untuk memastikan proses pengembangan kawasan lebih siap, patuh, dan efisien.',
			'content' => 'Bumi Pulih Lestari mendampingi klien dalam pengumpulan baseline data, analisis dampak, dan penyusunan rekomendasi yang bisa langsung dipakai dalam proses perizinan dan persiapan konstruksi.',
			'terms'   => array( 'environment', 'industrial' ),
		),
		array(
			'title'   => 'Rencana Pengelolaan Air Hujan',
			'excerpt' => 'Studi pengendalian limpasan dan kapasitas drainase untuk mendukung ketahanan site terhadap perubahan cuaca.',
			'content' => 'Fokus pekerjaan ini adalah membaca risiko hidrologi, memetakan area kritis, dan menyusun solusi teknis yang realistis untuk diterapkan oleh tim proyek dan operasional.',
			'terms'   => array( 'water', 'civil' ),
		),
		array(
			'title'   => 'Program Pemantauan Lingkungan Operasional',
			'excerpt' => 'Program monitoring berkala untuk memastikan parameter lingkungan tetap berada pada batas yang dapat dikendalikan.',
			'content' => 'Pekerjaan ini mencakup jadwal inspeksi, pengukuran parameter, dokumentasi hasil, dan tindak lanjut perbaikan berbasis temuan lapangan.',
			'terms'   => array( 'monitoring', 'environment' ),
		),
		array(
			'title'   => 'Roadmap ESG untuk Pengembang',
			'excerpt' => 'Roadmap strategi keberlanjutan yang membantu tim pengembang menyelaraskan target bisnis dan target lingkungan.',
			'content' => 'Dokumen ini membantu manajemen memprioritaskan inisiatif ESG yang paling relevan, mengukur progres, dan menghubungkannya dengan keputusan investasi.',
			'terms'   => array( 'strategy', 'sustainability' ),
		),
		array(
			'title'   => 'Due Diligence Lingkungan Akuisisi Lahan',
			'excerpt' => 'Evaluasi risiko awal untuk mendukung proses akuisisi lahan dan mitigasi kewajiban lingkungan.',
			'content' => 'Tahap ini membantu klien membaca potensi risiko, memahami kondisi eksisting, dan menilai kesiapan lokasi sebelum transaksi atau pengembangan lanjutan.',
			'terms'   => array( 'due-diligence', 'strategy' ),
		),
		array(
			'title'   => 'Audit Risiko Lingkungan Pelabuhan',
			'excerpt' => 'Pemetaan risiko lingkungan untuk area pelabuhan dan logistik agar pengelolaan operasional lebih siap.',
			'content' => 'Pekerjaan ini mengevaluasi potensi risiko, kebutuhan pengendalian, dan peluang peningkatan prosedur di area operasional yang sensitif.',
			'terms'   => array( 'environment', 'compliance' ),
		),
		array(
			'title'   => 'Kajian Drainase Kawasan Komersial',
			'excerpt' => 'Analisis kapasitas drainase untuk mendukung kawasan komersial yang lebih aman dari genangan.',
			'content' => 'Studi ini menghubungkan data hujan, elevasi, dan kebutuhan pengembangan untuk menghasilkan solusi yang bisa diterapkan bertahap.',
			'terms'   => array( 'water', 'civil' ),
		),
	);

	foreach ( $projects as $project ) {
		if ( get_page_by_title( $project['title'], OBJECT, 'project' ) ) {
			continue;
		}

		$post_id = wp_insert_post(
			array(
				'post_type'    => 'project',
				'post_status'  => 'publish',
				'post_title'   => $project['title'],
				'post_excerpt' => $project['excerpt'],
				'post_content' => $project['content'],
			)
		);

		if ( $post_id && ! is_wp_error( $post_id ) ) {
			wp_set_object_terms( $post_id, $project['terms'], 'project_category' );
		}
	}
}

function bpl_seed_insights() {
	$insights = array(
		array(
			'title'   => 'Kenapa environmental advisory mempercepat approval proyek',
			'excerpt' => 'Pendampingan sejak awal membantu tim proyek mengurangi revisi, memperjelas risiko, dan menjaga jadwal tetap realistis.',
			'content' => 'Artikel ini menjelaskan bagaimana pendekatan yang lebih awal dan lebih terstruktur membantu proyek berjalan lebih lancar, mulai dari data dasar hingga komunikasi lintas pihak.',
		),
		array(
			'title'   => '5 data penting sebelum memulai studi lingkungan',
			'excerpt' => 'Baseline yang rapi membuat proses kajian lebih cepat, lebih presisi, dan lebih mudah dipresentasikan ke pemangku kepentingan.',
			'content' => 'Sebelum studi dimulai, tim proyek perlu menyiapkan data lokasi, batas area, aktivitas eksisting, dan kebutuhan operasional agar analisis tidak terhambat.',
		),
		array(
			'title'   => 'Menyatukan target bisnis dan target keberlanjutan',
			'excerpt' => 'Solusi yang paling efektif biasanya bukan yang paling rumit, tetapi yang paling bisa dijalankan oleh tim proyek.',
			'content' => 'Keberlanjutan yang berhasil biasanya hadir saat tujuan bisnis, jadwal, dan kapabilitas tim dipadukan dengan indikator yang sederhana namun terukur.',
		),
		array(
			'title'   => 'Mengelola isu lingkungan tanpa mengganggu timeline konstruksi',
			'excerpt' => 'Kuncinya ada pada perencanaan dini, data yang rapi, dan pembagian tanggung jawab yang jelas antar tim.',
			'content' => 'Dengan pendekatan yang terstruktur, isu lingkungan bisa direspons tanpa membuat jadwal proyek kehilangan arah.',
		),
		array(
			'title'   => 'Apa yang perlu diawasi setelah proyek masuk fase operasional',
			'excerpt' => 'Setelah konstruksi selesai, pengawasan yang konsisten membantu menjaga performa lingkungan tetap stabil.',
			'content' => 'Fase operasional membutuhkan parameter monitoring yang jelas, frekuensi evaluasi yang konsisten, dan tindak lanjut yang terdokumentasi.',
		),
	);

	foreach ( $insights as $insight ) {
		if ( get_page_by_title( $insight['title'], OBJECT, 'insight' ) ) {
			continue;
		}

		wp_insert_post(
			array(
				'post_type'    => 'insight',
				'post_status'  => 'publish',
				'post_title'   => $insight['title'],
				'post_excerpt' => $insight['excerpt'],
				'post_content' => $insight['content'],
			)
		);
	}
}

function bpl_seed_client_logos() {
	$logos = bpl_get_partner_logos();

	foreach ( $logos as $logo ) {
		if ( get_page_by_title( $logo, OBJECT, 'client_logo' ) ) {
			continue;
		}

		wp_insert_post(
			array(
				'post_type'   => 'client_logo',
				'post_status' => 'publish',
				'post_title'  => $logo,
			)
		);
	}
}
