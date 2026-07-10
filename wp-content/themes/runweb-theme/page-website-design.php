<?php
/**
 * Template Name: Website Design Services Page
 *
 * URL slug:     /website-design-services-for-small-business
 * Usage:        Create a WordPress Page → set Template to "Website Design Services Page"
 * Stylesheet:   assets/css/website-design.css  (auto-loaded by functions.php)
 *
 * @package RunWeb
 */

add_filter( 'document_title_parts', function ( $parts ) {
	$parts['title'] = 'Website Design Services for Small Business | RunWeb';
	unset( $parts['tagline'] );
	return $parts;
} );

add_action( 'wp_head', function () {
	echo '<meta name="description" content="Affordable, SEO-optimized website design for small businesses. Built to rank, convert, and grow. 6+ years of experience. Book a free consultation today.">' . "\n";
	echo '<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">' . "\n";
}, 1 );

get_header();
?>

<main id="top" class="wd-page">

<!-- ====== SECTION 1 — HERO ====== -->
<section class="wd-hero" id="hero">
	<div class="wd-hero__inner">

		<div class="wd-hero__content">
			<nav class="wd-breadcrumb" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
				<span class="wd-sep" aria-hidden="true">›</span>
				<a href="<?php echo esc_url( home_url( '/services' ) ); ?>">Services</a>
				<span class="wd-sep" aria-hidden="true">›</span>
				<span>Website Design</span>
			</nav>

			<h1 class="wd-hero__h1">
				Website Design Services <em>for Small Business</em>
			</h1>
			<p class="wd-hero__sub">
				Your website should bring in customers, not just exist on the internet. We build small business websites that look right, load fast, rank on Google, and actually get people to pick up the phone. 6+ years of hands-on web design experience with 50+ businesses served across our portfolio, and that&rsquo;s all we&rsquo;ve been doing.
			</p>
			<div class="wd-hero__meta">
				<span>6+ years of experience</span>
				<span class="wd-hero__meta-dot" aria-hidden="true">·</span>
				<span>50+ businesses served</span>
			</div>
			<div class="wd-hero__ctas">
				<a href="#contact" class="btn btn--primary">Book a Free Consultation <span class="arrow">&#x2192;</span></a>
				<a href="#services" class="btn btn--ghost">Our Services &#x2192;</a>
			</div>
		</div>

		<!-- Browser Mockup Widget -->
		<div class="wd-browser" aria-hidden="true">
			<div class="wd-browser__bar">
				<div class="wd-browser__dots"><i></i><i></i><i></i></div>
				<div class="wd-browser__url">yourbusiness.co.uk</div>
			</div>
			<div class="wd-browser__body">
				<div class="wd-browser__nav">
					<div class="wd-browser__logo"></div>
					<div class="wd-browser__nav-links">
						<span></span><span></span><span></span>
						<div class="wd-browser__nav-btn"></div>
					</div>
				</div>
				<div class="wd-browser__hero-block">
					<div class="wd-browser__tag">Website Design &middot; SEO-Ready</div>
					<div class="wd-browser__h">Grow Your Business Online</div>
					<div class="wd-browser__p"></div>
					<div class="wd-browser__p wd-browser__p--short"></div>
					<div class="wd-browser__cta-row">
						<div class="wd-browser__btn"></div>
						<div class="wd-browser__btn wd-browser__btn--ghost"></div>
					</div>
				</div>
				<div class="wd-browser__metrics">
					<div class="wd-browser__metric">
						<span class="wd-browser__metric-val">100</span>
						<span class="wd-browser__metric-lbl">Performance</span>
					</div>
					<div class="wd-browser__metric">
						<span class="wd-browser__metric-val">100</span>
						<span class="wd-browser__metric-lbl">SEO</span>
					</div>
					<div class="wd-browser__metric">
						<span class="wd-browser__metric-val">100</span>
						<span class="wd-browser__metric-lbl">Accessibility</span>
					</div>
					<div class="wd-browser__metric">
						<span class="wd-browser__metric-val">100</span>
						<span class="wd-browser__metric-lbl">Best Practices</span>
					</div>
				</div>
			</div>
			<div class="wd-browser__note">Mobile-first &middot; Converts visitors &middot; Ranks on Google &#x2192;</div>
		</div>

	</div>

	<!-- Client logos strip -->
	<div class="wd-hero__clients">
		<span class="wd-hero__clients-lbl">Our Clients</span>
		<div class="wd-hero__clients-row">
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
<section class="wd-problem" id="problem">
	<div class="wd-problem__inner">
		<h2 class="wd-problem__title">You Already Know Your Website <em>Isn&rsquo;t Working</em></h2>
		<p class="wd-problem__sub">Here is what we hear from small business owners every week:</p>
		<div class="wd-quotes-grid">
			<div class="wd-quote-card">&#x201C;I paid someone to build my site two years ago and I haven&rsquo;t had a single enquiry from it.&#x201D;</div>
			<div class="wd-quote-card">&#x201C;My website looks like it was built in 2015 because it was.&#x201D;</div>
			<div class="wd-quote-card">&#x201C;I found someone cheap on a freelance site. They disappeared halfway through.&#x201D;</div>
			<div class="wd-quote-card">&#x201C;I don&rsquo;t even know if my website shows up on Google.&#x201D;</div>
		</div>
		<div class="wd-problem__bridge">
			If any of that sounds familiar, you aren&rsquo;t alone. Most small business owners have been burned by a bad experience, talked into something they didn&rsquo;t need, or put their website at the bottom of the to-do list because it felt too expensive or confusing. That&rsquo;s exactly why RunWeb exists. And why our website design services for small businesses are built around fixing these exact problems.
		</div>
	</div>
