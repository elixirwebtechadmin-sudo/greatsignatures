<?php

namespace App\Controllers\Admin;

/**
 * Runs the database updates (migrations) from the admin panel, for hosting
 * where "php spark migrate" cannot be run. Safe to press more than once.
 */
class DatabaseController extends AdminBaseController
{
    /** Names of updates not yet run, for the dashboard notice */
    public static function pending(): array
    {
        try {
            $runner = service('migrations');
            $runner->setNamespace('App');
            $done = db_connect()->tableExists('migrations')
                ? array_column(db_connect()->table('migrations')->select('version')->get()->getResultArray(), 'version')
                : [];
            $names = [];
            foreach ($runner->findMigrations() as $migration) {
                if (!in_array($migration->version, $done, true)) {
                    $names[] = $migration->name;
                }
            }
            return $names;
        } catch (\Throwable $e) {
            log_message('error', 'Could not check database updates: ' . $e->getMessage());
            return [];
        }
    }

    public function update()
    {
        try {
            $runner = service('migrations');
            $runner->setNamespace('App');
            $runner->latest();
        } catch (\Throwable $e) {
            log_message('error', 'Database update failed: ' . $e->getMessage());
            return redirect()->to('/admin')->with('error', 'The database update did not finish: ' . $e->getMessage());
        }
        return redirect()->to('/admin')->with('success', 'Database updated.');
    }
}
