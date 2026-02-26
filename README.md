# WordPress page bootstrap

This repository includes a must-use plugin that creates these pages automatically on first run:

- Home
- About Us
- Contact

## File

- `wp-content/mu-plugins/site-pages-bootstrap.php`

## How to use

1. Copy this repository content into your WordPress root (or copy just the MU plugin file into `wp-content/mu-plugins/`).
2. Load your site once as an admin or visitor.
3. The plugin creates missing pages and sets **Home** as the static front page.

The plugin runs once and records completion in the `site_pages_bootstrap_done` option.
