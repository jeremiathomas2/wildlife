<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Static site data + rich tour content for the Tanzania Daily Tours & Safari front-end.
 *
 * DB (destinations) wins for admin-editable fields: name, slug, duration, prices, image, status.
 * Rich content (overview, itinerary, FAQs, highlights, …) lives here and is merged per tour.
 */
class SafariContent
{
    /** Cloudinary base URL for this project. */
    public const CLD = 'https://res.cloudinary.com/aenplcpl/image/upload/';

    /** Cloudinary base URL for videos. */
    public const CLD_VIDEO = 'https://res.cloudinary.com/aenplcpl/video/upload/';

    /** Asset map — the project's own image public-ids on Cloudinary. */
    public const F = [
        'heroSerengeti' => 'v1782890323/safari-serengeti_agwjrp.jpg',
        'heroNgorongoro' => 'v1782890323/safari-ngorongoro_j04gqg.jpg',
        'heroKilimanjaro' => 'v1782890322/safari-kilimanjaro_rnqbaj.jpg',
        'zanzibarBeach' => 'v1782890319/tour-zanzibar_y2syxk.jpg',
        'tourMateruni' => 'v1782890319/tour-materuni_fnsdea.jpg',
        'tourChemka' => 'v1782890325/tour-chemka_tdh78w.jpg',
        'tourMarangu' => 'v1782890321/tour-marangu_bprorr.jpg',
        'tourKiliDay' => 'v1782890324/tour-kili-day_brcn7n.jpg',
        'tourArusha' => 'v1782890323/tour-arusha_bzqksh.jpg',
        'tourServal' => 'v1782890318/tour-serval_sxetg3.jpg',
        'tourMaasai' => 'v1782890319/tour-maasai_owadcl.jpg',
        'safariSerengeti' => 'v1782890323/safari-serengeti_agwjrp.jpg',
        'safariNgorongoro' => 'v1782890323/safari-ngorongoro_j04gqg.jpg',
        'safariKilimanjaro' => 'v1782890322/safari-kilimanjaro_rnqbaj.jpg',
        'safariMikumi' => 'v1782890326/safari-mikumi_suogue.jpg',
        'galleryWildlife1' => 'v1782890321/gallery-wildlife-1_tzfe6e.jpg',
        'galleryWildlife2' => 'v1782890322/gallery-wildlife-2_fnrchg.jpg',
        'galleryLandscape1' => 'v1782890318/gallery-landscape-1_dxdd6x.jpg',
        'galleryLandscape2' => 'v1782890321/gallery-landscape-2_cmzfxg.jpg',
        'galleryPeople1' => 'v1782890321/gallery-people-1_q8uyjd.jpg',
        'galleryCulture1' => 'v1782890319/gallery-culture-1_xmbakz.jpg',
        'aboutHero' => 'v1782890320/about-hero_dbeshf.jpg',
        'logoBrown' => 'v1782890324/safari-logo-brown_d1vgxe.png',
        'logoWhite' => 'v1782890324/safari-logo-white_bexcal.png',
        'tripadvisor' => 'v1784610546/PngItem_1715860_wbqbw4.png',
        'sustainable' => 'v1787751810/Sustainable-Association-4_klxpxg.webp',

        // === New image set (July–August 2026 uploads) ===
        'pxLion' => 'v1789558387/pexels-490714164-28157156_1_xu9yuo.jpg',
        'pxKamoga' => 'v1789558418/pexels-eric-kamoga-151630609-26689575_vyp9pf.jpg',
        'pxClark' => 'v1789558346/pexels-chris-clark-1933184-16044994_lkmtsh.jpg',
        'pxKeegan' => 'v1789558326/pexels-keeganjchecks-16444265_tvunlh.jpg',
        'pxJairo' => 'v1789558228/pexels-jairos-adventure-1635095-10222036_ufuz7a.jpg',
        'pxStudio' => 'v1789558403/pexels-dxstudiostz-33124583_wibuuw.jpg',
        'pxParretti' => 'v1787055392/pexels-riccardo-parretti-145996493-10628684_xeuppy.jpg',
        'clipC1' => 'v1789559212/SaveClip.App_582089931_17913772683235135_8342819568250607807_n_xhqmtd.jpg',
        'clipC2' => 'v1789559219/SaveClip.App_746320329_17946365025235135_3629009153550153873_n_aafabl.jpg',
        'clipC3' => 'v1789559205/SaveClip.App_763262775_17949852486235135_8124152108709330_n_drwnbm.jpg',
        'clipC4' => 'v1789559199/SaveClip.App_746399769_17946365079235135_2778199037654924006_n_-_Copy_nkty7s.jpg',
        'clipC5' => 'v1789559138/SaveClip.App_776040548_18613566205036855_1836122284037167702_n_-_Copy_zyqv3g.jpg',
        'clipC6' => 'v1789559044/SaveClip.App_774669288_18342486628271974_6558634318113552653_n_-_Copy_nwqsie.jpg',
        'clipC7' => 'v1789558912/SaveClip.App_774744584_18342486745271974_9049627129812224249_n_-_Copy_zocqcs.jpg',
        'shotA' => 'v1789559166/Screenshot_2026-08-24_051341_-_Copy_rbe3nd.png',
        'shotB' => 'v1786603293/Screenshot_2026-08-12_091147_mcjlmq.png',
        'shotC' => 'v1784634085/Screenshot_2026-07-21_044043_r6yjy0.png',
        'shotD' => 'v1783761750/Screenshot_2026-07-11_021808_zrxpza.png',
        'shotE' => 'v1783691928/Screenshot_2026-07-10_065323-Picsart-AiImageEnhancer_nexqyd.png',
        'shotF' => 'v1783690457/Screenshot_2026-07-10_063014_hyg7dk.png',
        'shotG' => 'v1783595575/Screenshot_2026-07-09_041227_q4sxlf.png',
        'shotH' => 'v1783506719/Screenshot_2026-07-08_033102_qp2cgp.png',
        'shotI' => 'v1783504230/Screenshot_2026-07-08_025001_ajgpp8.png',
        'shotJ' => 'v1783502373/Screenshot_2026-07-08_021806_tjlzsx.png',
        'shotK' => 'v1783503876/Screenshot_2026-07-08_024309_efeyyp.png',
        'clipBeach' => 'v1789558176/SaveClip.App_626263843_18095439202943497_8363208709431488138_n_pnxz7l.jpg',
        'pxNing' => 'v1789558530/pexels-alex-ning-523843601-33650622_p5eowd.jpg',
        'customSafari' => 'v1790250486/Screenshot_2026-07-08_005716_y9cfnb.png',

        // === Zanzibar "From Savannah to Sea" section ===
        'zanzibarMain' => 'v1789558355/SaveClip.App_640867807_18104518957865922_2429330572681918097_n_mtjaak.webp',

        // === Category card images (home page "Explore by Category") ===
        'catMultiDay' => 'v1789559180/Gemini_Generated_Image_hbrnzhbrnzhbrnzh_-_Copy_bn4cye.jpg',
        'catDayTrip' => 'v1789559228/SaveClip.App_601363653_18062421518635481_5375321045818800004_n_dnomdz.webp',
        'catCultural' => 'v1788265627/pexels-zebari-visuals-1510344-37475924_zx5q1k.jpg',
        'catCustom' => 'v1789558981/SaveClip.App_774514153_18342486811271974_71060506532385406_n_-_Copy_lsj6lg.jpg',
    ];

    /** Build a Cloudinary URL with f_auto/q_auto at a given width. */
    public static function cld(string $file, int $width = 700): string
    {
        return self::CLD.'f_auto,q_auto,w_'.$width.'/'.$file;
    }

    /** Site-wide constants recorded in window.TDTS.SITE. */
    public static function site(): array
    {
        return [
            'name' => 'Tanzania Daily Tours & Safari',
            'tagline' => 'TOURS & SAFARI',
            'phone' => '+255 623 975 934',
            'phoneHref' => 'tel:+255623975934',
            'whatsapp' => '255623975934',
            'email' => 'info@tanzaniadailytoursandsafari.com',
            'location' => 'Moshi • Arusha • Tanzania',
            'ga' => 'G-JS83PTXEYM',
            'tawk' => 'https://embed.tawk.to/6a452b6d59a11c1d46cc69ff/1jsf339th',
            'socials' => [
                'instagram' => 'https://www.instagram.com/tanzania_dailytours_and_safari/',
                'facebook' => 'https://www.facebook.com/tanzaniadailytoursandsafari',
                'twitter' => 'https://twitter.com/tanzaniadailytours',
                'tripadvisor' => 'https://www.tripadvisor.com/Attraction_Review-g317084-d34526433-Reviews-Tanzania_Daily_Tours_and_Safari-Moshi_Kilimanjaro_Region.html',
            ],
            'logos' => [
                'brown' => self::cld(self::F['logoBrown'], 240),
                'white' => self::cld(self::F['logoWhite'], 240),
            ],
            'tripadvisorIcon' => self::cld(self::F['tripadvisor'], 100),
            'sustainability' => self::cld(self::F['sustainable'], 640),
        ];
    }

