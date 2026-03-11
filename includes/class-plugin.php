<?php

namespace WPMagicLoginLink;

class Plugin {

    public function init(){

        $tokens = new TokenManager();
        $service = new MagicLinkService($tokens);

        new LoginController($service);
        new AdminSettings();

    }

}