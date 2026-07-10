<?php
/**
 * Template Name: Local SEO Service Page
 *
 * Save this file as page-local-seo.php inside your RunWeb theme folder.
 * In WordPress: create a new Page, set template to "Local SEO Service Page".
 *
 * @package RunWeb
 */

get_header();
?>

<style>
/* ============================================================
   LOCAL SEO PAGE — self-contained styles
   All classes prefixed lseo- to avoid conflicts with theme CSS.
   Inherits theme CSS variables (--primary, --ink, --paper etc.)
   from styles.css which is already enqueued by the theme.
============================================================ */

/* ---- Page-level reset for sections ---- */
.lseo-page { overflow-x: clip; }

/* ---- Breadcrumb ---- */
.lseo-breadcrumb {
	display: flex;
	align-items: center;
	gap: 8px;
	font-size: 13px;
	color: var(--muted);
	margin-bottom: 20px;
	flex-wrap: wrap;
}
.lseo-breadcrumb a { color: var(--muted); transition: color .2s; }
.lseo-breadcrumb a:hover { color: var(--primary); }
.lseo-breadcrumb span:last-child { color: var(--ink); font-weight: 600; }
.lseo-breadcrumb .lseo-sep { opacity: .4; }

/* ================================================================
   SECTION 1 — HERO
================================================================ */
.lseo-hero {
	padding: clamp(100px, 12vw, 160px) 0 0;
	background: var(--paper);
}
.lseo-hero__inner {
	max-width: var(--max);
	margin: 0 auto;
	padding: 0 var(--pad-x);
	display: grid;
	grid-template-columns: 1fr 420px;
	gap: 60px;
	align-items: center;
}
.lseo-hero__h1 {
	font-family: var(--sans);
	font-weight: 800;
	font-size: clamp(36px, 5vw, 68px);
	line-height: .97;
	letter-spacing: -.028em;
	color: var(--ink);
	margin: 0 0 20px;
}
.lseo-hero__h1 em {
	font-family: var(--serif);
	font-style: italic;
	font-weight: 400;
	color: var(--primary-deep);
	letter-spacing: -.01em;
}
.lseo-hero__sub {
	font-size: clamp(15px, 1.1vw, 17px);
	line-height: 1.65;
	color: var(--muted);
	margin: 0 0 22px;
	max-width: 500px;
}
.lseo-hero__meta {
	display: flex;
	align-items: center;
	gap: 10px;
	font-size: 13px;
	font-weight: 600;
	color: var(--ink-2);
	margin-bottom: 28px;
}
.lseo-hero__meta-dot { color: var(--primary); font-size: 16px; }
.lseo-hero__ctas { display: flex; gap: 12px; flex-wrap: wrap; }

/* Map widget */
.lseo-map {
	background: #fff;
	border: 1px solid var(--line);
	border-radius: 20px;
	overflow: hidden;
	box-shadow: 0 60px 120px -50px rgba(45,10,84,.4), 0 20px 40px -20px rgba(45,10,84,.2);
}
.lseo-map__bar {
	padding: 11px 14px;
	border-bottom: 1px solid var(--line);
	background: var(--paper-warm);
}
.lseo-map__search {
	display: flex;
	align-items: center;
	gap: 8px;
	background: #fff;
	border: 1px solid var(--line);
	border-radius: 999px;
	padding: 8px 14px;
	font-size: 13px;
	color: var(--muted);
	font-family: var(--sans);
}
.lseo-map__pack { padding: 6px 0; }
.lseo-map__item {
	display: flex;
	align-items: center;
	gap: 12px;
	padding: 13px 16px;
	border-bottom: 1px solid rgba(11,4,24,.04);
	transition: background .2s;
}
.lseo-map__item--top {
	background: rgba(129,97,255,.06);
	border-left: 3px solid var(--primary);
}
.lseo-map__rank {
	font-family: var(--sans);
	font-weight: 800;
	font-size: 17px;
	color: var(--primary);
	min-width: 30px;
}
.lseo-map__rank--grey { color: var(--muted); }
.lseo-map__info { flex: 1; min-width: 0; }
.lseo-map__info strong {
	display: block;
	font-size: 13px;
	font-weight: 700;
	color: var(--ink);
	margin-bottom: 2px;
}
.lseo-map__info span { font-size: 11px; color: var(--muted); }
.lseo-map__badge {
	font-size: 10px;
	font-weight: 700;
	color: var(--primary);
	background: rgba(129,97,255,.1);
	border: 1px solid rgba(129,97,255,.25);
	border-radius: 999px;
	padding: 3px 9px;
	white-space: nowrap;
	font-family: var(--sans);
}
.lseo-map__note {
	padding: 11px 16px;
	font-size: 11px;
	color: var(--muted);
	text-align: center;
	font-style: italic;
	border-top: 1px solid var(--line);
	font-family: var(--sans);
}

/* Client logos strip below hero */
.lseo-hero__clients {
	max-width: var(--max);
	margin: clamp(48px,6vw,80px) auto 0;
	padding: clamp(32px,4vw,52px) var(--pad-x);
	border-top: 1px solid var(--line);
	display: grid;
	grid-template-columns: auto 1fr;
	gap: 40px;
	align-items: center;
}
.lseo-hero__clients-lbl {
	font-family: var(--sans);
	font-size: 11px;
	font-weight: 500;
	letter-spacing: .18em;
	text-transform: uppercase;
	color: var(--muted);
}
.lseo-hero__clients-row {
	display: flex;
	align-items: center;
	justify-content: space-around;
	gap: 32px;
	flex-wrap: wrap;
}
.lseo-hero__clients-row img {
	height: clamp(26px, 2.4vw, 38px);
	width: auto;
	opacity: .55;
	filter: grayscale(1) brightness(.65);
	transition: opacity .25s, filter .25s;
}
.lseo-hero__clients-row img:hover { opacity: 1; filter: none; }