    /** Hero slides for the home hero slider. */
    public static function hero(): array
    {
        // Slides managed from the admin (Site Content → Hero). Falls back to the
        // bundled defaults below whenever no managed slides exist yet.
        $managed = self::managedHeroSlides();
        if ($managed->isNotEmpty()) {
            return $managed->map(function ($s) {
                $video = trim((string) $s->video);
                if ($video !== '' && ! preg_match('#^https?://#i', $video)) {
                    $video = self::CLD_VIDEO.$video;
                }

                return [
                    'img' => (string) $s->image,
                    'srcset' => '',
                    'video' => $video,
                    'duration' => $s->duration,
                    'alt' => $s->alt ?: (string) $s->title,
                    'title' => (string) $s->title,
                    'sub' => (string) $s->subtitle,
                    'copy' => (string) $s->copy,
                    'priority' => (bool) $s->priority,
                ];
            })->all();
        }

        $slides = [
            ['video' => 'v1795780023/Tanzania_Daily_Tours_Safari_13_cvrios.mp4', 'duration' => 8000, 'alt' => 'Tanzania Daily Tours & Safari highlights', 'title' => 'Explore Tanzania With Trusted Local Experts', 'sub' => 'Trusted Local Experts . With Experiences', 'copy' => 'Plan a private safari, Kilimanjaro climb, Zanzibar holiday or tailor-made Tanzania journey with professional local guides, reliable 4x4 vehicles and personal support from first inquiry to final departure.', 'priority' => true],
            ['f' => self::F['shotF'], 'alt' => 'Lion in the Serengeti plains', 'title' => 'WITNESS<br><em>THE WILD.</em>', 'sub' => 'SERENGETI PLAINS', 'copy' => 'Come face to face with lions, elephants and the wild heart of Tanzania on guided game drives.', 'priority' => true],
            ['f' => self::F['heroNgorongoro'], 'alt' => 'Great Migration wildebeest crossing the savanna', 'title' => 'WITNESS<br><em>THE WILD.</em>', 'sub' => 'THE GREAT MIGRATION', 'copy' => 'Follow the thunder of a million hooves across the Serengeti — the greatest wildlife spectacle on Earth.', 'priority' => false],
            ['f' => self::F['heroKilimanjaro'], 'alt' => 'Mount Kilimanjaro snow cap', 'title' => 'CLIMB<br><em>HIGHER.</em>', 'sub' => 'MOUNT KILIMANJARO', 'copy' => 'Stand on the roof of Africa. From day hikes to full summit expeditions, we guide you every step.', 'priority' => false],
            ['f' => self::F['zanzibarBeach'], 'alt' => 'Zanzibar turquoise beach', 'title' => 'ESCAPE TO<br><em>ZANZIBAR.</em>', 'sub' => 'BEACH & CULTURE', 'copy' => 'Unwind on powder-white sands, explore Stone Town and sail into the sunset on a traditional dhow.', 'priority' => false],
            ['f' => self::F['pxLion'], 'alt' => 'Lion resting in golden grassland', 'title' => 'MEET<br><em>THE ROYALS.</em>', 'sub' => 'SAVANNA KINGS', 'copy' => 'Come face to face with Tanzania\'s big cats — lions, leopards and cheetahs — on guided game drives with local experts.', 'priority' => false],
            ['f' => self::F['pxKamoga'], 'alt' => 'Wildebeest herd crossing the Serengeti plains', 'title' => 'FOLLOW<br><em>THE HERDS.</em>', 'sub' => 'THE GREAT MIGRATION', 'copy' => 'Chase the rhythm of a million hooves across the plains — the greatest wildlife spectacle on Earth.', 'priority' => false],
            ['f' => self::F['pxClark'], 'alt' => 'Golden sunrise over the African savanna', 'title' => 'SAFARI<br><em>AT SUNRISE.</em>', 'sub' => 'GOLDEN GAME DRIVES', 'copy' => 'Leave before dawn and watch the savanna come alive — golden light, rising dust and wildlife on the move.', 'priority' => false],
            ['f' => self::F['pxKeegan'], 'alt' => 'Elephant family in Tanzania wildlife country', 'title' => 'ROAM WITH<br><em>THE GIANTS.</em>', 'sub' => 'ELEPHANT COUNTRY', 'copy' => 'Walk the ancient paths of elephant herds in Tarangire and beyond — magnificent, gentle, unforgettable.', 'priority' => false],
        ];

        return array_map(function ($s) {
            return [
                'img' => isset($s['f']) ? self::cld($s['f'], 1920) : '',
                'srcset' => isset($s['f']) ? self::cld($s['f'], 960).' 960w,'.self::cld($s['f'], 1920).' 1920w' : '',
                'video' => isset($s['video']) ? self::CLD_VIDEO.$s['video'] : '',
                'duration' => $s['duration'] ?? null,
                'alt' => $s['alt'],
                'title' => $s['title'],
                'sub' => $s['sub'],
                'copy' => $s['copy'],
                'priority' => $s['priority'],
            ];
        }, $slides);
    }

    /** Published hero slides stored by the admin, or an empty collection. */
    private static function managedHeroSlides()
    {
        try {
            return \App\Models\HeroSlide::published()->ordered()->get();
        } catch (\Throwable $e) {
            return collect();
        }
    }

    /** Tour category keys → labels (nav + filters + finder). */
    public static function categories(): array
    {
        return [
            'day-trip' => 'Day Trips',
            'safari' => 'Safaris',
            'kilimanjaro' => 'Kilimanjaro',
            'cultural' => 'Cultural',
            'beach' => 'Beach',
            'custom' => 'Custom',
        ];
    }

    /**
     * Landing-page config for the /tours/{slug} category pages.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function tourCategories(): array
    {
        return [
            'day-trips' => [
                'category' => 'day-trip',
                'title' => 'Day Trips',
                'eyebrow' => 'SHORT & SWEET',
                'description' => 'Round-trip adventures from Moshi & Arusha — waterfalls, hot springs, villages and more, all in a single unforgettable day.',
                'hero' => self::cld(self::F['tourMateruni'], 1920),
                'meta_title' => 'Day Trips from Moshi & Arusha - Tanzania Daily Tours & Safari',
                'meta_description' => 'Explore Tanzania day trips: Materuni waterfall, Chemka hot springs, Kilimanjaro foothills and more. Round-trip adventures from Moshi and Arusha.',
            ],
            'multi-day-safaris' => [
                'category' => 'safari',
                'title' => 'Multi-Day Safaris',
                'eyebrow' => 'EXTENDED ADVENTURES',
                'description' => 'Immersive multi-day wildlife safaris through the northern circuit — Serengeti, Ngorongoro, Tarangire and beyond.',
                'hero' => self::cld(self::F['safariSerengeti'], 1920),
                'meta_title' => 'Multi-Day Safari Packages - Tanzania Daily Tours & Safari',
                'meta_description' => 'Multi-day Tanzania safari packages: Serengeti Great Migration, Ngorongoro crater and Tarangire. Private and small-group safaris.',
            ],
            'cultural-tours' => [
                'category' => 'cultural',
                'title' => 'Cultural Tours',
                'eyebrow' => 'PEOPLE & PLACES',
                'description' => 'Meet Tanzania\'s communities — Chagga villages, coffee traditions and authentic local experiences you won\'t find on a bus route.',
                'hero' => self::cld(self::F['galleryCulture1'], 1920),
                'meta_title' => 'Cultural Tours in Tanzania - Tanzania Daily Tours & Safari',
                'meta_description' => 'Authentic cultural tours in Tanzania: Chagga coffee villages near Kilimanjaro and real local experiences with Tanzania Daily Tours.',
            ],
            'kilimanjaro-trips' => [
                'category' => 'kilimanjaro',
                'title' => 'Kilimanjaro Trips',
                'eyebrow' => 'THE ROOF OF AFRICA',
                'description' => 'From a single-day hike on the lower slopes to full summit treks on Machame — stand on the rooftop of Africa.',
                'hero' => self::cld(self::F['safariKilimanjaro'], 1920),
                'meta_title' => 'Kilimanjaro Hikes & Treks - Tanzania Daily Tours & Safari',
                'meta_description' => 'Mount Kilimanjaro day hikes and Machame route treks with expert guides. Climb the roof of Africa with Tanzania Daily Tours.',
            ],
            'beach-experiences' => [
                'category' => 'beach',
                'title' => 'Beach Experiences',
                'eyebrow' => 'SAND & SEASIDE',
                'description' => 'Zanzibar escapes — white sand, Stone Town culture and sunset dhow cruises to round off your safari.',
                'hero' => self::cld(self::F['zanzibarBeach'], 1920),
                'meta_title' => 'Zanzibar Beach Escapes - Tanzania Daily Tours & Safari',
                'meta_description' => 'Zanzibar beach escapes: turquoise waters, Stone Town, spice tours and dhows. Combine with a Tanzania safari.',
            ],
            'custom-safaris' => [
                'category' => 'custom',
                'title' => 'Custom Safaris',
                'eyebrow' => 'DESIGN YOUR OWN',
                'description' => 'Tell us your dates, budget and travel style — we\'ll craft a private Tanzania itinerary made just for you.',
                'hero' => self::cld(self::F['safariMikumi'], 1920),
                'meta_title' => 'Custom Tanzania Safaris - Tanzania Daily Tours & Safari',
                'meta_description' => 'Build your dream Tanzania safari. Private itineraries tailored to your dates, budget and interests.',
            ],
        ];
    }

    /**
     * Landing-page config for the /safaris/{slug} safari-style pages.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function safariStyles(): array
    {
        return [
            'budget' => [
                'title' => 'Budget Safaris',
                'eyebrow' => 'AFFORDABLE WILD',
                'description' => 'Value-packed safaris that never compromise on great game viewing — campsites, group departures and smart seasons.',
                'hero' => self::cld(self::F['safariMikumi'], 1920),
                'meta_title' => 'Budget Safari Packages - Tanzania Daily Tours & Safari',
                'meta_description' => 'Affordable budget safari packages in Tanzania without sacrificing wildlife. Great game viewing on a sensible budget.',
            ],
            'mid-range' => [
                'title' => 'Mid-Range Safaris',
                'eyebrow' => 'THE BEST BALANCE',
                'description' => 'The sweet spot between comfort and value — tented camps and lodges with full board and private 4x4 guiding.',
                'hero' => self::cld(self::F['safariSerengeti'], 1920),
                'meta_title' => 'Mid-Range Safari Packages - Tanzania Daily Tours & Safari',
                'meta_description' => 'Mid-range Tanzania safaris with comfortable lodges and tented camps, full board and expert private guiding.',
            ],
            'luxury' => [
                'title' => 'Luxury Safaris',
                'eyebrow' => 'ELEVATED STANDARDS',
                'description' => 'Signature lodges, private guides and effortless logistics — safari experiences crafted around you.',
                'hero' => self::cld(self::F['safariNgorongoro'], 1920),
                'meta_title' => 'Luxury Safari Packages - Tanzania Daily Tours & Safari',
                'meta_description' => 'Luxury Tanzania safaris at signature lodges and camps with private guides and bespoke experiences.',
            ],
            'private' => [
                'title' => 'Private Safaris',
                'eyebrow' => 'YOUR VEHICLE, YOUR PACE',
                'description' => 'Exclusive-use 4x4s and dedicated guides — the entire park, migration and crater all on your schedule.',
                'hero' => self::cld(self::F['safariSerengeti'], 1920),
                'meta_title' => 'Private Safari Packages - Tanzania Daily Tours & Safari',
                'meta_description' => 'Private Tanzania safaris with exclusive-use vehicles and dedicated guides, tailored to your pace and interests.',
            ],
            'family' => [
                'title' => 'Family Safaris',
                'eyebrow' => 'MEMORIES FOR ALL AGES',
                'description' => 'Kid-friendly lodges, flexible pacing and guides who know how to keep everyone amazed — safari for the whole family.',
                'hero' => self::cld(self::F['safariMikumi'], 1920),
                'meta_title' => 'Family Safari Packages - Tanzania Daily Tours & Safari',
                'meta_description' => 'Family safari packages in Tanzania with kid-friendly lodges, flexible itineraries and expert guides.',
            ],
            'honeymoon' => [
                'title' => 'Honeymoon Safaris',
                'eyebrow' => 'ROMANCE UNDER THE STARS',
                'description' => 'Safari and beach in one seamless journey — private camps, sundowners and a Zanzibar finale for two.',
                'hero' => self::cld(self::F['zanzibarBeach'], 1920),
                'meta_title' => 'Honeymoon Safari Packages - Tanzania Daily Tours & Safari',
                'meta_description' => 'Honeymoon safaris in Tanzania — private lodges, romantic sundowners and a Zanzibar beach finale for two.',
            ],
        ];
    }

    /**
     * "Explore Tanzania" region menu → destination detail slug.
     *
     * @return array<string, string>
     */
    public static function menuRegions(): array
    {
        return [
            'Serengeti' => 'serengeti-safari',
            'Ngorongoro' => 'ngorongoro-crater',
            'Tarangire' => '3-day-tarangire-ngorongoro-safari',
            'Kilimanjaro' => 'kilimanjaro-day-hike',
            'Zanzibar' => 'zanzibar-escape',
        ];
    }

