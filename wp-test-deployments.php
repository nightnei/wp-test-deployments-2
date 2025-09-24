<?php
/**
 * Plugin Name: WP Test Deployments 2
 * Description: A simple Hello World 2 plugin to test GitHub deployments on WordPress.com.
 * Version: 1.0.0
 * Author: Your Name
 */

add_action('admin_notices', function () {
    echo '<div><p>Hello World 2 from GitHub deployment!</p></div>';
});
