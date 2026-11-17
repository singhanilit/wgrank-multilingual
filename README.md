<p align="center">
  <a href="https://wgrank.com/" target="_blank">
    <img src="https://ps.w.org/wgrank-multilingual/assets/icon-256x256.png" alt="WGRank Translate" width="128" height="128">
  </a>
</p>

<h1 align="center">WGRank Translate – Fast & Indexable Multilingual Translation for WordPress</h1>

<p align="center">
  <a href="https://wordpress.org/plugins/wgrank-multilingual/"><img src="https://img.shields.io/badge/WordPress.org-wgrank--multilingual-blue.svg?logo=wordpress" alt="WordPress Plugin"></a>
  <a href="https://wordpress.org/plugins/wgrank-multilingual/"><img src="https://img.shields.io/badge/WordPress-5.8--7.1-green.svg" alt="WordPress Version"></a>
  <a href="https://wordpress.org/plugins/wgrank-multilingual/"><img src="https://img.shields.io/badge/PHP-7.4%2B-purple.svg" alt="PHP Version"></a>
  <a href="http://www.gnu.org/licenses/gpl-2.0.txt"><img src="https://img.shields.io/badge/License-GPL%20v2%2B-orange.svg" alt="License"></a>
  <a href="https://wgrank.com/"><img src="https://img.shields.io/badge/Website-wgrank.com-success.svg" alt="Official Website"></a>
</p>

<p align="center">
  <strong>Fast & SEO-friendly WordPress translation plugin. Translate your website into 103+ languages automatically with Hreflang, static caching, and AI support.</strong>
</p>

<p align="center">
  <a href="https://wgrank.com/">🌐 Official Website</a> •
  <a href="https://wordpress.org/plugins/wgrank-multilingual/">🔌 WordPress.org Directory</a> •
  <a href="https://wgrank.com/translate/">⚡ Live Translation Demo</a>
</p>

---

## 🚀 Overview

**WGRank Translate** is an AI-powered WordPress Translation Plugin that combines AI website translation with high-performance SEO proxy technology. Designed to eliminate database bloat, it translates content seamlessly and compresses pages into static `.html.gz` cache payloads for blazing-fast performance.

