# Willowmere Gardens (concept WordPress site)

![CI](https://github.com/Taje-P-A-Thomas/willowmere-lawn-studio-wordpress/actions/workflows/ci.yml/badge.svg)

Custom WordPress code for **Willowmere Gardens**, a lawn venue for hire with an instant price calculator, a before-and-after slider and a booking enquiry form. It is a concept site: the business, people and details are made up, and it runs on sample data.

**Live site:** https://willowmere.42web.io

Built by Taje Thomas.

## Features

- Instant hire price by event type, guest numbers, length of hire and add-ons, with a saving shown for longer hires
- Drag slider showing the lawn empty and set up
- Booking enquiry, refer-a-friend and contact forms with nonces; each saves an entry in WordPress and emails the team
- Event types with starting prices
- Reviews wall with a review form; new reviews wait for approval, and the rating badge matches the reviews
- Gallery of licensed photos (Unsplash License)
- Readable section labels, larger phone tap targets and a steadier page while images load
- Search description, social preview tags and a "Concept site" note on every page

## Stack

WordPress · PHP 7.4+ · JavaScript (vanilla, inline) · CSS · MySQL · InfinityFree hosting

## What's custom and what's stock

- **Custom (in this repo):** `willowmere-lawn-studio/willowmere-lawn-studio.php`, the Willowmere Lawn Studio plugin (the site's main features: shortcodes `[wm_services]`, `[wm_quote]`, `[wm_ba]`, `[wm_booking]`, `[wm_referral]`, `[wm_reviews]` and `[wm_contact]`); `plugins/willowmere-enhancements/` (search description and social preview tags, "Concept site" note, two licensed gallery photos in place of a watermarked stock photo that showed twice, gallery wording, readable hero subtitle on phones, rating badge and section labels); and `mu-plugins/zz-willowmere-refresh.php` (button and card polish, contrast and tap-target fixes, and self-contained SVG scenes for the slider in place of images that were never uploaded).
- **Stock (not in this repo):** WordPress itself, the site's theme and the other plugins installed on the host.

## Folder layout

```
willowmere-lawn-studio/
  willowmere-lawn-studio.php     main plugin
plugins/willowmere-enhancements/
  willowmere-enhancements.php    enhancements plugin
  willowmere-assets/             licensed gallery photos
mu-plugins/
  zz-willowmere-refresh.php      refreshed look (loads on its own)
tests/                           PHP tests (php tests/run.php)
phpcs.xml.dist                   PHPCS rules
composer.json, composer.lock     PHPCS and the WordPress standard
```

## Install

1. Copy `willowmere-lawn-studio/` into `wp-content/plugins/` and activate **Willowmere Lawn Studio** under Plugins.
2. Zip `plugins/willowmere-enhancements/`, upload it under Plugins > Add Plugin > Upload and activate **Willowmere Gardens enhancements**.
3. Copy `mu-plugins/zz-willowmere-refresh.php` into `wp-content/mu-plugins/`. WordPress loads it automatically; it hooks late so its styles win.

## Checks

```bash
composer install         # PHP_CodeSniffer with the WordPress coding standard
vendor/bin/phpcs         # WordPress-Extra rules on the custom code (see phpcs.xml.dist)
vendor/bin/phpcbf        # fixes formatting automatically
php tests/run.php        # the tests in tests/
```

GitHub Actions runs a PHP syntax check (PHP 7.4 and 8.3), PHPCS and the tests on every push to main and every pull request (the CI badge above). The tests check that every PHP file stops at once when it is opened directly.

## Notes

The real before/after photos were never uploaded to the host, so the refresh file supplies on-brand SVG stand-ins. Replace them with real photos later by uploading them and pointing the slider at them.

## Licence

GPL-2.0-or-later (GNU General Public License v2 or later). Copyright (c) 2026 Tajé Pierre André Thomas for his own code; see [LICENSE](LICENSE). Third-party files keep their own licences.
