=== SWG Theme ===
Contributors: LadyBogit
Tags: star-wars-galaxies, gaming, responsive, dark-mode, custom-admin
Requires at least: 5.0
Tested up to: 6.9
Requires PHP: 8.0
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A comprehensive WordPress theme for Star Wars Galaxies communities.

== Description ==

SWG Theme provides a responsive, customizable Star Wars Galaxies community
layout for WordPress. It includes custom navigation areas, sidebars, galleries,
dark mode, comments, content templates, PWA support, administrator tools,
performance options, security settings, social features, and plugin integrations.

= Key Features =

* Fixed top, side, and footer navigation areas
* Responsive column and full-page layouts
* Gallery sidebar with configurable fixed slider height
* Dark mode with transparent page surfaces and readable text
* Custom page, post, archive, search, 404, attachment, and full-page templates
* Category, tag, author, and date archive fallbacks
* Page sidebar, gallery sidebar, and footer sidebar widget areas
* WordPress comments and comment form
* Breadcrumbs, post reading time, post views, and social sharing
* Gutenberg, block styles, editor styles, theme.json, and wide alignment support
* WooCommerce, Elementor, Jetpack, WPML, BuddyPress, EDD, CF7, Gravity Forms,
  bbPress, Ultimate Member, wpForo, and SWG Auth compatibility
* PWA manifest, service worker, and offline page
* RTL stylesheet and translation-ready text
* Administrator-only developer tools and System Information page
* PHP Information panel inside a contained WordPress admin box
* Security headers, login controls, database tools, and cache controls
* Performance controls, lazy loading, critical CSS, and asset optimization

= Administrator Tools =

Administrators have access to Theme Options, System Information, performance,
security, integrations, membership, UX, SEO, and custom admin tools.

The developer footer and debug toolbar are available only to users with the
`manage_options` capability. The System Information page provides environment,
WordPress, PHP, database, theme feature, and PHP configuration details.

= Virtual Pages =

The theme is designed to work with virtual/plugin pages. Gallery and sidebar
areas remain available on virtual routes, with a gallery fallback when no
custom slideshow image is available.

== Installation ==

1. Upload the `swgtheme` folder to `/wp-content/themes/`.
2. Activate SWG Theme from **Appearance > Themes**.
3. Create or assign menus for Top Menu, Side Menu, and Footer Menu locations.
4. Assign widgets to Page Sidebar, Gallery Sidebar, and Footer Sidebar.
5. Configure slider, dark mode, text, and layout settings under the theme options.

== Frequently Asked Questions ==

= How do I access theme settings? =

Administrators can use **SWG Theme** in the WordPress admin bar or open
**Appearance > Theme Options**.

= How do I remove the automatic side menu page list? =

The theme does not create a fallback list of every WordPress page when the
Side Menu location has no assigned menu. Assign a menu to **Side Menu Location**
for a custom sidebar menu.

= How do I change the gallery height? =

Set **Slider Height** on the SWG Slideshow widget. The active gallery uses a
fixed 400px default and scales images with `object-fit: cover`.

= Why are some tools hidden? =

Developer and administrator tools are restricted to users with the
`manage_options` capability.

= Does the theme support RTL? =

Yes. The theme enqueues `rtl.css` when WordPress is in RTL mode.

= Does the theme support PWA installation? =

Yes. The theme includes `manifest.json`, `/sw.js`, and `/offline.html`.

== Changelog ==

= 1.0.0 - Maintenance updates =

* Fixed undefined comment template variables and removed the missing custom
  comment callback.
* Replaced undefined comment arguments and ensured virtual posts do not render
  comments.
* Added a fixed 400px gallery height and full-width image scaling.
* Added a gallery fallback for virtual/plugin pages.
* Made gallery, column, and page surfaces transparent where intended while
  preserving dark-mode fills.
* Added symmetric left and right page spacers.
* Removed the beveled/ridge borders and replaced them with clean red borders.
* Fixed top-menu text centering and vertical alignment.
* Added inline, vertical top-menu dropdown positioning beneath each host item.
* Removed the automatic WordPress page list from an unconfigured side menu.
* Removed the duplicate scroll-to-top implementation.
* Restricted developer footer, debug toolbar, and developer admin tools to
  `manage_options` administrators.
* Removed the duplicate sticky footer implementation.
* Fixed the footer copyright markup and removed stale footer footer calls.
* Added a matching `<main>` landmark and removed nested `<main>` markup.
* Fixed duplicate mobile-menu IDs.
* Added root PWA service worker and offline page paths.
* Added `data:` support to the default font Content-Security-Policy.
* Added and registered the `swg-system-info` System Information admin page.
* Added an administrator-only PHP Information box to System Information.
* Isolated and constrained `phpinfo()` output inside the WordPress admin layout.
* Changed the WordPress theme name to **SWG Theme**.
* Fixed archive pagination and removed duplicate `get_footer()` calls.
* Added **Full Page** page-template metadata.
* Added category, tag, author, date, attachment, and sidebar fallbacks.
* Added RTL stylesheet support and a translations directory.
* Updated PHP requirements to 8.0.
* Left the legacy `trunk/` directory unchanged.

= 1.0.0 =

* Initial release with extensive theme, admin, security, performance,
  integration, gallery, membership, and design features.

= Previous historical releases =

= 0.5.1 =
* Fixed side-menu sub-menu CSS.

= 0.5.0 =
* Finished the top-menu sub-menu level.
* Started side-menu and footer-menu sub-menu work.

= 0.4.1 =
* Added footer menu CSS.

= 0.4.0 =
* Added the footer menu and footer sidebar.

= 0.3.4 =
* Fixed the search bar location and header z-index.

= 0.3.3 =
* Cleaned up CSS.

= 0.3.2 =
* Adjusted the search bar size and location.

= 0.3.1 =
* Adjusted the SWG logo/image position.

= 0.3.0 =
* Added the built-in gallery, gallery sidebar, and gallery backend.

= 0.2.0 =
* Fixed the search page and added the search bar.

= 0.1.4 =
* Fixed wrappers and moved the bottom bar into the wrapper.

= 0.1.3 =
* Updated page headers, side-menu spacing, and read-more styling.

= 0.1.2 =
* Updated archive alignment and added the about-page template.

= 0.1.1 =
* Removed text shadows and duplicate comment markup.

== Upgrade Notice ==

= 1.0.0 =

This maintenance update improves comment rendering, virtual-page galleries,
menu behavior, PWA paths, admin diagnostics, responsive layout, and DOM markup.
Clear browser cache and WordPress caches after upgrading.

== Credits ==

* Theme developed by LadyBogit
* Designed for Star Wars Galaxies gaming communities

== Support ==

Use the theme documentation or the theme administrator tools for diagnostics
and support.

== License ==

This theme is licensed under GPLv2 or later.
