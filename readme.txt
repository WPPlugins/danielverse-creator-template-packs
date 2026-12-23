=== DanielVerse Creator Template Packs ===
Contributors: danielenglish19960118
Tags: video, templates, animation, charts, creator
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

58 animated cards, hooks, charts and timelines for creators. Edit in wp-admin, insert with a shortcode, export HTML for OBS or recording.

== Description ==

Stop filming a talking head over a blank screen. DanielVerse Creator Template Packs gives you 58 ready-made animated templates inside WordPress: pick a template in the admin screen, change the words or the numbers, watch it animate, then copy a shortcode into any post or page — or copy/download standalone HTML you can record full-screen, add to OBS as a browser source, or drop into your editing workflow.

All 58 templates are free and fully usable in this plugin. Nothing is locked behind a license key or payment.

**Pack A — Knowledge, Teaching & SaaS (18 templates)**

For English teachers, knowledge YouTubers, indie developers, and consultants who explain ideas on camera: kinetic typography, vocabulary cards, Before vs. After and other comparisons, 3-step and 5-step breakdowns, animated checklists, and browser/app/SaaS mockup frames for product demos.

**Pack B — Short-Video Hooks, Badges & Transitions (24 templates)**

For Reels, Shorts, and TikTok creators who need the first three seconds to land: hook titles, pop-up badges including progress bars and pro tips, and transition previews including whip, zoom, glitch, and flash.

**Pack C — Faceless Channel Story & Data Visuals (16 templates)**

For faceless YouTube and TikTok channels, finance and tech explainers, and podcast clip editors: article highlight reveal, news and quote frames, animated bar/line/growth/ranking charts, and scrolling timelines.

**Features**

* Search all 58 templates, or filter by Pack A, B, or C, in the DanielVerse Templates admin screen
* Live animated preview as you type
* Edit titles, body text, list items, chart numbers and labels, and accent color
* Copy a ready-made shortcode, copy standalone HTML, or download an .html file
* Shortcode rendering on the front end with CSS animations; the stylesheet loads only on pages that use the shortcode
* No account, no network calls, no tracking, and no data collection

**Shortcode**

`[dvctp_template id="a-kinetic-word" title="Core concept" body="One sentence viewers remember" accent="#f59e0b"]`

Supported attributes: `id`, `title`, `body`, `items` (separated by `|`), `numbers` and `labels` (separated by `,`), `accent`, `percent`, `unit`, `source`, `highlight`, `url`, `left_title`, `left_body`, `right_title`, `right_body`. The admin screen builds the shortcode for you, so you rarely need to type attributes by hand.

**Please read before you install**

* These are animated HTML/CSS templates, not native Premiere Pro, CapCut, or DaVinci Resolve presets. You record them, stream them through OBS, embed them with the shortcode, or export the HTML.
* Template names and default text are primarily Traditional Chinese, with English template names. The admin interface is in English and translation-ready.
* Sound cues are marked with placeholders only; no audio files are included.
* Mockup frames are display frames — you overlay your own screen recording.

Separate commercial editions of these packs for Obsidian, Opera, and Firefox are sold by the author. They are not required to use this WordPress plugin, and no feature in this plugin depends on them.

== Installation ==

1. Upload the plugin folder to `/wp-content/plugins/`, or install it from the WordPress.org plugin directory.
2. Activate the plugin through the Plugins screen in WordPress.
3. Go to DanielVerse Templates in the admin menu, pick a template, edit it, and copy the shortcode.
4. Paste the shortcode into any post or page. To use a card in a video instead, copy or download the standalone HTML and record it or add it to OBS as a browser source.

== Frequently Asked Questions ==

= Do I need video-editing software? =

No. Embed the card with the shortcode, record it full-screen, add the exported HTML to OBS as a browser source, or export it into the editor you already use.

= Is this a preset pack for Premiere or CapCut? =

No. It is animated HTML/CSS you embed, record, or export. If you need native editor presets, this is not that.

= Can I change the colors and text? =

Yes. Titles, body text, list items, chart numbers and labels, and the accent color are all editable, with a live preview in the admin screen.

= Does it collect my data? =

No. The plugin makes no network requests and contains no analytics, advertising, or tracking code. It stores no options and no user data.

= Is anything locked behind payment? =

No. All 58 templates are fully usable in this plugin under the GPL. Separate commercial editions for other platforms (Obsidian, Opera, Firefox) are sold by the author and are optional.

= Who can use the admin screen? =

Users who can edit posts (authors and above). The screen is a content-creation tool; it changes no site settings and stores nothing.

== Screenshots ==

1. Pack A kinetic typography card — pick a template, edit the words, preview the animation instantly.
2. Pack B short-video hook title — hooks and badges for the first three seconds.
3. Pack C animated chart — type your numbers and the chart animates itself. Export HTML for OBS or recording.

== Changelog ==

= 1.0.1 =
* Prefixed the shortcode as [dvctp_template], corrected the Contributors username, and removed the unneeded load_plugin_textdomain() call.

= 1.0.0 =
* Initial release: 58 animated templates in three packs, admin template picker with live preview, shortcode rendering, copy/download standalone HTML.

== Upgrade Notice ==

= 1.0.1 =
Shortcode renamed to [dvctp_template] for prefix compliance.
