<footer class="foot">
	<div class="foot__top">
		<div class="foot__brand">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/runweb-logo.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="foot__logo" />
			<p><?php esc_html_e( 'We design, build, and manage websites that grow your business. Flat monthly pricing, no surprises.', 'runweb' ); ?></p>
		</div>

		<div class="foot__col">
			<h5><?php esc_html_e( 'Services', 'runweb' ); ?></h5>
			<a href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php esc_html_e( 'Website Design', 'runweb' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php esc_html_e( 'SEO', 'runweb' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php esc_html_e( 'PPC', 'runweb' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php esc_html_e( 'Website Management', 'runweb' ); ?></a>
		</div>

		<div class="foot__col">
			<h5><?php esc_html_e( 'Industries', 'runweb' ); ?></h5>
			<a href="<?php echo esc_url( home_url( '/#industries' ) ); ?>"><?php esc_html_e( 'Financial Advisors', 'runweb' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/#industries' ) ); ?>"><?php esc_html_e( 'Certified Financial Planners', 'runweb' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/#industries' ) ); ?>"><?php esc_html_e( 'Influencers &amp; Creators', 'runweb' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/#industries' ) ); ?>"><?php esc_html_e( 'Life Coaches', 'runweb' ); ?></a>
		</div>

		<div class="foot__col">
			<h5><?php esc_html_e( 'Company', 'runweb' ); ?></h5>
			<a href="<?php echo esc_url( home_url( '/about' ) ); ?>"><?php esc_html_e( 'About', 'runweb' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/portfolio' ) ); ?>"><?php esc_html_e( 'Portfolio', 'runweb' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/#work' ) ); ?>"><?php esc_html_e( 'Client Reviews', 'runweb' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/#pricing' ) ); ?>"><?php esc_html_e( 'Pricing', 'runweb' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/faqs' ) ); ?>"><?php esc_html_e( 'FAQs', 'runweb' ); ?></a>
			<?php if ( get_option( 'page_for_posts' ) ) : ?>
				<a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'Blog', 'runweb' ); ?></a>
			<?php endif; ?>
		</div>

		<div class="foot__col">
			<h5><?php esc_html_e( 'Client area', 'runweb' ); ?></h5>
			<a href="#"><?php esc_html_e( 'Manage Subscription', 'runweb' ); ?></a>
			<a href="#"><?php esc_html_e( 'Support Request', 'runweb' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Schedule a Call', 'runweb' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Contact Us', 'runweb' ); ?></a>
		</div>
	</div>

	<div class="foot__bot">
		<span>
			<?php
			printf(
				/* translators: %s: current year */
				esc_html__( '© 2021–%s RunWeb. A division of BNCW Enterprises Private Limited.', 'runweb' ),
				esc_html( gmdate( 'Y' ) )
			);
			?>
		</span>
		<span>
			<a href="<?php echo esc_url( home_url( '/terms' ) ); ?>"><?php esc_html_e( 'Terms', 'runweb' ); ?></a> ·
			<a href="<?php echo esc_url( home_url( '/privacy' ) ); ?>"><?php esc_html_e( 'Privacy', 'runweb' ); ?></a> ·
			<a href="<?php echo esc_url( home_url( '/refund-policy' ) ); ?>"><?php esc_html_e( 'Refund Policy', 'runweb' ); ?></a>
		</span>
	</div>
</footer>

<aside id="tweaks" class="tweaks" hidden>
	<header><b><?php esc_html_e( 'Tweaks', 'runweb' ); ?></b><button id="tweaksClose" aria-label="close">×</button></header>
	<label><?php esc_html_e( 'Brand color', 'runweb' ); ?><input type="color" id="tw_primary" /></label>
	<label><?php esc_html_e( 'Accent hue', 'runweb' ); ?><input type="range" id="tw_hue" min="0" max="360" step="1" /></label>
	<label><?php esc_html_e( 'Headline drift speed', 'runweb' ); ?><input type="range" id="tw_drift" min="0" max="2" step="0.05" /></label>
	<label class="row"><input type="checkbox" id="tw_speed" /> <?php esc_html_e( 'Speed-line backdrop', 'runweb' ); ?></label>
	<label class="row"><input type="checkbox" id="tw_vel"   /> <?php esc_html_e( 'Scroll-velocity headline', 'runweb' ); ?></label>
</aside>

<?php wp_footer(); ?>
</body>
</html>
