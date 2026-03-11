<?php

namespace WPMagicLoginLink;

class LoginController {

    private $service;

    public function __construct($service){

        $this->service = $service;

        add_shortcode('wp_magic_login_form',[$this,'form']);

        add_action('init',[$this,'handleLogin']);

    }

    public function form(){

        ob_start();

        ?>

        <form method="post">

        <input type="email" name="wpmll_email" placeholder="Enter your email" required>

        <button type="submit" name="wpmll_submit">Send Login Link</button>

        </form>

        <?php

        if(isset($_POST['wpmll_submit'])){

            $this->service->sendLink($_POST['wpmll_email']);

            echo "<p>If the email exists, a login link has been sent.</p>";

        }

        return ob_get_clean();

    }

    public function handleLogin(){

        if(!isset($_GET['wpmll_login'])){
            return;
        }

        $user_id = intval($_GET['user']);
        $token = sanitize_text_field($_GET['token']);

        $tokens = new TokenManager();

        if(!$tokens->validateToken($user_id,$token)){
            wp_die('Invalid or expired login link.');
        }

        wp_set_auth_cookie($user_id);

        wp_redirect(admin_url());

        exit;

    }

}