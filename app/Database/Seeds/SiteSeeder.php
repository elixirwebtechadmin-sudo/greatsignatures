<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Fills a new database with the site's starting content.
 * Run: php spark db:seed SiteSeeder
 *
 * Only empty tables are filled, so running it again never overwrites or
 * duplicates anything. News articles are not included: the site fetches them
 * from the RSS feeds by itself on the first visit.
 *
 * The admin login comes from .env, so no password is stored in this repository:
 *   seed.adminEmail    = you@example.com
 *   seed.adminPassword = 'a long password'
 */
class SiteSeeder extends Seeder
{
    public function run()
    {
        $now = date('Y-m-d H:i:s');

        $this->db->transException(true)->transStart();
        foreach ($this->content() as $table => $rows) {
            if ($this->db->table($table)->countAllResults() > 0) {
                $this->report("{$table}: already has data, skipped");
                continue;
            }
            foreach (['created_at', 'updated_at'] as $column) {
                if ($this->db->fieldExists($column, $table)) {
                    foreach ($rows as &$row) {
                        $row[$column] = $now;
                    }
                    unset($row);
                }
            }
            $this->db->table($table)->insertBatch($rows);
            $this->report("{$table}: " . count($rows) . ' added');
        }
        $this->db->transComplete();

        $this->seedAdmin($now);
    }

    private function seedAdmin(string $now): void
    {
        if ($this->db->table('admin_users')->countAllResults() > 0) {
            $this->report('admin_users: already has data, skipped');
            return;
        }

        $email    = (string) env('seed.adminEmail', '');
        $password = (string) env('seed.adminPassword', '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 10) {
            $this->report('admin_users: NOT created. Set seed.adminEmail and seed.adminPassword (10+ characters) in .env, then run this again.');
            return;
        }

        $this->db->table('admin_users')->insert([
            'name'       => 'Admin',
            'email'      => $email,
            'password'   => password_hash($password, PASSWORD_DEFAULT),
            'created_at' => $now,
            'updated_at' => $now,
        ]);
        $this->report("admin_users: {$email} added. You can now remove seed.adminPassword from .env.");
    }

    private function report(string $line): void
    {
        if (is_cli() && !$this->silent) {
            \CodeIgniter\CLI\CLI::write($line);
        }
    }

