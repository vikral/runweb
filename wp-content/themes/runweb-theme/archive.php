<?php
/**
 * Archive Template (categories, tags, dates)
 *
 * @package RunWeb
 */

get_header();
?>

<div class="blog-hero">
	<span class="blog-hero__label">
		<?php
		if ( is_category() ) esc_html_e( 'Category', 'runweb' );
		elseif ( is_tag() )  esc_html_e( 'Tag', 'runweb' );
		elseif ( is_date() ) esc_html_e( 'Archive', 'runweb' );
		else                 esc_html_e( 'Archive', 'runweb' );
		?>
	</span>
	<h1><?php the_archive_title(); ?></h1>
	<?php
	$archive_description = get_the_archive_description();
	if ( $archive_description ) :
	?>
		<p><?php echo wp_kses_post( $archive_description ); ?></p>
	<?php endif; ?>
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
								<?php
								$cats = get_the_category();
								if ( $cats ) :
									$cat = $cats[0];
								?>
									<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="post-card__cat">
										<?php echo esc_html( $cat->name ); ?>
									</a>
								<?php endif; ?>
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
				<h2><?php esc_html_e( 'No posts found', 'runweb' ); ?></h2>
				<p><?php esc_html_e( 'Nothing matches this archive yet.', 'runweb' ); ?></p>
			</div>
		<?php endif; ?>
	</main>

	<aside class="blog-sidebar">
		<?php if ( is_active_sidebar( 'blog-sidebar' ) ) : ?>
			<?php dynamic_sidebar( 'blog-sidebar' ); ?>
		<?php else : ?>
			<div class="widget sidebar-cta">
				<h4 style="font-family:var(--sans);font-size:1.05rem;font-weight:700;color:#fff;margin:0;">
					<?php esc_html_e( 'Ready to go live?', 'runweb' ); ?>
				</h4>
				<p><?php esc_html_e( 'Flat pricing. Launched in 10–15 days. No lock-ins.', 'runweb' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/#pricing' ) ); ?>" class="btn btn--primary btn--block" style="display:block;text-align:center;">
					<?php esc_html_e( 'See Pricing', 'runweb' ); ?> →
				</a>
			</div>
		<?php endif; ?>
	</aside>
</div>

<?php get_footer(); ?>
