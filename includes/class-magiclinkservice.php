<?php

namespace WPMagicLoginLink;

class MagicLinkService {

    private $tokens;

    public function __construct($tokens){

        $this->tokens = $tokens;

    }

    public function sendLink($email){

        $user = get_user_by('email',$email);

        if(!$user){
            return false;
        }

        $token = $this->tokens->generateToken($user->ID);

        $url = add_query_arg(

            [
                'wpmll_login' => 1,
                'user' => $user->ID,
                'token' => $token
            ],

            site_url()

        );

        wp_mail(

            $user->user_email,
            'Your Magic Login Link',
            'Click this link to log in: '.$url

        );

        return true;

    }

}