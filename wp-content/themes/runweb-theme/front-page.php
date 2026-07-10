<?php
/**
 * Template Name: Home (Front Page)
 * The main landing page template for RunWeb.
 *
 * @package RunWeb
 * @author  Shubham Kumar
 */

get_header();
?>

<!-- Speed-line backdrop -->
<div class="speed-bg" aria-hidden="true" id="speedBg">
	<svg viewBox="0 0 1440 900" preserveAspectRatio="xMidYMid slice">
		<defs>
			<linearGradient id="streak" x1="0" y1="0" x2="1" y2="0">
				<stop offset="0" stop-color="var(--primary)" stop-opacity="0"/>
				<stop offset="1" stop-color="var(--primary)" stop-opacity=".55"/>
			</linearGradient>
		</defs>
		<g id="streaks"></g>
	</svg>
</div>

<main id="top">

<!-- ====== SECTION 1 — HERO ====== -->
<section class="hero" id="hero">
	<div class="hero__pin">

		<div class="hero__headline" id="heroHead">
			<h1 class="hero__h1 solid" aria-hidden="false">
				<span class="line l1">Business should not need</span>
				<span class="line l2">multiple agencies</span>
				<span class="line l3"><em>just to grow.</em></span>
			</h1>
			<div class="hero__drift" aria-hidden="true">
				<div class="drift__row" data-vel="-1">
					<span>Business should not need</span><span class="dot">&#x25CF;</span>
					<span>Business should not need</span><span class="dot">&#x25CF;</span>
				</div>
				<div class="drift__row" data-vel="1.4">
					<span class="i">multiple agencies</span><span class="dot">&#x25CF;</span>
					<span class="i">multiple agencies</span><span class="dot">&#x25CF;</span>
					<span class="i">multiple agencies</span><span class="dot">&#x25CF;</span>
				</div>
				<div class="drift__row" data-vel="-0.8">
					<span><em>just to grow</em></span><span class="dot">&#x25CF;</span>
					<span><em>just to grow</em></span><span class="dot">&#x25CF;</span>
				</div>
			</div>
		</div>

		<div class="hero__center" id="heroCenter">
			<p class="hero__sub">
				We build your website, rank it on Google, and run the ads that keep your calendar full.<br>
				All managed by one team on a single monthly invoice, with no long-term contracts.
			</p>
			<div class="hero__ctas">
				<a href="#contact" class="btn btn--primary">Connect With Our Experts <span class="arrow">&#x2192;</span></a>
				<a href="#pricing" class="btn btn--ghost">See pricing &#x2192;</a>
			</div>
		</div>

		<div class="hero__scroll" id="heroScroll" aria-hidden="true">
			<span>scroll down</span>
			<svg viewBox="0 0 14 22" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
				<path d="M7 1 v18 M1 13 l6 6 6-6"/>
			</svg>
		</div>

		<!-- 3D Mockups -->
		<div class="hero__mock" id="heroMock" aria-hidden="true">
			<div class="mock mock--a">
				<div class="mock__chrome"><i></i><i></i><i></i><span>index.html &#x2014; ~/sites/legacy-co</span></div>
				<div class="code">
					<div class="code__gutter">
						<span>1</span><span>2</span><span>3</span><span class="err">4</span><span>5</span>
						<span>6</span><span class="err">7</span><span>8</span><span>9</span><span>10</span>
						<span>11</span><span class="err">12</span><span>13</span><span>14</span><span>15</span>
						<span>16</span><span>17</span>
					</div>
					<div class="code__body">
						<div class="ln"><span class="tag">&lt;!DOCTYPE</span> <span class="attr">html</span><span class="tag">&gt;</span></div>
						<div class="ln"><span class="tag">&lt;html</span> <span class="attr">lang</span>=<span class="str">"en"</span><span class="tag">&gt;</span></div>
						<div class="ln">&nbsp;&nbsp;<span class="tag">&lt;head&gt;</span></div>
						<div class="ln is-err">&nbsp;&nbsp;&nbsp;&nbsp;<span class="tag">&lt;titl</span><span class="tag">&gt;</span>Untitled Site<span class="tag">&lt;/title&gt;</span><span class="wavy"></span></div>
						<div class="ln">&nbsp;&nbsp;&nbsp;&nbsp;<span class="tag">&lt;link</span> <span class="attr">rel</span>=<span class="str">"stylesheet"</span></div>
						<div class="ln">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="attr">href</span>=<span class="str">"style.cs"</span><span class="tag">&gt;</span></div>
						<div class="ln is-err">&nbsp;&nbsp;<span class="tag">&lt;body&gt;</span><span class="wavy"></span></div>
						<div class="ln">&nbsp;&nbsp;&nbsp;&nbsp;<span class="tag">&lt;div</span> <span class="attr">class</span>=<span class="str">"container"</span></div>
						<div class="ln">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="kw">style</span>=<span class="str">"wdith: 100px"</span><span class="tag">&gt;</span></div>
						<div class="ln">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="tag">&lt;img</span> <span class="attr">src</span>=<span class="str">"logo.jpg"</span></div>
						<div class="ln">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="attr">onclick</span>=<span class="str">"alert('hi')"</span></div>
						<div class="ln is-err">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="attr">height</span>=<span class="str">"99999"</span><span class="tag">&gt;</span><span class="wavy"></span></div>
						<div class="ln">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="kw">&lt;script&gt;</span></div>
						<div class="ln">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="kw">var</span> x = <span class="num">undefined</span>;</div>
						<div class="ln">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;x.<span class="fn">loadData</span>();<span class="cmt cmt--red">// TypeError</span></div>
						<div class="ln">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="kw">&lt;/script&gt;</span></div>
						<div class="ln cursor">&nbsp;</div>
					</div>
				</div>
				<div class="code__status">
					<span class="dot red"></span>3 problems
					<span class="dot yel"></span>7 warnings
					<span class="mutex">unsaved</span>
				</div>
			</div>

			<div class="mock mock--b">
				<div class="mock__chrome"><i></i><i></i><i></i><span>yourbusiness.com</span></div>
				<div class="crash">
					<div class="crash__glitch" data-text="500"></div>
					<div class="crash__stack">
						<div>Uncaught TypeError:</div>
						<div>&nbsp;&nbsp;Cannot read properties</div>
						<div>&nbsp;&nbsp;of undefined</div>
						<div>&nbsp;&nbsp;(reading 'trust')</div>
						<div class="crash__file">&nbsp;at www/home.js:42:11</div>
						<div class="crash__file">&nbsp;at checkout.bundle.js:1:18347</div>
					</div>
					<div class="crash__meta">
						<span>TTFB 8.4s</span><em>&#x00B7;</em>
						<span>LCP 14s</span><em>&#x00B7;</em>
						<span>CLS 0.87</span>
					</div>
				</div>
			</div>
		</div>

		<!-- Trust marquee strip inside hero -->
		<div class="trust" id="trust">
			<span class="trust__lbl">As featured in</span>
			<div class="trust__marquee">
				<div class="trust__track" id="trustTrack">
					<?php
					$logos = [
						'yahoo-finance.svg' => 'Yahoo Finance',
						'marketwatch.svg'   => 'MarketWatch',
						'hackernoon.webp'   => 'HackerNoon',
						'wordpress.svg'     => 'WordPress',
						'cnn-news18.png'    => 'CNN News 18',
					];
					$base = get_template_directory_uri() . '/assets/logos/';
					for ( $i = 0; $i < 2; $i++ ) :
						foreach ( $logos as $file => $label ) :
							$alt = ( 0 === $i ) ? $label : '';
					?>
						<img src="<?php echo esc_url( $base . $file ); ?>" alt="<?php echo esc_attr( $alt ); ?>">
					<?php
						endforeach;
					endfor;
					?>
				</div>
			</div>
		</div>

	</div>
