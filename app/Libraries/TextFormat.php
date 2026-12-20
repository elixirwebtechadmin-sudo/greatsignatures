<?php

namespace App\Libraries;

/** Turns text typed in the admin panel into safe HTML. Any HTML in the text is shown as plain text. */
class TextFormat
{
    /**
     * - an empty line starts a new paragraph
     * - "## Heading" is a heading
     * - lines starting with "- " are a bullet list
     * - email addresses become links
     */
    public static function toHtml(string $text): string
    {
        $text = str_replace("\r\n", "\n", $text);
        $text = preg_replace('/^(##\s+.+)$/m', "\n$1\n", $text);
        // A list may touch the normal lines above and below it
        $text = preg_replace('/^(?!- )(.+)\n(?=- )/m', "$1\n\n", $text);
        $text = preg_replace('/^(- .+)\n(?!- |\n)/m', "$1\n\n", $text);

        $html = '';
        foreach (preg_split('/\n\s*\n/', trim($text), -1, PREG_SPLIT_NO_EMPTY) as $block) {
            $block = trim($block);
            if (preg_match('/^##\s+(.+)$/', $block, $m)) {
                $html .= '<h2>' . self::line($m[1]) . "</h2>\n";
            } elseif (preg_match('/^(- .+(\n|$))+$/', $block)) {
                $items = array_map(static fn ($l) => '<li>' . self::line(substr($l, 2)) . '</li>', explode("\n", $block));
                $html .= '<ul>' . implode('', $items) . "</ul>\n";
            } else {
                $html .= '<p>' . nl2br(self::line($block)) . "</p>\n";
            }
        }
        return $html;
    }

    private static function line(string $text): string
    {
        return preg_replace('/[A-Za-z0-9._+-]+@[A-Za-z0-9-]+(\.[A-Za-z0-9-]+)+/', '<a href="mailto:$0">$0</a>', esc(trim($text)));
    }
}
