<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Points the homepage at the images taken from the design file (assets/home).
 * Only placeholder images are replaced; anything uploaded in the admin panel stays,
 * except the hero photo of the "Believe in your dreams" slide.
 */
class UseDesignImagesOnHomepage extends Migration
{
    private const ARTICLES = [
        'Trump'             => 'assets/home/article-courthouse.jpg',
        'Tesla'             => 'assets/home/article-tesla.jpg',
        'August 21'         => 'assets/home/article-august-21.jpg',
        'Financial Advis'   => 'assets/home/article-financial-adviser.jpg',
        'green'             => 'assets/home/article-green-products.jpg',
        'carbon'            => 'assets/home/article-carbon-prices.jpg',
    ];

    private const BANNERS = [
        'wtm_event'       => ['assets/home/banner-wtm-london.jpg', 'WTM London, 6 to 8 November 2023'],
        'retail_expo'     => ['assets/home/banner-retail-expo.jpg', 'Retail Supply Chain and Logistics Expo, 27 to 28 February 2024, ExCeL London'],
        'directory_left'  => ['assets/home/banner-business-directory.jpg', 'Business Directory: get listed now'],
        'directory_right' => ['assets/home/banner-list-your-business.jpg', 'List your business today with us'],
        'awards_2023'     => ['assets/home/banner-awards.jpg', 'Great Signatures Entrepreneur Awards 2023'],
    ];

    public function up()
    {
        foreach (self::ARTICLES as $words => $image) {
            $this->db->table('home_articles')->like('title', $words)->like('image', 'placehold.co')->update(['image' => $image]);
        }
        foreach (self::BANNERS as $slot => [$image, $alt]) {
            $this->db->table('banners')->where('slot', $slot)->like('image', 'placehold.co')->update(['image' => $image, 'alt_text' => $alt]);
        }
        $this->db->table('hero_banner')->where('tag', 'Believe in your dreams')->update(['background_image' => 'assets/home/hero-flags.jpg']);
    }

    public function down()
    {
        // Nothing to undo: the images can be changed in the admin panel
    }
}
