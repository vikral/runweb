<?php
/**
 * Template Name: SEO Services Page
 *
 * URL slug:     /seo-services
 * Usage:        Create a WordPress Page → set Template to "SEO Services Page"
 * Stylesheet:   assets/css/seo-services.css  (auto-loaded by functions.php)
 *
 * @package RunWeb
 */

// Custom page title
add_filter( 'document_title_parts', function ( $parts ) {
	$parts['title'] = 'Best Search Engine Optimisation Service For Your Website';
	unset( $parts['tagline'] );
	return $parts;
} );

// Meta description + robots
add_action( 'wp_head', function () {
	echo '<meta name="description" content="Expert SEO services for UK small businesses. You get better rankings, real enquiries, and no long-term contracts. Book your free consultation today.">' . "\n";
	echo '<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">' . "\n";
}, 1 );

get_header();
?>

<main id="top" class="seo-page">

<!-- ====== SECTION 1 — HERO ====== -->
<section class="seo-hero" id="hero">
	<div class="seo-hero__inner">

		<div class="seo-hero__content">
			<nav class="seo-breadcrumb" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
				<span class="seo-sep" aria-hidden="true">›</span>
				<a href="<?php echo esc_url( home_url( '/services' ) ); ?>">Services</a>
				<span class="seo-sep" aria-hidden="true">›</span>
				<span>SEO Services</span>
			</nav>

			<h1 class="seo-hero__h1">
				SEO Services That Get Your Website <em>Found</em>
			</h1>
			<p class="seo-hero__sub">
				A website nobody finds on Google is a website costing you money every day it sits there. Our expert search engine optimisation services are built for small businesses that want consistent organic visibility without paying for every click to get it. 6+ years of hands-on SEO experience with 50+ businesses served across our portfolio and results that show up where it matters.
			</p>
			<div class="seo-hero__meta">
				<span>6+ years of SEO experience</span>
				<span class="seo-hero__meta-dot" aria-hidden="true">·</span>
				<span>50+ businesses served</span>
			</div>
			<div class="seo-hero__ctas">
				<a href="#contact" class="btn btn--primary">Book a Free SEO Consultation <span class="arrow">&#x2192;</span></a>
				<a href="#pricing" class="btn btn--ghost">See SEO Packages &#x2192;</a>
			</div>
		</div>

		<!-- SERP Mockup Widget -->
		<div class="seo-serp" aria-hidden="true">
			<div class="seo-serp__bar">
				<div class="seo-serp__search">
					<svg width="13" height="13" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="6" cy="6" r="4.5"/><path d="m9.5 9.5 3 3"/></svg>
					<span>seo services for small business uk</span>
				</div>
			</div>
			<div class="seo-serp__results">
				<div class="seo-serp__item seo-serp__item--top">
					<div class="seo-serp__rank">#1</div>
					<div class="seo-serp__info">
						<strong>Your Business Name</strong>
						<span class="seo-serp__url">yourbusiness.com/services/</span>
						<span>Expert services · Trusted by 500+ clients · Get a free quote today</span>
					</div>
					<div class="seo-serp__badge">RunWeb Client</div>
				</div>
				<div class="seo-serp__item">
					<div class="seo-serp__rank seo-serp__rank--grey">#2</div>
					<div class="seo-serp__info">
						<strong>Competitor A</strong>
						<span class="seo-serp__url">competitor-a.com</span>
						<span>Generic services · Sign up for our newsletter</span>
					</div>
				</div>
				<div class="seo-serp__item">
					<div class="seo-serp__rank seo-serp__rank--grey">#3</div>
					<div class="seo-serp__info">
						<strong>Competitor B</strong>
						<span class="seo-serp__url">competitor-b.com</span>
						<span>Established 1998 · Call us on 0800 ···</span>
					</div>
				</div>
				<div class="seo-serp__item" style="border-bottom:0">
					<div class="seo-serp__rank seo-serp__rank--grey">#4</div>
					<div class="seo-serp__info">
						<strong>Competitor C</strong>
						<span class="seo-serp__url">competitor-c.co.uk</span>
						<span>Services from £299 · 12-month contracts required</span>
					</div>
				</div>
			</div>
			<div class="seo-serp__note">Organic traffic — no cost per click, no contract &#x2192;</div>
		</div>

	</div>

	<!-- Client logos strip -->
	<div class="seo-hero__clients">
		<span class="seo-hero__clients-lbl">Our Clients</span>
		<div class="seo-hero__clients-row">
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


