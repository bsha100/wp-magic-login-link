<?php

namespace WPMagicLoginLink;

class TokenManager {

    public function generateToken($user_id){

        $token = wp_generate_password(32,false,false);

        update_user_meta($user_id,'wpmll_login_token',$token);
        update_user_meta($user_id,'wpmll_token_time',time());

        return $token;

    }

    public function validateToken($user_id,$token){

        $saved = get_user_meta($user_id,'wpmll_login_token',true);
        $time = get_user_meta($user_id,'wpmll_token_time',true);

        if(!$saved) return false;

        if($saved !== $token) return false;

        if(time() - $time > 900) return false;

        return true;

    }

}