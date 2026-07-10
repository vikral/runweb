<?php
/**
 * Template Name: PPC Services Page
 *
 * URL slug:     /ppc
 * Usage:        Create a WordPress Page → set Template to "PPC Services Page"
 * Stylesheet:   assets/css/ppc.css  (auto-loaded by functions.php)
 *
 * @package RunWeb
 */

add_filter( 'document_title_parts', function ( $parts ) {
	$parts['title'] = 'PPC Services | Pay-Per-Click Advertising for Small Business | RunWeb';
	unset( $parts['tagline'] );
	return $parts;
} );

add_action( 'wp_head', function () {
	echo '<meta name="description" content="PPC advertising for small businesses. Google Ads and Meta Ads managed by the people who actually build and run the campaigns. Book a free consultation.">' . "\n";
	echo '<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">' . "\n";
}, 1 );

get_header();
?>

<main id="top" class="ppc-page">

<!-- ====== SECTION 1 — HERO ====== -->
<section class="ppc-hero" id="hero">
	<div class="ppc-hero__inner">

		<div class="ppc-hero__content">
			<nav class="ppc-breadcrumb" aria-label="Breadcrumb">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a>
				<span class="ppc-sep" aria-hidden="true">›</span>
				<a href="<?php echo esc_url( home_url( '/services' ) ); ?>">Services</a>
				<span class="ppc-sep" aria-hidden="true">›</span>
				<span>PPC</span>
			</nav>

			<h1 class="ppc-hero__h1">
				PPC Advertising That Puts Your Business in Front of <em>People Ready to Buy</em>
			</h1>
			<p class="ppc-hero__sub">
				SEO builds your visibility over time. PPC puts you in front of the right people today. Whether that&rsquo;s someone searching Google for what you sell or someone on Facebook who fits your ideal customer profile, paid advertising gets your business in front of them first. 6+ years of hands-on paid advertising experience with 50+ businesses served across our portfolio.
			</p>
			<div class="ppc-hero__meta">
				<span>6+ years of experience</span>
				<span class="ppc-hero__meta-dot" aria-hidden="true">·</span>
				<span>50+ businesses served</span>
			</div>
			<div class="ppc-hero__ctas">
				<a href="#contact" class="btn btn--primary">Book a Free PPC Consultation <span class="arrow">&#x2192;</span></a>
				<a href="#services" class="btn btn--ghost">View Our Services &#x2192;</a>
			</div>
		</div>

		<!-- Campaign Performance Widget -->
		<div class="ppc-widget" aria-hidden="true">
			<div class="ppc-widget__bar">
				<div class="ppc-widget__dots"><i></i><i></i><i></i></div>
				<span class="ppc-widget__title">Google Ads &mdash; Campaign Manager</span>
			</div>
			<div class="ppc-widget__body">
				<div class="ppc-widget__period">Last 30 days</div>
				<div class="ppc-widget__metrics">
					<div class="ppc-widget__metric">
						<span class="ppc-widget__metric-val">&pound;842</span>
						<span class="ppc-widget__metric-lbl">Spend</span>
					</div>
					<div class="ppc-widget__metric">
						<span class="ppc-widget__metric-val">1,204</span>
						<span class="ppc-widget__metric-lbl">Clicks</span>
					</div>
					<div class="ppc-widget__metric ppc-widget__metric--green">
						<span class="ppc-widget__metric-val">47</span>
						<span class="ppc-widget__metric-lbl">Conversions</span>
					</div>
					<div class="ppc-widget__metric ppc-widget__metric--green">
						<span class="ppc-widget__metric-val">&pound;17.91</span>
						<span class="ppc-widget__metric-lbl">Cost / Lead</span>
					</div>
				</div>
				<div class="ppc-widget__campaigns">
					<div class="ppc-widget__row">
						<span>Brand Search</span>
						<div class="ppc-widget__track"><div class="ppc-widget__fill" style="width:85%"></div></div>
						<strong>22</strong>
						<b class="ok">active</b>
					</div>
					<div class="ppc-widget__row">
						<span>Service Keywords</span>
						<div class="ppc-widget__track"><div class="ppc-widget__fill" style="width:65%"></div></div>
						<strong>19</strong>
						<b class="ok">active</b>
					</div>
					<div class="ppc-widget__row">
						<span>Competitor Terms</span>
						<div class="ppc-widget__track"><div class="ppc-widget__fill ppc-widget__fill--yellow" style="width:30%"></div></div>
						<strong>6</strong>
						<b class="go">optimising</b>
					</div>
				</div>
			</div>
			<div class="ppc-widget__note">Every click tracked &middot; Every pound accounted for &#x2192;</div>
		</div>

	</div>

	<!-- Client logos strip -->
	<div class="ppc-hero__clients">
		<span class="ppc-hero__clients-lbl">Our Clients</span>
		<div class="ppc-hero__clients-row">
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
<section class="ppc-problem" id="problem">
	<div class="ppc-problem__inner">
		<h2 class="ppc-problem__title">Most Small Businesses Are Paying for Clicks That Were <em>Never Going to Convert</em></h2>
		<p class="ppc-problem__sub">Here is what we hear from business owners who have run paid ads before:</p>
		<div class="ppc-quotes-grid">
			<div class="ppc-quote-card">&#x201C;I spent $2,000 in the first month and had nothing to show for it. The agency said I needed to wait longer.&#x201D;</div>
			<div class="ppc-quote-card">&#x201C;I could see the clicks going up. The enquiries never followed. Nobody could explain why.&#x201D;</div>
			<div class="ppc-quote-card">&#x201C;They kept sending reports full of impressions and click-through rates. Nobody once mentioned whether I was actually making money.&#x201D;</div>
			<div class="ppc-quote-card">&#x201C;I handed it to a freelancer. Three months later I realised the campaigns had been running on default settings the whole time.&#x201D;</div>
		</div>
		<div class="ppc-problem__bridge">
			PPC is the fastest way to generate leads for a small business. It is also one of the fastest ways to burn a budget when campaigns are built without intent or managed without discipline. Bad PPC costs you money every day the campaigns are live. Good PPC pays for itself.
		</div>
	</div>
