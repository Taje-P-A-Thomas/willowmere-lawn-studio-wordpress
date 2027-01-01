# Willowmere Gardens (concept WordPress site)

![CI](https://github.com/Taje-P-A-Thomas/willowmere-lawn-studio-wordpress/actions/workflows/ci.yml/badge.svg)

Custom WordPress code for **Willowmere Gardens**, a lawn venue for hire with an instant price calculator, a before-and-after slider and a booking enquiry form. It is a concept site: the business, people and details are made up, and it runs on sample data.

**Live site:** https://willowmere.42web.io

Designed and Developed by Tajé Pierre André Thomas.

## Features

- Instant hire price by event type, guest numbers, length of hire and add-ons, with a saving shown for longer hires
- Drag slider showing the lawn empty and set up
- Booking enquiry, refer-a-friend and contact forms with nonces; each saves an entry in WordPress and emails the team
- Event types with starting prices
- Reviews wall with a review form; new reviews wait for approval, and the rating badge matches the reviews
- Gallery of licensed photos (Unsplash License)
- Readable section labels, larger phone tap targets and a steadier page while images load
- Search description, social preview tags and a "Concept site" note on every page
- PayPal sandbox test checkout (no real money): an optional 25% hire deposit with PayPal (test) after a booking enquiry
- A dashboard widget, "at a glance": booking enquiries, referrals and reviews, with what is waiting in amber, what is done in green and what is closed in grey

## Stack

WordPress · PHP 7.4+ · JavaScript (vanilla, inline) · CSS · MySQL · InfinityFree hosting

## What's custom and what's stock

- **Custom (in this repo):** `willowmere-lawn-studio/willowmere-lawn-studio.php`, the Willowmere Lawn Studio plugin (the site's main features: shortcodes `[wm_services]`, `[wm_quote]`, `[wm_ba]`, `[wm_booking]`, `[wm_referral]`, `[wm_reviews]` and `[wm_contact]`); `plugins/willowmere-enhancements/` (search description and social preview tags, "Concept site" note, two licensed gallery photos in place of a watermarked stock photo that showed twice, gallery wording, readable hero subtitle and label on the dark home banner, rating badge and section labels); and `mu-plugins/zz-willowmere-refresh.php` (button and card polish, contrast and tap-target fixes, and self-contained SVG scenes for the slider in place of images that were never uploaded).
- **PayPal test checkout (in this repo):** `plugins/paypal-sandbox-checkout/`, a plugin that adds PayPal sandbox test payments (no real money); see [PayPal test checkout (sandbox)](#paypal-test-checkout-sandbox).
- **Stock (not in this repo):** WordPress itself, the site's theme and the other plugins installed on the host.

## Folder layout

```
willowmere-lawn-studio/
  willowmere-lawn-studio.php     main plugin
plugins/willowmere-enhancements/
  willowmere-enhancements.php    enhancements plugin
  willowmere-assets/             licensed gallery photos
plugins/paypal-sandbox-checkout/ PayPal test checkout plugin (sandbox only, no real money)
mu-plugins/
  willowmere-at-a-glance.php     the dashboard widget
  zz-willowmere-refresh.php      refreshed look (loads on its own)
tests/                           PHP tests (php tests/run.php)
phpcs.xml.dist                   PHPCS rules
composer.json, composer.lock     PHPCS and the WordPress standard
```

## Install

1. Copy `willowmere-lawn-studio/` into `wp-content/plugins/` and activate **Willowmere Lawn Studio** under Plugins.
2. Zip `plugins/willowmere-enhancements/`, upload it under Plugins > Add Plugin > Upload and activate **Willowmere Gardens enhancements**.
3. Copy `mu-plugins/zz-willowmere-refresh.php` into `wp-content/mu-plugins/` (and `mu-plugins/willowmere-at-a-glance.php`, the dashboard widget). WordPress loads it automatically; it hooks late so its styles win.
4. Optional: install `plugins/paypal-sandbox-checkout/` for PayPal test payments, as described under [PayPal test checkout (sandbox)](#paypal-test-checkout-sandbox).

## PayPal test checkout (sandbox)

`plugins/paypal-sandbox-checkout/` is a small plugin that adds **PayPal sandbox test payments**: no real money moves, it only ever talks to PayPal's sandbox, and every payment box says "Test only: PayPal sandbox, no real money. Pay with a PayPal sandbox buyer account." The same plugin runs on all of Taje's WordPress concept sites, and this repo's copy holds only the parts this site uses.

**What visitors see on this site**

- **Booking enquiry:** after the enquiry is sent, "Thanks, your enquiry is in!" is followed by "Hold your date: pay a 25% deposit (test)". The hire is worked out on the server from the event type, guests, length and add-ons with the plugin's own price lists (the same sums as the price calculator), and the deposit is 25% of it. Paying is optional; a paid deposit is noted on the enquiry in the dashboard.

Amounts are always worked out on the server from the site's own records (never taken from the browser). Prices in J$ are charged in US$ at a fixed demo rate, US$1 = J$155, and both amounts are shown. PayPal must report the payment as completed, in US$, for exactly that amount and reference before anything is marked paid, and each PayPal payment can be used only once. If the host can't reach PayPal, the visitor is told so and nothing is marked paid.

**Taje's steps**

1. **Install the plugin.** Zip the `plugins/paypal-sandbox-checkout/` folder (or use the ready-made `paypal-sandbox-checkout.zip`), then in WordPress go to **Plugins > Add New Plugin > Upload Plugin**, choose the zip, click **Install Now** and **Activate**. Until the keys are saved it does nothing visible: the site works exactly as before.
2. **Get sandbox keys.** On developer.paypal.com open **Apps & Credentials**, switch to **Sandbox**, and open (or create) an app. Copy its **Client ID** and **Secret**.
3. **Save them.** In WordPress go to **Settings > PayPal test checkout**, paste both and click **Save keys**. The secret is never shown again (the box just says it is saved). Click **Check connection**: "Connected" means this host can reach PayPal; "PayPal couldn't be reached from this host" means the host blocks calls out to PayPal, and the buttons would not work there.
4. **Test it** with a sandbox buyer (personal) account from **Testing Tools > Sandbox Accounts** on developer.paypal.com. Paid test payments are listed at the bottom of **Settings > PayPal test checkout**.

## Checks

```bash
composer install         # PHP_CodeSniffer with the WordPress coding standard
vendor/bin/phpcs         # WordPress-Extra rules on the custom code (see phpcs.xml.dist)
vendor/bin/phpcbf        # fixes formatting automatically
php tests/run.php        # the tests in tests/
```

GitHub Actions runs a PHP syntax check (PHP 7.4 and 8.3), PHPCS and the tests on every push to main and every pull request (the CI badge above). The tests check that every PHP file stops at once when it is opened directly. A further test checks the PayPal test checkout's money format, its J$ to US$ demo conversion and its check of PayPal's answer (completed, US$, exact amount, same reference).

## Notes

The real before/after photos were never uploaded to the host, so the refresh file supplies on-brand SVG stand-ins. Replace them with real photos later by uploading them and pointing the slider at them.

## Licence

GPL-2.0-or-later (GNU General Public License v2 or later). Copyright (c) 2026 Tajé Pierre André Thomas for his own code; see [LICENSE](LICENSE). Third-party files keep their own licences.