</section>

<!-- Trust stats bar -->
<div class="trust-bar">
	<div class="trust-bar__inner">
		<div class="trust-bar__item">
			<span class="trust-bar__star">&#x2605;&#x2605;&#x2605;&#x2605;&#x2605;</span>
			5.0 on Google
		</div>
		<span class="trust-bar__sep" aria-hidden="true">&#x00B7;</span>
		<div class="trust-bar__item">52+ businesses served since 2019</div>
		<span class="trust-bar__sep" aria-hidden="true">&#x00B7;</span>
		<div class="trust-bar__item">Featured in Yahoo Finance, MarketWatch, HackerNoon</div>
		<span class="trust-bar__sep" aria-hidden="true">&#x00B7;</span>
		<div class="trust-bar__item">Google Partner</div>
	</div>
</div>


<!-- ====== SECTION 2 — TRUSTED PARTNERS ====== -->
<section class="clients" id="partners">
	<span class="clients__lbl">Our Trusted Partners</span>
	<div class="clients__row">
		<?php
		$client_logos = [
			'investing-simple.svg'   => 'Investing Simple',
			'whiteboard-finance.svg' => 'WhiteBoard Finance',
			'canty.svg'              => 'Canty Financial Management',
			'scribner.svg'           => 'Scribner Media LLC',
		];
		$base = get_template_directory_uri() . '/assets/logos/';
		foreach ( $client_logos as $file => $label ) :
		?>
			<img src="<?php echo esc_url( $base . $file ); ?>" alt="<?php echo esc_attr( $label ); ?>">
		<?php endforeach; ?>
	</div>
