<?php
/**
 * Blog Posts Index (shown when a static front page is set)
 *
 * @package RunWeb
 */

get_header();
?>

<!-- Blog hero banner -->
<div class="blog-hero">
	<span class="blog-hero__label"><?php esc_html_e( 'Insights &amp; Resources', 'runweb' ); ?></span>
	<h1><?php esc_html_e( 'The RunWeb', 'runweb' ); ?> <em><?php esc_html_e( 'Blog.', 'runweb' ); ?></em></h1>
	<p><?php esc_html_e( 'Web design tips, SEO strategies, and digital marketing insights for growing businesses.', 'runweb' ); ?></p>
</div>

<div class="blog-wrap">

	<!-- Main content: post loop -->
	<main class="blog-main">
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php while ( have_posts() ) : the_post(); ?>
					<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>

						<a href="<?php the_permalink(); ?>" class="post-card__thumb" aria-hidden="true" tabindex="-1">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium_large' ); ?>
							<?php else : ?>
								<div class="post-card__thumb-placeholder">
									<svg width="48" height="48" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
										<rect x="6" y="9" width="36" height="26" rx="3"/>
										<path d="M6 17h36M12 13h.01M16 13h.01M20 13h.01"/>
									</svg>
								</div>
							<?php endif; ?>
						</a>

						<div class="post-card__body">
							<div class="post-card__meta">
								<?php
								$categories = get_the_category();
								if ( $categories ) :
									$cat = $categories[0];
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

			<!-- Pagination -->
			<div class="blog-pagination">
				<?php
				the_posts_pagination( [
					'mid_size'  => 2,
					'prev_text' => '← ' . __( 'Prev', 'runweb' ),
					'next_text' => __( 'Next', 'runweb' ) . ' →',
				] );
				?>
			</div>

		<?php else : ?>
			<div class="no-posts">
				<h2><?php esc_html_e( 'No posts yet', 'runweb' ); ?></h2>
				<p><?php esc_html_e( 'Check back soon for web design tips, SEO guides, and more.', 'runweb' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary" style="margin-top:20px;display:inline-flex;">
					<?php esc_html_e( 'Back to Home', 'runweb' ); ?> <span class="arrow">→</span>
				</a>
			</div>
		<?php endif; ?>
	</main>

	<!-- Sidebar -->
	<aside class="blog-sidebar">
		<?php if ( is_active_sidebar( 'blog-sidebar' ) ) : ?>
			<?php dynamic_sidebar( 'blog-sidebar' ); ?>
		<?php else : ?>
			<!-- Default sidebar content when no widgets are configured -->
			<div class="widget sidebar-cta">
				<h4 style="font-family:var(--sans);font-size:1.05rem;font-weight:700;color:#fff;margin:0;">
					<?php esc_html_e( 'Ready to go live?', 'runweb' ); ?>
				</h4>
				<p><?php esc_html_e( 'We build, launch, and manage your website for a flat monthly fee.', 'runweb' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/#pricing' ) ); ?>" class="btn btn--primary btn--block" style="display:block;text-align:center;">
					<?php esc_html_e( 'See Pricing', 'runweb' ); ?> →
				</a>
			</div>

			<?php
			// Recent posts
			$recent = new WP_Query( [ 'posts_per_page' => 5, 'post_status' => 'publish' ] );
			if ( $recent->have_posts() ) :
			?>
			<div class="widget">
				<h4 class="widget__title"><?php esc_html_e( 'Recent Posts', 'runweb' ); ?></h4>
				<ul>
					<?php while ( $recent->have_posts() ) : $recent->the_post(); ?>
						<li>
							<a href="<?php the_permalink(); ?>">
								<span class="arrow" style="color:var(--primary)">→</span>
								<?php the_title(); ?>
							</a>
						</li>
					<?php endwhile; wp_reset_postdata(); ?>
				</ul>
			</div>
			<?php endif; ?>

			<?php
			// Categories
			$cats = get_categories( [ 'orderby' => 'count', 'order' => 'DESC', 'number' => 8 ] );
			if ( $cats ) :
			?>
			<div class="widget">
				<h4 class="widget__title"><?php esc_html_e( 'Categories', 'runweb' ); ?></h4>
				<ul>
					<?php foreach ( $cats as $cat ) : ?>
						<li>
							<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>">
								<span class="arrow" style="color:var(--primary)">→</span>
								<?php echo esc_html( $cat->name ); ?>
								<span style="margin-left:auto;opacity:.5;font-size:.8rem;">(<?php echo esc_html( $cat->count ); ?>)</span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php endif; ?>
		<?php endif; ?>
	</aside>

</div>

<?php get_footer(); ?>