</section>


<!-- ====== SECTION 3 — WHAT WE DO ====== -->
<section class="services" id="services">
	<header class="sec__head">
		<div class="sec__eyebrow">What&#x2019;s Included</div>
		<h2 class="sec__title">What You Get With Our Small Business <em>Web Design Services</em></h2>
		<p class="sec__sub pt-3">We handle every part of the process. You don&rsquo;t need to bring content, logos, or technical knowledge. Just bring your business goals and we sort the rest.</p>
	</header>

	<div class="services__list">

		<article class="svc-row">
			<div class="svc-row__num">01</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="24" cy="24" r="18"/><circle cx="24" cy="24" r="9"/><circle cx="24" cy="24" r="3"/><path d="M24 6v4M24 38v4M6 24h4M38 24h4"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>Designed Around Your Business</h3>
				<p>Every site is shaped around your customers, your offer, and the action you want visitors to take. Your brand looks distinct, professional, and built to convert.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Get started &#x2192;</a>
		</article>

		<article class="svc-row">
			<div class="svc-row__num">02</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M36 6H16a4 4 0 0 0-4 4v28a4 4 0 0 0 4 4h20a4 4 0 0 0 4-4V10a4 4 0 0 0-4-4z"/><path d="M20 16h12M20 24h12M20 32h6"/><path d="M28 2l8 8-14 14H16v-6z"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>Copywriting for Your Customers</h3>
				<p>We write every word on your site. Clear, honest copy that tells visitors what you do, why they should care, and what to do next.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Get started &#x2192;</a>
		</article>

		<article class="svc-row">
			<div class="svc-row__num">03</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="22" cy="22" r="13"/><path d="m32 32 10 10"/><path d="M22 16v6l4 4"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>SEO Built Into the Foundation</h3>
				<p>Proper headings, meta data, image optimisation, internal linking, and schema markup. Integrated from day one, not bolted on after the fact.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Get started &#x2192;</a>
		</article>

		<article class="svc-row">
			<div class="svc-row__num">04</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="14" width="36" height="26" rx="4"/><rect x="16" y="6" width="16" height="28" rx="3"/><path d="M18 40h12M24 40v4"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>Mobile-First Responsive Design</h3>
				<p>Designed for phones first, then scaled up to tablets and desktops. Because that is how the majority of your customers actually browse.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Get started &#x2192;</a>
		</article>

		<article class="svc-row">
			<div class="svc-row__num">05</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M26 6l-4 16h10L18 42l4-16H12z"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>Built for Speed, Not Just Looks</h3>
				<p>Clean code, compressed images, fast hosting. Every site is built to pass Core Web Vitals and load in under three seconds on any device.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Get started &#x2192;</a>
		</article>

		<article class="svc-row">
			<div class="svc-row__num">06</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="24" cy="10" r="4"/><circle cx="10" cy="34" r="4"/><circle cx="38" cy="34" r="4"/><path d="M24 14v8M14 32l-4-6M34 32l4-6M20 22l-6 8M28 22l6 8"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>AI-Ready and LLM Optimised</h3>
				<p>We structure your site with schema markup, FAQ blocks, and author attribution so Google AI Overviews, ChatGPT, and Perplexity can find and reference your business.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Get started &#x2192;</a>
		</article>

	</div>

	<div class="services__cta-block">
		<p>Not sure what your website needs? Start with a free consultation.</p>
		<a href="#contact" class="btn btn--primary btn--lg">Book a Free Consultation <span class="arrow">&#x2192;</span></a>
	</div>
