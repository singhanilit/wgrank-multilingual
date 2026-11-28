<p align="center">
  <a href="https://wgrank.com/" target="_blank">
    <img src="https://ps.w.org/wgrank-multilingual/assets/icon-256x256.png" alt="WGRank Translate - High Performance WordPress Translation Plugin" width="120" height="120">
  </a>
</p>

<h1 align="center">WGRank Translate: Enterprise-Grade WordPress Translation Plugin</h1>

<p align="center">
  <strong>An ultra-fast, edge-optimized WordPress translation plugin designed to help modern developers, agencies, and store owners translate WordPress with WGRank Plugin with sub-40ms TTFB, zero database bloat, and full Elementor & Gutenberg integration.</strong>
</p>

<p align="center">
  <a href="https://wordpress.org/plugins/wgrank-multilingual/"><img src="https://img.shields.io/badge/WordPress.org-wgrank--multilingual-blue.svg?logo=wordpress" alt="WordPress Plugin"></a>
  <a href="https://github.com/singhanilit/wgrank-multilingual/releases/tag/v1.2.8"><img src="https://img.shields.io/badge/Release-v1.2.8-blue.svg" alt="Latest Release v1.2.8"></a>
  <a href="https://wgrank.com/"><img src="https://img.shields.io/badge/Elementor-Native%20Widget-e00759.svg?logo=elementor" alt="Elementor Widget"></a>
  <a href="https://wgrank.com/"><img src="https://img.shields.io/badge/Gutenberg-FSE%20Blocks-21759b.svg?logo=wordpress" alt="Gutenberg Blocks"></a>
  <a href="https://wordpress.org/plugins/wgrank-multilingual/"><img src="https://img.shields.io/badge/WordPress-5.8--7.1-success.svg" alt="Tested up to WordPress 7.1"></a>
  <a href="https://wordpress.org/plugins/wgrank-multilingual/"><img src="https://img.shields.io/badge/PHP-7.4%20to%208.3-8892bf.svg" alt="PHP 7.4+ to 8.3"></a>
  <a href="http://www.gnu.org/licenses/gpl-2.0.txt"><img src="https://img.shields.io/badge/License-GPL%20v2%2B-orange.svg" alt="GPL License"></a>
  <a href="https://wgrank.com/"><img src="https://img.shields.io/badge/Cloud%20TDN-Active-brightgreen.svg" alt="Cloud TDN"></a>
</p>

<p align="center">
  <a href="https://wgrank.com/">🌐 Official Portal</a> •
  <a href="https://wgrank.com/translate/">⚡ Live Translation Sandbox</a> •
  <a href="https://wordpress.org/plugins/wgrank-multilingual/">🔌 WordPress.org SVN</a> •
  <a href="https://github.com/singhanilit/wgrank-multilingual/wiki">📖 Full Technical Wiki</a>
</p>

---

## ⚡ The New Standard: Why Developers Choose to Translate WordPress with WGRank Plugin

Legacy WordPress translation systems were engineered over a decade ago around a fundamental architectural flaw: **database row duplication**. When you run older plugins across 10 languages on a 2,000-post site, your database balloons with 20,000+ duplicate rows in `wp_posts` and hundreds of thousands of orphaned entries in `wp_postmeta` and taxonomy tables. This causes severe MySQL query lockups, memory exhaustion, and degraded Core Web Vitals.

