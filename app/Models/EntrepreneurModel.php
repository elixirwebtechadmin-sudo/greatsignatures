<?php

namespace App\Models;

use CodeIgniter\Model;

class EntrepreneurModel extends Model
{
    protected $table            = 'entrepreneurs';
    protected $primaryKey       = 'id';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'slug', 'name', 'designation', 'company_name', 'photo', 'address', 'phone',
        'email', 'motto', 'education', 'description', 'company_industry',
        'company_founded', 'company_hq', 'company_website', 'is_active', 'sort_order',
        'dob', 'personal_website', 'facebook', 'instagram', 'threads', 'x_url', 'youtube',
        'signature_image', 'great_signature', 'message', 'family_shape', 'family_note', 'hidden_sections',
    ];
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[191]',
        'slug' => 'required|alpha_dash|max_length[191]',
    ];

    /**
     * Profiles open at /{slug}, so a slug must never equal a real page or
     * folder of the site. Add to this list when you add a new top-level page.
     */
    public const SYSTEM_SLUGS = [
        'admin', 'news', 'entrepreneur', 'entrepreneurs', 'business-profiles', 'unique-profiles', 'index', 'home',
        'app', 'public', 'system', 'tests', 'uploads', 'vendor', 'writable',
        'assets', 'spark', 'login', 'logout', 'world-days', 'enquiry', 'suggest-a-profile',
    ];

    /** Kept free for pages made in Admin > Pages */
    private const PAGE_SLUGS = [
        'about', 'about-us', 'contact', 'contact-us', 'privacy', 'privacy-policy', 'terms', 'media-inquiries',
        'advertise', 'advertise-with-us', 'career', 'careers',
    ];

    /** Generates a unique slug from the name, avoiding collisions */
    public function makeUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = url_title($name, '-', true);
        $slug = $base;
        $i = 1;
        while (true) {
            if (in_array($slug, [...self::SYSTEM_SLUGS, ...self::PAGE_SLUGS], true) || (new PageModel())->slugTaken($slug)) {
                $slug = $base . '-' . ++$i;
                continue;
            }
            $builder = $this->where('slug', $slug);
            if ($ignoreId) {
                $builder->where('id !=', $ignoreId);
            }
            if ($builder->countAllResults() === 0) {
                return $slug;
            }
            $i++;
            $slug = $base . '-' . $i;
        }
    }

    public function getFullProfile(string $slug)
    {
        $entrepreneur = $this->where('slug', $slug)->where('is_active', 1)->first();
        if (!$entrepreneur) {
            return null;
        }
        $id = $entrepreneur['id'];
        $entrepreneur['achievements'] = (new EntrepreneurAchievementModel())->where('entrepreneur_id', $id)->orderBy('sort_order', 'ASC')->findAll();
        $entrepreneur['awards']       = (new EntrepreneurAwardModel())->where('entrepreneur_id', $id)->orderBy('sort_order', 'ASC')->findAll();
        $entrepreneur['gallery']      = (new EntrepreneurGalleryModel())->where('entrepreneur_id', $id)->orderBy('sort_order', 'ASC')->findAll();
        $entrepreneur['family']       = (new EntrepreneurFamilyModel())->where('entrepreneur_id', $id)->orderBy('sort_order', 'ASC')->findAll();
        $entrepreneur['moments']      = (new EntrepreneurMomentModel())->where('entrepreneur_id', $id)->orderBy('sort_order', 'ASC')->findAll();
        return $entrepreneur;
    }
}
