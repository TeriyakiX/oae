<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

final class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'site_name', 'value' => 'Гид агентств в ОАЭ', 'group' => 'general', 'type' => 'text', 'sort_order' => 1],
            ['key' => 'site_description', 'value' => 'Независимый гид по рынку недвижимости Дубая', 'group' => 'general', 'type' => 'text', 'sort_order' => 2],
            ['key' => 'rating_year', 'value' => '2026', 'group' => 'general', 'type' => 'text', 'sort_order' => 3],

            ['key' => 'hero_eyebrow', 'value' => 'Независимый гид по рынку недвижимости', 'group' => 'hero', 'type' => 'text', 'sort_order' => 1],
            ['key' => 'hero_title', 'value' => 'Недвижимость Дубая — экспертный обзор агентств', 'group' => 'hero', 'type' => 'text', 'sort_order' => 2],
            ['key' => 'hero_description', 'value' => 'Полное руководство по ведущим агентствам недвижимости Дубая: рейтинги, отзывы, рекомендации и советы для покупателей и инвесторов.', 'group' => 'hero', 'type' => 'text', 'sort_order' => 3],

            ['key' => 'stats_agencies', 'value' => '50+', 'group' => 'stats', 'type' => 'text', 'sort_order' => 1],
            ['key' => 'stats_agencies_label', 'value' => 'Агентств в рейтинге', 'group' => 'stats', 'type' => 'text', 'sort_order' => 2],
            ['key' => 'stats_year', 'value' => '2026', 'group' => 'stats', 'type' => 'text', 'sort_order' => 3],
            ['key' => 'stats_year_label', 'value' => 'Актуальные данные', 'group' => 'stats', 'type' => 'text', 'sort_order' => 4],
            ['key' => 'stats_articles', 'value' => '12+', 'group' => 'stats', 'type' => 'text', 'sort_order' => 5],
            ['key' => 'stats_articles_label', 'value' => 'Экспертных статей', 'group' => 'stats', 'type' => 'text', 'sort_order' => 6],

            ['key' => 'contact_phone', 'value' => '+971 800 332', 'group' => 'contacts', 'type' => 'text', 'sort_order' => 1],
            ['key' => 'contact_email', 'value' => 'info@oae-admin.com', 'group' => 'contacts', 'type' => 'text', 'sort_order' => 2],
            ['key' => 'contact_address', 'value' => 'Dubai, UAE', 'group' => 'contacts', 'type' => 'text', 'sort_order' => 3],

            ['key' => 'admin_email', 'value' => 'admin@oae-admin.com', 'group' => 'email', 'type' => 'text', 'sort_order' => 1],

            ['key' => 'seo_title', 'value' => 'Гид агентств в ОАЭ | Рейтинг агентств недвижимости Дубая 2026', 'group' => 'seo', 'type' => 'text', 'sort_order' => 1],
            ['key' => 'seo_description', 'value' => 'Рейтинг лучших агентств недвижимости Дубая 2026. Экспертный обзор, советы покупателям, инвестиционные гиды и аналитика рынка.', 'group' => 'seo', 'type' => 'text', 'sort_order' => 2],
            ['key' => 'seo_keywords', 'value' => 'агентства недвижимости Дубая, рейтинг агентств ОАЭ, купить недвижимость в Дубае, лучшие брокеры Дубая', 'group' => 'seo', 'type' => 'text', 'sort_order' => 3],
        ];

        foreach ($settings as $data) {
            Setting::create([
                Setting::ID => Str::uuid(),
                Setting::KEY => $data['key'],
                Setting::VALUE => $data['value'],
                Setting::GROUP => $data['group'],
                Setting::TYPE => $data['type'],
                Setting::SORT_ORDER => $data['sort_order'],
            ]);
        }
    }
}
