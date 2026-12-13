<?php
/**
 * Title: Home: Four coffees, roasted to taste like where they grew.
 * Slug: coffee-roaster/home-bench
 * Categories: coffee-roaster
 */
?>
<!-- wp:html -->
<section class="section" aria-labelledby="bench-title">
    <div class="wrap">
      <div class="section-head section-head--row">
        <div>
          <p class="kicker">On the bench this month</p>
          <h2 id="bench-title">Four coffees, roasted to taste like where they grew.</h2>
          <p>Three single origins that rotate with the harvest calendar, and one house espresso we never take off the bench. Buy one bag, or let a box bring you a different pair each time.</p>
        </div>
        <a class="btn btn--ghost" href="<?php echo esc_url( home_url( '/shop/' ) ); ?>">See the whole bench</a>
      </div>
      <ul class="lineup">
        <li class="coffee coffee--sky">
          <div class="coffee__shelf"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/products/kiambu-aa.svg' ) ); ?>" alt="" width="480" height="600" loading="lazy"></div>
          <p class="coffee__origin">Kenya / Washed / SL28, SL34</p>
          <h3><a href="<?php echo esc_url( home_url( '/product/' ) ); ?>">Kiambu AA</a></h3>
          <p class="coffee__notes">Blackcurrant <span aria-hidden="true">/</span> hibiscus <span aria-hidden="true">/</span> demerara</p>
          <p class="coffee__price">$21 <span>340 g</span></p>
          <div class="meter" style="--pos: 18%"><span class="meter__label">Roast: light</span><span class="meter__bar" aria-hidden="true"><i></i></span></div>
        </li>
        <li class="coffee coffee--lilac">
          <div class="coffee__shelf"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/products/hambela-wamena.svg' ) ); ?>" alt="" width="480" height="600" loading="lazy"></div>
          <p class="coffee__origin">Ethiopia / Natural / Heirloom</p>
          <h3><a href="<?php echo esc_url( home_url( '/product/' ) ); ?>">Hambela Wamena</a></h3>
          <p class="coffee__notes">Blueberry <span aria-hidden="true">/</span> jasmine <span aria-hidden="true">/</span> cacao nib</p>
          <p class="coffee__price">$22 <span>340 g</span></p>
          <div class="meter" style="--pos: 22%"><span class="meter__label">Roast: light</span><span class="meter__bar" aria-hidden="true"><i></i></span></div>
        </li>
        <li class="coffee coffee--coral">
          <div class="coffee__shelf"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/products/finca-la-loma.svg' ) ); ?>" alt="" width="480" height="600" loading="lazy"></div>
          <p class="coffee__origin">Colombia / Honey / Pink Bourbon</p>
          <h3><a href="<?php echo esc_url( home_url( '/product/' ) ); ?>">Finca La Loma</a></h3>
          <p class="coffee__notes">Red apple <span aria-hidden="true">/</span> panela <span aria-hidden="true">/</span> rose</p>
          <p class="coffee__price">$20 <span>340 g</span></p>
          <div class="meter" style="--pos: 32%"><span class="meter__label">Roast: light to medium</span><span class="meter__bar" aria-hidden="true"><i></i></span></div>
        </li>
        <li class="coffee coffee--sun">
          <div class="coffee__shelf"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/products/foundry-blend.svg' ) ); ?>" alt="" width="480" height="600" loading="lazy"></div>
          <p class="coffee__origin">Brazil, Colombia / House espresso</p>
          <h3><a href="<?php echo esc_url( home_url( '/product/' ) ); ?>">Foundry Blend</a></h3>
          <p class="coffee__notes">Milk chocolate <span aria-hidden="true">/</span> hazelnut <span aria-hidden="true">/</span> orange peel</p>
          <p class="coffee__price">$18 <span>340 g</span></p>
          <div class="meter" style="--pos: 56%"><span class="meter__label">Roast: medium</span><span class="meter__bar" aria-hidden="true"><i></i></span></div>
        </li>
      </ul>
    </div>
  </section>
<!-- /wp:html -->
