<?php

namespace App\Controllers\Admin;

use App\Libraries\AdminUpload;
use App\Models\FeedSourceModel;

/** The coloured country / region tabs at the top of every page */
class RegionController extends AdminBaseController
{
    protected string $activeMenu = 'regions';

    public function index()
    {
        $ready = $this->ready();
        return $this->adminView('admin/regions/index', [
            'ready'   => $ready,
            'regions' => $ready ? db_connect()->table('regions')->orderBy('sort_order', 'ASC')->orderBy('id', 'ASC')->get()->getResultArray() : [],
            'feedCount' => array_column(db_connect()->table('feed_sources')->select('category, COUNT(*) AS n')->groupBy('category')->get()->getResultArray(), 'n', 'category'),
        ]);
    }

    public function create()
    {
        return $this->ready() ? $this->adminView('admin/regions/form', ['region' => null]) : redirect()->to('/admin/regions');
    }

    public function edit(int $id)
    {
        $region = $this->find($id);
        return $region ? $this->adminView('admin/regions/form', ['region' => $region, 'feeds' => $this->feedsOf($region)]) : $this->notFound();
    }

    public function store()
    {
        return $this->ready() ? $this->save(null) : redirect()->to('/admin/regions');
    }

    public function update(int $id)
    {
        $region = $this->find($id);
        return $region ? $this->save($region) : $this->notFound();
    }

    public function delete(int $id)
    {
        if (!$this->find($id)) {
            return $this->notFound();
        }
        db_connect()->table('regions')->where('id', $id)->delete();
        return redirect()->to('/admin/regions')->with('success', 'Tab deleted.');
    }

    private function save(?array $existing)
    {
        $name  = trim((string) $this->request->getPost('name'));
        $link  = trim((string) $this->request->getPost('link'));
        $color = strtolower(trim((string) $this->request->getPost('color')));

        $error = match (true) {
            $name === '' || mb_strlen($name) > 60                        => 'Please enter a name of up to 60 characters.',
            !preg_match('/^#[0-9a-f]{6}$/', $color)                      => 'Please choose a colour.',
            $link !== '' && !preg_match('~^(/|#|https?://)~i', $link)    => 'The link must start with / (a page on this site) or https:// (another website).',
            mb_strlen($link) > 500                                       => 'The link is too long.',
            default                                                      => null,
        };
        if ($error !== null) {
            return redirect()->to($existing ? '/admin/regions/' . $existing['id'] . '/edit' : '/admin/regions/create')->withInput()->with('error', $error);
        }

        $now  = date('Y-m-d H:i:s');
        $data = [
            'name'       => $name,
            'link'       => $link,
            'color'      => $color,
            'thumb'      => AdminUpload::handle($this->request->getFile('thumb'), 'regions', $existing['thumb'] ?? null),
            'sort_order' => (int) $this->request->getPost('sort_order'),
            'is_active'  => $this->request->getPost('is_active') ? 1 : 0,
            'updated_at' => $now,
        ];
        // Renamed tab: its news feeds and its own news page follow the new name
        if ($existing && $existing['name'] !== $name) {
            db_connect()->table('feed_sources')->where('category', $existing['name'])->update(['category' => $name]);
            db_connect()->table('news_feed')->where('category', $existing['name'])->update(['category' => $name]);
            if ($link === self::newsLink($existing['name'])) {
                $data['link'] = self::newsLink($name);
            }
        }

        $table = db_connect()->table('regions');
        $existing ? $table->where('id', $existing['id'])->update($data) : $table->insert($data + ['created_at' => $now]);

        return redirect()->to('/admin/regions')->with('success', 'Tab saved.');
    }

    /** POST admin/regions/{id}/feeds: add an RSS feed whose news shows on this tab */
    public function addFeed(int $id)
    {
        $region = $this->find($id);
        if (!$region) {
            return $this->notFound();
        }
        $url    = trim((string) $this->request->getPost('rss_url'));
        $source = mb_substr(trim((string) $this->request->getPost('source_name')), 0, 100);
        $back   = '/admin/regions/' . $id . '/edit#feeds';

        $error = match (true) {
            !preg_match('~^https?://\S+$~i', $url) || mb_strlen($url) > 500 => 'Please paste the full RSS address, starting with https://',
            (new FeedSourceModel())->where('rss_url', $url)->where('category', $region['name'])->countAllResults() > 0 => 'This feed is already added to this tab.',
            default => null,
        };
        if ($error !== null) {
            return redirect()->to($back)->withInput()->with('error', $error);
        }

        $now = date('Y-m-d H:i:s');
        db_connect()->table('feed_sources')->insert([
            'category'    => $region['name'],
            'rss_url'     => $url,
            'source_name' => $source !== '' ? $source : (string) parse_url($url, PHP_URL_HOST),
            'is_active'   => 1,
            'sort_order'  => (int) db_connect()->table('feed_sources')->selectMax('sort_order')->get()->getRow('sort_order') + 1,
            'created_at'  => $now,
            'updated_at'  => $now,
        ]);

        // The tab opens its news page, unless it was pointed somewhere else on purpose
        if (in_array(trim((string) $region['link']), ['', '#'], true)) {
            db_connect()->table('regions')->where('id', $id)->update(['link' => self::newsLink($region['name'])]);
        }
        return redirect()->to($back)->with('success', 'Feed added. Its news appears within a few minutes, once the site fetches it.');
    }

    /** POST admin/regions/{id}/feeds/{feedId}/delete */
    public function deleteFeed(int $id, int $feedId)
    {
        $region = $this->find($id);
        if (!$region) {
            return $this->notFound();
        }
        db_connect()->table('feed_sources')->where('id', $feedId)->where('category', $region['name'])->delete();
        return redirect()->to('/admin/regions/' . $id . '/edit#feeds')->with('success', 'Feed removed from this tab. News already fetched stays on the site.');
    }

    /** Feeds whose news shows on this tab (same name as the tab) */
    private function feedsOf(array $region): array
    {
        return db_connect()->table('feed_sources')->where('category', $region['name'])->orderBy('id')->get()->getResultArray();
    }

    private static function newsLink(string $name): string
    {
        $slug = url_title($name, '-', true);
        return preg_match('/^[a-z0-9_-]+$/', $slug) ? '/news/' . $slug : '';
    }

    private function find(int $id): ?array
    {
        return $this->ready() ? db_connect()->table('regions')->where('id', $id)->get()->getRowArray() : null;
    }

    private function ready(): bool
    {
        return db_connect()->tableExists('regions');
    }

    private function notFound()
    {
        return redirect()->to('/admin/regions')->with('error', 'Tab not found.');
    }
}
