<?php

namespace Config;

/**
 * Paths
 *
 * Holds the paths that are used by the system to
 * locate the main directories, app, system, etc.
 *
 * Modifying these allows you to restructure your application,
 * share a system folder between multiple applications, and more.
 *
 * All paths are relative to the project's root folder.
 *
 * NOTE: This class is required prior to Autoloader instantiation,
 *       and does not extend BaseConfig.
 */
class Paths
{
    /**
     * ---------------------------------------------------------------
     * SYSTEM FOLDER NAME
     * ---------------------------------------------------------------
     *
     * This must contain the name of your "system" folder. Include
     * the path if the folder is not in the same directory as this file.
     */
    public string $systemDirectory = __DIR__ . '/../../system';

    /**
     * ---------------------------------------------------------------
     * APPLICATION FOLDER NAME
     * ---------------------------------------------------------------
     *
     * If you want this front controller to use a different "app"
     * folder than the default one you can set its name here. The folder
     * can also be renamed or relocated anywhere on your server. If
     * you do, use a full server path.
     *
     * @see http://codeigniter.com/user_guide/general/managing_apps.html
     */
    public string $appDirectory = __DIR__ . '/..';

    /**
     * ---------------------------------------------------------------
     * WRITABLE DIRECTORY NAME
     * ---------------------------------------------------------------
     *
     * This variable must contain the name of your "writable" directory.
     * The writable directory allows you to group all directories that
     * need write permission to a single place that can be tucked away
     * for maximum security, keeping it out of the app and/or
     * system directories.
     */
    public string $writableDirectory = __DIR__ . '/../../writable';

    /**
     * ---------------------------------------------------------------
     * TESTS DIRECTORY NAME
     * ---------------------------------------------------------------
     *
     * This variable must contain the name of your "tests" directory.
     */
    /**
     * Great Signatures: on some hosts (for example Plesk on Windows) the site may
     * not be allowed to write inside its own "writable" folder. The site then uses
     * a folder in the server's temporary directory instead, so it keeps working.
     * Fixing the folder permissions is still the better solution.
     */
    public function __construct()
    {
        $own = $this->writableDirectory;
        if (self::canWrite($own . '/cache') && self::canWrite($own . '/session') && self::canWrite($own . '/logs')) {
            return;
        }

        $fallback = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'greatsignatures-' . substr(md5(realpath($own) ?: $own), 0, 10);
        foreach (['', '/cache', '/session', '/logs', '/debugbar', '/uploads'] as $folder) {
            if (! is_dir($fallback . $folder)) {
                @mkdir($fallback . $folder, 0700, true);
            }
        }
        if (self::canWrite($fallback . '/cache')) {
            $this->writableDirectory = $fallback;
        }
    }

    /** is_writable() is unreliable on Windows, so really try to create a file */
    private static function canWrite(string $folder): bool
    {
        $test = $folder . DIRECTORY_SEPARATOR . '.write-test-' . bin2hex(random_bytes(4));
        if (! is_dir($folder) || @file_put_contents($test, 'ok') === false) {
            return false;
        }
        @unlink($test);
        return true;
    }

    public string $testsDirectory = __DIR__ . '/../../tests';

    /**
     * ---------------------------------------------------------------
     * VIEW DIRECTORY NAME
     * ---------------------------------------------------------------
     *
     * This variable must contain the name of the directory that
     * contains the view files used by your application. By
     * default this is in `app/Views`. This value
     * is used when no value is provided to `Services::renderer()`.
     */
    public string $viewDirectory = __DIR__ . '/../Views';

    /**
     * ---------------------------------------------------------------
     * ENVIRONMENT DIRECTORY NAME
     * ---------------------------------------------------------------
     *
     * This variable must contain the name of the directory where
     * the .env file is located.
     * Please consider security implications when changing this
     * value - the directory should not be publicly accessible.
     */
    public string $envDirectory = __DIR__ . '/../../';
}
