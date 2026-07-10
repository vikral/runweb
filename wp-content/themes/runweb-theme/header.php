<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<?php wp_head(); ?>

<style>
/* =============================================================
   NAV — floating pill on desktop, full-width sticky on mobile
   Prefix: nav__ (shared) + nav-panel__ (mobile drawer)
============================================================= */

/* ---- Base reset ---- */
.nav *, .nav-panel * { box-sizing: border-box; }
.nav ul, .nav li, .nav-panel ul, .nav-panel li {
	list-style: none; margin: 0; padding: 0;
}
.nav a, .nav-panel a { text-decoration: none; }

/* ======================
   DESKTOP HEADER (≥992px)
====================== */
.nav {
	position: fixed;
	top: 20px;
	left: 50%;
	transform: translateX(-50%);
	width: calc(100% - 80px);
	max-width: 1380px;
	display: flex;
	align-items: center;
	justify-content: space-between;
	padding: 12px 20px;
	background: rgba(255,255,255,.52);
	backdrop-filter: blur(18px) saturate(150%);
	-webkit-backdrop-filter: blur(18px) saturate(150%);
	border: 1px solid rgba(255,255,255,.7);
	border-radius: 24px;
	z-index: 9999;
	transition: padding .35s, box-shadow .35s, background .35s;
	box-shadow: 0 2px 8px rgba(11,4,24,.04), 0 8px 32px -12px rgba(45,10,84,.08);
}
.nav.is-scrolled {
	box-shadow: 0 4px 24px -8px rgba(45,10,84,.15), 0 1px 2px rgba(11,4,24,.04);
	padding: 10px 20px;
}

/* ---- Logo ---- */
.nav__logo { display: inline-flex; align-items: center; flex-shrink: 0; }
.nav__logo img { height: 34px; width: auto; display: block; }

/* ---- Desktop nav links wrapper ---- */
.nav__links {
	display: flex;
	align-items: center;
	gap: 2px;
}
.nav__links > .menu {
	display: flex;
	align-items: center;
	gap: 2px;
}

/* ---- All nav links ---- */
.nav__links .menu > li > a {
	display: inline-flex;
	align-items: center;
	gap: 5px;
	padding: 9px 15px;
	font-family: var(--sans, system-ui);
	font-size: 14px;
	font-weight: 500;
	color: #2A1B3D;
	border-radius: 999px;
	transition: background .2s, color .2s;
	white-space: nowrap;
}
.nav__links .menu > li > a:hover {
	background: rgba(11,4,24,.06);
	color: #0B0418;
}
.nav__links .current-menu-item > a,
.nav__links .current_page_item > a,
.nav__links .current-menu-ancestor > a {
	background: rgba(129,97,255,.12);
	color: #2D0A54;
}

/* ---- Chevron on items that have sub-menus ---- */
.nav__links .menu-item-has-children > a::after {
	content: '';
	display: inline-block;
	width: 5px;
	height: 5px;
	border-right: 1.5px solid currentColor;
	border-bottom: 1.5px solid currentColor;
	transform: rotate(45deg) translateY(-2px);
	opacity: .55;
	transition: transform .22s ease, opacity .22s;
	flex-shrink: 0;
}
.nav__links .menu-item-has-children:hover > a::after {
	transform: rotate(225deg) translateY(1px);
	opacity: .8;
}

/* ---- Dropdown card ---- */
.nav__links .menu-item-has-children { position: relative; }
.nav__links .sub-menu {
	position: absolute;
	top: 100%;
	left: 50%;
	transform: translateX(-50%) translateY(8px) scale(.97);
	min-width: 210px;
	padding: 6px;
	background: rgba(255,255,255,.96);
	border: 1px solid rgba(129,97,255,.14);
	border-radius: 16px;
	box-shadow: 0 24px 60px -20px rgba(45,10,84,.3), 0 4px 14px -6px rgba(45,10,84,.1), 0 1px 0 rgba(255,255,255,.9) inset;
	backdrop-filter: blur(20px);
	-webkit-backdrop-filter: blur(20px);
	opacity: 0;
	pointer-events: none;
	visibility: hidden;
	transition: opacity .22s ease, transform .22s ease, visibility 0s .22s;
	z-index: 200;
}
/* Invisible bridge so hover doesn't break when moving from link to dropdown */
.nav__links .sub-menu::before {
	content: '';
	position: absolute;
	top: -14px; left: 0; right: 0;
	height: 14px;
}
.nav__links .menu-item-has-children:hover > .sub-menu,
.nav__links .menu-item-has-children:focus-within > .sub-menu {
	opacity: 1;
	pointer-events: auto;
	visibility: visible;
	transform: translateX(-50%) translateY(2px) scale(1);
	transition: opacity .22s ease, transform .22s ease;
}
/* Right-align dropdown for items near the right edge */
.nav__links .menu > li:last-child .sub-menu,
.nav__links .menu > li:nth-last-child(2) .sub-menu {
	left: auto;
	right: 0;
	transform: translateY(8px) scale(.97);
}
.nav__links .menu > li:last-child:hover .sub-menu,
.nav__links .menu > li:nth-last-child(2):hover .sub-menu {
	transform: translateY(2px) scale(1);
}