</section>


<!-- ====== SECTION 3 — WHAT WE DO ====== -->
<section class="ppc-platforms" id="services">
	<div class="ppc-platforms__inner">
		<header class="sec__head sec__head--left">
			<div class="sec__eyebrow">What&#x2019;s Included</div>
			<h2 class="sec__title">Paid Advertising Built to Generate <em>Enquiries, Not Just Traffic</em></h2>
			<p class="sec__sub pt-3">We manage paid advertising across the two platforms that produce the most consistent results for small businesses. Each is run as a separate, purpose-built campaign, not a copy of the other with different placements.</p>
		</header>
		<div class="ppc-platforms__cards">

			<div class="ppc-platform__card">
				<div class="ppc-platform__icon">
					<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M43.6 20H24v8.4h11.3C33.8 32.8 29.5 36 24 36c-6.6 0-12-5.4-12-12s5.4-12 12-12c3.1 0 5.9 1.2 8 3.1l6-6C34.5 6.2 29.5 4 24 4 12.9 4 4 12.9 4 24s8.9 20 20 20c11 0 20-8 20-20 0-1.3-.1-2.7-.4-4z" fill="currentColor" opacity=".18"/><path d="M6.3 14.7L13.5 20c1.9-4.2 6.1-7 11-7 3.1 0 5.9 1.2 8 3.1l6-6C34.5 6.2 29.5 4 24 4 16.3 4 9.7 8.4 6.3 14.7z" fill="currentColor" opacity=".5"/><path d="M24 44c5.4 0 10.3-2 14-5.2l-6.5-5.5c-2 1.4-4.7 2.2-7.5 2.2-5.4 0-9.8-3.1-11.4-7.5L6.2 33.6C9.5 39.5 16.2 44 24 44z" fill="currentColor" opacity=".7"/><path d="M43.6 20H24v8.4h11.3C34.1 31 31.3 33.2 28 34.3l6.5 5.5C38.6 36.6 43.8 31 43.8 24c0-1.3-.1-2.7-.4-4h.2z" fill="currentColor"/></svg>
				</div>
				<div class="ppc-platform__body">
					<h3>Google Ads Management</h3>
					<p>Search campaigns that put your business at the top of Google when someone types in exactly what you offer. Keyword research, ad copy, bidding strategy, and conversion tracking all handled properly. Built for enquiries, not impressions.</p>
				</div>
				<a href="#contact" class="ppc-platform__cta">Get started &#x2192;</a>
			</div>

			<div class="ppc-platform__card">
				<div class="ppc-platform__icon ppc-platform__icon--meta">
					<svg viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M8 16c0-4.4 3.1-8 8-8 2.5 0 4.7 1.4 6.6 3.6L24 13l1.4-1.4C27.3 9.4 29.5 8 32 8c4.9 0 8 3.6 8 8 0 2.8-1.1 5.5-3.2 8.5L24 40 11.2 24.5C9.1 21.5 8 18.8 8 16z" fill="currentColor" opacity=".22"/><path d="M24 40L11.2 24.5C9.1 21.5 8 18.8 8 16c0-4.4 3.1-8 8-8 2.5 0 4.7 1.4 6.6 3.6L24 13" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/><path d="M24 40l12.8-15.5C38.9 21.5 40 18.8 40 16c0-4.4-3.1-8-8-8-2.5 0-4.7 1.4-6.6 3.6L24 13" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
				</div>
				<div class="ppc-platform__body">
					<h3>Meta Ads Management</h3>
					<p>Facebook and Instagram campaigns that reach the people most likely to become your customers, based on who they are and how they behave, not just what they search for. Cold audiences, retargeting, and lead generation built and managed for small business budgets.</p>
				</div>
				<a href="#contact" class="ppc-platform__cta">Get started &#x2192;</a>
			</div>

		</div>
		<div class="services__cta-block">
			<p>Not sure which platform is right for you? We&rsquo;ll tell you before you spend anything.</p>
			<a href="#contact" class="btn btn--primary btn--lg">Book a Free PPC Consultation <span class="arrow">&#x2192;</span></a>
		</div>
	</div>
