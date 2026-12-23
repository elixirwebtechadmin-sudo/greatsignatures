<?php

namespace App\Libraries;

/** The parts of a business profile, in the order shown, each of which can be hidden */
class ProfileSections
{
    public const ALL = [
        'bio'             => 'Bio',
        'achievements'    => 'Achievements',
        'awards'          => 'Awards and Recognitions',
        'company'         => 'Company Details',
        'contact'         => 'Contact',
        'enquiry'         => 'Enquiry: Business',
        'family'          => 'Family',
        'gallery'         => 'Gallery',
        'great_signature' => 'Great Signature for the World',
        'message'         => 'Message',
        'moments'         => 'Moments of Life',
        'social'          => 'Social Media Pages',
        'website'         => 'Website',
    ];

    public const SOCIAL = [
        'facebook'  => 'Facebook',
        'instagram' => 'Instagram',
        'threads'   => 'Threads',
        'x_url'     => 'X',
        'youtube'   => 'YouTube',
    ];

    /** @return string[] keys of the sections switched off for this profile */
    public static function hidden(array $profile): array
    {
        return array_values(array_filter(explode(',', (string) ($profile['hidden_sections'] ?? ''))));
    }

    /** Keeps only real section keys */
    public static function clean(array $keys): string
    {
        return implode(',', array_values(array_intersect(array_keys(self::ALL), $keys)));
    }

    /** A web address a visitor can open, or null */
    public static function url(?string $value): ?string
    {
        $value = trim((string) $value);
        if ($value === '' || !preg_match('~^(https?://)?([\w-]+\.)+[a-z]{2,}(:\d+)?([/?#]\S*)?$~i', $value)) {
            return null;
        }
        return stripos($value, 'http') === 0 ? $value : 'https://' . $value;
    }

    /** The address as people say it: www.yourname.com */
    public static function shortUrl(string $url): string
    {
        return rtrim(preg_replace('~^https?://~i', '', $url), '/');
    }
}
