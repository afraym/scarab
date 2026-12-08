<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\CruiseType;
use App\Models\Destination;
use App\Models\Itinerary;
use App\Models\Monument;
use App\Models\Post;
use App\Models\Setting;
use App\Models\Tour;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class SiteSeeder extends Seeder
{
    public function run(): void
    {
        require base_path('_legacy/includes/data.php');

        foreach (tours() as $item) {
            $itinerary = [];
            foreach ($item['itinerary'] ?? [] as $day) {
                $itinerary[] = [
                    'title' => $day[0] ?? '',
                    'body' => $day[1] ?? '',
                ];
            }

            $adult = (float) ($item['price'] ?? 0);
            $cover = $item['image'] ?? null;
            $galleryPool = match ($item['category'] ?? '') {
                'nile' => [
                    'assets/images/cruise.jpg',
                    'assets/images/dahabiya.jpg',
                    'assets/images/felucca.jpg',
                    'assets/images/sandal.jpg',
                    'assets/images/aswan.jpg',
                    'assets/images/karnak.jpg',
                ],
                'desert' => [
                    'assets/images/desert.jpg',
                    'assets/images/balloon.jpg',
                    'assets/images/pyramids.jpg',
                ],
                'monuments' => [
                    'assets/images/pyramids.jpg',
                    'assets/images/cairo.jpg',
                    'assets/images/karnak.jpg',
                    'assets/images/valley.jpg',
                    'assets/images/abu-simbel.jpg',
                ],
                default => [
                    'assets/images/hero.jpg',
                    'assets/images/karnak.jpg',
                    'assets/images/cruise.jpg',
                    'assets/images/cairo.jpg',
                    'assets/images/aswan.jpg',
                ],
            };
            $gallery = array_values(array_filter($galleryPool, fn ($path) => $path !== $cover));

            Tour::query()->updateOrCreate(['slug' => $item['slug']], [
                'title' => $item['title'],
                'days_label' => $item['days_label'] ?? null,
                'days' => $item['days'] ?? 1,
                'price' => $adult,
                'child_prices' => [
                    [
                        'label' => 'Child 2–5 years',
                        'age_from' => 2,
                        'age_to' => 5,
                        'price' => round($adult * 0.35),
                    ],
                    [
                        'label' => 'Child 6–11 years',
                        'age_from' => 6,
                        'age_to' => 11,
                        'price' => round($adult * 0.65),
                    ],
                ],
                'image' => $cover,
                'gallery' => $gallery,
                'category' => $item['category'] ?? 'journey',
                'boat' => $item['boat'] ?: null,
                'places' => $item['places'] ?? [],
                'is_featured' => (bool) ($item['featured'] ?? false),
                'is_published' => true,
                'home_order' => $item['home_order'] ?? 99,
                'summary' => $item['summary'] ?? null,
                'highlights' => $item['highlights'] ?? [],
                'included' => $item['included'] ?? [],
                'excluded' => $item['excluded'] ?? [],
                'itinerary' => $itinerary,
                'preset' => $item['preset'] ?? [],
            ]);
        }

        $i = 0;
        foreach (monuments() as $item) {
            Monument::query()->updateOrCreate(['slug' => $item['slug']], [
                'title' => $item['title'],
                'region' => $item['region'],
                'place' => $item['place'] ?? null,
                'image' => $item['image'] ?? null,
                'summary' => $item['summary'] ?? null,
                'see' => $item['see'] ?? [],
                'tips' => $item['tips'] ?? [],
                'is_published' => true,
                'sort_order' => $i++,
            ]);
        }

        $i = 0;
        foreach (destinations() as $slug => $item) {
            $body = [];
            foreach ($item['text'] ?? [] as $block) {
                $body[] = [
                    'type' => $block[0] ?? 'p',
                    'text' => is_array($block[1] ?? null) ? implode("\n", $block[1]) : ($block[1] ?? ''),
                ];
            }
            Destination::query()->updateOrCreate(['slug' => $slug], [
                'title' => $item['title'],
                'lead' => $item['lead'] ?? null,
                'image' => $item['image'] ?? null,
                'region' => $item['region'] ?? null,
                'body' => $body,
                'is_published' => true,
                'sort_order' => $i++,
            ]);
        }

        $i = 0;
        foreach (itineraries() as $item) {
            $plan = [];
            foreach ($item['days_plan'] ?? [] as $day) {
                $plan[] = [
                    'title' => $day[0] ?? '',
                    'body' => $day[1] ?? '',
                ];
            }
            Itinerary::query()->updateOrCreate(['slug' => $item['slug']], [
                'title' => $item['title'],
                'kind' => $item['kind'] ?? 'multi',
                'days_label' => $item['days'] ?? null,
                'image' => $item['image'] ?? null,
                'summary' => $item['summary'] ?? null,
                'tour_slug' => $item['tour'] ?? null,
                'days_plan' => $plan,
                'is_published' => true,
                'sort_order' => $i++,
            ]);
        }

        foreach (posts() as $item) {
            $body = [];
            foreach ($item['body'] ?? [] as $block) {
                $text = $block[1] ?? '';
                if (is_array($text)) {
                    $text = implode("\n", $text);
                }
                $body[] = [
                    'type' => $block[0] ?? 'p',
                    'text' => $text,
                ];
            }
            Post::query()->updateOrCreate(['slug' => $item['slug']], [
                'title' => $item['title'],
                'category' => $item['category'] ?? null,
                'date_label' => $item['date'] ?? null,
                'image' => $item['image'] ?? null,
                'excerpt' => $item['excerpt'] ?? null,
                'body' => $body,
                'is_published' => true,
                'published_at' => now(),
            ]);
        }

        $i = 0;
        foreach (cruise_types() as $slug => $item) {
            CruiseType::query()->updateOrCreate(['slug' => $slug], [
                'title' => $item['title'],
                'lead' => $item['lead'] ?? null,
                'image' => $item['image'] ?? null,
                'boats' => $item['boats'] ?? [],
                'points' => $item['points'] ?? [],
                'is_published' => true,
                'sort_order' => $i++,
            ]);
        }

        $i = 0;
        foreach (addon_activities() as $item) {
            $image = match ($item['id']) {
                'balloon' => 'assets/images/balloon.jpg',
                'sunset' => 'assets/images/felucca.jpg',
                'snorkel' => 'assets/images/aswan.jpg',
                default => 'assets/images/pyramids.jpg',
            };
            Activity::query()->updateOrCreate(['slug' => $item['id']], [
                'label' => $item['label'],
                'note' => $item['note'] ?? null,
                'price' => $item['price'] ?? 0,
                'image' => $image,
                'is_published' => true,
                'sort_order' => $i++,
            ]);
        }

        $settings = [
            ['group' => 'general', 'key' => 'site_name', 'label' => 'Site name', 'value' => 'Scarab Tours Egypt', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'email', 'label' => 'Email', 'value' => 'hello@scarabtours.com', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'phone', 'label' => 'Phone', 'value' => '+20 100 000 0000', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'phone_href', 'label' => 'Phone href', 'value' => '+201000000000', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'whatsapp', 'label' => 'WhatsApp', 'value' => '201000000000', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'city', 'label' => 'City', 'value' => 'Cairo, Egypt', 'type' => 'text'],
            ['group' => 'contact', 'key' => 'address', 'label' => 'Address', 'value' => 'Cairo, Egypt', 'type' => 'text'],
            ['group' => 'hero', 'key' => 'hero_mode', 'label' => 'Hero mode', 'value' => 'auto', 'type' => 'text'],
            ['group' => 'hero', 'key' => 'hero_image', 'label' => 'Hero image', 'value' => 'assets/images/hero.jpg', 'type' => 'image'],
            ['group' => 'hero', 'key' => 'hero_title', 'label' => 'Hero title', 'value' => 'Discover the Magic of Ancient Egypt', 'type' => 'text'],
            ['group' => 'hero', 'key' => 'hero_lead', 'label' => 'Hero lead', 'value' => 'Book Your Unforgettable Nile Cruise & Historical Journey', 'type' => 'text'],
            ['group' => 'social', 'key' => 'facebook', 'label' => 'Facebook', 'value' => '', 'type' => 'text'],
            ['group' => 'social', 'key' => 'instagram', 'label' => 'Instagram', 'value' => '', 'type' => 'text'],
            ['group' => 'social', 'key' => 'youtube', 'label' => 'YouTube', 'value' => '', 'type' => 'text'],
        ];

        foreach ($settings as $setting) {
            Setting::query()->updateOrCreate(['key' => $setting['key']], $setting);
        }

        // Move legacy assets/images paths onto the public disk for Filament uploads.
        Artisan::call('site:migrate-images');
    }
}
