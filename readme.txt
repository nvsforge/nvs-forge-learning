=== NVS Forge Learning ===
Contributors: nvsforge
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Version: 1.0.45
License: GPL-3.0-or-later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

A classic theme for education, business and WooCommerce websites.

== Description ==
Customizable header, navigation, typography, footer and optional WooCommerce presentation. WooCommerce is not required for general website layouts.

== Installation ==
Upload the theme under Appearance > Themes and activate it. Configure appearance using the Customizer. Back up existing settings before changing themes.

== Copyright ==
NVS Forge Learning, copyright 2026 NVS Forge. Derived from Polestar by Puro. See UPSTREAM-NOTICES.txt for third-party attribution and LICENSE for license terms.

== Privacy ==
External Google Fonts are disabled by default. Administrators may explicitly enable them in the typography settings; Google may receive visitor IP addresses. Without external loading, unavailable fonts use system fallbacks. Local Font Awesome assets do not require external requests.

== Changelog ==
= 1.0.45 =
* Add an optional GitHub profile URL under Social Media for the top bar and footer.

= 1.0.44 =
* Use the installed WooCommerce product review metadata template and style the review date in CSS.

= 1.0.43 =
* Remove the unused legacy skip-link scripts and empty editor asset callback. No changes to theme settings or layouts.

= 1.0.42 =
* Use native skip-link focus and reduce repeated responsive typography CSS in content and editor views.
= 1.0.41 =
* Improve mobile menu keyboard focus, Escape behavior, submenu labels and expanded state. Bind link handlers once.
= 1.0.40 =
* Apply responsive content sizes by default and share typography with the block editor. Preserve explicit sizes and the external fonts preference.
= 1.0.39 =
* Refresh the Instructor profile pattern with an editable initials panel and a responsive biography layout.
= 1.0.38 =
* Resolve the Customizer preview script through the parent theme URI and declare its jQuery dependency.

= 1.0.37 =
* Use the theme text domain for catalog labels and check simple product availability before adding a separate details link.

= 1.0.36 =
* Prevent duplicate block palette and typography CSS when WordPress collects editor iframe assets.

= 1.0.35 =
* Scope order-received styles to page content to prevent header spacing conflicts.
= 1.0.34 =
* Let descriptions use the full catalog text column.

= 1.0.33 =
* Preserve WooCommerce short description formatting in catalog rows.

= 1.0.32 =
* Keep middle-dot separators from wrapping onto the next line in shop descriptions.

= 1.0.31 =
* Add a responsive catalog list with short descriptions and visible product actions. The shop grid remains available in the Customizer.

= 1.0.30 =
* Remove default header and sticky header sentinel bottom spacing on the WooCommerce shop archive.

= 1.0.29 =
* Preserve multidimensional Customizer root values in the accent color filter and validate scalar palette colors.

= 1.0.26 =
* Load WooCommerce icon fonts from the active plugin instead of bundling copies.
* Update third-party attribution.

= 1.0.25 =
* Reorganize upstream notices and remove obsolete screenshot and TGM inventory entries.
* Preserve outstanding license verification disclosures.

= 1.0.24 =
* Update theme presentation URL and screenshot for publication preparation.
* Preserve the v1.0.22 functionality and settings.

= 1.0.22 =
* Remove duplicate main script, declare FitVids dependency and guard optional FlexSlider initialization.
* Use consistent theme asset versions and honor SCRIPT_DEBUG for library scripts.

= 1.0.21 =
* Improve keyboard access, search labels, mobile menu state and focus indicators.

= 1.0.20 =
* Use native WooCommerce upsell and additional information templates.
* Preserve four-column upsells and suppress the additional information heading via a filter.
* Correct product search field label association and escaping.

= 1.0.19 =
* Validate Quick View IDs strictly and escape gallery image URLs.
* Clarify bundled resource licensing inventory and unresolved provenance checks.

= 1.0.18 =
* Require explicit opt-in for external Google Fonts and correct the font request subset parameter.
* Identify bundled Font Awesome version from font metadata.

= 1.0.17 =
* Move footer social icons above copyright and refine spacing and color inheritance.

= 1.0.16 =
* Centralize social profiles and add top bar and footer icons.

= 1.0.15 =
* Add global appearance inheritance and optional store overrides.

= 1.0.14 =
* Consolidate Customizer color and typography controls, store header controls, and global palette activation.

= 1.0.13 =
* Consolidate global accent and editor presets; retain legacy color compatibility.

= 1.0.12 =
* Consolidated color controls and shared palette for block styles and new patterns.

= 1.0.11 =
* Synchronize Customizer swatches and Gutenberg palette with saved brand colors.

= 1.0.10 =
* Added optional native custom header background image controls.

= 1.0.9 =
* Added 21 optional native Gutenberg block styles.

= 1.0.8 =
* Harden page settings input validation and public product quick view access.
* Document inherited Google Fonts loading.

= 1.0.7 =
* Add eight native Gutenberg patterns in the NVS Forge Patterns category.

= 1.0.6 =
* Correct wide block alignment and scope full-width breakout to top-level content.

= 1.0.5 =
* Align theme name, directory and text domain with directory naming requirements.
* Rename custom PHP functions to use the nvs_forge_ prefix.
* Update documentation and legacy settings migration.
