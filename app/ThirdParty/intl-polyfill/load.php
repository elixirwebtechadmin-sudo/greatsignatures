<?php

/**
 * Lets the site run on servers where the PHP "intl" extension is not installed.
 *
 * Loads Symfony's pure-PHP replacement for the parts of intl that CodeIgniter
 * uses (Locale, MessageFormatter, NumberFormatter, IntlDateFormatter...).
 * It supports English only, which is what this site uses. When the server
 * does have intl, nothing here is loaded and the real extension is used.
 *
 * Source: https://github.com/symfony/polyfill (MIT licence, see LICENSE)
 */

if (extension_loaded('intl')) {
    return;
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'Symfony\\Polyfill\\Intl\\';
    if (str_starts_with($class, $prefix)) {
        $file = __DIR__ . '/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
        if (is_file($file)) {
            require $file;
        }
        return;
    }

    // Global classes that intl normally provides
    $stubs = [
        'Locale'            => 'Icu',
        'NumberFormatter'   => 'Icu',
        'IntlDateFormatter' => 'Icu',
        'Collator'          => 'Icu',
        'IntlListFormatter' => 'Icu',
        'MessageFormatter'  => 'MessageFormatter',
        'IntlException'     => 'MessageFormatter',
        'Normalizer'        => 'Normalizer',
    ];
    if (isset($stubs[$class])) {
        require __DIR__ . '/' . $stubs[$class] . '/Resources/stubs/' . $class . '.php';
    }
});

foreach (['Icu', 'MessageFormatter', 'Normalizer', 'Grapheme'] as $part) {
    require __DIR__ . '/' . $part . '/bootstrap.php';
}

define('INTL_POLYFILL_LOADED', true);
