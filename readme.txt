=== CITED Health Embed ===
Contributors: citedhealth
Tags: health, supplements, evidence, embed, widget, biotin, vitamins, ingredients, safety
Requires at least: 5.0
Tested up to: 6.7
Requires PHP: 7.4
Stable tag: 1.0.0
License: MIT
License URI: https://opensource.org/licenses/MIT

Embed evidence-based health supplement widgets from CITED Health on any WordPress post or page.

== Description ==

Add scientific evidence cards, ingredient profiles, and safety ratings from [CITED Health](https://citedhealth.com) to any post or page — no coding required.

**Features:**

* **Auto-embed via oEmbed**: Paste any CITED Health URL into the editor and WordPress renders the widget automatically
* **3 shortcodes**: `[cited-evidence]`, `[cited-ingredient]`, `[cited-safety]`
* **9 health sites**: HairCited, SleepCited, GutCited, ImmuneCited, BrainCited, WeightCited, HeartCited, SkinCited, and the CITED Health hub
* **3 display styles**: Modern, Clinical, Research
* **4 themes**: Light, Dark, Sepia, Auto (matches visitor's OS preference)
* **3 sizes**: Compact, Default, Large
* **Zero dependencies**: No jQuery, no React — pure vanilla JS via Shadow DOM
* **Rich Snippets**: Widgets inject ClaimReview structured data for SEO automatically
* **Lazy loading**: Scripts load only when shortcodes are present on the page

**Shortcode Reference:**

Evidence card (shows grade, study count, summary):
`[cited-evidence site="haircited" ingredient="biotin" condition="hair-loss"]`
`[cited-evidence site="sleepcited" ingredient="melatonin" condition="insomnia" style="clinical" theme="dark"]`

Ingredient profile (full ingredient detail card):
`[cited-ingredient site="haircited" slug="biotin"]`
`[cited-ingredient site="gutcited" slug="probiotics" style="research" size="large"]`

Safety rating card:
`[cited-safety site="haircited" ingredient="biotin"]`
`[cited-safety site="braincited" ingredient="omega-3" theme="sepia"]`

**oEmbed (paste-and-go):**

Simply paste any CITED Health URL into a WordPress block editor paragraph and WordPress automatically renders the evidence widget:

`https://haircited.com/evidence/biotin/for/hair-loss/`
`https://sleepcited.com/ingredients/melatonin/`
`https://citedhealth.com/conditions/inflammation/`

**Sites covered:**

* [citedhealth.com](https://citedhealth.com) — Hub: all ingredients and conditions
* [haircited.com](https://haircited.com) — Hair health evidence
* [sleepcited.com](https://sleepcited.com) — Sleep science evidence
* [gutcited.com](https://gutcited.com) — Gut microbiome evidence
* [immunecited.com](https://immunecited.com) — Immune support evidence
* [braincited.com](https://braincited.com) — Cognitive health evidence
* [weightcited.com](https://weightcited.com) — Weight management evidence
* [heartcited.com](https://heartcited.com) — Cardiovascular evidence
* [skincited.com](https://skincited.com) — Skin health evidence

**Shortcode Attributes:**

| Attribute | Values | Default | Description |
|-----------|--------|---------|-------------|
| `site` | haircited, sleepcited, gutcited, immunecited, braincited, weightcited, heartcited, skincited, citedhealth | citedhealth | Which CITED site to pull data from |
| `ingredient` | any ingredient slug | (required) | Ingredient identifier (e.g. biotin, melatonin) |
| `condition` | any condition slug | (optional) | Condition for evidence widget (e.g. hair-loss) |
| `slug` | any ingredient slug | (required for cited-ingredient) | Ingredient for profile widget |
| `style` | modern, clinical, research | modern | Visual style |
| `theme` | light, dark, sepia, auto | auto | Color theme |
| `size` | compact, default, large | default | Widget size |

== Installation ==

**Method 1 — ZIP upload (recommended):**

1. Download `cited-health-embed.zip` from [widget.citedhealth.com](https://widget.citedhealth.com)
2. In your WordPress admin, go to Plugins > Add New > Upload Plugin
3. Upload the ZIP file and click Install Now
4. Activate the plugin

**Method 2 — Manual upload:**

1. Upload the `cited-health-embed` folder to `/wp-content/plugins/`
2. Activate the plugin through the Plugins menu in WordPress

**Usage:**

After activation, start using shortcodes in any post or page:

`[cited-evidence site="haircited" ingredient="biotin" condition="hair-loss"]`

Or paste a CITED Health URL directly into the block editor — it auto-embeds.

== Frequently Asked Questions ==

= Is the plugin free? =

Yes, the plugin is free and open source (MIT license). The CITED Health data it embeds is also freely available.

= Does it work with the Gutenberg block editor? =

Yes. You can use the Shortcode block to insert `[cited-evidence]` shortcodes. oEmbed also works natively — just paste a CITED Health URL into any paragraph block.

= Does it slow down my site? =

No. The embed script (~8KB gzipped) loads only when a shortcode or oEmbed is present on the page, and only once per CITED site used. It loads in the footer with `defer`.

= Can I control the appearance? =

Yes, use `style`, `theme`, and `size` attributes on any shortcode. The `auto` theme matches the visitor's OS dark/light mode preference.

= What are the Rich Snippets? =

Each evidence widget automatically injects [ClaimReview](https://schema.org/ClaimReview) JSON-LD into your page. This can enable Google Search to display rich snippets (evidence ratings) in search results for your post.

= Where can I get help? =

Visit [widget.citedhealth.com](https://widget.citedhealth.com) for documentation, or open an issue on [GitHub](https://github.com/citedhealth/cited-health-embed-wp).

== Screenshots ==

1. Evidence grade card showing Grade A for Biotin + Hair Loss
2. Ingredient profile card for Melatonin (clinical style)
3. Safety rating card (dark theme)
4. Shortcode in the WordPress block editor

== Changelog ==

= 1.0.0 =
* Initial release
* oEmbed support for all 9 CITED Health sites
* Shortcodes: [cited-evidence], [cited-ingredient], [cited-safety]
* 3 styles: modern, clinical, research
* 4 themes: light, dark, sepia, auto
* 3 sizes: compact, default, large
* ClaimReview JSON-LD rich snippet injection
* Scripts loaded from jsDelivr CDN (no bundled JS in plugin)

== Upgrade Notice ==

= 1.0.0 =
Initial release.