    /**
     * Editorial "Iconic Destinations" showcase for the home page.
     *
     * Static editorial content. Each entry carries the destination-detail slug it should
     * link to; the view validates that slug against the published destinations and falls
     * back to the /destinations listing when no dedicated page exists yet.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function showcaseDestinations(): array
    {
        return [
            [
                'title' => 'Serengeti National Park',
                'eyebrow' => 'WORLD-FAMOUS SAFARI DESTINATION',
                'heading' => 'SERENGETI – WHERE THE WILD ROAMS FREE',
                'body' => [
                    'Discover the extraordinary wilderness of Serengeti National Park, one of Africa\'s most celebrated wildlife destinations. Stretching across vast golden plains, the Serengeti is home to an incredible diversity of wildlife, including lions, elephants, leopards, cheetahs, giraffes, and countless other species.',
                    'Experience the spectacular Great Wildebeest Migration, one of nature\'s most remarkable wildlife events, as millions of wildebeest and zebras move across the ecosystem in search of fresh grazing lands. From thrilling game drives to unforgettable sunrise moments over the savannah, every journey through the Serengeti reveals the untamed beauty of Africa.',
                ],
                'highlights' => ['Great Wildebeest Migration', 'Big Five', 'endless savannah plains', 'exceptional game drives', 'luxury safari lodges'],
                'image' => 'safariSerengeti',
                'image_url' => 'https://res.cloudinary.com/aenplcpl/image/upload/f_auto,q_auto,w_1200/v1796942300/gnoe-kalf_kv6ebu.jpg',
                'imageAlt' => 'Wildebeest in Serengeti National Park',
                'slug' => 'serengeti-safari',
            ],
            [
                'title' => 'Ngorongoro Conservation Area',
                'eyebrow' => 'UNESCO WORLD HERITAGE SITE',
                'heading' => 'NGORONGORO – AFRICA\'S NATURAL WONDER',
                'body' => [
                    'Descend into the magnificent Ngorongoro Crater, one of the world\'s most extraordinary natural landscapes. Formed by an ancient volcanic eruption and collapse, this remarkable caldera shelters a rich concentration of wildlife within its spectacular walls.',
                    'Explore its diverse habitats, from open grasslands and seasonal lakes to acacia woodlands, where elephants, buffaloes, zebras, wildebeest, flamingos, and lions thrive. Ngorongoro is also one of Tanzania\'s most important places to encounter the endangered black rhinoceros.',
                    'With breathtaking scenery and remarkable wildlife encounters, Ngorongoro offers an unforgettable safari experience in a truly unique natural setting.',
                ],
                'highlights' => ['UNESCO World Heritage Site', 'Big Five wildlife', 'Ngorongoro Crater', 'black rhinos', 'breathtaking landscapes'],
                'image' => 'safariNgorongoro',
                'imageAlt' => 'The Ngorongoro Crater caldera viewed from the rim',
                'slug' => 'ngorongoro-crater',
            ],
            [
                'title' => 'Tarangire National Park',
                'eyebrow' => 'ELEPHANT PARADISE',
                'heading' => 'TARANGIRE – THE LAND OF GIANTS',
                'body' => [
                    'Experience the distinctive beauty of Tarangire National Park, a spectacular wilderness renowned for its enormous elephant herds and ancient baobab trees. Its sweeping landscapes, seasonal wetlands, and open savannah create a remarkable setting for wildlife exploration.',
                    'During the dry season, the Tarangire River becomes a vital water source, attracting large concentrations of elephants and other wildlife. Visitors can encounter lions, giraffes, zebras, buffaloes, and a remarkable variety of birdlife.',
                    'Away from the busiest safari routes, Tarangire offers a rewarding combination of dramatic scenery, rich biodiversity, and intimate wildlife encounters.',
                ],
                'highlights' => ['Large elephant herds', 'ancient baobab trees', 'Tarangire River', 'diverse birdlife', 'seasonal wildlife concentrations'],
                'image' => 'galleryWildlife2',
                'image_url' => 'https://res.cloudinary.com/aenplcpl/image/upload/f_auto,q_auto,w_1200/v1792655682/9-Days-Tanzania-Safari-itineraly_a4ocyj.webp',
                'imageAlt' => 'Elephant herd among ancient baobab trees in Tarangire National Park',
                'slug' => null,
            ],
            [
                'title' => 'Mount Kilimanjaro',
                'eyebrow' => 'AFRICA\'S HIGHEST PEAK',
                'heading' => 'KILIMANJARO – CONQUER THE ROOF OF AFRICA',
                'body' => [
                    'Stand before the majestic Mount Kilimanjaro, Africa\'s highest mountain, rising approximately 5,895 metres above sea level. Its snow-capped summit, dramatic volcanic landscapes, and changing ecological zones make it one of the world\'s most iconic mountain destinations.',
                    'Embark on an unforgettable trekking adventure through lush rainforests, open moorlands, alpine deserts, and spectacular high-altitude terrain. With several established climbing routes, including Machame, Marangu, Lemosho, and Rongai, climbers can choose an experience that matches their adventure preferences.',
                    'Reaching Uhuru Peak is more than a mountain achievement; it is a journey through some of Africa\'s most extraordinary natural environments.',
                ],
                'highlights' => ['5,895-metre summit', 'Uhuru Peak', 'Machame Route', 'Lemosho Route', 'mountain trekking', 'spectacular landscapes'],
                'image' => 'safariKilimanjaro',
                'imageAlt' => 'Snow-capped summit of Mount Kilimanjaro, Africa\'s highest peak',
                'slug' => 'kilimanjaro-day-hike',
            ],
            [
                'title' => 'Arusha',
                'eyebrow' => 'THE GATEWAY TO NORTHERN TANZANIA',
                'heading' => 'ARUSHA – WHERE AFRICAN ADVENTURES BEGIN',
                'body' => [
                    'Discover Arusha, a vibrant city surrounded by spectacular natural landscapes and the dramatic presence of Mount Meru. Known as the gateway to Tanzania\'s renowned northern safari circuit, Arusha provides the perfect starting point for adventures to Serengeti, Ngorongoro, Tarangire, and Lake Manyara.',
                    'Beyond its role as a safari hub, the city offers a rich cultural experience through local markets, traditional crafts, coffee plantations, and opportunities to discover the heritage of northern Tanzania.',
                    'Whether beginning a wildlife safari, exploring nearby waterfalls, or experiencing local Tanzanian culture, Arusha provides an exciting introduction to the country\'s natural and cultural treasures.',
                ],
                'highlights' => ['Mount Meru', 'cultural experiences', 'coffee tours', 'local markets', 'safari gateway', 'nearby national parks'],
                'image' => 'tourArusha',
                'image_url' => 'https://res.cloudinary.com/aenplcpl/image/upload/f_auto,q_auto,w_1200/v1790326956/pexels-quang-nguyen-vinh-222549-5118521_zenny3.jpg',
                'imageAlt' => 'Arusha gateway city to the northern Tanzania safari circuit',
                'slug' => 'arusha-national-park',
            ],
            [
                'title' => 'Zanzibar Archipelago',
                'eyebrow' => 'TROPICAL ISLAND ESCAPE',
                'heading' => 'ZANZIBAR – WHERE PARADISE MEETS CULTURE',
                'body' => [
                    'Escape to the enchanting Zanzibar Archipelago, where turquoise Indian Ocean waters meet powder-white beaches and centuries of rich cultural heritage.',
                    'Discover the historic streets of Stone Town, a UNESCO World Heritage Site, explore fragrant spice plantations, and experience the island\'s unique blend of African, Arab, Indian, and European influences.',
                    'From relaxing on pristine beaches and sailing aboard traditional dhows to snorkelling among colourful coral reefs, Zanzibar offers an exceptional combination of relaxation, adventure, and cultural discovery.',
                ],
                'highlights' => ['White-sand beaches', 'Stone Town', 'spice tours', 'coral reefs', 'dhow cruises', 'Indian Ocean experiences'],
                'image' => 'zanzibarBeach',
                'imageAlt' => 'Turquoise waters and white-sand beach in the Zanzibar Archipelago',
                'slug' => 'zanzibar-day-trip',
            ],
            [
                'title' => 'Lake Manyara National Park',
                'eyebrow' => 'WILDLIFE & SCENIC BEAUTY',
                'heading' => 'LAKE MANYARA – WHERE NATURE COMES ALIVE',
                'body' => [
                    'Explore the remarkable diversity of Lake Manyara National Park, where lush groundwater forests, open grasslands, dramatic escarpments, and the shimmering waters of the alkaline lake create a spectacular natural environment.',
                    'The park is particularly famous for its tree-climbing lions, large elephant populations, colourful birdlife, and seasonal flamingo gatherings. Its varied ecosystems support an impressive range of wildlife within a relatively compact area.',
                    'Whether discovering its forest trails, observing birds along the lake shores, or enjoying scenic game drives beneath the Great Rift Valley escarpment, Lake Manyara offers a beautiful and diverse safari experience.',
                ],
                'highlights' => ['Tree-climbing lions', 'flamingos', 'elephants', 'Great Rift Valley escarpment', 'diverse birdlife'],
                'image' => 'aboutHero',
                'image_url' => 'https://res.cloudinary.com/aenplcpl/image/upload/f_auto,q_auto,w_1200/v1790019850/pexels-perventuator-8341095_rnuru8.jpg',
                'imageAlt' => 'Lake Manyara shoreline beneath the Great Rift Valley escarpment',
                'slug' => null,
            ],
            [
                'title' => 'Nyerere National Park',
                'eyebrow' => 'AFRICA\'S UNTAMED WILDERNESS',
                'heading' => 'NYERERE – DISCOVER THE WILD BEYOND THE ORDINARY',
                'body' => [
                    'Venture into the expansive wilderness of Nyerere National Park, one of Africa\'s largest protected wildlife areas. Its vast landscapes of open woodlands, grasslands, river systems, and wetlands offer an extraordinary setting for an authentic African safari.',
                    'The spectacular Rufiji River forms the heart of this ecosystem, attracting elephants, hippos, crocodiles, buffaloes, and a remarkable variety of bird species. Unlike traditional game-drive destinations, Nyerere also offers opportunities for boat safaris and guided walking experiences in designated areas.',
                    'For travellers seeking space, tranquillity, and a more remote wilderness experience, Nyerere delivers a different perspective on Tanzania\'s extraordinary natural heritage.',
                ],
                'highlights' => ['Rufiji River', 'boat safaris', 'elephants', 'hippos', 'crocodiles', 'walking safaris in designated areas', 'remote wilderness'],
                'image' => 'galleryLandscape2',
                'image_url' => 'https://res.cloudinary.com/aenplcpl/image/upload/f_auto,q_auto,w_1200/v1790003331/download_38_d0ni4p.jpg',
                'imageAlt' => 'Remote river and woodland wilderness of Nyerere National Park',
                'slug' => null,
            ],
        ];
    }

    /** Fallback currency table used if the live endpoint is unreachable. */
    public static function fallbackCurrencies(): array
    {
        return [
            'USD' => ['rate' => 1, 'symbol' => '$'],
            'EUR' => ['rate' => 0.92, 'symbol' => '€'],
            'GBP' => ['rate' => 0.79, 'symbol' => '£'],
            'JPY' => ['rate' => 149, 'symbol' => '¥'],
            'CAD' => ['rate' => 1.36, 'symbol' => 'C$'],
            'AUD' => ['rate' => 1.51, 'symbol' => 'A$'],
            'INR' => ['rate' => 83.4, 'symbol' => '₹'],
            'TZS' => ['rate' => 2600, 'symbol' => 'TSh'],
            'KES' => ['rate' => 129, 'symbol' => 'KSh'],
            'UGX' => ['rate' => 3750, 'symbol' => 'USh'],
            'ZAR' => ['rate' => 18.1, 'symbol' => 'R'],
        ];
    }

