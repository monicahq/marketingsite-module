<?php

namespace Modules\MarketingSite\Http;

use Illuminate\Support\Arr;
use Nwidart\Modules\Facades\Module;

class Helper
{
    public static function localizedMarkdownPath(string $name)
    {
        $localName = preg_replace('#(\.md)$#i', '.'.app()->getLocale().'$1', $name);

        $markdown = Module::getModulePath('Marketingsite');
        
        return Arr::first([
            $markdown.'resources/markdown/'.$localName,
            $markdown.'resources/markdown/'.$name,
        ], function ($path) {
            return file_exists($path);
        });
    }
}
