<?php

namespace Database\Seeders;

use App\Models\HeroSlide;
use App\Support\SafariContent;
use Illuminate\Database\Seeder;

class HeroSlideSeeder extends Seeder
{
    /**
     * Import the bundled default hero slides into the database so they can be
     * managed from the admin. Skips when slides already exist (idempotent).
     */
    public function run(): void
    {
        if (HeroSlide::count() > 0) {
            return;
        }

        $f = SafariContent::F;
        $video = 'v1795780023/Tanzania_Daily_Tours_Safari_13_cvrios.mp4';

        $slides = [
            ['video' => $video, 'duration' => 8000, 'title' => 'Explore Tanzania With Trusted Local Experts', 'subtitle' => 'Trusted Local Experts . With Experiences', 'copy' => 'Plan a private safari, Kilimanjaro climb, Zanzibar holiday or tailor-made Tanzania journey with professional local guides, reliable 4x4 vehicles and personal support from first inquiry to final departure.', 'alt' => 'Tanzania Daily Tours & Safari highlights', 'priority' => true],
            ['f' => $f['shotF'], 'title' => 'WITNESS<br><em>THE WILD.</em>', 'subtitle' => 'SERENGETI PLAINS', 'copy' => 'Come face to face with lions, elephants and the wild heart of Tanzania on guided game drives.', 'alt' => 'Lion in the Serengeti plains', 'priority' => true],
            ['f' => $f['heroNgorongoro'], 'title' => 'WITNESS<br><em>THE WILD.</em>', 'subtitle' => 'THE GREAT MIGRATION', 'copy' => 'Follow the thunder of a million hooves across the Serengeti — the greatest wildlife spectacle on Earth.', 'alt' => 'Great Migration wildebeest crossing the savanna', 'priority' => false],
            ['f' => $f['heroKilimanjaro'], 'title' => 'CLIMB<br><em>HIGHER.</em>', 'subtitle' => 'MOUNT KILIMANJARO', 'copy' => 'Stand on the roof of Africa. From day hikes to full summit expeditions, we guide you every step.', 'alt' => 'Mount Kilimanjaro snow cap', 'priority' => false],
            ['f' => $f['zanzibarBeach'], 'title' => 'ESCAPE TO<br><em>ZANZIBAR.</em>', 'subtitle' => 'BEACH & CULTURE', 'copy' => 'Unwind on powder-white sands, explore Stone Town and sail into the sunset on a traditional dhow.', 'alt' => 'Zanzibar turquoise beach', 'priority' => false],
            ['f' => $f['pxLion'], 'title' => 'MEET<br><em>THE ROYALS.</em>', 'subtitle' => 'SAVANNA KINGS', 'copy' => "Come face to face with Tanzania's big cats — lions, leopards and cheetahs — on guided game drives with local experts.", 'alt' => 'Lion resting in golden grassland', 'priority' => false],
            ['f' => $f['pxKamoga'], 'title' => 'FOLLOW<br><em>THE HERDS.</em>', 'subtitle' => 'THE GREAT MIGRATION', 'copy' => 'Chase the rhythm of a million hooves across the plains — the greatest wildlife spectacle on Earth.', 'alt' => 'Wildebeest herd crossing the Serengeti plains', 'priority' => false],
            ['f' => $f['pxClark'], 'title' => 'SAFARI<br><em>AT SUNRISE.</em>', 'subtitle' => 'GOLDEN GAME DRIVES', 'copy' => 'Leave before dawn and watch the savanna come alive — golden light, rising dust and wildlife on the move.', 'alt' => 'Golden sunrise over the African savanna', 'priority' => false],
            ['f' => $f['pxKeegan'], 'title' => 'ROAM WITH<br><em>THE GIANTS.</em>', 'subtitle' => 'ELEPHANT COUNTRY', 'copy' => 'Walk the ancient paths of elephant herds in Tarangire and beyond — magnificent, gentle, unforgettable.', 'alt' => 'Elephant family in Tanzania wildlife country', 'priority' => false],
        ];

        foreach ($slides as $i => $s) {
            HeroSlide::create([
                'title' => $s['title'],
                'subtitle' => $s['subtitle'],
                'copy' => $s['copy'],
                'image' => isset($s['f']) ? SafariContent::cld($s['f'], 1920) : '',
                'video' => $s['video'] ?? '',
                'alt' => $s['alt'],
                'duration' => $s['duration'] ?? 10000,
                'priority' => $s['priority'],
                'sort_order' => $i,
                'status' => 'published',
            ]);
        }
    }
}
