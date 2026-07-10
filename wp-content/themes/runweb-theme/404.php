<?php
/**
 * 404 Not Found Template
 *
 * @package RunWeb
 */

get_header();
?>

<div style="min-height:70vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:clamp(100px,14vw,160px) var(--pad-x);">
	<div>
		<div style="font-family:var(--sans);font-size:clamp(6rem,18vw,12rem);font-weight:900;color:var(--primary);opacity:.15;line-height:1;user-select:none;">404</div>
		<h1 style="font-family:var(--sans);font-size:clamp(1.5rem,3vw,2.5rem);font-weight:800;color:var(--ink);margin:-20px 0 16px;">
			<?php esc_html_e( 'Page not found.', 'runweb' ); ?>
		</h1>
		<p style="color:var(--muted);max-width:420px;margin:0 auto 32px;font-size:1.05rem;line-height:1.6;">
			<?php esc_html_e( "The page you're looking for doesn't exist or has been moved.", 'runweb' ); ?>
		</p>
		<div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary">
				<?php esc_html_e( 'Back to Home', 'runweb' ); ?> <span class="arrow">→</span>
			</a>
			<a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>" class="btn btn--ghost">
				<?php esc_html_e( 'Contact Us', 'runweb' ); ?>
			</a>
		</div>
	</div>
</div>

<?php get_footer(); ?>
