<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'Restaurant API',
    description: 'Restaurant management system API',
)]
#[OA\Server(
    url: 'http://localhost:8000/api',
    description: 'Local development server',
)]
#[OA\SecurityScheme(
    securityScheme: 'sanctum',
    type: 'http',
    scheme: 'bearer',
    description: 'Enter your Sanctum token',
)]
class OpenApi {}
