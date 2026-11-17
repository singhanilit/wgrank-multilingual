# Architecture & Core Engine

WGRank Translate is built upon an edge-oriented, zero-database-bloat philosophy. Unlike legacy WordPress translation plugins that duplicate entire database tables for each enabled language, WGRank operates as a high-performance **hybrid edge proxy and static caching system**.

---

## 1. Request Lifecycle & DOM Interception

Traditional plugins attempt to filter WordPress at the database query level (`get_the_content`, `the_title`, `pre_get_posts`). While this works for standard blog posts, it frequently breaks complex page builders (Elementor, Divi, Bricks, Gutenberg blocks) that store serialized layout objects, custom widgets, and inline dynamic styles.

### The Interception Flow:

```text
Visitor Requests URL (e.g. /fr/about-us/)
       │
       ▼
Rewrite Rule Detects '/fr/' Language Prefix
       │
       ▼
Check Static Disk Cache: /uploads/wgrank-cache/fr/about-us/index.html.gz
   ├── [FOUND] ──> Served Directly via serve-cache.php (Bypasses WordPress Core, < 40ms TTFB)
   │
   └── [MISSING] ─> Bootstrap WordPress Runtime
                         │
                         ▼
                   Capture Output Buffer at 'template_redirect' (Priority 1)
                         │
                         ▼
                   Theme & Plugins Render Full HTML Document
                         │
                         ▼
                   Close Buffer & Pass DOM to WGRANK_Translator
                         │
                         ▼
                   Parse Text Nodes, Attributes & Schema.org JSON-LD
                         │
                         ▼
                   Dispatch Payload to WGRank Cloud TDN (Neural AI Engine)
                         │
                         ▼
                   Inject RTL Attributes (if target is Arabic, Hebrew, Urdu, etc.)
                         │
                         ▼
                   Rewrite Internal Links to Match Active Language
                         │
                         ▼
                   Compress to Static .html.gz & Stream to Browser
```

By intercepting the **final HTML response**, WGRank translates everything rendered on the screen:
- Header, Footer, and Navigation Menus
- Page builder components, shortcodes, and accordions
- Modal popups and checkout notices
- Meta titles, OpenGraph tags, and Twitter cards
- Inline JSON-LD structured data (Schema.org)

---

## 2. Zero-Database-Bloat Architecture

In standard multilingual setups (like WPML or Polylang), adding 10 languages to a site with 1,000 articles instantly creates:
- **10,000 extra rows** in `wp_posts`
- **50,000+ extra rows** in `wp_postmeta`
- Massive bloat in `wp_term_relationships` and taxonomy tables
- High risk of query locking, cache thrashing, and elevated memory exhaustion

### The WGRank Approach:
WGRank leaves the WordPress database completely unmodified:
- **Zero new rows** in `wp_posts` or `wp_postmeta`.
- The database remains fast, lean, and dedicated solely to original source content.
- All translations live as **Gzip-compressed static files** on your server's filesystem under `wp-content/uploads/wgrank-cache/`.
- If you ever uninstall or disable the plugin, your database contains zero residue or orphaned tables.

---

## 3. Neural AI & WGRank Cloud TDN Handshake

WGRank offloads the heavy computational load of language translation to the **WGRank Translation Delivery Network (TDN)**:

1. **Payload Extraction:** The local plugin parses the DOM, extracts translatable text segments, and builds a serialized payload while preserving HTML tags, IDs, and classes.
2. **Cloud Neural Translation:** The request reaches the nearest WGRank TDN edge node via an encrypted TLS pipe (`tdn.wgrank.com`). Advanced neural translation models process semantic context rather than word-for-word string substitution.
3. **Stream Injection:** The localized response is received back, injected into the DOM stream, and simultaneously saved to the disk cache.
4. **Permanent Offline Cache:** Once translated and cached, subsequent visitors never trigger another cloud API call—the page serves forever from static disk until invalidated.

---

## 4. Intelligent RTL Layout Engine

Right-to-Left (RTL) scripts require structural changes to page layout, text alignment, and directional navigation. WGRank natively handles the following RTL languages:
- **Arabic (`ar`)**
- **Hebrew (`he` / `iw`)**
- **Persian / Farsi (`fa`)**
- **Urdu (`ur`)**
- **Sindhi (`sd`)**
- **Pashto (`ps`)**
- **Yiddish (`yi`)**

### Automatic Directional Injection:
When an RTL language URL is requested, WGRank automatically:
- Updates the primary `<html>` tag with `dir="rtl"`.
- Sets the `lang` attribute to the appropriate ISO code (e.g., `<html lang="ar" dir="rtl">`).
- Switches directional styles so menus, sliders, and form fields mirror correctly without requiring manual CSS coding.

---

## 5. Schema.org & JSON-LD Structured Data Localization

Search engines rely on JSON-LD structured data to understand entities, organizations, articles, and WooCommerce product pricing.

WGRank extracts embedded `<script type="application/ld+json">` blocks, translates readable properties (`name`, `description`, `headline`, `reviewBody`), while strictly preserving technical schema attributes (`@context`, `@type`, numeric prices, currency codes, and URLs). This ensures your multilingual pages achieve full **Rich Snippet** eligibility across Google, Bing, and Yandex.

---

## 6. Anti-FOUC (Flash of Untranslated Content) Shielding

Client-side JavaScript translation widgets (such as basic Google Translate drop-downs) suffer from "FOUC"—the user sees the English text first, followed by an awkward visual jump when JavaScript replaces strings seconds later.

WGRank operates **server-side before byte transmission**:
- The browser receives already-translated HTML on the very first byte.
- Zero client-side lag, zero DOM repainting, and zero layout shifting (CLS).
- Web crawlers see pure localized HTML without needing headless browser execution.
