@php
    $assetUrl = config('app.asset') . $url;

    $images = [];
    foreach (($image ?? []) as $v) {
        $images[] = [
            '@type' => 'ImageObject',
            'contentUrl' => $v,
            'url' => $v,
            'license' => $assetUrl,
            'acquireLicensePage' => $assetUrl,
            'creditText' => $name,
            'copyrightNotice' => $name_author,
            'creator' => [
                '@type' => 'Organization',
                'name' => $name_author,
            ],
        ];
    }

    $schema = [
        '@context' => 'https://schema.org/',
        '@type' => 'Product',
        'name' => $name,
        'image' => $images,
        // description có thể có newline, json_encode sẽ tự escape thành \n hợp lệ
        'description' => (string) $description,
        'sku' => 'SP' . $id_pro,
        'mpn' => (string) $code_pro,
        'brand' => [
            '@type' => 'Brand',
            'name' => !empty($name_brand) ? $name_brand : $name_author,
        ],
        'review' => [
            '@type' => 'Review',
            'reviewRating' => [
                '@type' => 'Rating',
                'ratingValue' => '5',
                'bestRating' => '5',
            ],
            'author' => [
                '@type' => 'Person',
                'name' => $name_author,
            ],
        ],
        'aggregateRating' => [
            '@type' => 'AggregateRating',
            'ratingValue' => '4.4',
            'reviewCount' => '89',
        ],
        'offers' => [
            '@type' => 'Offer',
            'url' => $assetUrl,
            'priceCurrency' => 'VND',
            'priceValidUntil' => '2099-11-20T00:00:00+07:00',
            'price' => (string) $price,
            'itemCondition' => 'https://schema.org/NewCondition',
            'availability' => 'https://schema.org/InStock',
            'hasMerchantReturnPolicy' => [
                '@type' => 'MerchantReturnPolicy',
                'applicableCountry' => 'VI',
                'returnPolicyCategory' => 'https://schema.org/MerchantReturnFiniteReturnWindow',
                'merchantReturnDays' => '7',
                'returnMethod' => 'https://schema.org/ReturnByMail',
                'returnFees' => 'https://schema.org/FreeReturn',
            ],
            'priceSpecification' => [
                '@type' => 'PriceSpecification',
                'priceCurrency' => 'VND',
                'price' => (string) $price,
                'minPrice' => (string) $price,
                'maxPrice' => (string) $price,
            ],
            'shippingDetails' => [
                '@type' => 'OfferShippingDetails',
                'shippingRate' => [
                    '@type' => 'MonetaryAmount',
                    'value' => '0',
                    'currency' => 'VND',
                ],
                'shippingDestination' => [
                    '@type' => 'DefinedRegion',
                    'addressCountry' => 'VN',
                ],
                'deliveryTime' => [
                    '@type' => 'ShippingDeliveryTime',
                    'handlingTime' => [
                        '@type' => 'QuantitativeValue',
                        'minValue' => '1',
                        'maxValue' => '7',
                        'unitCode' => 'DAY',
                    ],
                    'transitTime' => [
                        '@type' => 'QuantitativeValue',
                        'minValue' => '1',
                        'maxValue' => '7',
                        'unitCode' => 'DAY',
                    ],
                ],
            ],
        ],
    ];

    echo json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
@endphp