</section>


<!-- ====== SECTION 3 — PROBLEM ====== -->
<section class="problem" id="problem">
	<div class="problem__inner">
		<header class="sec__head p-0">
			<h2 class="sec__title">Your Current Digital Marketing<br>Is <em>Broken.</em> Here&#x2019;s Why:</h2>
		</header>
		<div class="problem__cols">
			<article class="problem__card tilt">
				<div class="card__num">01</div>
				<h3>The Disconnect Problem</h3>
				<p>Your web developer doesn&#x2019;t talk to your SEO person. Your SEO person doesn&#x2019;t understand your ads. Result? Wasted budget and missed opportunities.</p>
			</article>
			<article class="problem__card tilt">
				<div class="card__num">02</div>
				<h3>The Accountability Gap</h3>
				<p>Multiple vendors mean nobody owns your results. Everyone points fingers when leads don&#x2019;t come. You&#x2019;re stuck managing instead of growing.</p>
			</article>
			<article class="problem__card tilt">
				<div class="card__num">03</div>
				<h3>The Lock-In Trap</h3>
				<p>Long contracts with agencies that stop caring after month 3. You&#x2019;re paying for promises, not performance.</p>
			</article>
		</div>
		<div class="problem__bridge">
			<p>There is a better way. RunWeb works with one team, one strategy, and one clear line of accountability across your website, SEO, and ads. Everything starts at $99 per month, and every plan runs month to month.</p>
			<a href="#how" class="view-full">See how it works &#x2192;</a>
		</div>
	</div>
</section>


