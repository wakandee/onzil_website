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
    'logo' => '',
    // Local approved WebP assets; leave empty for the finished text/icon design.
    'hero_image' => '/assets/images/hero-loading-1600.webp',
    'hero_image_alt' => 'Excavator loading earth into a tipper truck at a construction site',
    'share_image' => '',
    'share_image_alt' => '',
    'address' => '',
    'yard_location' => '',
    'map_url' => '',
    'map_embed_url' => '',
    'business_hours' => [],
    'service_areas' => [],
    'social_links' => [],
    'photos' => [],
    'testimonials' => [],
    'equipment_arrangements' => [],
    'specifications' => [],
    'payment_information' => [],
    'faqs' => [
        ['category' => 'Ordering and quotations', 'question' => 'How do I get a quotation?', 'answer' => 'Send your details through the enquiry form, WhatsApp or phone. We review your requirements and send you a quotation directly. The website does not calculate or display quotation figures.'],
        ['category' => 'Ordering and quotations', 'question' => 'How do I order?', 'answer' => 'Tell us what you need and where you need it. Once we have sent your quotation, agree on the materials or services, payment arrangements and delivery or work schedule with ONZIL.'],
        ['category' => 'Ordering and quotations', 'question' => 'What should I include in my message?', 'answer' => 'Include what you need, the approximate quantity if known, delivery location and when you need it. Mention any access restrictions, and share your name and phone number so we can contact you. An email address is optional.'],
        ['category' => 'Ordering and quotations', 'question' => 'What if I don\'t know the quantity?', 'answer' => 'Describe your project and we will guide you. You do not need to calculate a quantity before getting in touch.'],
        ['category' => 'Delivery and site access', 'question' => 'Where do you deliver, and what are the delivery charges?', 'answer' => 'Send us your county, town and site location so we can confirm delivery. Charges depend on the material, quantity, distance and site access. Availability, costs and timelines are confirmed in the quotation.'],
        ['category' => 'Delivery and site access', 'question' => 'What site access information do you need?', 'answer' => 'Tell us about narrow gates, steep or rough roads, overhead restrictions, turning space and the unloading area. We review access before confirming the transport or equipment arrangements.'],
        ['category' => 'Equipment and arrangements', 'question' => 'Is equipment available, and what arrangements apply?', 'answer' => 'Tell us the task and your preferred timing. Availability, specifications and service arrangements are confirmed when ONZIL responds. Any sale, hire or operator arrangements must be agreed with ONZIL.'],
        ['category' => 'Delivery and site access', 'question' => 'Can I choose a delivery date?', 'answer' => 'Tell us when you need the materials or service. We confirm scheduling after reviewing availability, the destination and site access. Do not assume a date is booked until ONZIL confirms it.'],
        ['category' => 'Ordering and quotations', 'question' => 'How do I pay?', 'answer' => 'Payment arrangements are confirmed when we send your quotation.'],
    ],
    'services' => [
        ['id' => 'sand-ballast', 'name' => 'Sand and ballast', 'category' => 'Construction Materials',
            'description' => 'Materials for concrete, masonry and general construction.', 'applications' => ['Concrete preparation', 'Masonry and general building work'], 'image' => '/assets/images/sand-ballast.webp', 'image_alt' => 'Close-up of gravel aggregate'],
        ['id' => 'murram-foundation-stones', 'name' => 'Murram and foundation stones', 'category' => 'Construction Materials',
            'description' => 'Materials for filling, groundwork and foundations.', 'applications' => ['Murram filling and groundwork', 'Foundation stonework'], 'image' => '/assets/images/murram-foundation-stones.webp', 'image_alt' => 'Reddish laterite gravel used for groundwork'],
        ['id' => 'machine-cut-stones', 'name' => 'Machine-cut building stones', 'category' => 'Construction Materials',
            'description' => 'Building stones for masonry and wall construction.', 'applications' => ['Walling for homes and commercial buildings', 'Masonry partitions'], 'image' => '/assets/images/machine-cut-stones.webp', 'image_alt' => 'Construction stone quarry in Nairobi, Kenya'],
        ['id' => 'building-bricks', 'name' => 'Building bricks', 'category' => 'Construction Materials',
            'description' => 'Bricks for walling and other masonry applications.', 'applications' => ['Wall construction', 'General masonry work'], 'image' => '/assets/images/building-bricks.webp', 'image_alt' => 'Red building bricks stacked beside masonry'],
        ['id' => 'transport-tippers', 'name' => 'Material transportation and tipper truck services', 'category' => 'Transport and Site Services',
            'description' => 'Transport for construction materials to your site.', 'applications' => ['Moving construction materials', 'Delivery of bulk materials to site'], 'image' => '/assets/images/transport-tippers.webp', 'image_alt' => 'Tipper truck at a construction site'],
        ['id' => 'excavation-loading', 'name' => 'Excavation and loading services', 'category' => 'Transport and Site Services',
            'description' => 'Support for site preparation, excavation and material loading.', 'applications' => ['Site preparation and excavation', 'Loading material for movement'], 'image' => '/assets/images/excavation-loading.webp', 'image_alt' => 'Tracked excavator working on a pile of earth'],
        ['id' => 'supply-delivery', 'name' => 'General construction material supply and delivery', 'category' => 'Transport and Site Services',
            'description' => 'Material supply and delivery for individual and commercial projects.', 'applications' => ['Coordinating materials for a build', 'Delivery to individual and commercial projects'], 'image' => '/assets/images/supply-delivery.webp', 'image_alt' => 'Trucks moving through a construction site in Konza, Kenya'],
        ['id' => 'mixer-vibrator', 'name' => 'Concrete mixer and vibrator services', 'category' => 'Equipment and Formwork',
            'description' => 'Support for concrete mixing and compaction work.', 'applications' => ['Mixing concrete', 'Compacting freshly placed concrete'], 'image' => '/assets/images/mixer-vibrator.webp', 'image_alt' => 'Portable drum concrete mixer'],
        ['id' => 'formwork', 'name' => 'Shuttering/formwork materials', 'category' => 'Equipment and Formwork',
            'description' => 'Materials to support formwork for concrete construction.', 'applications' => ['Supporting concrete during casting', 'Forming slabs, beams and columns'], 'image' => '/assets/images/formwork.webp', 'image_alt' => 'Timber shuttering around concrete masonry'],
    ],
];
