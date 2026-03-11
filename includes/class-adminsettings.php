<?php

namespace WPMagicLoginLink;

class AdminSettings {

    public function __construct(){

        add_action('admin_menu',[$this,'menu']);

    }

    public function menu(){

        add_options_page(

            'WP Magic Login Link',
            'Magic Login Link',
            'manage_options',
            'wpmll-settings',
            [$this,'page']

        );

    }

    public function page(){

        echo "<div class='wrap'>";
        echo "<h1>WP Magic Login Link</h1>";
        echo "<p>Use the shortcode below to add the login form to any page:</p>";
        echo "<code>[wp_magic_login_form]</code>";
        echo "</div>";

    }

}