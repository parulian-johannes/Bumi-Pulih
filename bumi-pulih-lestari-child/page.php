<?php get_header(); ?>

<main class="single-page section">
	<div class="container reveal single-entry">
		<?php while ( have_posts() ) : the_post(); ?>
			<h1><?php the_title(); ?></h1>
			<div class="single-entry__content"><?php the_content(); ?></div>
		<?php endwhile; ?>
	</div>
</main>

<?php get_footer(); ?>
