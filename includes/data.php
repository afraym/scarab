<?php

function trip_rates(): array
{
    return [
        'boats' => [
            'standard' => 160,
            'luxury' => 230,
            'dahabiya' => 380,
            'sandal' => 210,
            'felucca' => 55,
        ],
        'day' => [
            'monuments' => 95,
            'desert' => 140,
            'activities' => 80,
            'journey' => 220,
        ],
        'activities' => [
            'balloon' => 130,
            'quad' => 55,
            'camel' => 40,
            'horse' => 65,
            'snorkel' => 110,
            'sunset' => 30,
            'soundlight' => 45,
        ],
        'child_rate' => 0.5,
    ];
}

function boat_options(): array
{
    return [
        'standard' => 'Standard 5-star ship',
        'luxury' => 'Luxury ship',
        'dahabiya' => 'Dahabiya',
        'sandal' => 'Sandal',
        'felucca' => 'Felucca',
    ];
}

function style_options(): array
{
    return [
        'cruise' => ['Nile cruise', 'A ship, dahabiya, sandal, or felucca'],
        'monuments' => ['Monuments', 'Cairo, Luxor, and Aswan with a guide'],
        'desert' => ['Desert & safari', 'Oases, camps, and open sand'],
        'activities' => ['Activities', 'One day, or a set of add-ons'],
        'journey' => ['Full journey', 'River, temples, and desert together'],
    ];
}

function destination_options(): array
{
    return [
        'cairo' => 'Cairo',
        'luxor' => 'Luxor',
        'aswan' => 'Aswan',
        'bahariya' => 'Bahariya',
        'farafra' => 'White Desert',
        'siwa' => 'Siwa',
        'hurghada' => 'Red Sea',
    ];
}

function addon_activities(): array
{
    $rates = trip_rates()['activities'];
    $meta = [
        'balloon' => ['Sunrise balloon over Luxor', 'About an hour above the West Bank at dawn.'],
        'quad' => ['Desert quad bike', 'A guided hour on the sand beyond the city edge.'],
        'camel' => ['Camel at the plateau', 'A short ride with the pyramids in view.'],
        'horse' => ['Horse at Giza', 'Early morning, before the coaches arrive.'],
        'snorkel' => ['Red Sea snorkel day', 'A boat day from Hurghada when the route allows it.'],
        'sunset' => ['Felucca sunset', 'An hour on the Nile in Aswan or Luxor.'],
        'soundlight' => ['Sound and Light', 'An evening at Karnak or the Giza plateau.'],
    ];
    $out = [];
    foreach ($meta as $id => $info) {
        $out[] = [
            'id' => $id,
            'label' => $info[0],
            'note' => $info[1],
            'price' => $rates[$id],
        ];
    }
    return $out;
}

function estimate_trip(array $in): array
{
    $rates = trip_rates();
    $style = $in['style'] ?? 'journey';
    $boat = $in['boat'] ?? 'luxury';
    $days = max(1, (int) ($in['days'] ?? 1));
    $adults = max(1, (int) ($in['adults'] ?? 1));
    $children = max(0, (int) ($in['children'] ?? 0));
    $lines = [];
    $pp = 0;
    if ($style === 'cruise') {
        $nightly = $rates['boats'][$boat] ?? $rates['boats']['luxury'];
        $nights = max(1, $days - 1);
        $pp += $nightly * $nights;
        $lines[] = [(boat_options()[$boat] ?? 'Cruise') . " · {$nights} nights", $nightly * $nights];
    } else {
        $daily = $rates['day'][$style] ?? $rates['day']['journey'];
        $pp += $daily * $days;
        $label = style_options()[$style][0] ?? 'Journey';
        $lines[] = [$label . " · {$days} days", $daily * $days];
    }
    $names = [];
    foreach (addon_activities() as $activity) {
        $names[$activity['id']] = $activity['label'];
    }
    foreach ($in['activities'] ?? [] as $id) {
        if (!isset($rates['activities'][$id])) {
            continue;
        }
        $pp += $rates['activities'][$id];
        $lines[] = [$names[$id] ?? $id, $rates['activities'][$id]];
    }
    $total = (int) round($pp * $adults + $pp * $rates['child_rate'] * $children);
    return [
        'pp' => (int) round($pp),
        'total' => $total,
        'lines' => $lines,
        'adults' => $adults,
        'children' => $children,
        'days' => $days,
    ];
}

