<?php
/**
 * Title: Contact: Leave a note on the bench
 * Slug: coffee-roaster/contact-write
 * Categories: coffee-roaster
 */
?>
<!-- wp:html -->
<section class="section section--flush" aria-labelledby="write-title">
    <div class="wrap split split--top">
      <form class="cupform contact-form" aria-labelledby="write-title" data-slapform-success="Got it. Your note is on the bench, and Ruth will write back today, even if it is a roast day." action="{theme:if:slapform_form_id}https://api.slapform.com/{theme:config:slapform_form_id}{theme:endif}" method="POST" data-slapform>
<input class="slap-honey" type="text" name="slap_honey" tabindex="-1" autocomplete="off" aria-hidden="true">
        <div class="cupform__head"><span>Order of business</span><span>Brasswick / 1620 Foundry Row</span></div>
        <h2 class="cupform__coffee" id="write-title">Leave a note on the bench</h2>
        <div class="field">
          <label for="contact-name">Your name</label>
          <input id="contact-name" name="name" type="text" autocomplete="name" required>
        </div>
        <div class="field">
          <label for="contact-email">Your email</label>
          <input id="contact-email" name="email" type="email" autocomplete="email" required placeholder="you@example.com">
        </div>
        <div class="field">
          <label for="contact-message">Your message</label>
          <textarea id="contact-message" name="message" rows="6" required placeholder="We pull about 300 shots a day on a two-group machine. What would you put in the hopper?"></textarea>
        </div>
        <button class="btn btn--primary btn--lg" type="submit">Send the note</button>
        <p class="contact-form__status" role="status"></p>
      </form>

      <div class="split__copy">
        <p class="kicker">The tasting bar</p>
        <h2>Or come down to the foundry on a Saturday.</h2>
        <p>The front bay of the roastery opens every Saturday from 9 AM to 2 PM. Nadia pours whatever came off Mabel on Monday, and you can buy any bag on the bench to take home.</p>
        <dl class="visit">
          <div><dt>Address</dt><dd>1620 Foundry Row, Tacoma, WA 98421. The brass door at the end of the loading dock.</dd></div>
          <div><dt>Tasting bar</dt><dd>Saturdays, 9 AM to 2 PM</dd></div>
          <div><dt>Phone</dt><dd>(253) 555-0162, weekdays 8 to 4</dd></div>
          <div><dt>Email</dt><dd><a href="mailto:support@dreamr.design">support@dreamr.design</a></dd></div>
        </dl>
      </div>
    </div>
  </section>
<!-- /wp:html -->
