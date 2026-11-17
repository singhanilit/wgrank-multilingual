# WooCommerce & Dynamic AJAX Architecture

Translating an e-commerce website requires far more than changing text strings. E-commerce platforms maintain sensitive visitor sessions, calculate currencies, manage cart states, and transmit secure tokens to external payment processors. 

This guide explains how WGRank Translate protects WooCommerce stores and handles asynchronous background requests.

---

## 1. E-Commerce Protection Principles

Many translation plugins inadvertently break WooCommerce stores by:
- Modifying checkout form input field names, breaking Stripe/PayPal webhooks.
- Losing customer cart contents when switching languages due to cookie path mismatches.
- Translating currency codes (e.g. converting `USD` into other words), causing payment gateways to reject transactions.
- Breaking mini-cart AJAX refreshes.

### How WGRank Protects E-Commerce Stores:
1. **Catalog Translation Only:** Translates product names, descriptions, categories, tags, and customer reviews.
2. **State & Nonce Shielding:** Never modifies WordPress nonces, form input identifiers (`name="billing_first_name"`), session cookies, or checkout endpoints.
3. **Payment Gateway Safety:** Stripe Elements, PayPal JS SDK, Apple Pay, Google Pay, Razorpay, and Klarna execute unmodified in their original secure sandbox.

---

## 2. Early Sanitizer Engine

When a visitor is browsing a translated page (e.g., `https://example.com/fr/shop/`), their browser sends background AJAX and REST requests. These requests often carry the `/fr/` prefix in the `REQUEST_URI` or `HTTP_REFERER`.

If standard WordPress receives an AJAX call with `/fr/admin-ajax.php`, core query resolution can fail or return `400 Bad Request`.

### WGRank Early Sanitizer Implementation:
[`class-wgrank-translator.php`](file:///D:/github/wgrank-multilingual/includes/class-wgrank-translator.php) executes an early sanitizer before plugins or themes finish loading:

```php
// Detect AJAX or REST background calls
$is_ajax_path = strpos($_SERVER['REQUEST_URI'], 'admin-ajax.php') !== false 
             || strpos($_SERVER['REQUEST_URI'], '/wp-json/') !== false;

if ($is_ajax_path) {
    // 1. Sanitize REQUEST_URI: Strip language prefix so WordPress core recognizes the endpoint
    $_SERVER['REQUEST_URI'] = preg_replace(
        '#^/(?!wp-admin|wp-content|wp-includes|wp-json|wp/)([a-z]{2,3}(-[a-zA-Z]{2,4})?)/#i', 
        '/', 
        $_SERVER['REQUEST_URI']
    );
    
    // 2. Sanitize HTTP_REFERER: Normalize referer so query resolvers locate the correct post/term
    if (isset($_SERVER['HTTP_REFERER'])) {
        $_SERVER['HTTP_REFERER'] = preg_replace(
            '#/([a-z]{2,3}(-[a-zA-Z]{2,4})?)(/|$)#i', 
            '/', 
            $_SERVER['HTTP_REFERER']
        );
    }
}
```

This ensures full background compatibility for:
- WooCommerce Add to Cart buttons
- Live search dropdowns (Algolia, Ajax Search Pro)
- Dynamic cart drawer sliders
- Contact form submission endpoints

---

## 3. Mini-Cart Fragments Interception

WooCommerce uses an AJAX mechanism called `cart fragments` to update mini-cart counts and totals without refreshing the full page.

When a customer adds an item to their cart on a French page (`/fr/`), standard WooCommerce returns fragment HTML pointing back to default language URLs (`/product/...`). 

WGRank hooks into `woocommerce_add_to_cart_fragments` at **priority 999**:
- Intercepts the generated fragment HTML payload.
- Detects the active browsing language of the customer.
- Rewrites internal cart item links to point to their translated counterparts (e.g., `/fr/product/...`).
- Keeps the customer immersed in their chosen language throughout their entire shopping journey.

---

## 4. Dynamic Forms & Interactive Modals

Interactive elements such as contact forms (Contact Form 7, WPForms, Gravity Forms, Fluent Forms, Elementor Pro Forms) require localized labels and confirmation messages while keeping backend handlers intact:

- **Form Labels & Placeholders:** Translatable text strings (`Name`, `Email`, `Your Message`) are localized on the server before reaching the client.
- **Form Actions & Nonces:** Hidden input fields (`_wpnonce`, `action`, `form_id`) are protected from string modification.
- **Client-Side Validation:** Browser-level validation messages respect the active document language attribute (`lang="es"`).
