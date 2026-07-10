<?php
/**
 * Template Name: Services Inner Page
 *
 * Reusable dynamic service page — powered by ACF Pro.
 * Create a WordPress Page, set its template to "Services Inner Page",
 * then fill in the ACF fields. Every section is optional: if its
 * primary field is empty the whole section is skipped.
 *
 * @package RunWeb
 */

get_header();

/* ─── Helpers ──────────────────────────────────────────────────────── */
$kh  = [ 'em' => [], 'strong' => [], 'br' => [] ]; // headings
$ksvg = [
	'svg'      => [ 'viewbox' => [], 'fill' => [], 'stroke' => [], 'stroke-width' => [],
	                'stroke-linecap' => [], 'stroke-linejoin' => [], 'width' => [], 'height' => [] ],
	'path'     => [ 'd' => [], 'fill' => [], 'stroke' => [] ],
	'rect'     => [ 'x' => [], 'y' => [], 'width' => [], 'height' => [], 'rx' => [], 'ry' => [],
	                'fill' => [], 'stroke' => [] ],
	'circle'   => [ 'cx' => [], 'cy' => [], 'r' => [], 'fill' => [], 'stroke' => [] ],
	'line'     => [ 'x1' => [], 'y1' => [], 'x2' => [], 'y2' => [], 'stroke' => [] ],
	'polyline' => [ 'points' => [], 'fill' => [], 'stroke' => [] ],
	'polygon'  => [ 'points' => [], 'fill' => [], 'stroke' => [] ],
	'ellipse'  => [ 'cx' => [], 'cy' => [], 'rx' => [], 'ry' => [], 'fill' => [], 'stroke' => [] ],
];

// Builds the mock-UI art block for a How It Works panel.
if ( ! function_exists( 'si_art_html' ) ) {
	function si_art_html( array $panel ): string {
		$type  = $panel['panel_art_type'] ?? 'builder';
		$title = esc_html( $panel['panel_art_title'] ?? '' );
		$rows  = is_array( $panel['panel_art_rows'] ) ? $panel['panel_art_rows'] : [];
		$map   = [ 'ok' => 'ok', 'go' => 'go', 'up' => 'up' ];
		$html  = '';
		foreach ( $rows as $r ) {
			$lbl  = esc_html( $r['art_label']       ?? '' );
			$val  = esc_html( $r['art_status']      ?? '' );
			$st   = $r['art_status_type']            ?? 'neutral';
			$cls  = isset( $map[ $st ] ) ? ' class="' . $map[ $st ] . '"' : '';
			$html .= ( $type === 'dashboard' )
				? '<div class="dash__row"><span>' . $lbl . '</span><b' . $cls . '>' . $val . '</b></div>'
				: '<div class="brow"><span>' . $lbl . '</span><b' . $cls . '>' . $val . '</b></div>';
		}
		$bar = '<div class="builder__bar"><i></i><i></i><i></i><span>' . $title . '</span></div>';
		return ( $type === 'dashboard' )
			? '<div class="dash">'    . $bar . $html . '</div>'
			: '<div class="builder">' . $bar . '<div class="builder__rows">' . $html . '</div></div>';
	}
}

/* ─── Field reads ──────────────────────────────────────────────────── */

// Breadcrumb
$bc_items = get_field( 'breadcrumb_items' ) ?: [];

// Hero
$hero_h1                 = get_field( 'hero_h1' )                 ?: '';
$hero_sub                = get_field( 'hero_sub' )                ?: '';
$hero_meta               = get_field( 'hero_meta' )               ?: [];
$hero_cta_primary_text   = get_field( 'hero_cta_primary_text' )   ?: 'Book a Free Consultation';
$hero_cta_primary_href   = get_field( 'hero_cta_primary_href' )   ?: '#contact';
$hero_cta_ghost_text     = get_field( 'hero_cta_ghost_text' )     ?: "See What's Included";
$hero_cta_ghost_href     = get_field( 'hero_cta_ghost_href' )     ?: '#services';
$hero_widget_search      = get_field( 'hero_widget_search' )      ?: 'your service near me';
$hero_widget_your_name   = get_field( 'hero_widget_your_name' )   ?: 'Your Business';
$hero_widget_your_detail = get_field( 'hero_widget_your_detail' ) ?: '⭐⭐⭐⭐⭐ 87 reviews · Open now';
$hero_widget_your_badge  = get_field( 'hero_widget_your_badge' )  ?: 'RunWeb Client';
$hero_widget_competitors = get_field( 'hero_widget_competitors' ) ?: [];
$hero_widget_note        = get_field( 'hero_widget_note' )        ?: 'Everyone below misses the call →';
$hero_clients_label      = get_field( 'hero_clients_label' )      ?: 'Trusted by businesses across our portfolio';
$hero_clients_logos      = get_field( 'hero_clients_logos' )      ?: [];

// Problem
$prob_title  = get_field( 'problem_title' )  ?: '';
$prob_sub    = get_field( 'problem_sub' )    ?: '';
$prob_quotes = get_field( 'problem_quotes' ) ?: [];
$prob_bridge = get_field( 'problem_bridge' ) ?: '';

// Services
$svc_eyebrow  = get_field( 'services_eyebrow' )  ?: "What's Included";
$svc_title    = get_field( 'services_title' )    ?: '';
$svc_sub      = get_field( 'services_sub' )      ?: '';
$svc_list     = get_field( 'services_list' )     ?: [];
$svc_cta_note = get_field( 'services_cta_note' ) ?: '';
$svc_cta_text = get_field( 'services_cta_text' ) ?: 'Book a Free Consultation';
$svc_cta_href = get_field( 'services_cta_href' ) ?: '#contact';

