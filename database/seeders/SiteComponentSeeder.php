<?php

namespace Database\Seeders;

use App\Models\HeroSectionSetting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SiteComponentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $sections = [
           [
               'type' => 'Major One',
               'small_heading' => 'New arrivals',
               'primary_heading' => 'Shop the latest tech',
               'secondary_heading' => 'Quality products at great prices',
               'shop_now_link' => 'computer',
               'bg_color' => 'bg-11',
               'description' => 'Discover our latest products and find something you will love.',
               'image' => 'assets/guest/imgs/page/home/banner.png',
           ],
           [
               'type' => 'Minor One',
               'small_heading' => 'Featured deals',
               'primary_heading' => 'Upgrade your setup',
               'secondary_heading' => null,
               'shop_now_link' => 'computer',
               'bg_color' => 'bg-11-2',
               'description' => 'Find the right accessories and devices for your everyday needs.',
               'image' => 'assets/guest/imgs/page/homepage1/banner-small-1.png',
           ],
           [
               'type' => 'Minor Two',
               'small_heading' => 'Great value',
               'primary_heading' => 'Smart choices',
               'secondary_heading' => null,
               'shop_now_link' => 'phone',
               'bg_color' => 'bg-11-3',
               'description' => 'Shop quality products at prices that work for you.',
               'image' => 'assets/guest/imgs/page/homepage1/banner-small-2.png',
           ],
       ];

       foreach ($sections as $section) {
           HeroSectionSetting::query()->updateOrCreate(
               ['type' => $section['type']],
               [...$section, 'reference' => (string) Str::uuid()]
           );
       }

    }
}