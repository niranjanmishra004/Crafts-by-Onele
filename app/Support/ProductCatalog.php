<?php

namespace App\Support;

/**
 * Product catalogue for Crafts by Onele.
 *
 * Single source of truth for the shop data: Blade views server-render the
 * product cards from here, and the same data is passed to the frontend
 * script (window.PRODUCTS_DATA) for the modal, filters and sorting.
 * Edit names, prices, images, sizes, fragrances, colours and availability here.
 */
class ProductCatalog
{
    public static function all(): array
    {
        return [
            [
                'id' => 'amber-jar',
                'name' => 'The Amber Jar',
                'category' => 'Scented Candles',
                'price' => 0,
                'priceNote' => 'Price on enquiry',
                'tag' => 'Bestseller',
                'featured' => 2,
                'images' => ['images/35a6f55e4f80.webp', 'images/7cd0b713da97.webp', 'images/e25fe11e2463.webp'],
                'short' => 'A warm, glowing classic in amber glass — hand-poured for slow, even burn evenings.',
                'description' => 'Our signature scented candle in a warm amber glass jar. Hand-poured in small batches and finished with a natural lid, it fills a room with soft fragrance and golden light. A beautiful starting point for anyone new to Crafts by Onele, and an effortless gift for almost any occasion.',
                'sizes' => ['Medium', 'Large'],
                'fragrances' => ['Vanilla & Amber', 'Sandalwood', 'Fresh Linen'],
                'colours' => ['Amber Glass'],
                'specs' => [
                    ['Hand-poured', 'Yes'],
                    ['Finish', 'Matte amber glass'],
                    ['Best for', 'Living areas & gifting'],
                ],
                'availability' => 'Available',
            ],
            [
                'id' => 'ivory-pillars',
                'name' => 'Ivory Pillar Trio',
                'category' => 'Decorative Candles',
                'price' => 0,
                'priceNote' => 'Price on enquiry',
                'tag' => 'New',
                'featured' => 1,
                'images' => ['images/0926eddac715.webp', 'images/6ae60c4fd975.webp', 'images/f47dc6097365.webp'],
                'short' => 'Three sculptural ivory pillars that turn any mantel or tablescape into a still life.',
                'description' => 'A set of three hand-finished ivory pillar candles in graduated heights. Minimal, sculptural and endlessly versatile — styled together on a mantel, a dinner table or a console. Their clean silhouette and soft colour make them one of our most photographed pieces.',
                'sizes' => ['Set of 3 — graduated heights'],
                'colours' => ['Ivory', 'Soft Beige'],
                'specs' => [
                    ['Hand-finished', 'Yes'],
                    ['Style', 'Minimal / sculptural'],
                    ['Best for', 'Mantels & tablescapes'],
                ],
                'availability' => 'Available',
            ],
            [
                'id' => 'taper-elegance',
                'name' => 'Celebration Tapers',
                'category' => 'Decorative Candles',
                'price' => 0,
                'priceNote' => 'Price on enquiry',
                'featured' => 3,
                'images' => ['images/57ebe2173188.webp', 'images/e590a9c2c94a.webp', 'images/8001d797f399.webp'],
                'short' => 'Slender hand-dipped tapers that add instant elegance to dinners and celebrations.',
                'description' => 'Our hand-dipped taper candles bring instant elegance to the dinner table. Their slender profile and steady flame make every meal feel like an occasion. Choose them for intimate dinners, celebratory lunches and layering with our pillar pieces.',
                'sizes' => ['Standard', 'Long'],
                'colours' => ['Ivory', 'Champagne', 'Matte Black'],
                'specs' => [
                    ['Hand-dipped', 'Yes'],
                    ['Profile', 'Slender taper'],
                    ['Best for', 'Dinner tables & events'],
                ],
                'availability' => 'Available',
            ],
            [
                'id' => 'gift-box',
                'name' => 'The Gifting Box',
                'category' => 'Luxury Candle Gifts',
                'price' => 0,
                'priceNote' => 'Price on enquiry',
                'tag' => 'Gift Ready',
                'featured' => 4,
                'images' => ['images/9d1d9a12a0e8.webp', 'images/a73bc64ee821.webp', 'images/3ddd0a7fe8f6.webp'],
                'short' => 'A ready-to-gift candle presented in elegant packaging — no wrapping required.',
                'description' => 'Our signature gift: a handcrafted candle presented in elegant, gift-ready packaging finished with ribbon. Ideal for birthdays, thank-yous, housewarmings and thinking-of-you moments — beautiful enough to give exactly as it is.',
                'sizes' => ['Single gift box', 'Duo gift set'],
                'fragrances' => ['Vanilla & Amber', 'Rose & Oud'],
                'colours' => ['Ivory', 'Champagne Gold'],
                'specs' => [
                    ['Packaging', 'Luxury gift box with ribbon'],
                    ['Card note', 'Personal note available on request'],
                    ['Best for', 'Birthdays & thank-yous'],
                ],
                'availability' => 'Available',
            ],
            [
                'id' => 'luxury-gold',
                'name' => 'Gold Accent Vessel',
                'category' => 'Scented Candles',
                'price' => 0,
                'priceNote' => 'Price on enquiry',
                'images' => ['images/a9196e7ded72.webp', 'images/71150189b58f.webp', 'images/b8748fd76642.webp'],
                'short' => 'A refined vessel with delicate gold accents — quiet luxury for your space.',
                'description' => 'For those who love a touch of gold: a hand-poured candle in a refined vessel with delicate metallic accents. It glows beautifully by day as a decorative object and by night as a warm source of light. A favourite for main living spaces and primary bedrooms.',
                'sizes' => ['Medium', 'Large'],
                'fragrances' => ['Sandalwood', 'Vanilla & Amber'],
                'colours' => ['Champagne Gold', 'Ivory'],
                'specs' => [
                    ['Hand-poured', 'Yes'],
                    ['Accent', 'Gold detail'],
                    ['Best for', 'Living areas & primary bedrooms'],
                ],
                'availability' => 'Available',
            ],
            [
                'id' => 'event-classic',
                'name' => 'The Event Classic',
                'category' => 'Event Candles',
                'price' => 0,
                'priceNote' => 'Price on enquiry',
                'tag' => 'Bulk Available',
                'images' => ['images/298ec4150c1e.webp', 'images/e6ccd09b9948.webp', 'images/d61a52fd62f8.webp'],
                'short' => 'Our most-loved event candle — beautiful at weddings, available in bulk.',
                'description' => 'The candle our event clients reach for most. Elegant, affordable at scale and beautiful en masse — lining aisles, adorning guest tables or lighting long banquet settings. Bulk pricing and theme-matched colours are available for weddings and events.',
                'sizes' => ['Standard', 'Bulk event packs'],
                'colours' => ['Ivory', 'Soft Beige', 'Custom event colours on request'],
                'specs' => [
                    ['Bulk orders', 'Yes — quantities to suit your guest count'],
                    ['Custom colours', 'Available on request'],
                    ['Best for', 'Weddings & events'],
                ],
                'availability' => 'Available',
            ],
            [
                'id' => 'corporate-set',
                'name' => 'Corporate Gift Set',
                'category' => 'Corporate Gifts',
                'price' => 0,
                'priceNote' => 'Price on enquiry',
                'tag' => 'Corporate',
                'images' => ['images/3ddd0a7fe8f6.webp', 'images/21727b672f6e.webp', 'images/00185dad15f2.webp'],
                'short' => 'Elevate your client and team gifting with handcrafted candles and branded packaging.',
                'description' => 'A considered corporate gift that people actually keep. Handcrafted candles presented in premium packaging, with options for branded sleeves, personalised labels and company colours. Perfect for client appreciation, team milestones and end-of-year gifting.',
                'sizes' => ['Single set', 'Team packs (10+)', 'Client packs (50+)'],
                'fragrances' => ['Vanilla & Amber', 'Sandalwood', 'Unscented'],
                'specs' => [
                    ['Branding', 'Personalised labels & sleeves available'],
                    ['MOQ', 'From 10 units'],
                    ['Lead time', 'Allow 2–4 weeks for branded orders'],
                    ['Best for', 'Clients, teams & partners'],
                ],
                'availability' => 'Available',
            ],
            [
                'id' => 'seasonal-blush',
                'name' => 'Seasonal Rose Edition',
                'category' => 'Seasonal Collections',
                'price' => 0,
                'priceNote' => 'Price on enquiry',
                'tag' => 'Limited',
                'images' => ['images/a73bc64ee821.webp', 'images/a9c73cfcd596.webp', 'images/a9196e7ded72.webp'],
                'short' => 'A limited seasonal edition in soft romantic tones — only while it lasts.',
                'description' => 'Our seasonal collection changes with the year — soft romantic tones for spring and summer celebrations, deeper richer hues for winter warmth. Each edition is made in limited quantities and, once it\'s gone, it\'s gone. Ask us what\'s currently in season.',
                'sizes' => ['Limited edition sizes'],
                'fragrances' => ['Rose & Oud', 'Seasonal rotation'],
                'colours' => ['Seasonal palette'],
                'specs' => [
                    ['Edition', 'Limited seasonal release'],
                    ['Availability', 'While stocks last'],
                    ['Best for', 'Collectors & seasonal gifting'],
                ],
                'availability' => 'Limited — enquire for current seasonal range',
            ],
        ];
    }

    public static function categories(): array
    {
        return ['All', 'Scented Candles', 'Decorative Candles', 'Luxury Candle Gifts', 'Event Candles', 'Corporate Gifts', 'Seasonal Collections'];
    }

    public static function featured(): array
    {
        $featured = array_values(array_filter(
            self::all(),
            fn ($product) => isset($product['featured'])
        ));

        usort($featured, fn ($a, $b) => $a['featured'] <=> $b['featured']);

        return $featured;
    }
}
