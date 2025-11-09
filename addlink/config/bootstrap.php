<?php
/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link          https://cakephp.org CakePHP(tm) Project
 * @since         0.10.8
 * @license       https://opensource.org/licenses/mit-license.php MIT License
 */

/*
 * Configure paths required to find CakePHP + general filepath constants
 */
require __DIR__ . '/paths.php';

/*
 * Bootstrap CakePHP.
 *
 * Does the various bits of setup that CakePHP needs to do.
 * This includes:
 *
 * - Registering the CakePHP autoloader.
 * - Setting the default application paths.
 */
require CORE_PATH . 'config' . DS . 'bootstrap.php';

// Early check: require the PHP intl extension. If it's not enabled, show
// a friendly message with instructions and stop further bootstrap to avoid
// obscure runtime errors later in the app.
if (!extension_loaded('intl')) {
    // If running via web, show an HTML page with steps and a copy-paste
    // message for hosting support. If CLI, print to STDERR.
    if (php_sapi_name() !== 'cli') {
        header('Content-Type: text/html; charset=utf-8', true, 500);
        echo '<!doctype html><html><head><meta charset="utf-8"><title>Intl extension required</title>';
        echo '<style>body{font-family:Segoe UI,Arial,sans-serif;margin:36px;color:#222}';
        echo 'code{background:#f4f4f4;padding:2px 6px;border-radius:4px;font-size:0.95em}';
        echo 'pre{background:#f8f8f8;border:1px solid #eee;padding:12px;border-radius:6px;overflow:auto}</style>';
        echo '</head><body>';
        echo '<h1>PHP <code>intl</code> extension is required</h1>';
        echo '<p>This application requires the PHP <code>intl</code> extension but it is not enabled on this server.</p>';
        echo '<p>To diagnose quickly, open <a href="/check_intl.php">/check_intl.php</a> which prints the loaded <code>php.ini</code> and exact instructions.';
        echo ' You can also read the project instructions: <a href="/INTL_ENABLE.md">INTL_ENABLE.md</a>.</p>';
        echo '<h3>Message to send to hosting support</h3>';
        echo '<pre>Hello,' . "\n";
        echo 'Please enable the PHP intl extension (php_intl / php-intl) for my site (PHP ' . PHP_VERSION . ').';
        echo "\n" . 'If you need the exact php.ini location or further details, see /check_intl.php on my site.' . "\n";
        echo 'Thank you.';
        echo '</pre>';
        echo '<p>If you control the server, follow the instructions in <code>INTL_ENABLE.md</code> in the project root to enable it locally (XAMPP, apt/yum, php.ini edits) and restart Apache or php-fpm.</p>';
        echo '</body></html>';
    } else {
        fwrite(STDERR, "ERROR: PHP intl extension is not enabled. See INTL_ENABLE.md for instructions.\n");
    }

    // Stop bootstrap to avoid later fatal errors that are harder to diagnose.
    exit(1);
}

use Cake\Cache\Cache;
use Cake\Console\ConsoleErrorHandler;
use Cake\Core\Configure;
use Cake\Core\Configure\Engine\PhpConfig;
use Cake\Database\Type;
use Cake\Datasource\ConnectionManager;
use Cake\Error\ErrorHandler;
use Cake\Http\ServerRequest;
use Cake\Log\Log;
use Cake\Mailer\Email;
use Cake\Mailer\TransportFactory;
use Cake\Utility\Inflector;
use Cake\Utility\Security;

/*
 * Uncomment block of code below if you want to use `.env` file during development.
 * You should copy `config/.env.example to `config/.env` and set/modify the
 * variables as required.
 *
 * It is HIGHLY discouraged to use a .env file in production, due to security risks
 * and decreased performance on each request. The purpose of the .env file is to emulate
 * the presence of the environment variables like they would be present in production.
 */
//if (!env('APP_NAME') && file_exists(CONFIG . '.env')) {
//    $dotenv = new \josegonzalez\Dotenv\Loader([CONFIG . '.env']);
//    $dotenv->parse()
//        ->putenv()
//        ->toEnv()
//        ->toServer();
//}

/*
 * Read configuration file and inject configuration into various
 * CakePHP classes.
 *
 * By default there is only one configuration file. It is often a good
 * idea to create multiple configuration files, and separate the configuration
 * that changes from configuration that does not. This makes deployment simpler.
 */
try {
    Configure::config('default', new PhpConfig());
    Configure::load('app', 'default', false);
    if (file_exists(CONFIG . 'configure.php')) {
        Configure::load('configure', 'default');
    }
    if (file_exists(CONFIG . 'app_vars.php')) {
        Configure::load('app_vars', 'default');
    }
    if (file_exists(CONFIG . 'email.php')) {
        Configure::load('email', 'default');
    }
} catch (\Exception $e) {
    exit($e->getMessage() . "\n");
}