// Who For
$for_eyebrow  = get_field( 'for_eyebrow' )  ?: 'Who This Is For';
$for_title    = get_field( 'for_title' )    ?: '';
$for_desc     = get_field( 'for_desc' )     ?: '';
$for_list     = get_field( 'for_list' )     ?: [];
$for_cta_text = get_field( 'for_cta_text' ) ?: 'Talk to us about your business →';
$for_cta_href = get_field( 'for_cta_href' ) ?: '#contact';

// How It Works
$how_eyebrow    = get_field( 'how_eyebrow' )  ?: 'The Process';
$how_title      = get_field( 'how_title' )    ?: '';
$how_cta_text   = get_field( 'how_cta_text' ) ?: 'Book a Free Consultation';
$how_cta_href   = get_field( 'how_cta_href' ) ?: '#contact';
$how_panels_raw = get_field( 'how_panels' )   ?: [];
$how_panels     = array_map( function ( $p ) {
	return [
		'num'       => $p['panel_num']       ?? '',
		'heading'   => $p['panel_heading']   ?? '',
		'paragraph' => $p['panel_paragraph'] ?? '',
		'art_html'  => si_art_html( $p ),
	];
}, $how_panels_raw );

// Why Us
$why_eyebrow    = get_field( 'why_eyebrow' )    ?: 'Why RunWeb';
$why_title      = get_field( 'why_title' )      ?: '';
$why_items      = get_field( 'why_items' )      ?: [];
$why_dash_title = get_field( 'why_dash_title' ) ?: 'your account';
$why_dash_rows  = get_field( 'why_dash_rows' )  ?: [];

// Comparison
$cmp_eyebrow    = get_field( 'compare_eyebrow' )        ?: 'The RunWeb Difference';
$cmp_title      = get_field( 'compare_title' )          ?: '';
$cmp_competitor = get_field( 'compare_col_competitor' ) ?: 'Many Agencies';
$cmp_runweb     = get_field( 'compare_col_runweb' )     ?: 'RunWeb';
$cmp_rows       = get_field( 'compare_rows' )           ?: [];

// Trust Bar
$trust_items = get_field( 'trust_items' ) ?: [];

// Pricing CTA
$pricing_eyebrow  = get_field( 'pricing_eyebrow' )  ?: 'Pricing';
$pricing_title    = get_field( 'pricing_title' )    ?: '';
$pricing_sub      = get_field( 'pricing_sub' )      ?: '';
$pricing_cta_text = get_field( 'pricing_cta_text' ) ?: 'View Our Packages';
$pricing_cta_href = get_field( 'pricing_cta_href' ) ?: '#';

// Start Cards
$start_title = get_field( 'start_title' ) ?: '';
$start_cards = get_field( 'start_cards' ) ?: [];

// Related Services
$rel_eyebrow = get_field( 'related_eyebrow' ) ?: 'Related Services';
$rel_title   = get_field( 'related_title' )   ?: '';
$rel_items   = get_field( 'related_items' )   ?: [];

// FAQ
$faq_title = get_field( 'faq_title' ) ?: '';
$faq_items = get_field( 'faq_items' ) ?: [];

// Final CTA
$final_heading          = get_field( 'final_heading' )          ?: '';
$final_paragraph        = get_field( 'final_paragraph' )        ?: '';
$final_cta_primary_text = get_field( 'final_cta_primary_text' ) ?: 'Book a Free Consultation';
$final_cta_primary_href = get_field( 'final_cta_primary_href' ) ?: '#';
$final_cta_ghost_text   = get_field( 'final_cta_ghost_text' )   ?: 'Or email us directly';
$final_cta_ghost_href   = get_field( 'final_cta_ghost_href' )   ?: 'mailto:hello@runweb.site';
?>

<style>
/* ============================================================
   SERVICES INNER PAGE — self-contained styles
   Prefix: si- (avoids all conflicts with theme CSS).
   Inherits theme CSS variables from styles.css.
============================================================ */

.si-page { overflow-x: clip; }

/* ---- Breadcrumb ---- */
.si-breadcrumb {
	display: flex; align-items: center; gap: 8px;
	font-size: 13px; color: var(--muted); margin-bottom: 20px; flex-wrap: wrap;
}
.si-breadcrumb a { color: var(--muted); transition: color .2s; }
.si-breadcrumb a:hover { color: var(--primary); }
.si-breadcrumb span:last-child { color: var(--ink); font-weight: 600; }
.si-breadcrumb .si-sep { opacity: .4; }

/* ================================================================
   SECTION 1 — HERO
================================================================ */
.si-hero {
	padding: clamp(100px, 12vw, 160px) 0 0;
	background: var(--paper);
}
.si-hero__inner {
	max-width: var(--max); margin: 0 auto; padding: 0 var(--pad-x);
	display: grid; grid-template-columns: 1fr 420px;
	gap: 60px; align-items: center;
}
.si-hero__h1 {
	font-family: var(--sans); font-weight: 800;
	font-size: clamp(36px, 5vw, 68px); line-height: .97;
	letter-spacing: -.028em; color: var(--ink); margin: 0 0 20px;
}
.si-hero__h1 em {
	font-family: var(--serif); font-style: italic;
	font-weight: 400; color: var(--primary-deep); letter-spacing: -.01em;
}
.si-hero__sub {
	font-size: clamp(15px, 1.1vw, 17px); line-height: 1.65;
	color: var(--muted); margin: 0 0 22px; max-width: 500px;
}
.si-hero__meta {
	display: flex; align-items: center; gap: 10px;
	font-size: 13px; font-weight: 600; color: var(--ink-2); margin-bottom: 28px;
}
.si-hero__meta-dot { color: var(--primary); font-size: 16px; }
.si-hero__ctas { display: flex; gap: 12px; flex-wrap: wrap; }

