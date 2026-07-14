<?php

/**
 * Plugin Name: Custom Post Type Press Releases
 * Plugin URI: https://ralfhortt.dev
 * Description: A custom post type for managing press releases
 * Version: 1.0.0
 * Author: Ralf Hortt
 * Author URI: https://ralfhortt.dev
 * Text Domain: custom-post-type-press
 * Domain Path: /languages/
 * License: MIT.
 */

namespace RalfHortt\CustomPostTypePress;

use RalfHortt\CustomPostTypePress\PostTypes\PressRelease;
use RalfHortt\Plugin\PluginFactory;

// ------------------------------------------------------------------------------
// Prevent direct file access
// ------------------------------------------------------------------------------
if (! defined('WPINC')) {
    exit;
}

// ------------------------------------------------------------------------------
// Autoloader
// ------------------------------------------------------------------------------
$autoloader = dirname(__FILE__) . '/vendor/autoload.php';

if (is_readable($autoloader)) {
    require_once $autoloader;
}

// ------------------------------------------------------------------------------
// Bootstrap
// ------------------------------------------------------------------------------
PluginFactory::create()
    ->addService(PressRelease::class)
    ->boot();
