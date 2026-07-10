<?php
/**
 * Fallback index template — WordPress requires this file.
 * For the blog index RunWeb uses home.php; for the front page, front-page.php.
 *
 * @package RunWeb
 */

get_header();
?>

<div class="blog-hero">
	<span class="blog-hero__label"><?php esc_html_e( 'Latest', 'runweb' ); ?></span>
	<h1><?php bloginfo( 'name' ); ?> <em><?php esc_html_e( 'Blog.', 'runweb' ); ?></em></h1>
	<p><?php bloginfo( 'description' ); ?></p>
</div>

<div class="blog-wrap">
	<main class="blog-main">
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
						<a href="<?php the_permalink(); ?>" class="post-card__thumb">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium_large' ); ?>
							<?php else : ?>
								<div class="post-card__thumb-placeholder">
									<svg width="48" height="48" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
										<rect x="6" y="9" width="36" height="26" rx="3"/>
										<path d="M6 17h36"/>
									</svg>
								</div>
							<?php endif; ?>
						</a>
						<div class="post-card__body">
							<div class="post-card__meta">
								<span class="post-card__date"><?php echo esc_html( get_the_date() ); ?></span>
							</div>
							<h2 class="post-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>
							<p class="post-card__excerpt"><?php the_excerpt(); ?></p>
							<a href="<?php the_permalink(); ?>" class="post-card__readmore">
								<?php esc_html_e( 'Read more', 'runweb' ); ?> <span class="arrow">→</span>
							</a>
						</div>
					</article>
				<?php endwhile; ?>
			</div>
			<div class="blog-pagination">
				<?php the_posts_pagination( [ 'mid_size' => 2 ] ); ?>
			</div>
		<?php else : ?>
			<div class="no-posts">
				<h2><?php esc_html_e( 'Nothing here yet.', 'runweb' ); ?></h2>
				<p><?php esc_html_e( 'Check back soon.', 'runweb' ); ?></p>
			</div>
		<?php endif; ?>
	</main>
	<aside class="blog-sidebar">
		<?php dynamic_sidebar( 'blog-sidebar' ); ?>
	</aside>
</div>

<?php get_footer(); ?>
