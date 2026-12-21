<?php
declare(strict_types=1);

// Each key is the public URL slug. Keep examples separate from confirmed offers.
return [
    'sand-ballast-delivery-cost' => [
        'title' => 'Sand and Ballast Delivery Costs in Kisii',
        'heading' => 'How to compare sand and ballast quotes in Kisii',
        'label' => 'Comparing sand and ballast delivery costs',
        'description' => 'Learn how to compare sand and ballast quotes for a Kisii site, check the quantity per load and find out which delivery charges are included.',
        'services' => ['sand-ballast', 'supply-delivery', 'murram-foundation-stones'],
        'intro' => 'A lower price per lorry can work out more expensive if the lorry carries less or delivery costs extra. Start with the total cost of getting the same quantity of each material to your site.',
        'sections' => [
            ['What does one load mean?', 'Ask how much material the supplier is quoting for and which unit they use. If one quote is in tonnes and another is in cubic metres, ask both suppliers to quote in the same unit. A tonne measures weight and a cubic metre measures volume. A truck model alone tells you neither the exact quantity nor its cost.'],
            ['Compare the delivered total', 'Write the material cost, loading, transport and any other charges on separate lines. If the price already includes transport, mark it as included so you do not add it twice. Ask whether transport is charged per trip or for the whole order.'],
            ['A worked example', 'Suppose your materials list calls for 12 tonnes of ballast. One quote covers 6 tonnes per trip and another covers 4. You would need two trips with the first offer and three with the second. Compare the total for all trips, then divide each total by 12 to get the delivered cost per tonne. These quantities illustrate the calculation only.'],
            ['Ordering sand as well?', 'List sand separately with the type specified by your builder. Give the nearest landmark in the Kisii area and explain where each material should go. Ask whether separate trips are needed and how that changes the total.'],
        ],
        'draft' => 'Please quote for sand and ballast delivered to [location or landmark]. Sand type and quantity [details]. Ballast size and quantity [details]. Please confirm the quantity per trip, number of trips and total including delivery.',
    ],
    'tipper-hire-or-material-delivery' => [
        'title' => 'Tipper Hire or Material Delivery in Kisii?',
        'heading' => 'Do you need a tipper or a delivered load?',
        'label' => 'Choosing tipper hire or material delivery',
        'description' => 'Should you hire a tipper or order materials with delivery in Kisii? Compare loading, trips and waiting time before asking for a quote.',
        'services' => ['transport-tippers', 'excavation-loading', 'supply-delivery'],
        'intro' => 'If you have already bought material and only need it moved, ask for transport. If you still need a supplier, ask for a quote that covers both the material and delivery to your site.',
        'sections' => [
            ['You have material ready for collection', 'Give the collection point, destination and material quantity. Confirm who will load the truck and when the material will be ready. For example, if you bought murram at a yard, ask the yard whether loading is included before you request a tipper.'],
            ['You want the material supplied', 'If you need ballast brought to a site in Kisii, describe the required size and quantity. Ask for a delivered total and an itemised breakdown. A transport-only quote will leave the purchase cost out of your comparison.'],
            ['Check how time and trips are charged', 'Ask whether the quote covers a trip, a period of hire or the full job. If the collection point has a queue, find out when hire time starts and whether waiting changes the charge. Confirm how an extra trip would be priced.'],
            ['Which truck should you request?', 'ONZIL lists the Isuzu FVZ and FVR90. Share any restrictions on the approach road, gate or turning space. Ask which vehicle is available and what quantity it can carry for this material and route before agreeing on the number of trips.'],
        ],
        'draft' => 'I need tipper transport from [collection point] to [site]. Material and quantity [details]. Loading arranged by [person or supplier]. Preferred date [date]. Please confirm trips, waiting charges and the total transport cost.',
    ],
    'ordering-building-stones-and-bricks' => [
        'title' => 'Ordering Building Stones and Bricks in Kisii',
        'heading' => 'How to order machine-cut stones and bricks in Kisii',
        'label' => 'Ordering building stones and bricks',
        'description' => 'Turn a builder’s list into a clear order for machine-cut stones or bricks in Kisii. Check dimensions, piece counts, delivery stages and unloading.',
        'services' => ['machine-cut-stones', 'building-bricks', 'murram-foundation-stones'],
        'intro' => 'Start with the sizes and piece counts on your builder’s list. Keep each size on its own line so you can check the quotation against what the fundi requested.',
        'sections' => [
            ['Copy the dimensions exactly', 'Include the unit beside every measurement. If a note gives just one dimension, ask your fundi for the full specification. Keep foundation stones, machine-cut walling stones and bricks separate, even if they are all going to the same site.'],
            ['Check the unit behind the price', 'A price per bundle is useful only when you know how many pieces it contains. Ask for the piece count, unit price and delivered total for each size. If a different size is offered, confirm the change with your builder before accepting it.'],
            ['One delivery or several?', 'For example, if you need 600 pieces but have room for only 300, ask for the cost of two deliveries of 300 compared with one delivery of 600. Confirm whether a second trip changes the transport or unloading charge.'],
            ['What to confirm at handover', 'Agree who will count the pieces and where each size will be placed. Ask how to report a shortage or damaged pieces. Keep the quotation and delivery note together so the person receiving the order can compare them.'],
        ],
        'draft' => 'Please quote for [machine-cut stones or bricks] delivered to [Kisii area landmark]. Dimensions and units [details]. Pieces per size [counts]. Preferred delivery stages [details]. Please include transport and confirm who handles unloading.',
    ],
];
