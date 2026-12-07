<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\Post;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

/**
 * General FAQs, dummy (PLACEHOLDER-badged) testimonials and starter travel guides. Draft copy: review before launch.
 * Travel facts are general; anything about what WE offer is marked [CONFIRM: ...]. Safe to run again.
 */
class ContentSeeder extends Seeder
{
    public function run(): void
    {
        if (! Faq::whereNull('package_id')->whereNull('tour_type_id')->whereNull('destination_id')->whereNull('travel_style_id')->exists()) {
            $faqs = [
                ['How does the quote process work?', 'Answer a few quick questions or fill in the enquiry form. We review your dates, group size and preferences and send you a tailored quote. There is no obligation to book.'],
                ['What is the difference between self drive, chauffeur driven and coach tours?', 'On a self drive you drive yourself between pre-arranged stays. With a chauffeur a private driver takes you. A coach tour is a guided itinerary with other travelers.'],
                ['Can I combine more than one region?', 'Yes. Tell us which of Edinburgh, the Isle of Skye, Loch Ness, Glen Coe and St Andrews interest you and we will quote a route that links them. [CONFIRM: combination options and minimum stays]'],
                ['Are flights included?', 'Flights are not included in the sample packages. Tell us if you have already booked flights and we will plan around your arrival and departure. [CONFIRM: flight policy]'],
                ['What does a quote cost?', 'Quotes are free. [CONFIRM: deposit, payment and cancellation terms]'],
                ['Can I get a second quote from a partner?', 'If you tick that option on the form we may share your request with a partner so you can compare. [CONFIRM: partner arrangement]'],
            ];
            foreach ($faqs as $i => [$q, $a]) {
                Faq::create(['question' => $q, 'answer' => $a, 'sort' => $i]);
            }
        }

        // Google reviews shown on goswisstours.com (copied 2026-11-30, the company's own Google Business Profile reviews).
        if (! Testimonial::exists()) {
            $reviews = [
                ['Bruce Larking', 'The trip " Isles and Glens" was fantastic. From landing in Scotland all through the voyage was seamless. Our tour guide was Matt, in our opinion the best there is in Scotland. He was always feeding us information and historic facts about Scotland. A man who truly cares about the people he guides and a man who knows and loves Scotland. Book this trip through Go Swiss Tours, you will not regret it and have an unforgettable journey.'],
                ['Joanna Baker', 'Exceptional service from start to finish! Kate at Go Swiss Tours crafted a flawless itinerary for our upcoming trip to Scotland. She even redid the entire itinerary in reverse order so we would be home for our grandson’s birthday! Highly recommend Go Swiss Tours to anyone planning a bucket-list vacation!'],
                ['Hannele Kormano', 'We wanted to go on a big tour of Scotland, and boy did Brian deliver! He kept to our budget and we still had a ton of places to go: starting in Glasgow, hiking up to the isle of Skye, a stay in a cottage for Christmas, and swinging back down to Edinburgh. It was my first time in Scotland and it was an absolute blast!'],
            ];
            foreach ($reviews as $i => [$name, $quote]) {
                Testimonial::create(['name' => $name, 'quote' => $quote, 'source' => 'Google review', 'is_placeholder' => false, 'is_active' => true, 'sort' => $i + 1]);
            }
        }

        foreach ($this->posts() as $n => $p) {
            Post::firstOrCreate(['slug' => $p['slug']], [
                'title' => $p['title'], 'excerpt' => $p['excerpt'], 'body' => $p['body'], 'category' => $p['category'],
                'image' => ImageSeeder::path($p['stem']), 'is_published' => true, 'published_at' => now()->subDays($n + 1),
                'seo_title' => $p['title'], 'meta_description' => $p['excerpt'],
            ]);
        }
    }

