<?php
declare(strict_types=1);

/**
 * All business content is defined here; basic contacts come from the root .env.
 * Leave optional values empty until supplied and approved. No prices belong here.
 * Photos: ['src' => '/assets/images/name.webp', 'alt' => '...', 'caption' => '...',
 *          'verified' => true, 'width' => 1200, 'height' => 800]
 * Testimonials: ['quote' => '...', 'name' => '...', 'approved' => true]
 * Never place passwords in this file.
 */
return [
    'name' => 'ONZIL LIMITED',
    'tagline' => 'Reliable Materials. Reliable Transport. Reliable Service.',
    'phone' => $env('ONZIL_PHONE'),
    'whatsapp' => $env('ONZIL_WHATSAPP'),
    'email' => $env('ONZIL_EMAIL'),
    'enquiry_to' => $env('ENQUIRY_TO'),
    'logo' => '/assets/images/onzil-mark.webp',
    // Local approved WebP assets; leave empty for the finished text/icon design.
    'hero_image' => '/assets/images/hero-materials-1024.webp',
    'hero_image_alt' => 'Piles of sand and ballast with construction vehicles at a material yard',
    'hero_image_sources' => ['/assets/images/hero-materials-400.webp', '/assets/images/hero-materials-640.webp', '/assets/images/sand-ballast-supplied.webp', '/assets/images/hero-materials-960.webp', '/assets/images/hero-materials-1024.webp'],
    'hero_image_caption' => 'Materials shown for illustration. Image supplied by ONZIL.',
    'share_image' => '/assets/images/onzil-kisii.jpg',
    'share_image_alt' => 'ONZIL LIMITED | Building materials and tipper hire in Kisii, Kenya. Illustrated materials yard.',
    'address' => '',
    'yard_location' => '',
    'map_url' => '',
    'map_embed_url' => '',
    'business_hours' => [],
    // Confirmed by the project owner on 22 November 2026; no radius or address supplied.
    'service_areas' => ['Kisii area'],
    'social_links' => [],
    'videos' => [
        'loading' => ['A wheel loader fills a tipper', 7, ['excavation-loading','transport-tippers','supply-delivery']],
        'ballast' => ['A tipper unloads crushed stone', 10, ['sand-ballast','transport-tippers','supply-delivery']],
        'red-soil' => ['Red soil delivered on site', 10, ['transport-tippers','supply-delivery']],
    ],
    // Additional clips for the Gallery and selected service pages.
    'supporting_clips' => [
        'tipper-walkaround' => ['Isuzu tipper body and chassis', 11, ['transport-tippers']],
        'tipper-on-site' => ['A tipper on an unpaved site', 8, ['supply-delivery']],
        'rear-view' => ['A closer look at the tailgate', 4, ['transport-tippers']],
    ],
    'photos' => [],
    'testimonials' => [],
    // Entries require approved=true. Projects need title, location and image. Figures need label and value.
    'projects' => [],
    'figures' => [],
    // Additional guides require title and a published internal path.
    'guides' => [],
    'buying_guides' => require __DIR__ . '/buying-guides.php',
    'video_pages' => [
        'tipper-walkaround' => ['Isuzu Tipper Body and Chassis', 'See the side and rear of an Isuzu tipper, including its body and chassis. Share your load and route for a truck hire quote in the Kisii area.'],
        'tipper-on-site' => ['Tipper Access on an Unpaved Site', 'See a tipper on unpaved ground. Before arranging delivery, tell us about the approach road, gate width and space to turn at your site.'],
        'rear-view' => ['Isuzu Tipper Tailgate Close-Up', 'See the rear of an Isuzu tipper and its tailgate. When requesting transport, describe the space behind the truck at your unloading point.'],
        'loading' => ['Loading a Tipper with a Wheel Loader', 'Watch a wheel loader fill a tipper truck. For a loading quote in the Kisii area, share the material, volume and space available for equipment.'],
        'ballast' => ['Ballast Delivery by Tipper Truck', 'Watch a tipper unload crushed stone on site. Request a ballast delivery quote with your quantity, nearest landmark and unloading location.'],
        'red-soil' => ['Red Soil Delivery by Tipper Truck', 'See a tipper unload red soil at a construction site. Ask ONZIL about transport in the Kisii area and share your collection point and destination.'],
    ],
    // Owner-approved approximate first publication times in Kenya (EAT).
    'video_published_at' => [
        'loading' => '2026-12-20T18:00:00+03:00',
        'ballast' => '2026-12-20T18:00:00+03:00',
        'red-soil' => '2026-12-20T18:00:00+03:00',
        'tipper-walkaround' => '2026-12-21T11:30:00+03:00',
        'tipper-on-site' => '2026-12-21T11:30:00+03:00',
        'rear-view' => '2026-12-21T11:30:00+03:00',
    ],
    'equipment_arrangements' => [],
    'specifications' => [],
    'payment_information' => [],
    'service_pages' => require __DIR__ . '/service-pages.php',
    // Models confirmed in the supplied campaign. Capacity and hire arrangements are per enquiry.
    // Add only actual owner photographs with verified identity and publication permission.
    'trucks' => [
        ['id' => 'isuzu-fvz', 'name' => 'Isuzu FVZ tipper truck',
            'image' => '/assets/images/isuzu-fvz-supplied.webp', 'image_alt' => 'White Isuzu FVZ tipper truck with a tipper body',
            'image_caption' => 'Isuzu FVZ shown for illustration. Image supplied by ONZIL.',
            'description' => 'Discuss Isuzu FVZ hire for construction material transport and bulk material deliveries. Share the material, collection point and destination with ONZIL.'],
        ['id' => 'isuzu-fvr90', 'name' => 'Isuzu FVR90 tipper truck',
            'description' => 'Discuss Isuzu FVR90 hire for construction transport and site deliveries. Share your transport requirements and preferred timing with ONZIL.'],
    ],
    'faqs' => [
        ['category' => 'Ordering and quotations', 'question' => 'How do I get a quotation?', 'answer' => 'Send your details through the enquiry form, WhatsApp or phone. We review your requirements and send you a quotation directly. The website does not calculate or display quotation figures.'],
        ['category' => 'Ordering and quotations', 'question' => 'How do I order?', 'answer' => 'Tell us what you need and where you need it. Once we have sent your quotation, agree on the materials or services, payment arrangements and delivery or work schedule with ONZIL.'],
        ['category' => 'Ordering and quotations', 'question' => 'What should I include in my message?', 'answer' => 'Include what you need, the approximate quantity if known, delivery location and when you need it. Mention any access restrictions, and share your name and phone number so we can contact you. An email address is optional.'],
        ['category' => 'Ordering and quotations', 'question' => 'What if I don\'t know the quantity?', 'answer' => 'Describe your project and we will guide you. You do not need to calculate a quantity before getting in touch.'],
        ['category' => 'Delivery and site access', 'question' => 'Where do you deliver, and what are the delivery charges?', 'answer' => 'ONZIL serves the Kisii area. Share your town or nearby landmark, site location, material and approximate quantity so we can review delivery and access. Charges depend on the material, quantity, distance and site access. Availability, costs and timelines are confirmed in the quotation.'],
        ['category' => 'Delivery and site access', 'question' => 'What site access information do you need?', 'answer' => 'Tell us about narrow gates, steep or rough roads, overhead restrictions, turning space and the unloading area. We review access before confirming the transport or equipment arrangements.'],
        ['category' => 'Equipment and arrangements', 'question' => 'Is equipment available, and what arrangements apply?', 'answer' => 'Tell us the task and your preferred timing. Availability, specifications and service arrangements are confirmed when ONZIL responds. Any sale, hire or operator arrangements must be agreed with ONZIL.'],
        ['category' => 'Delivery and site access', 'question' => 'Can I choose a delivery date?', 'answer' => 'Tell us when you need the materials or service. We confirm scheduling after reviewing availability, the destination and site access. Do not assume a date is booked until ONZIL confirms it.'],
        ['category' => 'Ordering and quotations', 'question' => 'How do I pay?', 'answer' => 'Payment arrangements are confirmed when we send your quotation.'],
    ],
    'services' => [
        ['id' => 'sand-ballast', 'name' => 'Sand and ballast', 'category' => 'Construction Materials',
            'description' => 'Materials for concrete, masonry and general construction.', 'applications' => ['Concrete preparation', 'Masonry and general building work'], 'image' => '/assets/images/sand-ballast-supplied.webp', 'image_alt' => 'Piles of sand and ballast at an outdoor material yard', 'image_caption' => 'Materials shown for illustration. Image supplied by ONZIL.'],
        ['id' => 'murram-foundation-stones', 'name' => 'Murram and foundation stones', 'category' => 'Construction Materials',
            'description' => 'Materials for filling, groundwork and foundations.', 'applications' => ['Murram filling and groundwork', 'Foundation stonework'], 'image' => '/assets/images/murram-foundation-stones.webp', 'image_alt' => 'Reddish laterite gravel used for groundwork'],
        ['id' => 'machine-cut-stones', 'name' => 'Machine-cut building stones', 'category' => 'Construction Materials',
            'description' => 'Building stones for masonry and wall construction.', 'applications' => ['Walling for homes and commercial buildings', 'Masonry partitions'], 'image' => '/assets/images/machine-cut-stones-supplied.webp', 'image_alt' => 'Grey cut building stones stacked together', 'image_caption' => 'Materials shown for illustration. Image supplied by ONZIL.'],
        ['id' => 'building-bricks', 'name' => 'Building bricks', 'category' => 'Construction Materials',
            'description' => 'Bricks for walling and other masonry applications.', 'applications' => ['Wall construction', 'General masonry work'], 'image' => '/assets/images/building-bricks.webp', 'image_alt' => 'Red building bricks stacked beside masonry', 'image_caption' => 'Illustrative building bricks; available material options are confirmed per enquiry.'],
        ['id' => 'transport-tippers', 'name' => 'Material transportation and tipper truck services', 'category' => 'Transport and Site Services',
            'description' => 'Transport for construction materials to your site.', 'applications' => ['Moving construction materials', 'Delivery of bulk materials to site'], 'image' => '/assets/images/isuzu-fvz-supplied.webp', 'image_alt' => 'White Isuzu FVZ tipper truck with a tipper body', 'image_caption' => 'Isuzu FVZ shown for illustration. Image supplied by ONZIL.'],
        ['id' => 'excavation-loading', 'name' => 'Excavation and loading services', 'category' => 'Transport and Site Services',
            'description' => 'Support for site preparation, excavation and material loading.', 'applications' => ['Site preparation and excavation', 'Loading material for movement'], 'image' => '/assets/images/excavation-loading.webp', 'image_alt' => 'Tracked excavator working on a pile of earth'],
        ['id' => 'supply-delivery', 'name' => 'General construction material supply and delivery', 'category' => 'Transport and Site Services',
            'description' => 'Material supply and delivery for individual and commercial projects.', 'applications' => ['Coordinating materials for a build', 'Delivery to individual and commercial projects'], 'image' => '/assets/images/supply-delivery.webp', 'image_alt' => 'Trucks moving through a construction site'],
        ['id' => 'mixer-vibrator', 'name' => 'Concrete mixer and vibrator services', 'category' => 'Equipment and Formwork',
            'description' => 'Support for concrete mixing and compaction work.', 'applications' => ['Mixing concrete', 'Compacting freshly placed concrete'], 'image' => '/assets/images/mixer-vibrator.webp', 'image_alt' => 'Portable red drum concrete mixer', 'image_caption' => 'Illustrative concrete mixer; equipment and arrangements are confirmed per enquiry.'],
        ['id' => 'formwork', 'name' => 'Shuttering/formwork materials', 'category' => 'Equipment and Formwork',
            'description' => 'Materials to support formwork for concrete construction.', 'applications' => ['Supporting concrete during casting', 'Forming slabs, beams and columns'], 'image' => '/assets/images/formwork.webp', 'image_alt' => 'Timber shuttering around concrete masonry'],
    ],
];