<!-- ====== SECTION 2 — THE PROBLEM ====== -->
<section class="seo-problem" id="problem">
	<div class="seo-problem__inner">
		<h2 class="seo-problem__title">You Have a Website. But Is It Actually <em>Working for You?</em></h2>
		<p class="seo-problem__sub">Here is what we hear from small business owners every week:</p>
		<div class="seo-quotes-grid">
			<div class="seo-quote-card">&#x201C;My website has been live for two years and I have never had a single enquiry come through it.&#x201D;</div>
			<div class="seo-quote-card">&#x201C;I paid an SEO agency for six months. Nothing moved. I still have no idea what they actually did.&#x201D;</div>
			<div class="seo-quote-card">&#x201C;I searched for my own business on Google and found myself on page three behind competitors who are worse than me.&#x201D;</div>
			<div class="seo-quote-card">&#x201C;I know I need SEO. I just don&#x2019;t know where to start or who I can trust with it.&#x201D;</div>
		</div>
		<div class="seo-problem__bridge">
			Does any of that sound familiar? Most small business websites were built to look good, not to rank. SEO was either skipped, bolted on as an afterthought, or handed to someone who treated it as a checkbox. That is exactly why RunWeb exists.
		</div>
	</div>
</section>


<!-- ====== SECTION 3 — WHAT WE DO ====== -->
<section class="services" id="services">
	<header class="sec__head">
		<div class="sec__eyebrow">What&#x2019;s Included</div>
		<h2 class="sec__title">What Our SEO Services <em>Cover and Deliver</em></h2>
		<p class="sec__sub pt-3">We handle the full scope of SEO work. Just tell us what your business does and who you want to reach, and we sort the rest.</p>
	</header>

	<div class="services__list">

		<article class="svc-row">
			<div class="svc-row__num">01</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="9" width="36" height="26" rx="3"/><path d="M6 17h36M12 13h.01M16 13h.01M20 13h.01"/><path d="M18 41h12M24 35v6"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>Technical SEO and Site Health</h3>
				<p>We work through your site for crawl errors, broken links, slow pages, and indexing problems. Anything blocking Google from reading your website gets found and fixed first.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Get started &#x2192;</a>
		</article>

		<article class="svc-row">
			<div class="svc-row__num">02</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="22" cy="22" r="13"/><path d="m32 32 10 10"/><path d="M22 16v6l4 4"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>Keyword Research and Targeting</h3>
				<p>We find the exact terms your customers type into Google and match them to the right pages. Every keyword decision is based on real search volume and what your customers are actually trying to do.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Get started &#x2192;</a>
		</article>

		<article class="svc-row">
			<div class="svc-row__num">03</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="8" width="36" height="32" rx="4"/><path d="M14 18h20M14 26h20M14 34h12"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>On-Page SEO Across Every Page</h3>
				<p>Titles, meta descriptions, headings, image alt text, internal links, and schema markup, all of them done correctly and consistently across every page your customers and Google land on.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Get started &#x2192;</a>
		</article>

		<article class="svc-row">
			<div class="svc-row__num">04</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M10 36V20l14-12 14 12v16H30v-8h-12v8H10z"/><path d="M20 36v-6h8v6"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>Content That Earns Rankings</h3>
				<p>We write and optimise pages that answer what your audience is searching for. Written for people first, structured so search engines can rank every section.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Get started &#x2192;</a>
		</article>

		<article class="svc-row">
			<div class="svc-row__num">05</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M8 16c0-4.4 3.6-8 8-8s8 3.6 8 8c0 6-8 14-8 14s-8-8-8-14z"/><circle cx="16" cy="16" r="3"/><path d="M30 10l8 4-8 4M22 34l8 4-8 4"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>Link Building and Authority</h3>
				<p>We earn backlinks through guest posts, digital PR, and relevant industry directories. Every link comes from a real website with genuine authority in your sector.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Get started &#x2192;</a>
		</article>

		<article class="svc-row">
			<div class="svc-row__num">06</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="24" cy="24" r="18"/><path d="M24 12v12l7 7"/><path d="M6 24h4M38 24h4M24 6v4M24 38v4"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>AI and LLM Visibility</h3>
				<p>We structure your content with schema markup and FAQ blocks so Google AI Overviews, ChatGPT, and Perplexity can find and reference your business. More citations from AI tools means more visibility without additional ad spend.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Get started &#x2192;</a>
		</article>

	</div>

	<div class="services__cta-block">
		<p>Not sure where to start? That is exactly what the free audit is for.</p>
		<a href="#contact" class="btn btn--primary btn--lg">Book a Free SEO Consultation <span class="arrow">&#x2192;</span></a>
	</div>