### ⚡ Try Live Demo Online (No Installation Needed)
Want to see how your WordPress site looks in 104 languages right now? Test your website in real-time using our live cloud translator:  
👉 **[Test Live Website Translation Demo](https://wgrank.com/translate/)**

---

## ✨ Key Features

- **🤖 AI-Powered Neural Translation:** Translates your WordPress site into 103+ languages via WGRank Cloud TDN.
- **⚡ Zero Database Bloat:** Translations are stored as static files (`.html.gz`), keeping your WordPress database lean, fast, and unbloated.
- **🔍 Full Multilingual SEO:** Dedicated sub-directories (e.g., `/fr/`, `/es/`), automated `hreflang` tags, canonical tags, and language-specific XML sitemaps for Google and other search engines.
- **🚀 Near-Instant TTFB:** Pre-compressed static cache payloads bypass heavy PHP execution, significantly improving Core Web Vitals.
- **🛡️ Anti-Flash Technology:** No "Flash of Untranslated Content" (FOUC) when switching languages.
- **🛒 WooCommerce Compatible:** Products, categories, and reviews translate cleanly while cart, checkout, and payment gateways stay secure and fully functional.
- **🌐 Right-to-Left (RTL) Support:** Native handling for Arabic, Hebrew, Persian, and Urdu with automatic layout adjustments.
- **🎨 Flexible Language Switcher:** Floating switcher, menu integration, or shortcode `[wgrank_switcher]` with custom styles (Flag + Name, Flag only, Name only) and native language scripts.
- **☁️ Cloudflare & CDN Ready:** Works seamlessly with CDNs and Web Application Firewalls (WAF).
- **🔌 100% Theme & Page Builder Compatibility:** Full DOM Interception ensures full compatibility with Elementor, Divi, Gutenberg, forms, and custom themes.

---

## 🌍 Supported Languages (103+)

Afrikaans, Albanian, Amharic, Arabic, Armenian, Azerbaijani, Basque, Belarusian, Bengali, Bosnian, Bulgarian, Catalan, Cebuano, Chichewa, Chinese (Simplified & Traditional), Corsican, Croatian, Czech, Danish, Dutch, English, Esperanto, Estonian, Filipino, Finnish, French, Frisian, Galician, Georgian, German, Greek, Gujarati, Haitian Creole, Hausa, Hawaiian, Hebrew, Hindi, Hmong, Hungarian, Icelandic, Igbo, Indonesian, Irish, Italian, Japanese, Javanese, Kannada, Kazakh, Khmer, Korean, Kurdish, Kyrgyz, Lao, Latin, Latvian, Lithuanian, Luxembourgish, Macedonian, Malagasy, Malay, Malayalam, Maltese, Maori, Marathi, Mongolian, Myanmar, Nepali, Norwegian, Pashto, Persian, Polish, Portuguese, Punjabi, Romanian, Russian, Samoan, Scottish Gaelic, Serbian, Sesotho, Shona, Sindhi, Sinhala, Slovak, Slovenian, Somali, Spanish, Sundanese, Swahili, Swedish, Tajik, Tamil, Telugu, Thai, Turkish, Ukrainian, Urdu, Uzbek, Vietnamese, Welsh, Xhosa, Yiddish, Yoruba, Zulu.

---

## 📦 Installation

### Method 1: WordPress Plugin Directory (Recommended)
1. Go to your WordPress Admin Dashboard -> **Plugins** -> **Add New**.
2. Search for `wgrank-multilingual` or `WGRank Translate`.
3. Click **Install Now** and then **Activate**.

### Method 2: Manual Upload
1. Download the latest release `.zip` from [WordPress.org](https://wordpress.org/plugins/wgrank-multilingual/) or [GitHub Releases](https://github.com/singhanilit/wgrank-multilingual/releases).
2. Go to **Plugins** -> **Add New** -> **Upload Plugin**.
3. Choose the zip file and click **Install Now** -> **Activate**.

### Method 3: Git Clone
Clone directly into your WordPress plugins directory:
```bash
cd wp-content/plugins
git clone https://github.com/singhanilit/wgrank-multilingual.git
```

---

## ⚙️ Configuration

1. In WordPress Admin, navigate to **WGRank** -> **Settings**.
2. **Source Language:** Select your default site language.
3. **SEO Options:** Enable **Lang Href** and **Canonical Tags** for search engine indexing.
4. **Language Switcher:** Choose Floating Button position or integrate with your WordPress Navigation Menu.
5. **Enable Languages:** Select which languages you want to enable from the 103+ available.
6. Click **Save Settings**. Translations will automatically generate on visitor traffic!

## 💡 Shortcode

You can embed the language switcher anywhere on your site using the shortcode:
```text
[wgrank_switcher]
```

---

## 📚 Documentation & Technical Wiki

For in-depth architectural overviews, developer hooks, and server performance tuning, visit our detailed technical guides:

- **[🏠 Documentation Home](docs/wiki/Home.md)**: System overview and documentation index.
- **[🏗️ Architecture & Core Engine](docs/wiki/Architecture-and-Core-Engine.md)**: DOM interception, WGRank Cloud TDN, and Zero-DB bloat model.
- **[⚡ Static Caching & TTFB](docs/wiki/Static-Caching-and-Performance.md)**: `.html.gz` payloads, `serve-cache.php`, and web server bypass rules.
- **[🔍 Multilingual SEO & Sitemaps](docs/wiki/Multilingual-SEO-and-Sitemaps.md)**: Subdirectory routing, Hreflang implementation, and XML sitemaps.
- **[🛒 WooCommerce & Dynamic AJAX](docs/wiki/WooCommerce-and-Dynamic-AJAX.md)**: E-commerce protection, cart fragments, and session security.
- **[🎨 Switcher & Developer Guide](docs/wiki/Language-Switcher-and-Developer-Guide.md)**: Shortcodes, PHP action/filter hooks, and debug logging.

---

## 👨‍💻 Author

Developed and maintained by **[Anil Singh](https://github.com/singhanilit)**.
- GitHub: [@singhanilit](https://github.com/singhanilit)
- Website: [wgrank.com](https://wgrank.com/)

---

## 📄 License

This project is licensed under the GPL-2.0+ License - see [GNU General Public License](http://www.gnu.org/licenses/gpl-2.0.txt) for details.
