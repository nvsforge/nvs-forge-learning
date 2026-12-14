# NVS Forge Learning

A classic WordPress theme for educators, training providers, and businesses. Customize your site in the WordPress Customizer, build pages with the block editor, and add a WooCommerce store when you need one.

[Theme overview](https://nvsforge.com/themes/nvs-forge-learning/) · [Documentation](https://nvsforge.com/documentation/learning-theme/) · [Child theme](https://nvsforge.com/themes/nvs-forge-learning-child/) · [Support](https://nvsforge.com/support/)

![NVS Forge Learning WordPress theme preview](screenshot.png)

## What’s included

- **Eight block patterns** for a hero section, features, course overview, instructor profile, pricing, testimonials, FAQs, and a call to action.
- **Site branding** with a custom logo, colors, and typography.
- **Navigation and layout options** for the header, top bar, sidebars, and footer widgets.
- **Social profiles** shared between the top bar and footer. Leave a profile URL blank to hide its icon.
- **WooCommerce styling** for stores that sell courses, services, or other products.

## Requirements

| Component | Requirement |
| --- | --- |
| WordPress | 6.2 or later |
| PHP | 7.4 or later |
| WooCommerce | Optional for general sites |
| Forge LMS | Optional for course delivery. Requires WooCommerce. |

The theme controls how your site looks. To enroll students through WooCommerce, track lesson progress, or add graded quizzes, install [NVS Forge Learning for WooCommerce](https://github.com/nvsforge/nvs-forge-lms) separately.

## Installation

1. Back up your site and existing theme settings.
2. Download the installable theme ZIP from the [theme page](https://nvsforge.com/themes/nvs-forge-learning/). Keep the ZIP intact.
3. In WordPress, open **Appearance → Themes → Add New Theme → Upload Theme**.
4. Select the ZIP, click **Install Now**, and activate **NVS Forge Learning**.

### Installing from Git

From the root of a WordPress installation, run this command if the destination folder does not already exist.

```sh
git clone https://github.com/nvsforge/nvs-forge-learning.git wp-content/themes/nvs-forge-learning
```

Activate the theme under **Appearance → Themes**. Keep the folder name `nvs-forge-learning` so the child theme can find its parent.

## Build your first course page

1. Open **Appearance → Customize** to set your logo, colors, typography, and navigation.
2. Create a page in the WordPress block editor. Open the block inserter and select **Patterns → NVS Forge Patterns**.
3. Start with the course overview, add an instructor profile and FAQs, then link the call to action to your enrollment page.
4. Preview the page on desktop and mobile before publishing.

### New in 1.0.45

To add a GitHub icon, open **Appearance → Customize → Social Media** and enter your GitHub profile URL. Enable social icons in the top bar, footer, or both. See the [changelog](readme.txt) for earlier releases.

## Customization and privacy

Use the [NVS Forge Learning Child theme](https://nvsforge.com/themes/nvs-forge-learning-child/) for custom PHP or template overrides. Keep the parent theme installed and activate the child theme so parent updates preserve your changes.

Font Awesome assets are served locally. External Google Fonts are disabled by default. If enabled in the typography settings, visitors’ browsers may share their IP addresses with Google when requesting fonts.

## License and credits

Copyright © 2026 [NVS Forge](https://nvsforge.com/). Released under the [GNU General Public License v3.0 or later](LICENSE) (`GPL-3.0-or-later`).

Derived from Polestar by Puro. See [third-party credits and licenses](UPSTREAM-NOTICES.txt).
