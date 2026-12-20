<?php

namespace App\Controllers;

use App\Libraries\FeedImporter;

class NewsImport extends BaseController
{
    /** GET /news/import — called by the site itself after each page load; safe for a cron job too */
    public function importFeeds()
    {
        return $this->response
            ->setHeader('Cache-Control', 'no-store')
            ->setJSON((new FeedImporter())->runIfDue());
    }
}
