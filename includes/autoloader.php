<?php

namespace WPMagicLoginLink;

class Autoloader {

    public static function register(){

        spl_autoload_register([self::class,'autoload']);

    }

    private static function autoload($class){

        if(strpos($class,'WPMagicLoginLink\\') !== 0){
            return;
        }

        $class = str_replace('WPMagicLoginLink\\','',$class);

        $file = WPMLL_PATH.'includes/class-'.strtolower($class).'.php';

        if(file_exists($file)){
            require $file;
        }

    }

}