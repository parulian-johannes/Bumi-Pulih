<?php get_header(); ?>

<main class="single-page section">
	<div class="container reveal single-entry">
		<?php while ( have_posts() ) : the_post(); ?>
			<p class="section-label"><?php esc_html_e( 'Insight', 'bumi-pulih-lestari' ); ?></p>
			<h1><?php the_title(); ?></h1>
			<p class="single-entry__date"><?php echo esc_html( get_the_date( 'd M Y' ) ); ?></p>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="single-entry__media"><?php the_post_thumbnail( 'large' ); ?></div>
			<?php endif; ?>
			<div class="single-entry__content"><?php the_content(); ?></div>
		<?php endwhile; ?>
	</div>
</main>

<?php get_footer(); ?>