<!-- ====== SECTION 4 — SERVICES ====== -->
<section class="services" id="services">
	<header class="sec__head">
		<div class="sec__eyebrow">Our Services</div>
		<h2 class="sec__title">All of your marketing, <em>working together</em> in one powerful solution.</h2>
		<p class="sec__sub pt-3">We manage all of it and report on the numbers that show real business growth: leads, calls, form fills, and revenue.</p>
	</header>

	<div class="services__list">

		<article class="svc-row">
			<div class="svc-row__num">01</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="9" width="36" height="26" rx="3"/><path d="M6 17h36M12 13h.01M16 13h.01M20 13h.01"/><path d="M18 41h12M24 35v6"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>Website Design</h3>
				<p>Fast-loading, mobile-first websites built around your customers and structured for search from the first page we build. No generic templates, no slow load times, no SEO added as an afterthought. Every page is designed to rank and built to turn visitors into enquiries.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Learn more &#x2192;</a>
		</article>

		<article class="svc-row">
			<div class="svc-row__num">02</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><circle cx="22" cy="22" r="13"/><path d="m32 32 10 10"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>SEO and Local SEO</h3>
				<p>Getting onto the first page of Google takes more than keywords. We handle the technical foundation, the content strategy, your Google Business Profile, and local citations so that people searching nearby find your business first, not your competitors.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Explore SEO &#x2192;</a>
		</article>

		<article class="svc-row">
			<div class="svc-row__num">03</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M6 36V12l36 12-36 12Z"/><path d="m20 24 22-12"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>Google Ads Management</h3>
				<p>Campaigns built around your business goals rather than generic ad formats. We set up, manage, and continuously refine Google Ads so your budget goes toward people who are actively searching for what you sell, and nowhere else.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Google Ads &#x2192;</a>
		</article>

		<article class="svc-row">
			<div class="svc-row__num">04</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><rect x="6" y="8" width="36" height="32" rx="4"/><circle cx="18" cy="20" r="4"/><path d="m6 36 10-10 6 6 8-10 12 14"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>Meta Ads Management</h3>
				<p>Facebook and Instagram advertising done properly means understanding your audience before spending on creative. We build the targeting, write the ads, and set up the reporting so you always know what the campaigns are returning in real business terms.</p>
			</div>
			<a href="#contact" class="svc-row__cta">Meta Ads &#x2192;</a>
		</article>

		<article class="svc-row">
			<div class="svc-row__num">05</div>
			<div class="svc-row__icon">
				<svg viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M24 4 6 12v12c0 11 8 19 18 20 10-1 18-9 18-20V12L24 4Z"/><path d="m17 24 5 5 9-10"/></svg>
			</div>
			<div class="svc-row__body">
				<h3>Ongoing Management and Reporting</h3>
				<p>Every month you receive a clear report covering leads, calls, form fills, ranking movements, and ad performance. You have one dedicated contact who knows your business, responds quickly, and does not change every quarter.</p>
			</div>
			<a href="#contact" class="svc-row__cta">View all services &#x2192;</a>
		</article>

	</div>

	<div class="services__cta-block">
		<p>Not sure which combination is right for your business? That is exactly what the free audit is for.</p>
		<a href="#contact" class="btn btn--primary btn--lg">Connect With Our Experts <span class="arrow">&#x2192;</span></a>
	</div>
</section>


<!-- ====== SECTION 5 — CASE STUDY ====== -->
<section class="casestudy" id="results">
	<div class="casestudy__inner">
		<div class="sec__eyebrow" style="margin-bottom:20px;">Client Results</div>
		<div class="casestudy__grid">
			<div class="casestudy__copy">
				<h2 class="sec__title">A website rebuild that added <em>$9,200</em> in monthly revenue.</h2>
				<a href="#contact" class="btn btn--primary" style="margin-top:32px;display:inline-flex;">Read the full case study <span class="arrow">&#x2192;</span></a>
			</div>
			<div class="casestudy__stats">
				<div class="cs-stat">
					<div class="cs-stat__num">8,900</div>
					<div class="cs-stat__label">Monthly organic visits &#x2014; up from 1,400</div>
				</div>
				<div class="cs-stat">
					<div class="cs-stat__num">47</div>
					<div class="cs-stat__label">Qualified leads per month &#x2014; up from 12</div>
				</div>
				<div class="cs-stat">
					<div class="cs-stat__num">$9,200</div>
					<div class="cs-stat__label">Monthly revenue added in the 90-day sprint</div>
				</div>
				<div class="cs-stat">
					<div class="cs-stat__num">60%</div>
					<div class="cs-stat__label">Drop in cost per booked job</div>
				</div>
			</div>
		</div>
	</div>
</section>


