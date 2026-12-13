<?php
/**
 * Title: Your bag: Kiambu AA
 * Slug: coffee-roaster/cart-section
 * Categories: coffee-roaster
 */
?>
<!-- wp:html -->
<section class="section section--flush" aria-label="What is in your bag">
    <div class="wrap packing">
      <div class="slip">
        <div class="cupform__head"><span>Ruth's list</span><span>Tuesday, 2 PM truck</span></div>
        <ul class="slip__lines">
          <li class="line line--sky">
            <span class="line__art"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/products/kiambu-aa.svg' ) ); ?>" alt="Bag of Kiambu AA" width="480" height="600"></span>
            <div>
              <h2 class="line__name"><a href="<?php echo esc_url( home_url( '/product/' ) ); ?>">Kiambu AA</a></h2>
              <p class="line__meta">Whole bean / 340 g</p>
              <p class="line__qty">Qty 1</p>
            </div>
            <p class="line__price">$21</p>
          </li>
          <li class="line line--sun">
            <span class="line__art"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/products/foundry-blend.svg' ) ); ?>" alt="Bag of Foundry Blend" width="480" height="600"></span>
            <div>
              <h2 class="line__name"><a href="<?php echo esc_url( home_url( '/product/' ) ); ?>">Foundry Blend</a></h2>
              <p class="line__meta">Ground fine / 340 g</p>
              <p class="line__qty">Qty 1</p>
            </div>
            <p class="line__price">$18</p>
          </li>
          <li class="line line--mint">
            <span class="line__art"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/products/the-pair.svg' ) ); ?>" alt="The Pair, a box of two bags" width="480" height="600"></span>
            <div>
              <h2 class="line__name"><a href="<?php echo esc_url( home_url( '/product/' ) ); ?>">The Pair</a></h2>
              <p class="line__meta">Every 2 weeks / whole bean</p>
              <p class="line__qty">Qty 1, first box: Hambela Wamena and Finca La Loma</p>
            </div>
            <p class="line__price">$34</p>
          </li>
        </ul>
        <p class="slip__more"><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"><span aria-hidden="true">&larr;</span> Back to the bench</a></p>
      </div>

      <aside class="parcel" aria-labelledby="total-title">
        <div class="parcel__label">
          <div class="parcel__head"><span>From: Brasswick, Tacoma</span><span class="parcel__mark" aria-hidden="true">TUE</span></div>
          <h2 id="total-title">To: your kitchen</h2>
          <dl class="parcel__sum">
            <div><dt>Three items</dt><dd>$73</dd></div>
            <div><dt>Shipping</dt><dd>Free with a box</dd></div>
            <div class="parcel__total"><dt>Total</dt><dd>$73</dd></div>
          </dl>
          <button class="btn btn--primary btn--lg btn--block" type="button" data-checkout>Check out, $73</button>
          <p class="parcel__status" role="status" data-checkout-status></p>
          <p class="parcel__note">Today covers your first box. The next one is $34, two weeks later, unless you skip it.</p>
          <span class="parcel__bars" aria-hidden="true"></span>
        </div>
      </aside>
    </div>
  </section>
<!-- /wp:html -->
