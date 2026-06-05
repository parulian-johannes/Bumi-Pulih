<?php
get_header();

$hero_media = bpl_get_hero_media_attributes();
$project_query = new WP_Query(
	array(
		'post_type'      => 'project',
		'posts_per_page' => 9,
		'post_status'    => 'publish',
	)
);

$insight_query = new WP_Query(
	array(
		'post_type'      => 'insight',
		'posts_per_page' => 3,
		'post_status'    => 'publish',
	)
);

$project_cards = array();
if ( $project_query->have_posts() ) {
	while ( $project_query->have_posts() ) {
		$project_query->the_post();
		$terms = get_the_terms( get_the_ID(), 'project_category' );
		$tags  = array();
		if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$tags[] = $term->slug;
			}
		}
		$project_cards[] = array(
			'title'    => get_the_title(),
			'link'     => get_permalink(),
			'location' => get_the_excerpt() ? get_the_excerpt() : __( 'Indonesia', 'bumi-pulih-lestari' ),
			'category' => $tags ? implode( ', ', $tags ) : __( 'Project', 'bumi-pulih-lestari' ),
			'tags'     => $tags,
			'image'    => get_the_post_thumbnail_url( get_the_ID(), 'bpl-card' ),
		);
	}
	wp_reset_postdata();
}

if ( empty( $project_cards ) ) {
	$project_cards = bpl_get_project_fallbacks();
}

$insight_cards = array();
if ( $insight_query->have_posts() ) {
	while ( $insight_query->have_posts() ) {
		$insight_query->the_post();
		$insight_cards[] = array(
			'title'   => get_the_title(),
			'link'    => get_permalink(),
			'date'    => get_the_date( 'd M Y' ),
			'excerpt' => bpl_post_excerpt( get_the_ID(), __( 'Artikel terbaru tentang praktik terbaik, regulasi, dan strategi proyek berkelanjutan.', 'bumi-pulih-lestari' ) ),
			'image'   => get_the_post_thumbnail_url( get_the_ID(), 'large' ),
		);
	}
	wp_reset_postdata();
}

if ( empty( $insight_cards ) ) {
	$insight_cards = bpl_get_insight_fallbacks();
}
?>

