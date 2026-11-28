# Language Switcher & Developer Guide

This guide covers frontend language switcher customization, template integration, shortcodes, developer hooks, and the built-in diagnostic logging system.

---

## 1. Language Switcher Integration Options

WGRank provides three distinct integration methods to match any website layout:

### Method 1: Floating Switcher Widget
A non-intrusive floating button that hovers over your website layout.
- Configure via **WGRank -> Settings -> Switcher Appearance**.
- **Positions:** Bottom Right (Default), Bottom Left, Top Right, Top Left.
- **Display Modes:**
  - **Flag + Name:** Shows the country flag with language title.
  - **Flag Only:** Minimalist flag-based dropdown.
  - **Name Only:** Clean textual selector.
- **Native Typography:** Languages display in their indigenous scripts (e.g., `العربية`, `हिंदी`, `日本語`, `Русский`, `Deutsch`).

### Method 2: Navigation Menu Integration
Automatically inject the switcher as an item in your primary WordPress menu:
1. Navigate to **WGRank -> Settings**.
2. Select your designated menu under **Menu Integration** (e.g., "Primary Menu" or "Header Navigation").
3. The switcher renders as a native dropdown item matching your theme's navigation typography and colors.

### Method 3: Shortcode API
Place the language switcher anywhere using the shortcode:

```text
[wgrank_switcher]
```

#### In Theme PHP Templates:
```php
<?php if (shortcode_exists('wgrank_switcher')) : ?>
    <div class="custom-header-language-selector">
        <?php echo do_shortcode('[wgrank_switcher]'); ?>
    </div>
<?php endif; ?>
```

### Method 4: Native Elementor Widget (New in v1.2.8)
When building layouts with Elementor, WGRank Translate provides a dedicated, native widget:
- In Elementor Editor, search for **WGRank Language Switcher** in the widget panel (under the "WGRank Multilingual" category).
- **Controls & Settings:**
  - **Style Selector:** Choose between `Flag + Language Name`, `Flag Only`, or `Language Name Only`.
  - **Responsive Alignment:** Independently set left, center, or right alignment for Desktop, Tablet, and Mobile screens.
  - **Live Visual Editor Preview:** Renders live flags and typography right inside the Elementor design canvas.
  - **Theme Builder Support:** Fully compatible with Elementor Pro Header, Footer, Popup, and Archive builder templates.

### Method 5: Native Gutenberg Block Editor & FSE (New in v1.2.7)
WGRank Translate integrates directly with the WordPress Gutenberg Block Editor:
- **`wgrank/language-switcher` Block:** Search for "WGRank Language Switcher" in the block inserter. Customize alignment and display styles in the block inspector sidebar. Works seamlessly in posts, pages, and Full Site Editing (FSE) block templates.
- **`wgrank/notranslate` Container Block:** Wrap any sensitive blocks, code snippets, copyright text, or trademarked brand names in the "Do Not Translate" container to prevent automatic AI translation.

#### In Page Builders:
Insert a **Shortcode Widget** in Elementor, Divi, Gutenberg, or Bricks and enter `[wgrank_switcher]`.

---

## 2. Developer Action & Filter Hooks

WGRank provides programmatic hooks for developers wishing to extend or customize plugin behavior:

### 1. Exclude Content from Translation (`notranslate`)
To prevent specific elements (such as brand names, trademarks, code snippets, or user IDs) from being translated, simply add the `notranslate` class to the HTML element:

```html
<span class="notranslate">WGRank Cloud TDN</span>
<code class="notranslate">$api_secret_key = "abc123xyz";</code>
```

### 2. Programmatically Clear WGRank Cache
You can trigger a complete or selective cache flush from your own custom code or deployment scripts:

```php
// Clear all cached language files
if (class_exists('WGRANK_Cache')) {
    WGRANK_Cache::get_instance()->clear_all_cache();
}

// Invalidate cache for a specific post after automated import
if (class_exists('WGRANK_Cache')) {
    WGRANK_Cache::get_instance()->purge_post_cache($post_id);
}
```

### 3. Get Active Language Code
Retrieve the ISO language code of the page currently being viewed:

```php
$current_lang = 'en'; // Default fallback
if (class_exists('WGRANK_Translator')) {
    $current_lang = WGRANK_Translator::get_instance()->get_current_language();
}
```

---

## 3. Diagnostic Debug System

When configuring high-traffic sites or complex server stacks (Nginx + LiteSpeed + Cloudflare), WGRank provides an isolated debugging engine ([`class-wgrank-debug.php`](file:///D:/github/wgrank-multilingual/includes/class-wgrank-debug.php)).

### Enabling Debug Mode:
1. Navigate to **WGRank -> Advanced Settings**.
2. Toggle **Debug Logging** to **ON**.
3. Save settings.

### What Gets Logged:
- Incoming request URI parsing and language prefix detection.
- Cache hit vs miss resolution.
- WGRank Cloud TDN handshake latency and response codes.
- Disk write permissions for `.html.gz` cache payloads.
- Background AJAX early sanitizer decisions.

### Log File Location:
Logs are saved securely outside public document roots or protected with `.htaccess` rules:
```text
/wp-content/uploads/wgrank-debug.log
```

---

## 4. Troubleshooting Common Scenarios

| Issue | Root Cause | Solution |
| :--- | :--- | :--- |
| **Language subdirectories (`/fr/`) return 404** | WordPress rewrite permalinks need refreshing | Go to **Settings -> Permalinks** in WordPress Admin and click **Save Changes**. Verify that your web server supports `mod_rewrite` (Apache) or proper `try_files` (Nginx). |
| **Cache not generating** | Directory permissions on `wp-content/uploads/` | Ensure your web server user (`www-data` or `nginx`) has write permissions (`chmod 755`) to create the `wgrank-cache/` directory. |
| **Changes to post not showing on translated page** | Stale cache entry | Edit and re-save the post in its original language, or click **Clear Cache** in **WGRank -> Advanced**. |
| **Cloudflare returns 520 / 524 on initial translation** | First-time translation of huge pages exceeding edge timeout | WGRank handles payload streaming in chunks. For extremely long articles, the first visit generates the cache; subsequent visits serve in < 40ms. |