</section>


<!-- ====== SECTION 4 — WHO THIS IS FOR ====== -->
<section class="wd-for" id="who">
	<div class="wd-for__inner">
		<div>
			<span class="wd-for__eyebrow">Who This Is For</span>
			<h2 class="wd-for__title">Built for Small Businesses That Want to Be <em>Taken Seriously Online</em></h2>
			<p class="wd-for__desc">We work with business owners who know they need a proper website but aren&rsquo;t sure where to start, or who have been let down before and want it done right this time.</p>
			<a href="#contact" class="btn btn--ghost wd-for__cta">Talk to Us About Your Business &#x2192;</a>
		</div>
		<div>
			<p class="wd-for__list-label">Our clients run businesses like:</p>
			<ul class="wd-for__list">
				<li>Wealth management and financial advisory firms</li>
				<li>Financial planning practices</li>
				<li>Car wash and car rental companies</li>
				<li>Local service businesses</li>
				<li>Professional consultancies</li>
				<li>E-commerce companies</li>
				<li>Trades and home service providers</li>
				<li>Health and wellness practices</li>
			</ul>
		</div>
	</div>
</section>


<!-- ====== SECTION 5 — HOW IT WORKS ====== -->
<?php get_template_part( 'template-parts/how-section', null, [
	'eyebrow'  => 'The Process',
	'title'    => 'How We Build Your Website, <em>Start to Finish</em>',
	'cta_text' => 'Book a Free Consultation',
	'cta_href' => '#contact',
	'panels'   => [
		[
			'num'       => '01',
			'heading'   => 'Discovery Call',
			'paragraph' => 'Tell us about your business, your customers, and what the website needs to do. We ask the questions most agencies skip.',
			'art_html'  => '<div class="builder"><div class="builder__bar"><i></i><i></i><i></i><span>discovery session notes&#x2026;</span></div><div class="builder__rows"><div class="brow"><span>Your business goals</span><b class="go">in progress</b></div><div class="brow"><span>Target customers</span><b>queued</b></div><div class="brow"><span>Current website issues</span><b>queued</b></div><div class="brow"><span>Competitor review</span><b>queued</b></div><div class="brow"><span>Project brief</span><b>queued</b></div></div></div>',
		],
		[
			'num'       => '02',
			'heading'   => 'Strategy and Sitemap',
			'paragraph' => 'We map out the structure, the pages, the content flow, and the keywords. You approve before we get into the real business.',
			'art_html'  => '<div class="builder"><div class="builder__bar"><i></i><i></i><i></i><span>mapping your sitemap&#x2026;</span></div><div class="builder__rows"><div class="brow"><span>Page structure</span><b class="ok">done</b></div><div class="brow"><span>Keyword mapping</span><b class="go">in progress</b></div><div class="brow"><span>Content flow</span><b>queued</b></div><div class="brow"><span>Competitor gaps</span><b>queued</b></div><div class="brow"><span>Client approval</span><b>queued</b></div></div></div>',
		],
		[
			'num'       => '03',
			'heading'   => 'Design',
			'paragraph' => 'Custom layouts built around your business. You see everything, share feedback, and we refine it until you&rsquo;re fully happy.',
			'art_html'  => '<div class="builder"><div class="builder__bar"><i></i><i></i><i></i><span>designing your site&#x2026;</span></div><div class="builder__rows"><div class="brow"><span>Wireframes</span><b class="ok">done</b></div><div class="brow"><span>Visual design</span><b class="ok">done</b></div><div class="brow"><span>Client feedback</span><b class="go">in progress</b></div><div class="brow"><span>Revisions</span><b>queued</b></div><div class="brow"><span>Design sign-off</span><b>queued</b></div></div></div>',
		],
		[
			'num'       => '04',
			'heading'   => 'Copywriting and Content',
			'paragraph' => 'Every headline, every paragraph, every call-to-action. Written for your customers and optimised for search engines.',
			'art_html'  => '<div class="builder"><div class="builder__bar"><i></i><i></i><i></i><span>writing your content&#x2026;</span></div><div class="builder__rows"><div class="brow"><span>Homepage copy</span><b class="ok">done</b></div><div class="brow"><span>Service pages</span><b class="ok">done</b></div><div class="brow"><span>About page</span><b class="go">in progress</b></div><div class="brow"><span>SEO meta data</span><b>queued</b></div><div class="brow"><span>Client review</span><b>queued</b></div></div></div>',
		],
		[
			'num'       => '05',
			'heading'   => 'Development and Build',
			'paragraph' => 'Mobile-first build. SEO-ready code, optimised for fast loading. Tested across every major device and browser before you see it.',
			'art_html'  => '<div class="builder"><div class="builder__bar"><i></i><i></i><i></i><span>building your website&#x2026;</span></div><div class="builder__rows"><div class="brow"><span>Mobile-first build</span><b class="ok">done</b></div><div class="brow"><span>Core Web Vitals</span><b class="ok">done</b></div><div class="brow"><span>Schema markup</span><b class="go">in progress</b></div><div class="brow"><span>Browser testing</span><b>queued</b></div><div class="brow"><span>Speed optimisation</span><b>queued</b></div></div></div>',
		],
		[
			'num'       => '06',
			'heading'   => 'Review, Launch, and Support',
			'paragraph' => 'You review it, we adjust anything that needs adjusting, then we launch. Moving forward, we stay on for every question, update, and support request.',
			'art_html'  => '<div class="builder"><div class="builder__bar"><i></i><i></i><i></i><span>launching your site&#x2026;</span></div><div class="builder__rows"><div class="brow"><span>Final review</span><b class="ok">done</b></div><div class="brow"><span>Go live</span><b class="ok">done</b></div><div class="brow"><span>Google indexing</span><b class="go">in progress</b></div><div class="brow"><span>Analytics setup</span><b class="ok">done</b></div><div class="brow"><span>Ongoing support</span><b class="ok">active</b></div></div></div>',
		],
	],
] ); ?>


