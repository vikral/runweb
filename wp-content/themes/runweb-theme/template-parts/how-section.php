<?php
/**
 * Template Part: How It Works
 *
 * Self-contained: includes its own CSS and JS so the section works
 * identically on every page, independent of app.js state.
 *
 * @param string $args['eyebrow']   Small label above the title
 * @param string $args['title']     Section heading — <em> allowed
 * @param array  $args['panels']    Each: ['num', 'heading', 'paragraph', 'art_html']
 * @param string $args['cta_text']  Button label
 * @param string $args['cta_href']  Button href
 */

$eyebrow  = $args['eyebrow']  ?? 'How It Works';
$title    = $args['title']    ?? 'How we get you to leads <em>in 90 days.</em>';
$panels   = $args['panels']   ?? [];
$cta_text = $args['cta_text'] ?? 'Connect With Our Experts';
$cta_href = $args['cta_href'] ?? '#contact';
?>

<style>
/* ---- How It Works (template part — same as homepage) ---- */
.how {
  background: var(--paper-warm);
  color: var(--ink);
  padding: 50px 0;
  border-top: 1px solid var(--line);
  border-bottom: 1px solid var(--line);
}
.how__rail { min-height: 280vh; position: relative; }
.how__sticky {
  position: sticky; top: 0;
  height: 100vh;
  display: grid;
  grid-template-rows: auto 1fr;
  max-width: var(--max);
  margin: 0 auto;
  padding: 90px var(--pad-x) 60px;
  gap: 50px;
}
.how__head .sec__title { color: var(--ink); }
.how__head em { color: var(--primary); }
.how__progress {
  margin-top: 28px; height: 3px;
  background: rgba(11,4,24,.08);
  border-radius: 3px; overflow: hidden;
}
.how__bar {
  height: 100%; width: 0;
  background: linear-gradient(90deg, var(--primary-soft), var(--primary));
  border-radius: 2px;
  transition: width .3s ease;
}
.how__stage { position: relative; }
.how__panel {
  position: absolute; inset: 0;
  display: grid; grid-template-columns: 1fr 1.1fr;
  gap: 60px; align-items: center;
  opacity: 0; transform: translateY(40px);
  transition: opacity .5s ease, transform .5s cubic-bezier(.2,.8,.2,1);
  pointer-events: none;
}
.how__panel.is-active { opacity: 1; transform: translateY(0); pointer-events: auto; }
.how__num {
  position: absolute; top: -120px; right: 0;
  font-family: var(--sans); font-weight: 900;
  font-size: clamp(120px, 18vw, 260px); line-height: 1;
  color: transparent;
  -webkit-text-stroke: 1.5px rgba(11,4,24,.08);
  letter-spacing: -.04em; pointer-events: none;
}
.how__copy h3 {
  font-family: var(--sans); font-weight: 700;
  font-size: clamp(32px, 3.5vw, 48px);
  letter-spacing: -.02em; margin: 0 0 16px;
}
.how__copy p {
  font-size: clamp(15px, 1.1vw, 17px);
  line-height: 1.65; color: var(--muted);
  max-width: 460px; margin: 0;
}
.how__art {
  position: relative; background: #fff;
  border: 1px solid var(--line);
  border-radius: var(--r-lg);
  padding: 22px; overflow: hidden;
  box-shadow: var(--shadow-soft);
  align-self: center; width: 100%; max-width: 540px; justify-self: end;
}
@media (max-width: 960px) {
  .how__panel { grid-template-columns: 1fr; gap: 24px; }
  .how__num { top: -80px; font-size: clamp(100px, 24vw, 180px); }
}
@media (max-width: 768px) {
  .how__rail   { min-height: auto; }
  .how__sticky { position: static; height: auto; padding-top: 40px; padding-bottom: 60px; }
  .how__panel  { position: static; opacity: 1; transform: none; pointer-events: auto; display: grid; }
  .how__panel + .how__panel { margin-top: 60px; }
  .how__num    { display: none; }
}
</style>

<section class="how" id="how">
	<div class="how__rail">
		<div class="how__sticky">
			<div class="how__head">
				<div class="sec__eyebrow" style="margin-bottom:14px;"><?= esc_html( $eyebrow ) ?></div>
				<h2 class="sec__title"><?= wp_kses( $title, [ 'em' => [], 'strong' => [], 'br' => [] ] ) ?></h2>
				<div class="how__progress"><div class="how__bar" id="howBar"></div></div>
			</div>

			<div class="how__stage">
				<?php foreach ( $panels as $panel ) : ?>
				<div class="how__panel">
					<div class="how__num"><?= esc_html( $panel['num'] ) ?></div>
					<div class="how__copy">
						<h3><?= esc_html( $panel['heading'] ) ?></h3>
						<p><?= esc_html( $panel['paragraph'] ) ?></p>
					</div>
					<div class="how__art"><?= $panel['art_html'] ?></div>
				</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
	<div style="text-align:center;padding:0 var(--pad-x) clamp(60px,8vw,100px);">
		<a href="<?= esc_attr( $cta_href ) ?>" class="btn btn--primary btn--lg">
			<?= esc_html( $cta_text ) ?> <span class="arrow">&#x2192;</span>
		</a>
	</div>
</section>

<script>
/* How It Works — self-contained scroll driver (same logic as app.js loop) */
(function () {
	var rail   = document.querySelector('#how .how__rail');
	var panels = document.querySelectorAll('#how .how__panel');
	var bar    = document.getElementById('howBar');
	var mobile = function () { return window.innerWidth <= 768; };

	function update() {
		if (!rail || !panels.length) return;

		if (mobile()) {
			if (bar) bar.style.width = '100%';
			panels.forEach(function (p) { p.classList.add('is-active'); });
			return;
		}

		var r     = rail.getBoundingClientRect();
		var total = rail.offsetHeight - window.innerHeight;
		var p     = total > 0 ? Math.min(Math.max(-r.top / total, 0), 1) : 0;

		if (bar) bar.style.width = (p * 100).toFixed(1) + '%';

		var idx = Math.min(panels.length - 1, Math.floor(p * panels.length));
		panels.forEach(function (panel, i) {
			panel.classList.toggle('is-active', i === idx);
		});
	}

	/* Show first panel immediately */
	if (panels.length) panels[0].classList.add('is-active');

	window.addEventListener('scroll', update, { passive: true });
	window.addEventListener('resize', update);
	update();
})();
</script>
