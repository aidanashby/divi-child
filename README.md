# Divi Child

A lightweight child theme for [Divi](https://www.elegantthemes.com/gallery/divi/), providing custom colour variables, small styling tweaks, and standard WordPress performance/security hardening.

## Installation

1. Download or clone this repository.
2. Zip the `divi-child` folder, or upload its contents directly, into `wp-content/themes/divi-child/` on your WordPress site.
3. In **Appearance → Themes**, activate **Divi Child** (requires the parent **Divi** theme to also be installed).

## What it does

**`style.css`**
- Defines theme colour variables (`--dark-green`, `--green`, `--pink`, `--yellow`, `--orange`, `--light-grey`, `--light-green`), each with an accompanying `-rgb` variant for use in `rgba()`.
- Restyles text selection and the Divi scroll-to-top button using the theme colours.

**`functions.php`**
- Enqueues the parent Divi stylesheet followed by the child stylesheet.
- Adds `title-tag` and `post-thumbnails` theme support, and HTML5 markup support for core elements.
- Disables the WordPress emoji script, XML-RPC, jQuery Migrate, the WP version number, RSD/wlwmanifest `<head>` links, and self-pingbacks — standard performance/security cleanup.
- Unregisters Divi's built-in `project` post type (unused on this site).

## Requirements

- WordPress 6.0+
- PHP 7.4+
- The Divi parent theme

## Licence

GPLv2 or later — see [LICENSE](LICENSE).