/* ---- Dropdown items ---- */
.nav__links .sub-menu li { display: block; }
.nav__links .sub-menu a {
	display: flex;
	align-items: center;
	width: 100%;
	padding: 10px 13px;
	border-radius: 10px;
	font-size: 13.5px;
	font-weight: 500;
	color: #2A1B3D;
	gap: 10px;
	white-space: nowrap;
	transition: background .18s, color .18s;
}
.nav__links .sub-menu a::before {
	content: '';
	width: 5px;
	height: 5px;
	border-radius: 50%;
	background: #8161ff;
	opacity: 0;
	flex-shrink: 0;
	transition: opacity .18s;
}
.nav__links .sub-menu a:hover {
	background: rgba(129,97,255,.09);
	color: #2D0A54;
}
.nav__links .sub-menu a:hover::before { opacity: .7; }
.nav__links .sub-menu .current-menu-item > a,
.nav__links .sub-menu .current_page_item > a {
	background: rgba(129,97,255,.12);
	color: #2D0A54;
}
.nav__links .sub-menu .current-menu-item > a::before { opacity: 1; }
/* Divider between dropdown groups */
.nav__links .sub-menu li + li {
	border-top: 1px solid rgba(11,4,24,.04);
}

/* ---- 3rd-level: expands below the parent item inside the same dropdown ---- */

/* Down-pointing arrow on 2nd-level items that have children */
.nav__links .sub-menu .menu-item-has-children > a::after {
	transform: rotate(45deg) translateY(-2px) !important;
	margin-left: auto !important;
	opacity: .45 !important;
}
.nav__links .sub-menu .menu-item-has-children:hover > a::after {
	transform: rotate(225deg) translateY(1px) !important;
	opacity: .8 !important;
}
.nav__links .sub-menu .menu-item-has-children > a {
	font-weight: 600;
}