/*
 * Load an environment local configuration file to provide overrides to your configuration.
 * Notice: For security reasons app_local.php will not be included in your git repo.
 */
//if (file_exists(CONFIG . 'app_local.php')) {
//    Configure::load('app_local', 'default');
//}

/*
 * When debug = true the metadata cache should only last
 * for a short time.
 */
if (Configure::read('debug')) {
    Configure::write('Cache._cake_model_.duration', '+2 minutes');
    Configure::write('Cache._cake_core_.duration', '+2 minutes');
    // disable router cache during development
    Configure::write('Cache._cake_routes_.duration', '+2 seconds');
}

/*
 * Set the default server timezone. Using UTC makes time calculations / conversions easier.
 * Check http://php.net/manual/en/timezones.php for list of valid timezone strings.
 */
date_default_timezone_set(Configure::read('App.defaultTimezone'));

/*
 * Configure the mbstring extension to use the correct encoding.
 */
mb_internal_encoding(Configure::read('App.encoding'));

/*
 * Set the default locale. This controls how dates, number and currency is
 * formatted and sets the default language to use for translations.
 */
ini_set('intl.default_locale', Configure::read('App.defaultLocale'));

/*
 * Register application error and exception handlers.
 */
$isCli = PHP_SAPI === 'cli';
if ($isCli) {
    (new ConsoleErrorHandler(Configure::read('Error')))->register();
} else {
    (new ErrorHandler(Configure::read('Error')))->register();
}

/*
 * Include the CLI bootstrap overrides.
 */
if ($isCli) {
    require __DIR__ . '/bootstrap_cli.php';
}

/*
 * Set the full base URL.
 * This URL is used as the base of all absolute links.
 *
 * If you define fullBaseUrl in your config file you can remove this.
 */
if (!Configure::read('App.fullBaseUrl')) {
    $s = null;
    if (env('HTTPS')) {
        $s = 's';
    }

    $httpHost = env('HTTP_HOST');
    if (isset($httpHost)) {
        Configure::write('App.fullBaseUrl', 'http' . $s . '://' . $httpHost);
    }
    unset($httpHost, $s);
}

Cache::setConfig(Configure::consume('Cache'));
ConnectionManager::setConfig(Configure::consume('Datasources'));
TransportFactory::setConfig(Configure::consume('EmailTransport'));
Email::setConfig(Configure::consume('Email'));
Log::setConfig(Configure::consume('Log'));
Security::setSalt(Configure::consume('Security.salt'));

// App functions
include CONFIG . 'functions.php';
include CONFIG . 'app_config.php';

/*
 * The default crypto extension in 3.0 is OpenSSL.
 * If you are migrating from 2.x uncomment this code to
 * use a more compatible Mcrypt based implementation
 */
//Security::engine(new \Cake\Utility\Crypto\Mcrypt());

/*
 * Setup detectors for mobile and tablet.
 */
ServerRequest::addDetector('mobile', function ($request) {
    $detector = new \Detection\MobileDetect();

    return $detector->isMobile();
});
ServerRequest::addDetector('tablet', function ($request) {
    $detector = new \Detection\MobileDetect();

    return $detector->isTablet();
});

/*
 * Enable immutable time objects in the ORM.
 *
 * You can enable default locale format parsing by adding calls
 * to `useLocaleParser()`. This enables the automatic conversion of
 * locale specific date formats. For details see
 * @link https://book.cakephp.org/3/en/core-libraries/internationalization-and-localization.html#parsing-localized-datetime-data
 */
Type::build('time')
    ->useImmutable();
Type::build('date')
    ->useImmutable();
Type::build('datetime')
    ->useImmutable();
Type::build('timestamp')
    ->useImmutable();

\Cake\Event\EventManager::instance()->on('Auth.afterIdentify', function ($event, $result, $auth) {
    $users = \Cake\ORM\TableRegistry::getTableLocator()->get('Users');
    /**
     * @var \App\Model\Entity\User $user
     */
    $user = $users->get($result['id']);
    $user->setDirty('modified', true);
    $user->login_ip = get_ip();
    $users->save($user);
});

\Cake\Event\EventManager::instance()->on('SocialAuth.afterIdentify', function ($event, $result) {
    $users = \Cake\ORM\TableRegistry::getTableLocator()->get('Users');
    /**
     * @var \App\Model\Entity\User $user
     */
    $user = $users->get($result['id']);
    $user->setDirty('modified', true);
    $user->login_ip = get_ip();
    $users->save($user);
});

/*
 * Custom Inflector rules, can be set to correctly pluralize or singularize
 * table, model, controller names or whatever other string is passed to the
 * inflection functions.
 */
//Inflector::rules('plural', ['/^(inflect)or$/i' => '\1ables']);
//Inflector::rules('irregular', ['red' => 'redlings']);
//Inflector::rules('uninflected', ['dontinflectme']);
//Inflector::rules('transliteration', ['/å/' => 'aa']);
