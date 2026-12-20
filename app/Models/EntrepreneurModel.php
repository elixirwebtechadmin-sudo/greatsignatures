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
    ];
    protected $validationRules = [
        'name' => 'required|min_length[2]|max_length[191]',
        'slug' => 'required|alpha_dash|max_length[191]',
    ];

    /** Generates a unique slug from the name, avoiding collisions */
    public function makeUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = url_title($name, '-', true);
        $slug = $base;
        $i = 1;
        while (true) {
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
