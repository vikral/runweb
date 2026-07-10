<?php
/**
 * Template Part: Testimonials Slider
 *
 * Usage:
 *   get_template_part( 'template-parts/testimonials', null, [ 'section_id' => 'work' ] );
 *
 * @package RunWeb
 */

$section_id = $args['section_id'] ?? 'work';
$base       = get_template_directory_uri() . '/assets/logos/';
?>
<section class="quotes" id="<?php echo esc_attr( $section_id ); ?>">
	<header class="sec__head sec__head--center">
		<h2 class="sec__title">What Our Clients Have to <em>Say About Us.</em></h2>
	</header>

	<div class="quotes__slider">
		<div class="quotes__track">

			<article class="quote">
				<p>&#x201C;I&#x2019;ve been working with RunWeb since 2019 for web design &amp; SEO and it has been a pleasure. I have referred them to a dozen people and all of them have been very glad that I made that recommendation.&#x201D;</p>
				<footer>
					<img class="qlogo" src="<?php echo esc_url( $base . 'scribner.svg' ); ?>" alt="Scribner Media">
					<div><b>Ryan Scribner</b><i>Scribner Media LLC</i></div>
				</footer>
			</article>

			<article class="quote">
				<p>&#x201C;RunWeb&#x2019;s work is nothing but exceptional. Our site had a former web agency who was not responsive. RunWeb is extremely responsive and communicates their ideas and any issues that arise. I highly recommend them.&#x201D;</p>
				<footer>
					<img class="qlogo" src="<?php echo esc_url( $base . 'canty.svg' ); ?>" alt="Canty Financial Management">
					<div><b>Edward Canty</b><i>CFM</i></div>
				</footer>
			</article>

			<article class="quote">
				<p>&#x201C;RunWeb can whip up a pretty impressive website in record time. They were very prompt in responding and kept us in the loop on what they needed and how long things would take. Great experience all around.&#x201D;</p>
				<footer>
					<img class="qlogo" src="<?php echo esc_url( $base . 'investing-simple.svg' ); ?>" alt="Investing Simple">
					<div><b>Apple Crider</b><i>Investing Simple</i></div>
				</footer>
			</article>

		</div>

		<div class="quotes__controls">
			<button class="quotes__prev" aria-label="Previous testimonial">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
			</button>
			<div class="quotes__dots" role="tablist" aria-label="Testimonial slides"></div>
			<button class="quotes__next" aria-label="Next testimonial">
				<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
			</button>
		</div>
	</div>

	<div class="quotes__cta">
		<a href="/client-reviews/" class="view-full">See All Reviews &#x2192;</a>
	</div>
</section>
