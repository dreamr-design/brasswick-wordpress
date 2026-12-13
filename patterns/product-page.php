<?php
/**
 * Title: Kiambu AA, light roast Kenyan coffee: Kiambu AA
 * Slug: coffee-roaster/product-page
 * Categories: coffee-roaster
 */
?>
<!-- wp:html -->
<section class="lot" aria-labelledby="page-title">
    <div class="wrap lot__grid">
      <figure class="lot__art">
        <img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/products/kiambu-aa.svg' ) ); ?>" alt="Kraft bag of Kiambu AA with a tin tie and a sky blue label: Mount Kenya, green terraces and a string of blackcurrants, roasted 21 September, 340 grams" width="480" height="600">
        <figcaption class="sticker"><span class="sticker__top">Packed as</span>
          <b data-grind="whole">Whole bean</b>
          <b data-grind="coarse" hidden>Ground coarse</b>
          <b data-grind="medium" hidden>Ground medium</b>
          <b data-grind="fine" hidden>Ground fine</b>
        </figcaption>
      </figure>

      <div class="lot__buy">
        <p class="kicker">Kenya / Washed / Lot 22</p>
        <h1 id="page-title">Kiambu AA</h1>
        <p class="lot__notes">Blackcurrant <span aria-hidden="true">/</span> hibiscus <span aria-hidden="true">/</span> demerara</p>
        <p class="lot__desc">Kenya, washed, roasted light. Blackcurrant up front, hibiscus in the middle and demerara sugar at the end. Best as a slow pour-over, and it only gets sweeter as the cup cools.</p>
        <p class="lot__price">$21 <span>340 g, about 17 cups</span></p>

        <fieldset class="grind">
          <legend>Grind size <span>No extra charge</span></legend>
          <div class="grind__row">
            <div class="grind__option">
              <input type="radio" name="size" id="size-whole" value="whole" data-says="whole bean" checked>
              <label for="size-whole"><svg viewBox="0 0 64 40" aria-hidden="true"><g class="grind__bean"><ellipse cx="22" cy="21" rx="10" ry="14" transform="rotate(-28 22 21)"/><ellipse cx="43" cy="21" rx="10" ry="14" transform="rotate(24 43 21)"/></g><path d="M17 11c5 5 0 9 5 11s1 7 5 9M47 10c-5 5 0 9-4 11s-1 8-5 10"/></svg><b>Whole bean</b><small>Your grinder</small></label>
            </div>
            <div class="grind__option">
              <input type="radio" name="size" id="size-coarse" value="coarse" data-says="ground coarse">
              <label for="size-coarse"><svg viewBox="0 0 64 40" aria-hidden="true"><g class="grind__bean"><path d="M10 14l8-5 7 6-4 8-9 1zM29 8l9 1 3 8-8 4-7-5zM46 14l8-3 5 8-6 7-9-4zM17 29l8-4 7 6-5 6-9-1zM36 26l9 1 3 7-8 4-7-5z"/></g></svg><b>Coarse</b><small>French press</small></label>
            </div>
            <div class="grind__option">
              <input type="radio" name="size" id="size-medium" value="medium" data-says="ground medium">
              <label for="size-medium"><svg viewBox="0 0 64 40" aria-hidden="true"><g class="grind__bean"><path d="M9 12l5-3 3 5-4 4-5-2zM21 8l5-1 3 5-4 3-5-2zM34 9l5-2 3 5-4 4-4-3zM47 10l5-2 4 5-5 4-4-3zM14 22l5-2 4 4-4 5-5-3zM28 20l5-2 3 5-4 4-5-3zM41 21l5-2 4 5-5 4-4-3zM9 32l5-2 3 4-4 4-5-2zM22 32l5-2 4 4-5 4-4-2zM35 32l5-2 4 4-5 4-4-2zM49 32l5-2 3 4-4 4-5-2z"/></g></svg><b>Medium</b><small>Pour-over, drip</small></label>
            </div>
            <div class="grind__option">
              <input type="radio" name="size" id="size-fine" value="fine" data-says="ground fine">
              <label for="size-fine"><svg viewBox="0 0 64 40" aria-hidden="true"><path class="grind__dust" d="M8 10h.1M16 7h.1M24 10h.1M32 7h.1M40 10h.1M48 7h.1M56 10h.1M12 16h.1M20 15h.1M28 17h.1M36 15h.1M44 17h.1M52 15h.1M8 22h.1M16 23h.1M24 22h.1M32 24h.1M40 22h.1M48 24h.1M56 22h.1M12 29h.1M20 30h.1M28 29h.1M36 31h.1M44 29h.1M52 30h.1M8 35h.1M16 36h.1M24 35h.1M32 36h.1M40 35h.1M48 36h.1M56 35h.1"/></svg><b>Fine</b><small>Espresso, moka</small></label>
            </div>
          </div>
        </fieldset>

        <div class="recipe" aria-live="polite">
          <dl data-grind="whole"><div><dt>Brew</dt><dd>Your way</dd></div><div><dt>Dose</dt><dd>20 g a cup</dd></div><div><dt>Mill</dt><dd>At the kettle</dd></div><div><dt>Best</dt><dd>Day 5 to 21</dd></div></dl>
          <dl data-grind="coarse" hidden><div><dt>Brew</dt><dd>French press</dd></div><div><dt>Dose</dt><dd>30 g</dd></div><div><dt>Water</dt><dd>500 g, 95 °C</dd></div><div><dt>Time</dt><dd>6:00</dd></div></dl>
          <dl data-grind="medium" hidden><div><dt>Brew</dt><dd>Pour-over</dd></div><div><dt>Dose</dt><dd>20 g</dd></div><div><dt>Water</dt><dd>320 g, 96 °C</dd></div><div><dt>Time</dt><dd>3:15</dd></div></dl>
          <dl data-grind="fine" hidden><div><dt>Brew</dt><dd>Espresso</dd></div><div><dt>Dose</dt><dd>18 g</dd></div><div><dt>Yield</dt><dd>40 g, 94 °C</dd></div><div><dt>Time</dt><dd>0:30</dd></div></dl>
        </div>

        <button class="btn btn--primary btn--lg btn--block" type="button" data-add-to-bag data-product-name="Kiambu AA">Add to bag, $21</button>
        <p class="lot__status" role="status" data-add-status></p>
        <ul class="lot__facts">
          <li>Order by Sunday night, roasted Monday, shipped Tuesday</li>
          <li>Free shipping over $45, or with any box</li>
          <li>The roast log and the price we paid come with the bag</li>
        </ul>
      </div>
    </div>
  </section>
<!-- /wp:html -->
