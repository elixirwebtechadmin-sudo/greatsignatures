<?php

namespace App\Filters;

use App\Libraries\AdminUpload;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Checks every file sent to an admin form before the form is saved, so a bad
 * file gives a clear message and nothing is half-saved.
 */
class ImageUploadFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $files = $request->getFiles();
        $error = null;
        array_walk_recursive($files, static function ($file) use (&$error) {
            $error ??= AdminUpload::error($file);
        });

        if ($error !== null) {
            return redirect()->back()->withInput()->with('error', $error);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
