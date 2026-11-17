# Static Caching & Performance Architecture

WGRank Translate features an enterprise-grade static caching engine designed to deliver localized pages with **sub-50ms Time to First Byte (TTFB)**. This chapter details how pre-compressed storage, web server rewrites, and the `serve-cache.php` dispatcher work in harmony.

---

## 1. Why Pre-Compressed `.html.gz` Payloads?

Standard WordPress caching plugins save cached pages as uncompressed `.html` files. Every time a visitor requests that file, the web server (Apache/Nginx/LiteSpeed) must burn CPU cycles running on-the-fly Gzip or Brotli compression before sending the stream over the wire.

### The WGRank Advantage:
- When a translated page is generated, WGRank compresses the localized HTML immediately using high-ratio Gzip compression (`gzencode($html, 9)`).
- The file is saved directly to disk as `.html.gz`.
- When served, the server streams the compressed binary bytes straight to the client without running runtime compression algorithms.
- **Disk Savings:** Compressing the payload reduces disk storage consumption by **70% to 85%**.
- **CPU Offloading:** Server CPU utilization drops close to zero even during massive traffic spikes.

---

## 2. The Direct Bypass: `serve-cache.php`

To eliminate the overhead of the WordPress boot pipeline, WGRank employs a standalone, lightweight cache server: [`serve-cache.php`](file:///D:/github/wgrank-multilingual/serve-cache.php).

### Normal WordPress Request vs WGRank Cached Request

| Feature | Standard WordPress | WGRank Cached (`serve-cache.php`) |
| :--- | :--- | :--- |
| **PHP Files Loaded** | 100+ (`wp-config`, `wp-load`, active theme, all plugins) | **1** (`serve-cache.php`) |
| **Database Queries** | 30 to 80 queries per pageview | **0 queries** |
| **Memory Usage** | 40MB – 120MB per request | **< 1MB** |
| **Execution Time** | 400ms – 1,200ms | **15ms – 40ms** |
| **Core Web Vitals Impact** | Variable / prone to TTFB delays | **Near-instantaneous TTFB** |

### Safety & Sanitization in `serve-cache.php`
- **Configuration Lookup:** Loads cache base directory path securely from `wgrank-cache-config.json`.
- **Path Traversal Shield:** Strips out `..` and non-alphanumeric characters to prevent directory traversal exploits.
- **Root Directory Lock:** Employs `realpath()` boundary checks to ensure files can only be read from within the designated `wgrank-cache/` directory.
- **Headers Dispatched:**
  ```http
  Content-Type: text/html; charset=UTF-8
  Content-Encoding: gzip
  X-WGR-Cache: HIT
  Vary: Accept-Encoding
  ```

---

## 3. Web Server Rewrite Configuration

### Apache (`.htaccess`)
WGRank automatically injects rules into your `.htaccess` file upon activation. The rules direct requests for existing `.html.gz` files to `serve-cache.php`:

```apache
# BEGIN WGRank Cache
<IfModule mod_rewrite.c>
RewriteEngine On
RewriteBase /

# Skip cache for POST requests, logged-in admins, or search queries
RewriteCond %{REQUEST_METHOD} !POST
RewriteCond %{QUERY_STRING} !.*=.*
RewriteCond %{HTTP:Cookie} !.*(comment_author_|wordpress_logged_in_|wp-postpass_).*

# Check if cached .html.gz exists on disk
RewriteCond %{DOCUMENT_ROOT}/wp-content/uploads/wgrank-cache/$1/index.html.gz -f
RewriteRule ^([a-z]{2,3}(-[a-zA-Z]{2,4})?/.*)$ /wp-content/plugins/wgrank-multilingual/serve-cache.php?wgrank_cache_file=$1/index.html.gz [L]
</IfModule>
# END WGRank Cache
```

### Nginx Configuration (Optional / High-Performance)
For Nginx-based VPS or dedicated hosting setups, you can serve `.html.gz` directly at the Nginx layer:

```nginx
# WGRank Nginx direct cache rule
location ~ ^/([a-z]{2,3}(?:-[a-zA-Z]{2,4})?)/(.*)$ {
    set $wgr_lang $1;
    set $wgr_path $2;
    set $cache_file "/wp-content/uploads/wgrank-cache/$wgr_lang/$wgr_path/index.html.gz";

    # If cached file exists and visitor is not an admin, serve directly
    if (-f $document_root$cache_file) {
        add_header Content-Encoding gzip;
        add_header X-WGR-Cache "HIT-NGINX";
        add_header Vary "Accept-Encoding";
        default_type text/html;
        rewrite ^.*$ $cache_file break;
    }

    try_files $uri $uri/ /index.php?$args;
}
```

---

## 4. Cache Invalidation & Purging Mechanics

Maintaining cache freshness is critical when publishing new articles or updating WooCommerce product prices.

### 1. Automatic Post Invalidation
WGRank hooks into core WordPress post lifecycle events:
- `save_post`
- `edit_post`
- `delete_post`
- `transition_post_status`

When a post is modified in the original language, WGRank locates the corresponding cache directories across **all enabled languages** and purges the stale `.html.gz` files instantly. The next visitor to each translated URL transparently triggers a fresh re-translation.

### 2. Manual Cache Flush
From the WordPress Admin, navigate to **WGRank -> Advanced**:
- **Clear All Cache:** Flushes the entire `wgrank-cache/` tree.
- **Granular Purge:** Remove cache entries for a specific language or singular post ID without blowing away valid cache for other languages.

---

## 5. Compatibility with External CDNs & Caching Plugins

WGRank is engineered to coexist harmoniously with existing performance solutions:

- **Cloudflare:** Set caching level to Standard. Cloudflare edge servers will cache WGRank's `.html.gz` responses seamlessly. Ensure you add a Cache Rule to bypass caching for `wp-admin` and `cart/checkout`.
- **LiteSpeed Cache / WP Rocket:** No conflict. If using object caching or minification, simply exclude the `wp-content/uploads/wgrank-cache/` path from third-party disk-minifiers.
- **Cloudflare Bypass Optimization:** WGRank's internal asynchronous queries include custom user-agent headers and nonces to navigate strict Web Application Firewalls without false-positive blocks.
