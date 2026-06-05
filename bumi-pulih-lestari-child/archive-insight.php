<?php get_header(); ?>

<main class="archive-page section">
	<div class="container reveal">
		<p class="section-label"><?php esc_html_e( 'Insights', 'bumi-pulih-lestari' ); ?></p>
		<h1><?php post_type_archive_title(); ?></h1>
		<p class="archive-page__intro">Artikel, catatan, dan pembaruan pendek tentang pendekatan kerja, regulasi, serta cara berpikir yang relevan untuk proyek lingkungan dan konsultasi teknis.</p>
		<div class="archive-page__meta">
			<span><?php echo esc_html( sprintf( _n( '%s insight', '%s insights', wp_count_posts( 'insight' )->publish, 'bumi-pulih-lestari' ), number_format_i18n( wp_count_posts( 'insight' )->publish ) ) ); ?></span>
			<span><?php esc_html_e( 'Practical updates on advisory, monitoring, and sustainability', 'bumi-pulih-lestari' ); ?></span>
		</div>
		<div class="card-grid card-grid--insights">
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
				<article class="insight-card">
					<div class="insight-card__media">
						<?php if ( has_post_thumbnail() ) : ?>
							<?php the_post_thumbnail( 'large' ); ?>
						<?php else : ?>
							<div class="insight-card__placeholder"></div>
						<?php endif; ?>
					</div>
					<div class="insight-card__body">
						<time><?php echo esc_html( get_the_date( 'd M Y' ) ); ?></time>
						<h2><?php the_title(); ?></h2>
						<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
						<div class="insight-card__meta">Bumi Pulih Lestari editorial</div>
						<a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read More', 'bumi-pulih-lestari' ); ?></a>
					</div>
				</article>
			<?php endwhile; else : ?>
				<p class="archive-page__empty"><?php esc_html_e( 'Belum ada insight yang dipublikasikan.', 'bumi-pulih-lestari' ); ?></p>
			<?php endif; ?>
		</div>
		<div class="archive-page__pagination">
			<?php echo wp_kses_post( paginate_links( array( 'prev_text' => '&larr; Prev', 'next_text' => 'Next &rarr;' ) ) ); ?>
		</div>
	</div>
</main>

<?php get_footer(); ?>