    private function content(): array
    {
        return [
            'banners' => [
                ['id' => 1, 'slot' => 'wtm_event', 'image' => 'https://placehold.co/1200x260/0b1440/f5c400?text=WTM+London+Event+Banner', 'link_url' => '#', 'alt_text' => 'WTM London Event', 'is_active' => 1, 'sort_order' => 1],
                ['id' => 2, 'slot' => 'retail_expo', 'image' => 'https://placehold.co/1200x220/e8232a/ffffff?text=Retail+Supply+Chain+%2B+Logistics+Expo', 'link_url' => '#', 'alt_text' => 'Retail Supply Chain + Logistics Expo', 'is_active' => 1, 'sort_order' => 1],
                ['id' => 3, 'slot' => 'directory_left', 'image' => 'https://placehold.co/600x150/1a1a2e/ffffff?text=Business+Directory', 'link_url' => '#', 'alt_text' => 'Business Directory', 'is_active' => 1, 'sort_order' => 1],
                ['id' => 4, 'slot' => 'directory_right', 'image' => 'https://placehold.co/600x150/2a6f97/ffffff?text=List+Your+Business', 'link_url' => '#', 'alt_text' => 'List Your Business', 'is_active' => 1, 'sort_order' => 1],
                ['id' => 5, 'slot' => 'awards_2023', 'image' => 'https://placehold.co/1200x220/0b1e4a/f5c400?text=Great+Signatures+Entrepreneur+Awards+2023', 'link_url' => '#', 'alt_text' => 'Entrepreneur Awards 2023', 'is_active' => 1, 'sort_order' => 1],
            ],
            'call_widget' => [
                ['id' => 1, 'icon' => '📞', 'title' => 'Call Now for Enquiries', 'phone' => '+91 22 6984 9300', 'timing' => 'Timings: 8 am - 11 pm', 'is_active' => 1],
            ],
            'entrepreneurs' => [
                ['id' => 1, 'slug' => 'sunny-roy', 'name' => 'Sunny Roy', 'designation' => 'Managing Director, Company Name', 'company_name' => 'Company Pvt. Ltd.', 'photo' => 'uploads/entrepreneurs/1787249208_9b4d03516d5f6ad01945.jpg', 'address' => 'Address, City, Country', 'phone' => '+91-XXXXXXXXXX', 'email' => 'email@example.com', 'motto' => 'Your motto or guiding quote goes here — the philosophy that drives everything you do.', 'education' => 'MBA, University Name', 'description' => 'Write a short biography here — background, career journey, vision, and what defines this person as a leader.', 'company_industry' => 'Sector / Industry Name', 'company_founded' => 'Year', 'company_hq' => 'City, Country', 'company_website' => 'www.company.com', 'is_active' => 1, 'sort_order' => 1],
            ],
            'entrepreneur_achievements' => [
                ['id' => 4, 'entrepreneur_id' => 1, 'badge_label' => '01', 'title' => 'Achievement Title', 'description' => 'Short description of the achievement.', 'sort_order' => 0],
                ['id' => 5, 'entrepreneur_id' => 1, 'badge_label' => '02', 'title' => 'Achievement Title', 'description' => 'Short description of the achievement.', 'sort_order' => 1],
                ['id' => 6, 'entrepreneur_id' => 1, 'badge_label' => '03', 'title' => 'Achievement Title', 'description' => 'Short description of the achievement.', 'sort_order' => 2],
            ],
            'entrepreneur_awards' => [
                ['id' => 3, 'entrepreneur_id' => 1, 'icon' => '🏆', 'name' => 'Award Name — Year', 'organization' => 'Awarding organization', 'sort_order' => 0],
                ['id' => 4, 'entrepreneur_id' => 1, 'icon' => '🏆', 'name' => 'Award Name — Year', 'organization' => 'Awarding organization', 'sort_order' => 1],
            ],
            'entrepreneur_family' => [
                ['id' => 3, 'entrepreneur_id' => 1, 'photo' => 'https://placehold.co/100x100?text=Photo', 'name' => 'Name', 'relation' => 'Spouse', 'sort_order' => 0],
                ['id' => 4, 'entrepreneur_id' => 1, 'photo' => 'https://placehold.co/100x100?text=Photo', 'name' => 'Name', 'relation' => 'Son', 'sort_order' => 1],
            ],
            'entrepreneur_gallery' => [
                ['id' => 3, 'entrepreneur_id' => 1, 'image' => 'https://placehold.co/300x160?text=Gallery+1', 'sort_order' => 0],
                ['id' => 4, 'entrepreneur_id' => 1, 'image' => 'https://placehold.co/300x160?text=Gallery+2', 'sort_order' => 1],
            ],
            'entrepreneur_moments' => [
                ['id' => 2, 'entrepreneur_id' => 1, 'image' => 'https://placehold.co/400x180?text=Moment+1', 'caption' => 'Caption for this special moment.', 'sort_order' => 0],
            ],
            'feed_sources' => [
                ['id' => 1, 'category' => 'National', 'rss_url' => 'https://www.thehindu.com/news/national/feeder/default.rss', 'source_name' => 'The Hindu', 'is_active' => 1, 'sort_order' => 1],
                ['id' => 2, 'category' => 'World', 'rss_url' => 'https://www.thehindu.com/news/international/feeder/default.rss', 'source_name' => 'The Hindu', 'is_active' => 1, 'sort_order' => 2],
                ['id' => 3, 'category' => 'Business', 'rss_url' => 'https://www.thehindu.com/business/feeder/default.rss', 'source_name' => 'The Hindu', 'is_active' => 1, 'sort_order' => 3],
                ['id' => 4, 'category' => 'Sports', 'rss_url' => 'https://www.thehindu.com/sport/feeder/default.rss', 'source_name' => 'The Hindu', 'is_active' => 1, 'sort_order' => 4],
            ],
            'footer_brand' => [
                ['id' => 1, 'name' => 'Great', 'highlight' => 'Signatures', 'tagline' => 'Trusted names. Timeless stories.', 'newsletter_text' => '📩 Subscribe to our newsletter for weekly business insights — straight to your inbox.', 'email' => 'info@greatsignatures.com'],
            ],
            'footer_groups' => [
                ['id' => 1, 'title' => 'Regions', 'sort_order' => 1],
                ['id' => 2, 'title' => 'Sections', 'sort_order' => 2],
                ['id' => 3, 'title' => 'Resources', 'sort_order' => 3],
                ['id' => 4, 'title' => 'Company', 'sort_order' => 4],
                ['id' => 5, 'title' => 'Recognitions', 'sort_order' => 5],
            ],
            'footer_legal' => [
                ['id' => 1, 'label' => 'Privacy Policy', 'link' => '/privacy-policy', 'is_active' => 1, 'sort_order' => 1],
                ['id' => 2, 'label' => 'Terms Of Use', 'link' => '/terms', 'is_active' => 1, 'sort_order' => 2],
                ['id' => 3, 'label' => 'Media Inquiries', 'link' => '/media-inquiries', 'is_active' => 1, 'sort_order' => 3],
            ],
            'footer_menu' => [
                ['id' => 1, 'group_id' => 1, 'label' => 'Africa', 'link' => '#', 'icon' => '🌍', 'is_active' => 1, 'sort_order' => 1],
                ['id' => 2, 'group_id' => 1, 'label' => 'Antarctica', 'link' => '#', 'icon' => '🧊', 'is_active' => 1, 'sort_order' => 2],
                ['id' => 3, 'group_id' => 1, 'label' => 'Asia', 'link' => '#', 'icon' => '🏯', 'is_active' => 1, 'sort_order' => 3],
                ['id' => 4, 'group_id' => 1, 'label' => 'Australia', 'link' => '#', 'icon' => '🦘', 'is_active' => 1, 'sort_order' => 4],
                ['id' => 5, 'group_id' => 1, 'label' => 'Europe', 'link' => '#', 'icon' => '🏰', 'is_active' => 1, 'sort_order' => 5],
                ['id' => 6, 'group_id' => 2, 'label' => 'Health', 'link' => '#', 'icon' => '🩺', 'is_active' => 1, 'sort_order' => 1],
                ['id' => 7, 'group_id' => 2, 'label' => 'Logistics', 'link' => '#', 'icon' => '🚚', 'is_active' => 1, 'sort_order' => 2],
                ['id' => 8, 'group_id' => 2, 'label' => 'Real Estate', 'link' => '#', 'icon' => '🏙️', 'is_active' => 1, 'sort_order' => 3],
                ['id' => 9, 'group_id' => 2, 'label' => 'Textiles', 'link' => '#', 'icon' => '🧵', 'is_active' => 1, 'sort_order' => 4],
                ['id' => 10, 'group_id' => 2, 'label' => 'Travel', 'link' => '#', 'icon' => '✈️', 'is_active' => 1, 'sort_order' => 5],
                ['id' => 11, 'group_id' => 3, 'label' => 'Articles', 'link' => '#', 'icon' => '📰', 'is_active' => 1, 'sort_order' => 1],
                ['id' => 12, 'group_id' => 3, 'label' => 'Books', 'link' => '#', 'icon' => '📚', 'is_active' => 1, 'sort_order' => 2],
                ['id' => 13, 'group_id' => 3, 'label' => 'Copyright', 'link' => '#', 'icon' => '©️', 'is_active' => 1, 'sort_order' => 3],
                ['id' => 14, 'group_id' => 3, 'label' => 'Global Editions', 'link' => '#', 'icon' => '🌐', 'is_active' => 1, 'sort_order' => 4],
                ['id' => 15, 'group_id' => 3, 'label' => 'Guidelines', 'link' => '#', 'icon' => '📋', 'is_active' => 1, 'sort_order' => 5],
                ['id' => 16, 'group_id' => 4, 'label' => 'About Us', 'link' => '/about-us', 'icon' => '🏢', 'is_active' => 1, 'sort_order' => 1],
                ['id' => 17, 'group_id' => 4, 'label' => 'Advertise with Us', 'link' => '#', 'icon' => '📣', 'is_active' => 1, 'sort_order' => 2],
                ['id' => 18, 'group_id' => 4, 'label' => 'Career', 'link' => '#', 'icon' => '💼', 'is_active' => 1, 'sort_order' => 3],
                ['id' => 19, 'group_id' => 4, 'label' => 'Contact Us', 'link' => '/contact-us', 'icon' => '📞', 'is_active' => 1, 'sort_order' => 4],
                ['id' => 20, 'group_id' => 4, 'label' => 'CSR', 'link' => '#', 'icon' => '🤝', 'is_active' => 1, 'sort_order' => 5],
                ['id' => 21, 'group_id' => 5, 'label' => '100 Best Companies', 'link' => '#', 'icon' => '🏆', 'is_active' => 1, 'sort_order' => 1],
                ['id' => 22, 'group_id' => 5, 'label' => 'Business Profiles', 'link' => '/business-profiles', 'icon' => '👤', 'is_active' => 1, 'sort_order' => 2],
                ['id' => 23, 'group_id' => 5, 'label' => 'Must Reads', 'link' => '#', 'icon' => '⭐', 'is_active' => 1, 'sort_order' => 3],
                ['id' => 24, 'group_id' => 5, 'label' => 'Women Entrepreneurs', 'link' => '#', 'icon' => '👩‍💼', 'is_active' => 1, 'sort_order' => 4],
                ['id' => 25, 'group_id' => 5, 'label' => 'Most Admired', 'link' => '#', 'icon' => '🌟', 'is_active' => 1, 'sort_order' => 5],
            ],
            'footer_social' => [
                ['id' => 1, 'label' => 'Facebook', 'short' => 'f', 'link' => '#', 'is_active' => 1, 'sort_order' => 1],
                ['id' => 2, 'label' => 'Instagram', 'short' => 'ig', 'link' => '#', 'is_active' => 1, 'sort_order' => 2],
                ['id' => 3, 'label' => 'YouTube', 'short' => 'yt', 'link' => '#', 'is_active' => 1, 'sort_order' => 3],
                ['id' => 4, 'label' => 'Twitter', 'short' => 'tw', 'link' => '#', 'is_active' => 1, 'sort_order' => 4],
                ['id' => 5, 'label' => 'LinkedIn', 'short' => 'in', 'link' => '#', 'is_active' => 1, 'sort_order' => 5],
            ],
            'hero_banner' => [
                ['id' => 1, 'tag' => 'Believe in your dreams', 'headline' => 'Global business news, starting at just one read a day', 'stat1' => '50+ Countries Covered', 'stat2' => '2M+ Monthly Readers', 'cta_text' => 'Know more', 'cta_link' => '#', 'hashtag' => '#StayAheadOfMarkets', 'footnote' => 'Based on average daily briefing read time. Independent readership audit, FY 2025-26. Figures illustrative.', 'image' => 'uploads/hero/1787247700_56ceecccbcb31bbfcfc7.avif', 'background_image' => 'uploads/hero/1787314575_756ca491a13733ce8475.jpg', 'badge_eyebrow' => 'Featured Report', 'badge_name' => 'Weekly Outlook', 'badge_name2' => 'Global Markets', 'is_active' => 1, 'sort_order' => 1],
            ],
            'home_articles' => [
                ['id' => 1, 'section' => 'grid1', 'title' => 'Trump used \'materially inaccurate\' financials, New York says as civil fraud trial begins', 'image' => 'https://placehold.co/400x220?text=News+Image+1', 'description' => 'Donald Trump gained more than $1 billion by lying about the value of his assets to banks and insurers, lawyers for the New York state attorney general told a judge on Monday.', 'link_url' => '#', 'link_text' => 'READ MORE', 'is_active' => 1, 'sort_order' => 1],
                ['id' => 2, 'section' => 'grid1', 'title' => 'Tesla misses estimates for quarterly deliveries; shares fall', 'image' => 'https://placehold.co/400x220?text=News+Image+2', 'description' => 'Tesla (TSLA.O) missed market estimates for third-quarter deliveries on Monday as planned upgrades at its factories forced production halts.', 'link_url' => '#', 'link_text' => 'READ MORE', 'is_active' => 1, 'sort_order' => 2],
                ['id' => 3, 'section' => 'grid1', 'title' => 'August 21 — World Entrepreneurs Day', 'image' => 'https://placehold.co/400x220?text=Calendar+Aug+21', 'description' => 'Each year, August 21 commemorates the achievements of entrepreneurs and celebrates innovation and the wholesome contribution of entrepreneurs to economic growth.', 'link_url' => '#', 'link_text' => 'READ MORE', 'is_active' => 1, 'sort_order' => 3],
                ['id' => 4, 'section' => 'grid2', 'title' => 'Financial Adviser of the Year', 'image' => 'https://placehold.co/400x220/0b1440/f5c400?text=Finalist+Award', 'description' => 'With banks offering 5% returns, financial advisers fight irrelevance.', 'link_url' => '/business-profiles', 'link_text' => 'READ MORE', 'is_active' => 1, 'sort_order' => 1],
                ['id' => 5, 'section' => 'grid2', 'title' => '70% of consumers say they\'ll buy \'green\' products — but only 5% actually do', 'image' => 'https://placehold.co/400x220/dff5e0/2e7d32?text=Green+Products', 'description' => 'Consumers say they want green products but don\'t respond well to traditional eco-friendly messages that overlook marketing fundamentals.', 'link_url' => '#', 'link_text' => 'READ MORE', 'is_active' => 1, 'sort_order' => 2],
                ['id' => 6, 'section' => 'grid2', 'title' => 'How carbon prices are taking over the world', 'image' => 'https://placehold.co/400x220/e8f0e8/333333?text=World+Map+Carbon', 'description' => 'By the start of 2023, 23% of the world\'s emissions were covered by a carbon price, up from just 5% in 2010, per the World Bank.', 'link_url' => '#', 'link_text' => 'READ MORE', 'is_active' => 1, 'sort_order' => 3],
            ],
            'nav_menu' => [
                ['id' => 1, 'parent_id' => null, 'feed_source_id' => null, 'label' => 'Markets', 'link' => '#', 'icon' => '', 'badge_text' => '', 'is_active' => 0, 'sort_order' => 1],
                ['id' => 2, 'parent_id' => null, 'feed_source_id' => null, 'label' => 'Investment', 'link' => '#', 'icon' => '', 'badge_text' => '', 'is_active' => 0, 'sort_order' => 2],
                ['id' => 3, 'parent_id' => null, 'feed_source_id' => null, 'label' => 'Calculators', 'link' => '#', 'icon' => '', 'badge_text' => '', 'is_active' => 0, 'sort_order' => 3],
                ['id' => 4, 'parent_id' => null, 'feed_source_id' => null, 'label' => 'All Sections', 'link' => '#', 'icon' => '', 'badge_text' => '', 'is_active' => 0, 'sort_order' => 4],
                ['id' => 5, 'parent_id' => null, 'feed_source_id' => null, 'label' => 'Customer Service', 'link' => '#', 'icon' => '', 'badge_text' => '', 'is_active' => 0, 'sort_order' => 5],
                ['id' => 6, 'parent_id' => null, 'feed_source_id' => null, 'label' => 'Business Profiles', 'link' => '/business-profiles', 'icon' => null, 'badge_text' => 'FEATURED', 'is_active' => 1, 'sort_order' => 6],
                ['id' => 7, 'parent_id' => 1, 'feed_source_id' => null, 'label' => 'Global Markets Today', 'link' => '#', 'icon' => '📈', 'badge_text' => 'MOST READ', 'is_active' => 0, 'sort_order' => 1],
                ['id' => 8, 'parent_id' => 1, 'feed_source_id' => null, 'label' => 'Stock Watch', 'link' => '#', 'icon' => '💹', 'badge_text' => null, 'is_active' => 1, 'sort_order' => 2],
                ['id' => 9, 'parent_id' => 1, 'feed_source_id' => null, 'label' => 'Currency Rates', 'link' => '#', 'icon' => '💱', 'badge_text' => null, 'is_active' => 1, 'sort_order' => 3],
                ['id' => 10, 'parent_id' => 1, 'feed_source_id' => null, 'label' => 'Banking & Finance', 'link' => '#', 'icon' => '🏦', 'badge_text' => null, 'is_active' => 1, 'sort_order' => 4],
                ['id' => 11, 'parent_id' => 5, 'feed_source_id' => null, 'label' => 'Contact Us', 'link' => '#', 'icon' => '📞', 'badge_text' => null, 'is_active' => 1, 'sort_order' => 1],
                ['id' => 12, 'parent_id' => 5, 'feed_source_id' => null, 'label' => 'FAQs', 'link' => '#', 'icon' => '❓', 'badge_text' => null, 'is_active' => 1, 'sort_order' => 2],
            ],
            'promo_strip' => [
                ['id' => 1, 'icon' => '📢', 'text' => 'Breaking: Markets react as UK inflation figures ease for the third straight month — full coverage inside.', 'button_text' => 'KNOW MORE', 'button_link' => '#', 'is_active' => 1],
            ],
        ];
    }
}
