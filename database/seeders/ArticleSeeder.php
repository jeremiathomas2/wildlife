<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Support\SafariContent;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $img = fn (string $key) => SafariContent::cld(SafariContent::F[$key], 1400);

        $articles = [
            [
                'title' => 'The Best Time to Visit Tanzania for a Safari',
                'category' => 'Planning',
                'author' => 'Petro Mihambo',
                'read_time' => '6 min read',
                'cover_image' => $img('pxClark'),
                'featured' => true,
                'published_at' => '2026-01-12',
                'excerpt' => 'Dry season or green season? Understand Tanzania\'s climate, the Great Migration timing and the best months for each park before you book.',
                'meta_title' => 'Best Time to Visit Tanzania for a Safari - Tanzania Daily Tours & Safari',
                'meta_description' => 'A month-by-month guide to the best time to visit Tanzania — dry season, green season, migration timing and wildlife highlights by park.',
                'body' => <<<'HTML'
<p class="lead">Tanzania is a year-round destination, but what you see changes dramatically with the seasons. Understanding the rhythm of the dry and green seasons — and the Great Migration — is the single best way to plan a safari that matches your expectations.</p>
<h2>Dry season: June to October</h2>
<p>This is the classic safari window. Grass is short, vegetation thins out and wildlife congregates around rivers and waterholes, making animals far easier to spot. Daytime temperatures are pleasant and there is very little rain.</p>
<ul>
  <li><strong>June–July:</strong> Excellent general game viewing across the Serengeti and Ngorongoro.</li>
  <li><strong>August–September:</strong> Peak season — book lodges early as demand is highest.</li>
  <li><strong>October:</strong> Still superb, with fewer crowds than the peak months.</li>
</ul>
<h2>Green season: November to May</h2>
<p>The green season brings lush landscapes, dramatic skies, newborn wildlife and far fewer visitors. Prices drop, and photographers love the rich light and vibrant scenery.</p>
<p>The short rains typically fall in November and December, followed by a dry spell in January and February — a wonderful window for the southern Serengeti calving season. The long rains arrive from March to May.</p>
<h2>The Great Migration</h2>
<p>The wildebeest migration is a moving spectacle that never sits still. Broadly, the herds are in the southern Serengeti for calving between January and March, move north through the western corridor by mid-year, and cross the Mara River between July and October.</p>
<h2>Ready to plan?</h2>
<p>Tell us when you want to travel and what you would love to see, and our local experts will build an itinerary around the very best of the season.</p>
HTML,
            ],
            [
                'title' => 'What to Pack for a Tanzania Safari',
                'category' => 'Tips',
                'author' => 'Safari Team',
                'read_time' => '5 min read',
                'cover_image' => $img('tourArusha'),
                'featured' => false,
                'published_at' => '2026-01-08',
                'excerpt' => 'Neutral layers, binoculars, a good camera and the small essentials that make a big difference on game drives in the bush.',
                'meta_title' => 'Tanzania Safari Packing List - What to Pack',
                'meta_description' => 'The complete Tanzania safari packing list — clothing, gear, health essentials and what to leave at home.',
                'body' => <<<'HTML'
<p class="lead">Packing well for a safari is simple once you know the essentials: neutral layers, protection from the sun and dust, and a little patience. Here is our field-tested list.</p>
<h2>Clothing</h2>
<ul>
  <li>Neutral colours — khaki, beige, olive and light browns blend into the bush.</li>
  <li>A warm fleece or light jacket: mornings and evenings can be surprisingly cool.</li>
  <li>Comfortable, broken-in walking shoes and a wide-brim hat.</li>
  <li>Avoid bright whites and camouflage patterns.</li>
</ul>
<h2>Gear</h2>
<ul>
  <li>Binoculars — they transform the experience more than almost anything else.</li>
  <li>A camera with a decent zoom, plus spare batteries and memory cards.</li>
  <li>A power bank and a universal adapter.</li>
</ul>
<h2>Health &amp; comfort</h2>
<p>Sunscreen, insect repellent, a refillable water bottle, any personal medication and a small first-aid kit. If your itinerary includes areas with malaria risk, speak to your doctor about prophylaxis well before you travel.</p>
<h2>Leave at home</h2>
<p>Hard suitcases are awkward in safari vehicles — soft duffel bags are far easier to pack. Leave drones, bright clothing and anything you would hate to get dusty.</p>
HTML,
            ],
            [
                'title' => 'The Great Migration: A Month-by-Month Guide',
                'category' => 'Wildlife',
                'author' => 'Petro Mihambo',
                'read_time' => '7 min read',
                'cover_image' => $img('pxKamoga'),
                'featured' => false,
                'published_at' => '2026-01-04',
                'excerpt' => 'Follow a million hooves across the Serengeti. Here is where the herds are — and what you can expect to witness — each month of the year.',
                'meta_title' => 'Great Migration Month-by-Month Guide - Tanzania',
                'meta_description' => 'Where to see the Great Migration in Tanzania each month, from the southern Serengeti calving grounds to the Mara River crossings.',
                'body' => <<<'HTML'
<p class="lead">The Great Migration is less a single event than a year-long journey, and no two years are identical. Knowing the general pattern helps you choose the right park at the right time.</p>
<h2>January to March — calving season</h2>
<p>The herds gather on the short-grass plains of the southern Serengeti and the Ngorongoro Conservation Area. This is calving season: hundreds of thousands of wildebeest are born, drawing predators and dramatic wildlife encounters.</p>
<h2>April to June — the long march north</h2>
<p>As the rains fade, the herds move west and north through the Serengeti's western corridor, tracked by lions, cheetahs and hyenas. The park is quieter and greener.</p>
<h2>July to October — the Mara River crossings</h2>
<p>This is the spectacle most travellers picture: vast columns of wildebeest plunging into the Mara River on the northern Serengeti frontier, watched by crocodiles and big cats. Timing is unpredictable, so allow several days in the north.</p>
<h2>November to December — the return south</h2>
<p>The herds move back south as the short rains arrive, scattering across the plains and beginning the cycle again.</p>
HTML,
            ],
            [
                'title' => 'Climbing Mount Kilimanjaro: Routes Compared',
                'category' => 'Adventure',
                'author' => 'Safari Team',
                'read_time' => '8 min read',
                'cover_image' => $img('safariKilimanjaro'),
                'featured' => false,
                'published_at' => '2025-12-15',
                'excerpt' => 'Machame, Marangu, Lemosho or Rongai? Compare the main Kilimanjaro routes by scenery, difficulty and summit success rate.',
                'meta_title' => 'Kilimanjaro Routes Compared - Machame vs Marangu',
                'meta_description' => 'Compare the main Mount Kilimanjaro routes — Machame, Marangu, Lemosho and Rongai — by difficulty, scenery and acclimatisation.',
                'body' => <<<'HTML'
<p class="lead">More than 30,000 climbers set out for Kilimanjaro's summit each year. Choosing the right route is the most important decision you will make — it shapes your scenery, your comfort and your chances of reaching Uhuru Peak.</p>
<h2>Machame — the Whiskey Route</h2>
<p>Steeper and more scenic, Machame is the most popular camping route. It offers excellent acclimatisation and a high summit success rate, with the option of the "Whiskey" profile that climbs high and sleeps low.</p>
<h2>Marangu — the Coca-Cola Route</h2>
<p>The only route with hut accommodation, Marangu is the classic and most comfortable option. Its steady ascent makes acclimatisation trickier, so success rates are lower than the camping routes.</p>
<h2>Lemosho — the scenic favourite</h2>
<p>Lemosho approaches from the west through pristine rainforest, with long, well-paced days that give climbers the best possible chance to adapt to the altitude.</p>
<h2>Rongai — the northern approach</h2>
<p>Quieter and drier, Rongai suits climbers visiting during the rainy season and offers a wonderfully secluded experience, though the descent is steeper.</p>
<h2>Pole, pole</h2>
<p>Whichever route you choose, remember the golden rule: <em>pole, pole</em> — slowly, slowly. Your guide sets the pace, and following it faithfully is the surest path to the roof of Africa.</p>
HTML,
            ],
        ];

        foreach ($articles as $a) {
            $slug = \Illuminate\Support\Str::slug($a['title']);
            Article::updateOrCreate(
                ['slug' => $slug],
                array_merge($a, ['slug' => $slug, 'status' => 'published'])
            );
        }
    }
}
