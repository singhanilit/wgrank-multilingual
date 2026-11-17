# Multilingual SEO & XML Sitemaps

International SEO is the core pillar of WGRank Translate. The plugin is strictly built according to Google Webmaster Central guidelines, preventing duplicate content penalties, preserving link equity, and ensuring swift indexing across 103+ international markets.

---

## 1. URL Structure: The Subdirectory Model

Google, Bing, and major search engines recognize three URL structures for multilingual websites:
1. **Subdirectories (`example.com/es/`):** Best practice. All language versions share the domain authority, backlink profile, and PageRank of the primary domain.
2. **Subdomains (`es.example.com`):** Treated by search engines as separate websites, diluting domain authority.
3. **Parameters (`example.com/?lang=es`):** Least favorable. Harder for crawlers to parse and prone to duplicate content issues.

### How WGRank Routes URLs:
- **Default Language:** Stays at the clean root path without prefixes (`https://example.com/about-us/`). No unnecessary 301 redirects or URL mutation.
- **Translated Languages:** Mapped to dedicated subdirectories (`https://example.com/es/about-us/`, `https://example.com/de/about-us/`).
- **Internal Link Rewriting:** When a user or Googlebot traverses `/es/`, all on-page internal links are dynamically rewritten to preserve the `/es/` namespace.

---

## 2. Hreflang Tag Implementation

Hreflang annotations inform search engines about the geographic and linguistic targeting of each alternate version of a page. This guarantees that Google serves the Spanish version to users searching in Madrid and the German version to users in Berlin.

### Standard Output in `<head>`:
For a page with English (Default), Spanish, and German enabled, WGRank automatically injects:

```html
<!-- WGRank Multilingual Hreflang Tags -->
<link rel="alternate" hreflang="x-default" href="https://example.com/pricing/" />
<link rel="alternate" hreflang="en" href="https://example.com/pricing/" />
<link rel="alternate" hreflang="es" href="https://example.com/es/pricing/" />
<link rel="alternate" hreflang="de" href="https://example.com/de/pricing/" />
```

### Key Technical Attributes:
- **Bi-Directional Confirmation:** Every alternate page contains reciprocal links back to all other versions, satisfying Google’s strict bi-directional verification check.
- **`x-default` Tag:** Points to the primary/source page for unmatched international visitors or language selector pages.
- **Regional ISO Code Precision:** Correctly formats regional variants such as `zh-CN` (Simplified Chinese) and `zh-TW` (Traditional Chinese).

---

## 3. Canonical Tag Management

Canonical tags prevent search engines from penalizing your site for duplicate or near-duplicate content across language variations.

### Canonical Logic in WGRank:
- **Self-Referential Canonicalization:** Each localized page (`/fr/page/`) includes a canonical tag pointing directly to its own localized URL (`https://example.com/fr/page/`), declaring to search engines that this is an independent, authoritative indexable document.
- **Protocol & Slash Normalization:** Ensures protocol integrity (preventing `https:/` or `http:/` single-slash corruption) and maintains strict trailing slash consistency matching your WordPress permalink settings.
- **Legacy Parameter 301 Redirects:** Automatically catches old `?page_id=123` or untranslated parameter queries and delivers clean 301 Permanent Redirects to the canonical language subdirectories.

---

## 4. Native XML Sitemap Integration

Search engines require sitemaps to discover new multilingual pages efficiently. Without sitemaps, search bots must rely solely on crawling internal links, which can take weeks for large sites.

### Language-Specific XML Sitemaps
WGRank features a dedicated sitemap engine ([`class-wgrank-sitemap.php`](file:///D:/github/wgrank-multilingual/includes/class-wgrank-sitemap.php)) that hooks into WordPress Core's `wp-sitemap`:

- Generates language-specific child sitemaps (e.g., `sitemap-es.xml`, `sitemap-fr.xml`, `sitemap-de.xml`).
- Creates a unified parent index sitemap listing all language sitemaps.
- Supports posts, pages, custom post types, and WooCommerce products.
- Updates automatically as new content is published.

### Crawler Loop Elimination (v1.2.6 Optimization)
Search crawlers can enter infinite indexing loops if technical endpoints are mistakenly rewritten with language prefixes. WGRank strictly excludes the following from language prefix rewriting:
- `wp-sitemap*.xml` and all sitemap endpoints
- `robots.txt`
- Feed endpoints (`/feed/`, `/rss/`, `/atom/`)
- API endpoints (`/wp-json/`, `admin-ajax.php`)
- Asset directories (`/wp-content/`, `/wp-includes/`)

This prevents search engine crawl budgets from being wasted on administrative or non-content files.