/* ================================================================
   SECTION 2 — PROBLEM
================================================================ */
.lseo-problem {
	padding: clamp(80px, 10vw, 140px) 0 clamp(60px, 8vw, 100px);
	background: var(--paper-warm);
	border-top: 1px solid var(--line);
}
.lseo-problem__inner {
	max-width: var(--max);
	margin: 0 auto;
	padding: 0 var(--pad-x);
}
.lseo-problem__title {
	font-family: var(--sans);
	font-weight: 800;
	font-size: clamp(32px, 4.8vw, 68px);
	line-height: 1.02;
	letter-spacing: -.028em;
	margin: 0 0 12px;
}
.lseo-problem__title em {
	font-family: var(--serif);
	font-style: italic;
	font-weight: 400;
	color: var(--primary-deep);
}
.lseo-problem__sub {
	font-size: clamp(14px, 1vw, 17px);
	color: var(--muted);
	margin: 0 0 40px;
}
.lseo-quotes-grid {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 14px;
	margin-bottom: 40px;
}
.lseo-quote-card {
	background: #fff;
	border: 1px solid var(--line);
	border-radius: 18px;
	padding: 22px 24px 22px 28px;
	font-size: clamp(14px, 1vw, 16px);
	line-height: 1.6;
	color: var(--ink-2);
	font-style: italic;
	position: relative;
	box-shadow: 0 1px 0 rgba(255,255,255,.6) inset, 0 18px 40px -20px rgba(45,10,84,.18);
	transition: border-color .25s, box-shadow .25s;
	font-family: var(--serif);
}
.lseo-quote-card::before {
	content: '\201C';
	position: absolute;
	top: 10px; left: 16px;
	font-family: var(--serif);
	font-size: 48px;
	line-height: 1;
	color: var(--primary);
	opacity: .2;
}
.lseo-quote-card:hover {
	border-color: rgba(129,97,255,.35);
	box-shadow: 0 40px 80px -40px rgba(45,10,84,.32), 0 12px 28px -14px rgba(45,10,84,.16);
}
.lseo-problem__bridge {
	padding: 32px 36px;
	background: #fff;
	border: 1px solid var(--line);
	border-left: 3px solid var(--primary);
	border-radius: 16px;
	font-size: clamp(15px, 1.1vw, 17px);
	line-height: 1.7;
	color: var(--ink-2);
	font-family: var(--sans);
}

/* ================================================================
   SECTION 3 — SERVICES (reuses theme .services, .svc-row etc.)
   No extra CSS needed — theme handles it.
================================================================ */

/* ================================================================
   SECTION 4 — WHO THIS IS FOR
================================================================ */
.lseo-for {
	padding: clamp(80px, 10vw, 140px) 0;
	background: #fff;
	border-top: 1px solid var(--line);
	border-bottom: 1px solid var(--line);
}
.lseo-for__inner {
	max-width: var(--max);
	margin: 0 auto;
	padding: 0 var(--pad-x);
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 72px;
	align-items: start;
}
.lseo-for__eyebrow {
	font-family: var(--sans);
	font-size: 11px;
	font-weight: 700;
	letter-spacing: .18em;
	text-transform: uppercase;
	color: var(--primary);
	margin-bottom: 16px;
	display: block;
}
.lseo-for__title {
	font-family: var(--sans);
	font-weight: 800;
	font-size: clamp(30px, 3.8vw, 56px);
	line-height: 1.03;
	letter-spacing: -.025em;
	margin: 0 0 20px;
}
.lseo-for__title em {
	font-family: var(--serif);
	font-style: italic;
	font-weight: 400;
	color: var(--primary-deep);
}
.lseo-for__desc {
	font-size: clamp(14px, 1vw, 16px);
	line-height: 1.7;
	color: var(--muted);
	margin: 0;
}
.lseo-for__list {
	list-style: none;
	margin: 0;
	padding: 0;
	display: flex;
	flex-direction: column;
	gap: 3px;
}
.lseo-for__list li {
	display: flex;
	align-items: center;
	gap: 14px;
	padding: 14px 16px;
	background: var(--paper-warm);
	border: 1px solid var(--line);
	border-radius: 12px;
	font-size: 14px;
	font-weight: 500;
	color: var(--ink-2);
	font-family: var(--sans);
	transition: border-color .2s, background .2s;
}
.lseo-for__list li:hover {
	border-color: rgba(129,97,255,.3);
	background: rgba(129,97,255,.04);
}
.lseo-for__list li::before {
	content: '';
	width: 7px; height: 7px;
	background: var(--primary);
	border-radius: 50%;
	flex-shrink: 0;
	opacity: .65;
}
.lseo-for__cta { margin-top: 20px; display: inline-flex; }

/* ================================================================
   SECTION 5 — HOW IT WORKS (reuses theme .how classes)
   No extra CSS needed.
================================================================ */

