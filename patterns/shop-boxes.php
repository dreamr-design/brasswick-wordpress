<?php
/**
 * Title: Shop coffee and subscriptions: Never run out. Never settle on just one.
 * Slug: coffee-roaster/shop-boxes
 * Categories: coffee-roaster
 */
?>
<!-- wp:html -->
<section class="section section--roast" id="boxes" aria-labelledby="boxes-title">
    <div class="wrap">
      <div class="log-head">
        <div>
          <p class="kicker">By the box</p>
          <h2 id="boxes-title">Never run out. <span class="accent">Never settle on just one.</span></h2>
        </div>
        <p>A box every week, every two weeks or every four, shipped free. Skip, swap or pause until Sunday night, and there is no phone call to cancel.</p>
      </div>
      <ul class="boxes">
        <li>
          <article class="box box--mint" data-product="the-pair">
            <img class="box__art" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/products/the-pair.svg' ) ); ?>" alt="An open shipping box marked The Pair, with a bag of Kiambu AA and a bag of Foundry Blend standing in it" width="480" height="600" loading="lazy">
            <div class="box__body">
              <p class="box__tag">Two bags / $17 each</p>
              <h3 class="box__name"><a href="<?php echo esc_url( home_url( '/product/' ) ); ?>">The Pair</a></h3>
              <p>Our subscription for a two-cup kitchen: two different coffees from the bench in every box, $17 a bag, shipped free. Skip, swap or pause any week.</p>
              <ul class="ticks">
                <li>A tasting card and the roast log with each bag</li>
                <li>10% off any extra bag</li>
              </ul>
              <p class="box__price">$34 <span>a box</span></p>
            </div>
          </article>
        </li>
        <li>
          <article class="box box--crema" data-product="the-bench">
            <img class="box__art" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/products/the-bench.svg' ) ); ?>" alt="A wooden bench marked The Bench, with three bags of coffee on top and three cupping bowls on the shelf below" width="480" height="600" loading="lazy">
            <div class="box__body">
              <p class="box__tag">Three bags / $16 each</p>
              <h3 class="box__name"><a href="<?php echo esc_url( home_url( '/product/' ) ); ?>">The Bench</a></h3>
              <p>The whole lineup by subscription: all three single origins in every box, $16 a bag, shipped free, with a micro-lot every quarter that never reaches the shop.</p>
              <ul class="ticks">
                <li>A seat at our quarterly online cupping</li>
                <li>15% off any extra bag</li>
              </ul>
              <p class="box__price">$48 <span>a box</span></p>
            </div>
          </article>
        </li>
      </ul>
    </div>
  </section>
<!-- /wp:html -->