<!-- ====== SECTION 6 — HOW IT WORKS ====== -->
<?php get_template_part( 'template-parts/how-section', null, [
	'eyebrow'  => 'How It Works',
	'title'    => 'How we get you to leads <em>in 90 days.</em>',
	'cta_text' => 'Connect With Our Experts',
	'cta_href' => '#contact',
	'panels'   => [
		[
			'num'       => '01',
			'heading'   => 'We Review Your Marketing',
			'paragraph' => 'We audit your website, your current Google rankings, your Business Profile, and your top three competitors. You leave the call with a written summary of where the gaps are and what they are costing you. Whether or not you go ahead with us, everything in that report is yours to keep.',
			'art_html'  => '<div class="builder"><div class="builder__bar"><i></i><i></i><i></i><span>running your audit&#x2026;</span></div><div class="builder__rows"><div class="brow"><span>Website review</span><b class="go">in progress</b></div><div class="brow"><span>Google rankings</span><b>queued</b></div><div class="brow"><span>Business Profile</span><b>queued</b></div><div class="brow"><span>Competitor analysis</span><b>queued</b></div><div class="brow"><span>Written summary</span><b>queued</b></div></div></div>',
		],
		[
			'num'       => '02',
			'heading'   => 'We Build Your Strategy',
			'paragraph' => 'We put together a plan specific to your business, your location, and your goals. Not a templated document with your name on the cover. A strategy that maps your website, SEO, and advertising in the order they need to happen to produce results, with a realistic timeline attached.',
			'art_html'  => '<div class="builder"><div class="builder__bar"><i></i><i></i><i></i><span>building your strategy&#x2026;</span></div><div class="builder__rows"><div class="brow"><span>Business goals</span><b class="ok">done</b></div><div class="brow"><span>Website roadmap</span><b class="ok">done</b></div><div class="brow"><span>SEO strategy</span><b class="go">in progress</b></div><div class="brow"><span>Ad planning</span><b>queued</b></div><div class="brow"><span>Timeline &amp; milestones</span><b>queued</b></div></div></div>',
		],
		[
			'num'       => '03',
			'heading'   => 'We Execute and Report Back',
			'paragraph' => 'We handle everything. Every month you receive a report showing the numbers that reflect actual business performance: leads generated, rankings moved, ad spend and what it returned. When something is working we scale it. When something is not, we fix it and explain why.',
			'art_html'  => '<div class="dash"><div class="builder__bar"><i></i><i></i><i></i><span>your monthly report</span></div><div class="dash__row"><span>Leads generated</span><b class="up">+47 this month</b></div><div class="dash__row"><span>Ranking movements</span><b class="up">+18 keywords</b></div><div class="dash__row"><span>Ad spend return</span><b class="up">4.2x ROAS</b></div><div class="dash__row"><span>Uptime</span><b>99.98%</b></div><div class="dash__row"><span>Support response</span><b>fast</b></div></div>',
		],
	],
] ); ?>


<!-- ====== SECTION 7 — TESTIMONIALS ====== -->
<?php get_template_part( 'template-parts/testimonials', null, [ 'section_id' => 'work' ] ); ?>

<!-- Trust badges -->
<section class="badges">
	<?php
	$badges = [
		'google.png'       => 'Google Reviews',
		'facebook.png'     => 'Facebook Rating',
		'wpe-business.png' => 'WP Engine Business Partner',
		'wpe-care.png'     => 'WP Engine Care Plan',
		'semrush.png'      => 'Semrush Certified',
		'data-privacy.png' => 'Data Privacy Certified',
	];
	$badge_base = get_template_directory_uri() . '/assets/badges/';
	foreach ( $badges as $file => $label ) :
	?>
		<img src="<?php echo esc_url( $badge_base . $file ); ?>" alt="<?php echo esc_attr( $label ); ?>">
	<?php endforeach; ?>
</section>