<!-- ====== SECTION 6 — WHY RUNWEB ====== -->
<section class="wd-why-wrap" id="why">
	<div class="wd-why__inner">
		<div>
			<span class="wd-why__eyebrow">Why RunWeb</span>
			<h2 class="wd-why__title">Why Small Businesses Choose <em>RunWeb</em></h2>
			<a href="#contact" class="btn btn--primary" style="display:inline-flex;">Talk to Us About Your Website <span class="arrow">&#x2192;</span></a>
		</div>
		<div class="wd-why__grid">

			<div class="wd-why__item">
				<div class="wd-why__icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
				</div>
				<div>
					<strong>We Write Every Word for You</strong>
					<p>Most agencies hand you a content checklist and wait. We write everything. Clear, direct copy your customers respond to, structured for search engines at the same time.</p>
				</div>
			</div>

			<div class="wd-why__item">
				<div class="wd-why__icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
				</div>
				<div>
					<strong>On-Time Delivery, Every Time</strong>
					<p>We agree on a timeline before any work starts and stick to it. If something shifts, we tell you before it becomes a problem.</p>
				</div>
			</div>

			<div class="wd-why__item">
				<div class="wd-why__icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
				</div>
				<div>
					<strong>No Hidden Fees, No Lock-In</strong>
					<p>The price we quote is the price you pay. No surprise invoices. No 12-month contracts you didn&rsquo;t know you were signing.</p>
				</div>
			</div>

			<div class="wd-why__item">
				<div class="wd-why__icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
				</div>
				<div>
					<strong>We Ask the Right Questions</strong>
					<p>Half the job of a good website is understanding the business behind it. We dig into your goals before we design a thing.</p>
				</div>
			</div>

			<div class="wd-why__item">
				<div class="wd-why__icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/></svg>
				</div>
				<div>
					<strong>Built In-House, Maintained In-House</strong>
					<p>Because we design, write, and build everything ourselves, post-launch changes happen directly. No third-party developer in the loop.</p>
				</div>
			</div>

			<div class="wd-why__item">
				<div class="wd-why__icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
				</div>
				<div>
					<strong>Same-Day Replies, Every Time</strong>
					<p>You can call us, email us, or message us. You hear back the same day. That puts us ahead of most agencies you will have dealt with.</p>
				</div>
			</div>

		</div>
	</div>