    /** ISO-3166 alpha-2 country list for the booking payload. */
    public static function countries(): array
    {
        return [
            ['TZ', 'Tanzania'], ['KE', 'Kenya'], ['UG', 'Uganda'], ['RW', 'Rwanda'], ['ZA', 'South Africa'],
            ['US', 'United States'], ['CA', 'Canada'], ['MX', 'Mexico'], ['BR', 'Brazil'], ['AR', 'Argentina'],
            ['GB', 'United Kingdom'], ['IE', 'Ireland'], ['FR', 'France'], ['DE', 'Germany'], ['IT', 'Italy'],
            ['ES', 'Spain'], ['PT', 'Portugal'], ['NL', 'Netherlands'], ['BE', 'Belgium'], ['CH', 'Switzerland'],
            ['AT', 'Austria'], ['SE', 'Sweden'], ['NO', 'Norway'], ['DK', 'Denmark'], ['FI', 'Finland'],
            ['PL', 'Poland'], ['CZ', 'Czechia'], ['RO', 'Romania'], ['GR', 'Greece'], ['TR', 'Turkey'],
            ['RU', 'Russia'], ['UA', 'Ukraine'], ['IN', 'India'], ['CN', 'China'], ['JP', 'Japan'],
            ['KR', 'South Korea'], ['SG', 'Singapore'], ['MY', 'Malaysia'], ['TH', 'Thailand'], ['ID', 'Indonesia'],
            ['PH', 'Philippines'], ['VN', 'Vietnam'], ['AU', 'Australia'], ['NZ', 'New Zealand'],
            ['SA', 'Saudi Arabia'], ['AE', 'United Arab Emirates'], ['QA', 'Qatar'], ['IL', 'Israel'],
            ['EG', 'Egypt'], ['NG', 'Nigeria'], ['GH', 'Ghana'], ['ET', 'Ethiopia'], ['MG', 'Madagascar'],
        ];
    }

