<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * Small helper for handling image uploads from admin forms.
 * Files are stored under uploads/{folder}/ and the returned value is the
 * relative path to save in the database (e.g. uploads/banners/xyz.jpg).
 *
 * Only real images are accepted. The type is read from the file's content, and
 * the saved extension comes from that type, never from the name the browser sent.
 */
class AdminUpload
{
    private const MAX_BYTES = 5 * 1024 * 1024;

    private const TYPES = [
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_GIF  => 'gif',
        IMAGETYPE_WEBP => 'webp',
        IMAGETYPE_AVIF => 'avif',
    ];

    /** Why this file cannot be used, or null if it is fine (or none was chosen) */
    public static function error(?UploadedFile $file): ?string
    {
        if (!$file || $file->getError() === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        $name = $file->getClientName();
        if (in_array($file->getError(), [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true) || $file->getSize() > self::MAX_BYTES) {
            // The server's own PHP limit may be lower than ours
            $server = ini_parse_quantity((string) ini_get('upload_max_filesize')) ?: self::MAX_BYTES;
            $limit  = round(min(self::MAX_BYTES, $server) / 1024 / 1024, 1);
            return "\"{$name}\" is too large. Please use an image under {$limit} MB.";
        }
        if (!$file->isValid()) {
            return "\"{$name}\" could not be uploaded. Please try again.";
        }
        if (self::extension($file) === null) {
            return "\"{$name}\" is not an image we can use. Please upload a JPG, PNG, GIF, WebP or AVIF file.";
        }
        return null;
    }

    /**
     * @param string      $folder   e.g. 'entrepreneurs', 'banners', 'gallery'
     * @param string|null $existing current relative path, kept if no usable new file was sent
     */
    public static function handle(?UploadedFile $file, string $folder, ?string $existing = null): ?string
    {
        if (!$file || !$file->isValid() || $file->hasMoved() || self::error($file) !== null) {
            return $existing;
        }

        // uploads/{folder}; if that folder is missing and cannot be made (no write
        // permission on the server), the file goes straight into uploads/ instead
        $relative = 'uploads/' . $folder;
        if (!is_dir(FCPATH . $relative) && !@mkdir(FCPATH . $relative, 0755, true)) {
            $relative = 'uploads';
            if (!is_dir(FCPATH . $relative)) {
                @mkdir(FCPATH . $relative, 0755, true);
            }
        }
        $targetDir = FCPATH . $relative;
        if (!is_dir($targetDir) || !is_writable($targetDir)) {
            throw new \RuntimeException(
                'The photo cannot be saved: the website has no permission to write to the folder '
                . realpath(FCPATH) . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, 'uploads/' . $folder)
                . '. In Plesk, open File Manager, go to the "uploads" folder, choose Change Permissions and give the IIS user (IUSR / IIS_IUSRS) "Modify" permission, including sub-folders.'
            );
        }

        $newName = time() . '_' . bin2hex(random_bytes(10)) . '.' . self::extension($file);
        $file->move($targetDir, $newName);

        // The previous photo is kept, so it can be chosen again later (see library())
        return $relative . '/' . $newName;
    }

    /**
     * Photos uploaded before to this folder, newest first, plus the site's built-in
     * design photos for homepage folders. Lets the admin reuse an old photo.
     */
    public static function library(string $folder, int $limit = 80): array
    {
        $files = [];
        foreach (glob(FCPATH . 'uploads/' . $folder . '/*.{jpg,jpeg,png,gif,webp,avif}', GLOB_BRACE) ?: [] as $path) {
            $files['uploads/' . $folder . '/' . basename($path)] = filemtime($path);
        }
        arsort($files);
        $list = array_keys($files);

        if (in_array($folder, ['banners', 'articles', 'hero', 'site'], true)) {
            foreach (glob(FCPATH . 'assets/home/{hero,article,banner,special}-*.jpg', GLOB_BRACE) ?: [] as $path) {
                $list[] = 'assets/home/' . basename($path);
            }
        }
        return array_slice($list, 0, $limit);
    }

    /** The old photo picked in the form, if it really is one of library($folder) */
    public static function chosen(?string $path, string $folder): ?string
    {
        $path = trim((string) $path);
        return $path !== '' && in_array($path, self::library($folder, 1000), true) ? $path : null;
    }

    private static function extension(UploadedFile $file): ?string
    {
        $info = @getimagesize($file->getTempName());
        return $info ? (self::TYPES[$info[2]] ?? null) : null;
    }

    /** Removes a replaced file, but only if it really is inside uploads/ */
    private static function deleteOld(?string $path): void
    {
        $uploads = realpath(FCPATH . 'uploads');
        $old     = $path ? realpath(FCPATH . $path) : false;

        if ($uploads && $old && is_file($old) && str_starts_with($old, $uploads . DIRECTORY_SEPARATOR)) {
            @unlink($old);
        }
    }
}
