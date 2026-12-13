<p align="center"><!-- theme:hero --><img src=".github/assets/hero.gif" width="100%" alt="Scrolling through the Brasswick Roasting Co. home page"><!-- /theme:hero --></p>

<!-- theme:title --><h1 align="center">Brasswick</h1><!-- /theme:title -->

<p align="center"><!-- theme:tagline -->A specialty coffee roaster: four coffees by the bag, two subscription boxes and a wholesale bench for cafés<!-- /theme:tagline --></p>

<!-- theme:badges -->
<p align="center">
  <a href="https://dreamr-design.github.io/dreamr-web/themes/coffee-roaster/preview"><img src="https://img.shields.io/badge/demo-live-b0233f" alt="demo: live"></a>
  <a href="https://github.com/dreamr-design/coffee-roaster-wordpress"><img src="https://img.shields.io/badge/format-WordPress-b0233f" alt="format: WordPress"></a>
  <img src="https://img.shields.io/badge/version-1.0.0-b0233f" alt="version: 1.0.0">
  <a href="LICENSE.md"><img src="https://img.shields.io/badge/license-free-b0233f" alt="license: free"></a>
  <a href="https://dreamr-design.github.io/dreamr-web"><img src="https://img.shields.io/badge/more%20themes-Dreamr-b0233f" alt="more themes: Dreamr"></a>
</p>
<!-- /theme:badges -->

Brasswick Roasting Co., a fictional eleven-person specialty coffee roaster in an old brass foundry on the Tacoma tideflats. Its shop sells four coffees by the bag (Kiambu AA, Hambela Wamena, Finca La Loma and the Foundry Blend) and two subscription boxes (the Pair and the Bench), every one roasted on Monday on a 1962 drum named Mabel and shipped on Tuesday, whole bean or ground to order. Every bag is drawn by hand with its own label.

Live demo: https://dreamr-design.github.io/dreamr-web/themes/coffee-roaster/preview

Source repo: https://github.com/dreamr-design/coffee-roaster-wordpress

<!-- theme:callout -->

> [!NOTE]
> This theme is free to use on any site, personal or commercial. The "Free theme by Dreamr" credit in the footer stays; to remove it, get a [credit-removal license](https://dreamr-design.github.io/dreamr-web/license).

<!-- /theme:callout -->

## Quick start

In your WordPress admin (6.6 or later), go to Appearance, Themes, Add New, Upload Theme, and upload the zip of this repo. Or copy the folder into your site's themes folder:

```
cp -R coffee-roaster-wordpress wp-content/themes/coffee-roaster
```

Activate it in Appearance, Themes, or with WP-CLI:

```
wp theme activate coffee-roaster
```

Import the pages and the sample posts from `demo-content.xml` in Tools, Import, WordPress, or with WP-CLI:

```
wp plugin install wordpress-importer --activate
wp import demo-content.xml --authors=create
```

In Settings, Reading, choose "A static page" and set the homepage to Home and the posts page to Blog. Write posts as usual, each with a featured image and that image's alt text.

Fill in the services in Appearance, Customize, Services. Every page is a template made of section patterns: edit, move or remove sections in Appearance, Editor, and change the palette and the fonts in its Styles panel.

## Contents

- [Pages](#pages)
- [Settings](#settings)
- [Built-in services](#built-in-services)
- [Design DNA](#design-dna)
- [Fonts](#fonts)
- [License](#license)

## Pages

- `/` Brasswick Roasting Co.
- `/shop/` Shop coffee and subscriptions
- `/product/` Kiambu AA, light roast Kenyan coffee
- `/cart/` Your bag
- `/about/` About the roastery
- `/contact/` Contact
- `/blog/` The Roast Log Journal

The pages show the email address support@dreamr.design: replace it with your own.

## Settings

- `chatsy_agent_id`: Chatsy agent id. Create a free AI chat agent at https://chatsy.ai, paste its id here, and a chat button appears on every page. Leave empty for no chat button.
- `slapform_form_id`: Slapform form id. Create a free form at https://slapform.com and paste its id here; every form on the site then delivers to your inbox with spam protection.

## Built-in services

### AI chat with Chatsy

Set `chatsy_agent_id` and a chat button in the theme's accent color appears on every page. Create an agent free at [chatsy.ai](https://chatsy.ai): it answers visitors from your own knowledge base.

### Working forms with Slapform

Set `slapform_form_id` and every form on the site (contact) delivers to your inbox. Create a form free at [slapform.com](https://slapform.com); no server needed. A form's `data-slapform-success` attribute sets its thank-you text.

## Design DNA

[DESIGN.md](DESIGN.md) describes the palette, type, spacing and signature moves so a designer or an AI assistant can extend the site in the same voice.

## Fonts

Google Fonts: Martian Mono, Outfit, Syne.

## License

The `free` license: use it on any site and keep the footer credit. See `LICENSE.md`.

---

A free theme by [Dreamr](https://dreamr-design.github.io/dreamr-web). More themes: https://dreamr-design.github.io/dreamr-web
