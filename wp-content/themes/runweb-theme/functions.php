<?php
/**
 * RunWeb Theme Functions
 *
 * @package RunWeb
 * @author  Shubham Kumar
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ------------------------------------------------------------------
   Theme Setup
------------------------------------------------------------------ */
function runweb_setup() {
	load_theme_textdomain( 'runweb', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style' ] );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'responsive-embeds' );

	register_nav_menus( [
		'primary' => __( 'Primary Navigation', 'runweb' ),
		'footer'  => __( 'Footer Navigation', 'runweb' ),
	] );
}
add_action( 'after_setup_theme', 'runweb_setup' );

/* ------------------------------------------------------------------
   Fix HTTP → HTTPS mismatch on production
   (common cause of CSS/JS not loading when site URL uses HTTPS
    but WordPress siteurl option still returns http://)
------------------------------------------------------------------ */
function runweb_fix_ssl( $url ) {
	if ( isset( $_SERVER['HTTPS'] ) && 'on' === $_SERVER['HTTPS'] ) {
		$url = str_replace( 'http://', 'https://', $url );
	}
	// Also handle reverse-proxy / load-balancer forwarded header
	if ( isset( $_SERVER['HTTP_X_FORWARDED_PROTO'] ) && 'https' === $_SERVER['HTTP_X_FORWARDED_PROTO'] ) {
		$url = str_replace( 'http://', 'https://', $url );
	}
	return $url;
}
add_filter( 'template_directory_uri', 'runweb_fix_ssl' );
add_filter( 'stylesheet_directory_uri', 'runweb_fix_ssl' );
add_filter( 'plugins_url', 'runweb_fix_ssl' );

/* ------------------------------------------------------------------
   Enqueue Assets
   — uses filemtime() as version so any file change busts the cache
   — falls back to theme version string if file not readable
------------------------------------------------------------------ */
function runweb_assets() {
	$dir = get_template_directory();
	$uri = get_template_directory_uri();

	/**
	 * Helper: return filemtime as version string, or fallback.
	 */
	$ver = function( $relative_path ) use ( $dir ) {
		$abs = $dir . '/' . ltrim( $relative_path, '/' );
		return file_exists( $abs ) ? (string) filemtime( $abs ) : '1.0.0';
	};

	// Bootstrap 5 CSS (CDN)
	wp_enqueue_style(
		'bootstrap',
		'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css',
		[],
		null
	);

	// Bootstrap 5 JS bundle with Popper (CDN)
	wp_enqueue_script(
		'bootstrap',
		'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js',
		[],
		null,
		true
	);

	// Google Fonts — loaded from Google CDN (no version needed)
	wp_enqueue_style(
		'runweb-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=DM+Sans:wght@400;500;700&family=Instrument+Serif:ital@0;1&display=swap',
		[],
		null
	);

	// Main design-system stylesheet
	wp_enqueue_style(
		'runweb-design',
		$uri . '/assets/css/styles.css',
		[ 'bootstrap', 'runweb-fonts' ],
		$ver( 'assets/css/styles.css' )
	);

	// Theme root style.css (extra overrides)
	wp_enqueue_style(
		'runweb-style',
		get_stylesheet_uri(),
		[ 'runweb-design' ],
		$ver( 'style.css' )
	);

	// Blog / archive / single extra styles
	if ( is_singular( 'post' ) || is_home() || is_archive() || is_category() || is_tag() ) {
		wp_enqueue_style(
			'runweb-blog',
			$uri . '/assets/css/blog.css',
			[ 'runweb-style' ],
			$ver( 'assets/css/blog.css' )
		);
	}

	// Auto-enqueue page-template CSS: page-{slug}.php → assets/css/{slug}.css
	// e.g. page-seo-services.php automatically loads assets/css/seo-services.css
	if ( is_page() ) {
		$tpl = basename( get_page_template() );
		if ( preg_match( '/^page-(.+)\.php$/', $tpl, $m ) ) {
			$css_rel = 'assets/css/' . $m[1] . '.css';
			if ( file_exists( $dir . '/' . $css_rel ) ) {
				wp_enqueue_style(
					'runweb-tpl-' . $m[1],
					$uri . '/' . $css_rel,
					[ 'runweb-style' ],
					$ver( $css_rel )
				);
			}
		}
	}

	// Main scroll / animation JS — loaded in footer
	wp_enqueue_script(
		'runweb-app',
		$uri . '/assets/js/app.js',
		[],
		$ver( 'assets/js/app.js' ),
		true
	);

	// WordPress comment-reply (only when needed)
	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'runweb_assets' );

/* ------------------------------------------------------------------
   Inline brand tokens for JS (must come before app.js)
   Hooked at priority 1 so it fires before other wp_head output.
------------------------------------------------------------------ */
function runweb_inline_tokens() {
	$tokens = [
		'primary'        => '#8161ff',
		'primaryDeep'    => '#2D0A54',
		'ink'            => '#0B0418',
		'paper'          => '#F4F0FF',
		'paperWarm'      => '#F8F5FF',
		'accentHue'      => 268,
		'speedLines'     => true,
		'scrollVelocity' => true,
		'headlineDrift'  => 1.0,
		'grain'          => true,
	];
	echo '<script>window.RW_TOKENS = ' . wp_json_encode( $tokens ) . ';</script>' . "\n";
}
add_action( 'wp_head', 'runweb_inline_tokens', 1 );

/* ------------------------------------------------------------------
   Excerpt
------------------------------------------------------------------ */
add_filter( 'excerpt_length', function() { return 25; } );
add_filter( 'excerpt_more',   function() { return '&hellip;'; } );

/* ------------------------------------------------------------------
   Sidebars / Widget areas
------------------------------------------------------------------ */
function runweb_widgets_init() {
	register_sidebar( [
		'name'          => __( 'Blog Sidebar', 'runweb' ),
		'id'            => 'blog-sidebar',
		'description'   => __( 'Widgets in this area appear on blog and single post pages.', 'runweb' ),
		'before_widget' => '<div id="%1$s" class="widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h4 class="widget__title">',
		'after_title'   => '</h4>',
	] );
	register_sidebar( [
		'name'          => __( 'Footer Widgets', 'runweb' ),
		'id'            => 'footer-widgets',
		'description'   => __( 'Widgets in the footer area.', 'runweb' ),
		'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<h5 class="footer-widget__title">',
		'after_title'   => '</h5>',
	] );
}
add_action( 'widgets_init', 'runweb_widgets_init' );

/* ------------------------------------------------------------------
   Block editor: disable block styles & patterns (keeps front-end clean)
------------------------------------------------------------------ */
add_action( 'after_setup_theme', function() {
	remove_theme_support( 'core-block-patterns' );
} );