</section>


<!-- ====== SECTION 4 — WHO THIS IS FOR ====== -->
<section class="ppc-for" id="who">
	<div class="ppc-for__inner">
		<div>
			<span class="ppc-for__eyebrow">Who This Is For</span>
			<h2 class="ppc-for__title">For Businesses That Need Enquiries Coming In <em>While Their SEO Builds</em></h2>
			<p class="ppc-for__desc">We work with small business owners who want immediate, measurable results from their advertising spend and have been through at least one experience of paying an agency without understanding what they got for it.</p>
			<a href="#contact" class="btn btn--ghost ppc-for__cta">Talk to Us About Your Budget &#x2192;</a>
		</div>
		<div>
			<p class="ppc-for__list-label">PPC works particularly well for:</p>
			<ul class="ppc-for__list">
				<li>Financial advisory and wealth management firms</li>
				<li>Financial planning practices</li>
				<li>Car wash and car rental businesses</li>
				<li>E-commerce businesses</li>
				<li>Local trades and home service providers</li>
				<li>Professional consultancies and coaches</li>
				<li>Health and wellness practitioners</li>
				<li>Retail and hospitality businesses</li>
			</ul>
			<p class="ppc-for__note">If you&rsquo;re spending money on ads and aren&rsquo;t certain whether they&rsquo;re working, that&rsquo;s a problem we fix before we spend another dollar of your budget.</p>
		</div>
	</div>
</section>


