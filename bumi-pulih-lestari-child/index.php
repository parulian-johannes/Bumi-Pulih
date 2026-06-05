<?php get_header(); ?>

<main class="archive-page section">
	<div class="container reveal">
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<article class="blog-card">
				<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<div class="single-entry__content"><?php the_excerpt(); ?></div>
			</article>
		<?php endwhile; else : ?>
			<p><?php esc_html_e( 'Belum ada konten.', 'bumi-pulih-lestari' ); ?></p>
		<?php endif; ?>
	</div>
</main>

<?php get_footer(); ?>
