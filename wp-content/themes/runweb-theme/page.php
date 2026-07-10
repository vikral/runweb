<?php
/**
 * Static Page Template
 *
 * @package RunWeb
 */

get_header();
?>

<div class="blog-hero">
	<h1><?php the_title(); ?></h1>
</div>

<div style="max-width:860px;margin:0 auto;padding:clamp(40px,6vw,80px) var(--pad-x);">
	<?php while ( have_posts() ) : the_post(); ?>
		<div class="post-content__body">
			<?php the_content(); ?>
		</div>
	<?php endwhile; ?>
</div>

<?php get_footer(); ?>