</section>


<!-- ====== SECTION 7 — THE RUNWEB DIFFERENCE ====== -->
<section class="wd-compare" id="compare">
	<div class="wd-compare__inner">
		<span class="wd-compare__eyebrow">The RunWeb Difference</span>
		<h2 class="wd-compare__title">A polished design is easy. A site that <em>converts is the hard part.</em></h2>
		<div class="wd-table-wrap">
			<table class="wd-table">
				<thead>
					<tr>
						<th></th>
						<th>Many Web Design Agencies</th>
						<th class="wd-table__rw">RunWeb</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>Reply time</td>
						<td>A few days, sometimes longer</td>
						<td class="wd-table__rw"><strong>Same-day, usually within hours</strong></td>
					</tr>
					<tr>
						<td>Page speed</td>
						<td>Often not tested properly</td>
						<td class="wd-table__rw"><strong>Benchmarked on real phones, real networks</strong></td>
					</tr>
					<tr>
						<td>Found on Google</td>
						<td>Tags added at the end</td>
						<td class="wd-table__rw"><strong>Built into the structure from day one</strong></td>
					</tr>
					<tr>
						<td>AI search ready</td>
						<td>Often not on the radar</td>
						<td class="wd-table__rw"><strong>Schema and clean code so AI tools can read it</strong></td>
					</tr>
					<tr>
						<td>Words on the page</td>
						<td>Left for you to figure out</td>
						<td class="wd-table__rw"><strong>Written for you, around what your customers actually ask</strong></td>
					</tr>
					<tr>
						<td>Design approach</td>
						<td>Pulled from a template library</td>
						<td class="wd-table__rw"><strong>Drawn around your business and your buyers</strong></td>
					</tr>
					<tr>
						<td>Revisions</td>
						<td>Two rounds, then extra fees</td>
						<td class="wd-table__rw"><strong>Refined until you are happy</strong></td>
					</tr>
					<tr>
						<td>Contracts</td>
						<td>Locked in, hard to leave</td>
						<td class="wd-table__rw"><strong>Clear terms, no surprises</strong></td>
					</tr>
				</tbody>
			</table>
		</div>
		<div style="text-align:center;">
			<a href="#contact" class="btn btn--primary btn--lg">Talk to Us About Your Website <span class="arrow">&#x2192;</span></a>
		</div>
	</div>
</section>