    /**
     * Rich tour content keyed by tour slug. DB overrides are applied in buildTours().
     *
     * @return array<string, array<string, mixed>>
     */
    public static function contentTours(): array
    {
        return [
            'materuni-waterfall-coffee-tour' => [
                'id' => 'materuni-waterfall',
                'category' => 'day-trip',
                'location' => 'Materuni Village, Moshi',
                'durationDays' => 1,
                'price' => 85,
                'rating' => '4.9',
                'popularity' => 100,
                'db' => ['id' => 1, 'adult' => 80, 'child' => 40],
                'overview' => 'A full-day cultural and nature experience in Materuni, the last village before Mount Kilimanjaro. Hike through lush farmland to a hidden 80-metre waterfall, learn about the Chagga people, roast and taste fresh coffee, and enjoy a traditional home-cooked lunch.',
                'quickFacts' => ['Duration' => '1 Day (approx. 8 hours)', 'Location' => 'Materuni Village, Moshi', 'Activity Level' => 'Moderate — short hike', 'Group Type' => 'Private or small group', 'Best Time' => 'Year-round (mornings)', 'Start Point' => 'Moshi or Arusha hotel'],
                'highlights' => [['icon' => 'fa-water', 'text' => 'Materuni Waterfall'], ['icon' => 'fa-mug-hot', 'text' => 'Coffee Experience'], ['icon' => 'fa-users', 'text' => 'Chagga Culture'], ['icon' => 'fa-utensils', 'text' => 'Local Lunch'], ['icon' => 'fa-camera', 'text' => 'Photo Spots'], ['icon' => 'fa-leaf', 'text' => 'Nature Walk']],
                'itinerary' => [
                    ['label' => '09:00 AM', 'title' => 'Pickup from Moshi / Arusha', 'desc' => 'Meet your guide and drive to Materuni Village at the foot of Kilimanjaro.', 'activities' => 'Scenic drive, briefing', 'meals' => '—', 'accommodation' => '—'],
                    ['label' => '10:15 AM', 'title' => 'Arrive & Cultural Introduction', 'desc' => 'Introduction to the Chagga community and village life.', 'activities' => 'Cultural briefing', 'meals' => '—', 'accommodation' => '—'],
                    ['label' => '10:45 AM', 'title' => 'Hike to Materuni Waterfall', 'desc' => 'A guided hike through farmland and rainforest to the 80m waterfall.', 'activities' => 'Hiking, swimming', 'meals' => '—', 'accommodation' => '—'],
                    ['label' => '12:30 PM', 'title' => 'Traditional Lunch', 'desc' => 'Enjoy a home-cooked lunch prepared by local families.', 'activities' => 'Lunch', 'meals' => 'Lunch', 'accommodation' => '—'],
                    ['label' => '01:30 PM', 'title' => 'Coffee Tour & Tasting', 'desc' => 'Learn how Chagga coffee is grown, roasted and prepared — from bean to cup.', 'activities' => 'Coffee tour, tasting', 'meals' => '—', 'accommodation' => '—'],
                    ['label' => '03:30 PM', 'title' => 'Return Transfer', 'desc' => 'Drive back to your hotel in Moshi or Arusha.', 'activities' => 'Transfer', 'meals' => '—', 'accommodation' => '—'],
                ],
                'included' => ['Hotel pickup and drop-off (Moshi/Arusha)', 'Professional English-speaking guide', 'Materuni waterfall entry fee', 'Traditional Chagga lunch', 'Coffee tour and tasting', 'Drinking water', 'All government taxes'],
                'excluded' => ['Tips for guide', 'Alcoholic beverages', 'Personal expenses', 'Travel insurance', 'Souvenirs from village stalls'],
                'faqs' => [
                    ['q' => 'Is the hike difficult?', 'a' => 'The hike is moderate — about 45 minutes each way through farmland and forest. Most fitness levels can complete it.'],
                    ['q' => 'Can children join?', 'a' => 'Yes, children are welcome. We recommend ages 6 and above for comfort on the hike.'],
                    ['q' => 'Is swimming possible?', 'a' => 'The waterfall pool is shallow and cold. Swimming is possible but not guaranteed depending on water levels.'],
                    ['q' => 'Is coffee included?', 'a' => 'Yes, the coffee tour and tasting is included in the price.'],
                    ['q' => 'Where does pickup happen?', 'a' => 'We pick up from any hotel in Moshi or Arusha. Pickup from other locations can be arranged for a small supplement.'],
                ],
                'gallery' => ['tourMateruni', 'tourMarangu', 'galleryLandscape1'],
                'reviews' => [
                    ['author' => 'Sarah M.', 'country' => 'UK', 'text' => 'An incredible day. The waterfall was stunning and the coffee experience was authentic.'],
                    ['author' => 'Tom B.', 'country' => 'Canada', 'text' => 'Our guide was fantastic. Great value for money.'],
                ],
            ],

            'chemka-hot-springs-day-trip' => [
                'id' => 'chemka-hot-springs',
                'category' => 'day-trip',
                'location' => 'Kikuletwa, near Moshi',
                'durationDays' => 1,
                'price' => 70,
                'rating' => '4.8',
                'popularity' => 95,
                'db' => ['id' => 2, 'adult' => 90, 'child' => 45],
                'overview' => 'Escape to the crystal-clear turquoise waters of Chemka (Kikuletwa) Hot Springs — a natural oasis surrounded by fig trees in the dry Tanzanian landscape. Swim, relax and enjoy a local lunch.',
                'quickFacts' => ['Duration' => '1 Day (approx. 7 hours)', 'Location' => 'Kikuletwa, near Moshi', 'Activity Level' => 'Easy', 'Group Type' => 'Private or small group', 'Best Time' => 'Year-round', 'Start Point' => 'Moshi or Arusha hotel'],
                'highlights' => [['icon' => 'fa-water', 'text' => 'Natural Hot Springs'], ['icon' => 'fa-swimmer', 'text' => 'Swimming'], ['icon' => 'fa-tree', 'text' => 'Fig Tree Oasis'], ['icon' => 'fa-utensils', 'text' => 'Local Lunch'], ['icon' => 'fa-camera', 'text' => 'Photo Spots'], ['icon' => 'fa-sun', 'text' => 'Relaxation']],
                'itinerary' => [
                    ['label' => '09:00 AM', 'title' => 'Pickup', 'desc' => 'Hotel pickup in Moshi or Arusha.', 'activities' => 'Transfer', 'meals' => '—', 'accommodation' => '—'],
                    ['label' => '10:15 AM', 'title' => 'Arrive at Chemka', 'desc' => 'Settle in beside the warm springs and swim in the clear water.', 'activities' => 'Swimming, relaxing', 'meals' => '—', 'accommodation' => '—'],
                    ['label' => '12:30 PM', 'title' => 'Local Lunch', 'desc' => 'Enjoy a freshly prepared local lunch on-site.', 'activities' => 'Lunch', 'meals' => 'Lunch', 'accommodation' => '—'],
                    ['label' => '01:30 PM', 'title' => 'Free Time & Swimming', 'desc' => 'Continue swimming, relaxing or exploring the springs.', 'activities' => 'Swimming', 'meals' => '—', 'accommodation' => '—'],
                    ['label' => '03:30 PM', 'title' => 'Return Transfer', 'desc' => 'Drive back to your hotel.', 'activities' => 'Transfer', 'meals' => '—', 'accommodation' => '—'],
                ],
                'included' => ['Hotel pickup and drop-off', 'Professional guide', 'Chemka entry fee', 'Local lunch', 'Drinking water', 'All government taxes'],
                'excluded' => ['Tips', 'Alcoholic beverages', 'Personal expenses', 'Travel insurance', 'Towels and swimwear'],
                'faqs' => [
                    ['q' => 'Is swimming safe?', 'a' => 'Yes. The springs are shallow and calm, suitable for all swimming abilities. Life jackets available on request.'],
                    ['q' => 'What should I bring?', 'a' => 'Swimwear, towel, sunscreen, flip-flops, a change of clothes and a camera.'],
                    ['q' => 'Are towels provided?', 'a' => 'No. Please bring your own towel and swimwear.'],
                    ['q' => 'Can children participate?', 'a' => 'Yes. Chemka is a great family day trip. Children should be supervised near the water.'],
                    ['q' => 'Is lunch included?', 'a' => 'Yes, a local lunch is included in the price.'],
                ],
                'gallery' => ['tourChemka', 'tourMateruni', 'galleryLandscape1'],
                'reviews' => [
                    ['author' => 'Elena R.', 'country' => 'Italy', 'text' => 'Beautiful spot. The water was warm and clear. Great way to spend a day.'],
                    ['author' => 'Mark T.', 'country' => 'Germany', 'text' => 'Relaxing day. Lunch was simple but tasty.'],
                ],
            ],

            'marangu-cultural-tour' => [
                'id' => 'marangu-cultural',
                'category' => 'cultural',
                'location' => 'Marangu, Kilimanjaro Region',
                'durationDays' => 1,
                'price' => 75,
                'rating' => '4.8',
                'popularity' => 80,
                'db' => ['id' => 3, 'adult' => 70, 'child' => 35],
                'overview' => 'A full-day cultural immersion in Marangu, home of the Chagga people. Visit a waterfall, explore ancient Chagga caves, tour a coffee farm, visit the Chagga museum and enjoy a traditional lunch.',
                'quickFacts' => ['Duration' => '1 Day (approx. 7 hours)', 'Location' => 'Marangu, Kilimanjaro', 'Activity Level' => 'Easy to moderate', 'Group Type' => 'Private or small group', 'Best Time' => 'Year-round', 'Start Point' => 'Moshi or Arusha hotel'],
                'highlights' => [['icon' => 'fa-water', 'text' => 'Waterfall Visit'], ['icon' => 'fa-mountain', 'text' => 'Chagga Caves'], ['icon' => 'fa-mug-hot', 'text' => 'Coffee Experience'], ['icon' => 'fa-landmark', 'text' => 'Chagga Museum'], ['icon' => 'fa-users', 'text' => 'Cultural Experience'], ['icon' => 'fa-utensils', 'text' => 'Local Lunch']],
                'itinerary' => [
                    ['label' => '09:00 AM', 'title' => 'Pickup', 'desc' => 'Hotel pickup and drive to Marangu.', 'activities' => 'Transfer', 'meals' => '—', 'accommodation' => '—'],
                    ['label' => '10:00 AM', 'title' => 'Waterfall & Chagga Caves', 'desc' => 'Visit a scenic waterfall and explore the historic Chagga caves.', 'activities' => 'Hiking, cave tour', 'meals' => '—', 'accommodation' => '—'],
                    ['label' => '12:30 PM', 'title' => 'Traditional Lunch', 'desc' => 'Home-cooked Chagga lunch.', 'activities' => 'Lunch', 'meals' => 'Lunch', 'accommodation' => '—'],
                    ['label' => '01:30 PM', 'title' => 'Coffee Tour & Museum', 'desc' => 'Coffee experience and visit to the Chagga museum.', 'activities' => 'Coffee tour, museum', 'meals' => '—', 'accommodation' => '—'],
                    ['label' => '03:30 PM', 'title' => 'Return Transfer', 'desc' => 'Drive back to your hotel.', 'activities' => 'Transfer', 'meals' => '—', 'accommodation' => '—'],
                ],
                'included' => ['Hotel pickup and drop-off', 'Professional guide', 'All entry fees (waterfall, caves, museum)', 'Traditional lunch', 'Coffee experience', 'Drinking water', 'Government taxes'],
                'excluded' => ['Tips', 'Drinks', 'Personal expenses', 'Travel insurance', 'Souvenirs'],
                'faqs' => [
                    ['q' => 'What is the Chagga cave?', 'a' => 'The Chagga caves are historic underground hiding places used by the Chagga people during tribal wars. Your guide will explain their history.'],
                    ['q' => 'Is the tour suitable for children?', 'a' => 'Yes, though some walking is involved. We recommend ages 5 and above.'],
                    ['q' => 'Is the coffee tour included?', 'a' => 'Yes, the coffee experience is included.'],
                    ['q' => 'How long is the walking?', 'a' => 'About 1–2 hours of gentle walking throughout the day.'],
                    ['q' => 'Is lunch included?', 'a' => 'Yes, a traditional Chagga lunch is included.'],
                ],
                'gallery' => ['tourMarangu', 'tourMateruni', 'safariKilimanjaro'],
                'reviews' => [['author' => 'Nina K.', 'country' => 'Netherlands', 'text' => 'Learned so much about Chagga culture. The caves were fascinating.']],
            ],

            'kilimanjaro-day-hike-marangu' => [
                'id' => 'kilimanjaro-day-hike',
                'category' => 'kilimanjaro',
                'location' => 'Marangu Gate, Kilimanjaro',
                'durationDays' => 1,
                'price' => 180,
                'rating' => '4.9',
                'popularity' => 90,
                'db' => ['id' => 4, 'adult' => 250, 'child' => 125],
                'overview' => 'A one-day taste of Kilimanjaro. Enter the Marangu Gate, hike through the rainforest to Mandara Hut (2,720m), optionally climb to Maundi Crater, then descend and return to your hotel — all with park rescue coverage.',
                'quickFacts' => ['Duration' => '1 Day (approx. 8–10 hours)', 'Location' => 'Marangu Route, Kilimanjaro', 'Activity Level' => 'Moderate', 'Group Type' => 'Private', 'Best Time' => 'Year-round', 'Start Point' => 'Moshi or Arusha hotel'],
                'highlights' => [['icon' => 'fa-mountain', 'text' => 'Marangu Gate'], ['icon' => 'fa-tree', 'text' => 'Rainforest Hike'], ['icon' => 'fa-flag', 'text' => 'Mandara Hut (2,720m)'], ['icon' => 'fa-mountain-sun', 'text' => 'Maundi Crater'], ['icon' => 'fa-hiking', 'text' => 'Guided Trek'], ['icon' => 'fa-camera', 'text' => 'Scenic Views']],
                'itinerary' => [
                    ['label' => '07:00 AM', 'title' => 'Pickup & Drive to Marangu Gate', 'desc' => 'Hotel pickup, drive to Kilimanjaro National Park Marangu Gate for registration.', 'activities' => 'Transfer, registration', 'meals' => '—', 'accommodation' => '—'],
                    ['label' => '08:30 AM', 'title' => 'Begin Rainforest Hike', 'desc' => 'Hike through lush rainforest, home to colobus and blue monkeys.', 'activities' => 'Hiking', 'meals' => '—', 'accommodation' => '—'],
                    ['label' => '11:30 AM', 'title' => 'Arrive Mandara Hut', 'desc' => 'Reach Mandara Hut (2,720m). Rest and enjoy packed lunch.', 'activities' => 'Lunch, rest', 'meals' => 'Lunch', 'accommodation' => '—'],
                    ['label' => '12:30 PM', 'title' => 'Optional Maundi Crater', 'desc' => 'Optional 30-minute climb to Maundi Crater for views into Kenya and Tanzania.', 'activities' => 'Optional hike', 'meals' => '—', 'accommodation' => '—'],
                    ['label' => '01:30 PM', 'title' => 'Descend', 'desc' => 'Descend through the rainforest back to Marangu Gate.', 'activities' => 'Hiking', 'meals' => '—', 'accommodation' => '—'],
                    ['label' => '04:00 PM', 'title' => 'Return Transfer', 'desc' => 'Drive back to your hotel in Moshi or Arusha.', 'activities' => 'Transfer', 'meals' => '—', 'accommodation' => '—'],
                ],
                'included' => ['Hotel pickup and drop-off', 'Professional mountain guide', 'Kilimanjaro National Park entry fee', 'Park rescue coverage', 'Packed lunch', 'Drinking water', 'Government taxes'],
                'excluded' => ['Tips for guide and porters', 'Hiking gear (boots, poles, rain jacket)', 'Personal expenses', 'Travel insurance', 'Drinks'],
                'faqs' => [
                    ['q' => 'How high is Mandara Hut?', 'a' => 'Mandara Hut sits at 2,720 metres (8,923 ft) above sea level.'],
                    ['q' => 'Do I need hiking experience?', 'a' => 'No formal experience needed, but a reasonable level of fitness is recommended for the 3–4 hour ascent.'],
                    ['q' => 'What equipment is required?', 'a' => 'Sturdy hiking boots, rain jacket, warm layer, sun hat, sunscreen and a small daypack.'],
                    ['q' => 'What happens if weather changes?', 'a' => 'Our guides monitor conditions closely. In extreme weather the route may be shortened or adjusted for safety.'],
                    ['q' => 'Is park rescue coverage included?', 'a' => 'Yes, Kilimanjaro National Park rescue coverage is included in the park fee.'],
                ],
                'gallery' => ['safariKilimanjaro', 'tourKiliDay', 'tourMarangu'],
                'reviews' => [['author' => 'David K.', 'country' => 'USA', 'text' => 'Perfect introduction to Kilimanjaro. Well-paced and our guide was excellent.']],
            ],



            'ngorongoro-crater-safari' => [
                'id' => 'ngorongoro-safari',
                'category' => 'safari',
                'location' => 'Ngorongoro Crater',
                'durationDays' => 2,
                'price' => 420,
                'rating' => '4.9',
                'popularity' => 88,
                'db' => ['id' => 6, 'adult' => 600, 'child' => 300],
                'overview' => 'A focused two-day safari to the Ngorongoro Crater — a UNESCO World Heritage Site and one of the best places in Africa to see the Big Five in a single morning.',
                'quickFacts' => ['Duration' => '2 Days / 1 Night', 'Location' => 'Ngorongoro Crater', 'Activity Level' => 'Easy', 'Group Type' => 'Private 4x4', 'Best Time' => 'Year-round', 'Start Point' => 'Moshi or Arusha'],
                'highlights' => [['icon' => 'fa-mountain', 'text' => 'Crater Floor'], ['icon' => 'fa-rhino', 'text' => 'Black Rhino'], ['icon' => 'fa-lion', 'text' => 'Lions'], ['icon' => 'fa-binoculars', 'text' => 'Big Five'], ['icon' => 'fa-camera', 'text' => 'Photography'], ['icon' => 'fa-users', 'text' => 'Maasai Culture']],
                'itinerary' => [
                    ['label' => 'DAY 01', 'title' => 'Moshi / Arusha → Ngorongoro Highlands', 'desc' => 'Drive to the Ngorongoro highlands with a stop at a Maasai village en route.', 'activities' => 'Transfer, cultural visit', 'meals' => 'Lunch, Dinner', 'accommodation' => 'Lodge/Camp on the rim or Karatu'],
                    ['label' => 'DAY 02', 'title' => 'Ngorongoro Crater → Moshi / Arusha', 'desc' => 'Early descent into the crater for a full morning of game viewing, then return.', 'activities' => 'Crater tour', 'meals' => 'Breakfast, Lunch', 'accommodation' => '—'],
                ],
                'included' => ['Private 4x4 safari vehicle', 'Professional guide', 'Ngorongoro Crater entry fee', 'Crater service fee', '1 night accommodation', 'Meals as per itinerary', 'Drinking water', 'Government taxes'],
                'excluded' => ['International flights', 'Visa', 'Insurance', 'Tips', 'Drinks', 'Personal expenses'],
                'faqs' => [
                    ['q' => 'How deep is the crater?', 'a' => 'The Ngorongoro Crater is about 610 metres deep and 260 km² in area.'],
                    ['q' => 'Will I see the Big Five?', 'a' => 'The crater is one of the best places in Africa for the Big Five, though wildlife sightings are never guaranteed.'],
                    ['q' => 'Is it cold on the rim?', 'a' => 'Yes, the crater rim can be cold at night. Bring warm layers.'],
                    ['q' => 'Can I combine with Tarangire?', 'a' => 'Yes — we recommend combining with Tarangire or Lake Manyara.'],
                    ['q' => 'Is it suitable for children?', 'a' => 'Yes, families are welcome.'],
                ],
                'gallery' => ['safariNgorongoro', 'safariSerengeti', 'galleryWildlife1'],
                'reviews' => [['author' => 'Rob H.', 'country' => 'Australia', 'text' => 'The crater is magical. We saw four of the Big Five in one morning.']],
            ],



        ];
    }