</section>


<!-- ====== SECTION 4 — WHO THIS IS FOR ====== -->
<section class="seo-for" id="who">
	<div class="seo-for__inner">
		<div>
			<span class="seo-for__eyebrow">Who This Is For</span>
			<h2 class="seo-for__title">For Businesses That Should Be <em>Ranking Higher</em></h2>
			<p class="seo-for__desc">We work with business owners who know their website should be producing more enquiries but are not sure why it is not, or who have been through an agency that charged a retainer and delivered nothing they could point to as a result.</p>
			<a href="#contact" class="btn btn--ghost seo-for__cta" style="margin-top:28px;">View All The Industries &#x2192;</a>
		</div>
		<div>
			<p style="font-family:var(--sans);font-size:14px;font-weight:600;color:var(--ink-2);margin:0 0 12px;">Our clients run businesses like:</p>
			<ul class="seo-for__list">
				<li>Financial advisory and wealth management firms</li>
				<li>Financial planning practices</li>
				<li>Ecommerce businesses</li>
				<li>Car wash and car rental businesses</li>
				<li>Local trades and service providers</li>
				<li>Professional consultancies</li>
				<li>Health and wellness practitioners</li>
				<li>Retail and hospitality businesses</li>
			</ul>
		</div>
	</div>
</section>


<!-- ====== SECTION 5 — HOW IT WORKS ====== -->
<?php get_template_part( 'template-parts/how-section', null, [
	'eyebrow'  => 'The Process',
	'title'    => 'How We Get Your Website <em>Ranking</em>',
	'cta_text' => 'Book a Free SEO Consultation',
	'cta_href' => '#contact',
	'panels'   => [
		[
			'num'       => '01',
			'heading'   => 'SEO Audit',
			'paragraph' => 'We go through your entire site. Technical health, content gaps, backlink profile, and competitor positioning. We find what is holding you back before recommending a single change.',
			'art_html'  => '<div class="builder"><div class="builder__bar"><i></i><i></i><i></i><span>running your SEO audit&#x2026;</span></div><div class="builder__rows"><div class="brow"><span>Technical health</span><b class="go">in progress</b></div><div class="brow"><span>Content gaps</span><b>queued</b></div><div class="brow"><span>Backlink profile</span><b>queued</b></div><div class="brow"><span>Competitor analysis</span><b>queued</b></div><div class="brow"><span>Written summary</span><b>queued</b></div></div></div>',
		],
		[
			'num'       => '02',
			'heading'   => 'Keyword Research and Plan',
			'paragraph' => 'We identify the searches your customers are making and map keywords to pages based on search volume, intent, and realistic ranking potential.',
			'art_html'  => '<div class="builder"><div class="builder__bar"><i></i><i></i><i></i><span>mapping your keywords&#x2026;</span></div><div class="builder__rows"><div class="brow"><span>Search volume analysis</span><b class="ok">done</b></div><div class="brow"><span>Intent mapping</span><b class="go">in progress</b></div><div class="brow"><span>Page keyword map</span><b>queued</b></div><div class="brow"><span>Competitor gaps</span><b>queued</b></div><div class="brow"><span>Priority ranking</span><b>queued</b></div></div></div>',
		],
		[
			'num'       => '03',
			'heading'   => 'On-Page and Technical Fixes',
			'paragraph' => 'Titles, headings, meta data, schema markup, site speed, mobile experience, and internal linking. Everything implemented directly on your site and fully documented.',
			'art_html'  => '<div class="builder"><div class="builder__bar"><i></i><i></i><i></i><span>implementing on-page fixes&#x2026;</span></div><div class="builder__rows"><div class="brow"><span>Title &amp; meta tags</span><b class="ok">done</b></div><div class="brow"><span>Schema markup</span><b class="ok">done</b></div><div class="brow"><span>Site speed</span><b class="go">in progress</b></div><div class="brow"><span>Internal links</span><b>queued</b></div><div class="brow"><span>Mobile experience</span><b>queued</b></div></div></div>',
		],
		
	],
] ); ?>