<!-- ====== SECTION 5 — HOW IT WORKS ====== -->
<?php get_template_part( 'template-parts/how-section', null, [
	'eyebrow'  => 'The Process',
	'title'    => 'How We Set Up and Manage <em>Your PPC Campaigns</em>',
	'cta_text' => 'Book a Free PPC Consultation',
	'cta_href' => '#contact',
	'panels'   => [
		[
			'num'       => '01',
			'heading'   => 'Account and Audit Review',
			'paragraph' => 'If you have run ads before, we go through your account history first. What was spent, what it produced, what was set up wrong. If it is your first campaign, we start from a clean foundation.',
			'art_html'  => '<div class="builder"><div class="builder__bar"><i></i><i></i><i></i><span>reviewing your account&#x2026;</span></div><div class="builder__rows"><div class="brow"><span>Account history</span><b class="go">in progress</b></div><div class="brow"><span>Spend breakdown</span><b>queued</b></div><div class="brow"><span>Campaign structure</span><b>queued</b></div><div class="brow"><span>Conversion setup</span><b>queued</b></div><div class="brow"><span>Audit summary</span><b>queued</b></div></div></div>',
		],
		[
			'num'       => '02',
			'heading'   => 'Research and Strategy',
			'paragraph' => 'Keyword research for Google. Audience research for Meta. Budget allocation, bidding strategy, and campaign structure mapped before a single ad goes live.',
			'art_html'  => '<div class="builder"><div class="builder__bar"><i></i><i></i><i></i><span>building your strategy&#x2026;</span></div><div class="builder__rows"><div class="brow"><span>Keyword research</span><b class="ok">done</b></div><div class="brow"><span>Audience mapping</span><b class="go">in progress</b></div><div class="brow"><span>Budget allocation</span><b>queued</b></div><div class="brow"><span>Bid strategy</span><b>queued</b></div><div class="brow"><span>Campaign structure</span><b>queued</b></div></div></div>',
		],
		[
			'num'       => '03',
			'heading'   => 'Campaign Build',
			'paragraph' => 'Ad copy, targeting, extensions, negative keywords, conversion tracking, and landing page review. Every element built with one goal: enquiries from people ready to act.',
			'art_html'  => '<div class="builder"><div class="builder__bar"><i></i><i></i><i></i><span>building your campaigns&#x2026;</span></div><div class="builder__rows"><div class="brow"><span>Ad copy</span><b class="ok">done</b></div><div class="brow"><span>Targeting setup</span><b class="ok">done</b></div><div class="brow"><span>Negative keywords</span><b class="go">in progress</b></div><div class="brow"><span>Conversion tracking</span><b>queued</b></div><div class="brow"><span>Landing page review</span><b>queued</b></div></div></div>',
		],
		[
			'num'       => '04',
			'heading'   => 'Launch and First-Week Review',
			'paragraph' => 'Close monitoring in the first days after launch. Early data tells us what is working and what needs adjusting before a significant budget is spent.',
			'art_html'  => '<div class="builder"><div class="builder__bar"><i></i><i></i><i></i><span>monitoring your launch&#x2026;</span></div><div class="builder__rows"><div class="brow"><span>Go live</span><b class="ok">done</b></div><div class="brow"><span>First-day check</span><b class="ok">done</b></div><div class="brow"><span>Early performance</span><b class="go">in progress</b></div><div class="brow"><span>Quick adjustments</span><b>queued</b></div><div class="brow"><span>Week-one report</span><b>queued</b></div></div></div>',
		],
		[
			'num'       => '05',
			'heading'   => 'Ongoing Optimisation',
			'paragraph' => 'Weekly checks. Bid adjustments, negative keywords, audience refinements, and ad copy testing. Campaigns don&rsquo;t manage themselves.',
			'art_html'  => '<div class="dash"><div class="builder__bar"><i></i><i></i><i></i><span>weekly optimisation</span></div><div class="dash__row"><span>Bid adjustments</span><b class="up">updated</b></div><div class="dash__row"><span>Negative keywords</span><b class="up">+14 added</b></div><div class="dash__row"><span>Ad copy test</span><b class="up">running</b></div><div class="dash__row"><span>Cost / lead</span><b class="up">&#x2193; 23%</b></div></div>',
		],
		[
			'num'       => '06',
			'heading'   => 'Monthly Reporting',
			'paragraph' => 'Spend, clicks, conversions, cost per lead. Reported plainly each month with a clear picture of what the budget produced and what is next.',
			'art_html'  => '<div class="dash"><div class="builder__bar"><i></i><i></i><i></i><span>monthly report &mdash; June</span></div><div class="dash__row"><span>Spend</span><b>&pound;842</b></div><div class="dash__row"><span>Conversions</span><b class="up">47 leads</b></div><div class="dash__row"><span>Cost / lead</span><b class="up">&pound;17.91</b></div><div class="dash__row"><span>vs last month</span><b class="up">&#x2193; 26% cheaper</b></div></div>',
		],
	],
] ); ?>