    private function posts(): array
    {
        $ask = '<p>Tell us your dates and how you like to travel, and we will shape a route that fits you.</p>';

        return [
            ['slug' => 'driving-in-scotland-first-timers-guide', 'stem' => 'type-self-drive', 'category' => 'Self Drive',
                'title' => 'Driving in Scotland: a first-timer\'s guide',
                'excerpt' => 'Driving on the left, single-track roads and realistic driving times: what US travelers should know before a Scottish road trip.',
                'body' => '<p>A self drive is one of the best ways to see Scotland. You can stop for every view, linger in the villages you like and set off early to beat the crowds. A few things are different from driving at home, so here is what to expect.</p>'
                    .'<h2>Driving on the left</h2><p>The UK drives on the left, and most rental cars are manual unless you ask for an automatic. The first hour feels strange, then it becomes natural. Take extra care at roundabouts, where traffic comes from the right and you go clockwise.</p>'
                    .'<h2>Single-track roads</h2><p>Many Highland and island roads, especially on Skye and in the far north-west, are single track with passing places. Pull into a passing place on your left to let oncoming cars by, or wait opposite one on your right. Locals will wave, and it is polite to wave back.</p>'
                    .'<h2>Distances and timings</h2><p>Distances look short on the map but take longer than you expect, because the roads wind through glens and along lochs. Plan fewer miles a day than you would at home and leave time for stops. In remote areas, fill up with fuel when you can.</p>'
                    .$ask],
            ['slug' => 'isle-of-skye-in-four-days', 'stem' => 'dest-skye', 'category' => 'Self Drive',
                'title' => 'The Isle of Skye in four days',
                'excerpt' => 'The Storr, the Quiraing, the Fairy Pools and Neist Point: how to spend four unhurried days on Scotland\'s most famous island.',
                'body' => '<p>Skye is the largest island of the Inner Hebrides and one of the most dramatic places in Scotland. Four days lets you see the best of it without rushing between viewpoints.</p>'
                    .'<h2>Day one: arrive via Eilean Donan</h2><p>Most visitors arrive over the Skye Bridge, passing Eilean Donan Castle on the way. Settle into Portree, the island\'s main town, and walk around its colorful harbour.</p>'
                    .'<h2>Day two: Trotternish</h2><p>Loop around the northern peninsula: the walk up to the Old Man of Storr, the waterfall at Kilt Rock and the strange landscape of the Quiraing. Start early, because the car parks fill up in summer.</p>'
                    .'<h2>Day three: the Cuillin</h2><p>Walk to the Fairy Pools in Glen Brittle, below the jagged Black Cuillin, and visit the Talisker distillery at Carbost.</p>'
                    .'<h2>Day four: the west</h2><p>Visit Dunvegan Castle, seat of the Clan MacLeod, then drive out to Neist Point for the lighthouse and the sunset.</p>'
                    .$ask],
            ['slug' => 'self-drive-or-chauffeur-in-scotland', 'stem' => 'type-chauffeur', 'category' => 'Chauffeur Driven',
                'title' => 'Self drive or chauffeur in Scotland?',
                'excerpt' => 'Freedom at the wheel or a private driver who knows the roads: how to choose the way of traveling that suits you.',
                'body' => '<p>Both are great ways to see Scotland, and the right choice depends on how you like to travel.</p>'
                    .'<h2>Choose a self drive if</h2><ul><li>You enjoy driving and are happy on the left side of the road.</li><li>You want complete freedom to stop, detour and change plans.</li><li>You are traveling on a tighter budget.</li></ul>'
                    .'<h2>Choose a chauffeur if</h2><ul><li>You would rather watch the glens and lochs than the single-track road.</li><li>You plan to visit distilleries and want to enjoy the tastings.</li><li>You want door-to-door ease, from the airport to every hotel.</li></ul>'
                    .'<h2>Or mix the two</h2><p>Some travelers take a driver for the Highlands and islands and then explore Edinburgh on foot, or drive themselves and add a private driver for a whisky day.</p>'
                    .$ask],
            ['slug' => 'speyside-whisky-trail-first-taste', 'stem' => 'hl-distillery', 'category' => 'Chauffeur Driven',
                'title' => 'A first taste of Scotch: visiting Speyside',
                'excerpt' => 'Copper stills, cask warehouses and tastings in the Spey valley: how to plan a whisky day, and why a driver helps.',
                'body' => '<p>Speyside, in the north-east Highlands, has the greatest concentration of malt whisky distilleries in Scotland. Even if you are new to whisky, a distillery tour is a fascinating look at how barley, water and time become Scotch.</p>'
                    .'<h2>What a tour shows you</h2><p>Most tours follow the process from malted barley to mash tuns, washbacks and the copper stills, then on to the warehouses where the spirit matures in oak casks. They usually end with a tasting.</p>'
                    .'<h2>Planning your day</h2><p>Two or three distilleries in a day is plenty. Many tours need booking ahead, especially in summer, and some distilleries are closed on certain days or in winter.</p>'
                    .'<h2>Leave the car behind</h2><p>Scotland\'s drink-drive limit is lower than in most of the US, so even a small tasting can put a driver over it. With a private driver, everyone in your group can enjoy the tastings.</p>'
                    .$ask],
            ['slug' => 'edinburgh-in-two-days', 'stem' => 'dest-edinburgh', 'category' => 'Coach Tours',
                'title' => 'Edinburgh in two days',
                'excerpt' => 'The castle, the Royal Mile, the New Town and the views from Calton Hill: a two-day plan for Scotland\'s capital.',
                'body' => '<p>Edinburgh is a city for walking. Its Old Town and New Town are a UNESCO World Heritage Site, and most of the sights are within an easy stroll of each other.</p>'
                    .'<h2>Day one: the Old Town</h2><p>Start at Edinburgh Castle on its volcanic rock, then walk down the Royal Mile past St Giles\' Cathedral and the narrow closes to the Palace of Holyroodhouse. If you have energy left, climb Arthur\'s Seat in Holyrood Park.</p>'
                    .'<h2>Day two: the New Town</h2><p>Explore the Georgian streets and gardens of the New Town, walk along the Water of Leith to Dean Village, and finish with sunset on Calton Hill.</p>'
                    .'<h2>When to go</h2><p>August is festival month, with the Fringe filling the city, so book well ahead. Spring and autumn are quieter, and New Year\'s Eve brings the Hogmanay celebrations.</p>'
                    .$ask],
            ['slug' => 'glen-coe-glenfinnan-and-the-west-highlands', 'stem' => 'hl-glenfinnan-viaduct', 'category' => 'Coach Tours',
                'title' => 'Glen Coe, Glenfinnan and the West Highlands',
                'excerpt' => 'Mountains, sea lochs and the famous viaduct: why the road from Glasgow to Fort William is one of the great journeys in Scotland.',
                'body' => '<p>The road north from Glasgow follows Loch Lomond, crosses the wide emptiness of Rannoch Moor and drops into Glen Coe, one of the most dramatic glens in Scotland.</p>'
                    .'<h2>Glen Coe</h2><p>The Three Sisters and Buachaille Etive Mòr tower over the road. Short walks such as the trails around Glencoe Lochan suit every fitness level, and the glen\'s history, including the massacre of 1692, is told at the visitor centre.</p>'
                    .'<h2>Fort William and Ben Nevis</h2><p>Fort William sits below Ben Nevis, the highest mountain in the UK at 1,345 m. The view from the shore of Loch Linnhe is the easiest way to see it.</p>'
                    .'<h2>Glenfinnan</h2><p>West of Fort William, the 21-arch Glenfinnan Viaduct curves above the glen. In the summer season a steam train crosses it on the line to Mallaig, and the monument at the head of Loch Shiel marks the start of the 1745 Jacobite Rising.</p>'
                    .$ask],
            ['slug' => 'best-time-to-visit-scotland', 'stem' => 'banner-highlands', 'category' => 'Self Drive',
                'title' => 'When is the best time to visit Scotland?',
                'excerpt' => 'Long summer days, autumn colors or quiet winter lochs: what each season brings, and how to plan around the weather.',
                'body' => '<p>There is no bad time to visit Scotland, but each season is different. The weather changes quickly in every month, so pack layers and a waterproof whatever time of year you travel.</p>'
                    .'<h2>Spring (April to May)</h2><p>Lambs in the fields, fewer visitors and often some of the driest weather of the year. A great time for a self drive.</p>'
                    .'<h2>Summer (June to August)</h2><p>The longest days, with light late into the evening in the north. It is the busiest season, so book early. In the Highlands, small biting insects called midges are common in calm, damp weather, so bring repellent.</p>'
                    .'<h2>Autumn (September to October)</h2><p>Golden bracken, red deer in the glens and quieter roads. September is a favorite for many travelers.</p>'
                    .'<h2>Winter (November to March)</h2><p>Short days and snow on the mountains, but cozy hotels, Christmas markets and Hogmanay in Edinburgh. Some attractions and island services run reduced hours.</p>'
                    .$ask],
        ];
    }
}
