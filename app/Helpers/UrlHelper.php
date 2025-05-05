<?php

namespace App\Helpers;

use Filament\Notifications\Notification;
//https://laracasts.com/discuss/channels/livewire/how-to-get-valid-livewire-current-url
class UrlHelper
{
    public static  function getValueUrlSegment($url, $pattern, $variable){
        // Hapus domain dari URL jika ada
        $urlPath = parse_url($url, PHP_URL_PATH);
        $json = new \stdClass;
        $json->pattern = $pattern;
        $json->url = $url;
        $json->urlPath = $urlPath;
//        Notification::make()
//            ->title('$urlPath')
//            ->body($urlPath)
//            ->success()
//            ->send();
        // Ganti `{namavariable}` atau `{namavariable?}` dengan regex
        $regexPattern = preg_replace_callback('/\{(\w+)\??\}/', function ($matches) {
            $newVariableRegex = '(?P<' . $matches[1] . '>[^/]+)?';
            return $newVariableRegex;
        }, $pattern);
        // Tambahkan pembatas regex
        //        $regexPattern = "/ez-type-model-arrays\/(?P<type>[^\/]+)?\/(?P<module_name>[^\/]+)?$/";
        //tambah .* sebelum $#
        $regexPattern = "#" . str_replace('/', '\/', $regexPattern) . ".*$#";
        $json->regexPattern = $regexPattern;
//        Notification::make()
//          ->title('$regexPattern')
//          ->body(json_encode($json))
//          ->success()
//          ->send();
//        dd(json_encode($json));
        // Coba cocokkan regex dengan URL
        if (preg_match($regexPattern, $urlPath, $matches)) {
            return $matches[$variable] ?? "";
        }

        return "";
    }

}
