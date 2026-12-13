<?php
/**
 * Title: Home: Every batch gets a log. You get a copy.
 * Slug: coffee-roaster/home-roast-log
 * Categories: coffee-roaster
 */
?>
<!-- wp:html -->
<section class="section section--roast" id="roast-log" aria-labelledby="log-title">
    <div class="wrap">
      <div class="log-head">
        <div>
          <p class="kicker">The roast log</p>
          <h2 id="log-title">Every batch gets a log. <span class="accent">You get a copy.</span></h2>
        </div>
        <p>The batch number on your label opens the curve your coffee was roasted on: charge temperature, the second first crack started, and what we paid the farm for it.</p>
      </div>
      <figure class="log">
        <div class="log__bar">
          <span>Batch 0412</span><span>Kiambu AA</span><span>12.0 kg in / 10.3 kg out</span><span>Mon 21 Sep, 6:14 AM</span>
        </div>
        <svg class="log__chart" viewBox="0 0 1160 280" role="img" aria-labelledby="log-chart-title">
          <title id="log-chart-title">Roast curve for batch 0412: bean temperature falls to 92 degrees at 1:32, then climbs steadily to 205 degrees at drop, 10:24, while the rate of rise slows from 30 to 4 degrees a minute.</title>
          <g class="log__grid">
            <line x1="40" y1="57.5" x2="1120" y2="57.5"/><line x1="40" y1="112.5" x2="1120" y2="112.5"/><line x1="40" y1="167.5" x2="1120" y2="167.5"/><line x1="40" y1="222.5" x2="1120" y2="222.5"/>
          </g>
          <g class="log__axis">
            <text x="1124" y="61">200°</text><text x="1124" y="116">160°</text><text x="1124" y="171">120°</text><text x="1124" y="226">80°</text>
            <text x="40" y="272">0:00</text><text x="243.6" y="272">2:00</text><text x="447.3" y="272">4:00</text><text x="650.9" y="272">6:00</text><text x="854.5" y="272">8:00</text><text x="1058.2" y="272">10:00</text>
          </g>
          <rect class="log__dev" x="907.2" y="20" width="191.7" height="230"/>
          <text class="log__devlabel" x="915" y="36">Development 1:53</text>
          <path class="log__ror" pathLength="1" d="M213 88L233 95L254 103L274 109L294 116L315 122L335 128L356 134L376 139L396 145L417 150L437 154L457 159L478 163L498 167L518 171L539 175L559 178L580 182L600 185L620 188L641 191L661 194L681 196L702 199L722 201L742 203L763 206L783 208L804 210L824 212L844 213L865 215L885 217L905 218L926 220L946 221L966 223L987 224L1007 225L1028 226L1048 227L1068 228L1088 229L1099 230"/>
          <path class="log__bt" pathLength="1" d="M40 57.5L50 78L60 97L71 114L81 130L91 144L101 156L111 167L122 177L132 185L142 192L152 197L162 201L172 204L183 205L193 206L203 203L213 199L223 195L234 191L244 187L254 184L264 180L274 176L284 173L295 170L305 166L315 163L325 160L335 157L346 154L356 151L366 148L376 145L386 142L396 140L407 137L417 135L427 132L437 130L447 127L458 125L468 123L478 121L488 119L498 116L508 114L519 112L529 110L539 108L549 107L559 105L570 103L580 101L590 100L600 98L610 96L620 95L631 93L641 92L651 90L661 89L671 87L681 86L692 85L702 83L712 82L722 81L732 80L743 79L753 77L763 76L773 75L783 74L794 73L804 72L814 71L824 70L834 69L844 68L855 67L865 66L875 66L885 65L895 64L906 63L916 62L926 62L936 61L946 60L956 59L967 59L977 58L987 57L997 57L1007 56L1018 55L1028 55L1038 54L1048 54L1058 53L1068 53L1079 52L1089 52L1099 51"/>
          <g class="log__marks">
            <circle cx="196.1" cy="206" r="9"/><text x="196.1" y="210">1</text>
            <circle cx="452.4" cy="126.2" r="9"/><text x="452.4" y="130">2</text>
            <circle cx="907.2" cy="62.9" r="9"/><text x="907.2" y="67">3</text>
            <circle cx="1098.9" cy="51" r="9"/><text x="1098.9" y="55">4</text>
          </g>
        </svg>
        <figcaption class="log__legend">
          <ol>
            <li><b>Turning point</b><span>1:32 / 92°C</span></li>
            <li><b>Yellowing</b><span>4:03 / 150°C</span></li>
            <li><b>First crack</b><span>8:31 / 196°C</span></li>
            <li><b>Drop</b><span>10:24 / 205°C</span></li>
          </ol>
          <p class="log__key"><span class="key key--bt">Bean temperature</span><span class="key key--ror">Rate of rise</span></p>
        </figcaption>
      </figure>
    </div>
  </section>
<!-- /wp:html -->
