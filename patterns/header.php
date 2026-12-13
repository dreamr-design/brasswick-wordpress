<?php
/**
 * Title: Header
 * Slug: coffee-roaster/header
 * Categories: coffee-roaster
 * Block Types: core/template-part/header
 * Inserter: no
 */
?>
<!-- wp:html -->
<a class="skip" href="#main">Skip to content</a>
<!-- /wp:html -->

<!-- wp:paragraph {"className":"announce"} -->
<p class="announce"><span>Roasted Monday, shipped Tuesday</span><span class="announce__sep" aria-hidden="true">/</span><span>Free shipping on every subscription</span></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<header class="site-header">
  <div class="wrap site-header__inner">
    <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Brasswick Roasting Co., home">
      <svg class="brand__mark" viewBox="0 0 40 40" aria-hidden="true"><circle cx="20" cy="20" r="18" fill="none" stroke="currentColor" stroke-width="2.5"/><g transform="rotate(-35 20 20)"><ellipse cx="20" cy="20" rx="8" ry="11.5" fill="currentColor"/><path class="brand__crease" d="M20 8.8c-3.2 4-3.2 7.2 0 11.2s3.2 7.2 0 11.2" fill="none" stroke-width="2" stroke-linecap="round"/></g></svg>
      <span class="brand__word">Brasswick<small>Roasting Co.</small></span>
    </a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav"><span class="nav-toggle__bars" aria-hidden="true"></span><span class="nav-toggle__label">Menu</span></button>
    <nav class="site-nav" id="site-nav" aria-label="Main">
      <ul>
        <li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>"{theme:current:/shop/}>Shop</a></li>
        <li><a href="<?php echo esc_url( home_url( '/shop/' ) ); ?>#boxes">Subscriptions</a></li>
        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>#wholesale">Wholesale</a></li>
        <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>"{theme:current:/about/}>About</a></li>
        <li><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"{theme:current:/blog/}>Blog</a></li>
        <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"{theme:current:/contact/}>Contact</a></li>
      </ul>
    </nav>
    <a class="pouch" href="<?php echo esc_url( home_url( '/cart/' ) ); ?>"{theme:current:/cart/}>
      <span class="pouch__word">Your bag</span>
      <span class="pouch__art">
        <svg viewBox="0 0 36 44" aria-hidden="true"><path class="pouch__kraft" d="M6 9h24l2 33H4z"/><path class="pouch__kraft" d="M4 2h28l-1 8H5z"/><path class="pouch__tie" d="M1 5h34"/></svg>
        <span class="pouch__count" data-bag-count>3</span>
      </span>
      <span class="sr-only">items</span>
    </a>
  </div>
</header>
<!-- /wp:html -->