<!-- ====== SECTION 6 — WHY RUNWEB ====== -->
<section class="seo-why-wrap" id="why">
	<div class="seo-why__inner">
		<div>
			<span class="seo-why__eyebrow">Why RunWeb</span>
			<h2 class="seo-why__title">Why Businesses Trust RunWeb With Their <em>SEO</em></h2>
			<a href="#contact" class="btn btn--primary" style="display:inline-flex;">Talk to Us About Your SEO <span class="arrow">&#x2192;</span></a>
		</div>
		<div class="seo-why__grid">

			<div class="seo-why__item">
				<div class="seo-why__icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
				</div>
				<div>
					<strong>We Know What Actually Moves Rankings</strong>
					<p>Long enough in this industry to tell the difference between genuine ranking signals and noise dressed up as strategy in a monthly report full of green arrows.</p>
				</div>
			</div>

			<div class="seo-why__item">
				<div class="seo-why__icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.5 19.79 19.79 0 0 1 1.61 5 2 2 0 0 1 3.6 3h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 10.09a16 16 0 0 0 6 6l.92-.92a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 17.41v-.49Z"/></svg>
				</div>
				<div>
					<strong>We Track What Pays Your Bills</strong>
					<p>We measure success by enquiries and leads, not traffic numbers that look good on paper. If your phone is ringing more, the SEO is working.</p>
				</div>
			</div>

			<div class="seo-why__item">
				<div class="seo-why__icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
				</div>
				<div>
					<strong>No Contracts Trapping You In</strong>
					<p>Rolling monthly agreements with no minimum term. If we stop earning your trust, you are free to leave.</p>
				</div>
			</div>

			<div class="seo-why__item">
				<div class="seo-why__icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
				</div>
				<div>
					<strong>Reports You Will Actually Read</strong>
					<p>No 40-page PDF full of jargon. A short, clear update each month covering what moved, what we did, and what is next.</p>
				</div>
			</div>

			<div class="seo-why__item">
				<div class="seo-why__icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
				</div>
				<div>
					<strong>We Fix Your Site Directly</strong>
					<p>Because we build websites in-house, we make technical changes without waiting on a third-party developer.</p>
				</div>
			</div>

			<div class="seo-why__item">
				<div class="seo-why__icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
				</div>
				<div>
					<strong>Same-Day Replies, Every Time</strong>
					<p>You send a message and you get a response the same day. Anyone who has worked with an SEO agency before will tell you how rare that actually is.</p>
				</div>
			</div>

		</div>
	</div>
</section>


<!-- ====== SECTION 7 — THE RUNWEB DIFFERENCE ====== -->
<section class="seo-compare" id="compare">
	<div class="seo-compare__inner">
		<span class="seo-compare__eyebrow">The RunWeb Difference</span>
		<h2 class="seo-compare__title">What Separates Good SEO Services <em>From the Rest</em></h2>
		<div class="seo-table-wrap">
			<table class="seo-table">
				<thead>
					<tr>
						<th></th>
						<th>Many SEO Agencies</th>
						<th class="seo-table__rw">RunWeb</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>Response time</td>
						<td>2 to 5 business days</td>
						<td class="seo-table__rw"><strong>Within 24 hours</strong></td>
					</tr>
					<tr>
						<td>Who you speak to</td>
						<td>Account manager</td>
						<td class="seo-table__rw"><strong>The person doing the work</strong></td>
					</tr>
					<tr>
						<td>Zero-click strategy</td>
						<td>Not addressed</td>
						<td class="seo-table__rw"><strong>Built for snippets and AI Overviews</strong></td>
					</tr>
					<tr>
						<td>AI search</td>
						<td>Often an optional extra</td>
						<td class="seo-table__rw"><strong>Structured data and schema included as standard</strong></td>
					</tr>
					<tr>
						<td>Keyword strategy</td>
						<td>Often templated from similar clients</td>
						<td class="seo-table__rw"><strong>Built around your specific business, market, and customers</strong></td>
					</tr>
					<tr>
						<td>Reporting</td>
						<td>Dense PDF full of jargon</td>
						<td class="seo-table__rw"><strong>One page, five minutes to read</strong></td>
					</tr>
					<tr>
						<td>Contract</td>
						<td>12-month lock-in</td>
						<td class="seo-table__rw"><strong>Rolling monthly, leave any time</strong></td>
					</tr>
					<tr>
						<td>What they track</td>
						<td>Traffic and impressions</td>
						<td class="seo-table__rw"><strong>Enquiries, calls, and leads</strong></td>
					</tr>
					<tr>
						<td>Technical changes</td>
						<td>Raised with a separate developer</td>
						<td class="seo-table__rw"><strong>Made in-house by the same team</strong></td>
					</tr>
				</tbody>
			</table>
		</div>
		<div style="text-align:center;">
			<a href="#contact" class="btn btn--primary btn--lg">Talk to Us About Your SEO <span class="arrow">&#x2192;</span></a>
		</div>
	</div>
