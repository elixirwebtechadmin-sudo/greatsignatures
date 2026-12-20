<?php

/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the framework's
 * execution.
 *
 * This can be looked at as a `master helper` file that is
 * loaded early on, and may also contain additional functions
 * that you'd like to use throughout your entire application
 *
 * @see: https://codeigniter.com/user_guide/extending/common.html
 */

if (! function_exists('page_url')) {
    /**
     * Full address for a link typed in the admin panel (menus, banners, footer).
     * "/entrepreneurs" gets the site's base URL in front; "#", complete
     * addresses, mailto: and tel: links stay as they are.
     */
    function page_url(?string $link): string
    {
        $link = trim((string) $link);

        if ($link === '') {
            return '#';
        }
        if (preg_match('~^(#|//|[a-z][a-z0-9+.-]*:)~i', $link)) {
            return $link;
        }

        return base_url($link);
    }
}
