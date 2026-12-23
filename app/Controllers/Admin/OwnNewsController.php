<?php

namespace App\Controllers\Admin;

use App\Libraries\AdminUpload;
use App\Models\FeedSourceModel;
use App\Models\NewsFeedModel;

/**
 * Articles written by the site's own team. They live in news_feed next to the
 * RSS items and are told apart by having their full text in `content`.
 */
class OwnNewsController extends AdminBaseController
{
    protected string $activeMenu = 'own_news';

    public function index()
    {
        $ready = $this->ready();

        return $this->adminView('admin/own_news/index', [
            'ready'    => $ready,
            'articles' => $ready ? (new NewsFeedModel())->where('content IS NOT NULL')->orderBy('pub_date', 'DESC')->orderBy('id', 'DESC')->findAll() : [],
        ]);
    }

    public function create()
    {
        return $this->form(null);
    }

    public function edit(int $id)
    {
        $article = $this->findOwn($id);
        return $article ? $this->form($article) : $this->notFound();
    }

    public function store()
    {
        return $this->save(null);
    }

    public function update(int $id)
    {
        $article = $this->findOwn($id);
        return $article ? $this->save($article) : $this->notFound();
    }

    public function delete(int $id)
    {
        if (!$this->findOwn($id)) {
            return $this->notFound();
        }
        (new NewsFeedModel())->delete($id);
        return redirect()->to('/admin/my-news')->with('success', 'Article deleted.');
    }

    private function form(?array $article)
    {
        if (!$this->ready()) {
            return redirect()->to('/admin/my-news');
        }
        return $this->adminView('admin/own_news/form', ['article' => $article, 'categories' => $this->categories($article)]);
    }

    private function save(?array $existing)
    {
        if (!$this->ready()) {
            return redirect()->to('/admin/my-news');
        }

        $title    = NewsFeedModel::withoutEmoji((string) $this->request->getPost('title'));
        $summary  = NewsFeedModel::withoutEmoji((string) $this->request->getPost('description'));
        $content  = trim((string) $this->request->getPost('content'));
        $category = (string) $this->request->getPost('category');
        $author   = NewsFeedModel::withoutEmoji((string) $this->request->getPost('source'));

        $error = match (true) {
            $title === '' || mb_strlen($title) > 250                      => 'Please enter a headline of up to 250 characters.',
            !in_array($category, $this->categories($existing), true)      => 'Please choose a category.',
            $summary === '' || mb_strlen($summary) > 500                  => 'Please enter a short summary of up to 500 characters.',
            $content === ''                                               => 'Please write the article text.',
            mb_strlen($author) > 100                                      => 'The author name is too long.',
            default                                                       => null,
        };
        if ($error !== null) {
            // To the form itself, not back(): another open tab must not lose the text
            $form = $existing ? '/admin/my-news/' . $existing['id'] . '/edit' : '/admin/my-news/create';
            return redirect()->to($form)->withInput()->with('error', $error);
        }

        $data = [
            'title'       => $title,
            'description' => $summary,
            'content'     => $content,
            'category'    => $category,
            'source'      => $author !== '' ? $author : \App\Libraries\SiteInfo::get('site_name'),
            'image_url'   => AdminUpload::handle($this->request->getFile('image'), 'news', $existing['image_url'] ?? null),
        ];

        $model = new NewsFeedModel();
        if ($existing) {
            $model->update($existing['id'], $data);
        } else {
            $model->insert($data + [
                'link'     => '',
                'guid'     => 'own-' . bin2hex(random_bytes(16)),
                'pub_date' => date('Y-m-d H:i:s'),
            ]);
        }

        return redirect()->to('/admin/my-news')->with('success', $existing ? 'Article updated.' : 'Article published.');
    }

    /** Feed items are never editable here, only articles with their own text */
    private function findOwn(int $id): ?array
    {
        return $this->ready() ? (new NewsFeedModel())->where('content IS NOT NULL')->find($id) : null;
    }

    /** Categories that have a page on the site, plus the one an old article already uses */
    private function categories(?array $article): array
    {
        $names = array_column((new FeedSourceModel())->where('is_active', 1)->orderBy('sort_order', 'ASC')->findAll(), 'category');
        if ($article) {
            $names[] = $article['category'];
        }
        return array_values(array_unique($names));
    }

    /** False until the database change that adds the `content` column has been made */
    private function ready(): bool
    {
        return db_connect()->fieldExists('content', 'news_feed');
    }

    private function notFound()
    {
        return redirect()->to('/admin/my-news')->with('error', 'Article not found.');
    }
}