</section>


<!-- ====== SECTION 8 — AS SEEN IN ====== -->
<section class="seo-featured" id="featured">
	<div class="seo-featured__inner">
		<span class="seo-featured__lbl">As Seen In</span>
		<div class="seo-featured__row">
			<?php
			$featured_logos = [
				'yahoo-finance.svg' => 'Yahoo Finance',
				'marketwatch.svg'   => 'MarketWatch',
				'wordpress.svg'     => 'WordPress',
				'hackernoon.webp'   => 'HackerNoon',
				'cnn-news18.png'    => 'News18',
			];
			$base = get_template_directory_uri() . '/assets/logos/';
			foreach ( $featured_logos as $file => $label ) : ?>
				<img src="<?php echo esc_url( $base . $file ); ?>" alt="<?php echo esc_attr( $label ); ?>">
			<?php endforeach; ?>
		</div>
	</div>
</section>


<!-- ====== SECTION 9 — TESTIMONIALS ====== -->
<?php get_template_part( 'template-parts/testimonials', null, [ 'section_id' => 'reviews' ] ); ?>


<!-- ====== SECTION 10 — WHAT IS INCLUDED ====== -->
<section class="seo-pricing-cta" id="pricing">
	<div class="seo-pricing-cta__inner">
		<span class="seo-pricing-cta__eyebrow">What&#x2019;s Included</span>
		<h2 class="seo-pricing-cta__title">Everything That Comes With Our <em>SEO Services</em></h2>
		<p class="seo-pricing-cta__sub">From technical audits and keyword research to content writing and link building, we handle every part of the process. View our SEO packages to see how deliverables break down by tier. Plans start from $99/month.</p>
		<a href="<?php echo esc_url( home_url( '/#pricing' ) ); ?>" class="btn btn--primary btn--lg">View Our SEO Packages <span class="arrow">&#x2192;</span></a>
	</div>
</section>


<!-- ====== SECTION 11 — STARTING FRESH OR STARTING OVER ====== -->
<section class="seo-start" id="start">
	<div class="seo-start__inner">
		<h2 class="seo-start__title">Whether Your Site Is New or Has <em>Never Produced Results</em></h2>
		<div class="seo-start__cards">
			<div class="seo-start__card">
				<div class="seo-start__pill">Just Launched a New Site?</div>
				<h3>Starting Fresh</h3>
				<p>We set up the foundations properly from the start so your site begins earning organic traffic and enquiries instead of sitting idle while competitors build their advantage.</p>
				<a href="#contact" class="btn btn--primary" style="align-self:flex-start;">Get Started <span class="arrow">&#x2192;</span></a>
			</div>
			<div class="seo-start__card seo-start__card--dark">
				<div class="seo-start__pill seo-start__pill--light">Site Live But No Enquiries?</div>
				<h3>Starting Over</h3>
				<p>That is the most common situation we walk into. We audit your site, find what went wrong, and rebuild your SEO from a clean starting point with honest monthly reporting.</p>
				<a href="#contact" class="btn btn--primary" style="align-self:flex-start;background:#fff;color:var(--ink);">Request a Free SEO Audit <span class="arrow">&#x2192;</span></a>
			</div>
		</div>
	</div>
</section>