function tours(): array
{
    return [
        [
            'slug' => 'luxury-nile-luxor-aswan',
            'title' => 'Luxury Nile Cruise: Luxor to Aswan',
            'days_label' => '7 Days',
            'days' => 7,
            'price' => 850,
            'image' => 'assets/images/cruise.jpg',
            'category' => 'nile',
            'boat' => 'luxury',
            'places' => ['luxor', 'aswan', 'nile'],
            'featured' => true,
            'home_order' => 1,
            'summary' => 'A smaller luxury ship between Luxor and Aswan, with Karnak, the West Bank, Edfu, Kom Ombo, and Philae.',
            'highlights' => ['Boutique ship, not a floating hotel of 150 cabins', 'Egyptologist on board', 'Sunrise at the Valley of the Kings', 'Philae by motorboat'],
            'included' => ['6 nights on the ship', 'Guided temple visits on the route', 'Full board on board', 'Esna, Edfu, and Kom Ombo'],
            'excluded' => ['International flights', 'Abu Simbel, unless added', 'Drinks beyond the house selection', 'Tips'],
            'itinerary' => [
                ['Luxor, east bank', 'Karnak and Luxor Temple, then embark.'],
                ['Luxor, west bank', 'Valley of the Kings, Hatshepsut, and the Colossi of Memnon.'],
                ['Sail', 'A quiet day on deck through the green edge of the river.'],
                ['Edfu', 'The Temple of Horus, often before the large ships crowd the quay.'],
                ['Kom Ombo and Aswan', 'The double temple, then the Unfinished Obelisk and a felucca by Elephantine.'],
                ['Philae', 'Philae Temple and the High Dam, with the evening in Aswan.'],
                ['Departure', 'Disembark after breakfast. Abu Simbel can be added at dawn.'],
            ],
            'preset' => ['style' => 'cruise', 'boat' => 'luxury', 'days' => 7, 'destinations' => ['luxor', 'aswan']],
        ],
        [
            'slug' => 'pyramids-sphinx',
            'title' => 'Ancient Wonders: Pyramids & Sphinx',
            'days_label' => 'Full Day',
            'days' => 1,
            'price' => 150,
            'image' => 'assets/images/pyramids.jpg',
            'category' => 'monuments',
            'boat' => '',
            'places' => ['cairo'],
            'featured' => true,
            'home_order' => 2,
            'summary' => 'The Giza plateau with a guide: Khufu, Khafre, Menkaure, and the Sphinx, paced so you are not herded.',
            'highlights' => ['Licensed Egyptologist', 'Time at the Sphinx without a rush', 'Optional entry inside the Great Pyramid', 'Camel or horse only if you want it'],
            'included' => ['Guide', 'Plateau entrance', 'Private car in Cairo', 'Bottled water'],
            'excluded' => ['Inside the Great Pyramid', 'Grand Egyptian Museum ticket', 'Lunch'],
            'itinerary' => [
                ['Morning on the plateau', 'The three pyramids first, while the light is still kind.'],
                ['The Sphinx', 'The valley temple and the Sphinx enclosure.'],
                ['If you want more', 'A short stop at the panoramic point, or continue to Saqqara.'],
            ],
            'preset' => ['style' => 'monuments', 'boat' => 'luxury', 'days' => 1, 'destinations' => ['cairo']],
        ],
        [
            'slug' => 'cairo-luxor',
            'title' => 'Historical Exploration: Cairo & Luxor',
            'days_label' => '5 Days',
            'days' => 5,
            'price' => 650,
            'image' => 'assets/images/cairo.jpg',
            'category' => 'journey',
            'boat' => '',
            'places' => ['cairo', 'luxor'],
            'featured' => true,
            'home_order' => 3,
            'summary' => 'Two days in Cairo for the pyramids and the museum, then Luxor on both banks of the river.',
            'highlights' => ['Giza and the Grand Egyptian Museum', 'Islamic Cairo if you want the city, not only the stones', 'Both banks of Luxor', 'Domestic flight Cairo to Luxor'],
            'included' => ['4 nights in central hotels', 'Guides and private cars', 'Domestic flight', 'Listed entrances'],
            'excluded' => ['International flights', 'Nile cruise cabin', 'Most meals in Cairo'],
            'itinerary' => [
                ['Cairo', 'Arrival and the citadel view over the city, if the flight lands in time.'],
                ['Giza', 'Pyramids, Sphinx, and the Grand Egyptian Museum.'],
                ['To Luxor', 'Morning flight. Karnak in the afternoon, Luxor Temple after dark.'],
                ['West Bank', 'Valley of the Kings, Hatshepsut, and a slower stop at Medinet Habu if the heat allows.'],
                ['Departure', 'A last hour in the souk, or the flight home.'],
            ],
            'preset' => ['style' => 'journey', 'boat' => 'luxury', 'days' => 5, 'destinations' => ['cairo', 'luxor']],
        ],
        [
            'slug' => 'dahabiya-private',
            'title' => 'Dahabiya Private Nile Cruise',
            'days_label' => '5 Days',
            'days' => 5,
            'price' => 1200,
            'image' => 'assets/images/dahabiya.jpg',
            'category' => 'nile',
            'boat' => 'dahabiya',
            'places' => ['luxor', 'aswan', 'nile'],
            'featured' => true,
            'home_order' => 4,
            'summary' => 'A private sailing boat for your group. The wind sets the pace, and the quay is yours.',
            'highlights' => ['Charter for one group', 'Deck dining', 'Stops the large ships skip', 'Cabins with private baths'],
            'included' => ['4 nights on the dahabiya', 'Private guide', 'Meals on board', 'Temple tickets on the sailing route'],
            'excluded' => ['Flights into Luxor or Aswan', 'A minimum may apply if the boat is not filled', 'Tips'],
            'itinerary' => [
                ['Embark at Esna or Luxor', 'Settle in, then sail when the bridge and the wind allow.'],
                ['El Kab or Gebel el-Silsila', 'Smaller sites, with the afternoon on deck.'],
                ['Edfu', 'Horus temple without sharing the visit with three coach groups.'],
                ['Kom Ombo', 'Arrival toward evening, when the riverfront is quieter.'],
                ['Aswan', 'Disembark. Philae can be added the same morning.'],
            ],
            'preset' => ['style' => 'cruise', 'boat' => 'dahabiya', 'days' => 5, 'destinations' => ['luxor', 'aswan']],
        ],
        [
            'slug' => 'standard-nile-cruise',
            'title' => 'Standard Nile Cruise: Luxor to Aswan',
            'days_label' => '5 Days',
            'days' => 5,
            'price' => 480,
            'image' => 'assets/images/cruise.jpg',
            'category' => 'nile',
            'boat' => 'standard',
            'places' => ['luxor', 'aswan', 'nile'],
            'featured' => false,
            'home_order' => 9,
            'summary' => 'A classic 5-star ship on the Luxor–Aswan run: pools, a large sundeck, and the main temples.',
            'highlights' => ['Comfortable cabins', 'Full board', 'East and West Bank of Luxor', 'Edfu, Kom Ombo, Philae'],
            'included' => ['4 nights on board', 'Guided visits', 'Most meals', 'Transfers in Luxor and Aswan'],
            'excluded' => ['Flights', 'Abu Simbel', 'Tips and drinks'],
            'itinerary' => [
                ['Luxor', 'Karnak, Luxor Temple, embark.'],
                ['West Bank', 'Valley of the Kings and Hatshepsut, then sail.'],
                ['Edfu and Kom Ombo', 'Two temples and a long afternoon on deck.'],
                ['Aswan', 'Philae, the High Dam, and a felucca.'],
                ['Departure', 'Breakfast and disembark.'],
            ],
            'preset' => ['style' => 'cruise', 'boat' => 'standard', 'days' => 5, 'destinations' => ['luxor', 'aswan']],
        ],
        [
            'slug' => 'sandal-sail',
            'title' => 'Sandal Sail: Esna to Aswan',
            'days_label' => '4 Days',
            'days' => 4,
            'price' => 760,
            'image' => 'assets/images/sandal.jpg',
            'category' => 'nile',
            'boat' => 'sandal',
            'places' => ['luxor', 'aswan', 'nile'],
            'featured' => false,
            'home_order' => 9,
            'summary' => 'The traditional two-masted cargo boat, refitted for a small group. Simpler than a dahabiya, quieter than a ship.',
            'highlights' => ['Two masts and a wide deck', 'Small group', 'River villages the ships pass', 'Cabin or deck-sleeping by request'],
            'included' => ['3 nights', 'Meals on board', 'Guide for Edfu and Kom Ombo', 'Transfers from Luxor or Esna'],
            'excluded' => ['Flights', 'Philae ticket unless added', 'Tips'],
            'itinerary' => [
                ['Esna', 'Meet the boat above the lock when we can, and sail.'],
                ['The quiet stretch', 'Deck, riverbank walks, and a small temple stop.'],
                ['Edfu and Kom Ombo', 'The two great Ptolemaic temples.'],
                ['Aswan', 'Morning arrival and disembark.'],
            ],
            'preset' => ['style' => 'cruise', 'boat' => 'sandal', 'days' => 4, 'destinations' => ['luxor', 'aswan']],
        ],
        [
            'slug' => 'aswan-felucca-nights',
            'title' => 'Aswan Felucca Nights',
            'days_label' => '2 Days',
            'days' => 2,
            'price' => 190,
            'image' => 'assets/images/felucca.jpg',
            'category' => 'nile',
            'boat' => 'felucca',
            'places' => ['aswan', 'nile'],
            'featured' => false,
            'home_order' => 9,
            'summary' => 'One night under the sail, on the islands north of Aswan. Mattresses on deck, tea, and a sky with no city light.',
            'highlights' => ['Lateen sail', 'Night on the river', 'A Nubian breakfast', 'Easy to add after any cruise'],
            'included' => ['Felucca and captain', 'Dinner and breakfast', 'Mattresses and blankets', 'Transfer back to Aswan'],
            'excluded' => ['Hotel night before', 'Philae', 'Cabin with a private bath — a felucca does not have one'],
            'itinerary' => [
                ['Afternoon sail', 'Leave Aswan and drift toward the islands.'],
                ['Morning return', 'Tea at sunrise, then back to the corniche.'],
            ],
            'preset' => ['style' => 'cruise', 'boat' => 'felucca', 'days' => 2, 'destinations' => ['aswan'], 'activities' => ['sunset']],
        ],
        [
            'slug' => 'white-desert-camp',
            'title' => 'White Desert Camp',
            'days_label' => '2 Days',
            'days' => 2,
            'price' => 260,
            'image' => 'assets/images/desert.jpg',
            'category' => 'desert',
            'boat' => '',
            'places' => ['desert', 'bahariya', 'farafra'],
            'featured' => false,
            'home_order' => 9,
            'summary' => 'From Bahariya through the Black Desert to a night among the chalk rocks of the White Desert.',
            'highlights' => ['4x4 and a desert guide', 'Camp under the formations', 'Black Desert and Crystal Mountain on the way', 'Dinner by the fire'],
            'included' => ['Transport from Bahariya', 'Camp, dinner, breakfast', 'Bedouin guide', 'Park fees'],
            'excluded' => ['Cairo to Bahariya', 'Sleeping bag upgrade if you want one', 'Personal drinks'],
            'itinerary' => [
                ['Into the desert', 'Black Desert, a short valley walk, then camp before dark.'],
                ['White Desert at sunrise', 'A slow morning in the chalk, then back toward Bahariya.'],
            ],
            'preset' => ['style' => 'desert', 'boat' => 'luxury', 'days' => 2, 'destinations' => ['bahariya', 'farafra']],
        ],
        [
            'slug' => 'siwa-oasis',
            'title' => 'Siwa Oasis',
            'days_label' => '4 Days',
            'days' => 4,
            'price' => 640,
            'image' => 'assets/images/desert.jpg',
            'category' => 'desert',
            'boat' => '',
            'places' => ['desert', 'siwa'],
            'featured' => false,
            'home_order' => 9,
            'summary' => 'The western oasis: Cleopatra spring, the temple of the oracle, and the Great Sand Sea at the edge of the palm gardens.',
            'highlights' => ['Oracle of Amun', 'Salt lakes', 'A sunset in the dunes', 'Time in the town, not only the viewpoints'],
            'included' => ['3 nights in Siwa', 'Local guide and jeep', 'Oasis visits', 'One sand-sea sunset'],
            'excluded' => ['The long drive or bus from Cairo', 'Most meals', 'A private camp in the sand sea, unless requested'],
            'itinerary' => [
                ['The road', 'A long day west from Cairo or Marsa Matruh.'],
                ['The oasis', 'Shali fortress, the springs, and the oracle temple.'],
                ['Sand sea', 'Jeep to the dunes and back before dark.'],
                ['Return', 'Morning in the gardens, then the road east.'],
            ],
            'preset' => ['style' => 'desert', 'boat' => 'luxury', 'days' => 4, 'destinations' => ['siwa']],
        ],
        [
            'slug' => 'classic-egypt',
            'title' => 'Classic Egypt: Cairo, Luxor & Aswan',
            'days_label' => '8 Days',
            'days' => 8,
            'price' => 1490,
            'image' => 'assets/images/karnak.jpg',
            'category' => 'journey',
            'boat' => 'luxury',
            'places' => ['cairo', 'luxor', 'aswan', 'nile'],
            'featured' => false,
            'home_order' => 9,
            'summary' => 'The route most first visits need: Cairo, a Nile cruise, and enough hours in Aswan that Abu Simbel is not an afterthought.',
            'highlights' => ['Pyramids and the museum', 'Cruise Luxor to Aswan', 'Philae and a felucca', 'Optional Abu Simbel at dawn'],
            'included' => ['Hotels and cruise', 'Guides and cars', 'Domestic flights', 'Main tickets'],
            'excluded' => ['International flights', 'Abu Simbel flight unless added', 'Tips'],
            'itinerary' => [
                ['Cairo', 'Arrival.'],
                ['Giza', 'Plateau and museum.'],
                ['Luxor', 'Flight south. Karnak and Luxor Temple. Embark.'],
                ['West Bank', 'Valley of the Kings and Hatshepsut.'],
                ['Sail', 'Edfu.'],
                ['Kom Ombo and Aswan', 'Arrive in Aswan.'],
                ['Aswan', 'Philae. Abu Simbel if you take the dawn option.'],
                ['Home', 'Flight north, or a desert night if the trip grows.'],
            ],
            'preset' => ['style' => 'journey', 'boat' => 'luxury', 'days' => 8, 'destinations' => ['cairo', 'luxor', 'aswan']],
        ],
    ];
}

