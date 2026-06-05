<?php get_header(); ?>

<main class="archive-page section">
	<div class="container reveal">
		<p class="section-label"><?php esc_html_e( 'Projects', 'bumi-pulih-lestari' ); ?></p>
		<h1><?php post_type_archive_title(); ?></h1>
		<p class="archive-page__intro">Kumpulan proyek contoh dan referensi kerja yang memperlihatkan bagaimana Bumi Pulih Lestari mendampingi klien pada studi, desain solusi, dan pengendalian risiko.</p>
		<div class="archive-page__meta">
			<span><?php echo esc_html( sprintf( _n( '%s project', '%s projects', wp_count_posts( 'project' )->publish, 'bumi-pulih-lestari' ), number_format_i18n( wp_count_posts( 'project' )->publish ) ) ); ?></span>
			<span><?php esc_html_e( 'Environmental advisory, civil, monitoring, and strategy work', 'bumi-pulih-lestari' ); ?></span>
		</div>
		<div class="card-grid card-grid--projects">
			<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
				<article class="project-card">
					<a href="<?php the_permalink(); ?>" class="project-card__link">
						<div class="project-card__media">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'bpl-card' ); ?>
							<?php else : ?>
								<div class="project-card__placeholder"></div>
							<?php endif; ?>
						</div>
						<div class="project-card__body">
							<div class="project-card__meta"><?php echo esc_html( get_the_date() ); ?></div>
							<h2><?php the_title(); ?></h2>
							<p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 18 ) ); ?></p>
							<div class="project-card__tags">
								<?php
								$terms = get_the_terms( get_the_ID(), 'project_category' );
								if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) :
									foreach ( $terms as $term ) :
										?>
										<span><?php echo esc_html( $term->name ); ?></span>
										<?php
									endforeach;
								endif;
								?>
							</div>
						</div>
					</a>
				</article>
			<?php endwhile; else : ?>
				<p class="archive-page__empty"><?php esc_html_e( 'Belum ada project yang dipublikasikan.', 'bumi-pulih-lestari' ); ?></p>
			<?php endif; ?>
		</div>
		<div class="archive-page__pagination">
			<?php echo wp_kses_post( paginate_links( array( 'prev_text' => '&larr; Prev', 'next_text' => 'Next &rarr;' ) ) ); ?>
		</div>
	</div>
</main>

<?php get_footer(); ?>