/* 3rd-level sub-menu: static flow, hidden via max-height until parent hovered */
.nav__links .sub-menu .menu-item-has-children { position: static; }
.nav__links .sub-menu .sub-menu {
	position: static !important;
	transform: none !important;
	opacity: 1 !important;
	visibility: visible !important;
	pointer-events: none !important;
	box-shadow: none !important;
	border: none !important;
	border-top: 1px solid rgba(129,97,255,.1) !important;
	border-radius: 0 !important;
	backdrop-filter: none !important;
	-webkit-backdrop-filter: none !important;
	min-width: 0 !important;
	width: 100% !important;
	background: rgba(129,97,255,.04) !important;
	padding: 4px 0 !important;
	margin: 0 !important;
	max-height: 0 !important;
	overflow: hidden !important;
	transition: max-height .28s ease !important;
	z-index: auto !important;
}
.nav__links .sub-menu .menu-item-has-children:hover > .sub-menu,
.nav__links .sub-menu .menu-item-has-children:focus-within > .sub-menu {
	max-height: 400px !important;
	pointer-events: auto !important;
}
/* Remove the top-bridge pseudo-element on 3rd-level (it's not floating) */
.nav__links .sub-menu .sub-menu::before { display: none !important; }
/* 3rd-level item dividers off */
.nav__links .sub-menu .sub-menu li { border-top: none !important; }
.nav__links .sub-menu .sub-menu a {
	padding: 8px 13px 8px 22px !important;
	font-size: 12.5px !important;
	color: #8161ff !important;
	font-weight: 500 !important;
	border-radius: 8px !important;
}
.nav__links .sub-menu .sub-menu a::before { background: #8161ff !important; opacity: .3 !important; }
.nav__links .sub-menu .sub-menu a:hover {
	background: rgba(129,97,255,.1) !important;
	color: #2D0A54 !important;
}
.nav__links .sub-menu .sub-menu a:hover::before { opacity: .8 !important; }

/* ---- Right actions (CTA + burger) ---- */
.nav__right {
	display: flex;
	align-items: center;
	gap: 10px;
	flex-shrink: 0;
}

/* ---- Hamburger button (hidden on desktop) ---- */
.nav__burger {
	display: none;
	width: 40px;
	height: 40px;
	padding: 0;
	border: 1px solid rgba(11,4,24,.1);
	border-radius: 10px;
	background: #fff;
	cursor: pointer;
	flex-direction: column;
	justify-content: center;
	align-items: center;
	gap: 5px;
	transition: background .2s, border-color .2s, transform .2s;
	flex-shrink: 0;
}
.nav__burger:hover { background: #f4f0ff; border-color: rgba(129,97,255,.3); }
.nav__burger span {
	display: block;
	width: 18px;
	height: 2px;
	border-radius: 999px;
	background: #0B0418;
	transition: transform .28s cubic-bezier(.4,.1,.2,1), opacity .2s, width .2s;
	transform-origin: center;
}
.nav__burger.is-open span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
.nav__burger.is-open span:nth-child(2) { opacity: 0; width: 4px; }
.nav__burger.is-open span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }


/* ===========================================
   MOBILE / TABLET HEADER  (≤991px)
=========================================== */
@media (max-width: 991px) {
	/* Switch from floating pill to full-width sticky bar */
	.nav {
		top: 0;
		left: 0;
		right: 0;
		width: 100%;
		max-width: 100%;
		transform: none;
		border-radius: 0;
		border: none;
		border-bottom: 1px solid rgba(11,4,24,.07);
		padding: 0 20px;
		height: 64px;
		background: rgba(255,255,255,.94);
		backdrop-filter: blur(14px);
		-webkit-backdrop-filter: blur(14px);
		box-shadow: 0 1px 0 rgba(255,255,255,.6) inset, 0 4px 20px -8px rgba(45,10,84,.1);
	}
	.nav.is-scrolled {
		padding: 0 20px;
		box-shadow: 0 4px 20px -8px rgba(45,10,84,.15);
	}

	/* Hide desktop nav */
	.nav__links { display: none !important; }

	/* Show burger */
	.nav__burger { display: flex; }

	/* Compact CTA on mobile */
	.nav__cta {
		padding: 8px 14px !important;
		font-size: 13px !important;
		gap: 6px !important;
	}
	.nav__cta .arrow { display: none; }

	/* Logo slightly smaller */
	.nav__logo img { height: 28px; }
}

@media (max-width: 480px) {
	.nav { padding: 0 16px; }
	.nav__cta { padding: 7px 12px !important; font-size: 12px !important; }
}


/* ===========================================
   MOBILE FULL-WIDTH DROPDOWN PANEL
=========================================== */
.nav-panel {
	position: fixed;
	top: 64px;
	left: 0;
	right: 0;
	z-index: 9998;
	max-height: calc(100dvh - 64px);
	overflow-y: auto;
	background: #fff;
	border-bottom: 1px solid rgba(11,4,24,.06);
	box-shadow: 0 20px 50px -16px rgba(45,10,84,.2);
	opacity: 0;
	pointer-events: none;
	visibility: hidden;
	transform: translateY(-8px);
	transition: opacity .25s ease, transform .25s ease, visibility 0s .25s;
	display: flex;
	flex-direction: column;
}
.nav-panel.is-open {
	opacity: 1;
	pointer-events: auto;
	visibility: visible;
	transform: translateY(0);
	transition: opacity .25s ease, transform .25s ease;
}

/* Panel scroll area */
.nav-panel__body {
	flex: 1;
	padding: 8px 20px;
	overflow-y: auto;
}

/* Mobile menu list */
.nav-panel__menu { margin: 0; padding: 0; }

/* Top-level items */
.nav-panel__menu > .menu-item {
	border-bottom: 1px solid rgba(11,4,24,.06);
}
.nav-panel__menu > .menu-item:last-child { border-bottom: 0; }

/* Item row: link + toggle button side by side */
.nav-panel__menu .menu-item-has-children {
	display: flex;
	flex-wrap: wrap;
	align-items: center;
}
.nav-panel__menu .menu-item-has-children > a {
	flex: 1;
}
.nav-panel__menu .menu-item-has-children > .sub-menu {
	flex-basis: 100%;
}

/* All top-level links */
.nav-panel__menu > .menu-item > a {
	display: flex;
	align-items: center;
	padding: 15px 4px;
	font-family: var(--sans, system-ui);
	font-size: 17px;
	font-weight: 650;
	color: #0B0418;
	transition: color .18s;
}
.nav-panel__menu > .menu-item > a:hover,
.nav-panel__menu > .menu-item.current-menu-item > a,
.nav-panel__menu > .menu-item.current-menu-ancestor > a {
	color: #8161ff;
}

/* Sub-menu (hidden, accordion) */
.nav-panel__menu .sub-menu {
	list-style: none;
	margin: 0;
	padding: 0;
	max-height: 0;
	overflow: hidden;
	transition: max-height .32s ease;
	background: rgba(129,97,255,.03);
	border-radius: 12px;
	margin-bottom: 4px;
}
.nav-panel__menu .menu-item-has-children.mob-open > .sub-menu {
	max-height: 800px;
}
.nav-panel__menu .sub-menu > .menu-item > a {
	display: flex;
	align-items: center;
	gap: 10px;
	padding: 11px 16px;
	font-family: var(--sans, system-ui);
	font-size: 15px;
	font-weight: 500;
	color: #6B6478;
	border-radius: 10px;
	transition: background .18s, color .18s;
}
.nav-panel__menu .sub-menu > .menu-item > a::before {
	content: '';
	width: 5px;
	height: 5px;
	border-radius: 50%;
	background: #8161ff;
	opacity: .5;
	flex-shrink: 0;
}
.nav-panel__menu .sub-menu > .menu-item > a:hover,
.nav-panel__menu .sub-menu > .menu-item.current-menu-item > a {
	background: rgba(129,97,255,.09);
	color: #2D0A54;
}
.nav-panel__menu .sub-menu > .menu-item.current-menu-item > a::before { opacity: 1; }

/* ---- 3rd-level mobile: nested accordion (e.g. SEO Services → Local SEO) ---- */
.nav-panel__menu .sub-menu .menu-item-has-children { display: flex; flex-wrap: wrap; align-items: center; }
.nav-panel__menu .sub-menu .menu-item-has-children > a { flex: 1; }
.nav-panel__menu .sub-menu .menu-item-has-children > .sub-menu { flex-basis: 100%; }
/* Inner sub-menu hidden until parent gets mob-open */
.nav-panel__menu .sub-menu .sub-menu {
	background: rgba(129,97,255,.05);
	border-radius: 8px;
	margin: 2px 0 4px;
	padding: 0;
}
.nav-panel__menu .sub-menu .sub-menu > .menu-item > a {
	padding: 9px 14px 9px 22px !important;
	font-size: 13.5px !important;
	font-weight: 500 !important;
	color: #8161ff !important;
}
.nav-panel__menu .sub-menu .sub-menu > .menu-item > a::before {
	background: #8161ff; opacity: 0.45;
}
.nav-panel__menu .sub-menu .sub-menu > .menu-item > a:hover {
	background: rgba(129,97,255,.1);
	color: #2D0A54 !important;
}
/* 2nd-level parent item that has children: slightly bolder */
.nav-panel__menu .sub-menu > .menu-item-has-children > a {
	font-weight: 600;
	color: #2A1B3D;
}

/* Accordion toggle button (inserted by JS) */
.mob-sub-btn {
	width: 38px;
	height: 38px;
	flex-shrink: 0;
	display: flex;
	align-items: center;
	justify-content: center;
	border: 1px solid rgba(11,4,24,.1);
	border-radius: 10px;
	background: #fff;
	color: #0B0418;
	cursor: pointer;
	transition: background .2s, border-color .2s, color .2s;
	margin: 0;
}
.mob-sub-btn:hover { background: #f4f0ff; border-color: rgba(129,97,255,.3); color: #8161ff; }
.mob-sub-btn svg { transition: transform .25s ease; }
.menu-item-has-children.mob-open > .mob-sub-btn { background: #0B0418; border-color: #0B0418; color: #fff; }
.menu-item-has-children.mob-open > .mob-sub-btn svg { transform: rotate(180deg); }

/* Panel footer with CTA */
.nav-panel__foot {
	padding: 14px 20px 20px;
	border-top: 1px solid rgba(11,4,24,.06);
}
.nav-panel__foot .btn {
	width: 100%;
	justify-content: center;
}

/* Full-screen overlay behind panel */
.nav-overlay {
	position: fixed;
	inset: 0;
	z-index: 9995;
	background: rgba(11,4,24,.28);
	backdrop-filter: blur(2px);
	-webkit-backdrop-filter: blur(2px);
	opacity: 0;
	pointer-events: none;
	transition: opacity .25s ease;
}
.nav-overlay.is-visible {
	opacity: 1;
	pointer-events: auto;
}

/* Panel only shown on mobile/tablet */
@media (min-width: 992px) {
	.nav-panel,
	.nav-overlay { display: none !important; }
}

/* Body lock when menu is open */
body.nav-is-open { overflow: hidden; }

</style>

</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>


<!-- ======================= DESKTOP + TABLET HEADER ======================= -->
<header class="nav" id="nav">

	<!-- Logo -->
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="nav__logo" aria-label="<?php bloginfo( 'name' ); ?> — home">
		<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/runweb-logo.png' ); ?>" alt="<?php bloginfo( 'name' ); ?>" />
	</a>

	<!-- Desktop navigation (hidden on tablet/mobile) -->
	<nav class="nav__links" id="navLinks" aria-label="Primary navigation">
		<?php
		if ( has_nav_menu( 'primary' ) ) {
			wp_nav_menu( [
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'menu',
				'depth'          => 3,
				'fallback_cb'    => false,
			] );
		} else {
			$home = home_url( '/' );
			?>
			<ul class="menu">
				<li class="menu-item menu-item-has-children">
					<a href="<?php echo esc_url( $home ); ?>#services">Services</a>
					<ul class="sub-menu">
						<li class="menu-item"><a href="<?php echo esc_url( $home ); ?>seo-services">SEO Services</a></li>
						<li class="menu-item"><a href="<?php echo esc_url( $home ); ?>local-seo-service">Local SEO</a></li>
						<li class="menu-item"><a href="<?php echo esc_url( $home ); ?>ppc">PPC Advertising</a></li>
						<li class="menu-item"><a href="<?php echo esc_url( $home ); ?>website-design-services-for-small-business">Website Design</a></li>
					</ul>
				</li>
				<li class="menu-item"><a href="<?php echo esc_url( $home ); ?>#pricing">Pricing</a></li>
				<li class="menu-item"><a href="<?php echo esc_url( $home ); ?>blog">Blog</a></li>
				<li class="menu-item"><a href="<?php echo esc_url( $home ); ?>#contact">Contact</a></li>
			</ul>
			<?php
		}
		?>
	</nav>

	<!-- Right: CTA + hamburger -->
	<div class="nav__right">
		<a href="<?php echo esc_url( is_front_page() ? '#contact' : home_url( '/#contact' ) ); ?>" class="btn btn--primary nav__cta">
			Get Started <span class="arrow">&#x2192;</span>
		</a>
		<button class="nav__burger" id="navBurger" aria-expanded="false" aria-controls="navPanel" aria-label="Toggle navigation menu">
			<span></span>
			<span></span>
			<span></span>
		</button>
	</div>

</header>


<!-- ======================= MOBILE FULL-WIDTH PANEL ======================= -->
<div class="nav-panel" id="navPanel" aria-hidden="true" role="dialog" aria-label="Navigation menu">

	<div class="nav-panel__body">
		<?php
		if ( has_nav_menu( 'primary' ) ) {
			wp_nav_menu( [
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'nav-panel__menu',
				'depth'          => 3,
				'fallback_cb'    => false,
			] );
		} else {
			$home = home_url( '/' );
			?>
			<ul class="nav-panel__menu">
				<li class="menu-item menu-item-has-children">
					<a href="<?php echo esc_url( $home ); ?>#services">Services</a>
					<ul class="sub-menu">
						<li class="menu-item"><a href="<?php echo esc_url( $home ); ?>seo-services">SEO Services</a></li>
						<li class="menu-item"><a href="<?php echo esc_url( $home ); ?>local-seo-service">Local SEO</a></li>
						<li class="menu-item"><a href="<?php echo esc_url( $home ); ?>ppc">PPC Advertising</a></li>
						<li class="menu-item"><a href="<?php echo esc_url( $home ); ?>website-design-services-for-small-business">Website Design</a></li>
					</ul>
				</li>
				<li class="menu-item"><a href="<?php echo esc_url( $home ); ?>#pricing">Pricing</a></li>
				<li class="menu-item"><a href="<?php echo esc_url( $home ); ?>blog">Blog</a></li>
				<li class="menu-item"><a href="<?php echo esc_url( $home ); ?>#contact">Contact</a></li>
			</ul>
			<?php
		}
		?>
	</div>

	<div class="nav-panel__foot">
		<a href="<?php echo esc_url( is_front_page() ? '#contact' : home_url( '/#contact' ) ); ?>" class="btn btn--primary">
			Get Started <span class="arrow">&#x2192;</span>
		</a>
	</div>

</div>

<!-- Overlay (dims page behind panel) -->
<div class="nav-overlay" id="navOverlay" aria-hidden="true"></div>


<!-- ======================= HEADER SCRIPTS ======================= -->
<script>
(function () {

	/* ---- Scroll: frosted glass effect ---- */
	var nav = document.getElementById('nav');
	function onScroll() {
		if (nav) nav.classList.toggle('is-scrolled', window.scrollY > 30);
	}
	window.addEventListener('scroll', onScroll, { passive: true });
	onScroll();

	/* ---- Mobile menu toggle ---- */
	var burger  = document.getElementById('navBurger');
	var panel   = document.getElementById('navPanel');
	var overlay = document.getElementById('navOverlay');

	if (!burger || !panel) return;

	function openMenu() {
		burger.classList.add('is-open');
		burger.setAttribute('aria-expanded', 'true');
		panel.classList.add('is-open');
		panel.setAttribute('aria-hidden', 'false');
		if (overlay) { overlay.classList.add('is-visible'); overlay.setAttribute('aria-hidden', 'false'); }
		document.body.classList.add('nav-is-open');
	}

	function closeMenu() {
		burger.classList.remove('is-open');
		burger.setAttribute('aria-expanded', 'false');
		panel.classList.remove('is-open');
		panel.setAttribute('aria-hidden', 'true');
		if (overlay) { overlay.classList.remove('is-visible'); overlay.setAttribute('aria-hidden', 'true'); }
		document.body.classList.remove('nav-is-open');
	}

	burger.addEventListener('click', function () {
		this.getAttribute('aria-expanded') === 'true' ? closeMenu() : openMenu();
	});

	if (overlay) overlay.addEventListener('click', closeMenu);

	/* ESC closes menu */
	document.addEventListener('keydown', function (e) {
		if (e.key === 'Escape') closeMenu();
	});

	/* ---- Accordion sub-menus in mobile panel ---- */
	panel.querySelectorAll('.menu-item-has-children').forEach(function (item) {
		var link = item.querySelector(':scope > a');
		var sub  = item.querySelector(':scope > .sub-menu');
		if (!link || !sub) return;

		/* Insert chevron toggle button after the link */
		var btn = document.createElement('button');
		btn.className = 'mob-sub-btn';
		btn.setAttribute('type', 'button');
		btn.setAttribute('aria-expanded', 'false');
		btn.setAttribute('aria-label', 'Toggle sub-menu');
		btn.innerHTML = '<svg width="12" height="8" viewBox="0 0 12 8" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 1l5 5 5-5"/></svg>';
		link.after(btn);

		btn.addEventListener('click', function (e) {
			e.preventDefault();
			e.stopPropagation();
			var open = item.classList.toggle('mob-open');
			this.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
	});

	/* Close when any sub-menu link is tapped */
	panel.querySelectorAll('.sub-menu a').forEach(function (a) {
		a.addEventListener('click', closeMenu);
	});

	/* Close when a top-level link (without sub-menu) is tapped */
	panel.querySelectorAll('.nav-panel__menu > .menu-item:not(.menu-item-has-children) > a').forEach(function (a) {
		a.addEventListener('click', closeMenu);
	});

})();
</script>