    /**
     * Build the window.TDTS.TOURS payload: static content map merged with published DB destinations.
     *
     * DB rows win for admin-editable fields. Rich content stored on the destination row
     * (long_description, highlights, itinerary, includes, excluded, faqs, gallery, quick_facts,
     * location, rating) takes precedence over the static map; the static map acts as a fallback
     * so unedited tours render exactly as before. Admin-created rows with no static counterpart
     * are rendered from the DB alone, and the synthetic "custom safari" entry is always appended.
     *
     * @param  Collection|iterable  $destinations  published destinations
     */
    public static function buildTours($destinations): array
    {
        $tours = [];
        $byId = [];
        $bySlug = [];
        $claimed = [];

        foreach ($destinations as $d) {
            $o = is_object($d) ? $d : (object) $d;
            $byId[(int) ($o->id ?? 0)] = $o;
            if (! empty($o->slug)) {
                $bySlug[$o->slug] = $o;
            }
        }

        // 1. Static tours first (preserves current ordering); the DB row wins where one exists.
        foreach (self::contentTours() as $key => $t) {
            $d = null;
            $dbId = $t['db']['id'] ?? null;
            if ($dbId !== null && isset($byId[(int) $dbId])) {
                $d = $byId[(int) $dbId];
            } elseif (isset($bySlug[$key])) {
                $d = $bySlug[$key];
            }
            // No CMS row means this entry must not become a tour: the CMS is the only source
            // of truth for which tours exist. Static content may enrich a row, never invent one.
            if (! $d) {
                continue;
            }
            $claimed[(int) $d->id] = true;
            $tours[] = self::mergeTour($key, $t, $d);
        }

        // 2. Admin-created destinations that have no static counterpart.
        foreach ($destinations as $row) {
            $o = is_object($row) ? $row : (object) $row;
            $id = (int) ($o->id ?? 0);
            if (isset($claimed[$id])) {
                continue;
            }
            $key = $o->slug ?: ('tour-'.$id);
            $tours[] = self::mergeTour($key, [], $o);
        }

        // 3. Synthetic custom safari entry (routes to /contact as an admin Message).
        $tours[] = self::syntheticCustomSafari();

        return $tours;
    }

    /** Front-end listing categories — aligned with the /tours landing pages. */
    public const LISTING_CATEGORIES = ['day-trip', 'safari', 'kilimanjaro', 'cultural', 'beach', 'custom'];

