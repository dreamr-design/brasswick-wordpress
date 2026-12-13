<?php
/**
 * Title: A journal entry: blog-post-post
 * Slug: coffee-roaster/blog-post-post
 * Categories: coffee-roaster
 */
?>
<!-- wp:group {"tagName":"article","className":"post"} -->
<article class="wp-block-group post"><!-- wp:html -->
<header class="page-hero post-hero">
      <div class="wrap post-wrap">
        <p class="kicker">The journal</p>
        <h1>{theme:post:title}</h1>
        <p class="lead">{theme:post:description}</p>
        <p class="post-meta"><span>Brasswick Roasting Co.</span><span>{theme:post:date}</span></p>
      </div>
    </header>
<!-- /wp:html -->

<!-- wp:group {"className":"wrap post-wrap"} -->
<div class="wp-block-group wrap post-wrap"><!-- wp:html -->
<img class="post-lead" src="{theme:post:cover}" alt="{theme:post:alt}" width="1200" height="720">
<!-- /wp:html -->

<!-- wp:post-content {"className":"post-body"} /-->

<!-- wp:paragraph {"className":"post-back"} -->
<p class="post-back"><a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>"><span aria-hidden="true">&larr;</span> Back to the journal</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></article>
<!-- /wp:group -->