/* Map widget */
.si-map {
	background: #fff; border: 1px solid var(--line); border-radius: 20px;
	overflow: hidden;
	box-shadow: 0 60px 120px -50px rgba(45,10,84,.4), 0 20px 40px -20px rgba(45,10,84,.2);
}
.si-map__bar { padding: 11px 14px; border-bottom: 1px solid var(--line); background: var(--paper-warm); }
.si-map__search {
	display: flex; align-items: center; gap: 8px; background: #fff;
	border: 1px solid var(--line); border-radius: 999px; padding: 8px 14px;
	font-size: 13px; color: var(--muted); font-family: var(--sans);
}
.si-map__pack { padding: 6px 0; }
.si-map__item {
	display: flex; align-items: center; gap: 12px; padding: 13px 16px;
	border-bottom: 1px solid rgba(11,4,24,.04); transition: background .2s;
}
.si-map__item--top { background: rgba(129,97,255,.06); border-left: 3px solid var(--primary); }
.si-map__rank { font-family: var(--sans); font-weight: 800; font-size: 17px; color: var(--primary); min-width: 30px; }
.si-map__rank--grey { color: var(--muted); }
.si-map__info { flex: 1; min-width: 0; }
.si-map__info strong { display: block; font-size: 13px; font-weight: 700; color: var(--ink); margin-bottom: 2px; }
.si-map__info span { font-size: 11px; color: var(--muted); }
.si-map__badge {
	font-size: 10px; font-weight: 700; color: var(--primary);
	background: rgba(129,97,255,.1); border: 1px solid rgba(129,97,255,.25);
	border-radius: 999px; padding: 3px 9px; white-space: nowrap; font-family: var(--sans);
}
.si-map__note {
	padding: 11px 16px; font-size: 11px; color: var(--muted); text-align: center;
	font-style: italic; border-top: 1px solid var(--line); font-family: var(--sans);
}

/* Client logos strip */
.si-hero__clients {
	max-width: var(--max); margin: clamp(48px,6vw,80px) auto 0;
	padding: clamp(32px,4vw,52px) var(--pad-x);
	border-top: 1px solid var(--line);
	display: grid; grid-template-columns: auto 1fr; gap: 40px; align-items: center;
}
.si-hero__clients-lbl {
	font-family: var(--sans); font-size: 11px; font-weight: 500;
	letter-spacing: .18em; text-transform: uppercase; color: var(--muted);
}
.si-hero__clients-row {
	display: flex; align-items: center; justify-content: space-around; gap: 32px; flex-wrap: wrap;
}
.si-hero__clients-row img {
	height: clamp(26px, 2.4vw, 38px); width: auto; opacity: .55;
	filter: grayscale(1) brightness(.65); transition: opacity .25s, filter .25s;
}
.si-hero__clients-row img:hover { opacity: 1; filter: none; }

/* ================================================================
   SECTION 2 — PROBLEM
================================================================ */
.si-problem {
	padding: clamp(80px, 10vw, 140px) 0 clamp(60px, 8vw, 100px);
	background: var(--paper-warm); border-top: 1px solid var(--line);
}
.si-problem__inner { max-width: var(--max); margin: 0 auto; padding: 0 var(--pad-x); }
.si-problem__title {
	font-family: var(--sans); font-weight: 800;
	font-size: clamp(32px, 4.8vw, 68px); line-height: 1.02; letter-spacing: -.028em; margin: 0 0 12px;
}
.si-problem__title em { font-family: var(--serif); font-style: italic; font-weight: 400; color: var(--primary-deep); }
.si-problem__sub { font-size: clamp(14px, 1vw, 17px); color: var(--muted); margin: 0 0 40px; }
.si-quotes-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 40px; }
.si-quote-card {
	background: #fff; border: 1px solid var(--line); border-radius: 18px;
	padding: 22px 24px 22px 28px; font-size: clamp(14px, 1vw, 16px); line-height: 1.6;
	color: var(--ink-2); font-style: italic; position: relative;
	box-shadow: 0 1px 0 rgba(255,255,255,.6) inset, 0 18px 40px -20px rgba(45,10,84,.18);
	transition: border-color .25s, box-shadow .25s; font-family: var(--serif);
}
.si-quote-card::before {
	content: '\201C'; position: absolute; top: 10px; left: 16px;
	font-family: var(--serif); font-size: 48px; line-height: 1;
	color: var(--primary); opacity: .2;
}
.si-quote-card:hover {
	border-color: rgba(129,97,255,.35);
	box-shadow: 0 40px 80px -40px rgba(45,10,84,.32), 0 12px 28px -14px rgba(45,10,84,.16);
}
.si-problem__bridge {
	padding: 32px 36px; background: #fff; border: 1px solid var(--line);
	border-left: 3px solid var(--primary); border-radius: 16px;
	font-size: clamp(15px, 1.1vw, 17px); line-height: 1.7; color: var(--ink-2); font-family: var(--sans);
}

/* ================================================================
   SECTION 4 — WHO THIS IS FOR
================================================================ */
.si-for {
	padding: clamp(80px, 10vw, 140px) 0;
	background: #fff; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line);
}
.si-for__inner {
	max-width: var(--max); margin: 0 auto; padding: 0 var(--pad-x);
	display: grid; grid-template-columns: 1fr 1fr; gap: 72px; align-items: start;
}
.si-for__eyebrow {
	font-family: var(--sans); font-size: 11px; font-weight: 700;
	letter-spacing: .18em; text-transform: uppercase; color: var(--primary);
	margin-bottom: 16px; display: block;
}
.si-for__title {
	font-family: var(--sans); font-weight: 800; font-size: clamp(30px, 3.8vw, 56px);
	line-height: 1.03; letter-spacing: -.025em; margin: 0 0 20px;
}
.si-for__title em { font-family: var(--serif); font-style: italic; font-weight: 400; color: var(--primary-deep); }
.si-for__desc { font-size: clamp(14px, 1vw, 16px); line-height: 1.7; color: var(--muted); margin: 0; }
.si-for__list { list-style: none; margin: 0; padding: 0; display: flex; flex-direction: column; gap: 3px; }
.si-for__list li {
	display: flex; align-items: center; gap: 14px; padding: 14px 16px;
	background: var(--paper-warm); border: 1px solid var(--line); border-radius: 12px;
	font-size: 14px; font-weight: 500; color: var(--ink-2); font-family: var(--sans);
	transition: border-color .2s, background .2s;
}
.si-for__list li:hover { border-color: rgba(129,97,255,.3); background: rgba(129,97,255,.04); }
.si-for__list li::before {
	content: ''; width: 7px; height: 7px; background: var(--primary);
	border-radius: 50%; flex-shrink: 0; opacity: .65;
}