function featured_tours(): array
{
    $items = array_values(array_filter(tours(), function ($tour) {
        return !empty($tour['featured']);
    }));
    usort($items, function ($a, $b) {
        return ($a['home_order'] ?? 99) <=> ($b['home_order'] ?? 99);
    });
    return $items;
}

function cruise_types(): array
{
    return [
        'standard' => [
            'title' => 'Standard & Luxury Cruises',
            'lead' => 'Floating hotels on the Luxor–Aswan run. Standard ships are comfortable and social. Luxury ships are smaller, with better cabins and a slower dining room.',
            'image' => 'assets/images/cruise.jpg',
            'boats' => ['standard', 'luxury'],
            'points' => [
                'Standard suits first-time visitors who want the famous temples, a pool, and a fixed timetable.',
                'Luxury suits couples and small families who would rather not share the deck with two hundred people.',
                'Both sail the same river: Karnak, the West Bank, Edfu, Kom Ombo, Philae.',
                'Abu Simbel is almost always an extra dawn, by road or by air from Aswan.',
            ],
        ],
        'dahabiya' => [
            'title' => 'Dahabiya',
            'lead' => 'A private sailboat with cabins. The group is yours, the table is yours, and the captain waits for the wind instead of a loudspeaker schedule.',
            'image' => 'assets/images/dahabiya.jpg',
            'boats' => ['dahabiya'],
            'points' => [
                'Usually chartered by one family or a group of friends.',
                'An engine is there for the locks and a dead calm, not for the whole week.',
                'You can stop at Gebel el-Silsila and El Kab, which the big ships pass.',
                'A short dahabiya has a boat minimum. We say so before you reserve.',
            ],
        ],
        'sandal' => [
            'title' => 'Sandal',
            'lead' => 'The old cargo boat of the Nile: two masts, a broad deck, and fewer cabins than a dahabiya. It sits between a felucca and a private yacht.',
            'image' => 'assets/images/sandal.jpg',
            'boats' => ['sandal'],
            'points' => [
                'Best if you want to sail and do not need a plunge pool.',
                'Shared or private, depending on the week.',
                'The stretch above Esna is the sweet part, once you are past the lock.',
                'Bathrooms are real, but the boat is still a boat. Pack soft bags.',
            ],
        ],
        'felucca' => [
            'title' => 'Felucca',
            'lead' => 'The small lateen-sail boat you see on every corniche. An hour at sunset, or a night on deck among the islands of Aswan.',
            'image' => 'assets/images/felucca.jpg',
            'boats' => ['felucca'],
            'points' => [
                'There is no private cabin. You sleep on deck if you stay the night.',
                'Perfect after a cruise, when you want the river without another temple.',
                'In Aswan the water is wide and the islands break the wind.',
                'We do not sell a felucca as a luxury cruise. It is the other pleasure.',
            ],
        ],
    ];
}

