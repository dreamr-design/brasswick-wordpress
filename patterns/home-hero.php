<?php
/**
 * Title: Home: Roasted Monday. Brewing Saturday.
 * Slug: coffee-roaster/home-hero
 * Categories: coffee-roaster
 */
?>
<!-- wp:html -->
<section class="hero">
    <div class="wrap hero__grid">
      <div class="hero__copy">
        <p class="kicker">Specialty roaster, Tacoma, Washington</p>
        <h1>Roasted Monday. <em>Brewing</em> Saturday.</h1>
        <p class="lead">Brasswick is a small roaster in an old brass foundry on the Tacoma tideflats. We buy green coffee directly from twelve farms, roast it light and on purpose, and ship it to homes and cafés the next morning.</p>
        <div class="actions">
          <a class="btn btn--primary btn--lg" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">Shop the four coffees</a>
          <a class="btn btn--ghost btn--lg" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>#boxes">Start a subscription</a>
        </div>
        <dl class="facts">
          <div><dt>Roast day</dt><dd>Monday, 6 AM</dd></div>
          <div><dt>By the bag</dt><dd>From $18</dd></div>
          <div><dt>By the box</dt><dd>From $16 a bag</dd></div>
        </dl>
      </div>

      <figure class="hero__art">
        <img class="hero__bag hero__bag--back" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/products/hambela-wamena.svg' ) ); ?>" alt="" width="480" height="600">
        <img class="hero__bag hero__bag--front" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/products/kiambu-aa.svg' ) ); ?>" alt="A kraft bag of Kiambu AA, its sky blue label drawn with Mount Kenya, green terraces and a string of blackcurrants, in front of a lilac bag of Hambela Wamena" width="480" height="600">
        <div class="stamp" aria-hidden="true">
          <svg viewBox="0 0 120 120"><defs><path id="stamp-ring" d="M60 60m-44 0a44 44 0 1 1 88 0a44 44 0 1 1-88 0"/></defs><text><textPath href="#stamp-ring">ROASTED IN TACOMA / BATCH 0412 / </textPath></text></svg>
          <span>21<small>Sep</small></span>
        </div>
      </figure>
    </div>
  </section>
<!-- /wp:html -->
