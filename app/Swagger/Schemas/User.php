<?php

namespace App\Swagger\Schemas;

use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'User',
    required: ['id', 'name', 'email'],
    properties: [
        new OA\Property(property: 'id', type: 'integer', format: 'int64', description: 'User ID'),
        new OA\Property(property: 'name', type: 'string', description: 'User name'),
        new OA\Property(property: 'email', type: 'string', format: 'email', description: 'User email'),
        new OA\Property(property: 'role', type: 'string', description: 'User role (client, worker, manager)'),
        new OA\Property(property: 'created_at', type: 'string', format: 'date-time', nullable: true, description: 'Creation timestamp'),
        new OA\Property(property: 'updated_at', type: 'string', format: 'date-time', nullable: true, description: 'Last update timestamp'),
    ],
    type: 'object'
)]
class User {}

#[OA\Schema(
    schema: 'LoginResponse',
    required: ['token', 'user'],
    properties: [
        new OA\Property(property: 'token', type: 'string', description: 'Sanctum API token'),
        new OA\Property(property: 'user', ref: '#/components/schemas/User', description: 'Authenticated user'),
    ],
    type: 'object'
)]
class LoginResponse {}
