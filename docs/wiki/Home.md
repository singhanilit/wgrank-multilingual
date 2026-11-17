# WGRank Translate – Developer & Technical Documentation

Welcome to the official technical documentation and developer wiki for **WGRank Translate** (`wgrank-multilingual`), the high-performance, SEO-first multilingual translation engine for WordPress.

This documentation is designed for WordPress administrators, DevOps engineers, agency teams, and PHP developers who require deep technical insights into how WGRank Translate intercepts DOM trees, coordinates with the WGRank Cloud TDN (Translation Delivery Network), serves static `.html.gz` payloads at sub-50ms speeds, and handles international search engine optimization.

---

## 🧭 Documentation Map

| Section | Focus Area | Key Topics Covered |
| :--- | :--- | :--- |
| **[Architecture & Core Engine](Architecture-and-Core-Engine)** | System Design & Execution Pipeline | DOM Interception, Cloud TDN handshake, Zero-DB bloat model, RTL engines, JSON-LD translation |
| **[Static Caching & Performance](Static-Caching-and-Performance)** | Ultra-Low TTFB Delivery | `.html.gz` pre-compression, Web server `.htaccess` bypass, `serve-cache.php`, Cache purging routines |
| **[Multilingual SEO & Sitemaps](Multilingual-SEO-and-Sitemaps)** | International Indexing | Subdirectory routing, Bi-directional Hreflang headers, Canonical management, Language XML sitemaps |
| **[WooCommerce & Dynamic AJAX](WooCommerce-and-Dynamic-AJAX)** | E-Commerce & State Security | AJAX output sanitization, Cart fragment interception, Session state isolation, Payment gateway security |
| **[Switcher & Developer Guide](Language-Switcher-and-Developer-Guide)** | Frontend UI & Extensibility | UI Switcher integration, Shortcode APIs, Action/Filter hooks, Custom debugging, Diagnostic logging |

---

## ⚡ Quick Technical Summary

- **Translation Strategy:** Server-side Neural Machine Translation via WGRank TDN edge nodes.
- **Database Overhead:** `0%` content duplication (translations live as compressed static files on disk rather than duplicating rows in `wp_posts` or `wp_postmeta`).
- **Cache Format:** Pre-compressed Gzip binary payloads (`.html.gz`).
- **Cache Delivery:** Directly served via standalone script (`serve-cache.php`) bypassing WordPress core bootstrapping.
- **SEO Standards:** Fully compliant with Google Webmaster Central guidelines for multi-regional and multilingual sites (RFC 8288 alternate links, RFC 5646 language tags).
- **Supported Languages:** 103+ world languages with automatic bidirectional (LTR/RTL) stylesheet adjustments.

---

## 🛠️ Need Live Support or Cloud Keys?

- **Official Portal:** [wgrank.com](https://wgrank.com/)
- **Live Translation Sandbox:** [Test Real-Time Cloud Translation](https://wgrank.com/translate/)
- **WordPress.org Directory:** [wgrank-multilingual](https://wordpress.org/plugins/wgrank-multilingual/)
