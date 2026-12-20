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

        $targetDir = FCPATH . 'uploads/' . $folder;
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $newName = time() . '_' . bin2hex(random_bytes(10)) . '.' . self::extension($file);
        $file->move($targetDir, $newName);

        self::deleteOld($existing);

        return 'uploads/' . $folder . '/' . $newName;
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