    /**
     * Render a single tour entry, preferring DB values over the static content map.
     *
     * @param  string  $key  content-map key (code slug)
     * @param  array  $t  static content (may be empty for admin-only rows)
     * @param  object|null  $d  matched DB destination row
     */
    private static function mergeTour(string $key, array $t, ?object $d): array
    {
        $hasCode = ! empty($t);

        $title = $d->name ?? ($t['title'] ?? self::titleFromKey($key));
        $slug = $d->slug ?? ($t['slug'] ?? $key);
        $category = self::listingCategory($d->category ?? ($t['category'] ?? null));

        $duration = $d && $d->duration ? $d->duration : ($t['duration'] ?? self::durationFromDays($t['durationDays'] ?? 1));
        $durationDays = (int) ($t['durationDays'] ?? 1);
        if (preg_match('/^\s*(\d+)/', (string) $duration, $m) && (int) $m[1] > 0) {
            $durationDays = (int) $m[1];
        }

        $adult = $d
            ? (float) ($d->price_adult ?: ($d->price ?: ($t['db']['adult'] ?? $t['price'] ?? 0)))
            : (float) ($t['db']['adult'] ?? $t['price'] ?? 0);
        $child = $d
            ? (float) ($d->price_child ?: ($t['db']['child'] ?? ($adult / 2)))
            : (float) ($t['db']['child'] ?? 0);
        $price = $d ? (float) ($d->price_adult ?: ($d->price ?: $adult)) : (float) ($t['price'] ?? $adult);
        $db = $d
            ? ['id' => (int) $d->id, 'adult' => $adult, 'child' => $child]
            : ($hasCode ? ($t['db'] ?: null) : null);

        $location = $d && trim((string) ($d->location ?? '')) !== '' ? $d->location : ($t['location'] ?? '');
        $overview = $d && trim((string) ($d->long_description ?? '')) !== '' ? $d->long_description : ($t['overview'] ?? ($d->desc ?? ''));
        $rating = $d && trim((string) ($d->rating ?? '')) !== '' ? trim((string) $d->rating) : (string) ($t['rating'] ?? '4.9');
        $popularity = (int) ($t['popularity'] ?? 50);

        $quickFacts = self::quickFactsOrNull(self::normalizeQuickFactRows($d->quick_facts ?? null) ?? []) ?? ($t['quickFacts'] ?? []);
        $highlights = self::normalizeHighlightRows(array_values(array_filter(self::rowsOrNull($d->highlights ?? null) ?? ($t['highlights'] ?? []), fn ($h) => is_array($h) && trim((string) ($h['text'] ?? '')) !== '')));
        $itinerary = self::normalizeItineraryRows(self::rowsOrNull($d->itinerary ?? null) ?? ($t['itinerary'] ?? []));
        $included = self::listOrNull($d->includes ?? null) ?? ($t['included'] ?? []);
        $excluded = self::listOrNull($d->excluded ?? null) ?? ($t['excluded'] ?? []);
        $faqs = array_values(array_filter(self::rowsOrNull($d->faqs ?? null) ?? ($t['faqs'] ?? []), fn ($f) => is_array($f) && trim((string) ($f['q'] ?? '')) !== '' && trim((string) ($f['a'] ?? '')) !== ''));
        $gallery = self::resolveGallery($d->gallery ?? null);
        if (! $gallery) {
            $gallery = self::resolveGallery($t['gallery'] ?? []);
        }

        $image = $d && $d->image ? $d->image : ($t['image'] ?? self::cld(self::F['safariSerengeti'], 900));

        $reviews = self::rowsOrNull($d->reviews ?? null) ?? [];
        $reviews = array_values(array_filter($reviews, fn ($r) => is_array($r) && trim((string) ($r['text'] ?? '')) !== ''));
        if (! $reviews) {
            $reviews = $t['reviews'] ?? [];
        }

        return [
            'id' => $hasCode ? ($t['id'] ?? $key) : (int) ($d->id ?? 0),
            'title' => $title,
            'slug' => $slug,
            'category' => $category,
            'location' => $location,
            'duration' => $duration,
            'durationDays' => $durationDays,
            'price' => $price,
            'image' => $image,
            'rating' => $rating,
            'popularity' => $popularity,
            'db' => $db,
            'overview' => $overview,
            'quickFacts' => $quickFacts,
            'highlights' => $highlights,
            'itinerary' => $itinerary,
            'included' => $included,
            'excluded' => $excluded,
            'faqs' => $faqs,
            'gallery' => $gallery,
            'reviews' => $reviews,
        ];
    }

    /** Map a stored DB category to a front-end listing category (legacy values included). */
    public static function listingCategory($category): string
    {
        $c = is_string($category) ? mb_strtolower(trim($category)) : '';

        if (in_array($c, self::LISTING_CATEGORIES, true)) {
            return $c;
        }

        return match ($c) {
            'day trip' => 'day-trip',
            'multi-day safari', 'multi-day' => 'safari',
            default => 'day-trip',
        };
    }

    /** Title-case a content-map key for display. */
    private static function titleFromKey(string $key): string
    {
        return ucwords(str_replace(['-', '_'], ' ', $key));
    }

    /** Build a "N Days / N-1 Nights" duration string (or "1 Day"). */
    private static function durationFromDays(int $days): string
    {
        return $days > 1 ? $days.' Days / '.($days - 1).' Nights' : '1 Day';
    }

    /** Filter a list of strings, returning null when every entry is blank. */
    private static function listOrNull($arr): ?array
    {
        if (! is_array($arr)) {
            return null;
        }
        $out = array_values(array_filter($arr, fn ($i) => trim((string) $i) !== ''));

        return $out ?: null;
    }

    /** Filter an array of keyed rows, dropping fully-blank rows; null when none remain. */
    private static function rowsOrNull($arr): ?array
    {
        if (! is_array($arr)) {
            return null;
        }
        $out = [];
        foreach ($arr as $row) {
            if (! is_array($row)) {
                continue;
            }
            $vals = array_map(fn ($v) => trim((string) ($v ?? '')), $row);
            if (implode('', $vals) !== '') {
                $out[] = $row;
            }
        }

        return $out ?: null;
    }

    /**
     * Pair orphaned quick-fact rows (label in one row, value in another) into
     * complete {label, value} pairs, dropping anything still incomplete.
     */
    public static function normalizeQuickFactRows($arr): array
    {
        $out = [];
        $pending = null;
        foreach (is_array($arr) ? $arr : [] as $row) {
            if (! is_array($row)) {
                continue;
            }
            $label = trim((string) ($row['label'] ?? ''));
            $value = trim((string) ($row['value'] ?? ''));

            if ($label !== '' && $value !== '') {
                $out[] = ['label' => $label, 'value' => $value];
                $pending = null;
            } elseif ($label !== '') {
                $pending = $label;
            } elseif ($value !== '') {
                if ($pending !== null) {
                    $out[] = ['label' => $pending, 'value' => $value];
                    $pending = null;
                }
            }
        }

        return $out;
    }

    /**
     * Pair orphaned highlight rows (icon in one row, text in another) into
     * complete {icon, text} rows and default a generic icon when only text exists.
     */
    public static function normalizeHighlightRows($arr): array
    {
        $out = [];
        $pending = null;
        foreach (is_array($arr) ? $arr : [] as $row) {
            if (! is_array($row)) {
                continue;
            }
            $icon = trim((string) ($row['icon'] ?? ''));
            $text = trim((string) ($row['text'] ?? ''));

            if ($text === '') {
                if ($icon !== '' && $pending === null) {
                    $pending = $icon;
                }
                continue;
            }

            if ($pending !== null) {
                $icon = $pending;
                $pending = null;
            }
            $out[] = ['icon' => $icon !== '' ? $icon : 'fa-circle-check', 'text' => $text];
        }

        return $out;
    }

    /**
     * Merge fragment itinerary rows (title/desc/meals/activities/accommodation
     * entered on their own rows) into their day row, filling empty fields only.
     * Days split on a row that carries a label. Fully-empty fragments are dropped.
     */
    public static function normalizeItineraryRows($arr): array
    {
        $days = [];
        $cur = null;

        foreach (is_array($arr) ? $arr : [] as $row) {
            if (! is_array($row)) {
                continue;
            }

            $label = trim((string) ($row['label'] ?? ''));
            $title = trim((string) ($row['title'] ?? ''));
            $desc = trim((string) ($row['desc'] ?? ''));
            $act = trim((string) ($row['activities'] ?? ''));
            $meals = trim((string) ($row['meals'] ?? ''));
            $acc = trim((string) ($row['accommodation'] ?? ''));

            if ($label.$title.$desc.$act.$meals.$acc === '') {
                continue;
            }

            if ($label !== '' || $cur === null) {
                if ($cur !== null) {
                    $days[] = $cur;
                }
                $cur = [
                    'label' => $label,
                    'title' => $title,
                    'desc' => $desc,
                    'activities' => $act,
                    'meals' => $meals,
                    'accommodation' => $acc,
                ];
                continue;
            }

            foreach (['title', 'desc', 'activities', 'meals', 'accommodation'] as $field) {
                $value = trim((string) ($row[$field] ?? ''));
                if ($value !== '' && trim((string) ($cur[$field] ?? '')) === '') {
                    $cur[$field] = $value;
                }
            }
        }

        if ($cur !== null) {
            $days[] = $cur;
        }

        return array_values(array_filter($days, fn ($d) => trim((string) ($d['label'] ?? '')) !== '' || trim((string) ($d['title'] ?? '')) !== '' || trim((string) ($d['desc'] ?? '')) !== ''));
    }