<!-- ====== SECTION 8 — AS SEEN IN ====== -->
<section class="wd-featured" id="featured">
	<div class="wd-featured__inner">
		<span class="wd-featured__lbl">As Seen In</span>
		<div class="wd-featured__row">
			<?php
			$featured_logos = [
				'yahoo-finance.svg' => 'Yahoo Finance',
				'marketwatch.svg'   => 'MarketWatch',
				'wordpress.svg'     => 'WP Elevation',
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
<section class="wd-pricing-cta" id="pricing">
	<div class="wd-pricing-cta__inner">
		<span class="wd-pricing-cta__eyebrow">What&#x2019;s Included</span>
		<h2 class="wd-pricing-cta__title">Everything That Comes With <em>Your Website</em></h2>
		<p class="wd-pricing-cta__sub">From responsive design and professional copywriting to SEO and fast hosting, we handle it all. Explore our website design packages to see the full breakdown and pricing.</p>
		<a href="<?php echo esc_url( home_url( '/#pricing' ) ); ?>" class="btn btn--primary btn--lg">View Packages and Pricing <span class="arrow">&#x2192;</span></a>
	</div>
</section>


<!-- ====== SECTION 11 — STARTING FRESH OR STARTING OVER ====== -->
<section class="wd-start" id="start">
	<div class="wd-start__inner">
		<h2 class="wd-start__title">First Site or Complete Rebuild. <em>We Start From Where You Are.</em></h2>
		<div class="wd-start__cards">
			<div class="wd-start__card">
				<div class="wd-start__pill">Starting Fresh?</div>
				<h3>New to the Web</h3>
				<p>You don&rsquo;t need to know anything about hosting, domains, or design. Just tell us what your business does and who your customers are. We handle everything else.</p>
				<a href="#contact" class="btn btn--primary" style="align-self:flex-start;">Get Started <span class="arrow">&#x2192;</span></a>
			</div>
			<div class="wd-start__card wd-start__card--dark">
				<div class="wd-start__pill wd-start__pill--light">Replacing Your Current Site?</div>
				<h3>Complete Rebuild</h3>
				<p>If your current site is slow, outdated, or not pulling its weight, we rebuild it from the ground up. Better design, better copy, better SEO, better results.</p>
				<a href="#contact" class="btn btn--primary" style="align-self:flex-start;background:#fff;color:var(--ink);">Request a Free Site Review <span class="arrow">&#x2192;</span></a>
			</div>
		</div>
	</div>
</section>


<!-- ====== SECTION 12 — OTHER SERVICES ====== -->
<section class="industries" id="related">
	<header class="sec__head sec__head--center">
		<div class="sec__eyebrow">Related Services</div>
		<h2 class="sec__title">Other Services That Work <em>Alongside Your Website</em></h2>
	</header>
	<div class="ind__list">
		<article class="ind">
			<div class="ind__num">01</div>
			<div class="ind__copy">
				<h3>Search Engine Optimisation</h3>
				<p>A great website is just the beginning. Ongoing SEO keeps you ranking, brings in organic traffic, and grows your enquiries.</p>
			</div>
			<a href="<?php echo esc_url( home_url( '/seo-services' ) ); ?>" class="ind__cta">Learn more &#x2192;</a>
		</article>
		<article class="ind">
			<div class="ind__num">02</div>
			<div class="ind__copy">
				<h3>Google Business Profile</h3>
				<p>Show up on Google Maps and local search results. We set up and optimise your profile so local customers find you first.</p>
			</div>
			<div class="ind__cta">Learn more &#x2192;</div>
		</article>
		<article class="ind">
			<div class="ind__num">03</div>
			<div class="ind__copy">
				<h3>Google Ads Management</h3>
				<p>Want results while your SEO builds? We run targeted Google Ads campaigns that bring in enquiries from day one.</p>
			</div>
			<div class="ind__cta">Learn more &#x2192;</div>
		</article>
		<article class="ind">
			<div class="ind__num">04</div>
			<div class="ind__copy">
				<h3>Local SEO Service</h3>
				<p>If your customers are nearby, local SEO makes sure they find you before your competitors do.</p>
			</div>
			<a href="<?php echo esc_url( home_url( '/local-seo-service' ) ); ?>" class="ind__cta">Learn more &#x2192;</a>
		</article>
	</div>
</section>


<!-- ====== SECTION 13 — FAQ ====== -->
<section class="faq" id="faq">
	<header class="sec__head">
		<h2 class="sec__title">Common Questions About Our <em>Website Design Services</em></h2>
	</header>
	<div class="faq__list">

		<details class="faq__item">
			<summary class="faq__q">How long does it take to build a small business website?</summary>
			<div class="faq__a"><p>2 to 4 weeks from the first call to launch. Depends on the size and how quickly you give us feedback. We agree on a timeline upfront and stick to it.</p></div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">Do I need to write the content for my website?</summary>
			<div class="faq__a"><p>No. We write all the copy. Headlines, page content, calls-to-action, meta descriptions. All optimised for SEO and written in plain language that speaks to your customers.</p></div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">Will my website be optimised for search engines?</summary>
			<div class="faq__a"><p>Yes. Every website includes on-page SEO as standard. Proper heading structures, keyword-targeted meta data, optimised images, internal links, schema markup, and content structured for both Google and AI search tools.</p></div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">What platform do you build on?</summary>
			<div class="faq__a"><p>We choose based on your needs. WordPress is the most common for small businesses. We recommend the right option during the discovery call.</p></div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">Can I update the website myself after it goes live?</summary>
			<div class="faq__a"><p>Yes. We build every site so you can make basic changes yourself. We also offer ongoing support if you would rather have us handle updates.</p></div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">What if I already have a website that I want redesigned?</summary>
			<div class="faq__a"><p>That is a big part of what we do. We review your current site, tell you what is working and what is not, and rebuild it properly.</p></div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">How do you handle AI and voice search?</summary>
			<div class="faq__a"><p>We structure your site with schema markup, FAQ blocks, and author attribution so AI tools like ChatGPT, Google AI Overviews, and Perplexity can find and cite your business. Voice assistants pull from the same structured data, so both are covered by the same build.</p></div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">Will my website work on phones and tablets?</summary>
			<div class="faq__a"><p>Every site we build is mobile-first. We design the mobile version first, then scale up. Your site will look right and work properly on every screen size.</p></div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">What happens after my website is launched?</summary>
			<div class="faq__a"><p>We don&rsquo;t disappear. We stay available for questions, small changes, and issues. We also offer ongoing maintenance and support plans for regular updates, security patches, and performance monitoring.</p></div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">Do you design websites for businesses outside the UK?</summary>
			<div class="faq__a"><p>Yes. Most of our clients are UK-based, but we have built websites for businesses in other regions too. The process is the same.</p></div>
		</details>

	</div>
</section>


<!-- SECTION 14: LATEST BLOG POSTS — added once publishing begins -->


<!-- ====== SECTION 15 — FINAL CTA ====== -->
<section class="final" id="contact">
	<div class="final__card">
		<div class="final__bg" aria-hidden="true"></div>
		<h2>Ready to get a website that actually <em>works for your business?</em></h2>
		<p>Let&rsquo;s have a real conversation. No pressure, no sales pitch. Just a straight talk about what your business needs.</p>
		<div class="final__ctas">
			<a href="#" class="btn btn--primary btn--lg">Book Your Free Consultation <span class="arrow">&#x2192;</span></a>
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
      "name": "Website Design Services for Small Business | RunWeb",
      "description": "Affordable, SEO-optimized website design for small businesses. Built to rank, convert, and grow."
    },
    {
      "@type": "Service",
      "name": "Website Design Services for Small Business",
      "provider": {
        "@type": "Organization",
        "name": "RunWeb",
        "url": "<?php echo esc_js( home_url( '/' ) ); ?>"
      },
      "description": "Professional website design for small businesses. Includes copywriting, SEO, mobile-first design, and ongoing support.",
      "areaServed": "United Kingdom"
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
        { "@type": "Question", "name": "How long does it take to build a small business website?", "acceptedAnswer": { "@type": "Answer", "text": "2 to 4 weeks from the first call to launch. Depends on the size and how quickly you give us feedback. We agree on a timeline upfront and stick to it." } },
        { "@type": "Question", "name": "Do I need to write the content for my website?", "acceptedAnswer": { "@type": "Answer", "text": "No. We write all the copy. Headlines, page content, calls-to-action, meta descriptions. All optimised for SEO and written in plain language that speaks to your customers." } },
        { "@type": "Question", "name": "Will my website be optimised for search engines?", "acceptedAnswer": { "@type": "Answer", "text": "Yes. Every website includes on-page SEO as standard. Proper heading structures, keyword-targeted meta data, optimised images, internal links, schema markup, and content structured for both Google and AI search tools." } },
        { "@type": "Question", "name": "What platform do you build on?", "acceptedAnswer": { "@type": "Answer", "text": "We choose based on your needs. WordPress is the most common for small businesses. We recommend the right option during the discovery call." } },
        { "@type": "Question", "name": "Can I update the website myself after it goes live?", "acceptedAnswer": { "@type": "Answer", "text": "Yes. We build every site so you can make basic changes yourself. We also offer ongoing support if you would rather have us handle updates." } },
        { "@type": "Question", "name": "What if I already have a website that I want redesigned?", "acceptedAnswer": { "@type": "Answer", "text": "That is a big part of what we do. We review your current site, tell you what is working and what is not, and rebuild it properly." } },
        { "@type": "Question", "name": "How do you handle AI and voice search?", "acceptedAnswer": { "@type": "Answer", "text": "We structure your site with schema markup, FAQ blocks, and author attribution so AI tools like ChatGPT, Google AI Overviews, and Perplexity can find and cite your business." } },
        { "@type": "Question", "name": "Will my website work on phones and tablets?", "acceptedAnswer": { "@type": "Answer", "text": "Every site we build is mobile-first. We design the mobile version first, then scale up. Your site will look right and work properly on every screen size." } },
        { "@type": "Question", "name": "What happens after my website is launched?", "acceptedAnswer": { "@type": "Answer", "text": "We don't disappear. We stay available for questions, small changes, and issues. We also offer ongoing maintenance and support plans for regular updates, security patches, and performance monitoring." } },
        { "@type": "Question", "name": "Do you design websites for businesses outside the UK?", "acceptedAnswer": { "@type": "Answer", "text": "Yes. Most of our clients are UK-based, but we have built websites for businesses in other regions too. The process is the same." } }
      ]
    }
  ]
}
</script>


<?php get_footer(); ?>
