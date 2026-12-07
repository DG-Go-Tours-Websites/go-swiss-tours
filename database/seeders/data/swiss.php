<?php

// Starter catalogue for Go Swiss Tours: the four tour types and the places and styles named on goswisstours.com.
// Text is taken from the source (home page, tour-type pages, special-interest pages, gallery captions); nothing here is
// invented. The 38 packages come from `php artisan source:import` (packages.json), not from this file.
// tour_types:   slug => [name, icon, summary, description, "What to expect" lines, inclusions lines, image stem]
// destinations: slug => [name, tagline, summary, description, places lines, image stem, match keywords]
// styles:       slug => [name, tagline, summary, "What to expect" lines, image stem, source page slug]
return [
    'tour_types' => [
        'self-drive' => ['Self Drive', 'car', 'Indulge in Switzerland—refined freedom on a premium self-drive journey.',
            'Explore Switzerland on your terms with our expertly planned self-drive tours. Travel through alpine passes, lakeside towns, and charming cities at your own pace. With a rental car, a detailed itinerary, and 24/7 support, you’ll enjoy freedom, flexibility, and complete peace of mind.',
            "Quality and transparent pricing\nSwitzerland travel specialists crafting seamless journeys\nKnowledgeable guides showcasing Switzerland\nDedicated support for your Switzerland journey",
            "Rental Car Included\n3–4 Star Hotels\nExplore at Your Pace\nCurated Activity", 'gst-type-self-drive'],
        'chauffeur-driven' => ['Chauffeur Driven', 'chauffeur', 'Enjoy Switzerland with a private driver—relax and explore.',
            'Relax and enjoy Switzerland’s breathtaking landscapes without worrying about routes or driving. Our chauffeur-driven tours include a professional private driver, premium vehicles, personalized itineraries, and 24/7 support — making it one of the most effortless ways to explore.',
            "Quality and transparent pricing\nSwitzerland travel specialists crafting seamless journeys\nKnowledgeable guides showcasing Switzerland\nDedicated support for your Switzerland journey",
            "Chauffeur Driven\n3–4 Star Hotels\nEffortless Exploration\nCurated Activity", 'gst-type-chauffeur'],
        'coach-tours' => ['Coach Tours', 'bus', 'Experience Switzerland in refined comfort by coach.',
            'Discover Switzerland with ease. Our coach tours combine comfort, convenience, and expertly guided experiences. Sit back and relax as professional drivers and knowledgeable guides showcase Switzerland’s alpine landscapes, charming towns, and cultural highlights.',
            "Quality and transparent pricing\nSwitzerland travel specialists crafting seamless journeys\nKnowledgeable guides showcasing Switzerland\nDedicated support for your Switzerland journey",
            "Coach Transport\n3–4 Star Hotels\nFully Guided Tour\nCurated Activity", 'gst-type-coach'],
        'rail-tours' => ['Rail Tours', 'train', 'See breathtaking Alps, charming villages, and iconic routes aboard Switzerland’s legendary trains, with every journey thoughtfully planned.',
            'Travel through Switzerland’s most breathtaking landscapes on a carefully planned rail journey that connects alpine villages, crystal-clear lakes, and iconic mountain routes. From panoramic train rides to seamless multi-city itineraries, every tour is designed for comfort, flexibility, and unforgettable scenery.',
            "Transparent pricing for Swiss rail journeys\nSpecialists in Switzerland's iconic train routes\nHandpicked panoramic rail experiences across the Alps\nDedicated assistance throughout your rail tour",
            "Standard-class rail travel\nHotel accommodation with daily breakfast\nScenic train journeys\nCurated activity", 'gst-type-rail'],
    ],

    // the places the source names in its gallery ("The Essence of Switzerland") and package itineraries
    'destinations' => [
        'st-moritz' => ['St. Moritz', 'St. Moritz', 'Journeys that stop in St. Moritz.', 'Explore St. Moritz on a self-drive, chauffeur-driven, coach or rail journey with Go Swiss Tours.', 'St. Moritz', 'place-st-moritz', ['st. moritz', 'st moritz']],
        'zermatt' => ['Matterhorn, Zermatt', 'Matterhorn, Zermatt', 'Journeys that stop in Zermatt, at the foot of the Matterhorn.', 'Explore Zermatt and the Matterhorn on a self-drive, chauffeur-driven, coach or rail journey with Go Swiss Tours.', 'Zermatt', 'place-zermatt', ['zermatt', 'matterhorn']],
        'lucerne' => ['Lucerne', 'Lucerne', 'Journeys that stop in Lucerne.', 'Explore Lucerne on a self-drive, chauffeur-driven, coach or rail journey with Go Swiss Tours.', 'Lucerne', 'place-lucerne', ['lucerne']],
        'lake-geneva-montreux' => ['Lake Geneva, Montreux', 'Lake Geneva, Montreux', 'Journeys that stop at Lake Geneva and Montreux.', 'Explore Lake Geneva and Montreux on a self-drive, chauffeur-driven, coach or rail journey with Go Swiss Tours.', 'Montreux', 'place-montreux', ['montreux', 'lake geneva']],
        'jungfrau-region' => ['Jungfraubahn, Jungfrau', 'Jungfraubahn, Jungfrau', 'Journeys that stop in the Jungfrau region.', 'Explore the Jungfrau region on a self-drive, chauffeur-driven, coach or rail journey with Go Swiss Tours.', "Interlaken\nGrindelwald\nWengen\nJungfraujoch", 'place-jungfrau', ['jungfrau', 'interlaken', 'grindelwald', 'wengen']],
        'bern' => ['Bern Old Town', 'Bern Old Town', 'Journeys that stop in Bern.', 'Explore Bern on a self-drive, chauffeur-driven, coach or rail journey with Go Swiss Tours.', 'Bern', 'place-bern', ['bern']],
    ],

    // the special-interest pages on the source (each also has its own landing page at /{source slug})
    'styles' => [
        'honeymoon' => ['Honeymoon', 'Your Dream Honeymoon Starts in Switzerland', 'Celebrate your love with breathtaking Alpine scenery, romantic stays, scenic journeys, and unforgettable moments designed just for two.', "Made for Two\nRomantic Swiss Experiences\nThoughtfully Arranged", 'style-honeymoon', 'honeymoon'],
        'luxury' => ['Luxury', 'Luxury Tours Through Switzerland', 'Experience extraordinary Alpine elegance, five-star retreats, panoramic rail journeys, and bespoke moments tailored to perfection.', "Bespoke Swiss Journeys\nExclusive Alpine Experiences\nEffortless Luxury Travel", 'style-luxury', 'luxury-tours'],
        'small-group' => ['Small Group', 'Curated Small Group Swiss Journeys', 'Crafted for small groups seeking refined alpine exploration. Guided by local experts. Seamlessly paced for truly unforgettable moments.', "Guided by local experts\nSeamlessly paced\nRefined alpine exploration", 'style-small-group', 'small-group-tours'],
        'group' => ['Group', 'Group Tours of Switzerland', 'Switzerland journeys for groups, with every detail handled.', "Simple, secure payments\nEach traveler pays individually online\nInstant booking confirmation", 'style-group', 'group-tours'],
        'escorted' => ['Escorted', 'Escorted Tours of Switzerland', 'Escorted Switzerland journeys with expert local guidance.', "Expert local guides\nDedicated trip coordination\nHandled connections and transfers", 'style-escorted', 'escorted-tours'],
        'private' => ['Private', 'Private Tours of Switzerland', 'Private Switzerland journeys shaped around you.', "Private driver\nCustom-built itinerary\nSeamless logistics and support", 'style-private', 'private-tours'],
        'senior' => ['Senior', 'Switzerland Senior Escapes', 'Explore Switzerland at a relaxed pace, from villages to stunning Alpine landscapes.', "Expert local guides\nComfortable boutique stays\nRelaxed daily pace", 'style-senior', 'senior-tours'],
        'women' => ['Women', 'Swiss Journeys Designed for Women', 'Travel Switzerland with thoughtfully planned itineraries, inspiring experiences, and comfortable stays designed around women travelers.', "Tailored, flexible itineraries\nExpert local female guidance\nSafe, seamless and comfortable", 'style-women', 'women-tours'],
    ],
];
