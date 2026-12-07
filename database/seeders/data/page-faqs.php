<?php

/*
 * Starter FAQs for each destination and travel style page, keyed by slug. Seeded by PageFaqSeeder (only for pages that
 * have no FAQs of their own yet). Travel facts are general and well established; anything about what WE offer or
 * include is marked [CONFIRM: ...] and listed in docs/reference/CONTENT_TO_CONFIRM.md. Edit in Admin > FAQs.
 */

return [
    'destinations' => [
        'edinburgh' => [
            ['How many days do we need in Edinburgh?', 'Two full days cover the castle, the Royal Mile, the New Town and a walk up Calton Hill or Arthur\'s Seat. A third day lets you add a trip to Stirling Castle, the Kelpies or Rosslyn Chapel.'],
            ['Is Edinburgh easy to explore on foot?', 'Yes. The Old Town and New Town sit side by side and most sights are within walking distance, though the Old Town is hilly and has many steps and cobbles. Comfortable shoes help.'],
            ['When is the Edinburgh festival?', 'The Edinburgh Festival Fringe and the other summer festivals fill the city in August, when hotels book up early and prices rise. Spring and autumn are quieter, and New Year brings the Hogmanay celebrations.'],
            ['Can we see Stirling Castle from Edinburgh?', 'Yes. Stirling is about an hour away by road or train, and the Kelpies at Falkirk are on the way. It makes an easy day trip. [CONFIRM: whether day trips and entrance tickets are included]'],
            ['Do we need a car in Edinburgh?', 'No. Parking in the center is limited and expensive, so we usually plan your car pick-up for the day you leave the city.'],
        ],
        'isle-of-skye' => [
            ['How do we get to the Isle of Skye?', 'Most visitors drive over the Skye Bridge from Kyle of Lochalsh, passing Eilean Donan Castle on the way. In summer you can also take the ferry from Mallaig to Armadale. [CONFIRM: whether ferry tickets are included]'],
            ['How many nights should we spend on Skye?', 'Three or four nights let you see the Trotternish peninsula, the Fairy Pools and the west of the island without rushing. The roads are slow, so we do not recommend Skye as a day trip.'],
            ['Are the roads on Skye difficult?', 'Many are single track with passing places, and the main sights get busy in summer. Allow more time than the distance suggests, and start early. A private driver is a good option if you would rather not drive them.'],
            ['When is the best time to visit Skye?', 'May, June and September often have the best balance of weather and visitors. July and August are busiest, and accommodation on the island books up months ahead.'],
            ['Do we need to book accommodation early?', 'Yes. Skye has limited accommodation, and the best places fill early for the summer. [CONFIRM: booking lead times we recommend]'],
        ],
        'loch-ness' => [
            ['How big is Loch Ness?', 'It is about 23 miles long and very deep, and it holds more fresh water than all the lakes in England and Wales together. The best-known viewpoint is Urquhart Castle on its northern shore.'],
            ['Can we take a boat trip on Loch Ness?', 'Yes. Cruises run from several points on the loch, including Fort Augustus and near Urquhart Castle, mostly from spring to autumn. [CONFIRM: whether cruises are included]'],
            ['What is there to see near Inverness?', 'The Culloden battlefield, where the Jacobite Rising ended in 1746, the Bronze Age Clava Cairns, the Caledonian Canal and the whisky distilleries of Speyside are all within easy reach.'],
            ['How long should we stay around Loch Ness?', 'Two or three nights in or near Inverness give you time for the loch, Culloden and a day in Speyside or the Cairngorms.'],
            ['How do we get to Inverness?', 'Inverness has its own airport and is on the rail line from Edinburgh and Glasgow. By road it is around three and a half hours from Edinburgh. We plan the route from your arrival airport.'],
        ],
        'glencoe' => [
            ['Is Glen Coe suitable if we do not hike much?', 'Yes. The drive through the glen is spectacular in itself, and there are short, easy walks such as the trails around Glencoe Lochan. Keen walkers have many longer routes to choose from.'],
            ['Can we see Ben Nevis without climbing it?', 'Yes. Ben Nevis, the highest mountain in the UK at 1,345 m, is best seen from the shore of Loch Linnhe near Fort William. Climbing it is a long, full day and needs proper equipment and good weather.'],
            ['Can we ride the steam train over the Glenfinnan Viaduct?', 'A steam train runs between Fort William and Mallaig in the summer season and crosses the viaduct. Seats sell out early. You can also watch it cross from the viewpoint near the Glenfinnan Monument. [CONFIRM: whether train tickets can be included]'],
            ['How far is Glen Coe from Glasgow?', 'About two and a half hours by road along Loch Lomond and across Rannoch Moor, one of the most scenic drives in Scotland.'],
            ['What about midges?', 'Small biting insects called midges are common in the West Highlands in calm, damp weather from late spring to early autumn. Bring repellent and a head net for evening walks.'],
        ],
        'st-andrews' => [
            ['Can we play the Old Course?', 'The Old Course is a public course, but tee times are limited and in high demand. Even if you do not play, you can walk across the Swilcan Bridge on Sundays when the course is closed for play. [CONFIRM: whether tee times can be arranged]'],
            ['What is there to do besides golf?', 'The cathedral ruins and St Rule\'s Tower, the castle, the university quadrangles, the West Sands beach and the harbour villages of the East Neuk along the coast.'],
            ['How far is St Andrews from Edinburgh?', 'About an hour and a half by road over the Forth bridges, so it combines easily with a stay in Edinburgh.'],
            ['What is the East Neuk?', 'The string of fishing villages along the Fife coast south of St Andrews, including Crail, Anstruther, Pittenweem and St Monans, linked by the Fife Coastal Path.'],
            ['How many nights should we spend in St Andrews?', 'Two nights is enough for the town and the East Neuk; add a third if you want to play golf or visit Falkland Palace.'],
        ],
    ],

    'travel-styles' => [
        'slow' => [
            ['What is a slow trip?', 'Fewer bases and longer stays, usually three nights or more in each place. You unpack once, take day trips from there and leave time to wander, sit by a harbour or follow a local tip.'],
            ['How many places will we stay in?', 'It depends on your dates. As a guide, two or three bases suit a ten-day trip. Tell us how long you have and we will suggest the right number.'],
            ['Won\'t we see less of Scotland?', 'You will see fewer places, but you will get to know each one: evening walks after the day visitors leave, local pubs and the small villages nearby. Many travelers find they remember more.'],
            ['Which places suit a slow trip?', 'Skye, the harbour villages of the west coast and the East Neuk of Fife are all good bases, and Edinburgh rewards a longer stay.'],
            ['Is a slow trip more expensive?', 'Not necessarily. The price depends on your dates, hotels and how you travel. Ask for a free quote and we will show you the options.'],
        ],
        'scenic' => [
            ['Which parts of Scotland are most scenic?', 'Our favorites are Glen Coe, the Isle of Skye, the road to Eilean Donan, Loch Lomond and the Cairngorms, but almost every Highland glen has a view worth stopping for.'],
            ['When is the best season for the views?', 'Spring and early summer bring long, light evenings; September and October bring golden bracken and autumn colors. Winter can be beautiful in the mountains, but the days are short.'],
            ['Can we include scenic train or boat rides?', 'Yes. Good options are the West Highland Line, the summer steam train over the Glenfinnan Viaduct, a cruise on Loch Ness and the ferries to the islands. [CONFIRM: which tickets are included]'],
            ['Is self drive or a private driver better for a scenic trip?', 'Self drive lets you stop wherever you like. With a private driver everyone can watch the views, including the person who would otherwise be driving the single-track roads. We can plan either.'],
            ['Do we have to walk far to reach the viewpoints?', 'Many of the best viewpoints are a short, easy walk from the road. Tell us about your group\'s mobility and we will choose accordingly.'],
        ],
        'luxury' => [
            ['What makes a luxury trip different?', 'A private driver, hand-picked hotels and every detail arranged for you, so you can simply enjoy the trip. [CONFIRM: hotel standard and the services included]'],
            ['Can we stay in castle or country house hotels?', 'Scotland has a number of castle and country house hotels, and we can look for them along your route. Tell us if this matters to you. [CONFIRM: availability on the chosen route]'],
            ['Can you arrange private guides and experiences?', 'Tell us what you would enjoy, for example a private distillery tour or a guided walk in Edinburgh, and we will include it in your quote. [CONFIRM: which private guides and experiences can be booked]'],
            ['Are airport transfers included?', '[CONFIRM: whether airport transfers are included in luxury trips]'],
            ['How much does a luxury trip cost?', 'It depends on your dates, hotels and how long you travel. Ask for a free quote and we will plan it around your budget.'],
        ],
        'whisky-food' => [
            ['Which whisky regions can we visit?', 'Speyside, with the greatest concentration of malt distilleries in Scotland, is the classic choice. The islands, including Skye, Islay and Orkney, and the Highlands also have well-known distilleries.'],
            ['Are distillery tours included?', 'We can plan distillery visits along your route. [CONFIRM: whether tours and tastings are included or booked on request]'],
            ['Do we have to drive after a tasting?', 'Not if you choose a private driver. Scotland\'s drink-drive limit is lower than in most of the US, so even a small tasting can put a driver over the limit.'],
            ['What food should we try?', 'West coast seafood such as langoustines and scallops, smoked salmon, Aberdeen Angus beef, cranachan and, if you are curious, haggis with neeps and tatties.'],
            ['Can you cater for dietary needs?', 'Yes. Tell us about allergies or diets when you ask for a quote and we will pass them on to your hotels and suggest restaurants that suit you.'],
        ],
        'cultural-heritage' => [
            ['Which historic sites can we visit?', 'Our routes include Edinburgh Castle, Stirling Castle, the Culloden battlefield, Urquhart Castle, Falkland Palace and the cathedral ruins at St Andrews, among others. Tell us what interests you and we will plan around it.'],
            ['Can we trace our Scottish ancestry?', 'Many visitors with Scottish roots like to visit their clan lands. Tell us your family name and we can suggest places to include. [CONFIRM: whether genealogy research or guides can be arranged]'],
            ['Can we have a local guide?', 'Many castles and towns offer guided tours, and we can suggest the best ones for your route. [CONFIRM: whether guides are included or booked on request]'],
            ['Is a historic sites pass worth it?', 'If you plan to visit several castles and abbeys, a combined pass for the national heritage sites can save money. [CONFIRM: whether passes are included]'],
            ['Is a heritage trip good for families?', 'Yes. Castles, battlefields and old towns are fun for children too. Tell us their ages and we will keep the days varied and the pace right.'],
        ],
        'adventure' => [
            ['How fit do we need to be?', 'That is up to you. We can plan anything from easy glen walks to full days in the mountains. Tell us how active your group is and we will match the route.'],
            ['Where are the best walks?', 'Glen Coe, the trails of Skye such as the Storr and the Quiraing, the Cairngorms and the long-distance West Highland Way all offer superb walking.'],
            ['Can our luggage be moved between stays?', '[CONFIRM: whether luggage transfers are available]'],
            ['Can we climb Ben Nevis?', 'Ben Nevis is a long, full-day climb that needs good fitness, proper equipment and a reasonable weather forecast. Many walkers choose lower hills with equally fine views. [CONFIRM: whether guided walks can be arranged]'],
            ['When is the best season for an active trip?', 'May to September for walking, with the longest days in June. In winter the mountains are for experienced, well-equipped walkers only.'],
        ],
    ],
];
