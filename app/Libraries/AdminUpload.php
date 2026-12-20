<?php

namespace App\Libraries;

/**
 * Small helper for handling image uploads from admin forms.
 * Files are stored under public/uploads/{folder}/ and the returned
 * value is the relative path to save in the database (e.g. uploads/banners/xyz.jpg).
 */
class AdminUpload
{
    /**
     * @param \CodeIgniter\HTTP\Files\UploadedFile|null $file
     * @param string $folder e.g. 'entrepreneurs', 'banners', 'gallery'
     * @param string|null $existing existing relative path to fall back to / delete on replace
     * @return string|null new relative path, existing path if no new file uploaded, or null
     */
    public static function handle($file, string $folder, ?string $existing = null): ?string
    {
        if (!$file || !$file->isValid() || $file->hasMoved()) {
            return $existing;
        }

        $targetDir = FCPATH . 'uploads/' . $folder;
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $newName = $file->getRandomName();
        $file->move($targetDir, $newName);

        // Clean up the old local file if we're replacing it (only if it was a local upload, not an external URL)
        if ($existing && strpos($existing, 'uploads/') === 0) {
            $oldPath = FCPATH . $existing;
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        return 'uploads/' . $folder . '/' . $newName;
    }
}