<!-- ====== SECTION 12 — OTHER SERVICES ====== -->
<section class="industries" id="related">
	<header class="sec__head sec__head--center">
		<div class="sec__eyebrow">Related Services</div>
		<h2 class="sec__title">Other Services That Work <em>Alongside SEO</em></h2>
	</header>
	<div class="ind__list">
		<article class="ind">
			<div class="ind__num">01</div>
			<div class="ind__copy">
				<h3>Local SEO Service</h3>
				<p>Map pack rankings, citation management, and Google Maps visibility for businesses that serve a specific area.</p>
			</div>
			<div class="ind__cta">Learn more &#x2192;</div>
		</article>
		<article class="ind">
			<div class="ind__num">02</div>
			<div class="ind__copy">
				<h3>SEO Packages</h3>
				<p>A structured monthly plan with defined deliverables at each tier. Full clarity on what is being done and what it costs.</p>
			</div>
			<div class="ind__cta">Learn more &#x2192;</div>
		</article>
		<article class="ind">
			<div class="ind__num">03</div>
			<div class="ind__copy">
				<h3>Google Business Profile</h3>
				<p>We set up and manage your profile so nearby customers reach you before your competitors do.</p>
			</div>
			<div class="ind__cta">Learn more &#x2192;</div>
		</article>
		<article class="ind">
			<div class="ind__num">04</div>
			<div class="ind__copy">
				<h3>Google Ads Management</h3>
				<p>Need leads while your organic rankings build? We run targeted campaigns that put your business in front of people ready to act.</p>
			</div>
			<div class="ind__cta">Learn more &#x2192;</div>
		</article>
	</div>
</section>


<!-- ====== SECTION 13 — FAQ ====== -->
<section class="faq" id="faq">
	<header class="sec__head">
		<h2 class="sec__title">Common Questions About Our <em>SEO Services</em></h2>
	</header>
	<div class="faq__list">

		<details class="faq__item">
			<summary class="faq__q">How much time will it take before I see results?</summary>
			<div class="faq__a">
				<p>Most businesses may see ranking movement within 2 to 3 months and meaningful enquiries between 4 and 6 months. As SEO is cumulative, the work done in month 1 keeps paying in month 6.</p>
			</div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">Is SEO worth it for a small business?</summary>
			<div class="faq__a">
				<p>Yes, if your customers go to Google first. Once your pages rank, that traffic keeps arriving without a cost attached to every click.</p>
			</div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">What is the difference between SEO and Google Ads?</summary>
			<div class="faq__a">
				<p>Google Ads delivers immediate visibility but stops when your budget does. SEO takes longer but brings traffic without a per-click cost. Most businesses benefit from running both.</p>
			</div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">Do you guarantee first-page rankings?</summary>
			<div class="faq__a">
				<p>No, and be cautious of any agency that says they can. We guarantee a clear process, consistent delivery, and transparent monthly reporting.</p>
			</div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">How do you handle AI and voice search?</summary>
			<div class="faq__a">
				<p>We use schema markup, author attribution, FAQ blocks, and conversational content formats to make your site readable by AI engines and voice assistants. Sites structured this way are built to appear in AI Overviews, featured snippets, and voice search results, not just traditional blue-link rankings.</p>
			</div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">If most searches end without a click, is SEO still worth it?</summary>
			<div class="faq__a">
				<p>Yes, but the strategy must account for it. The businesses winning in that environment are those cited in AI Overviews and featured snippets. We build for traditional rankings and zero-click visibility as standard.</p>
			</div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">Do you write the content as part of the service?</summary>
			<div class="faq__a">
				<p>Yes. Blog posts, service pages, and landing pages are all included. We research the right topics, write the content to rank for the correct search terms, and optimise every piece for both Google and AI search tools.</p>
			</div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">Will you make changes to my website directly?</summary>
			<div class="faq__a">
				<p>Yes, with your approval. Because we build websites in-house, we handle technical fixes, new pages, and content updates ourselves. We do not send you a task list and expect you to find a developer to implement it.</p>
			</div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">What platforms do you work with?</summary>
			<div class="faq__a">
				<p>WordPress and custom-built websites primarily. SEO principles apply across all platforms and we adapt our approach to whatever your site is built on.</p>
			</div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">Can I cancel at any time?</summary>
			<div class="faq__a">
				<p>Yes. Rolling monthly agreements with no minimum term and no exit fees. We keep clients by doing good work every single month, and that is the only arrangement that makes sense for both sides.</p>
			</div>
		</details>

	</div>
</section>


<!-- SECTION 14: LATEST BLOG POSTS — added once publishing begins -->


