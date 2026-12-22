<?php

/*
|--------------------------------------------------------------------------
| KOBA public website copy (English)
|--------------------------------------------------------------------------
|
| Every visible string on the public site lives here so an Amharic edition
| can be added as lang/am/koba.php with the same keys. Image keys refer to
| config/koba.php.
|
*/

return [

    'meta' => [
        'title' => 'KOBA Patisserie & Bakery | Addis Ababa',
        'description' => 'KOBA Patisserie & Bakery: handcrafted pastries, cakes, bakery creations, breakfast, lunch and refined café experiences in Addis Ababa.',
        'pages' => [
            'our-story' => 'Our Story',
            'menu' => 'Menu',
            'cakes' => 'Cakes',
            'order' => 'Order a Cake',
            'experience' => 'The Experience',
            'locations' => 'Locations',
            'contact' => 'Contact',
        ],
    ],

    'ui' => [
        'skip' => 'Skip to content',
        'menu' => 'Menu',
        'close' => 'Close',
        'required' => ':field is required.',
        'slides' => 'Background photographs',
        'slide' => 'Show photograph :n of :total',
        'pause' => 'Pause slideshow',
        'play' => 'Play slideshow',
        'prev' => 'Previous photograph',
        'menu_open' => 'Open menu',
        'menu_close' => 'Close menu',
        'order_cake' => 'Order a Cake',
        'sign_in' => 'Sign in',
        'account' => 'My account',
        'loader' => 'Crafted With Intention.',
        'scroll' => 'Scroll',
        'view' => 'View',
        'explore' => 'Explore',
        'discover' => 'Discover',
        'previous' => 'Previous',
        'next' => 'Next',
        'call' => 'Call',
        'directions' => 'Get Directions',
        'view_location' => 'View Location',
        'back_home' => 'Back to home',
    ],

    'nav' => [
        'home' => 'Home',
        'our-story' => 'Our Story',
        'menu' => 'Menu',
        'cakes' => 'Cakes',
        'experience' => 'Experience',
        'locations' => 'Locations',
        'contact' => 'Contact',
    ],

    'hero' => [
        'eyebrow' => 'KOBA Patisserie & Bakery',
        'lines' => [
            ['text' => 'Freshly Baked.', 'weight' => 'heavy'],
            ['text' => 'Beautifully Crafted.', 'weight' => 'light'],
            ['text' => 'Made With Heart.', 'weight' => 'heavy'],
        ],
        'sub' => 'A modern patisserie rooted in craftsmanship, warmth, and thoughtful café culture.',
        'simple' => ['Every Slice,', 'a Ceremony.'],
        'simple_sub' => 'Handcrafted cakes and pastries, made in Addis Ababa.',
        'cta_menu' => 'Explore Our Menu',
        'cta_cake' => 'Order a Cake',
        'caption_no' => 'No. 01',
        'caption' => 'The KOBA croissant, laminated in disciplined layers.',
        'inset_caption' => 'Afternoon pause into ritual.',
        'badge' => 'Handcrafted in Addis Ababa · Since 2020 · ',
    ],

    // Home introduction, from the "Our Story" and "About us" copy. In the statement,
    // *word* is set light and green, and [image-key] places a small photograph in the line.
    'story_intro' => [
        'eyebrow' => 'Our Story',
        'founded' => 'Est. 2020 · Addis Ababa',
        'statement' => 'The *essence* of fine [croissant] pastries, [cake-chocolate-fudge] cakes, and [drink-macchiato] coffee.',
        // ==words== are swept with a highlighter as the paragraph comes into view.
        'lede' => 'Today, KOBA is one of Addis Ababa’s leading patisseries, loved for ==artisan pastries==, ==signature breakfasts==, and ==savory dishes==. Every visit is an invitation to experience the true essence of fine patisserie.',
        // Which picture in the line belongs to this hour of the day in Addis [from hour => image key];
        // its word is underlined and it fills the seal. Before the first hour, the last one carries on.
        'spotlight' => [5 => 'croissant', 11 => 'cake-chocolate-fudge', 16 => 'drink-macchiato'],
        'spot_now' => 'Made for this hour',
        'seal' => 'Baked fresh in Addis Ababa · Every day since 2020 · ',
        'facts_label' => 'KOBA at a glance',
        // count: the number counts up to it as the card comes into view.
        // live: the small live picture under each fact (resources/views/site/sections/story-intro.blade.php).
        'facts' => [
            ['value' => '2020', 'count' => 2020, 'from' => 2000, 'label' => 'Founded in Addis Ababa', 'body' => 'Founded with a passion for craftsmanship, quality, and excellence.', 'image' => 'craft-lamination', 'live' => 'years'],
            ['value' => '24h', 'count' => 24, 'from' => 0, 'suffix' => 'h', 'label' => 'A bakery that never sleeps', 'body' => 'Our bakery works around the clock, so every visit meets fresh creations.', 'image' => 'craft-dusting', 'live' => 'clock'],
            ['value' => 'Local', 'label' => 'Ethiopian coffee from local farmers', 'body' => 'Carefully selected and ethically sourced, crafted into espresso and specialty brews.', 'image' => 'drink-tea-pour', 'live' => 'journey'],
            ['value' => '4', 'count' => 4, 'from' => 0, 'label' => 'Cafés across Addis Ababa', 'body' => 'Kebena, Atlas, 4 Kilo, and Peacock, with Bisrate Gebriel coming soon.', 'image' => 'drink-iced-latte-terrace', 'live' => 'cafes'],
        ],
        'cta' => 'Read Our Story',

        // The live details, in Addis Ababa time.
        'now' => 'Addis Ababa · :time',
        // What the bakery is doing through the day: [from hour => line]; the latest one that has begun shows.
        'moments' => [
            0 => 'Dough resting for the morning',
            4 => 'Laminating today’s croissants',
            6 => 'First croissants out of the oven',
            9 => 'Breakfast at every table',
            12 => 'Lunch and savory dishes',
            15 => 'Cakes finished for the afternoon',
            19 => 'Evening espresso and dessert',
            22 => 'Tomorrow’s dough begins',
        ],
        'years' => ':years years of mornings in Addis',
        'moment' => 'Now · :moment',
        'journey' => ['Farm', 'Roasted at Peacock', 'Your cup'],
        'open' => ':open of :total open now',
        'none_open' => 'All closed · first opens :time',
        'nearest' => 'Find my nearest',
    ],

    'intro' => [
        'eyebrow' => 'The KOBA Experience',
        'title' => 'The Sweetest|Place in *Addis.*',
        'body' => 'At KOBA, baking is more than a process. It is a craft shaped by patience, precision, and care. From beautifully finished cakes and delicate pastries to thoughtfully prepared breakfast and lunch, every creation is designed to make an ordinary moment feel remarkable.',
        'rituals' => [
            'A morning croissant becomes a ceremony.',
            'An afternoon espresso becomes a pause.',
            'A slice of cake becomes memory.',
        ],
        'founded' => 'Est. 2020 · Addis Ababa',
        'lede' => 'Thoughtful pastries, cakes, and café moments in Addis.',
        'day_label' => 'A day at KOBA',
        // The three rituals from the Brand Purpose, as a day from morning to evening.
        'moments' => [
            ['time' => '07:00', 'part' => 'Morning', 'word' => 'Ceremony', 'image' => 'croissant', 'position' => '50% 50%'],
            ['time' => '15:00', 'part' => 'Afternoon', 'word' => 'Pause', 'image' => 'drink-macchiato', 'position' => '50% 45%'],
            ['time' => '19:00', 'part' => 'Evening', 'word' => 'Memory', 'image' => 'opera-slice', 'position' => '50% 58%'],
        ],
    ],

    'pillars' => [
        'eyebrow' => 'What We Stand For',
        'title' => 'Precision|*With Warmth.*',
        'body' => 'Six values shape every fold, pour, and plate. They are how we bake, and how we welcome you.',
        'hint' => 'Keep scrolling',
        'items' => [
            ['name' => 'Craftsmanship', 'line' => 'Every fold, temper, and proof is deliberate. No shortcuts. Technique defines our work.', 'image' => 'craft-lamination', 'tone' => '#0b4a36'],
            ['name' => 'Integrity', 'line' => 'We deliver what we promise. Trust is built through consistency.', 'image' => 'mocha-slice', 'tone' => '#5b4a1c'],
            ['name' => 'Refinement', 'line' => 'Luxury lives in restraint. Nothing is unnecessary. Everything has purpose.', 'image' => 'glazed-dome', 'tone' => '#3d5a2c'],
            ['name' => 'Excellence', 'line' => 'Texture, structure, taste, and presentation must be flawless.', 'image' => 'craft-crumb', 'tone' => '#1a140c'],
            ['name' => 'Consistency', 'line' => 'Every experience matches the first. Every sip reflects the same standard.', 'image' => 'drink-chocolate-pour', 'tone' => '#06150f'],
            ['name' => 'Warmth', 'line' => 'Hospitality is genuine, attentive, and human. Every guest feels welcomed.', 'image' => 'drink-tea-pour', 'tone' => '#7a4e22'],
        ],
    ],

    'chapters' => [
        'label' => 'Page sections',
        'intro' => 'Rituals',
        'story' => 'Our Story',
        'pillars' => 'Values',
        'craft' => 'Craft',
        'menu' => 'Menu',
        'cakes' => 'Cakes',
        'experience' => 'Experience',
        'manifesto' => 'Manifesto',
        'locations' => 'Visit',
        'voices' => 'Reviews',
    ],

    'philosophy' => [
        'eyebrow' => 'Our Philosophy',
        'title' => 'Made With Passion.|*Crafted With Care.*',
        'hint' => 'Five principles. One standard.',
        'items' => [
            ['name' => 'Craftsmanship', 'line' => 'Every fold, temper, and proof is deliberate. No shortcuts. No compromise.', 'image' => 'craft-lamination'],
            ['name' => 'Refinement', 'line' => 'Luxury lives in restraint. Every flavor, plate, and space has purpose.', 'image' => 'opera-slice'],
            ['name' => 'Excellence', 'line' => 'Texture, structure, taste, and presentation matter.', 'image' => 'glazed-dome'],
            ['name' => 'Consistency', 'line' => 'Every experience should meet the same standard.', 'image' => 'drink-macchiato'],
            ['name' => 'Warmth', 'line' => 'Refinement should never feel cold. Every guest should feel seen and welcomed.', 'image' => 'drink-tea-pour'],
        ],
    ],

    'creations' => [
        'eyebrow' => 'Signature Creations',
        'title' => 'Something Delicious|*for Every Moment.*',
        'cta' => 'View Full Menu',
        'view_all' => 'All :category',
        'categories' => [
            'cakes' => [
                'label' => 'Cakes',
                'line' => 'Layered, glazed, and finished by hand for celebrations large and quiet.',
                'images' => ['cake-opera-caramel', 'opera-slice'],
                'items' => ['Trio', 'Chocolate Fudge', 'Opera Caramel', 'Vanilla Éclair', 'Cheesecake'],
            ],
            'pastries' => [
                'label' => 'Pastries',
                'line' => 'Laminated in disciplined layers. Crisp outside, tender within.',
                'images' => ['almond-croissant', 'bomboloni'],
                'items' => ['KOBA Croissant', 'Almond Croissant', 'Pecan Tart', 'Éclair', 'White & Dark Chocolate Muffins'],
            ],
            'beverages' => [
                'label' => 'Beverages',
                'line' => 'An afternoon espresso becomes a pause.',
                'images' => ['drink-cappuccino', 'drink-mojito'],
                'items' => ['Espresso & milk coffee', 'Tea', 'Iced coffee', 'Fresh cold drinks', 'Mojito'],
            ],
            'chocolates' => [
                'label' => 'Chocolates',
                'line' => 'Rich, dark, and made to delight.',
                'images' => [],
                'items' => ['Dark Chocolate Bar', 'Milk Chocolate Truffle', 'Hot Chocolate', 'Chocolate Fondant', 'Chocolate Éclair'],
            ],
            'breakfast' => [
                'label' => 'Breakfast',
                'line' => 'Morning light into ceremony, from Chechebsa to Eggs Benedict.',
                'images' => ['croissant', 'drink-flat-white'],
                'items' => ['Eggs Benedict', 'Chechebsa', 'KOBA Croissant Sandwich', 'Fluffy Pancakes', 'Ful Medames'],
            ],
            'dishes' => [
                'label' => 'Dishes',
                'line' => 'Stay for lunch. Linger over something warm.',
                'images' => [],
                'items' => ['Honey Garlic Chicken', 'Beef Bourguignon', 'Tagliatelle Meatballs', 'Thai Nile Perch', 'Vegetable Curry'],
            ],
        ],
    ],

    'craft' => [
        'eyebrow' => 'The Craft',
        'title' => 'The Art Is|*in the Details.*',
        'body' => 'Our croissants are laminated in disciplined layers to achieve the perfect balance of crisp exterior and tender crumb.',
        'hint' => 'Open a photograph to look closer.',
        'items' => [
            ['image' => 'craft-lamination', 'title' => 'Lamination', 'line' => 'Layer after layer. Precision in every fold.'],
            ['image' => 'drink-tea-pour', 'title' => 'Pour', 'line' => 'Slow, steady, and deliberate.'],
            ['image' => 'craft-crumb', 'title' => 'Crumb', 'line' => 'Texture tells the story.'],
            ['image' => 'mocha-slice', 'title' => 'Layers', 'line' => 'Assembled with patience, sliced clean.'],
            ['image' => 'craft-glaze', 'title' => 'Glaze', 'line' => 'A final detail. Nothing accidental.'],
            ['image' => 'craft-almond', 'title' => 'Almond', 'line' => 'Toasted flakes, a quiet crunch.'],
            ['image' => 'craft-dusting', 'title' => 'Dusting', 'line' => 'Sugar, light as morning.'],
            ['image' => 'craft-finish', 'title' => 'Finish', 'line' => 'Glossed, set, and left alone.'],
        ],
    ],

    'menu_preview' => [
        'eyebrow' => 'The Menu',
        'title' => 'From Morning|*to Evening.*',
        'body' => 'A curated taste of the KOBA kitchen. Breakfast, lunch, and everything in between, prepared with the same discipline as our pastry.',
        'cta' => 'View Full Menu',
    ],

    'cakes_feature' => [
        'eyebrow' => 'Celebration Cakes',
        'title' => 'Your Cake.|Your Celebration.|*Your KOBA.*',
        'body' => 'Every celebration deserves something made with care. From birthdays and anniversaries to graduations, weddings, corporate occasions, and quiet surprises, KOBA creates cakes designed to make the moment memorable.',
        'cta_explore' => 'Explore Cakes',
        'cta_order' => 'Order Your Cake',
        'drag' => 'Drag or use the arrows',
        'ring_label' => 'Signature cakes',
        'backdrop' => 'Celebrate',
        'order_this' => 'Order this cake',
    ],

    'experience' => [
        'eyebrow' => 'The KOBA Experience',
        'title' => 'More Than|*a Bakery.*',
        'body' => 'KOBA is a place to meet, relax, celebrate, and enjoy. Come for your morning coffee and pastry. Stay for lunch. Meet your friends. Bring your family. Celebrate something special. Or simply give yourself a moment to enjoy something delicious.',
        'cta' => 'Discover the Experience',
    ],

    'manifesto' => [
        'eyebrow' => 'Manifesto',
        'skip' => 'Skip',
        'skip_label' => 'the manifesto and continue to the next section',
        'back' => 'Back',
        'back_label' => 'the manifesto and return to the previous section',
        'opening' => ['Every Moment Composed.', 'Every Sense Invited.'],
        'fragments' => [
            'The fold of butter into dough.',
            'The shimmer of glaze.',
            'The quiet patience of chocolate.',
            'Every layer of craft, care, and intention.',
            'Morning light into ceremony.',
            'Afternoon pause into ritual.',
            'Evening indulgence into memory.',
        ],
        'closing' => 'We Are KOBA.',
    ],

    'locations' => [
        'eyebrow' => 'Locations',
        'title' => 'Find Your|*KOBA.*',
        'body' => 'Four cafés across Addis Ababa, one standard.',
        'hours_title' => 'Opening Hours',
        // Branches, from the website content: names, phones, Google Maps links ('link') and hours.
        // 'maps' is the search used for the in-page live map; 'pin' sits on the illustrated map.
        'branches' => [
            'kebena' => [
                'name' => 'KOBA Patisserie & Bakery | Kebena',
                'short' => 'Kebena',
                'tagline' => 'Get Cozy at KOBA Kebena.',
                'mood' => 'Get Cozy',
                'body' => 'A welcoming space for breakfast, coffee, pastries, lunch, and relaxed conversations.',
                'phone' => '+251 941 000 022',
                'image' => 'drink-tea-pour',
                'link' => 'https://share.google/nsOsygocgqXlWh0NE',
                'maps' => 'KOBA Patisserie & Bakery Kebena Addis Ababa',
                'area' => 'Sanford, Addis Ababa',
                'pin' => [440, 205],
                'coords' => [9.0377, 38.7739],
                'open' => ['weekday' => [7, 21], 'weekend' => [6, 23]],
            ],
            'atlas' => [
                'name' => 'KOBA Patisserie & Bakery | Atlas',
                'short' => 'Atlas',
                'tagline' => 'Go Social at KOBA Atlas.',
                'mood' => 'Go Social',
                'body' => 'A place to meet, share, and enjoy the KOBA experience.',
                'phone' => '+251 900 989 898',
                'image' => 'drink-iced-latte-terrace',
                'link' => 'https://share.google/r17HQnLTiSuNdSofy',
                'maps' => 'KOBA Patisserie & Bakery Atlas Branch Addis Ababa',
                'area' => 'Bole, Addis Ababa',
                'pin' => [735, 505],
                'coords' => [9.0010, 38.7801],
                'open' => ['weekday' => [7, 22], 'weekend' => [6, 23]],
            ],
            '4-kilo' => [
                'name' => 'KOBA Patisserie & Bakery | 4 Kilo',
                'short' => '4 Kilo',
                'tagline' => 'Take a Break at KOBA 4 Kilo.',
                'mood' => 'Take a Break',
                'body' => 'Fresh food, pastries, cakes, and drinks in the heart of Addis.',
                'phone' => '+251 900 898 989',
                'image' => 'drink-macchiato',
                'link' => 'https://share.google/qd0pKa4npXzqeK4uI',
                'maps' => 'KOBA Patisserie & Bakery 4 Kilo Branch Addis Ababa',
                'area' => '4 Kilo, Addis Ababa',
                'pin' => [300, 215],
                'coords' => [9.0335, 38.7630],
                'open' => ['weekday' => [7, 21], 'weekend' => [6, 23]],
            ],
            'peacock' => [
                'name' => 'KOBA Roastery & Bakery | Peacock',
                'short' => 'Peacock',
                'tagline' => 'Slow Down at KOBA Peacock.',
                'mood' => 'Slow Down',
                'body' => 'Our roastery and bakery: freshly roasted coffee beside the day’s bakes.',
                'phone' => '+251 950 838 383',
                'image' => 'drink-iced-americano',
                'link' => 'https://maps.app.goo.gl/Mhff9MFgJXFjLg8D8',
                'maps' => 'KOBA Roastery and Bakery Peacock Addis Ababa',
                'area' => 'Peacock, Addis Ababa',
                // From the branch's Google Maps link.
                'pin' => [655, 540],
                'coords' => [8.9992, 38.7741],
                'open' => ['weekday' => [7, 21], 'weekend' => [6, 23]],
            ],
        ],
        'coming' => ['name' => 'Bisrate Gebriel', 'label' => 'Coming soon'],
        'hours' => [
            ['where' => 'Kebena, 4 Kilo & Peacock', 'days' => 'Monday to Friday', 'time' => '7:00 AM to 9:00 PM'],
            ['where' => 'Atlas', 'days' => 'Monday to Friday', 'time' => '7:00 AM to 10:00 PM'],
            ['where' => 'All branches', 'days' => 'Saturday & Sunday', 'time' => '6:00 AM to 11:00 PM'],
        ],
        'atlas' => [
            'eyebrow' => 'The KOBA Atlas',
            'title' => 'Four Cafés.|*One City.*',
            'lede' => 'Pick a café to fly to it. Every pin is a table waiting for you.',
            'list_label' => 'KOBA cafés',
            'map_label' => 'Illustrated map of KOBA cafés in Addis Ababa',
            'zoom_in' => 'Zoom in',
            'zoom_out' => 'Zoom out',
            'reset' => 'Show all cafés',
            'live' => 'Live map',
            'illustrated' => 'Illustrated',
            'live_note' => 'The live map loads from Google Maps.',
            'open_now' => 'Open now',
            'until' => 'until :time',
            'closed' => 'Closed',
            'opens' => 'opens :time',
            'call' => 'Call',
            'directions' => 'Directions',
            'city' => 'Addis Ababa',
            // [name, x, y] on the 1000 × 700 illustrated map
            'districts' => [
                ['Entoto', 560, 62], ['Arat Kilo', 285, 250], ['Piassa', 215, 345], ['Kazanchis', 600, 300],
                ['Mexico', 290, 485], ['Megenagna', 820, 250], ['Bole', 845, 585], ['Gerji', 905, 410],
            ],
            'note' => 'Illustrative map, not to scale.',
            'find_nearest' => 'Find my nearest café',
        ],
    ],

    /*
    | "Find the nearest café" (/find-a-cafe) and the branch choice on the forms.
    */
    'locator' => [
        // On the order and contact forms
        'how' => 'Choose a café',
        'choose_myself' => 'Choose myself',
        'find_nearest' => 'Find the nearest café',
        'found' => 'Nearest to you: :branch — about :time by car (:distance).',
        'found_estimated' => 'Nearest to you: :branch — about :distance away.',
        'found_picked' => 'Chosen on the map: :branch.',

        // The locator page
        'title' => 'Find your nearest KOBA',
        'back' => 'Back',
        'locating' => 'Finding you…',
        'locating_body' => 'Allow location when your browser asks. We only use it to find the café nearest to you.',
        'accuracy' => 'Accurate to :distance',
        'ranking' => 'Checking the roads to every café…',
        'nearest' => 'Nearest KOBA to you',
        'by_car' => 'by car',
        'on_foot' => 'on foot',
        'direction' => ':distance :compass',
        'estimated' => 'Estimated — live road times aren’t available right now.',
        'use' => 'Use this café',
        'order_here' => 'See this café’s menu',
        'directions' => 'Directions',
        'call' => 'Call',
        'others' => 'Other cafés',
        'paused' => 'Not taking pre-orders right now',
        'skipped' => ':branch is closer, but isn’t taking pre-orders right now.',
        'far' => 'You’re about :distance from Addis Ababa',
        'far_body' => 'Every KOBA café is in Addis Ababa. Choose the one you’ll visit.',
        'demo' => 'Try it from Addis (demo location)',
        'retry' => 'Try again',
        'pick' => 'Or choose a café yourself',
        'view_3d' => '3D',
        'view_2d' => '2D',
        'recenter' => 'Show the route',
        'privacy' => 'Your location is used once to find your nearest café and is never saved.',
        'credits' => 'Map © OpenFreeMap, OpenMapTiles, OpenStreetMap contributors · Road times: OSRM, adjusted for Addis traffic.',
        'map_unavailable' => 'The map can’t be shown in this browser, but the list works.',
        'compass' => [
            'north' => 'north', 'north-east' => 'north-east', 'east' => 'east', 'south-east' => 'south-east',
            'south' => 'south', 'south-west' => 'south-west', 'west' => 'west', 'north-west' => 'north-west',
        ],
        // [title, body]
        'errors' => [
            'denied' => ['Location is off for this site', 'Allow location from the icon in your browser’s address bar and try again, or choose a café yourself.'],
            'unavailable' => ['We couldn’t find your location', 'Check that location services are on for this device, then try again.'],
            'timeout' => ['Finding you is taking too long', 'Turn on Wi-Fi or move near a window, then try again.'],
            'insecure' => ['Location needs a secure connection', 'Open this page over https:// to find your nearest café.'],
            'unsupported' => ['This browser can’t share its location', 'Choose a café yourself below.'],
            'network' => ['Something went wrong', 'Please try again in a moment.'],
        ],
    ],

    'voices' => [
        'eyebrow' => 'Google Reviews',
        'title' => 'Heard at|*KOBA.*',
        'lede' => 'Kind words from our guests, in their own words on Google.',
        'rated' => 'Rated on Google',
        'rating' => ':rating out of 5',
        'count' => ':count reviews',
        'read_on_google' => 'Read reviews on Google',
        'view_on_maps' => 'View on Google Maps',
        'new_tab' => '(opens in a new tab)',
        'branch_rating' => 'Branch rating',
        'reviewer' => 'Google review',
        'photo' => 'Photo shared by :name on Google',
        'label' => 'Guest reviews from Google',
        'slide' => 'Review :n of :total',
        'more' => 'Read more',
        'less' => 'Read less',
        'pause' => 'Pause automatic movement',
        'play' => 'Resume automatic movement',
        'note' => 'Reviews are quoted as published on Google. Ratings are each branch’s overall Google rating.',
        'empty' => 'Guest reviews from Google will appear here.',
    ],

    'cta' => [
        'title' => 'Make Today|*a KOBA Day.*',
        'body' => 'Good food tastes even better when it is shared. Bring your friends. Bring your family. Celebrate something special. Or simply treat yourself.',
        'order' => 'Order a Cake',
        'menu' => 'View the Menu',
        'find' => 'Find a KOBA',
    ],

    'footer' => [
        'tagline' => 'Patisserie, bakery & café culture, crafted with intention in Addis Ababa.',
        'explore' => 'Explore',
        'visit' => 'Visit',
        'contact' => 'Contact',
        'follow' => 'Follow',
        'email' => 'kobapatisserie@gmail.com',
        'social' => ['Instagram', 'Facebook', 'TikTok'],
        'rights' => '© 2026 KOBA Patisserie & Bakery. All rights reserved.',
        'signoff' => 'Craft. Refinement. Warmth. Precision. Intention.',
    ],

    /*
    |----------------------------------------------------------------------
    | Inner pages
    |----------------------------------------------------------------------
    */

    'story' => [
        'eyebrow' => 'Our Story',
        'title' => 'Rooted in Addis.|*Shaped by craft.*',
        'lede' => 'Established in 2020. The essence of fine patisserie, made in Addis Ababa.',
        // The story in three moments (from "Our Story").
        'moments_eyebrow' => 'Since 2020',
        'moments_title' => 'Three moments,|*one craft.*',
        'moments' => [
            ['no' => '2020', 'label' => 'The beginning', 'title' => 'A passion, opened in Addis.', 'line' => 'Founded for craftsmanship, quality, and excellence.', 'image' => 'story-cookie-jar', 'position' => '50% 45%'],
            ['no' => 'Growing', 'label' => 'Across the city', 'title' => 'Breakfasts, pastries, coffee.', 'line' => 'A welcoming café, across multiple locations.', 'image' => 'story-breads', 'position' => '50% 50%'],
            ['no' => 'Today', 'label' => 'Among the best', 'title' => 'Timeless craft, modern creativity.', 'line' => 'One of the best patisseries in Addis Ababa.', 'image' => 'story-bonbons', 'position' => '50% 50%'],
        ],
        // About us: what KOBA makes, and how (from "About us").
        'about_eyebrow' => 'About us',
        'about_title' => 'Quality at|*the heart of it.*',
        'about_body' => 'Carefully selected ingredients from trusted local and global sources, in the hands of skilled pastry artisans who combine tradition with creativity.',
        'about_hours' => '24h',
        'about_hours_line' => 'Our bakery runs around the clock, so you meet fresh creations throughout the day.',
        'about_makes' => [
            ['name' => 'Freshly baked pastries', 'line' => 'Baked daily, from croissants to tarts.', 'image' => 'story-pecan-tart'],
            ['name' => 'Handcrafted cakes', 'line' => 'For the table, and for every celebration.', 'image' => 'story-chocolate-cake'],
            ['name' => 'Specialty coffee', 'line' => 'Ethiopian coffee, crafted with care.', 'image' => 'story-cookie-stack'],
            ['name' => 'Breakfast & dishes', 'line' => 'Breakfast favorites and carefully prepared dishes.', 'image' => 'story-breads'],
        ],
        // The collections (from "Signature Collection" and "Seasonal collection").
        'collections_eyebrow' => 'Our collections',
        'collections_title' => 'Made to be|*remembered.*',
        'collections' => [
            ['name' => 'Signature Collection', 'body' => 'The creations our guests love most: our famous cheesecakes, rich chocolate cake, and artisan pastries prepared daily with time-honored techniques.', 'image' => 'story-chocolate-celebration', 'cta' => 'See the cakes', 'route' => 'cakes'],
            ['name' => 'Seasonal Collection', 'body' => 'Elegant selections through the year, made to celebrate holidays and special occasions, so every milestone is made sweeter.', 'image' => 'story-cookie-jar', 'cta' => 'Order for an occasion', 'route' => 'qr-menu'],
        ],
        // What we value (from "Our Value" and "About us").
        'details_eyebrow' => 'What we value',
        'details_title' => 'True luxury lies|*in the details.*',
        'details' => [
            ['name' => 'Carefully selected ingredients'],
            ['name' => 'Timeless techniques'],
            ['name' => 'Genuine hospitality'],
        ],
        'closing' => 'Every visit is an invitation to experience the true essence of fine patisserie.',
        'chapters' => [
            [
                'no' => '2020',
                'title' => 'A beginning in Addis Ababa.',
                'body' => 'As a modern, high-end patisserie, KOBA blends traditional techniques with contemporary craftsmanship to produce handcrafted breads, pastries, and cakes defined by precision and refinement.',
                'image' => 'croissant',
            ],
            [
                'no' => 'Craft',
                'title' => 'Everything from scratch.',
                'body' => 'Driven by passionate baking and uncompromising quality, every creation is made from scratch using carefully sourced ingredients. Lamination exact, glaze flawless, crumb tender, flavors balanced, and presentation immaculate.',
                'image' => 'craft-crumb',
            ],
            [
                'no' => 'Today',
                'title' => 'A destination, four times over.',
                'body' => 'More than a bakery, KOBA has become a destination where taste, design, and experience come together to set a new standard in Kebena, Atlas, 4 Kilo, and Peacock.',
                'image' => 'drink-iced-latte',
            ],
        ],
        'leaf_eyebrow' => 'The name',
        'leaf_title' => 'Inspired by|*the koba plant.*',
        'leaf_body' => [
            'The KOBA logo is inspired by the Ensete ventricosum plant, locally known as koba. Its design draws from the plant’s natural patterns, overlaid with the Ethiopian letters ኮባ, forming a continuous, harmonious cycle.',
            'This connection to the plant reflects growth, resilience, and rooted tradition. Just as the plant thrives with patience and attention, KOBA nurtures flavors, textures, and experiences that honor heritage while inviting innovation.',
        ],
        'purpose_eyebrow' => 'Purpose',
        'purpose' => 'KOBA exists to turn everyday moments into meaningful rituals. Through beautifully crafted pastries and thoughtfully curated café experiences, we blend precision with warmth, discipline with generosity, and structure with softness.',
        'mission_eyebrow' => 'Mission',
        'mission' => 'To transform everyday moments into ritual, through beautifully crafted pastries, thoughtfully prepared food, and curated café experiences.',
        'vision_eyebrow' => 'Vision',
        'vision' => 'To be Ethiopia’s benchmark for refined patisserie and composed café culture where craftsmanship, elegance, and hospitality set the standard.',
        'values_eyebrow' => 'What we hold to',
        'values_title' => 'What We|*Hold To.*',
        'values' => [
            ['name' => 'Discipline in Craft', 'body' => 'We obsess over the details that matter: the layers of a croissant, the sheen of a glaze, the balance of flavors. Precision isn’t optional; it’s the foundation of every creation.'],
            ['name' => 'Intentional Luxury', 'body' => 'Everything we do is deliberate. No unnecessary decoration, no shortcuts, no filler. Luxury is in restraint, thought, and purpose.'],
            ['name' => 'Warmth Without Compromise', 'body' => 'Refinement doesn’t mean coldness. Every guest is welcomed, every service is thoughtful, and every interaction is human. Elegance and empathy go hand in hand.'],
            ['name' => 'Relentless Improvement', 'body' => 'We never settle. Every pastry, every sip, every service is an opportunity to get better, to refine, to surprise.'],
            ['name' => 'Honest Indulgence', 'body' => 'Our desserts are rich, flavorful, and memorable, never gimmicky, never excessive.'],
        ],
        'creator_eyebrow' => 'The Creator',
        'creator' => 'KOBA crafts with imagination grounded in discipline. Every flavor is composed, every texture layered, every presentation intentional. Beauty is not decoration, it is discipline made visible, an art form you can taste and experience.',
        // The pour: a scroll-driven coffee ritual between the hero and the chapters.
        'pour' => [
            'eyebrow' => 'The Pour',
            'title' => 'A cup of coffee, poured as a ritual.',
            'alt' => 'A cream ceramic cup on its saucer, on a dark wooden table in warm afternoon light, waiting to be filled.',
            'skip' => 'Skip',
            'cue' => 'Addis Ababa · Since 2020',
            'steps' => [
                ['label' => 'The cup', 'title' => 'Every ritual|*begins empty.*', 'body' => 'A clean cup. A quiet table. Nothing hurried, nothing missing — the stillness every KOBA moment begins with.'],
                ['label' => 'The pot', 'title' => 'Patience,|*carried by hand.*', 'body' => 'In Ethiopia, coffee is never simply served. It is brewed slowly and brought to the table with intention — the same patience we give every dough and every glaze.'],
                ['label' => 'The pour', 'title' => 'One deliberate|*pour.*', 'body' => 'A single, unbroken stream from a steady hand. Precision you can watch — the discipline we fold into every layer of a croissant.'],
                ['label' => 'The aroma', 'title' => 'Aroma, before|*the first sip.*', 'body' => 'Details tell the story: warmth rising from the cup, the aroma of morning drifting through the café. Every sense invited.'],
                ['label' => 'The ritual', 'title' => 'An afternoon cup|*becomes a pause.*', 'body' => 'This is what we mean by ritual: the ordinary, made deliberate. It is how KOBA began — and how every visit should feel.'],
            ],
        ],
    ],

    'menu_page' => [
        'eyebrow' => 'The Menu',
        'title' => 'Something for|*Every Moment.*',
        'lede' => 'Breakfast, lunch, pastries, and cakes, prepared in our kitchens across Addis Ababa.',
        'search' => 'Search the menu',
        'search_placeholder' => 'Try “croissant” or “salad”',
        'empty' => 'Nothing matches that yet. Try another word.',
        'results' => ':count matching dishes',
        'count' => ':count dish|:count dishes',
        'sections' => [
            'cakes' => [
                'label' => 'Cakes',
                'line' => 'For celebrations large and quiet.',
                'image' => 'cake-opera-caramel',
                'items' => ['Trio', 'Chocolate Fudge', 'Opera Caramel', 'Vanilla Éclair', 'Cheesecake'],
            ],
            'pastries' => [
                'label' => 'Pastries',
                'line' => 'Laminated in disciplined layers.',
                'image' => 'almond-croissant',
                'items' => ['KOBA Croissant', 'Almond Croissant', 'Pecan Tart', 'Éclair', 'White & Dark Chocolate Muffins', 'Vegetable Focaccia'],
            ],
            'beverages' => [
                'label' => 'Beverages',
                'line' => 'Poured slowly, served with care.',
                'image' => null,
                'items' => ['Espresso & milk coffee', 'Tea', 'Iced coffee', 'Fresh cold drinks', 'Mojito', 'Lime & mint cooler', 'Strawberry cooler'],
            ],
            'chocolates' => [
                'label' => 'Chocolates',
                'line' => 'Rich, dark, and made to delight.',
                'image' => null,
                'items' => ['Dark Chocolate Bar', 'Milk Chocolate Truffle', 'Hot Chocolate', 'Chocolate Fondant', 'Chocolate Éclair', 'Chocolate Brownie'],
            ],
            'breakfast' => [
                'label' => 'Breakfast',
                'line' => 'Morning light into ceremony.',
                'image' => 'croissant',
                'items' => ['Eggs Benedict', 'Omelettes', 'French Toast', 'Fluffy Pancakes', 'Chechebsa', 'KOBA Croissant Sandwich', 'Waffles', 'Ful Medames'],
            ],
            'dishes' => [
                'label' => 'Dishes',
                'line' => 'Stay for lunch. Linger over something warm.',
                'image' => null,
                'items' => ['Honey Garlic Chicken', 'Kung Pao Chicken', 'Beef Bourguignon', 'Tagliatelle Meatballs', 'Beef Lasagna', 'Eggplant Lasagna', 'Thai Nile Perch', 'Fish Cakes', 'Vegetable Curry', 'Chicken Nuggets'],
            ],
        ],
        'drinks_eyebrow' => 'From the bar',
        'drinks_title' => 'Coffee, Tea|*& Cold Drinks.*',
        'drinks_line' => 'Poured slowly, served with care.',
        'drinks' => [
            ['image' => 'drink-macchiato', 'label' => 'Layered espresso'],
            ['image' => 'drink-cappuccino', 'label' => 'Milk coffee'],
            ['image' => 'drink-tea-pour', 'label' => 'Tea, poured to order'],
            ['image' => 'drink-iced-latte', 'label' => 'Iced coffee'],
            ['image' => 'drink-chocolate-pour', 'label' => 'Hot chocolate'],
            ['image' => 'drink-affogato', 'label' => 'Affogato'],
            ['image' => 'drink-mojito', 'label' => 'Lime & mint cooler'],
            ['image' => 'drink-green-mint', 'label' => 'Green mint'],
            ['image' => 'drink-layered', 'label' => 'Layered fresh juice'],
            ['image' => 'drink-strawberry-mojito', 'label' => 'Strawberry cooler'],
        ],
        'cake_cta_title' => 'Planning a celebration?',
        'cake_cta' => 'Order a Cake',
    ],

    'cakes_page' => [
        'eyebrow' => 'Cakes',
        'title' => 'Your Cake.|Your Celebration.|*Your KOBA.*',
        'lede' => 'Every celebration deserves something made with care. From birthdays and anniversaries to graduations, weddings, corporate occasions, and quiet surprises, KOBA creates cakes designed to make the moment memorable.',
        'featured_eyebrow' => 'Featured cakes',
        'featured_title' => 'The Signature|*Five.*',
        'order_this' => 'Order this cake',
        'close' => 'Close',
        'occasions_eyebrow' => 'For every occasion',
        'occasions' => ['Birthdays', 'Anniversaries', 'Graduations', 'Weddings', 'Corporate occasions', 'Quiet surprises'],
        'gallery_eyebrow' => 'From the cake counter',
        'gallery_title' => 'Finished|*by Hand.*',
        'slices_eyebrow' => 'By the slice',
        'slices_title' => 'A Slice Becomes|*Memory.*',
        'steps_eyebrow' => 'How ordering works',
        'steps' => [
            ['title' => 'Choose', 'body' => 'Pick a signature cake or tell us what you have in mind.'],
            ['title' => 'Share the details', 'body' => 'Size, date, and any message or request.'],
            ['title' => 'We confirm', 'body' => 'Our team calls you to confirm every detail.'],
        ],
        'stage_hint' => 'Drag, swipe or use the arrows',
        'stage_prev' => 'Previous cake',
        'stage_next' => 'Next cake',
        'stage_show' => 'Show :name',
        'stage_ring' => 'Handcrafted and finished with intention · Indulgence, never excess · ',

        'layers_eyebrow' => 'Anatomy of a cake',
        'layers_title' => 'Texture. Structure.|*Balance.*',
        'layers_body' => 'A KOBA cake is composed, not assembled. Texture, structure, and flavor are carefully balanced, and every layer is made from scratch.',
        'layers' => [
            ['name' => 'Glaze', 'line' => 'Poured once, flawless, and left untouched.'],
            ['name' => 'Cream', 'line' => 'Whipped to hold its shape, never too sweet.'],
            ['name' => 'Sponge', 'line' => 'Baked level, with a tender crumb.'],
            ['name' => 'Base', 'line' => 'A crisp, buttery foundation that carries the rest.'],
        ],

        'slices_hint' => 'Drag to browse',
        'cta_title' => 'Ready when you are.',
        'cta_body' => 'Tell us the date and the occasion. We will take care of the rest.',
        'cta' => 'Order Your Cake',
    ],

    /*
    | Featured cake catalogue. "image" keys map to config/koba.php.
    | Confirm each photo ↔ name pairing with the KOBA team.
    */
    'cakes' => [
        'trio' => ['name' => 'Trio', 'line' => 'Three textures, set as one composition.', 'image' => 'cake-trio'],
        'chocolate-fudge' => ['name' => 'Chocolate Fudge', 'line' => 'A dark glaze, poured once and left untouched.', 'image' => 'cake-chocolate-fudge'],
        'opera-caramel' => ['name' => 'Opera Caramel', 'line' => 'Fine layers, set level, finished in caramel.', 'image' => 'cake-opera-caramel'],
        'vanilla-eclair' => ['name' => 'Vanilla Éclair', 'line' => 'Quiet vanilla, sealed in chocolate.', 'image' => 'cake-vanilla'],
        'cheesecake' => ['name' => 'Cheesecake', 'line' => 'Baked slowly. Bright on top, buttery at the base.', 'image' => 'cake-cheesecake'],
    ],

    /*
    | Menu cards, keyed by item slug: the "kind" of item, its composition
    | "notes", and one "line" describing it in the KOBA voice. Items are always
    | shown under their real menu name (no invented house names).
    | Compositions are read from the photographs: confirm each with the kitchen.
    */
    'menu_notes' => [
        'trio' => ['kind' => 'Signature cake', 'notes' => ['Chocolate mousse', 'Cocoa velvet', 'Dark chocolate'], 'line' => 'Cocoa velvet, tied in dark chocolate.'],
        'chocolate-fudge' => ['kind' => 'Signature cake', 'notes' => ['Fudge sponge', 'Mirror glaze', 'White chocolate lattice'], 'line' => 'Poured once, then left untouched.'],
        'opera-caramel' => ['kind' => 'Signature cake', 'notes' => ['Almond sponge', 'Coffee cream', 'Caramel glaze'], 'line' => 'Fine layers, sealed in caramel.'],
        'vanilla-eclair' => ['kind' => 'Signature cake', 'notes' => ['Vanilla cream', 'White glaze', 'Chocolate seals'], 'line' => 'Quiet vanilla, sealed in chocolate.'],
        'cheesecake' => ['kind' => 'Signature cake', 'notes' => ['Baked cream cheese', 'Biscuit base', 'Berry glaze'], 'line' => 'Baked slowly, brightened with berries.'],

        'koba-croissant' => ['kind' => 'Viennoiserie', 'notes' => ['Butter', 'Laminated dough'], 'line' => 'A crisp shell, a tender crumb.'],
        'almond-croissant' => ['kind' => 'Viennoiserie', 'notes' => ['Almond cream', 'Toasted almonds', 'Icing sugar'], 'line' => 'Our croissant, filled with almond cream.'],
        'pecan-tart' => ['kind' => 'Tart', 'notes' => ['Shortcrust', 'Pecans', 'Caramel'], 'line' => 'Toasted pecans in deep caramel.'],
        'eclair' => ['kind' => 'Choux', 'notes' => ['Choux', 'Coffee cream', 'Coffee glaze'], 'line' => 'Coffee cream in a crisp choux shell.'],
        'white-dark-chocolate-muffins' => ['kind' => 'Bakery', 'notes' => ['White chocolate', 'Dark chocolate'], 'line' => 'Two chocolates, one generous crumb.'],
        'vegetable-focaccia' => ['kind' => 'Bakery', 'notes' => ['Olive oil', 'Roasted vegetables'], 'line' => 'An open, golden crumb.'],

        'layered-espresso' => ['kind' => 'Coffee', 'notes' => ['Espresso', 'Steamed milk'], 'line' => 'Poured in layers, left to settle.'],
        'milk-coffee' => ['kind' => 'Coffee', 'notes' => ['Espresso', 'Steamed milk'], 'line' => 'A morning ritual, poured by hand.'],
        'tea-poured-to-order' => ['kind' => 'Tea', 'notes' => ['Black tea', 'Milk'], 'line' => 'Black tea with milk, poured to order.'],
        'iced-coffee' => ['kind' => 'Coffee', 'notes' => ['Espresso', 'Milk', 'Ice'], 'line' => 'Smooth, cold, and unhurried.'],
        'hot-chocolate' => ['kind' => 'Chocolate', 'notes' => ['Chocolate sphere', 'Hot milk'], 'line' => 'Melting as you watch.'],
        'affogato' => ['kind' => 'Coffee', 'notes' => ['Espresso', 'Vanilla ice cream'], 'line' => 'Espresso over vanilla ice cream.'],
        'lime-mint-cooler' => ['kind' => 'Cold drink', 'notes' => ['Lime', 'Fresh mint', 'Crushed ice'], 'line' => 'Bright, cold, and clean.'],
        'green-mint' => ['kind' => 'Cold drink', 'notes' => ['Fresh mint'], 'line' => 'Fresh mint, bright and cold.'],
        'layered-fresh-juice' => ['kind' => 'Fresh juice', 'notes' => ['Seasonal fruit'], 'line' => 'Fresh fruit, layered by colour.'],
        'strawberry-cooler' => ['kind' => 'Cold drink', 'notes' => ['Strawberry', 'Mint', 'Ice'], 'line' => 'Strawberry and mint over ice.'],
    ],

    'cart' => [
        'add' => 'Add to cart',
        // The website no longer takes orders: these buttons open the QR menu instead.
        'view_menu' => 'View on our menu',
        'added' => 'Added',
        'mesob_added' => 'Added to your mesob',
        'box_added' => 'Added to your cake box',
        'open' => 'Open your cart',
        'title' => 'Your Cart',
        'empty' => 'Your cart is empty. Add something from the menu.',
        'browse' => 'Browse the Menu',
        'remove' => 'Remove',
        'less' => 'One fewer',
        'more' => 'One more',
        'note' => 'Our team calls to confirm your order, the price, and pickup at your preferred branch.',
        'checkout' => 'Continue to Order',
        'close' => 'Close cart',
        'from_cart' => 'From my cart:',
    ],

    'gallery_cakes' => [
        ['image' => 'cake-opera-chocolate', 'alt' => 'Chocolate opera cake with a piped treble clef'],
        ['image' => 'cake-meringue', 'alt' => 'Layered cake crowned with piped meringue'],
        ['image' => 'cake-red-velvet', 'alt' => 'Red-topped layered cake, sliced'],
        ['image' => 'cake-chocolate-mousse', 'alt' => 'Chocolate mousse cake with cream pearls'],
        ['image' => 'cake-basque', 'alt' => 'Caramelised baked cheesecake'],
        ['image' => 'cake-opera-cocoa', 'alt' => 'Layered chocolate cake dusted with cocoa'],
    ],

    'slices' => [
        ['image' => 'opera-slice', 'alt' => 'Opera slice with a chocolate plaque'],
        ['image' => 'glazed-dome', 'alt' => 'Mirror-glazed dome on a crumble base'],
        ['image' => 'mocha-slice', 'alt' => 'Layered mocha slice'],
        ['image' => 'eclair', 'alt' => 'Glazed éclair with coffee beans'],
        ['image' => 'pecan-tart', 'alt' => 'Slice of pecan tart'],
    ],

    'order' => [
        'eyebrow' => 'Order a Cake',
        'title' => 'Let’s Make It|*Memorable.*',
        'lede' => 'Four short steps. Our team will call you to confirm every detail.',
        'steps' => ['Your Details', 'Your Order', 'Your Request'],
        'review' => 'Review Your Order',
        'review_empty' => 'Not added',
        'fields' => [
            'name' => 'Your name',
            'phone' => 'Phone number',
            'phone_hint' => 'We call to confirm, e.g. +251 9XX XXX XXX',
            'cake' => 'Cake',
            'custom' => 'Something else (I’ll describe it)',
            'size' => 'Size',
            'branch' => 'Preferred branch for pickup',
            'branch_placeholder' => 'Choose a branch',
            'date' => 'Preferred date',
            'date_hint' => 'Choose a date from tomorrow onwards.',
            'notes' => 'Special instructions',
            'notes_hint' => 'Message on the cake, flavour notes, allergies, or design ideas.',
            'items' => 'Your order',
            'qty' => 'Quantity',
        ],
        'sizes' => [
            'small' => 'Small',
            'medium' => 'Medium',
            'large' => 'Large',
            'advise' => 'Not sure, please advise',
        ],
        'items_empty' => 'Your cart is empty. Add a cake below, or browse the menu.',
        'items_required' => 'Add at least one item to your order.',
        'size_required' => 'Choose a size for :item.',
        'custom_title' => 'Something else',
        'custom_name' => 'Described in my request',
        'add_cake' => 'Add a cake',
        'add_another' => 'Add another cake',
        'add_hint' => 'No cake in your order yet. Choose one to add it.',
        'remove' => 'Remove',
        'less' => 'One fewer',
        'more' => 'One more',
        'browse_menu' => 'Browse the menu',
        'back' => 'Back',
        'continue' => 'Continue',
        'edit' => 'Edit',
        'submit' => 'Order My Cake',
        'sending' => 'Sending…',
        'success_title' => 'Thank you.',
        'success_body' => 'Your request has reached us. Our team will call you shortly to confirm the details.',
        'success_again' => 'Order another cake',
        'branch_paused' => ':branch is not taking pre-orders right now. Please choose another branch or call us.',
        'error' => 'Something went wrong. Please try again or call us directly.',
        'step_of' => 'Step :current of :total',
        'aside_title' => 'Prefer to talk?',
        'aside_body' => 'Call any KOBA branch and our team will take your order.',
    ],

    'experience_page' => [
        'eyebrow' => 'The Experience',
        'title' => 'More Than|*a Bakery.*',
        'lede' => 'Great flavors, warm hospitality, and beautiful moments, together.',

        // Coffee & beverages: the third place.
        'bar_eyebrow' => 'The third place',
        'bar_title' => 'A reason|*to connect.*',
        'bar_body' => 'Ethiopian coffee, ethically sourced from trusted local farmers. A place to relax, connect, and stay a while.',
        'bar_ring' => 'Ethiopian coffee · From local farmers · Poured with care · ',
        'bar' => [
            ['name' => 'Espresso', 'image' => 'drink-macchiato'],
            ['name' => 'Pressed coffee', 'image' => 'drink-flat-white'],
            ['name' => 'Specialty brews', 'image' => 'drink-iced-mocha'],
            ['name' => 'Premium teas', 'image' => 'drink-tea-pour'],
            ['name' => 'Juices & mojitos', 'image' => 'drink-pineapple-mojito'],
            ['name' => 'For the little ones', 'image' => 'drink-chocolate-pour'],
        ],

        // Catering & custom orders.
        'cater_eyebrow' => 'We care, we cater',
        'cater_title' => 'You order,|*we cater.*',
        'cater_body' => 'Every celebration deserves exceptional food and impeccable service. We bring KOBA’s table to yours.',
        'cater_events' => 'Plan an event',
        'cater_order' => 'Order a cake',
        'cater' => [
            ['name' => 'Family gatherings', 'line' => 'Fresh artisan pastries and the dishes everyone reaches for.', 'image' => 'bomboloni'],
            ['name' => 'Birthdays', 'line' => 'A handcrafted cake, made for the day.', 'image' => 'cake-red-velvet'],
            ['name' => 'Weddings', 'line' => 'Elegant starters to luxury desserts, served with care.', 'image' => 'cake-vanilla'],
            ['name' => 'Corporate events', 'line' => 'Coffee, pastries, and a complete menu, on time.', 'image' => 'croissant'],
        ],

        // Earlier sections, archived in site/partials/experience-classic.
        'intro_eyebrow' => 'The Ritual',
        'intro_title' => 'Every Moment Composed.|*Every Sense Invited.*',
        'intro_body' => 'Koba is the Ethiopian name for the ensete plant: patient, resilient, rooted in tradition. We bring the same patience to every table: a morning croissant becomes a ceremony, an afternoon espresso becomes a pause, a slice of cake becomes memory.',
        'intro_facts' => [
            ['value' => '2020', 'label' => 'Founded in Addis Ababa'],
            ['value' => '04', 'label' => 'Cafés across the city'],
            ['value' => '100%', 'label' => 'Made from scratch'],
        ],

        'day_eyebrow' => 'A day at KOBA',
        'day_hint' => 'Scroll to move through the day',
        'day_hint_phone' => 'Scroll through the day',
        'day_swipe' => 'Swipe through the day',
        'day_shuffle' => 'Shuffle the photos',
        'day' => [
            ['time' => 'Morning', 'hour' => '07:00', 'title' => 'Morning light|*into ceremony.*', 'body' => 'Come for your morning coffee and pastry. The crack of a croissant, the aroma of morning drifting through the café.', 'images' => ['croissant', 'drink-flat-white', 'almond-croissant']],
            ['time' => 'Afternoon', 'hour' => '14:00', 'title' => 'Afternoon pause|*into ritual.*', 'body' => 'Stay for lunch. Meet your friends. Let an espresso become a pause, or a pot of tea become a conversation.', 'images' => ['drink-tea-pour', 'opera-slice', 'drink-iced-mocha']],
            ['time' => 'Evening', 'hour' => '20:00', 'title' => 'Evening indulgence|*into memory.*', 'body' => 'Bring your family. Celebrate something special. Or simply give yourself a moment to enjoy something delicious.', 'images' => ['glazed-dome', 'drink-chocolate-pour', 'cake-chocolate-mousse']],
        ],

        'senses_eyebrow' => 'Five senses',
        'senses_title' => 'Details Tell|*the Story.*',
        'senses_body' => 'Indulgence is never excess. It is thought, precision, and delight in every bite, sip, and glance.',
        'senses' => [
            ['name' => 'Sight', 'line' => 'The shimmer of glaze, the curve of a plate.', 'image' => 'eclair'],
            ['name' => 'Sound', 'line' => 'The crack of a croissant, laminated in disciplined layers.', 'image' => 'craft-crumb'],
            ['name' => 'Scent', 'line' => 'The aroma of morning drifting through the café.', 'image' => 'drink-cappuccino'],
            ['name' => 'Taste', 'line' => 'Flavor is a language of patience, choice, and care.', 'image' => 'pecan-tart'],
            ['name' => 'Touch', 'line' => 'A space that holds you, and room to stay a while.', 'image' => 'drink-iced-latte-terrace'],
        ],

        'atmosphere_eyebrow' => 'Atmosphere',
        'atmosphere_title' => 'Warm wood.|Green leaves.|*Quiet light.*',
        'atmosphere_body' => 'Every KOBA is composed with the same calm presence: natural textures, generous light, and room to stay a while.',
        'atmosphere_hint' => 'Drag to turn',

        'hospitality_eyebrow' => 'Hospitality',
        'hospitality' => 'Warmth is essential: a barista who remembers, a space that holds you, humanity folded into refinement.',
        'hospitality_sign' => 'From the KOBA manifesto',

        'craft_eyebrow' => 'Behind the counter',
        'craft_title' => 'Slow,|*thoughtful baking.*',
        'craft_body' => 'We honor the art of slow, thoughtful baking, never rushed, never forced. Each product is given the time and care it deserves, creating moments that comfort, restore, and quiet the mind.',
        'craft_steps' => [
            ['name' => 'Fold', 'line' => 'Butter folded into dough, layer by layer.', 'image' => 'craft-lamination'],
            ['name' => 'Proof', 'line' => 'Time given freely, never forced.', 'image' => 'craft-crumb'],
            ['name' => 'Glaze', 'line' => 'A mirror finish, poured once.', 'image' => 'craft-glaze'],
            ['name' => 'Toast', 'line' => 'Almonds roasted to an even gold.', 'image' => 'craft-almond'],
            ['name' => 'Dust', 'line' => 'A quiet veil of sugar.', 'image' => 'craft-dusting'],
            ['name' => 'Finish', 'line' => 'Every detail placed by hand.', 'image' => 'craft-finish'],
        ],
    ],

    'locations_page' => [
        'eyebrow' => 'Locations',
        'title' => 'Find Your|*KOBA.*',
        'lede' => 'Four cafés across Addis Ababa. One standard of craft and warmth.',
    ],

    'contact' => [
        'eyebrow' => 'Contact',
        'title' => 'Let’s|*Talk.*',
        'lede' => 'Questions, events, corporate orders, or a kind word. We would love to hear from you.',
        'by_phone' => 'By phone',
        'by_email' => 'By email',
        'form_title' => 'Send us a note',
        'fields' => [
            'name' => 'Your name',
            'email' => 'Email',
            'phone' => 'Phone (optional)',
            'topic' => 'Topic',
            'branch' => 'Branch (optional)',
            'message' => 'Message',
        ],
        'topics' => [
            'general' => 'General question',
            'cakes' => 'Cakes & celebrations',
            'events' => 'Events & corporate',
            'feedback' => 'Feedback',
        ],
        'any_branch' => 'Any branch',
        'submit' => 'Send Message',
        'sending' => 'Sending…',
        'success_title' => 'Thank you.',
        'success_body' => 'Your message has reached us. We will reply soon.',
        'error' => 'Something went wrong. Please try again or email us directly.',
        'cake_hint' => 'Ordering a cake?',
        'cake_hint_cta' => 'Use the cake order form',
    ],
];
