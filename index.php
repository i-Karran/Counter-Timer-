<?php
/*
Plugin Name: WP Premium Timer
Description: Customizable countdown timer plugin
Version: 1.0
Author: Your Name
*/

if (!defined('ABSPATH')) exit;

function wpt_register_timer_cpt() {
    register_post_type('wpt_timer', [
        'labels' => [
            'name' => 'Timers',
            'singular_name' => 'Timer',
            'add_new' => 'Add New Timer',
            'add_new_item' => 'Add New Timer'
        ],
        'public' => false,
        'show_ui' => true,
        'menu_icon' => 'dashicons-clock',
        'supports' => ['title']
    ]);
}
add_action('init', 'wpt_register_timer_cpt');

function wpt_add_meta_boxes() {
    add_meta_box(
        'wpt_timer_settings',
        'Timer Settings',
        'wpt_timer_fields',
        'wpt_timer',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'wpt_add_meta_boxes');

function wpt_timer_fields($post) {
    $date = get_post_meta($post->ID, '_wpt_date', true);
    $time = get_post_meta($post->ID, '_wpt_time', true);
    $message = get_post_meta($post->ID, '_wpt_message', true);
    ?>

    <p>
        <label>Date:</label><br>
        <input type="date" name="wpt_date" value="<?php echo esc_attr($date); ?>">
    </p>

    <p>
        <label>Time:</label><br>
        <input type="time" name="wpt_time" value="<?php echo esc_attr($time); ?>">
    </p>

   <p>
    <label>Expiry Action:</label><br>
    <select name="wpt_expiry_action">
        <option value="message" <?php selected(get_post_meta($post->ID, '_wpt_expiry_action', true), 'message'); ?>>Show Expiry Message</option>
        <option value="hide" <?php selected(get_post_meta($post->ID, '_wpt_expiry_action', true), 'hide'); ?>>Hide Timer</option>

    </select>
</p>

<p>
    <label>Recurring Type:</label><br>
    <select name="wpt_recurring_type">
        <option value="none" <?php selected(get_post_meta($post->ID, '_wpt_recurring_type', true), 'none'); ?>>None</option>
        <option value="minutes" <?php selected(get_post_meta($post->ID, '_wpt_recurring_type', true), 'minutes'); ?>>Every X Minutes</option>
        <option value="daily" <?php selected(get_post_meta($post->ID, '_wpt_recurring_type', true), 'daily'); ?>>Daily</option>
        <option value="weekly" <?php selected(get_post_meta($post->ID, '_wpt_recurring_type', true), 'weekly'); ?>>Weekly</option>
        <option value="monthly" <?php selected(get_post_meta($post->ID, '_wpt_recurring_type', true), 'monthly'); ?>>Monthly</option>
    </select>
</p>

<p>
    <label>Recurring Interval (minutes):</label><br>
    <input type="number" name="wpt_recurring_interval" value="<?php echo esc_attr(get_post_meta($post->ID, '_wpt_recurring_interval', true)); ?>" placeholder="e.g., 60">
</p>
<p>
    <label>Text Color:</label><br>
    <input type="color" name="wpt_text_color" value="<?php echo esc_attr(get_post_meta($post->ID, '_wpt_text_color', true)); ?>">
</p>

<p>
    <label>Background Color:</label><br>
    <input type="color" name="wpt_bg_color" value="<?php echo esc_attr(get_post_meta($post->ID, '_wpt_bg_color', true)); ?>">
</p>

<p>
    <label>Timer Style:</label><br>
    <select name="wpt_timer_style">
        <option value="default" <?php selected(get_post_meta($post->ID, '_wpt_timer_style', true), 'default'); ?>>Default</option>
        <option value="boxed" <?php selected(get_post_meta($post->ID, '_wpt_timer_style', true), 'boxed'); ?>>Boxed</option>
        <option value="minimal" <?php selected(get_post_meta($post->ID, '_wpt_timer_style', true), 'minimal'); ?>>Minimal</option>
        <option value="flip" <?php selected(get_post_meta($post->ID, '_wpt_timer_style', true), 'flip'); ?>>Flip Clock</option>
        <option value="circular" <?php selected(get_post_meta($post->ID, '_wpt_timer_style', true), 'circular'); ?>>Circular</option>
    </select>
</p>

<p>
    <label>Font Size (px):</label><br>
    <input type="number" name="wpt_font_size" value="<?php echo esc_attr(get_post_meta($post->ID, '_wpt_font_size', true)); ?>">
</p>
    <?php
}


function wpt_save_timer_meta($post_id) {

    if (array_key_exists('wpt_date', $_POST)) {
        update_post_meta($post_id, '_wpt_date', sanitize_text_field($_POST['wpt_date']));
    }

    if (array_key_exists('wpt_time', $_POST)) {
        update_post_meta($post_id, '_wpt_time', sanitize_text_field($_POST['wpt_time']));
    }

    if (array_key_exists('wpt_message', $_POST)) {
        update_post_meta($post_id, '_wpt_message', sanitize_text_field($_POST['wpt_message']));
    }
    if (array_key_exists('wpt_expiry_action', $_POST)) {
    update_post_meta($post_id, '_wpt_expiry_action', sanitize_text_field($_POST['wpt_expiry_action']));
}

if (array_key_exists('wpt_recurring_interval', $_POST)) {
    update_post_meta($post_id, '_wpt_recurring_interval', intval($_POST['wpt_recurring_interval']));
}
if (array_key_exists('wpt_recurring_type', $_POST)) {
    update_post_meta($post_id, '_wpt_recurring_type', sanitize_text_field($_POST['wpt_recurring_type']));
}
if (array_key_exists('wpt_timer_style', $_POST)) {
    update_post_meta($post_id, '_wpt_timer_style', sanitize_text_field($_POST['wpt_timer_style']));
}
    if (array_key_exists('wpt_text_color', $_POST)) {
    update_post_meta($post_id, '_wpt_text_color', sanitize_hex_color($_POST['wpt_text_color']));
}

if (array_key_exists('wpt_bg_color', $_POST)) {
    update_post_meta($post_id, '_wpt_bg_color', sanitize_hex_color($_POST['wpt_bg_color']));
}

if (array_key_exists('wpt_font_size', $_POST)) {
    update_post_meta($post_id, '_wpt_font_size', intval($_POST['wpt_font_size']));
}
}
add_action('save_post', 'wpt_save_timer_meta');

function wpt_timer_shortcode($atts) {

    $atts = shortcode_atts([
        'id' => ''
    ], $atts);

    if (!$atts['id']) return 'Timer ID missing';

    $date = get_post_meta($atts['id'], '_wpt_date', true);
    $time = get_post_meta($atts['id'], '_wpt_time', true);
    $message = get_post_meta($atts['id'], '_wpt_message', true);
    $text_color = get_post_meta($atts['id'], '_wpt_text_color', true);
    $expiry_action = get_post_meta($atts['id'], '_wpt_expiry_action', true) ?: 'message';
    $recurring_type = get_post_meta($atts['id'], '_wpt_recurring_type', true) ?: 'none';
$recurring_interval = get_post_meta($atts['id'], '_wpt_recurring_interval', true) ?: 0;
$timer_style = get_post_meta($atts['id'], '_wpt_timer_style', true) ?: 'default';
$bg_color = get_post_meta($atts['id'], '_wpt_bg_color', true);
$font_size = get_post_meta($atts['id'], '_wpt_font_size', true);

    $datetime = $date . 'T' . $time;

    ob_start();
    ?>

   <div class="wpt-timer"
    data-datetime="<?php echo esc_attr($datetime); ?>"
    data-message="<?php echo esc_attr($message); ?>"
    data-expiry-action="<?php echo esc_attr($expiry_action); ?>"
    data-recurring-interval="<?php echo esc_attr($recurring_interval); ?>"
    data-recurring-type="<?php echo esc_attr($recurring_type); ?>"
    data-style="<?php echo esc_attr($timer_style); ?>"
    style="color:<?php echo esc_attr($text_color); ?>;
           background-color:<?php echo esc_attr($bg_color); ?>;
           font-size:<?php echo esc_attr($font_size); ?>px;
           padding:10px;
           display:inline-block;">
</div>

    <?php
    return ob_get_clean();
}
add_shortcode('wpt_timer', 'wpt_timer_shortcode');

function wpt_enqueue_scripts() {

    wp_enqueue_script(
        'wpt-timer-js',
        plugin_dir_url(__FILE__) . 'assets/js/timer.js',
        [],
         time(),
        true
    );

    wp_enqueue_style(
        'wpt-timer-css',
        plugin_dir_url(__FILE__) . 'assets/css/style.css'
    );
}
add_action('wp_enqueue_scripts', 'wpt_enqueue_scripts');

// Add Shortcode Column
function wpt_add_shortcode_column($columns) {
    $columns['shortcode'] = 'Shortcode';
    return $columns;
}
add_filter('manage_wpt_timer_posts_columns', 'wpt_add_shortcode_column');

// Show Shortcode in Column
function wpt_show_shortcode_column($column, $post_id) {
    if ($column === 'shortcode') {
        echo '<input type="text" onclick="this.select();" value="[wpt_timer id=\'' . $post_id . '\']" readonly style="width:100%;cursor:pointer;">';
    }
}
add_action('manage_wpt_timer_posts_custom_column', 'wpt_show_shortcode_column', 10, 2);