<?php

if (!function_exists('ar')) {
    function ar($text)
    {

        static $Arabic = null;
        if (!$text)
            return $text;

        if ($Arabic === null) {
            if (!class_exists('I18N_Arabic')) {
                require_once base_path('vendor/ar-php/ar-php/I18N/Arabic.php');
            }
            $Arabic = new \I18N_Arabic('Glyphs');
        }

        $result = $Arabic->utf8Glyphs($text);
        // \Illuminate\Support\Facades\Log::info("ArabicHelper: Input: $text, Output: $result");
        return $result;

    }
}
