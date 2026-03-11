<?php
/*
Plugin Name: WP Magic Login Link
Description: Allows users to securely log in using a one-click email magic link instead of a password.
Version: 1.0
Author: Example Developer
*/

if(!defined('ABSPATH')) exit;

define('WPMLL_PATH', plugin_dir_path(__FILE__));
define('WPMLL_URL', plugin_dir_url(__FILE__));

require_once WPMLL_PATH.'includes/Autoloader.php';

WPMagicLoginLink\Autoloader::register();

function wpmll_boot(){

    $plugin = new WPMagicLoginLink\Plugin();
    $plugin->init();

}

wpmll_boot();