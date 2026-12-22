<?php
// Local and seeded databases assign different numeric IDs to the same services.
function demo_image_for_product(string $alias): string
{
    static $images = null;
    if ($images === null) {
        $catalog = json_decode(file_get_contents(__DIR__ . '/services.json'), true);
        $images = array_column($catalog['services'] ?? [], 'image', 'id');
    }

    $seedAliases = [
        'property' => 'realestate',
        'business-registration' => 'business',
        'consumers' => 'consumer',
        'intellectual-property' => 'intellectual',
    ];

    return $images[$seedAliases[$alias] ?? $alias] ?? 'assets/illustrations/legal-library.webp';
}
