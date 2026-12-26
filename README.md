# Willowmere Lawn Studio

![CI](https://github.com/Taje-P-A-Thomas/willowmere-lawn-studio-wordpress/actions/workflows/ci.yml/badge.svg)

WordPress plugin and design code for the Willowmere Lawn Studio site.

## Contents

- `willowmere-lawn-studio/` - the Willowmere Lawn Studio plugin (the site's main design and features: quote calculator, before/after slider, gallery, booking, reviews)
- `plugins/willowmere-enhancements/` - site enhancements: a search description and social preview tags, a "Concept site" note in the footer, and two different licensed photos (Unsplash License) in the gallery in place of the watermarked stock photo that showed twice. It also brings the gallery wording in line with the venue-hire site, and keeps the home hero subtitle readable on phones.
- `mu-plugins/zz-willowmere-refresh.php` - a lightweight refresh layered on top: button and card polish, contrast and mobile tap-target fixes, and a repair for the before/after slider and gallery, whose photos pointed at an image that was never uploaded. The repair swaps in self-contained SVG scenes (open lawn, then lawn set up with a marquee and string lights) for the slider and a working lawn photo already on the site for the gallery, so nothing shows broken. Keeps the green colour scheme and every feature.

## Install

Copy `willowmere-lawn-studio` into `wp-content/plugins/` and activate **Willowmere Lawn Studio** under Plugins, then copy `mu-plugins/zz-willowmere-refresh.php` into `wp-content/mu-plugins/`. Upload `plugins/willowmere-enhancements` as a zip under Plugins > Add Plugin > Upload and activate **Willowmere Gardens enhancements**. WordPress loads the mu-plugin automatically; it hooks late so its styles win, and touches no other file.

## Note

The real before/after and gallery photos were never uploaded to the host, so the refresh file supplies on-brand stand-ins. Replace them with real photos later by uploading them and pointing the slider/gallery at them.