<!-- ====== SECTION 8 — PRICING ====== -->
<section class="pricing" id="pricing">
	<header class="sec__head sec__head--center">
		<div class="sec__eyebrow">Simple, Transparent Pricing</div>
		<h2 class="sec__title">Choose the right plan <em>for your business.</em></h2>
		<p class="sec__sub m-auto pt-2">All plans run month to month. No annual contracts and you can cancel anytime.</p>
	</header>
	<div class="prices">
		<article class="price">
			<header><span class="price__tag">Speed Build</span></header>
			<div class="price__setup">$497 setup</div>
			<div class="price__num"><span class="dollar">$</span>97<span class="per">/mo</span></div>
			<div class="price__time">Build Time: 10 days</div>
			<a href="#contact" class="btn btn--ghost btn--block">Get Started</a>
		</article>
		<article class="price price--feat">
			<header><span class="price__tag">Run Build</span></header>
			<div class="price__setup">$997 setup</div>
			<div class="price__num"><span class="dollar">$</span>147<span class="per">/mo</span></div>
			<div class="price__time">Build Time: 15 days</div>
			<a href="#contact" class="btn btn--primary btn--block">Get Started</a>
		</article>
		<article class="price">
			<header><span class="price__tag">Enterprise</span></header>
			<div class="price__setup">$1,997 setup</div>
			<div class="price__num"><span class="dollar">$</span>197<span class="per">/mo</span></div>
			<div class="price__time">Build Time: 15 days</div>
			<a href="#contact" class="btn btn--ghost btn--block">Get Started</a>
		</article>
	</div>
	<p class="prices__note">All prices available in USD, INR, GBP, and AED. Payments via Razorpay.</p>
</section>


<!-- ====== SECTION 9 — ONE TEAM ====== -->
<section class="oneteam" id="oneteam">
	<div class="oneteam__inner">
		<div class="oneteam__text">
			<div class="sec__eyebrow">One Team, One Contact</div>
			<h2 class="sec__title">You will always know <em>who to call.</em></h2>
			<p>When you work with RunWeb, you are not handed off to a junior account manager, and you are never asked to repeat your story to someone new every quarter. You work with the same person who learned your business on day one, and that person stays with you for as long as you are with us.</p>
			<p>Your dedicated lead reports your results every month, walks you through the wins and the losses, and helps you decide what to focus on next. They are accountable for your numbers, and they are reachable when you need them &#x2014; which is something most agencies promise and almost none of them deliver.</p>
			<a href="#contact" class="btn btn--primary" style="margin-top:24px;display:inline-flex;">Connect with our experts <span class="arrow">&#x2192;</span></a>
		</div>
		<div class="oneteam__visual" aria-hidden="true">
			<div class="dash">
				<div class="builder__bar"><i></i><i></i><i></i><span>your account</span></div>
				<div class="dash__row"><span>Your dedicated lead</span><b class="up">online</b></div>
				<div class="dash__row"><span>Last report sent</span><b>2 days ago</b></div>
				<div class="dash__row"><span>Response time</span><b>&lt; 4 hours</b></div>
				<div class="dash__row"><span>Time with RunWeb</span><b>3 years</b></div>
				<div class="dash__row"><span>Contracts</span><b>0 lock-ins</b></div>
			</div>
		</div>
	</div>
</section>