function monuments(): array
{
    return [
        ['slug' => 'giza-plateau', 'title' => 'Giza Plateau', 'region' => 'cairo', 'place' => 'Cairo', 'image' => 'assets/images/pyramids.jpg', 'summary' => 'The three pyramids of Khufu, Khafre, and Menkaure, still sitting on the rock they were built from.', 'see' => ['Walk the east face of Khufu before you decide on the interior climb.', 'Khafre still keeps limestone near the top. That is the one that looks finished.', 'The panorama point south of Menkaure is worth ten minutes.'], 'tips' => ['Go at opening if you can.', 'Inside the Great Pyramid is a separate ticket and a cramped climb. Skip it if you are claustrophobic.', 'Say no to unofficial guides at the gate.']],
        ['slug' => 'great-sphinx', 'title' => 'The Great Sphinx', 'region' => 'cairo', 'place' => 'Cairo', 'image' => 'assets/images/pyramids.jpg', 'summary' => 'The limestone guardian below Khafre, seen properly from the enclosure floor, not only from the road.', 'see' => ['The valley temple beside it.', 'The dream stele between the paws, from the viewing line.', 'How small the enclosure feels once you are inside it.'], 'tips' => ['It is included with the plateau ticket.', 'Midday light flattens the face. Morning is kinder.']],
        ['slug' => 'grand-egyptian-museum', 'title' => 'Grand Egyptian Museum', 'region' => 'cairo', 'place' => 'Giza', 'image' => 'assets/images/cairo.jpg', 'summary' => 'The new home of the royal collection, a short drive from the plateau. Give it half a day, not a hallway sprint.', 'see' => ['The colossal Ramses in the atrium.', 'Tutankhamun’s objects, if that gallery is the one you came for.', 'One dynasty done properly beats twelve dynasties rushed.'], 'tips' => ['Buy the timed entry before you fly.', 'Do the museum and the plateau on different parts of the day. Both in one breathless morning is how people stop seeing.']],
        ['slug' => 'citadel-muhammad-ali', 'title' => 'Cairo Citadel', 'region' => 'cairo', 'place' => 'Cairo', 'image' => 'assets/images/cairo.jpg', 'summary' => 'Saladin’s hill, and the Mosque of Muhammad Ali above the old city.', 'see' => ['The courtyard and the alabaster cladding.', 'The view to the Mokattam and to Ibn Tulun.', 'A walk down toward Sultan Hassan if your legs agree.'], 'tips' => ['Shoulders and knees covered for the mosque.', 'Friday noon is prayer, not a sightseeing hour.']],
        ['slug' => 'karnak', 'title' => 'Karnak', 'region' => 'luxor', 'place' => 'Luxor', 'image' => 'assets/images/karnak.jpg', 'summary' => 'The largest religious complex of ancient Egypt. The hypostyle hall is the reason people come back.', 'see' => ['The great court and the ram sphinxes.', 'The hypostyle, slowly.', 'The sacred lake at the end, when you need shade.'], 'tips' => ['Late afternoon is the kind light.', 'A guide earns their fee here. Without one it is a forest of columns.']],
        ['slug' => 'luxor-temple', 'title' => 'Luxor Temple', 'region' => 'luxor', 'place' => 'Luxor', 'image' => 'assets/images/karnak.jpg', 'summary' => 'The temple in the town, lit at night, still attached to the avenue that once ran all the way to Karnak.', 'see' => ['The pylon of Ramses II.', 'The mosque of Abu el-Haggag built into the living temple.', 'The avenue of sphinxes toward the town.'], 'tips' => ['Visit after dusk.', 'It pairs with Karnak on the same day if you do Karnak in the afternoon.']],
        ['slug' => 'valley-of-the-kings', 'title' => 'Valley of the Kings', 'region' => 'luxor', 'place' => 'West Bank', 'image' => 'assets/images/valley.jpg', 'summary' => 'The royal cemetery hidden in a dry valley. Your ticket covers a set of tombs. Which ones are open changes.', 'see' => ['Three tombs chosen that morning, not a list memorized a year ago.', 'Seti I or Tutankhamun only if the extra ticket feels worth it to you.', 'Hatshepsut’s temple on the way out, in the cliff opposite.'], 'tips' => ['Start early. The valley has no mercy after 10.', 'Photography rules change by tomb. Ask at the door.']],
        ['slug' => 'hatshepsut', 'title' => 'Temple of Hatshepsut', 'region' => 'luxor', 'place' => 'West Bank', 'image' => 'assets/images/valley.jpg', 'summary' => 'Terraces cut into the cliff at Deir el-Bahari, built by the woman who ruled as king.', 'see' => ['The middle terrace colonnade.', 'The reliefs of the expedition to Punt.', 'The cliff line above the temple, which is half the picture.'], 'tips' => ['Combine it with the Valley, not with a third huge site, if the day is hot.']],
        ['slug' => 'edfu', 'title' => 'Temple of Edfu', 'region' => 'nile', 'place' => 'Edfu', 'image' => 'assets/images/karnak.jpg', 'summary' => 'The best-preserved Ptolemaic temple in Egypt, dedicated to Horus. Cruise ships stop here for a reason.', 'see' => ['The pylon and the guardian falcons.', 'The hypostyle.', 'The inner sanctuary and the nilometer.'], 'tips' => ['Arriving with a dahabiya, before the ship convoys, changes the visit.']],
        ['slug' => 'kom-ombo', 'title' => 'Kom Ombo', 'region' => 'nile', 'place' => 'Kom Ombo', 'image' => 'assets/images/cruise.jpg', 'summary' => 'A temple split between two gods, Sobek and Haroeris, on a bend where the crocodiles used to lie.', 'see' => ['The double entrance.', 'The crocodile museum beside it if you like the odd detail.', 'The river from the temple terrace.'], 'tips' => ['Sunset visits are the ones people remember.']],
        ['slug' => 'philae', 'title' => 'Philae', 'region' => 'aswan', 'place' => 'Aswan', 'image' => 'assets/images/aswan.jpg', 'summary' => 'The temple of Isis, moved stone by stone to Agilkia when the High Dam flooded its island.', 'see' => ['The approach by boat. That is part of the temple.', 'The kiosk of Trajan.', 'The birth house.'], 'tips' => ['Go in the morning, or stay for the sound and light if you like that kind of evening.']],
        ['slug' => 'abu-simbel', 'title' => 'Abu Simbel', 'region' => 'aswan', 'place' => 'Abu Simbel', 'image' => 'assets/images/abu-simbel.jpg', 'summary' => 'Ramses II’s great temple and the smaller temple of Nefertari, rescued from Lake Nasser and still aimed at the sunrise.', 'see' => ['The four colossi.', 'The inner sanctuary.', 'Nefertari’s temple next door, which people skip and should not.'], 'tips' => ['It is about 280 km south of Aswan. A dawn convoy by road, or a flight.', 'If you only have one extra day in the south, this is the day.']],
    ];
}

