# Quick Quote Chatbot — V4

A premium static chatbot widget for limousine and transportation services.

## Structure

```
quickcodeV4/
├── quick-quote.php          — Plugin entry point
├── uninstall.php            — Cleanup on uninstall
├── config/db.php            — Database schema
├── includes/                — Backend PHP classes
├── admin/                   — WP Admin panel (views, css)
├── public/                  — Frontend widget (css, js, views)
└── assets/                  — Shared static resources
```

## Usage

1. Upload the plugin to `wp-content/plugins/quickcodeV4/`
2. Activate via WordPress admin
3. The chatbot widget appears automatically in the footer
4. Or use shortcode: `[qq_chatbot]`

## Static Demo

Open `index.html` in a browser to preview the widget without WordPress.