<!-- ====== SECTION 6 — WHY RUNWEB ====== -->
<section class="ppc-why-wrap" id="why">
	<div class="ppc-why__inner">
		<div>
			<span class="ppc-why__eyebrow">Why RunWeb</span>
			<h2 class="ppc-why__title">Why Small Businesses Trust RunWeb to Manage Their <em>Paid Advertising</em></h2>
			<a href="#contact" class="btn btn--primary" style="display:inline-flex;">Talk to Us About Your PPC <span class="arrow">&#x2192;</span></a>
		</div>
		<div class="ppc-why__grid">

			<div class="ppc-why__item">
				<div class="ppc-why__icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 13.5 19.79 19.79 0 0 1 1.61 5 2 2 0 0 1 3.6 3h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 10.09a16 16 0 0 0 6 6l.92-.92a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 17.41v-.49Z"/></svg>
				</div>
				<div>
					<strong>Direct Contact With the Person Running Campaigns</strong>
					<p>No account managers, no handoffs. You deal directly with the person who built your campaigns and makes the decisions on them.</p>
				</div>
			</div>

			<div class="ppc-why__item">
				<div class="ppc-why__icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
				</div>
				<div>
					<strong>We Track What Your Business Cares About</strong>
					<p>Enquiries, calls, and form submissions. Not impressions or click-through rates that sound impressive but tell you nothing about whether you are making money.</p>
				</div>
			</div>

			<div class="ppc-why__item">
				<div class="ppc-why__icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
				</div>
				<div>
					<strong>We Tell You the Truth About Budget</strong>
					<p>If your budget is not large enough to be competitive in your market, we tell you upfront. We do not take your money and hope for the best.</p>
				</div>
			</div>

			<div class="ppc-why__item">
				<div class="ppc-why__icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
				</div>
				<div>
					<strong>No Long Contracts</strong>
					<p>Rolling monthly agreements. No minimum term, no exit fees. We keep clients by producing results they can see in their inbox, not by trapping them in a contract.</p>
				</div>
			</div>

			<div class="ppc-why__item">
				<div class="ppc-why__icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
				</div>
				<div>
					<strong>Reports You Will Actually Read</strong>
					<p>A short, plain-language monthly report covering spend, conversions, cost per lead, and what we are testing next. No dense PDFs.</p>
				</div>
			</div>

			<div class="ppc-why__item">
				<div class="ppc-why__icon">
					<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
				</div>
				<div>
					<strong>Same-Day Replies, Every Time</strong>
					<p>You can reach us when something needs attention and we get back to you the same day. Campaigns are live and spending your money. We treat them that way.</p>
				</div>
			</div>

		</div>
	</div>
</section>


<!-- ====== SECTION 7 — THE RUNWEB DIFFERENCE ====== -->
<section class="ppc-compare" id="compare">
	<div class="ppc-compare__inner">
		<span class="ppc-compare__eyebrow">The RunWeb Difference</span>
		<h2 class="ppc-compare__title">Most PPC agencies sell the same retainer. <em>Here&rsquo;s where we don&rsquo;t.</em></h2>
		<div class="ppc-table-wrap">
			<table class="ppc-table">
				<thead>
					<tr>
						<th></th>
						<th>Many PPC Agencies</th>
						<th class="ppc-table__rw">RunWeb</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td>Who manages your account</td>
						<td>Junior account manager</td>
						<td class="ppc-table__rw"><strong>Person who built the campaigns</strong></td>
					</tr>
					<tr>
						<td>Response time</td>
						<td>2 to 5 business days</td>
						<td class="ppc-table__rw"><strong>Same-day</strong></td>
					</tr>
					<tr>
						<td>What they optimise for</td>
						<td>Clicks and impressions</td>
						<td class="ppc-table__rw"><strong>Enquiries, calls, and leads</strong></td>
					</tr>
					<tr>
						<td>Keyword research</td>
						<td>Often templated from similar clients</td>
						<td class="ppc-table__rw"><strong>Built around your specific business, market, and budget</strong></td>
					</tr>
					<tr>
						<td>Reporting</td>
						<td>Dense PDF full of platform metrics</td>
						<td class="ppc-table__rw"><strong>One page, plain language, cost per lead</strong></td>
					</tr>
					<tr>
						<td>Budget transparency</td>
						<td>Spend reported, performance buried</td>
						<td class="ppc-table__rw"><strong>Spend and results reported together</strong></td>
					</tr>
					<tr>
						<td>Contract</td>
						<td>6 to 12 month lock-in</td>
						<td class="ppc-table__rw"><strong>Rolling monthly, leave any time</strong></td>
					</tr>
					<tr>
						<td>Landing pages</td>
						<td>Often your problem to sort out</td>
						<td class="ppc-table__rw"><strong>Reviewed and flagged as part of setup</strong></td>
					</tr>
					<tr>
						<td>Campaign structure</td>
						<td>One campaign, broad targeting</td>
						<td class="ppc-table__rw"><strong>Split by intent, audience, and goal</strong></td>
					</tr>
				</tbody>
			</table>
		</div>
		<div style="text-align:center;">
			<a href="#contact" class="btn btn--primary btn--lg">Talk to Us About Your PPC <span class="arrow">&#x2192;</span></a>
		</div>
	</div>