function itineraries(): array
{
    return [
        ['slug' => 'classic-egypt', 'title' => 'Classic Egypt', 'kind' => 'multi', 'days' => '8 days', 'image' => 'assets/images/karnak.jpg', 'summary' => 'Cairo, a cruise, Aswan. The first-visit route with the rushing taken out.', 'tour' => 'classic-egypt', 'days_plan' => [
            ['Cairo', 'Land, settle, and an easy evening if you want the river in the capital.'],
            ['Giza', 'Plateau in the morning, museum after lunch.'],
            ['Luxor', 'Fly south. Karnak, then the ship.'],
            ['West Bank', 'Kings, Hatshepsut, sail at lunch.'],
            ['The river', 'Edfu.'],
            ['Aswan', 'Kom Ombo on the way in. Evening felucca.'],
            ['Philae', 'Temple of Isis. Abu Simbel only if you have asked for the dawn.'],
            ['North', 'Fly to Cairo and onward, or stay.'],
        ]],
        ['slug' => 'nile-in-comfort', 'title' => 'Nile in Comfort', 'kind' => 'multi', 'days' => '7 days', 'image' => 'assets/images/cruise.jpg', 'summary' => 'A luxury ship and nothing else pulling at the week. For people who came for the river.', 'tour' => 'luxury-nile-luxor-aswan', 'days_plan' => [
            ['Luxor', 'Arrive and embark.'],
            ['East bank', 'Karnak and Luxor Temple.'],
            ['West bank', 'The valley at opening time.'],
            ['Sailing', 'Deck, and Esna if the lock is kind.'],
            ['Edfu', 'Horus.'],
            ['Aswan', 'Kom Ombo, then the corniche.'],
            ['Philae', 'Disembark after the island temple.'],
        ]],
        ['slug' => 'private-sail', 'title' => 'Private Sail', 'kind' => 'multi', 'days' => '5 days', 'image' => 'assets/images/dahabiya.jpg', 'summary' => 'A dahabiya for one group, with the smaller temples the ships do not bother to stop for.', 'tour' => 'dahabiya-private', 'days_plan' => [
            ['Embark', 'Esna or Luxor, depending on the water.'],
            ['Small sites', 'El Kab or a riverbank stop.'],
            ['Edfu', 'Early, before the quay fills.'],
            ['Kom Ombo', 'Late light.'],
            ['Aswan', 'Leave the boat. Philae if you still want a temple.'],
        ]],
        ['slug' => 'cairo-weekend', 'title' => 'Cairo, properly', 'kind' => 'multi', 'days' => '4 days', 'image' => 'assets/images/cairo.jpg', 'summary' => 'Pyramids, the museum, and one day that is actually about the living city.', 'tour' => 'cairo-luxor', 'days_plan' => [
            ['Arrive', 'A short walk or a felucca on the Nile in the city if the flight is early.'],
            ['Old Kingdom', 'Giza, and Saqqara if you are not tired of stone.'],
            ['The museum and the citadel', 'Collection in the morning, Muhammad Ali when the light drops.'],
            ['Leave', 'Or the flight to Luxor if the week is longer than the city.'],
        ]],
        ['slug' => 'giza-day', 'title' => 'Giza day', 'kind' => 'day', 'days' => '1 day', 'image' => 'assets/images/pyramids.jpg', 'summary' => 'Plateau, Sphinx, and either the museum or Saqqara. Not both, unless you enjoy exhaustion.', 'tour' => 'pyramids-sphinx', 'days_plan' => [
            ['Open', 'Pyramids while the coaches are still on the ring road.'],
            ['Midday', 'Sphinx, then lunch away from the plateau gates.'],
            ['Afternoon', 'Grand Egyptian Museum or Saqqara. You choose before the day, not in the car.'],
        ]],
        ['slug' => 'luxor-day', 'title' => 'Luxor, both banks', 'kind' => 'day', 'days' => '1 day', 'image' => 'assets/images/valley.jpg', 'summary' => 'West Bank at dawn, east bank when the stones turn amber.', 'tour' => 'cairo-luxor', 'days_plan' => [
            ['Dawn', 'Valley of the Kings and Hatshepsut.'],
            ['Heat', 'Rest. This is the point of a day program.'],
            ['Late light', 'Karnak, then Luxor Temple after dark.'],
        ]],
        ['slug' => 'aswan-day', 'title' => 'Aswan & Philae', 'kind' => 'day', 'days' => '1 day', 'image' => 'assets/images/aswan.jpg', 'summary' => 'The island temple, the unfinished obelisk, and a sail that does not try to be a tour.', 'tour' => 'aswan-felucca-nights', 'days_plan' => [
            ['Morning', 'Boat to Philae.'],
            ['Town', 'The obelisk and a walk on Elephantine if you want the older Aswan.'],
            ['Sunset', 'Felucca. No commentary required.'],
        ]],
    ];
}

