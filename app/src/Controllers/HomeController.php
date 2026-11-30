<?php

namespace App\Controllers;

use App\Services\ContentfulService;
use App\ViewModels\HomeViewModel;

class HomeController
{
    public function home($vars = [])
    {
        // Normally you would get the entry ID from the route parameter, database, or query string, but for this example, we'll use a hardcoded ID.

        // YOU SHOULD REPLACE THIS WITH YOUR OWN CONTENTFUL ENTRY ID
        $entryId = '5XCAiyBgZCXD63nr8raAqg';

        try {
            // Created here (not in the constructor) so missing keys or a Contentful outage
            // are caught below instead of crashing the page.
            $content = (new ContentfulService())->getEntry($entryId);
        } catch (\Throwable $e) {
            error_log('Contentful unavailable: ' . $e->getMessage());
            $content = null; // the view falls back to built-in content
        }

        $vm = new HomeViewModel($content);
        require __DIR__ . '/../Views/home/index.php';
    }
}