<!-- ====== SECTION 15 — FINAL CTA ====== -->
<section class="final" id="contact">
	<div class="final__card">
		<div class="final__bg" aria-hidden="true"></div>
		<h2>Your Competitors Are Already Ranking on Google. Every Day You Wait, <em>the Gap Gets Wider.</em></h2>
		<p>Tell us about your business and we will show you where your keyword gaps are, what your competitors are doing that you are not, and what it would take to start closing that distance.</p>
		<div class="final__ctas">
			<a href="#" class="btn btn--primary btn--lg">Book Your Free SEO Consultation <span class="arrow">&#x2192;</span></a>
			<a href="mailto:hello@runweb.site" class="btn btn--ghost btn--lg">Or email us directly</a>
		</div>
	</div>
</section>

</main>


<!-- ====== JSON-LD SCHEMA ====== -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebPage",
      "@id": "<?php echo esc_js( get_permalink() ); ?>",
      "url": "<?php echo esc_js( get_permalink() ); ?>",
      "name": "Best Search Engine Optimisation Service For Your Website | RunWeb",
      "description": "Expert SEO services for UK small businesses. Better rankings, real enquiries, no long-term contracts."
    },
    {
      "@type": "Organization",
      "@id": "<?php echo esc_js( home_url( '/#organization' ) ); ?>",
      "name": "RunWeb",
      "url": "<?php echo esc_js( home_url( '/' ) ); ?>",
      "aggregateRating": {
        "@type": "AggregateRating",
        "ratingValue": "5",
        "bestRating": "5",
        "reviewCount": "52"
      }
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "How much time will it take before I see results?",
          "acceptedAnswer": { "@type": "Answer", "text": "Most businesses may see ranking movement within 2 to 3 months and meaningful enquiries between 4 and 6 months. As SEO is cumulative, the work done in month 1 keeps paying in month 6." }
        },
        {
          "@type": "Question",
          "name": "Is SEO worth it for a small business?",
          "acceptedAnswer": { "@type": "Answer", "text": "Yes, if your customers go to Google first. Once your pages rank, that traffic keeps arriving without a cost attached to every click." }
        },
        {
          "@type": "Question",
          "name": "What is the difference between SEO and Google Ads?",
          "acceptedAnswer": { "@type": "Answer", "text": "Google Ads delivers immediate visibility but stops when your budget does. SEO takes longer but brings traffic without a per-click cost. Most businesses benefit from running both." }
        },
        {
          "@type": "Question",
          "name": "Do you guarantee first-page rankings?",
          "acceptedAnswer": { "@type": "Answer", "text": "No, and be cautious of any agency that says they can. We guarantee a clear process, consistent delivery, and transparent monthly reporting." }
        },
        {
          "@type": "Question",
          "name": "How do you handle AI and voice search?",
          "acceptedAnswer": { "@type": "Answer", "text": "We use schema markup, author attribution, FAQ blocks, and conversational content formats to make your site readable by AI engines and voice assistants. Sites structured this way are built to appear in AI Overviews, featured snippets, and voice search results." }
        },
        {
          "@type": "Question",
          "name": "If most searches end without a click, is SEO still worth it?",
          "acceptedAnswer": { "@type": "Answer", "text": "Yes, but the strategy must account for it. The businesses winning in that environment are those cited in AI Overviews and featured snippets. We build for traditional rankings and zero-click visibility as standard." }
        },
        {
          "@type": "Question",
          "name": "Do you write the content as part of the service?",
          "acceptedAnswer": { "@type": "Answer", "text": "Yes. Blog posts, service pages, and landing pages are all included. We research the right topics, write the content to rank for the correct search terms, and optimise every piece for both Google and AI search tools." }
        },
        {
          "@type": "Question",
          "name": "Will you make changes to my website directly?",
          "acceptedAnswer": { "@type": "Answer", "text": "Yes, with your approval. Because we build websites in-house, we handle technical fixes, new pages, and content updates ourselves." }
        },
        {
          "@type": "Question",
          "name": "What platforms do you work with?",
          "acceptedAnswer": { "@type": "Answer", "text": "WordPress and custom-built websites primarily. SEO principles apply across all platforms and we adapt our approach to whatever your site is built on." }
        },
        {
          "@type": "Question",
          "name": "Can I cancel at any time?",
          "acceptedAnswer": { "@type": "Answer", "text": "Yes. Rolling monthly agreements with no minimum term and no exit fees. We keep clients by doing good work every single month." }
        }
      ]
    }
  ]
}
</script>


<?php get_footer(); ?>