function posts(): array
{
    return [
        [
            'slug' => 'when-to-cruise',
            'title' => 'When the Nile is worth the fare',
            'category' => 'planning',
            'date' => 'March 2026',
            'image' => 'assets/images/cruise.jpg',
            'excerpt' => 'Winter is easy. Summer is honest about the heat. Here is how we actually book the months.',
            'body' => [
                ['p', 'October to April is when most cabins are sold, and for a reason. You can stand in the Valley of the Kings at nine in the morning and still think. Christmas and Easter cost more and feel busier on the quay at Edfu.'],
                ['p', 'May and September are the shoulder. The ships discount, the temples are workable if you start early, and a dahabiya is at its best because you are not racing a convoy.'],
                ['p', 'June through August is hot in a way photographs do not admit. We still run cruises. We just refuse a timetable that puts you in the valley at noon. If you want those months, say so, and we will build the days around shade and early gates.'],
                ['h2', 'What we would book'],
                ['p', 'A first visit: late October, or any week in February that is not a holiday. A second visit, when you already know Karnak: a dahabiya in May, with fewer boats on the water.'],
            ],
        ],
        [
            'slug' => 'dahabiya-or-ship',
            'title' => 'Dahabiya or a 5-star ship',
            'category' => 'nile',
            'date' => 'January 2026',
            'image' => 'assets/images/dahabiya.jpg',
            'excerpt' => 'One is a private house that moves. The other is a hotel with a wake. Both can be the right week.',
            'body' => [
                ['p', 'Choose the ship if you want a pool, a choice of dinners, an evening show, and the famous temples on a timetable you can explain to a teenager. Standard and luxury differ in size and manners, not in the river.'],
                ['p', 'Choose the dahabiya if the group is yours and you would rather miss a temple than share a gangway. You will not have a disco. You will have the deck at night and a captain who actually looks at the wind.'],
                ['p', 'The sandal is the middle. Two masts, fewer frills than a dahabiya, more of a bed than a felucca. The felucca is a night or an hour, not a substitute for the week.'],
                ['h2', 'A straight rule'],
                ['p', 'Four people who like each other: dahabiya. A family that wants space and a pool: luxury ship. A couple adding one soft night after Aswan: felucca. We will argue you out of the wrong one.'],
            ],
        ],
        [
            'slug' => 'valley-of-the-kings-morning',
            'title' => 'A morning in the Valley of the Kings',
            'category' => 'culture',
            'date' => 'February 2026',
            'image' => 'assets/images/valley.jpg',
            'excerpt' => 'Three tombs, not eight. The valley punishes greed.',
            'body' => [
                ['p', 'The ticket lets you into a rotating set of tombs. The list on the board that morning matters more than the list in a guidebook. A good guide picks for paint and for stairs, not for fame.'],
                ['p', 'Tutankhamun’s tomb is small. The extra ticket is about standing where the gold was found, not about a long corridor of relief. Seti I is the opposite: long, fine, and a separate ticket when it is open. Do one extra, not both, on a hot day.'],
                ['p', 'Hatshepsut’s temple is the other half of the morning. People stack Medinet Habu and the Ramasseum on top and then remember none of them. Leave those for a second West Bank day if you have one.'],
                ['h2', 'Practical'],
                ['p', 'Water, a scarf for the sun, and shoes you can take off if a tomb asks. Photography inside is not a right. Assume it is forbidden until the guardian says otherwise.'],
            ],
        ],
        [
            'slug' => 'what-to-pack',
            'title' => 'What to pack, and what to leave',
            'category' => 'planning',
            'date' => 'November 2025',
            'image' => 'assets/images/aswan.jpg',
            'excerpt' => 'Linen, a scarf, a layer for the air-conditioning, and one pair of shoes that can take dust.',
            'body' => [
                ['p', 'The sites ask for covered shoulders and knees. That is not a costume. Light trousers and shirts solve it, and a scarf solves the rest when you step into a mosque or a tomb that wants it.'],
                ['p', 'Cruise cabins are cool. The deck at dawn is cooler than you expect in January. Bring one jacket. In summer, bring the jacket anyway, because the bus and the restaurant will be cold while the valley is not.'],
                ['p', 'Leave the drone at home unless you enjoy explaining it to the police. Leave the hard suitcase if you are on a felucca or a sandal. Soft bags go down a narrower stair.'],
                ['ul', ['Modest day clothes', 'Sun hat', 'Small torch for tombs', 'Any medicine you actually use', 'A copy of your passport, not a third pair of formal shoes']],
            ],
        ],
        [
            'slug' => 'white-desert-night',
            'title' => 'A night in the White Desert',
            'category' => 'desert',
            'date' => 'April 2026',
            'image' => 'assets/images/desert.jpg',
            'excerpt' => 'Chalk rocks, a fire, and a morning that is the whole point of the drive.',
            'body' => [
                ['p', 'The White Desert sits near Farafra. Almost everyone reaches it from Bahariya, across the Black Desert, in a jeep with a guide who knows which sand is only sand and which sand is a story.'],
                ['p', 'You camp. There is a kitchen box, a fire, and a sky that Cairo cannot compete with. It is cold from November to February. A real jacket matters more than a second lens.'],
                ['p', 'This is not a safari with animals on a schedule. The wildlife is occasional. The shapes of the rock are the reason to go, especially in the first hour after dawn, before you drive back.'],
                ['p', 'Add it before or after Cairo. Do not try to fold it into a cruise week unless you have ten days and you mean it.'],
            ],
        ],
        [
            'slug' => 'felucca-aswan',
            'title' => 'The hour the felucca is for',
            'category' => 'nile',
            'date' => 'December 2025',
            'image' => 'assets/images/felucca.jpg',
            'excerpt' => 'In Aswan, the small boat is not a souvenir. It is the right way to end the day.',
            'body' => [
                ['p', 'Aswan is slower than Luxor. The corniche, the islands, and the sailboats are the town. An hour before sunset, with a captain who is not narrating, is enough for some people. Others want the night.'],
                ['p', 'A night felucca means dinner, mattresses, and an island or a quiet bank. You will not have a shower. If that sentence bothers you, take the hour and a hotel bed. Both are honest products.'],
                ['p', 'We book the boat with a named captain, not a scramble on the corniche. The price includes the return, so you are not negotiating in the dark.'],
            ],
        ],
    ];
}

