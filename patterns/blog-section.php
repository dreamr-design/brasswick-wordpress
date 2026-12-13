<?php
/**
 * Title: The Roast Log Journal: blog-section
 * Slug: coffee-roaster/blog-section
 * Categories: coffee-roaster
 */
?>
<!-- wp:group {"tagName":"section","className":"section section\u002d\u002dflush","ariaLabel":"Latest posts"} -->
<section class="wp-block-group section section--flush" aria-label="Latest posts"><!-- wp:query {"queryId":1,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"className":"wrap"} -->
<div class="wp-block-query wrap"><!-- wp:post-template {"className":"post-grid"} -->
<!-- wp:html -->
<article class="post-card">
            <img class="post-card__img" src="{theme:post:cover}" alt="{theme:post:alt}" width="1200" height="720" loading="lazy">
            <div class="post-card__body">
              <p class="post-card__tag">Journal</p>
              <h2><a href="{theme:post:url}">{theme:post:title}</a></h2>
              <p>{theme:post:description}</p>
              <p class="post-meta"><span>Brasswick</span><span>{theme:post:date}</span></p>
            </div>
          </article>
<!-- /wp:html -->
<!-- /wp:post-template -->

<!-- wp:query-pagination {"className":"pagination"} -->
<!-- wp:query-pagination-previous {"label":"\u0026larr; Newer","className":"pagination__step"} /-->

<!-- wp:query-pagination-next {"label":"Older \u0026rarr;","className":"pagination__step pagination__step\u002d\u002dolder"} /-->
<!-- /wp:query-pagination --></div>
<!-- /wp:query --></section>
<!-- /wp:group -->