</section>


<!-- ====== SECTION 8 — AS SEEN IN ====== -->
<section class="ppc-featured" id="featured">
	<div class="ppc-featured__inner">
		<span class="ppc-featured__lbl">As Seen In</span>
		<div class="ppc-featured__row">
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
<section class="ppc-pricing-cta" id="pricing">
	<div class="ppc-pricing-cta__inner">
		<span class="ppc-pricing-cta__eyebrow">What&#x2019;s Included</span>
		<h2 class="ppc-pricing-cta__title">Everything That Comes With Our <em>PPC Management Service</em></h2>
		<p class="ppc-pricing-cta__sub">From account setup and keyword research to ongoing optimisation and monthly reporting, we handle every part of the process. View our PPC packages to see how deliverables break down by tier and platform. Plans start from $99/month.</p>
		<a href="<?php echo esc_url( home_url( '/#pricing' ) ); ?>" class="btn btn--primary btn--lg">View PPC Packages <span class="arrow">&#x2192;</span></a>
	</div>
</section>


<!-- ====== SECTION 11 — STARTING FRESH OR STARTING OVER ====== -->
<section class="ppc-start" id="start">
	<div class="ppc-start__inner">
		<h2 class="ppc-start__title">New Campaign or Failing Campaign. <em>We Start From Where You Are.</em></h2>
		<div class="ppc-start__cards">
			<div class="ppc-start__card">
				<div class="ppc-start__pill">Never Run Paid Ads Before?</div>
				<h3>Start From Scratch</h3>
				<p>We set everything up from scratch. Strategy, build, conversion tracking, and launch. You start with a proper foundation rather than discovering six months in that nothing was configured correctly.</p>
				<a href="#contact" class="btn btn--primary" style="align-self:flex-start;">Get Started <span class="arrow">&#x2192;</span></a>
			</div>
			<div class="ppc-start__card ppc-start__card--dark">
				<div class="ppc-start__pill ppc-start__pill--light">Tried Paid Ads and Wasted the Budget?</div>
				<h3>Campaign Rebuild</h3>
				<p>We audit the existing campaigns, show you exactly where the spend is going wrong, and rebuild them around what your business actually needs to produce.</p>
				<a href="#contact" class="btn btn--primary" style="align-self:flex-start;background:#fff;color:var(--ink);">Request a Free Campaign Audit <span class="arrow">&#x2192;</span></a>
			</div>
		</div>
	</div>
</section>