function destinations(): array
{
    return [
        'cairo' => [
            'title' => 'Cairo',
            'lead' => 'The pyramids, the museum, and a city that is louder and better than the transfer from the airport suggests.',
            'image' => 'assets/images/cairo.jpg',
            'region' => 'cairo',
            'text' => [
                ['p', 'Give Cairo two nights if the pyramids are all you want, and three if you also want the museum and one walk that is not a monument. The plateau and the Grand Egyptian Museum sit on the Giza side. The citadel and the old streets sit on the other.'],
                ['p', 'We do not start every trip here. If you land and fly south the same day, say so. If you want the city, we will not hide it behind a coach window.'],
            ],
        ],
        'luxor' => [
            'title' => 'Luxor',
            'lead' => 'The east bank is Karnak and the living temple in town. The west bank is the valley where the kings were buried.',
            'image' => 'assets/images/karnak.jpg',
            'region' => 'luxor',
            'text' => [
                ['p', 'Luxor rewards an extra day. One day can hold the West Bank at dawn and Karnak at dusk. A second day is Medinet Habu, the workers’ village, or simply a morning with nothing booked.'],
                ['p', 'Most cruises start or end here. A dahabiya often joins the river at Esna, a short drive south, to avoid the worst of the town lock.'],
            ],
        ],
        'aswan' => [
            'title' => 'Aswan',
            'lead' => 'A softer town, a wider river, Philae on its island, and the road south to Abu Simbel.',
            'image' => 'assets/images/aswan.jpg',
            'region' => 'aswan',
            'text' => [
                ['p', 'Aswan is where the cruise week exhales. Philae needs a boat. The unfinished obelisk needs an hour. Elephantine is for people who have already done the famous part.'],
                ['p', 'Abu Simbel is not in Aswan. It is a long dawn south. If it matters to you, we plan it before the flights are bought, not as a surprise on the last evening.'],
            ],
        ],
    ];
}