<main class="home-page">
	<section class="hero-section section" id="home">
		<div class="hero-section__media">
			<?php if ( ! empty( $hero_media['video'] ) ) : ?>
				<video class="hero-section__video" autoplay muted loop playsinline poster="<?php echo esc_url( $hero_media['image'] ); ?>">
					<source src="<?php echo esc_url( $hero_media['video'] ); ?>" type="video/mp4">
				</video>
			<?php elseif ( ! empty( $hero_media['image'] ) ) : ?>
				<img class="hero-section__image" src="<?php echo esc_url( $hero_media['image'] ); ?>" alt="<?php echo esc_attr( bpl_get_company_name() ); ?>">
			<?php else : ?>
				<div class="hero-section__fallback" aria-hidden="true"></div>
			<?php endif; ?>
		</div>

		<div class="hero-section__overlay"></div>
		<div class="hero-section__content container reveal">
			<p class="eyebrow"><?php echo esc_html( bpl_get_company_name() ); ?> | Environment Consulting</p>
			<h1>Solusi konsultasi lingkungan yang praktis, patuh, dan berdampak.</h1>
			<p class="hero-section__lead"><?php echo esc_html( bpl_get_company_tagline() ); ?> Kami membantu klien menyusun strategi, kajian, dan eksekusi proyek yang lebih aman, lebih efisien, dan siap menghadapi kebutuhan bisnis maupun regulasi.</p>
			<div class="hero-section__actions">
				<a class="btn btn--primary" href="#projects"><?php esc_html_e( 'Explore Our Projects', 'bumi-pulih-lestari' ); ?></a>
				<a class="btn btn--outline" href="<?php echo esc_url( bpl_get_whatsapp_link( 'Halo Bumi Pulih Lestari, saya ingin diskusi project.' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Contact Us via WhatsApp', 'bumi-pulih-lestari' ); ?></a>
			</div>
			<a class="hero-section__scroll" href="#about" aria-label="<?php esc_attr_e( 'Scroll down', 'bumi-pulih-lestari' ); ?>"><span></span></a>
		</div>
	</section>

	<section class="about-section section" id="about">
		<div class="container grid-two reveal">
			<div>
				<p class="section-label"><?php esc_html_e( 'About', 'bumi-pulih-lestari' ); ?></p>
				<h2><?php esc_html_e( 'Mitra konsultasi untuk proyek yang ingin tumbuh tanpa mengabaikan lingkungan.', 'bumi-pulih-lestari' ); ?></h2>
				<p>Bumi Pulih Lestari mendampingi perusahaan, developer, dan institusi publik dalam penyusunan kajian, pengelolaan risiko, serta strategi implementasi proyek. Fokus kami adalah menghasilkan keputusan yang jelas, proses kerja yang rapi, dan hasil yang bisa langsung dipakai di lapangan.</p>
				<p>Kami bekerja dengan pendekatan yang menghubungkan kebutuhan teknis, kepatuhan regulasi, dan tujuan bisnis agar setiap proyek lebih siap dijalankan dari awal sampai akhir.</p>
				<div class="about-section__meta">
					<div><strong><?php echo esc_html( bpl_get_setting( 'founded_year' ) ); ?></strong><span><?php esc_html_e( 'Tahun berdiri', 'bumi-pulih-lestari' ); ?></span></div>
					<div><strong><?php echo esc_html( bpl_get_setting( 'office_city' ) ); ?></strong><span><?php esc_html_e( 'Lokasi kantor', 'bumi-pulih-lestari' ); ?></span></div>
				</div>
			</div>
			<div class="about-section__visual">
				<div class="about-card">
					<div class="about-card__image"></div>
					<div class="about-card__stats">
						<div><strong><?php echo esc_html( bpl_get_setting( 'project_stats' ) ); ?></strong><span><?php esc_html_e( 'Proyek', 'bumi-pulih-lestari' ); ?></span></div>
						<div><strong><?php echo esc_html( bpl_get_setting( 'year_stats' ) ); ?></strong><span><?php esc_html_e( 'Tahun pengalaman', 'bumi-pulih-lestari' ); ?></span></div>
						<div><strong><?php echo esc_html( bpl_get_setting( 'city_stats' ) ); ?></strong><span><?php esc_html_e( 'Kota', 'bumi-pulih-lestari' ); ?></span></div>
						<div><strong><?php echo esc_html( bpl_get_setting( 'client_stats' ) ); ?></strong><span><?php esc_html_e( 'Klien', 'bumi-pulih-lestari' ); ?></span></div>
					</div>
					<blockquote class="about-card__quote">"Kami percaya proyek yang baik lahir dari data yang kuat, komunikasi yang jelas, dan tanggung jawab terhadap lingkungan."</blockquote>
				</div>
			</div>
		</div>
	</section>

	<section class="expertise-section section" id="expertise">
		<div class="container reveal">
			<p class="section-label"><?php esc_html_e( 'Expertise', 'bumi-pulih-lestari' ); ?></p>
			<h2><?php esc_html_e( 'Layanan inti untuk mendukung konsultasi, kepatuhan, dan pengambilan keputusan.', 'bumi-pulih-lestari' ); ?></h2>
			<div class="card-grid card-grid--services">
				<?php foreach ( bpl_get_service_cards() as $service ) : ?>
					<article class="service-card">
						<div class="service-card__icon"><?php echo esc_html( $service['icon'] ); ?></div>
						<h3><?php echo esc_html( $service['title'] ); ?></h3>
						<p><?php echo esc_html( $service['description'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="projects-section section" id="projects">
		<div class="container reveal">
			<div class="section-heading">
				<div>
					<p class="section-label"><?php esc_html_e( 'Projects', 'bumi-pulih-lestari' ); ?></p>
					<h2><?php esc_html_e( 'Contoh proyek yang menunjukkan bagaimana kami membantu klien dari kajian sampai implementasi.', 'bumi-pulih-lestari' ); ?></h2>
				</div>
				<a class="btn btn--small btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>"><?php esc_html_e( 'View All Projects', 'bumi-pulih-lestari' ); ?></a>
			</div>

			<div class="project-filters" data-project-filters>
				<button class="is-active" data-filter="all"><?php esc_html_e( 'All', 'bumi-pulih-lestari' ); ?></button>
				<button data-filter="environment">Environment</button>
				<button data-filter="civil">Civil</button>
				<button data-filter="water">Water</button>
				<button data-filter="strategy">Strategy</button>
				<button data-filter="monitoring">Monitoring</button>
			</div>

			<div class="card-grid card-grid--projects">
				<?php foreach ( $project_cards as $project ) : ?>
					<article class="project-card reveal" data-tags="<?php echo esc_attr( is_array( $project['tags'] ) ? implode( ' ', $project['tags'] ) : $project['category'] ); ?>">
						<a href="<?php echo esc_url( ! empty( $project['link'] ) ? $project['link'] : '#' ); ?>" class="project-card__link">
							<div class="project-card__media">
								<?php if ( ! empty( $project['image'] ) ) : ?>
									<img src="<?php echo esc_url( $project['image'] ); ?>" alt="<?php echo esc_attr( $project['title'] ); ?>">
								<?php else : ?>
									<div class="project-card__placeholder"></div>
								<?php endif; ?>
								<div class="project-card__overlay"><span><?php echo esc_html( $project['title'] ); ?></span></div>
							</div>
							<div class="project-card__body">
								<div class="project-card__meta"><?php echo esc_html( $project['location'] ); ?> · <?php echo esc_html( $project['category'] ); ?></div>
								<h3><?php echo esc_html( $project['title'] ); ?></h3>
							</div>
						</a>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="choose-section section" id="why-choose-us">
		<div class="container reveal">
			<p class="section-label"><?php esc_html_e( 'Why Choose Us', 'bumi-pulih-lestari' ); ?></p>
			<h2><?php esc_html_e( 'Keunggulan yang membuat proses kerja lebih cepat dan lebih mudah dipertanggungjawabkan.', 'bumi-pulih-lestari' ); ?></h2>
			<div class="card-grid card-grid--choose">
				<?php foreach ( bpl_get_choose_cards() as $item ) : ?>
					<article class="choose-card">
						<div class="choose-card__icon">+</div>
						<h3><?php echo esc_html( $item['title'] ); ?></h3>
						<p><?php echo esc_html( $item['description'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="insights-section section" id="insights">
		<div class="container reveal">
			<div class="section-heading">
				<div>
					<p class="section-label"><?php esc_html_e( 'Insights', 'bumi-pulih-lestari' ); ?></p>
					<h2><?php esc_html_e( 'Artikel terbaru untuk menunjukkan wawasan, tren, dan pendekatan kerja kami.', 'bumi-pulih-lestari' ); ?></h2>
				</div>
				<a class="btn btn--small btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'insight' ) ); ?>"><?php esc_html_e( 'View All Insights', 'bumi-pulih-lestari' ); ?></a>
			</div>

			<div class="card-grid card-grid--insights">
				<?php foreach ( $insight_cards as $insight ) : ?>
					<article class="insight-card">
						<div class="insight-card__media">
							<?php if ( ! empty( $insight['image'] ) ) : ?>
								<img src="<?php echo esc_url( $insight['image'] ); ?>" alt="<?php echo esc_attr( $insight['title'] ); ?>">
							<?php else : ?>
								<div class="insight-card__placeholder"></div>
							<?php endif; ?>
						</div>
						<div class="insight-card__body">
							<time><?php echo esc_html( $insight['date'] ); ?></time>
							<h3><?php echo esc_html( $insight['title'] ); ?></h3>
							<p><?php echo esc_html( $insight['excerpt'] ); ?></p>
							<a class="text-link" href="<?php echo esc_url( $insight['link'] ); ?>"><?php esc_html_e( 'Read More', 'bumi-pulih-lestari' ); ?></a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<section class="clients-section section" id="clients">
		<div class="container reveal">
			<p class="section-label"><?php esc_html_e( 'Clients & Partners', 'bumi-pulih-lestari' ); ?></p>
			<h2><?php esc_html_e( 'Trusted by Leading Organizations', 'bumi-pulih-lestari' ); ?></h2>
			<div class="logo-marquee" aria-label="<?php esc_attr_e( 'Trusted organizations', 'bumi-pulih-lestari' ); ?>">
				<div class="logo-marquee__track">
					<?php foreach ( bpl_get_partner_logos() as $partner ) : ?>
						<span class="logo-pill"><?php echo esc_html( $partner ); ?></span>
					<?php endforeach; ?>
					<?php foreach ( bpl_get_partner_logos() as $partner ) : ?>
						<span class="logo-pill" aria-hidden="true"><?php echo esc_html( $partner ); ?></span>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<section class="contact-section section" id="contact-us">
		<div class="container grid-two reveal">
			<div>
				<p class="section-label"><?php esc_html_e( 'Contact Us', 'bumi-pulih-lestari' ); ?></p>
				<h2><?php esc_html_e( 'Hubungi kami untuk diskusi project, konsultasi, atau penawaran kerja sama.', 'bumi-pulih-lestari' ); ?></h2>
				<p>Form di bawah ini akan mengirim pesan ke email bisnis hosting, dan tombol WhatsApp tersedia untuk respons cepat dari tim kami.</p>
				<?php if ( isset( $_GET['bpl_status'] ) ) : ?>
					<div class="form-notice <?php echo esc_attr( 'success' === sanitize_text_field( wp_unslash( $_GET['bpl_status'] ) ) ? 'is-success' : 'is-error' ); ?>">
						<?php echo esc_html( isset( $_GET['bpl_message'] ) ? sanitize_text_field( wp_unslash( $_GET['bpl_message'] ) ) : '' ); ?>
					</div>
				<?php endif; ?>
				<form class="contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
					<input type="hidden" name="action" value="bpl_contact_submit">
					<?php wp_nonce_field( 'bpl_contact_form', 'bpl_contact_nonce' ); ?>
					<input type="text" name="website" class="contact-form__honeypot" tabindex="-1" autocomplete="off" aria-hidden="true">
					<div class="form-grid">
						<input type="text" name="name" placeholder="Nama" required>
						<input type="email" name="email" placeholder="Email" required>
						<input type="text" name="phone" placeholder="No. HP / WhatsApp">
						<input type="text" name="company" placeholder="Perusahaan">
					</div>
					<textarea name="message" rows="6" placeholder="Pesan" required></textarea>
					<div class="contact-form__actions">
						<button type="submit" class="btn btn--primary"><?php esc_html_e( 'Submit', 'bumi-pulih-lestari' ); ?></button>
						<a class="btn btn--outline btn--big" href="<?php echo esc_url( bpl_get_whatsapp_link( 'Halo Bumi Pulih Lestari, saya ingin mengisi form kontak dan konsultasi.' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Chat WhatsApp', 'bumi-pulih-lestari' ); ?></a>
					</div>
				</form>
			</div>
			<div class="contact-section__info">
				<div class="contact-info-card">
					<h3><?php esc_html_e( 'Informasi Kontak', 'bumi-pulih-lestari' ); ?></h3>
					<p><?php echo esc_html( bpl_get_setting( 'office_address' ) ); ?></p>
					<p><a href="mailto:<?php echo esc_attr( bpl_get_contact_email() ); ?>"><?php echo esc_html( bpl_get_contact_email() ); ?></a></p>
					<p><a href="tel:<?php echo esc_attr( bpl_get_setting( 'office_phone' ) ); ?>"><?php echo esc_html( bpl_get_setting( 'office_phone' ) ); ?></a></p>
					<div class="contact-info-card__cta">
						<a class="btn btn--primary" href="<?php echo esc_url( bpl_get_whatsapp_link( 'Halo Bumi Pulih Lestari, saya ingin konsultasi proyek.' ) ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'WhatsApp Now', 'bumi-pulih-lestari' ); ?></a>
					</div>
				</div>
				<div class="map-embed">
					<iframe title="<?php esc_attr_e( 'Google Maps location', 'bumi-pulih-lestari' ); ?>" src="<?php echo esc_url( bpl_get_setting( 'maps_embed_url' ) ); ?>" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
