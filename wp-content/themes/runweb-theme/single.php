<?php
/**
 * Single Post Template
 *
 * @package RunWeb
 */

get_header();

while ( have_posts() ) : the_post();
?>

<!-- Post hero / header -->
<div class="post-hero">
	<div class="post-hero__inner">

		<?php
		$categories = get_the_category();
		if ( $categories ) :
		?>
			<div class="post-hero__cats">
				<?php foreach ( $categories as $cat ) : ?>
					<a href="<?php echo esc_url( get_category_link( $cat->term_id ) ); ?>" class="post-hero__cat">
						<?php echo esc_html( $cat->name ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<h1 class="post-hero__title"><?php the_title(); ?></h1>

		<div class="post-hero__meta">
			<span><?php esc_html_e( 'By', 'runweb' ); ?> <strong><?php the_author(); ?></strong></span>
			<span class="sep">·</span>
			<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
				<?php echo esc_html( get_the_date() ); ?>
			</time>
			<span class="sep">·</span>
			<span>
				<?php
				$word_count = str_word_count( wp_strip_all_tags( get_the_content() ) );
				$read_time  = max( 1, ceil( $word_count / 200 ) );
				printf(
					/* translators: %d: estimated read time in minutes */
					esc_html( _n( '%d min read', '%d min read', $read_time, 'runweb' ) ),
					esc_html( $read_time )
				);
				?>
			</span>
		</div>

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="post-hero__thumb">
				<?php the_post_thumbnail( 'full' ); ?>
			</div>
		<?php endif; ?>

	</div>
</div>

<!-- Single post layout -->
<div class="single-wrap">

	<!-- Main post content -->
	<main class="post-content">
		<div class="post-content__body">
			<?php the_content(); ?>
		</div>

		<?php
		// Page links for multi-page posts
		wp_link_pages( [
			'before'      => '<div class="post-pages"><span>' . __( 'Pages:', 'runweb' ) . '</span>',
			'after'       => '</div>',
			'link_before' => '<span>',
			'link_after'  => '</span>',
		] );
		?>

		<!-- Tags -->
		<?php
		$tags = get_the_tags();
		if ( $tags ) :
		?>
		<div class="post-tags">
			<span class="post-tags__label"><?php esc_html_e( 'Tags:', 'runweb' ); ?></span>
			<?php foreach ( $tags as $tag ) : ?>
				<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="post-tag">
					#<?php echo esc_html( $tag->name ); ?>
				</a>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>

		<!-- Author bio -->
		<?php if ( get_the_author_meta( 'description' ) ) : ?>
		<div class="post-author">
			<div class="post-author__avatar">
				<?php echo get_avatar( get_the_author_meta( 'ID' ), 64 ); ?>
			</div>
			<div class="post-author__info">
				<h4><?php the_author(); ?></h4>
				<p><?php echo esc_html( get_the_author_meta( 'description' ) ); ?></p>
			</div>
		</div>
		<?php endif; ?>

		<!-- Related posts -->
		<?php
		$related_args = [
			'posts_per_page'      => 3,
			'post__not_in'        => [ get_the_ID() ],
			'ignore_sticky_posts' => 1,
			'post_status'         => 'publish',
		];
		// Try to get posts from the same category first
		if ( $categories ) {
			$related_args['category__in'] = wp_list_pluck( $categories, 'term_id' );
		}
		$related = new WP_Query( $related_args );

		// Fallback: any recent posts
		if ( ! $related->have_posts() ) {
			unset( $related_args['category__in'] );
			$related = new WP_Query( $related_args );
		}

		if ( $related->have_posts() ) :
		?>
		<div class="related-posts">
			<h3><?php esc_html_e( 'Related Articles', 'runweb' ); ?></h3>
			<div class="related-grid post-grid">
				<?php while ( $related->have_posts() ) : $related->the_post(); ?>
					<article class="post-card">
						<a href="<?php the_permalink(); ?>" class="post-card__thumb" aria-hidden="true" tabindex="-1">
							<?php if ( has_post_thumbnail() ) : ?>
								<?php the_post_thumbnail( 'medium' ); ?>
							<?php else : ?>
								<div class="post-card__thumb-placeholder">
									<svg width="40" height="40" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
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
							<h3 class="post-card__title" style="font-size:.95rem;">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							<a href="<?php the_permalink(); ?>" class="post-card__readmore">
								<?php esc_html_e( 'Read more', 'runweb' ); ?> <span class="arrow">→</span>
							</a>
						</div>
					</article>
				<?php endwhile; wp_reset_postdata(); ?>
			</div>
		</div>
		<?php endif; ?>

		<!-- Comments -->
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</main>

	<!-- Sidebar -->
	<aside class="blog-sidebar">
		<?php if ( is_active_sidebar( 'blog-sidebar' ) ) : ?>
			<?php dynamic_sidebar( 'blog-sidebar' ); ?>
		<?php else : ?>
			<!-- Default: CTA widget -->
			<div class="widget sidebar-cta">
				<h4 style="font-family:var(--sans);font-size:1.05rem;font-weight:700;color:#fff;margin:0;">
					<?php esc_html_e( 'Get a website that works', 'runweb' ); ?>
				</h4>
				<p><?php esc_html_e( 'Flat monthly pricing. Built in 10–15 days. No surprises.', 'runweb' ); ?></p>
				<a href="<?php echo esc_url( home_url( '/#pricing' ) ); ?>" class="btn btn--primary btn--block" style="display:block;text-align:center;">
					<?php esc_html_e( 'See Pricing', 'runweb' ); ?> →
				</a>
			</div>

			<!-- Table of contents (simple heading list) -->
			<?php
			$content  = get_the_content();
			preg_match_all( '/<h[23][^>]*>(.*?)<\/h[23]>/is', apply_filters( 'the_content', $content ), $headings );
			if ( ! empty( $headings[1] ) ) :
			?>
			<div class="widget">
				<h4 class="widget__title"><?php esc_html_e( 'In This Article', 'runweb' ); ?></h4>
				<ul>
					<?php foreach ( $headings[1] as $heading ) : ?>
						<li>
							<a href="#" style="align-items:flex-start;">
								<span class="arrow" style="color:var(--primary);flex-shrink:0;margin-top:2px;">→</span>
								<?php echo wp_kses_post( $heading ); ?>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
			<?php endif; ?>

			<!-- Recent posts -->
			<?php
			$recent = new WP_Query( [
				'posts_per_page' => 5,
				'post_status'    => 'publish',
				'post__not_in'   => [ get_the_ID() ],
			] );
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
		<?php endif; ?>
	</aside>

</div>

<?php endwhile; ?>

<?php get_footer(); ?>