**WGRank Translate is built on a modern edge-first philosophy:**
- **Zero Database Duplication:** The WordPress database remains 100% clean. Not a single extra row is created for translated content.
- **Static Payload Caching (`.html.gz`):** Translated documents are pre-compressed with gzip level 9 and served directly from disk.
- **Microsecond PHP Bypass:** The standalone [`serve-cache.php`](file:///D:/github/wgrank-multilingual/serve-cache.php) handler serves cached international traffic without loading `wp-load.php` or executing database queries.
- **Full DOM Interception:** Captures final rendered HTML, ensuring flawless compatibility with Elementor, Divi, Gutenberg, Bricks, and modern headless configurations.

---

## 📊 Developer Benchmarks: Legacy Plugins vs. WGRank Translate

| Metric / Feature | Legacy Translation Plugins (WPML, Polylang) | WGRank WordPress Translation Plugin |
| :--- | :--- | :--- |
| **Database Overhead** | High (Multiplies `wp_posts` & `wp_postmeta` by language count) | **Zero (0 extra rows in database)** |
| **Cached Page TTFB** | 400ms – 1,200ms (Bootstraps PHP & SQL on every hit) | **15ms – 38ms (Served directly via `.html.gz`)** |
| **Memory per Request** | 45MB – 128MB per pageview | **< 1MB on cache hits** |
| **Page Builder Compatibility** | Fragile (Breaks complex serialized JSON / block attributes) | **100% Agnostic (Full DOM tree interception)** |
| **Cache Compression** | Dynamic runtime compression per visitor | **Pre-compressed static Gzip storage** |
| **Crawler Loop Prevention** | Prone to indexing feed / sitemap loops | **Built-in technical endpoint shielding** |
| **Uninstall Impact** | Leaves massive orphaned database clutter | **Clean uninstall (Zero database residue)** |

---

## 🎨 Elementor & Gutenberg Integration (v1.2.8)

Developers and UI designers can now effortlessly control multilingual language switchers directly within visual page builders:

### 1. Dedicated Elementor Widget (`WGRANK_Elementor_Widget`)
- Located under the **"WGRank Multilingual"** widget panel in Elementor.
- Drag and drop into headers, sticky navigation bars, mobile menus, footers, and popups.
- **Three Display Styles:** `Flag + Name`, `Flag Only`, and `Name Only`.
- **Granular Responsive Alignment:** Independent alignment controls (Left, Center, Right) for Desktop, Tablet, and Mobile devices.
- **Live Visual Canvas Preview:** Real-time rendering of flag SVGs and typography inside the Elementor editor canvas.

### 2. Gutenberg Block Editor & Full Site Editing (FSE)
- **`wgrank/language-switcher` Block:** Native block with live inspector settings for theme builders using block-based themes (Twenty Twenty-Four, Ollie, Spectra).
- **`wgrank/notranslate` Container Block:** Wrap any sensitive blocks (pricing tables, legal disclaimers, code snippets, brand trademarks) to exempt them from AI translation.

---

## 🛠️ Developer Integration & API Quick Reference

### 1. Manual PHP Switcher Injection
For custom child themes, hooks, or header templates:

```php
<?php
// Embed the WGRank language switcher programmatically
if (shortcode_exists('wgrank_switcher')) {
    echo do_shortcode('[wgrank_switcher]');
}
?>
```

### 2. Shielding Elements from Translation
To prevent brand names, technical identifiers, or custom data strings from being altered, apply the standard `notranslate` CSS class:

```html
<!-- Text inside this container will remain in its original source language -->
<span class="notranslate">WGRank Cloud TDN</span>
<div class="notranslate">
    <code>curl -X POST https://api.example.com/v1/auth</code>
</div>
```

### 3. Programmatic Cache Purging
Trigger cache invalidation within custom deployment pipelines, WP-CLI scripts, or automated imports:

```php
// Clear the entire static cache across all languages
if (class_exists('WGRANK_Cache')) {
    WGRANK_Cache::get_instance()->clear_all_cache();
}

// Invalidate cache for a specific updated post ID
if (class_exists('WGRANK_Cache')) {
    WGRANK_Cache::get_instance()->purge_post_cache($post_id);
}
```

### 4. Detecting Active Language in Custom Code
```php
// Retrieve the active ISO language code (e.g. 'fr', 'es', 'de')
$active_language = 'en';
if (class_exists('WGRANK_Translator')) {
    $active_language = WGRANK_Translator::get_instance()->get_current_language();
}
```

---

## 🌐 International SEO Architecture

When you **WordPress translate with WGRank Plugin**, your site automatically complies with international search engine guidelines:

1. **Clean Subdirectory Routing:** 
   - Primary site stays at the canonical root (`https://example.com/`).
   - Translations map to clean directories (`https://example.com/fr/`, `https://example.com/es/`).
2. **Bi-Directional Hreflang Validation:**
   - Automatically injects RFC 8288 compliant `<link rel="alternate" hreflang="..." />` tags into `<head>`.
   - Includes mandatory `x-default` fallback pointing to the source language.
3. **Multiregional XML Sitemaps:**
   - Overhauled in v1.2.7 with native `xmlns:xhtml` namespace and `<xhtml:link rel="alternate" hreflang="..."/>` tags for Google Search Console compliance.
4. **Structured Data Localization:**
   - Translates embedded Schema.org JSON-LD structured data while strictly preserving technical schema types and numeric prices.
5. **Right-to-Left (RTL) Layout Engine:**
   - Automatically injects `dir="rtl"` and switches layout direction for Arabic (`ar`), Hebrew (`he`), Persian (`fa`), Urdu (`ur`), and Pashto (`ps`).

---

## 🛒 E-Commerce & Dynamic AJAX Safety

WGRank Translate includes an **Early Sanitizer Engine** ([`class-wgrank-translator.php`](file:///D:/github/wgrank-multilingual/includes/class-wgrank-translator.php)) that executes before plugins or themes bootstrap:
- **AJAX & REST Protection:** Strips language prefixes from `REQUEST_URI` and `HTTP_REFERER` for `admin-ajax.php` and `/wp-json/` calls, preventing 400 Bad Request errors.
- **Cart Fragment Rewriting:** Intercepts `woocommerce_add_to_cart_fragments` at priority 999 so mini-carts update dynamically without session loss.
- **Checkout & Payment Security:** Stripe, PayPal, Razorpay, and Klarna tokens and nonces remain completely unmutated.

---

## 🚀 High-Performance Server Configuration

### Apache (`.htaccess`)
WGRank automatically injects server rules into `.htaccess` to route cached `.html.gz` payloads directly to `serve-cache.php`:

```apache
# BEGIN WGRank Cache Direct Delivery
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteBase /

# Bypass cache for POST requests, query strings, and logged-in WordPress users
RewriteCond %{REQUEST_METHOD} !POST
RewriteCond %{QUERY_STRING} !.*=.*
RewriteCond %{HTTP:Cookie} !.*(comment_author_|wordpress_logged_in_|wp-postpass_).*

# Serve pre-compressed static payload if file exists on disk
RewriteCond %{DOCUMENT_ROOT}/wp-content/uploads/wgrank-cache/$1/index.html.gz -f
RewriteRule ^([a-z]{2,3}(-[a-zA-Z]{2,4})?/.*)$ /wp-content/plugins/wgrank-multilingual/serve-cache.php?wgrank_cache_file=$1/index.html.gz [L]
</IfModule>
# END WGRank Cache
```

### Nginx Direct Delivery (Zero-PHP Edge Serving)
For VPS or dedicated Nginx servers, deliver cached `.html.gz` files with zero PHP execution:

```nginx
location ~ ^/([a-z]{2,3}(?:-[a-zA-Z]{2,4})?)/(.*)$ {
    set $wgr_lang $1;
    set $wgr_path $2;
    set $cache_file "/wp-content/uploads/wgrank-cache/$wgr_lang/$wgr_path/index.html.gz";

    if (-f $document_root$cache_file) {
        add_header Content-Encoding gzip;
        add_header X-WGR-Cache "HIT-NGINX-DIRECT";
        add_header Vary "Accept-Encoding";
        default_type text/html;
        rewrite ^.*$ $cache_file break;
    }

    try_files $uri $uri/ /index.php?$args;
}
```

---

## 📦 Developer Installation & Workflow

### Clone into Plugins Directory
```bash
cd wp-content/plugins/
git clone https://github.com/singhanilit/wgrank-multilingual.git
```

### Activate via WP-CLI
```bash
wp plugin activate wgrank-multilingual
```

---

## 📚 Technical Documentation & Deep Dives

Visit our comprehensive GitHub Wiki chapters:

- **[🏠 Documentation Index](https://github.com/singhanilit/wgrank-multilingual/wiki/Home)**
- **[🏗️ Architecture & Core Engine](https://github.com/singhanilit/wgrank-multilingual/wiki/Architecture-and-Core-Engine)**: Request lifecycle, DOM interception, and cloud edge communication.
- **[⚡ Static Caching & Performance](https://github.com/singhanilit/wgrank-multilingual/wiki/Static-Caching-and-Performance)**: Microsecond delivery mechanics and purge hooks.
- **[🔍 Multilingual SEO & Sitemaps](https://github.com/singhanilit/wgrank-multilingual/wiki/Multilingual-SEO-and-Sitemaps)**: Canonical normalization, sitemaps, and Hreflang.
- **[🛒 WooCommerce & Dynamic AJAX](https://github.com/singhanilit/wgrank-multilingual/wiki/WooCommerce-and-Dynamic-AJAX)**: Session state isolation and cart fragment handling.
- **[🎨 Switcher & Developer Guide](https://github.com/singhanilit/wgrank-multilingual/wiki/Language-Switcher-and-Developer-Guide)**: Elementor widget options, Gutenberg blocks, and diagnostic debugging.

---

## 👨‍💻 Project Maintainer

Maintained and developed by **[Anil Singh](https://github.com/singhanilit)**.
- GitHub: [@singhanilit](https://github.com/singhanilit)
- Website: [wgrank.com](https://wgrank.com/)

---

## 📄 License

Distributed under the **GNU General Public License v2 or later (GPL-2.0+)**. See [GNU GPL v2](http://www.gnu.org/licenses/gpl-2.0.txt) for details.