    /** Convert [{label, value}] quick-fact rows to the assoc shape the front-end expects. */
    private static function quickFactsOrNull($arr): ?array
    {
        $out = [];
        foreach (is_array($arr) ? $arr : [] as $row) {
            $label = trim((string) ($row['label'] ?? ''));
            $value = trim((string) ($row['value'] ?? ''));
            if ($label === '' || $value === '') {
                continue;
            }
            $out[$label] = $value;
        }

        return $out ?: null;
    }

    /** Resolve gallery entries (Cloudinary keys or raw URLs). */
    private static function resolveGallery($arr): array
    {
        $out = [];
        foreach (is_array($arr) ? $arr : [] as $g) {
            $g = trim((string) $g);
            if ($g === '') {
                continue;
            }
            $out[] = isset(self::F[$g]) ? self::cld(self::F[$g], 700) : $g;
        }

        return $out;
    }

    /** The synthetic "custom safari" tour entry. */
    private static function syntheticCustomSafari(): array
    {
        return [
            'id' => 'custom-safari',
            'title' => 'Custom Tanzania Safari',
            'slug' => 'custom-safari',
            'category' => 'custom',
            'location' => 'Tanzania — Your Choice',
            'duration' => 'Flexible',
            'durationDays' => 0,
            'price' => 0,
            'image' => self::cld(self::F['customSafari'], 900),
            'rating' => '5.0',
            'popularity' => 75,
            'db' => null,
            'overview' => 'Design a Tanzania journey around your time, interests and travel style. Whether you want a family safari, honeymoon escape, photography expedition or a mix of safari and beach — we\'ll build it for you.',
            'quickFacts' => ['Duration' => 'Flexible', 'Location' => 'Tanzania — Your Choice', 'Activity Level' => 'Your Choice', 'Group Type' => 'Private', 'Best Time' => 'Any', 'Start Point' => 'Your Choice'],
            'highlights' => [['icon' => 'fa-pencil-ruler', 'text' => 'Tailor-Made'], ['icon' => 'fa-user-tie', 'text' => 'Private Guide'], ['icon' => 'fa-calendar-alt', 'text' => 'Your Dates'], ['icon' => 'fa-wallet', 'text' => 'Your Budget'], ['icon' => 'fa-map', 'text' => 'Your Route'], ['icon' => 'fa-heart', 'text' => 'Your Interests']],
            'itinerary' => [
                ['label' => 'STEP 01', 'title' => 'Tell Us Your Dream', 'desc' => 'Share your travel dates, interests, budget and group size.', 'activities' => 'Consultation', 'meals' => '—', 'accommodation' => '—'],
                ['label' => 'STEP 02', 'title' => 'We Design', 'desc' => 'Our safari experts craft a custom itinerary tailored to you.', 'activities' => 'Itinerary design', 'meals' => '—', 'accommodation' => '—'],
                ['label' => 'STEP 03', 'title' => 'You Review', 'desc' => 'We refine the itinerary together until it\'s perfect.', 'activities' => 'Revision', 'meals' => '—', 'accommodation' => '—'],
                ['label' => 'STEP 04', 'title' => 'Confirm & Travel', 'desc' => 'Confirm your booking and enjoy your unique Tanzania journey.', 'activities' => 'Booking', 'meals' => '—', 'accommodation' => '—'],
            ],
            'included' => ['Personal safari consultant', 'Custom itinerary design', 'Private guide and 4x4 vehicle', 'Accommodation booking', 'Park fees (as per itinerary)', 'Meals (as per itinerary)'],
            'excluded' => ['International flights', 'Visa', 'Insurance', 'Tips', 'Personal expenses', 'Optional activities'],
            'faqs' => [
                ['q' => 'How much does a custom safari cost?', 'a' => 'Pricing depends on duration, accommodation level, group size and season. Contact us for a personalised quote.'],
                ['q' => 'How far in advance should I book?', 'a' => 'We recommend 3–6 months in advance, especially for peak season (June–October).'],
                ['q' => 'Can you accommodate dietary requirements?', 'a' => 'Yes, please let us know at the time of booking.'],
                ['q' => 'Can you combine safari and beach?', 'a' => 'Yes — a popular combination is a northern circuit safari followed by Zanzibar.'],
                ['q' => 'Do you arrange flights?', 'a' => 'We can advise on flights but international flights are booked separately.'],
            ],
            'gallery' => [self::cld(self::F['safariMikumi'], 700), self::cld(self::F['safariSerengeti'], 700), self::cld(self::F['zanzibarBeach'], 700)],
            'reviews' => [['author' => 'The Harris Family', 'country' => 'Canada', 'text' => 'They designed the perfect family safari for us. Every detail was considered.']],
        ];
    }

    /**
     * Build the window.TDTS.GALLERY payload from the DB gallery (fallback = static set).
     *
     * @param  Collection|iterable  $galleryRows
     */
    public static function buildGallery($galleryRows): array
    {
        $map = ['wildlife' => 'wildlife', 'landscape' => 'landscapes', 'landscapes' => 'landscapes', 'people' => 'safaris', 'tours' => 'safaris', 'culture' => 'culture'];

        $out = [];
        foreach ($galleryRows as $g) {
            $src = is_object($g) ? ($g->url ?? '') : ($g['url'] ?? '');
            if (empty($src)) {
                continue;
            }
            $cat = is_object($g) ? ($g->category ?? '') : ($g['category'] ?? '');
            $caption = is_object($g) ? ($g->caption ?? '') : ($g['caption'] ?? '');
            $out[] = ['src' => $src, 'cat' => $map[mb_strtolower((string) $cat)] ?? 'safaris', 'alt' => $caption ?: 'Tanzania safari photo'];
        }

        if ($out) {
            return $out;
        }

        // Static fallback so the gallery is never empty
        $static = [
            ['f' => 'safariSerengeti', 'cat' => 'wildlife', 'alt' => 'Lion portrait in the golden savanna'],
            ['f' => 'galleryWildlife1', 'cat' => 'wildlife', 'alt' => 'Lion resting in Serengeti'],
            ['f' => 'galleryWildlife2', 'cat' => 'wildlife', 'alt' => 'Elephant family at sunset'],
            ['f' => 'galleryLandscape1', 'cat' => 'landscapes', 'alt' => 'Serengeti dawn'],
            ['f' => 'galleryLandscape2', 'cat' => 'landscapes', 'alt' => 'Ngorongoro aerial view'],
            ['f' => 'tourMateruni', 'cat' => 'landscapes', 'alt' => 'Materuni waterfall'],
            ['f' => 'tourChemka', 'cat' => 'landscapes', 'alt' => 'Chemka hot springs'],
            ['f' => 'galleryPeople1', 'cat' => 'safaris', 'alt' => 'Safari excitement on a game drive'],
            ['f' => 'aboutHero', 'cat' => 'safaris', 'alt' => 'Campfire evening under the stars'],
            ['f' => 'tourArusha', 'cat' => 'safaris', 'alt' => 'Walking safari in Arusha'],
            ['f' => 'safariNgorongoro', 'cat' => 'safaris', 'alt' => 'Ngorongoro Crater game drive'],
            ['f' => 'safariKilimanjaro', 'cat' => 'kilimanjaro', 'alt' => 'Mount Kilimanjaro snow cap'],
            ['f' => 'tourKiliDay', 'cat' => 'kilimanjaro', 'alt' => 'Kilimanjaro rainforest trek'],
            ['f' => 'galleryCulture1', 'cat' => 'culture', 'alt' => 'Maasai village'],
            ['f' => 'tourMaasai', 'cat' => 'culture', 'alt' => 'Maasai warriors'],
            ['f' => 'zanzibarBeach', 'cat' => 'zanzibar', 'alt' => 'Zanzibar beach escape'],
        ];

        return array_map(function ($s) {
            return ['src' => self::cld(self::F[$s['f']], 700), 'cat' => $s['cat'], 'alt' => $s['alt']];
        }, $static);
    }

    /**
     * Build the window.TDTS.REVIEWS payload from published DB reviews (fallback = static set).
     *
     * @param  Collection|iterable  $reviewRows
     */
    public static function buildReviews($reviewRows): array
    {
        $out = [];
        foreach ($reviewRows as $r) {
            $name = is_object($r) ? ($r->name ?? '') : ($r['name'] ?? '');
            $tour = is_object($r) ? ($r->tour ?? '') : ($r['tour'] ?? '');
            $rating = (int) (is_object($r) ? ($r->rating ?? 5) : ($r['rating'] ?? 5));
            $text = is_object($r) ? ($r->text ?? '') : ($r['text'] ?? '');
            if (! $name || ! $text) {
                continue;
            }
            $out[] = ['stars' => max(1, min(5, $rating)), 'quote' => $text, 'author' => $name, 'meta' => $tour ? ucwords($tour).' Tour' : 'Tanzania Tour'];
        }

        if ($out) {
            return $out;
        }

        return [
            ['stars' => 5, 'quote' => 'An incredible day at Materuni. Our guide was knowledgeable, the coffee experience was authentic, and the waterfall was stunning.', 'author' => 'Sarah M.', 'meta' => 'United Kingdom • Materuni Waterfall Tour'],
            ['stars' => 5, 'quote' => 'We did the 3-day Tarangire and Ngorongoro safari. Everything was well organised, the vehicle was comfortable and we saw so much wildlife.', 'author' => 'Mark & Julia T.', 'meta' => 'Germany • 3-Day Safari'],
            ['stars' => 5, 'quote' => 'Perfect day trip to Chemka Hot Springs. Swimming in the warm water was a highlight of our trip. Highly recommend.', 'author' => 'Elena R.', 'meta' => 'Italy • Chemka Hot Springs'],
            ['stars' => 5, 'quote' => 'Our Kilimanjaro day hike was perfectly paced. Reaching Mandara Hut in the rainforest was a great taste of the mountain.', 'author' => 'David K.', 'meta' => 'USA • Kilimanjaro Day Hike'],
        ];
    }
}