function search_tours(array $query): array
{
    $trip = $query['trip'] ?? 'any';
    $place = $query['place'] ?? 'any';
    $items = tours();
    if ($trip === 'cruise') {
        $items = array_filter($items, function ($tour) {
            return $tour['category'] === 'nile';
        });
    } elseif ($trip === 'monuments') {
        $items = array_filter($items, function ($tour) {
            return $tour['category'] === 'monuments';
        });
    } elseif ($trip === 'desert') {
        $items = array_filter($items, function ($tour) {
            return $tour['category'] === 'desert';
        });
    } elseif ($trip === 'itinerary') {
        $items = array_filter($items, function ($tour) {
            return $tour['category'] === 'journey';
        });
    }
    if ($place !== 'any' && $place !== '') {
        $wanted = $place === 'cairo-luxor-aswan' ? ['cairo', 'luxor', 'aswan'] : [$place];
        if ($place === 'nile') {
            $wanted = ['nile', 'luxor', 'aswan'];
        }
        if ($place === 'desert') {
            $wanted = ['desert', 'bahariya', 'farafra', 'siwa'];
        }
        $items = array_filter($items, function ($tour) use ($wanted) {
            return count(array_intersect($tour['places'], $wanted)) > 0;
        });
    }
    return array_values($items);
}
