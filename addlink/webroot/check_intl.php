<?php
// Simple diagnostic to check if the PHP intl extension is enabled
header('Content-Type: text/plain; charset=utf-8');

echo "PHP intl extension diagnostic\n";
echo str_repeat('=', 40) . "\n";
echo "PHP version: " . PHP_VERSION . "\n";
echo "Loaded php.ini: " . (php_ini_loaded_file() ?: 'none') . "\n";
echo "extension_dir: " . ini_get('extension_dir') . "\n";
echo "\n";

if (extension_loaded('intl')) {
    echo "RESULT: intl extension is ENABLED\n";
    echo "You should be able to run your script now.\n";
    exit(0);
}

echo "RESULT: intl extension is NOT enabled\n\n";

echo "What to do next:\n";
echo "1) Note the php.ini path shown above. Open that file in a text editor.\n";
echo "2) On Windows/XAMPP look for a line like: ;extension=php_intl.dll\n";
echo "   Remove the leading semicolon to enable it: extension=php_intl.dll\n";
echo "   On Linux look for: ;extension=intl or install the package (php-intl).\n";
echo "3) If the DLL is missing on Windows, verify the ICU DLLs (icu*.dll) exist in the PHP folder (or Apache bin) shipped with XAMPP.\n";
echo "4) Restart Apache (or php-fpm) after editing php.ini.\n";
echo "\n";
echo "If you cannot edit php.ini (shared hosting), copy the text from INTL_ENABLE.md and send it to your host's support.\n";

// End