<!-- ====== SECTION 12 — OTHER SERVICES ====== -->
<section class="industries" id="related">
	<header class="sec__head sec__head--center">
		<div class="sec__eyebrow">Related Services</div>
		<h2 class="sec__title">Other Services That Work <em>Alongside PPC</em></h2>
	</header>
	<div class="ind__list">
		<article class="ind">
			<div class="ind__num">01</div>
			<div class="ind__copy">
				<h3>Search Engine Optimisation</h3>
				<p>PPC delivers leads while your organic rankings build. SEO delivers leads without a per-click cost once those rankings are established. Most businesses benefit from both running at the same time.</p>
			</div>
			<a href="<?php echo esc_url( home_url( '/seo-services' ) ); ?>" class="ind__cta">Learn more &#x2192;</a>
		</article>
		<article class="ind">
			<div class="ind__num">02</div>
			<div class="ind__copy">
				<h3>Custom Website Design</h3>
				<p>PPC only works as well as the page it sends traffic to. If your landing page is not built to convert, every click is wasted money. We build pages that close.</p>
			</div>
			<a href="<?php echo esc_url( home_url( '/website-design-services-for-small-business' ) ); ?>" class="ind__cta">Learn more &#x2192;</a>
		</article>
		<article class="ind">
			<div class="ind__num">03</div>
			<div class="ind__copy">
				<h3>Google Business Profile</h3>
				<p>Show up in Google Maps and local search before your paid campaigns even need to carry the load. We set up and manage your profile properly.</p>
			</div>
			<div class="ind__cta">Learn more &#x2192;</div>
		</article>
		<article class="ind">
			<div class="ind__num">04</div>
			<div class="ind__copy">
				<h3>Website Maintenance</h3>
				<p>Paid traffic to a slow, broken, or outdated site is money thrown away. We keep your site fast, secure, and working properly so your ad spend is not undermined by technical problems.</p>
			</div>
			<div class="ind__cta">Learn more &#x2192;</div>
		</article>
	</div>
</section>


<!-- ====== SECTION 13 — FAQ ====== -->
<section class="faq" id="faq">
	<header class="sec__head">
		<h2 class="sec__title">Common Questions About Our <em>PPC Services</em></h2>
	</header>
	<div class="faq__list">

		<details class="faq__item">
			<summary class="faq__q">How quickly will I see results from PPC?</summary>
			<div class="faq__a"><p>Google Ads can generate enquiries within days of going live if the campaigns are set up correctly. Meta Ads typically take two to three weeks to exit the learning phase and produce consistent results. Unlike SEO, PPC does not require months of compounding before it produces results.</p></div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">How much should I budget for PPC?</summary>
			<div class="faq__a"><p>The right budget depends on your market, your location, and the cost of clicks in your industry. We tell you what is realistic for your goals before we start. We do not take on campaigns where the budget is too small to be competitive.</p></div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">Do you manage Google Ads and Meta Ads together?</summary>
			<div class="faq__a"><p>Yes. We manage both platforms. We can start with one and add the other, or run both from the beginning depending on your goals and budget.</p></div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">What is the difference between Google Ads and Meta Ads?</summary>
			<div class="faq__a"><p>Google Ads appear in Google search results, targeting people actively searching for what you offer. Meta Ads appear on Facebook and Instagram, targeting people based on who they are, their interests, and their behaviour. Both can produce leads. The right choice depends on how your customers make purchasing decisions.</p></div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">What happens if the campaigns are not generating leads?</summary>
			<div class="faq__a"><p>We identify the problem and fix it. If the issue is ad copy, we change it. If it is targeting, we adjust it. If it is the landing page, we flag it. We do not keep spending your budget on campaigns that are not working and report on impressions instead.</p></div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">Do I need a new website before running PPC?</summary>
			<div class="faq__a"><p>Not always. But the page your ads send traffic to needs to be clear, fast, and built to convert. If your current site has problems that would undermine your campaigns, we tell you that before you spend anything.</p></div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">Will you write the ad copy?</summary>
			<div class="faq__a"><p>Yes. Ad headlines, descriptions, and any copy on dedicated landing pages. Written for the specific intent of the person clicking the ad, not copied from your homepage.</p></div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">Can you take over campaigns that are already running?</summary>
			<div class="faq__a"><p>Yes. We review the existing account, identify what is working and what is not, and take over management from wherever things currently stand.</p></div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">What does your monthly reporting cover?</summary>
			<div class="faq__a"><p>Spend, clicks, conversions, cost per lead, and what we completed and are working on next. Reported in plain language, not a 40-page PDF of platform metrics.</p></div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">Is there a minimum contract?</summary>
			<div class="faq__a"><p>No. Rolling monthly agreements with no minimum term and no exit fees. We keep clients by producing results, not by locking them in.</p></div>
		</details>

	</div>
