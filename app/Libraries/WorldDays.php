<?php

namespace App\Libraries;

/** International days, from Admin > World Days (or the starting list before the database update) */
class WorldDays
{
    private static ?array $all = null;

    /** @return list<array{month:int, day:int, name:string, note:string}> sorted by date */
    public static function all(): array
    {
        if (self::$all === null) {
            try {
                $db = db_connect();
                $rows = $db->tableExists('world_days')
                    ? $db->table('world_days')->where('is_active', 1)->orderBy('month')->orderBy('day')->orderBy('id')->get()->getResultArray()
                    : null;
            } catch (\Throwable $e) {
                $rows = null;
            }
            self::$all = $rows ?? array_map(static fn ($d) => ['month' => $d[0], 'day' => $d[1], 'name' => $d[2], 'note' => $d[3]], require APPPATH . 'Database/world_days.php');
        }
        return self::$all;
    }

    public static function today(): \DateTimeImmutable
    {
        return new \DateTimeImmutable('today', new \DateTimeZone('Asia/Kolkata'));
    }

    /** Days on today's date */
    public static function onToday(): array
    {
        $t = self::today();
        return array_values(array_filter(self::all(), static fn ($d) => (int) $d['month'] === (int) $t->format('n') && (int) $d['day'] === (int) $t->format('j')));
    }

    /** The next days after today, going round to January */
    public static function upcoming(int $count = 3): array
    {
        $t = self::today();
        $now = (int) $t->format('n') * 100 + (int) $t->format('j');
        $later = $soon = [];
        foreach (self::all() as $d) {
            if ((int) $d['month'] * 100 + (int) $d['day'] > $now) {
                $soon[] = $d;
            } else {
                $later[] = $d;
            }
        }
        return array_slice(array_merge($soon, $later), 0, $count);
    }

    public static function label(array $d): string
    {
        return (int) $d['day'] . ' ' . date('F', mktime(0, 0, 0, (int) $d['month'], 1));
    }
}