<!-- ====== SECTION 10 — INDUSTRIES ====== -->
<section class="industries" id="industries">
	<header class="sec__head sec__head--center">
		<div class="sec__eyebrow">Who We Work With</div>
		<h2 class="sec__title">Built for the businesses that larger agencies <em>overlook.</em></h2>
		<p class="sec__sub" style="max-width:720px;margin:18px auto 0;">Enterprise agencies chase enterprise clients. RunWeb focuses on the businesses that actually need a dedicated marketing team without an enterprise price tag: local service providers, healthcare and dental practices, financial advisers, law firms, and professional services businesses that serve a specific community or region.</p>
	</header>
	<div class="ind__list">
		<article class="ind" data-parallax="0.18">
			<div class="ind__num">01</div>
			<div class="ind__copy">
				<h3>Financial Services</h3>
				<p>Compliant, professional websites and campaigns that build trust with high-value clients.</p>
			</div>
			<div class="ind__cta">Explore &#x2192;</div>
		</article>
		<article class="ind" data-parallax="0.26">
			<div class="ind__num">02</div>
			<div class="ind__copy">
				<h3>Professional Services</h3>
				<p>Law firms, consultants, and advisers who need a credible web presence that converts.</p>
			</div>
			<div class="ind__cta">Explore &#x2192;</div>
		</article>
		<article class="ind" data-parallax="0.20">
			<div class="ind__num">03</div>
			<div class="ind__copy">
				<h3>Home Services</h3>
				<p>Local tradespeople and contractors who need more calls, more bookings, more growth.</p>
			</div>
			<div class="ind__cta">Explore &#x2192;</div>
		</article>
		<article class="ind" data-parallax="0.32">
			<div class="ind__num">04</div>
			<div class="ind__copy">
				<h3>Healthcare</h3>
				<p>Dental, medical, and allied health practices that need to dominate local search results.</p>
			</div>
			<div class="ind__cta">Explore &#x2192;</div>
		</article>
		<article class="ind" data-parallax="0.24">
			<div class="ind__num">05</div>
			<div class="ind__copy">
				<h3>E-commerce</h3>
				<p>Online stores ready to grow their traffic, improve conversion rate, and scale.</p>
			</div>
			<div class="ind__cta">Explore &#x2192;</div>
		</article>
	</div>
	<div class="ind__footer">
		<p>Do not see yours listed? We have likely worked with a business in a similar position.</p>
		<a href="#contact" class="view-full">Let us take a look at yours &#x2192;</a>
	</div>
</section>


<!-- ====== SECTION 11 — FAQ ====== -->
<section class="faq" id="faq">
	<header class="sec__head">
		<h2 class="sec__title">Common <em>Questions.</em></h2>
	</header>
	<div class="faq__list">

		<details class="faq__item">
			<summary class="faq__q">How long before SEO or ads start bringing in results?</summary>
			<div class="faq__a">
				<p>Google Ads campaigns can start generating enquiries within two to four weeks of going live. SEO typically starts showing meaningful ranking movement between 60 and 90 days, with results building consistently over the months that follow as more pages gain authority. Most clients see their strongest organic growth between months four and six.</p>
			</div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">What does the free audit actually include?</summary>
			<div class="faq__a">
				<p>You will receive a written review of your website, your current Google rankings, your Business Profile, and your top three competitors in search. You will leave the call knowing exactly where your business stands online, what is holding you back, and what the specific steps are to fix it. The report is yours whether or not you go ahead with RunWeb.</p>
			</div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">Do I own the website once it is built?</summary>
			<div class="faq__a">
				<p>Yes, fully. If you ever decide to stop working with us, the website, the content, and everything built during your project belongs to you. We do not hold anything back and we do not make the handover conditional on signing a new agreement.</p>
			</div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">Am I tied into a long-term contract?</summary>
			<div class="faq__a">
				<p>No. All plans run month to month. You can cancel at any time. Most of our clients have stayed with us for years, and we think that says more about the quality of the work than any contract could.</p>
			</div>
		</details>

		<details class="faq__item">
			<summary class="faq__q">How much does it cost, and what am I paying for each month?</summary>
			<div class="faq__a">
				<p>Plans start at $99 per month. Everything in your plan is set out clearly before you start. There are no setup fees in the small print and no upsells waiting in month two. Book the free audit and we will give you a specific recommendation based on what your business actually needs.</p>
			</div>
		</details>

	</div>
</section>


<!-- ====== SECTION 12 — FINAL CTA ====== -->
<section class="final" id="contact">
	<div class="final__card">
		<div class="final__bg" aria-hidden="true"></div>
		<h2>Your customers are already searching for what you offer. The question is, <em>can they find you?</em></h2>
		<p>Book a free 30-minute audit and we&#x2019;ll walk you through exactly where your business stands online and your opportunity to grow.</p>
		<div class="final__ctas">
			<a href="#" class="btn btn--primary btn--lg">Connect Now <span class="arrow">&#x2192;</span></a>
			<a href="#pricing" class="btn btn--ghost btn--lg">View Pricing</a>
		</div>
	</div>
</section>

</main>

<?php get_footer(); ?>