</section>


<!-- SECTION 14: LATEST BLOG POSTS — added once publishing begins -->


<!-- ====== SECTION 15 — FINAL CTA ====== -->
<section class="final" id="contact">
	<div class="final__card">
		<div class="final__bg" aria-hidden="true"></div>
		<h2>Every day your competitors are running ads. Every click they get <em>is one you don&rsquo;t.</em></h2>
		<p>Tell us about your business and we&rsquo;ll show you where paid advertising fits, what it would cost to run campaigns properly, and what a realistic cost per lead looks like for your market.</p>
		<div class="final__ctas">
			<a href="#" class="btn btn--primary btn--lg">Book Your Free PPC Consultation <span class="arrow">&#x2192;</span></a>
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
      "name": "PPC Services | Pay-Per-Click Advertising for Small Business | RunWeb",
      "description": "PPC advertising for small businesses. Google Ads and Meta Ads managed by the people who actually build and run the campaigns."
    },
    {
      "@type": "Service",
      "name": "PPC Advertising Services for Small Business",
      "provider": {
        "@type": "Organization",
        "name": "RunWeb",
        "url": "<?php echo esc_js( home_url( '/' ) ); ?>"
      },
      "description": "Pay-per-click advertising management for small businesses. Google Ads and Meta Ads built and managed for enquiries, not impressions.",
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
        { "@type": "Question", "name": "How quickly will I see results from PPC?", "acceptedAnswer": { "@type": "Answer", "text": "Google Ads can generate enquiries within days of going live if the campaigns are set up correctly. Meta Ads typically take two to three weeks to exit the learning phase and produce consistent results." } },
        { "@type": "Question", "name": "How much should I budget for PPC?", "acceptedAnswer": { "@type": "Answer", "text": "The right budget depends on your market, your location, and the cost of clicks in your industry. We tell you what is realistic for your goals before we start." } },
        { "@type": "Question", "name": "Do you manage Google Ads and Meta Ads together?", "acceptedAnswer": { "@type": "Answer", "text": "Yes. We manage both platforms. We can start with one and add the other, or run both from the beginning depending on your goals and budget." } },
        { "@type": "Question", "name": "What is the difference between Google Ads and Meta Ads?", "acceptedAnswer": { "@type": "Answer", "text": "Google Ads appear in Google search results, targeting people actively searching for what you offer. Meta Ads appear on Facebook and Instagram, targeting people based on who they are, their interests, and their behaviour." } },
        { "@type": "Question", "name": "What happens if the campaigns are not generating leads?", "acceptedAnswer": { "@type": "Answer", "text": "We identify the problem and fix it. If the issue is ad copy, we change it. If it is targeting, we adjust it. If it is the landing page, we flag it." } },
        { "@type": "Question", "name": "Do I need a new website before running PPC?", "acceptedAnswer": { "@type": "Answer", "text": "Not always. But the page your ads send traffic to needs to be clear, fast, and built to convert. If your current site has problems that would undermine your campaigns, we tell you that before you spend anything." } },
        { "@type": "Question", "name": "Will you write the ad copy?", "acceptedAnswer": { "@type": "Answer", "text": "Yes. Ad headlines, descriptions, and any copy on dedicated landing pages. Written for the specific intent of the person clicking the ad, not copied from your homepage." } },
        { "@type": "Question", "name": "Can you take over campaigns that are already running?", "acceptedAnswer": { "@type": "Answer", "text": "Yes. We review the existing account, identify what is working and what is not, and take over management from wherever things currently stand." } },
        { "@type": "Question", "name": "What does your monthly reporting cover?", "acceptedAnswer": { "@type": "Answer", "text": "Spend, clicks, conversions, cost per lead, and what we completed and are working on next. Reported in plain language, not a 40-page PDF of platform metrics." } },
        { "@type": "Question", "name": "Is there a minimum contract?", "acceptedAnswer": { "@type": "Answer", "text": "No. Rolling monthly agreements with no minimum term and no exit fees. We keep clients by producing results, not by locking them in." } }
      ]
    }
  ]
}
</script>


<?php get_footer(); ?>