/* ================================================================
   SECTION 6 — WHY US
================================================================ */
.si-why-wrap {
	padding: clamp(80px, 10vw, 140px) 0;
	background: var(--paper-warm); border-top: 1px solid var(--line); border-bottom: 1px solid var(--line);
}
.si-why__inner {
	max-width: var(--max); margin: 0 auto; padding: 0 var(--pad-x);
	display: grid; grid-template-columns: 1fr 1fr; gap: 72px; align-items: center;
}
.si-why__eyebrow {
	font-family: var(--sans); font-size: 11px; font-weight: 700;
	letter-spacing: .18em; text-transform: uppercase; color: var(--primary);
	margin-bottom: 16px; display: block;
}
.si-why__title {
	font-family: var(--sans); font-weight: 800; font-size: clamp(30px, 3.8vw, 56px);
	line-height: 1.03; letter-spacing: -.025em; margin: 0 0 32px;
}
.si-why__title em { font-family: var(--serif); font-style: italic; font-weight: 400; color: var(--primary-deep); }
.si-why__list { display: flex; flex-direction: column; gap: 22px; }
.si-why__item { display: flex; gap: 16px; align-items: flex-start; }
.si-why__icon {
	width: 40px; height: 40px; background: rgba(129,97,255,.08);
	border: 1px solid rgba(129,97,255,.18); border-radius: 12px;
	display: flex; align-items: center; justify-content: center; flex-shrink: 0; color: var(--primary);
}
.si-why__icon svg { width: 18px; height: 18px; }
.si-why__item strong { display: block; font-family: var(--sans); font-size: 14px; font-weight: 700; color: var(--ink); margin-bottom: 4px; }
.si-why__item p { font-size: 13px; line-height: 1.6; color: var(--muted); margin: 0; font-family: var(--sans); }
.si-why__dash {
	background: #fff; border: 1px solid var(--line); border-radius: 18px;
	padding: 20px; box-shadow: 0 14px 40px -20px rgba(45,10,84,.22);
}
.si-why__dash-bar {
	display: flex; align-items: center; gap: 6px; padding: 8px 10px;
	background: var(--paper-warm); border-radius: 8px; margin-bottom: 12px;
	font-family: var(--sans); font-size: 11px; color: var(--muted);
}
.si-why__dash-bar i { width: 8px; height: 8px; border-radius: 50%; display: inline-block; }
.si-why__dash-bar i:nth-child(1) { background: #ff5f57; }
.si-why__dash-bar i:nth-child(2) { background: #ffbd2e; }
.si-why__dash-bar i:nth-child(3) { background: #28c840; }
.si-why__dash-row {
	display: flex; justify-content: space-between; align-items: center;
	padding: 11px 14px; border: 1px solid var(--line); border-radius: 10px;
	margin-bottom: 5px; font-size: 13px; font-family: var(--sans); background: var(--paper-warm);
}
.si-why__dash-row:last-child { margin-bottom: 0; }
.si-why__dash-row span { color: var(--muted); }
.si-why__dash-row b { font-weight: 700; color: #15a34a; }
.si-why__dash-row b.si-neutral { color: var(--ink-2); }

/* ================================================================
   SECTION 7 — COMPARISON TABLE
================================================================ */
.si-compare { padding: clamp(80px, 10vw, 140px) 0; background: var(--paper); }
.si-compare__inner { max-width: var(--max); margin: 0 auto; padding: 0 var(--pad-x); }
.si-compare__eyebrow {
	font-family: var(--sans); font-size: 11px; font-weight: 700;
	letter-spacing: .18em; text-transform: uppercase; color: var(--primary);
	margin-bottom: 16px; display: block; text-align: center;
}
.si-compare__title {
	font-family: var(--sans); font-weight: 800; font-size: clamp(28px, 3.8vw, 56px);
	line-height: 1.04; letter-spacing: -.025em; margin: 0 0 48px;
	text-align: center; text-wrap: balance;
}
.si-compare__title em { font-family: var(--serif); font-style: italic; font-weight: 400; color: var(--primary-deep); }
.si-table-wrap {
	overflow-x: auto; border-radius: 18px; border: 1px solid var(--line);
	box-shadow: 0 14px 40px -20px rgba(45,10,84,.2);
}
.si-table { width: 100%; border-collapse: collapse; font-size: 14px; background: #fff; font-family: var(--sans); }
.si-table thead tr { background: var(--paper-warm); border-bottom: 2px solid var(--line); }
.si-table th { padding: 18px 22px; text-align: left; font-weight: 700; font-size: 12px; color: var(--ink); text-transform: uppercase; letter-spacing: .07em; }
.si-table th:nth-child(2) { color: var(--muted); }
.si-table th.si-table__rw { background: var(--ink); color: #fff; }
.si-table td { padding: 16px 22px; border-bottom: 1px solid rgba(11,4,24,.04); color: var(--muted); vertical-align: top; line-height: 1.5; }
.si-table td:first-child { font-weight: 600; color: var(--ink-2); width: 20%; }
.si-table td.si-table__rw { background: rgba(129,97,255,.04); border-left: 2px solid rgba(129,97,255,.18); }
.si-table td.si-table__rw strong { color: var(--ink); }
.si-table tr:last-child td { border-bottom: 0; }
.si-table tbody tr:hover td { background: rgba(129,97,255,.03); }
.si-table tbody tr:hover td.si-table__rw { background: rgba(129,97,255,.08); }

/* ================================================================
   SECTION 10 — PRICING CTA
================================================================ */
.si-pricing-cta {
	padding: clamp(70px, 9vw, 120px) 0; background: var(--paper-warm);
	border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); text-align: center;
}
.si-pricing-cta__inner { max-width: 700px; margin: 0 auto; padding: 0 var(--pad-x); }
.si-pricing-cta__eyebrow {
	font-family: var(--sans); font-size: 11px; font-weight: 700;
	letter-spacing: .18em; text-transform: uppercase; color: var(--primary);
	margin-bottom: 16px; display: block;
}
.si-pricing-cta__title {
	font-family: var(--sans); font-weight: 800; font-size: clamp(28px, 3.6vw, 52px);
	line-height: 1.05; letter-spacing: -.025em; margin: 0 0 16px;
}
.si-pricing-cta__title em { font-family: var(--serif); font-style: italic; font-weight: 400; color: var(--primary-deep); }
.si-pricing-cta__sub { font-size: clamp(14px, 1vw, 16px); color: var(--muted); line-height: 1.65; margin: 0 0 32px; font-family: var(--sans); }

/* ================================================================
   SECTION 11 — START CARDS
================================================================ */
.si-start { padding: clamp(80px, 10vw, 140px) 0; background: var(--paper); }
.si-start__inner { max-width: var(--max); margin: 0 auto; padding: 0 var(--pad-x); }
.si-start__title {
	font-family: var(--sans); font-weight: 800; font-size: clamp(28px, 3.6vw, 52px);
	line-height: 1.05; letter-spacing: -.025em;
	margin: 0 0 clamp(32px, 4vw, 52px); text-align: center;
}
.si-start__title em { font-family: var(--serif); font-style: italic; font-weight: 400; color: var(--primary-deep); }
.si-start__cards { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.si-start__card {
	background: #fff; border: 1px solid var(--line); border-radius: 20px;
	padding: 36px 32px; display: flex; flex-direction: column; gap: 14px;
	box-shadow: 0 1px 0 rgba(255,255,255,.6) inset, 0 18px 40px -20px rgba(45,10,84,.18);
	transition: border-color .3s, box-shadow .3s;
}
.si-start__card:hover {
	border-color: rgba(129,97,255,.3);
	box-shadow: 0 40px 80px -40px rgba(45,10,84,.32), 0 12px 28px -14px rgba(45,10,84,.16);
}
.si-start__card--dark { background: var(--ink); border-color: var(--ink); color: #fff; }
.si-start__pill {
	font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: .08em;
	color: var(--primary); background: rgba(129,97,255,.1); border: 1px solid rgba(129,97,255,.22);
	border-radius: 999px; padding: 4px 12px; display: inline-block; align-self: flex-start; font-family: var(--sans);
}
.si-start__pill--light { color: var(--primary-soft, #a588ff); background: rgba(129,97,255,.15); border-color: rgba(165,136,255,.25); }
.si-start__card h3 { font-family: var(--sans); font-weight: 800; font-size: clamp(22px, 2vw, 30px); letter-spacing: -.02em; margin: 0; color: var(--ink); }
.si-start__card--dark h3 { color: #fff; }
.si-start__card p { font-size: clamp(13px, .95vw, 15px); line-height: 1.65; color: var(--muted); margin: 0; font-family: var(--sans); }
.si-start__card--dark p { color: rgba(255,255,255,.55); }

/* ================================================================
   RESPONSIVE
================================================================ */
@media (max-width: 860px) {
	.si-hero__inner   { grid-template-columns: 1fr; gap: 40px; }
	.si-for__inner    { grid-template-columns: 1fr; gap: 40px; }
	.si-why__inner    { grid-template-columns: 1fr; gap: 40px; }
	.si-start__cards  { grid-template-columns: 1fr; }
	.si-hero__clients { grid-template-columns: 1fr; gap: 16px; text-align: center; }
	.si-hero__clients-row { justify-content: center; }
	.si-quotes-grid   { grid-template-columns: 1fr; }
}
@media (max-width: 640px) {
	.si-hero__ctas      { flex-direction: column; }
	.si-hero__ctas .btn { width: 100%; justify-content: center; }
	.si-table th,
	.si-table td        { padding: 12px 14px; font-size: 12px; }
	.si-start__card     { padding: 26px 22px; }
	.si-problem__bridge { padding: 22px 20px; }
}
</style>

<main id="top" class="si-page">

<?php /* ====== SECTION 1 — HERO ====== */ if ( $hero_h1 ) : ?>
<section class="si-hero">
	<div class="si-hero__inner">

		<div class="si-hero__content">
			<?php if ( $bc_items ) : ?>
			<nav class="si-breadcrumb" aria-label="Breadcrumb">
				<?php foreach ( $bc_items as $i => $bc ) :
					$is_last = ( $i === count( $bc_items ) - 1 );
				?>
					<?php if ( ! $is_last && ! empty( $bc['bc_href'] ) ) : ?>
						<a href="<?= esc_url( $bc['bc_href'] ) ?>"><?= esc_html( $bc['bc_label'] ) ?></a>
						<span class="si-sep" aria-hidden="true">›</span>
					<?php else : ?>
						<span><?= esc_html( $bc['bc_label'] ) ?></span>
					<?php endif; ?>
				<?php endforeach; ?>
			</nav>
			<?php endif; ?>

			<h1 class="si-hero__h1"><?= wp_kses( $hero_h1, $kh ) ?></h1>

			<?php if ( $hero_sub ) : ?>
			<p class="si-hero__sub"><?= esc_html( $hero_sub ) ?></p>
			<?php endif; ?>

			<?php if ( $hero_meta ) : ?>
			<div class="si-hero__meta">
				<?php foreach ( $hero_meta as $i => $m ) : ?>
					<?php if ( $i > 0 ) : ?><span class="si-hero__meta-dot" aria-hidden="true">·</span><?php endif; ?>
					<span><?= esc_html( $m['meta_text'] ) ?></span>
				<?php endforeach; ?>
			</div>
			<?php endif; ?>

			<div class="si-hero__ctas">
				<a href="<?= esc_url( $hero_cta_primary_href ) ?>" class="btn btn--primary">
					<?= esc_html( $hero_cta_primary_text ) ?> <span class="arrow">→</span>
				</a>
				<?php if ( $hero_cta_ghost_text ) : ?>
				<a href="<?= esc_url( $hero_cta_ghost_href ) ?>" class="btn btn--ghost">
					<?= esc_html( $hero_cta_ghost_text ) ?> →
				</a>
				<?php endif; ?>
			</div>
		</div>

		<div class="si-map" aria-hidden="true">
			<div class="si-map__bar">
				<div class="si-map__search">
					<svg width="13" height="13" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round">
						<circle cx="6" cy="6" r="4.5"/><path d="m9.5 9.5 3 3"/>
					</svg>
					<span><?= esc_html( $hero_widget_search ) ?></span>
				</div>
			</div>
			<div class="si-map__pack">
				<div class="si-map__item si-map__item--top">
					<div class="si-map__rank">#1</div>
					<div class="si-map__info">
						<strong><?= esc_html( $hero_widget_your_name ) ?></strong>
						<span><?= esc_html( $hero_widget_your_detail ) ?></span>
					</div>
					<?php if ( $hero_widget_your_badge ) : ?>
					<div class="si-map__badge"><?= esc_html( $hero_widget_your_badge ) ?></div>
					<?php endif; ?>
				</div>
				<?php foreach ( $hero_widget_competitors as $i => $comp ) : ?>
				<div class="si-map__item"<?= ( $i === count( $hero_widget_competitors ) - 1 ) ? ' style="border-bottom:0"' : '' ?>>
					<div class="si-map__rank si-map__rank--grey">#<?= $i + 2 ?></div>
					<div class="si-map__info">
						<strong><?= esc_html( $comp['comp_name'] ) ?></strong>
						<?php if ( $comp['comp_detail'] ) : ?>
						<span><?= esc_html( $comp['comp_detail'] ) ?></span>
						<?php endif; ?>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
			<?php if ( $hero_widget_note ) : ?>
			<div class="si-map__note"><?= esc_html( $hero_widget_note ) ?></div>
			<?php endif; ?>
		</div>

	</div>

	<?php if ( $hero_clients_logos ) : ?>
	<div class="si-hero__clients">
		<span class="si-hero__clients-lbl"><?= esc_html( $hero_clients_label ) ?></span>
		<div class="si-hero__clients-row">
			<?php foreach ( $hero_clients_logos as $logo ) :
				$src = is_array( $logo['logo_image'] ) ? $logo['logo_image']['url'] : $logo['logo_image'];
			?>
				<img src="<?= esc_url( $src ) ?>" alt="<?= esc_attr( $logo['logo_alt'] ) ?>">
			<?php endforeach; ?>
		</div>
	</div>
	<?php endif; ?>
</section>
<?php endif; ?>


<?php /* ====== SECTION 2 — PROBLEM ====== */ if ( $prob_title || $prob_quotes ) : ?>
<section class="si-problem" id="problem">
	<div class="si-problem__inner">
		<?php if ( $prob_title ) : ?>
		<h2 class="si-problem__title"><?= wp_kses( $prob_title, $kh ) ?></h2>
		<?php endif; ?>
		<?php if ( $prob_sub ) : ?>
		<p class="si-problem__sub"><?= esc_html( $prob_sub ) ?></p>
		<?php endif; ?>
		<?php if ( $prob_quotes ) : ?>
		<div class="si-quotes-grid">
			<?php foreach ( $prob_quotes as $q ) : ?>
			<div class="si-quote-card"><?= esc_html( $q['quote_text'] ) ?></div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
		<?php if ( $prob_bridge ) : ?>
		<div class="si-problem__bridge"><?= esc_html( $prob_bridge ) ?></div>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>


<?php /* ====== SECTION 3 — SERVICES ====== */ if ( $svc_list ) : ?>
<section class="services" id="services">
	<header class="sec__head">
		<?php if ( $svc_eyebrow ) : ?>
		<div class="sec__eyebrow"><?= esc_html( $svc_eyebrow ) ?></div>
		<?php endif; ?>
		<?php if ( $svc_title ) : ?>
		<h2 class="sec__title"><?= wp_kses( $svc_title, $kh ) ?></h2>
		<?php endif; ?>
		<?php if ( $svc_sub ) : ?>
		<p class="sec__sub"><?= esc_html( $svc_sub ) ?></p>
		<?php endif; ?>
	</header>

	<div class="services__list">
		<?php foreach ( $svc_list as $svc ) : ?>
		<article class="svc-row">
			<div class="svc-row__num"><?= esc_html( $svc['svc_num'] ) ?></div>
			<div class="svc-row__icon">
				<?= wp_kses( $svc['svc_icon_svg'], $ksvg ) ?>
			</div>
			<div class="svc-row__body">
				<h3><?= esc_html( $svc['svc_heading'] ) ?></h3>
				<p><?= esc_html( $svc['svc_paragraph'] ) ?></p>
			</div>
			<a href="<?= esc_url( $svc['svc_cta_href'] ?: '#contact' ) ?>" class="svc-row__cta">
				<?= esc_html( $svc['svc_cta_text'] ?: 'Get started →' ) ?>
			</a>
		</article>
		<?php endforeach; ?>
	</div>

	<div class="services__cta-block">
		<?php if ( $svc_cta_note ) : ?>
		<p><?= esc_html( $svc_cta_note ) ?></p>
		<?php endif; ?>
		<a href="<?= esc_url( $svc_cta_href ) ?>" class="btn btn--primary btn--lg">
			<?= esc_html( $svc_cta_text ) ?> <span class="arrow">→</span>
		</a>
	</div>
</section>
<?php endif; ?>


<?php /* ====== SECTION 4 — WHO THIS IS FOR ====== */ if ( $for_list ) : ?>
<section class="si-for" id="who">
	<div class="si-for__inner">
		<div>
			<?php if ( $for_eyebrow ) : ?>
			<span class="si-for__eyebrow"><?= esc_html( $for_eyebrow ) ?></span>
			<?php endif; ?>
			<?php if ( $for_title ) : ?>
			<h2 class="si-for__title"><?= wp_kses( $for_title, $kh ) ?></h2>
			<?php endif; ?>
			<?php if ( $for_desc ) : ?>
			<p class="si-for__desc"><?= esc_html( $for_desc ) ?></p>
			<?php endif; ?>
		</div>
		<div>
			<ul class="si-for__list">
				<?php foreach ( $for_list as $item ) : ?>
				<li><?= esc_html( $item['for_item'] ) ?></li>
				<?php endforeach; ?>
			</ul>
			<a href="<?= esc_url( $for_cta_href ) ?>" class="btn btn--ghost" style="margin-top:20px;">
				<?= esc_html( $for_cta_text ) ?>
			</a>
		</div>
	</div>
</section>
<?php endif; ?>


<?php /* ====== SECTION 5 — HOW IT WORKS ====== */ if ( $how_panels ) : ?>
<?php get_template_part( 'template-parts/how-section', null, [
	'eyebrow'  => $how_eyebrow,
	'title'    => $how_title,
	'cta_text' => $how_cta_text,
	'cta_href' => $how_cta_href,
	'panels'   => $how_panels,
] ); ?>
<?php endif; ?>


<?php /* ====== SECTION 6 — WHY US ====== */ if ( $why_items ) : ?>
<section class="si-why-wrap" id="why">
	<div class="si-why__inner">
		<div>
			<?php if ( $why_eyebrow ) : ?>
			<span class="si-why__eyebrow"><?= esc_html( $why_eyebrow ) ?></span>
			<?php endif; ?>
			<?php if ( $why_title ) : ?>
			<h2 class="si-why__title"><?= wp_kses( $why_title, $kh ) ?></h2>
			<?php endif; ?>
			<div class="si-why__list">
				<?php foreach ( $why_items as $item ) : ?>
				<div class="si-why__item">
					<div class="si-why__icon">
						<?= wp_kses( $item['why_icon_svg'], $ksvg ) ?>
					</div>
					<div>
						<strong><?= esc_html( $item['why_strong'] ) ?></strong>
						<p><?= esc_html( $item['why_paragraph'] ) ?></p>
					</div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php if ( $why_dash_rows ) : ?>
		<div class="si-why__dash" aria-hidden="true">
			<div class="si-why__dash-bar">
				<i></i><i></i><i></i>&nbsp;<?= esc_html( $why_dash_title ) ?>
			</div>
			<?php foreach ( $why_dash_rows as $row ) : ?>
			<div class="si-why__dash-row">
				<span><?= esc_html( $row['dash_label'] ) ?></span>
				<b<?= $row['dash_is_neutral'] ? ' class="si-neutral"' : '' ?>><?= esc_html( $row['dash_value'] ) ?></b>
			</div>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>


<?php /* ====== SECTION 7 — COMPARISON TABLE ====== */ if ( $cmp_rows ) : ?>
<section class="si-compare" id="compare">
	<div class="si-compare__inner">
		<?php if ( $cmp_eyebrow ) : ?>
		<span class="si-compare__eyebrow"><?= esc_html( $cmp_eyebrow ) ?></span>
		<?php endif; ?>
		<?php if ( $cmp_title ) : ?>
		<h2 class="si-compare__title"><?= wp_kses( $cmp_title, $kh ) ?></h2>
		<?php endif; ?>
		<div class="si-table-wrap">
			<table class="si-table">
				<thead>
					<tr>
						<th></th>
						<th><?= esc_html( $cmp_competitor ) ?></th>
						<th class="si-table__rw"><?= esc_html( $cmp_runweb ) ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $cmp_rows as $row ) : ?>
					<tr>
						<td><?= esc_html( $row['row_feature'] ) ?></td>
						<td><?= esc_html( $row['row_competitor'] ) ?></td>
						<td class="si-table__rw"><strong><?= esc_html( $row['row_runweb'] ) ?></strong></td>
					</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</section>
<?php endif; ?>


<?php /* ====== SECTION 8 — TRUST BAR ====== */ if ( $trust_items ) : ?>
<div class="trust-bar">
	<div class="trust-bar__inner">
		<?php foreach ( $trust_items as $i => $t ) : ?>
			<?php if ( $i > 0 ) : ?><span class="trust-bar__sep" aria-hidden="true">·</span><?php endif; ?>
			<div class="trust-bar__item"><?= esc_html( $t['trust_text'] ) ?></div>
		<?php endforeach; ?>
	</div>
</div>
<?php endif; ?>


<?php /* ====== SECTION 9 — TESTIMONIALS ====== */
get_template_part( 'template-parts/testimonials', null, [ 'section_id' => 'reviews' ] );
?>


<?php /* ====== SECTION 10 — PRICING CTA ====== */ if ( $pricing_title ) : ?>
<section class="si-pricing-cta" id="pricing">
	<div class="si-pricing-cta__inner">
		<?php if ( $pricing_eyebrow ) : ?>
		<span class="si-pricing-cta__eyebrow"><?= esc_html( $pricing_eyebrow ) ?></span>
		<?php endif; ?>
		<h2 class="si-pricing-cta__title"><?= wp_kses( $pricing_title, $kh ) ?></h2>
		<?php if ( $pricing_sub ) : ?>
		<p class="si-pricing-cta__sub"><?= esc_html( $pricing_sub ) ?></p>
		<?php endif; ?>
		<a href="<?= esc_url( $pricing_cta_href ) ?>" class="btn btn--primary btn--lg">
			<?= esc_html( $pricing_cta_text ) ?> <span class="arrow">→</span>
		</a>
	</div>
</section>
<?php endif; ?>


<?php /* ====== SECTION 11 — START CARDS ====== */ if ( $start_cards ) : ?>
<section class="si-start" id="start">
	<div class="si-start__inner">
		<?php if ( $start_title ) : ?>
		<h2 class="si-start__title"><?= wp_kses( $start_title, $kh ) ?></h2>
		<?php endif; ?>
		<div class="si-start__cards">
			<?php foreach ( $start_cards as $card ) :
				$is_dark = ! empty( $card['card_is_dark'] );
			?>
			<div class="si-start__card<?= $is_dark ? ' si-start__card--dark' : '' ?>">
				<?php if ( $card['card_pill'] ) : ?>
				<div class="si-start__pill<?= $is_dark ? ' si-start__pill--light' : '' ?>">
					<?= esc_html( $card['card_pill'] ) ?>
				</div>
				<?php endif; ?>
				<h3><?= esc_html( $card['card_heading'] ) ?></h3>
				<p><?= esc_html( $card['card_paragraph'] ) ?></p>
				<a href="<?= esc_url( $card['card_cta_href'] ?: '#contact' ) ?>"
				   class="btn btn--primary"
				   style="align-self:flex-start;<?= $is_dark ? 'background:#fff;color:var(--ink);' : '' ?>">
					<?= esc_html( $card['card_cta_text'] ?: 'Get Started' ) ?> <span class="arrow">→</span>
				</a>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>


<?php /* ====== SECTION 12 — RELATED SERVICES ====== */ if ( $rel_items ) : ?>
<section class="industries" id="related">
	<header class="sec__head sec__head--center">
		<?php if ( $rel_eyebrow ) : ?>
		<div class="sec__eyebrow"><?= esc_html( $rel_eyebrow ) ?></div>
		<?php endif; ?>
		<?php if ( $rel_title ) : ?>
		<h2 class="sec__title"><?= wp_kses( $rel_title, $kh ) ?></h2>
		<?php endif; ?>
	</header>
	<div class="ind__list">
		<?php foreach ( $rel_items as $item ) : ?>
		<article class="ind">
			<div class="ind__num"><?= esc_html( $item['rel_num'] ) ?></div>
			<div class="ind__copy">
				<h3><?= esc_html( $item['rel_heading'] ) ?></h3>
				<p><?= esc_html( $item['rel_paragraph'] ) ?></p>
			</div>
			<?php if ( ! empty( $item['rel_cta_href'] ) ) : ?>
			<a href="<?= esc_url( $item['rel_cta_href'] ) ?>" class="ind__cta">
				<?= esc_html( $item['rel_cta_text'] ?: 'Learn more →' ) ?>
			</a>
			<?php else : ?>
			<div class="ind__cta"><?= esc_html( $item['rel_cta_text'] ?: 'Learn more →' ) ?></div>
			<?php endif; ?>
		</article>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>


<?php /* ====== SECTION 13 — FAQ ====== */ if ( $faq_items ) : ?>
<section class="faq" id="faq">
	<header class="sec__head">
		<?php if ( $faq_title ) : ?>
		<h2 class="sec__title"><?= wp_kses( $faq_title, $kh ) ?></h2>
		<?php endif; ?>
	</header>
	<div class="faq__list">
		<?php foreach ( $faq_items as $item ) : ?>
		<details class="faq__item">
			<summary class="faq__q"><?= esc_html( $item['faq_question'] ) ?></summary>
			<div class="faq__a"><?= wp_kses_post( $item['faq_answer'] ) ?></div>
		</details>
		<?php endforeach; ?>
	</div>
</section>
<?php endif; ?>


<?php /* ====== SECTION 14 — FINAL CTA ====== */ if ( $final_heading ) : ?>
<section class="final" id="contact">
	<div class="final__card">
		<div class="final__bg" aria-hidden="true"></div>
		<h2><?= wp_kses( $final_heading, $kh ) ?></h2>
		<?php if ( $final_paragraph ) : ?>
		<p><?= esc_html( $final_paragraph ) ?></p>
		<?php endif; ?>
		<div class="final__ctas">
			<a href="<?= esc_url( $final_cta_primary_href ) ?>" class="btn btn--primary btn--lg">
				<?= esc_html( $final_cta_primary_text ) ?> <span class="arrow">→</span>
			</a>
			<?php if ( $final_cta_ghost_text ) : ?>
			<a href="<?= esc_url( $final_cta_ghost_href ) ?>" class="btn btn--ghost btn--lg">
				<?= esc_html( $final_cta_ghost_text ) ?>
			</a>
			<?php endif; ?>
		</div>
	</div>
</section>
<?php endif; ?>

</main>

<?php get_footer(); ?>
