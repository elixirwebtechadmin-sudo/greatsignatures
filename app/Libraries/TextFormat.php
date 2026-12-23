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
        $html = esc(trim($text));
        // [label](/page) or [label](https://...)
        $html = preg_replace_callback('~\[([^\]]+)\]\(((?:/|https?://)[^)\s]*)\)~', static function ($m) {
            $url = str_starts_with($m[2], '/') ? base_url(ltrim(html_entity_decode($m[2]), '/')) : html_entity_decode($m[2]);
            return '<a href="' . esc($url, 'attr') . '">' . $m[1] . '</a>';
        }, $html);
        return preg_replace('/(?<![\w.+-])[A-Za-z0-9._+-]+@[A-Za-z0-9-]+(\.[A-Za-z0-9-]+)+/', '<a href="mailto:$0">$0</a>', $html);
    }

    /**
     * Splits page text into its opening text and its list items ("- " lines),
     * for the alphabetical and numbered page layouts.
     * @return array{intro: string, items: list<array{title: string, text: string}>}
     */
    public static function listItems(string $text): array
    {
        $intro = [];
        $items = [];
        foreach (preg_split('/\R/', $text) as $row) {
            if (preg_match('/^\s*-\s+(.+)$/', $row, $m)) {
                $parts   = preg_split('/\s+[—–-]\s+/u', trim($m[1]), 2);
                $items[] = ['title' => $parts[0], 'text' => $parts[1] ?? ''];
            } else {
                $intro[] = $row;
            }
        }
        return ['intro' => trim(implode("\n", $intro)), 'items' => $items];
    }

    public static function inline(string $text): string
    {
        return self::line($text);
    }
}