/* ================================================================
   SECTION 6 — WHY RUNWEB
================================================================ */
.lseo-why-wrap {
	padding: clamp(80px, 10vw, 140px) 0;
	background: var(--paper-warm);
	border-top: 1px solid var(--line);
	border-bottom: 1px solid var(--line);
}
.lseo-why__inner {
	max-width: var(--max);
	margin: 0 auto;
	padding: 0 var(--pad-x);
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 72px;
	align-items: center;
}
.lseo-why__eyebrow {
	font-family: var(--sans);
	font-size: 11px;
	font-weight: 700;
	letter-spacing: .18em;
	text-transform: uppercase;
	color: var(--primary);
	margin-bottom: 16px;
	display: block;
}
.lseo-why__title {
	font-family: var(--sans);
	font-weight: 800;
	font-size: clamp(30px, 3.8vw, 56px);
	line-height: 1.03;
	letter-spacing: -.025em;
	margin: 0 0 32px;
}
.lseo-why__title em {
	font-family: var(--serif);
	font-style: italic;
	font-weight: 400;
	color: var(--primary-deep);
}
.lseo-why__list {
	display: flex;
	flex-direction: column;
	gap: 22px;
}
.lseo-why__item {
	display: flex;
	gap: 16px;
	align-items: flex-start;
}
.lseo-why__icon {
	width: 40px; height: 40px;
	background: rgba(129,97,255,.08);
	border: 1px solid rgba(129,97,255,.18);
	border-radius: 12px;
	display: flex;
	align-items: center;
	justify-content: center;
	flex-shrink: 0;
	color: var(--primary);
}
.lseo-why__icon svg { width: 18px; height: 18px; }
.lseo-why__item strong {
	display: block;
	font-family: var(--sans);
	font-size: 14px;
	font-weight: 700;
	color: var(--ink);
	margin-bottom: 4px;
}
.lseo-why__item p {
	font-size: 13px;
	line-height: 1.6;
	color: var(--muted);
	margin: 0;
	font-family: var(--sans);
}
/* Dashboard widget on right */
.lseo-why__dash {
	background: #fff;
	border: 1px solid var(--line);
	border-radius: 18px;
	padding: 20px;
	box-shadow: 0 14px 40px -20px rgba(45,10,84,.22);
}
.lseo-why__dash-bar {
	display: flex;
	align-items: center;
	gap: 6px;
	padding: 8px 10px;
	background: var(--paper-warm);
	border-radius: 8px;
	margin-bottom: 12px;
	font-family: var(--sans);
	font-size: 11px;
	color: var(--muted);
}
.lseo-why__dash-bar i {
	width: 8px; height: 8px;
	border-radius: 50%;
	display: inline-block;
}
.lseo-why__dash-bar i:nth-child(1) { background: #ff5f57; }
.lseo-why__dash-bar i:nth-child(2) { background: #ffbd2e; }
.lseo-why__dash-bar i:nth-child(3) { background: #28c840; }
.lseo-why__dash-row {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: 11px 14px;
	border: 1px solid var(--line);
	border-radius: 10px;
	margin-bottom: 5px;
	font-size: 13px;
	font-family: var(--sans);
	background: var(--paper-warm);
}
.lseo-why__dash-row:last-child { margin-bottom: 0; }
.lseo-why__dash-row span { color: var(--muted); }
.lseo-why__dash-row b { font-weight: 700; color: #15a34a; }
.lseo-why__dash-row b.lseo-neutral { color: var(--ink-2); }

/* ================================================================
   SECTION 7 — COMPARISON TABLE
================================================================ */
.lseo-compare {
	padding: clamp(80px, 10vw, 140px) 0;
	background: var(--paper);
}
.lseo-compare__inner {
	max-width: var(--max);
	margin: 0 auto;
	padding: 0 var(--pad-x);
}
.lseo-compare__eyebrow {
	font-family: var(--sans);
	font-size: 11px;
	font-weight: 700;
	letter-spacing: .18em;
	text-transform: uppercase;
	color: var(--primary);
	margin-bottom: 16px;
	display: block;
	text-align: center;
}
.lseo-compare__title {
	font-family: var(--sans);
	font-weight: 800;
	font-size: clamp(28px, 3.8vw, 56px);
	line-height: 1.04;
	letter-spacing: -.025em;
	margin: 0 0 48px;
	text-align: center;
	text-wrap: balance;
}
.lseo-compare__title em {
	font-family: var(--serif);
	font-style: italic;
	font-weight: 400;
	color: var(--primary-deep);
}
.lseo-table-wrap {
	overflow-x: auto;
	border-radius: 18px;
	border: 1px solid var(--line);
	box-shadow: 0 14px 40px -20px rgba(45,10,84,.2);
}
.lseo-table {
	width: 100%;
	border-collapse: collapse;
	font-size: 14px;
	background: #fff;
	font-family: var(--sans);
}
.lseo-table thead tr {
	background: var(--paper-warm);
	border-bottom: 2px solid var(--line);
}
.lseo-table th {
	padding: 18px 22px;
	text-align: left;
	font-weight: 700;
	font-size: 12px;
	color: var(--ink);
	text-transform: uppercase;
	letter-spacing: .07em;
}
.lseo-table th:nth-child(2) { color: var(--muted); }
.lseo-table th.lseo-table__rw {
	background: var(--ink);
	color: #fff;
}
.lseo-table td {
	padding: 16px 22px;
	border-bottom: 1px solid rgba(11,4,24,.04);
	color: var(--muted);
	vertical-align: top;
	line-height: 1.5;
}
.lseo-table td:first-child {
	font-weight: 600;
	color: var(--ink-2);
	width: 20%;
}
.lseo-table td.lseo-table__rw {
	background: rgba(129,97,255,.04);
	border-left: 2px solid rgba(129,97,255,.18);
}
.lseo-table td.lseo-table__rw strong { color: var(--ink); }
.lseo-table tr:last-child td { border-bottom: 0; }
.lseo-table tbody tr:hover td { background: rgba(129,97,255,.03); }
.lseo-table tbody tr:hover td.lseo-table__rw { background: rgba(129,97,255,.08); }

/* ================================================================
   SECTION 8 — TRUST BAR (reuses theme .trust-bar)
================================================================ */

/* ================================================================
   SECTION 9 — TESTIMONIALS (reuses theme .quotes)
================================================================ */

/* ================================================================
   SECTION 10 — PRICING CTA
================================================================ */
.lseo-pricing-cta {
	padding: clamp(70px, 9vw, 120px) 0;
	background: var(--paper-warm);
	border-top: 1px solid var(--line);
	border-bottom: 1px solid var(--line);
	text-align: center;
}
.lseo-pricing-cta__inner {
	max-width: 700px;
	margin: 0 auto;
	padding: 0 var(--pad-x);
}
.lseo-pricing-cta__eyebrow {
	font-family: var(--sans);
	font-size: 11px;
	font-weight: 700;
	letter-spacing: .18em;
	text-transform: uppercase;
	color: var(--primary);
	margin-bottom: 16px;
	display: block;
}
.lseo-pricing-cta__title {
	font-family: var(--sans);
	font-weight: 800;
	font-size: clamp(28px, 3.6vw, 52px);
	line-height: 1.05;
	letter-spacing: -.025em;
	margin: 0 0 16px;
}
.lseo-pricing-cta__title em {
	font-family: var(--serif);
	font-style: italic;
	font-weight: 400;
	color: var(--primary-deep);
}
.lseo-pricing-cta__sub {
	font-size: clamp(14px, 1vw, 16px);
	color: var(--muted);
	line-height: 1.65;
	margin: 0 0 32px;
	font-family: var(--sans);
}

/* ================================================================
   SECTION 11 — START CARDS
================================================================ */
.lseo-start {
	padding: clamp(80px, 10vw, 140px) 0;
	background: var(--paper);
}
.lseo-start__inner {
	max-width: var(--max);
	margin: 0 auto;
	padding: 0 var(--pad-x);
}
.lseo-start__title {
	font-family: var(--sans);
	font-weight: 800;
	font-size: clamp(28px, 3.6vw, 52px);
	line-height: 1.05;
	letter-spacing: -.025em;
	margin: 0 0 clamp(32px, 4vw, 52px);
	text-align: center;
}
.lseo-start__title em {
	font-family: var(--serif);
	font-style: italic;
	font-weight: 400;
	color: var(--primary-deep);
}
.lseo-start__cards {
	display: grid;
	grid-template-columns: 1fr 1fr;
	gap: 20px;
}
.lseo-start__card {
	background: #fff;
	border: 1px solid var(--line);
	border-radius: 20px;
	padding: 36px 32px;
	display: flex;
	flex-direction: column;
	gap: 14px;
	box-shadow: 0 1px 0 rgba(255,255,255,.6) inset, 0 18px 40px -20px rgba(45,10,84,.18);
	transition: border-color .3s, box-shadow .3s;
}
.lseo-start__card:hover {
	border-color: rgba(129,97,255,.3);
	box-shadow: 0 40px 80px -40px rgba(45,10,84,.32), 0 12px 28px -14px rgba(45,10,84,.16);
}
.lseo-start__card--dark {
	background: var(--ink);
	border-color: var(--ink);
	color: #fff;
}
.lseo-start__pill {
	font-size: 11px;
	font-weight: 700;
	text-transform: uppercase;
	letter-spacing: .08em;
	color: var(--primary);
	background: rgba(129,97,255,.1);
	border: 1px solid rgba(129,97,255,.22);
	border-radius: 999px;
	padding: 4px 12px;
	display: inline-block;
	align-self: flex-start;
	font-family: var(--sans);
}
.lseo-start__pill--light {
	color: var(--primary-soft, #a588ff);
	background: rgba(129,97,255,.15);
	border-color: rgba(165,136,255,.25);
}
.lseo-start__card h3 {
	font-family: var(--sans);
	font-weight: 800;
	font-size: clamp(22px, 2vw, 30px);
	letter-spacing: -.02em;
	margin: 0;
	color: var(--ink);
}
.lseo-start__card--dark h3 { color: #fff; }
.lseo-start__card p {
	font-size: clamp(13px, .95vw, 15px);
	line-height: 1.65;
	color: var(--muted);
	margin: 0;
	font-family: var(--sans);
}
.lseo-start__card--dark p { color: rgba(255,255,255,.55); }

/* ================================================================
   SECTION 12 — OTHER SERVICES (reuses theme .industries, .ind)
================================================================ */

/* ================================================================
   SECTION 13 — FAQ (reuses theme .faq)
================================================================ */

/* ================================================================
   SECTION 14 — FINAL CTA (reuses theme .final)
================================================================ */

/* ================================================================
   RESPONSIVE
================================================================ */
@media (max-width: 860px) {
	.lseo-hero__inner        { grid-template-columns: 1fr; gap: 40px; }
	.lseo-for__inner         { grid-template-columns: 1fr; gap: 40px; }
	.lseo-why__inner         { grid-template-columns: 1fr; gap: 40px; }
	.lseo-start__cards       { grid-template-columns: 1fr; }
	.lseo-hero__clients      { grid-template-columns: 1fr; gap: 16px; text-align: center; }
	.lseo-hero__clients-row  { justify-content: center; }
	.lseo-quotes-grid        { grid-template-columns: 1fr; }
}
@media (max-width: 640px) {
	.lseo-hero__ctas         { flex-direction: column; }
	.lseo-hero__ctas .btn    { width: 100%; justify-content: center; }
	.lseo-table th,
	.lseo-table td           { padding: 12px 14px; font-size: 12px; }
	.lseo-start__card        { padding: 26px 22px; }
	.lseo-problem__bridge    { padding: 22px 20px; }
}
</style>

<main id="top" class="lseo-page">

<!-- ====== SECTION 1 — HERO ====== -->
<section class="lseo-hero">
	<div class="lseo-hero__inner">

		<div class="lseo-hero__content">
			<nav class="lseo-breadcrumb" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
				<span class="lseo-sep" aria-hidden="true">›</span>
				<a href="<?php echo esc_url( home_url( '/services' ) ); ?>">Services</a>
				<span class="lseo-sep" aria-hidden="true">›</span>
				<span>Local SEO Service</span>
			</nav>

			<h1 class="lseo-hero__h1">
				Local SEO Service That Puts Your Business
				<em>on the Map</em>
			</h1>
			<p class="lseo-hero__sub">
				When someone nearby searches for what you offer, three businesses appear in that map box at the top of Google. Those three get the calls. Everyone below gets what's left. Our local SEO service is built around one outcome: getting your business into that map pack and keeping it there.
			</p>
			<div class="lseo-hero__meta">
				<span>6+ years of local SEO experience</span>
				<span class="lseo-hero__meta-dot" aria-hidden="true">·</span>
				<span>50+ businesses served</span>
			</div>
			<div class="lseo-hero__ctas">
				<a href="#contact" class="btn btn--primary">Book a Free Local SEO Consultation <span class="arrow">→</span></a>
				<a href="#services" class="btn btn--ghost">See What's Included →</a>
			</div>
		</div>

		<div class="lseo-map" aria-hidden="true">
			<div class="lseo-map__bar">
				<div class="lseo-map__search">
					<svg width="13" height="13" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="6" cy="6" r="4.5"/><path d="m9.5 9.5 3 3"/></svg>
					<span>plumbers near me</span>
				</div>
			</div>
			<div class="lseo-map__pack">
				<div class="lseo-map__item lseo-map__item--top">
					<div class="lseo-map__rank">#1</div>
					<div class="lseo-map__info">
						<strong>Your Business Name</strong>
						<span>⭐⭐⭐⭐⭐ 87 reviews · Open now</span>
					</div>
					<div class="lseo-map__badge">RunWeb Client</div>
				</div>
				<div class="lseo-map__item">
					<div class="lseo-map__rank lseo-map__rank--grey">#2</div>
					<div class="lseo-map__info">
						<strong>Competitor A</strong>
						<span>⭐⭐⭐⭐ 23 reviews · Open</span>
					</div>
				</div>
				<div class="lseo-map__item" style="border-bottom:0">
					<div class="lseo-map__rank lseo-map__rank--grey">#3</div>
					<div class="lseo-map__info">
						<strong>Competitor B</strong>
						<span>⭐⭐⭐ 11 reviews</span>
					</div>
				</div>
			</div>
			<div class="lseo-map__note">Everyone below misses the call →</div>
		</div>

	</div>

	<div class="lseo-hero__clients">
		<span class="lseo-hero__clients-lbl">Trusted by local businesses across our portfolio</span>
		<div class="lseo-hero__clients-row">
			<?php
			$logos = [
				'investing-simple.svg'   => 'Investing Simple',
				'whiteboard-finance.svg' => 'WhiteBoard Finance',
				'canty.svg'              => 'Canty Financial Management',
				'scribner.svg'           => 'Scribner Media LLC',
			];
			$base = get_template_directory_uri() . '/assets/logos/';
			foreach ( $logos as $file => $label ) : ?>
				<img src="<?php echo esc_url( $base . $file ); ?>" alt="<?php echo esc_attr( $label ); ?>">
			<?php endforeach; ?>
		</div>
	</div>
</section>


<!-- ====== SECTION 2 — PROBLEM ====== -->
<section class="lseo-problem" id="problem">
	<div class="lseo-problem__inner">
		<h2 class="lseo-problem__title">Getting Fewer Local Enquiries<br>Than You <em>Should?</em></h2>
		<p class="lseo-problem__sub">Here's what we hear from local business owners every week:</p>
		<div class="lseo-quotes-grid">
			<div class="lseo-quote-card">"My competitor shows up on Google Maps and I don't. I've been trading longer than them."</div>
			<div class="lseo-quote-card">"I set up a Google Business Profile once and never touched it again. Nobody told me that was a problem."</div>
			<div class="lseo-quote-card">"People in my area are searching for what I offer. They're just not finding me."</div>
			<div class="lseo-quote-card">"I tried sorting local SEO myself and have no idea if anything I did made a difference."</div>
		</div>
		<div class="lseo-problem__bridge">
			Someone searching for your service nearby is ready to act within minutes. The businesses showing up in local results get called. The ones that don't miss the enquiry entirely. That's the gap our local SEO service is built to close.
		</div>
	</div>
</section>


<!-- ====== SECTION 3 — WHAT WE DO ====== -->
<section class="services" id="services">
	<header class="sec__head">
		<div class="sec__eyebrow">What's Included</div>
		<h2 class="sec__title">What Our Local SEO Service<br><em>Covers and Delivers</em></h2>
		<p class="sec__sub">We handle every part of local SEO. Tell us where you are and who you serve, and we sort the rest.</p>
	</header>

	<div class="services__list">

		<article class="svc-row">
			<div class="svc-row__num">01</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="6" width="36" height="36" rx="4"/><circle cx="24" cy="20" r="6"/><path d="M12 38c0-6.6 5.4-12 12-12s12 5.4 12 12"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>Google Business Profile Optimization</h3>
				<p>We optimize every field in your GBP listing. Categories, services, photos, description, and attributes. Everything that tells Google what your business offers and which local searches to show it for.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Get started →</a>
		</article>

		<article class="svc-row">
			<div class="svc-row__num">02</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M8 12h32M8 20h32M8 28h24M8 36h16"/><circle cx="38" cy="34" r="6"/><path d="m35 34 2 2 4-4"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>Local Citation Building and Clean-Up</h3>
				<p>We list your business consistently across the most authoritative local directories. Your name, address, and phone number appearing differently across sources directly weakens your local rankings.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Get started →</a>
		</article>

		<article class="svc-row">
			<div class="svc-row__num">03</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="9" width="36" height="26" rx="3"/><path d="M6 17h36M12 13h.01M16 13h.01M20 13h.01"/><path d="M18 41h12M24 35v6"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>On-Page Local SEO</h3>
				<p>We create or improve location-specific pages with locally targeted headings, keyword-led copy, local schema markup, and internal linking that reinforces your geographic relevance to Google.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Get started →</a>
		</article>

		<article class="svc-row">
			<div class="svc-row__num">04</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M24 8l3.2 9.8H38l-8.6 6.2 3.2 9.8L24 27.6l-8.6 6.2 3.2-9.8L10 17.8h10.8L24 8z"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>Review Generation Strategy</h3>
				<p>We put a simple, Google-compliant process in place for generating real reviews. Review volume, recency, and response rate are direct local ranking factors most businesses never systematically build.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Get started →</a>
		</article>

		<article class="svc-row">
			<div class="svc-row__num">05</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="24" cy="24" r="18"/><path d="M24 6v18l10 6"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>AI and Voice Search Readiness</h3>
				<p>We structure your content with conversational query formats, FAQ schema, and clean local entity data so your business surfaces in voice queries and AI-driven local answers from Google AI Overviews, ChatGPT, and Perplexity.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Get started →</a>
		</article>

		<article class="svc-row">
			<div class="svc-row__num">06</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M6 36V12l10 10 8-12 8 12 10-10v24"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>Monthly Local Reporting</h3>
				<p>Monthly data covering map pack positions, GBP impressions, call clicks, direction requests, and local search traffic. You always know where you stand.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Get started →</a>
		</article>

	</div>

	<div class="services__cta-block">
		<p>One team, one invoice, one clear line of accountability.</p>
		<a href="#contact" class="btn btn--primary btn--lg">Book a Free Local SEO Consultation <span class="arrow">→</span></a>
	</div>
</section>


<!-- ====== SECTION 4 — WHO THIS IS FOR ====== -->
<section class="lseo-for" id="who">
	<div class="lseo-for__inner">
		<div>
			<span class="lseo-for__eyebrow">Who This Is For</span>
			<h2 class="lseo-for__title">For Local Businesses That Need <em>Nearby Customers</em></h2>
			<p class="lseo-for__desc">We work with business owners who know local customers are searching for what they offer but aren't finding them, or who have watched a competitor rank higher in the map pack without understanding why.</p>
		</div>
		<div>
			<ul class="lseo-for__list">
				<li>Independent trades and home service providers</li>
				<li>Car wash and car rental businesses</li>
				<li>E-commerce businesses</li>
				<li>Health and wellness practitioners</li>
				<li>Local professional services and consultancies</li>
				<li>Financial advisory firms serving a regional client base</li>
				<li>Restaurants, cafés, and hospitality businesses</li>
			</ul>
			<a href="#contact" class="btn btn--ghost lseo-for__cta" style="margin-top:20px;">Talk to us about your business →</a>
		</div>
	</div>
</section>


<!-- ====== SECTION 5 — HOW IT WORKS ====== -->
<?php get_template_part( 'template-parts/how-section', null, [
	'eyebrow'  => 'The Process',
	'title'    => 'How We Improve Your <em>Local Search Rankings</em>',
	'cta_text' => 'Book Your Free Local SEO Audit',
	'cta_href' => '#contact',
	'panels'   => [
		[
			'num'       => '01',
			'heading'   => 'Local SEO Audit',
			'paragraph' => 'We review your GBP status, local rankings, citation consistency, and on-site local content to find the gaps. You leave this phase knowing exactly where you stand and what\'s holding you back.',
			'art_html'  => '<div class="builder"><div class="builder__bar"><i></i><i></i><i></i><span>running your local SEO audit&#x2026;</span></div><div class="builder__rows"><div class="brow"><span>GBP status check</span><b class="go">in progress</b></div><div class="brow"><span>Local rankings</span><b>queued</b></div><div class="brow"><span>Citation audit</span><b>queued</b></div><div class="brow"><span>On-site review</span><b>queued</b></div><div class="brow"><span>Competitor gaps</span><b>queued</b></div></div></div>',
		],
		[
			'num'       => '02',
			'heading'   => 'GBP Optimization',
			'paragraph' => 'Every GBP element completed and optimized. Categories, services, photos, description, and attributes. Aligned with local search terms and maintained regularly from month one onwards.',
			'art_html'  => '<div class="builder"><div class="builder__bar"><i></i><i></i><i></i><span>optimizing your GBP&#x2026;</span></div><div class="builder__rows"><div class="brow"><span>Business categories</span><b class="ok">done</b></div><div class="brow"><span>Services + attributes</span><b class="ok">done</b></div><div class="brow"><span>Photos uploaded</span><b class="go">in progress</b></div><div class="brow"><span>Description copy</span><b>queued</b></div><div class="brow"><span>Q&amp;A section</span><b>queued</b></div></div></div>',
		],
		[
			'num'       => '03',
			'heading'   => 'Citation Audit and Build-Out',
			'paragraph' => 'We find every citation inconsistency and correct it, then build listings on the most authoritative directories you\'re missing from. Consistent NAP data across the web is a core local ranking signal.',
			'art_html'  => '<div class="builder"><div class="builder__bar"><i></i><i></i><i></i><span>fixing citations&#x2026;</span></div><div class="builder__rows"><div class="brow"><span>NAP inconsistencies</span><b class="ok">12 fixed</b></div><div class="brow"><span>Google Business</span><b class="ok">verified</b></div><div class="brow"><span>Yelp listing</span><b class="go">updating</b></div><div class="brow"><span>Apple Maps</span><b>queued</b></div><div class="brow"><span>Bing Places</span><b>queued</b></div></div></div>',
		],
		[
			'num'       => '04',
			'heading'   => 'Monthly Reporting and Review',
			'paragraph' => 'Every month: local rankings updated, GBP performance reported, changes documented, next steps planned from the data. Short, clear, and no 40-page PDF full of green arrows.',
			'art_html'  => '<div class="dash"><div class="builder__bar"><i></i><i></i><i></i><span>your monthly local report</span></div><div class="dash__row"><span>Map pack positions</span><b class="up">&#x2191; 3 spots avg</b></div><div class="dash__row"><span>GBP call clicks</span><b class="up">+62 this month</b></div><div class="dash__row"><span>Direction requests</span><b class="up">+41 this month</b></div><div class="dash__row"><span>GBP impressions</span><b class="up">+1,840</b></div><div class="dash__row"><span>New reviews</span><b class="up">+7</b></div></div>',
		],
	],
] ); ?>


<!-- ====== SECTION 6 — WHY RUNWEB ====== -->
<section class="lseo-why-wrap" id="why">
	<div class="lseo-why__inner">
		<div>
			<span class="lseo-why__eyebrow">Why RunWeb</span>
			<h2 class="lseo-why__title">Why Local Businesses Trust RunWeb With Their <em>Local SEO</em></h2>
			<div class="lseo-why__list">
				<div class="lseo-why__item">
					<div class="lseo-why__icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg>
					</div>
					<div>
						<strong>6+ Years of Local SEO Work</strong>
						<p>Long enough to tell the difference between real local ranking signals and noise dressed up as strategy in a monthly report full of green arrows.</p>
					</div>
				</div>
				<div class="lseo-why__item">
					<div class="lseo-why__icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.5 19.79 19.79 0 0 1 1.61 5 2 2 0 0 1 3.6 3h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 10.09a16 16 0 0 0 6 6l.92-.92a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 17.41v-.49Z"/></svg>
					</div>
					<div>
						<strong>We Track Calls, Not Just Rankings</strong>
						<p>We report on map pack positions, call clicks, direction requests, and actual enquiries generated. If the phone is ringing more, the SEO is working.</p>
					</div>
				</div>
				<div class="lseo-why__item">
					<div class="lseo-why__icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
					</div>
					<div>
						<strong>No Contracts Trapping You In</strong>
						<p>Rolling monthly agreements with no minimum term. If we stop earning your trust, you're free to leave. We keep clients by delivering results.</p>
					</div>
				</div>
				<div class="lseo-why__item">
					<div class="lseo-why__icon">
						<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
					</div>
					<div>
						<strong>Same-Day Replies, Every Time</strong>
						<p>You send a message and you get a response the same day. Anyone who's worked with an SEO agency before will tell you how rare that actually is.</p>
					</div>
				</div>
			</div>
		</div>
		<div class="lseo-why__dash" aria-hidden="true">
			<div class="lseo-why__dash-bar"><i></i><i></i><i></i>&nbsp;your local SEO account</div>
			<div class="lseo-why__dash-row"><span>GBP managed monthly</span><b>active</b></div>
			<div class="lseo-why__dash-row"><span>Review responses</span><b>all replied</b></div>
			<div class="lseo-why__dash-row"><span>Citations consistent</span><b>verified</b></div>
			<div class="lseo-why__dash-row"><span>Response time</span><b class="lseo-neutral">same day</b></div>
			<div class="lseo-why__dash-row"><span>Contract</span><b class="lseo-neutral">0 lock-ins</b></div>
			<div class="lseo-why__dash-row"><span>Monthly report</span><b class="lseo-neutral">included</b></div>
		</div>
	</div>
</section>


<!-- ====== SECTION 7 — COMPARISON TABLE ====== -->
<section class="lseo-compare" id="compare">
	<div class="lseo-compare__inner">
		<span class="lseo-compare__eyebrow">The RunWeb Difference</span>
		<h2 class="lseo-compare__title">Most local SEO is generic SEO with a postcode added.<br><em>Here's where ours isn't.</em></h2>
		<div class="lseo-table-wrap">
			<table class="lseo-table">
				<thead>
					<tr>
						<th></th>
						<th>Many Local SEO Agencies</th>
						<th class="lseo-table__rw">RunWeb</th>
					</tr>
				</thead>
				<tbody>
					<tr><td>Response time</td><td>2 to 5 business days</td><td class="lseo-table__rw"><strong>Same-day</strong></td></tr>
					<tr><td>Who you speak to</td><td>Account manager</td><td class="lseo-table__rw"><strong>The specialist working on your account</strong></td></tr>
					<tr><td>GBP management</td><td>Set up once, rarely revisited</td><td class="lseo-table__rw"><strong>Actively optimized and managed monthly</strong></td></tr>
					<tr><td>Citation work</td><td>Generic national directory list</td><td class="lseo-table__rw"><strong>Audit with inconsistency correction first</strong></td></tr>
					<tr><td>Review strategy</td><td>"Ask your customers"</td><td class="lseo-table__rw"><strong>Structured, compliant system in your monthly workflow</strong></td></tr>
					<tr><td>Voice and AI search</td><td>Often not addressed</td><td class="lseo-table__rw"><strong>Content and schema structured for spoken and AI-driven queries</strong></td></tr>
					<tr><td>Reporting</td><td>Rankings only</td><td class="lseo-table__rw"><strong>Map pack positions, GBP impressions, call clicks, direction requests</strong></td></tr>
					<tr><td>Contract</td><td>6 to 12 month minimum</td><td class="lseo-table__rw"><strong>Rolling monthly, leave any time</strong></td></tr>
					<tr><td>What we track</td><td>Traffic and impressions</td><td class="lseo-table__rw"><strong>Enquiries, calls, and leads</strong></td></tr>
				</tbody>
			</table>
		</div>
	</div>
</section>


<!-- ====== SECTION 8 — TRUST BAR ====== -->
<div class="trust-bar">
	<div class="trust-bar__inner">
		<div class="trust-bar__item"><span class="trust-bar__star">★★★★★</span> 5.0 on Google</div>
		<span class="trust-bar__sep" aria-hidden="true">·</span>
		<div class="trust-bar__item">Featured in Yahoo Finance, MarketWatch, HackerNoon</div>
		<span class="trust-bar__sep" aria-hidden="true">·</span>
		<div class="trust-bar__item">52+ businesses served since 2019</div>
	</div>
</div>


<!-- ====== SECTION 9 — TESTIMONIALS ====== -->
<?php get_template_part( 'template-parts/testimonials', null, [ 'section_id' => 'reviews' ] ); ?>


<!-- ====== SECTION 10 — PRICING CTA ====== -->
<section class="lseo-pricing-cta" id="pricing">
	<div class="lseo-pricing-cta__inner">
		<span class="lseo-pricing-cta__eyebrow">Pricing</span>
		<h2 class="lseo-pricing-cta__title">Everything That Comes With Our <em>Local SEO Service</em></h2>
		<p class="lseo-pricing-cta__sub">From GBP optimization and citation building to on-page local content, AI and voice readiness, and monthly reporting — we handle every part of your local search presence. Plans start from $99/month.</p>
		<a href="<?php echo esc_url( home_url( '/#pricing' ) ); ?>" class="btn btn--primary btn--lg">View Our SEO Packages <span class="arrow">→</span></a>
	</div>
</section>


<!-- ====== SECTION 11 — STARTING FRESH OR STARTING OVER ====== -->
<section class="lseo-start" id="start">
	<div class="lseo-start__inner">
		<h2 class="lseo-start__title">New Local Presence or Stuck Local Presence.<br><em>We Start From Where You Are.</em></h2>
		<div class="lseo-start__cards">
			<div class="lseo-start__card">
				<div class="lseo-start__pill">No local presence yet?</div>
				<h3>Starting Fresh</h3>
				<p>We set everything up from scratch. GBP creation, citation building, on-page local content, and review generation. You start with a solid foundation from day one.</p>
				<a href="#contact" class="btn btn--primary" style="align-self:flex-start;">Get Started <span class="arrow">→</span></a>
			</div>
			<div class="lseo-start__card lseo-start__card--dark">
				<div class="lseo-start__pill lseo-start__pill--light">GBP set up but no results?</div>
				<h3>Starting Over</h3>
				<p>That's the most common situation we walk into. We audit your current listing, find what's wrong, and rebuild your local SEO from a clean starting point with honest monthly reporting.</p>
				<a href="#contact" class="btn btn--primary" style="align-self:flex-start;background:#fff;color:var(--ink);">Request a Free Local SEO Audit <span class="arrow">→</span></a>
			</div>
		</div>
	</div>
</section>


<!-- ====== SECTION 12 — RELATED SERVICES ====== -->
<section class="industries" id="related">
	<header class="sec__head sec__head--center">
		<div class="sec__eyebrow">Related Services</div>
		<h2 class="sec__title">Other Services That Work <em>Alongside Local SEO</em></h2>
	</header>
	<div class="ind__list">
		<article class="ind">
			<div class="ind__num">01</div>
			<div class="ind__copy">
				<h3>Google Business Profile Management</h3>
				<p>A properly optimized and actively managed GBP is the centerpiece of any local SEO strategy. We manage yours every month.</p>
			</div>
			<div class="ind__cta">Learn more →</div>
		</article>
		<article class="ind">
			<div class="ind__num">02</div>
			<div class="ind__copy">
				<h3>SEO Services</h3>
				<p>Local SEO performs best when your overall website SEO is solid. Our full SEO service builds the technical foundation your local strategy depends on.</p>
			</div>
			<div class="ind__cta">Learn more →</div>
		</article>
		<article class="ind">
			<div class="ind__num">03</div>
			<div class="ind__copy">
				<h3>Google Ads Management</h3>
				<p>Local SEO builds visibility over months. Google Ads puts you at the top of local results from week one. Many clients run both.</p>
			</div>
			<div class="ind__cta">Learn more →</div>
		</article>
		<article class="ind">
			<div class="ind__num">04</div>
			<div class="ind__copy">
				<h3>Website Design</h3>
				<p>A slow or poorly structured website pulls your local rankings down. If your site is part of the problem, we rebuild it from the ground up.</p>
			</div>
			<div class="ind__cta">Learn more →</div>
		</article>
	</div>
</section>


<!-- ====== SECTION 13 — FAQ ====== -->
<section class="faq" id="faq">
	<header class="sec__head">
		<h2 class="sec__title">Common Questions About Our <em>Local SEO Service</em></h2>
	</header>
	<div class="faq__list">
		<details class="faq__item">
			<summary class="faq__q">What is local SEO and how does it differ from standard SEO?</summary>
			<div class="faq__a"><p>Local SEO focuses on getting your business found by people searching in a specific geographic area, particularly through Google's map results. Standard SEO targets broader terms. Local SEO emphasizes GBP, citation consistency, reviews, and location-targeted content.</p></div>
		</details>
		<details class="faq__item">
			<summary class="faq__q">How long does local SEO take to show results?</summary>
			<div class="faq__a"><p>GBP optimization and citation fixes often produce visible map ranking movement within four to eight weeks. Improving local organic rankings typically takes three to five months. We set clear expectations for your specific area from the first call.</p></div>
		</details>
		<details class="faq__item">
			<summary class="faq__q">How important are Google reviews for local rankings?</summary>
			<div class="faq__a"><p>Very. Review volume, recency, and your response rate are all direct local ranking factors. Businesses with a steady stream of recent, responded-to reviews consistently outrank those with older or fewer reviews in the same area.</p></div>
		</details>
		<details class="faq__item">
			<summary class="faq__q">What is a local citation and why does it matter?</summary>
			<div class="faq__a"><p>A citation is any online mention of your business name, address, and phone number. When those details are consistent across every directory, Google trusts your information and ranks you higher locally. Inconsistencies directly weaken your local visibility.</p></div>
		</details>
		<details class="faq__item">
			<summary class="faq__q">How do you handle AI and voice search for local results?</summary>
			<div class="faq__a"><p>We use schema markup, FAQ blocks, and conversational content formats so your business surfaces in voice queries and AI-driven local answers. Voice assistants frequently pull local business answers directly from GBP listings, so we keep that data complete and accurate too.</p></div>
		</details>
		<details class="faq__item">
			<summary class="faq__q">Can you manage multiple locations for the same business?</summary>
			<div class="faq__a"><p>Yes. Multi-location local SEO requires separate GBP listings and dedicated location pages for each branch. We handle the full setup and ongoing management for each one.</p></div>
		</details>
		<details class="faq__item">
			<summary class="faq__q">Do I need a website for local SEO to work?</summary>
			<div class="faq__a"><p>A website significantly improves both your local rankings and your conversion rate when people find your GBP. If yours is underperforming, we handle that through our website design service.</p></div>
		</details>
		<details class="faq__item">
			<summary class="faq__q">Can you improve my position in Google Maps specifically?</summary>
			<div class="faq__a"><p>Yes. GBP optimization, consistent citations, review management, and local on-page content all contribute directly to Google Maps rankings. We work on all of them as part of the service every month.</p></div>
		</details>
		<details class="faq__item">
			<summary class="faq__q">What areas do you cover?</summary>
			<div class="faq__a"><p>We work with businesses across the country. The local SEO strategy adapts to the specific city, town, or region your business operates in.</p></div>
		</details>
		<details class="faq__item">
			<summary class="faq__q">Can I cancel the service at any time?</summary>
			<div class="faq__a"><p>Yes. Rolling monthly agreements with no minimum term and no exit fees. We keep clients by producing results they can see in the monthly report every single month.</p></div>
		</details>
	</div>
</section>


<!-- ====== SECTION 14 — FINAL CTA ====== -->
<section class="final" id="contact">
	<div class="final__card">
		<div class="final__bg" aria-hidden="true"></div>
		<h2>Your competitors are showing up in local results. <em>You should be too.</em></h2>
		<p>If your business isn't appearing when nearby customers search, those enquiries are going to competitors every day. Tell us about your business and we'll show you where you stand and what it would take to change it.</p>
		<div class="final__ctas">
			<a href="#" class="btn btn--primary btn--lg">Book Your Free Local SEO Consultation <span class="arrow">→</span></a>
			<a href="mailto:hello@runweb.site" class="btn btn--ghost btn--lg">Or email us directly</a>
		</div>
	</div>
</section>

</main>

<?php get_footer(); ?>
