<?php
// phpcs:disable WordPress.WP.AlternativeFunctions.unlink_unlink, WordPress.WP.AlternativeFunctions.file_system_operations_mkdir, WordPress.WP.AlternativeFunctions.file_system_operations_rmdir, WordPress.WP.AlternativeFunctions.file_system_operations_is_writable, WordPress.WP.AlternativeFunctions.file_system_operations_chmod, WordPress.Security.ValidatedSanitizedInput.MissingUnslash, WordPress.Security.ValidatedSanitizedInput.InputNotSanitized, WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.Security.ValidatedSanitizedInput.InputNotValidated, WordPress.Security.NonceVerification.Missing, Squiz.PHP.DiscouragedFunctions.Discouraged, Internal.LineEndings.Mixed, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, WordPress.WP.EnqueuedResources.NonEnqueuedStylesheet, PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.WP.EnqueuedResourceParameters.MissingVersion
/**
 * WGR Sitemap Class
 * Generates and displays sitemaps for enabled languages
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

class WGRANK_Sitemap {
    
    /**
     * Render sitemap page
     */
    public function render() {

        // Handle sitemap generation
        if (isset($_POST['wgrank_generate_sitemap']) && check_admin_referer('wgrank_sitemap_nonce')) {
            $this->generate_sitemaps();
        }
        
        $enabled_languages = $this->get_enabled_languages();
        $sitemaps = $this->get_sitemap_urls();
        
        ?>
        <div class="wrap wgrank-sitemap">
            <?php WGRANK_Helper::render_header(__('Sitemap', 'wgrank-multilingual'), 'wgrank-sitemap'); ?>
            
            <div class="wgrank-content" style="margin-top: 20px;">
                <?php if (empty($enabled_languages)): ?>
                    <div class="notice notice-warning">
                        <p><?php 
                            /* translators: 1: opening link tag, 2: closing link tag */
                            echo sprintf(esc_html__('No languages enabled. Please enable languages in %1$sSettings%2$s.', 'wgrank-multilingual'), '<a href="' . esc_url(admin_url('admin.php?page=wgrank-settings')) . '">', '</a>'); 
                        ?></p>
                    </div>
                <?php else: ?>
                    <form method="post" action="">
                        <?php wp_nonce_field('wgrank_sitemap_nonce'); ?>
                        <p>
                            <input type="submit" name="wgrank_generate_sitemap" class="button button-primary" value="<?php esc_attr_e('Generate Sitemaps', 'wgrank-multilingual'); ?>">
                        </p>
                    </form>
                    
                    <?php if (!empty($sitemaps)): ?>
                        <h2><?php esc_html_e('Generated Sitemaps', 'wgrank-multilingual'); ?></h2>
                        
                        <?php if (isset($sitemaps['parent'])): ?>
                            <div class="wgrank-sitemap-parent">
                                <h3><?php esc_html_e('Parent Sitemap', 'wgrank-multilingual'); ?></h3>
                                <table class="wp-list-table widefat fixed striped">
                                    <thead>
                                        <tr>
                                            <th><?php esc_html_e('Sitemap', 'wgrank-multilingual'); ?></th>
                                            <th><?php esc_html_e('URL', 'wgrank-multilingual'); ?></th>
                                            <th><?php esc_html_e('Actions', 'wgrank-multilingual'); ?></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td><strong>wgrank.xml</strong></td>
                                            <td><code><?php echo esc_html($sitemaps['parent']); ?></code></td>
                                            <td><a href="<?php echo esc_url($sitemaps['parent']); ?>" target="_blank" class="button button-small"><?php esc_html_e('View', 'wgrank-multilingual'); ?></a></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (isset($sitemaps['children']) && !empty($sitemaps['children'])): ?>
                            <h3 style="margin-top: 20px;"><?php esc_html_e('Child Sitemaps (Language-specific)', 'wgrank-multilingual'); ?></h3>
                            <table class="wp-list-table widefat fixed striped">
                                <thead>
                                    <tr>
                                        <th><?php esc_html_e('Language', 'wgrank-multilingual'); ?></th>
                                        <th><?php esc_html_e('Sitemap URL', 'wgrank-multilingual'); ?></th>
                                        <th><?php esc_html_e('Actions', 'wgrank-multilingual'); ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($sitemaps['children'] as $lang => $url): ?>
                                        <tr>
                                            <td>
                                                <?php
                                                $flag_path = WGRANK_PLUGIN_DIR . 'flags/' . $lang . '.svg';
                                                if (file_exists($flag_path)):
                                                ?>
                                                    <img src="<?php echo esc_url(WGRANK_PLUGIN_URL); ?>flags/<?php echo esc_attr($lang); ?>.svg" alt="<?php echo esc_attr($lang); ?>" class="wgrank-flag-small">
                                                <?php endif; ?>
                                                <?php echo esc_html($this->get_language_name($lang)); ?>
                                            </td>
                                            <td>
                                                <code><?php echo esc_html($url); ?></code>
                                            </td>
                                            <td>
                                                <a href="<?php echo esc_url($url); ?>" target="_blank" class="button button-small"><?php esc_html_e('View', 'wgrank-multilingual'); ?></a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php endif; ?>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
    
    /**
     * Initialize automatic sitemap generation hooks
     */
    public static function init_hooks() {
        // Content change triggers
        add_action('save_post', array(__CLASS__, 'trigger_sitemap_update'), 20);
        add_action('transition_post_status', array(__CLASS__, 'trigger_sitemap_on_status_change'), 20, 3);
        add_action('deleted_post', array(__CLASS__, 'trigger_sitemap_update'), 20);
        
        // Taxonomy triggers
        add_action('created_term', array(__CLASS__, 'trigger_sitemap_update'), 20);
        add_action('edited_term', array(__CLASS__, 'trigger_sitemap_update'), 20);
        add_action('delete_term', array(__CLASS__, 'trigger_sitemap_update'), 20);
        
        // WooCommerce triggers
        add_action('woocommerce_new_product', array(__CLASS__, 'trigger_sitemap_update'), 20);
        add_action('woocommerce_update_product', array(__CLASS__, 'trigger_sitemap_update'), 20);
    }

    /**
     * Debounced trigger for sitemap regeneration on shutdown
     */
    public static function trigger_sitemap_update() {
        if (!has_action('shutdown', array(__CLASS__, 'regenerate_sitemaps_on_shutdown'))) {
            add_action('shutdown', array(__CLASS__, 'regenerate_sitemaps_on_shutdown'));
        }
    }

    /**
     * Trigger on status change (draft <-> publish)
     */
    public static function trigger_sitemap_on_status_change($new_status, $old_status, $post) {
        if ($new_status === 'publish' || $old_status === 'publish') {
            self::trigger_sitemap_update();
        }
    }

    /**
     * Shutdown callback to regenerate sitemaps
     */
    public static function regenerate_sitemaps_on_shutdown() {
        $instance = new self();
        $instance->generate_sitemaps(false);
    }

    /**
     * Generate sitemaps for all enabled languages
     * 
     * @param bool $display_notice Whether to display admin notice on completion
     */
    public function generate_sitemaps($display_notice = true) {
        WGRANK_Helper::log("Sitemap generation started.");
        
        $enabled_languages = $this->get_enabled_languages();
        if (empty($enabled_languages)) {
            return;
        }

        $upload_dir = wp_upload_dir();
        $sitemap_dir = $upload_dir['basedir'] . '/wgrank-sitemaps/';
        
        // Create directory if it doesn't exist
        if (!file_exists($sitemap_dir)) {
            wp_mkdir_p($sitemap_dir);
        }
        
        // Generate child sitemaps for each language
        foreach ($enabled_languages as $lang) {
            WGRANK_Helper::log("Generating sitemap for: " . $lang);
            $this->generate_sitemap_for_language($lang, $sitemap_dir);
        }
        
        // Generate parent sitemap
        $this->generate_parent_sitemap($enabled_languages, $sitemap_dir);
        
        WGRANK_Helper::log("Sitemap generation completed.");
        if ($display_notice && is_admin()) {
            echo '<div class="notice notice-success is-dismissible"><p>' . esc_html__('Sitemaps generated successfully!', 'wgrank-multilingual') . '</p></div>';
        }
    }
    
    /**
     * Generate parent sitemap (wgrank.xml)
     */
    private function generate_parent_sitemap($languages, $sitemap_dir) {
        $upload_dir = wp_upload_dir();
        $sitemap_url = $upload_dir['baseurl'] . '/wgrank-sitemaps/';
        
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        
        foreach ($languages as $lang) {
            $xml .= '  <sitemap>' . "\n";
            $xml .= '    <loc>' . esc_url($sitemap_url . 'wgrank_' . $lang . '.xml') . '</loc>' . "\n";
            $xml .= '    <lastmod>' . gmdate('Y-m-d\TH:i:s+00:00') . '</lastmod>' . "\n";
            $xml .= '  </sitemap>' . "\n";
        }
        
        $xml .= '</sitemapindex>';
        
        // Save parent sitemap
        file_put_contents($sitemap_dir . 'wgrank.xml', $xml);
    }
    
    /**
     * Generate sitemap for a specific language (wgrank_hi.xml, etc.)
     */
    private function generate_sitemap_for_language($lang, $sitemap_dir) {
        $site_url = home_url();
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        
        $added_urls = array();

        // 1. Language Root / Homepage
        $home_lang_url = trailingslashit($site_url) . $lang . '/';
        $xml .= $this->add_url_to_sitemap($home_lang_url, current_time('mysql'));
        $added_urls[$home_lang_url] = true;

        // Get enabled content types
        $content_types = $this->get_enabled_content_types();
        
        // Add posts
        if (in_array('post', $content_types)) {
            $posts = get_posts(array('numberposts' => -1, 'post_status' => 'publish'));
            foreach ($posts as $post) {
                $permalink = get_permalink($post->ID);
                $post_slug = str_replace(trailingslashit($site_url), '', $permalink);
                $url = trailingslashit($site_url) . $lang . '/' . ltrim($post_slug, '/');
                if (!isset($added_urls[$url])) {
                    $xml .= $this->add_url_to_sitemap($url, $post->post_modified);
                    $added_urls[$url] = true;
                }
            }
        }
        
        // Add pages
        if (in_array('page', $content_types)) {
            $pages = get_pages(array('post_status' => 'publish'));
            foreach ($pages as $page) {
                $permalink = get_permalink($page->ID);
                $page_slug = str_replace(trailingslashit($site_url), '', $permalink);
                $url = trailingslashit($site_url) . $lang . '/' . ltrim($page_slug, '/');
                if (!isset($added_urls[$url])) {
                    $xml .= $this->add_url_to_sitemap($url, $page->post_modified);
                    $added_urls[$url] = true;
                }
            }
        }
        
        // Add categories
        if (in_array('category', $content_types)) {
            $categories = get_categories(array('hide_empty' => false));
            foreach ($categories as $category) {
                $term_link = get_term_link($category);
                if (!is_wp_error($term_link)) {
                    $rel_term = str_replace(trailingslashit($site_url), '', $term_link);
                    $url = trailingslashit($site_url) . $lang . '/' . ltrim($rel_term, '/');
                    if (!isset($added_urls[$url])) {
                        $xml .= $this->add_url_to_sitemap($url, current_time('mysql'));
                        $added_urls[$url] = true;
                    }
                }
            }
        }
        
        // Add tags
        if (in_array('post_tag', $content_types)) {
            $tags = get_tags(array('hide_empty' => false));
            foreach ($tags as $tag) {
                $term_link = get_term_link($tag);
                if (!is_wp_error($term_link)) {
                    $rel_term = str_replace(trailingslashit($site_url), '', $term_link);
                    $url = trailingslashit($site_url) . $lang . '/' . ltrim($rel_term, '/');
                    if (!isset($added_urls[$url])) {
                        $xml .= $this->add_url_to_sitemap($url, current_time('mysql'));
                        $added_urls[$url] = true;
                    }
                }
            }
        }
        
        // Add WooCommerce products if enabled
        if (in_array('product', $content_types) && class_exists('WooCommerce')) {
            $products = get_posts(array('post_type' => 'product', 'numberposts' => -1, 'post_status' => 'publish'));
            foreach ($products as $product) {
                $permalink = get_permalink($product->ID);
                $prod_slug = str_replace(trailingslashit($site_url), '', $permalink);
                $url = trailingslashit($site_url) . $lang . '/' . ltrim($prod_slug, '/');
                if (!isset($added_urls[$url])) {
                    $xml .= $this->add_url_to_sitemap($url, $product->post_modified);
                    $added_urls[$url] = true;
                }
            }
        }
        
        // Add product categories
        if (in_array('product_cat', $content_types) && class_exists('WooCommerce')) {
            $product_cats = get_terms(array('taxonomy' => 'product_cat', 'hide_empty' => false));
            if (!is_wp_error($product_cats)) {
                foreach ($product_cats as $cat) {
                    $term_link = get_term_link($cat);
                    if (!is_wp_error($term_link)) {
                        $rel_term = str_replace(trailingslashit($site_url), '', $term_link);
                        $url = trailingslashit($site_url) . $lang . '/' . ltrim($rel_term, '/');
                        if (!isset($added_urls[$url])) {
                            $xml .= $this->add_url_to_sitemap($url, current_time('mysql'));
                            $added_urls[$url] = true;
                        }
                    }
                }
            }
        }
        
        // Add product tags
        if (in_array('product_tag', $content_types) && class_exists('WooCommerce')) {
            $product_tags = get_terms(array('taxonomy' => 'product_tag', 'hide_empty' => false));
            if (!is_wp_error($product_tags)) {
                foreach ($product_tags as $tag) {
                    $term_link = get_term_link($tag);
                    if (!is_wp_error($term_link)) {
                        $rel_term = str_replace(trailingslashit($site_url), '', $term_link);
                        $url = trailingslashit($site_url) . $lang . '/' . ltrim($rel_term, '/');
                        if (!isset($added_urls[$url])) {
                            $xml .= $this->add_url_to_sitemap($url, current_time('mysql'));
                            $added_urls[$url] = true;
                        }
                    }
                }
            }
        }
        
        // Add cached pages from database
        $cached_pages = $this->get_cached_pages($lang);
        foreach ($cached_pages as $cached_page) {
            $url = $cached_page->url;
            if (!isset($added_urls[$url])) {
                $xml .= $this->add_url_to_sitemap($url, $cached_page->created_at);
                $added_urls[$url] = true;
            }
        }
        
        $xml .= '</urlset>';
        
        // Save sitemap file securely
        $safe_lang = sanitize_key($lang);
        file_put_contents($sitemap_dir . 'wgrank_' . $safe_lang . '.xml', $xml);
    }
    
    /**
     * Add URL to sitemap XML
     */
    private function add_url_to_sitemap($url, $lastmod) {
        $xml = '  <url>' . "\n";
        $xml .= '    <loc>' . esc_url($url) . '</loc>' . "\n";
        $xml .= '    <lastmod>' . gmdate('Y-m-d', strtotime($lastmod)) . '</lastmod>' . "\n";
        $xml .= '  </url>' . "\n";
        return $xml;
    }
    
    /**
     * Get cached pages for a language
     */
    private function get_cached_pages($language) {
        global $wpdb;
        $table = $wpdb->prefix . 'wgrank_cache';
        
        return $wpdb->get_results($wpdb->prepare(
            "SELECT url, created_at FROM $table WHERE language = %s",
            $language
        )); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.DirectDatabaseQuery.SchemaChange
    }
    
    /**
     * Get sitemap URLs
     */
    private function get_sitemap_urls() {
        $upload_dir = wp_upload_dir();
        $sitemap_dir = $upload_dir['basedir'] . '/wgrank-sitemaps/';
        $sitemap_url = $upload_dir['baseurl'] . '/wgrank-sitemaps/';
        
        $sitemaps = array();
        
        if (!file_exists($sitemap_dir)) {
            return $sitemaps;
        }
        
        // Check for parent sitemap
        if (file_exists($sitemap_dir . 'wgrank.xml')) {
            $sitemaps['parent'] = $sitemap_url . 'wgrank.xml';
        }
        
        // Get child sitemaps (both wgrank_*.xml and legacy wpglobalrank_*.xml)
        $files = glob($sitemap_dir . 'wgrank_*.xml');
        if ($files) {
            $sitemaps['children'] = array();
            foreach ($files as $file) {
                $filename = basename($file);
                preg_match('/wgrank_(.+)\.xml/', $filename, $matches);
                if (isset($matches[1])) {
                    $lang = $matches[1];
                    $sitemaps['children'][$lang] = $sitemap_url . $filename;
                }
            }
        }
        
        return $sitemaps;
    }
    
    /**
     * Get enabled languages
     */
    private function get_enabled_languages() {
        global $wpdb;
        $table = $wpdb->prefix . 'wgrank_settings';
        
        $result = $wpdb->get_var($wpdb->prepare(
            "SELECT setting_value FROM $table WHERE setting_key = %s",
            'enabled_languages'
        )); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.DirectDatabaseQuery.SchemaChange
        
        if ($result) {
            $languages = json_decode($result, true);
            return is_array($languages) ? $languages : array();
        }
        
        return array();
    }
    
    /**
     * Get enabled content types
     */
    private function get_enabled_content_types() {
        global $wpdb;
        $table = $wpdb->prefix . 'wgrank_settings';
        
        $result = $wpdb->get_var($wpdb->prepare(
            "SELECT setting_value FROM $table WHERE setting_key = %s",
            'content_types'
        )); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared, WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching, PluginCheck.Security.DirectDB.UnescapedDBParameter, WordPress.DB.DirectDatabaseQuery.SchemaChange
        
        if ($result) {
            $types = json_decode($result, true);
            return is_array($types) ? $types : array('post', 'page');
        }
        
        return array('post', 'page');
    }
    
    /**
     * Get language name
     */
    private function get_language_name($code) {
        $languages = array(
            'hi' => 'Hindi',
            'es' => 'Spanish',
            'fr' => 'French',
            'de' => 'German',
            'it' => 'Italian',
            'pt' => 'Portuguese',
            'ru' => 'Russian',
            'ja' => 'Japanese',
            'ko' => 'Korean',
            'zh-CN' => 'Chinese (Simplified)',
            'ar' => 'Arabic',
            'bn' => 'Bengali'
        );
        
        return isset($languages[$code]) ? $languages[$code] : ucfirst($code);
    }
}






