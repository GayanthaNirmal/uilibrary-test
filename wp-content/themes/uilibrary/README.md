# UILibrary WordPress Theme

Dark, glassy UI component / animation library theme. Fully server-rendered PHP
(no React) — SEO friendly out of the box.

## How it works

- **Every WordPress post = one component.** The post edit screen has a
  "UILibrary Component Code" box: paste HTML, CSS and JS, publish, and the
  component appears in the home gallery with a live preview.
- **Category** = the component's category chip. **Tags** = search keywords.
- **Views / Likes** = "starting" number you set in the meta box **+** real
  visitor activity (opening a preview counts a view once per browser per day;
  likes toggle per browser). Totals are visible in the Posts list table.
- **Demo content**: Tools → UILibrary Import creates the 13 bundled demo
  components (safe to run twice — existing ones are skipped).

## Quick setup

1. Appearance → Themes → Add New → Upload `uilibrary.zip` → Activate.
2. Settings → Permalinks → choose **Post name** → Save.
3. Create three pages — *About*, *Contact*, *Donate* — and assign their
   matching page template (About/Contact/Donate (UILibrary)) in the page
   editor's Template dropdown.
4. Appearance → Menus → create a menu (Home + the three pages), assign it to
   the **Primary Menu** location.
5. Settings → Reading → "Your homepage displays" can stay on **Latest posts**
   (the theme's front-page template is used automatically), or set a static
   front page if you prefer.
6. Tools → UILibrary Import → import demo components (optional).
7. Customize → UILibrary Settings → set your Buy Me a Coffee URL, contact
   email and social links.

## Files

- `front-page.php` — hero + searchable/sortable gallery
- `single.php` — component page (live preview + copyable code, crawlable)
- `page-templates/` — About / Contact / Donate templates
- `assets/js/aurora.js` — WebGL aurora background (vanilla, no dependencies)
- `assets/js/main.js` — gallery, modal, copy buttons, view/like tracking
- `assets/data/components.json` — demo components for the importer

Contact form messages are emailed to the address set in the Customizer
(defaults to the site admin email). For reliable delivery install an SMTP
plugin (e.g. WP Mail SMTP).

For SEO install Rank Math or Yoast — the theme outputs clean semantic markup
and lets the plugin manage titles/descriptions/sitemaps.
