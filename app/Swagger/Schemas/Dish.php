<?php

namespace App\Swagger\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Dish',
    required: ['id', 'name', 'desc', 'photoPath', 'price', 'isAvailable'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', format: 'int64', description: 'Dish ID'),
        new OA\Property(property: 'name', type: 'string', description: 'Dish name'),
        new OA\Property(property: 'desc', type: 'string', description: 'Dish description'),
        new OA\Property(property: 'photoPath', type: 'string', description: 'Relative path to the dish photo'),
        new OA\Property(property: 'photo_url', type: 'string', format: 'uri', description: 'Full URL to the dish photo'),
        new OA\Property(property: 'price', type: 'number', format: 'float', description: 'Dish price'),
        new OA\Property(property: 'isAvailable', type: 'boolean', description: 'Whether the dish is available'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true, description: 'Creation timestamp'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true, description: 'Last update timestamp'),
    ],
    type: 'object'
)]
class Dish {}
