<?php

namespace App\Http\Controllers;

use App\Models\Dish;
use Illuminate\Http\Request;
use OpenApi\Attributes as OA;
use Storage;
use Symfony\Component\HttpFoundation\Response;

class DishController extends Controller
{
    #[OA\Get(
        path: '/dishes',
        summary: 'List all dishes',
        tags: ['Dishes'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of dishes',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(ref: '#/components/schemas/Dish')
                )
            ),
        ]
    )]
    public function index()
    {
        return response()->json(Dish::all());
    }

    #[OA\Post(
        path: '/dishes',
        summary: 'Create a new dish',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['name', 'desc', 'price', 'isAvailable'],
                    properties: [
                        new OA\Property(property: 'name', description: 'Dish name', type: 'string', maxLength: 255),
                        new OA\Property(property: 'desc', description: 'Dish description', type: 'string'),
                        new OA\Property(property: 'photo', description: 'Dish photo (jpeg, png, jpg, gif)', type: 'string', format: 'binary'),
                        new OA\Property(property: 'price', description: 'Dish price', type: 'number', format: 'float', minimum: 0),
                        new OA\Property(property: 'isAvailable', description: 'Whether the dish is available (true/false/1/0)', type: 'string'),
                    ],
                    type: 'object'
                )
            )
        ),
        tags: ['Dishes'],
        security: [
            ['sanctum' => []],
        ],
        responses: [
            new OA\Response(
                response: 201,
                description: 'Dish created successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/Dish')
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error'
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated'
            ),
            new OA\Response(
                response: 403,
                description: 'Forbidden - manager role required'
            ),
        ]
    )]
    public function store(Request $request)
    {
        $request->validate(Dish::validationRules());

        $photo = $request->file('photo');
        if ($photo) {
            $path = $photo->store('dishes', 'public');
        }

        $dish = Dish::create([
            'name' => $request->name,
            'isAvailable' => filter_var($request->isAvailable, FILTER_VALIDATE_BOOLEAN),
            'desc' => $request->desc,
            'photoPath' => $path ?? null,
            'price' => $request->price,
        ]);

        return response()->json($dish, Response::HTTP_CREATED);
    }

    #[OA\Get(
        path: '/dishes/{dish}',
        summary: 'Show a single dish',
        tags: ['Dishes'],
        parameters: [
            new OA\Parameter(
                name: 'dish',
                in: 'path',
                required: true,
                description: 'Dish ID',
                schema: new OA\Schema(type: 'integer', format: 'int64')
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Dish details',
                content: new OA\JsonContent(ref: '#/components/schemas/Dish')
            ),
            new OA\Response(
                response: 404,
                description: 'Dish not found'
            ),
        ]
    )]
    public function show(Dish $dish)
    {
        return response()->json($dish);
    }

    #[OA\Put(
        path: '/dishes/{dish}',
        summary: 'Update a dish',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    required: ['name', 'desc', 'price', 'isAvailable'],
                    properties: [
                        new OA\Property(property: 'name', description: 'Dish name', type: 'string', maxLength: 255),
                        new OA\Property(property: 'desc', description: 'Dish description', type: 'string'),
                        new OA\Property(property: 'photo', description: 'Dish photo (jpeg, png, jpg, gif)', type: 'string', format: 'binary'),
                        new OA\Property(property: 'price', description: 'Dish price', type: 'number', format: 'float', minimum: 0),
                        new OA\Property(property: 'isAvailable', description: 'Whether the dish is available (true/false/1/0)', type: 'string'),
                    ],
                    type: 'object'
                )
            )
        ),
        tags: ['Dishes'],
        parameters: [
            new OA\Parameter(
                name: 'dish',
                in: 'path',
                required: true,
                description: 'Dish ID',
                schema: new OA\Schema(type: 'integer', format: 'int64')
            ),
        ],
        security: [
            ['sanctum' => []],
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Dish updated successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/Dish')
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error'
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated'
            ),
            new OA\Response(
                response: 403,
                description: 'Forbidden - manager role required'
            ),
            new OA\Response(
                response: 404,
                description: 'Dish not found'
            ),
        ]
    )]
    public function update(Request $request, Dish $dish)
    {
        $request->validate(Dish::validationRules());
        if ($dish->photoPath) {
            Storage::disk('public')->delete($dish->photoPath);
        }
        $photo = $request->file('photo');
        if ($photo) {
            $path = $photo->store('dishes', 'public');
        }
        $dish->update([
            'name' => $request->name,
            'isAvailable' => filter_var($request->isAvailable, FILTER_VALIDATE_BOOLEAN),
            'desc' => $request->desc,
            'photoPath' => $path ?? null,
            'price' => $request->price,
        ]);

        return response()->json($dish, Response::HTTP_OK);
    }

    #[OA\Delete(
        path: '/dishes/{dish}',
        summary: 'Delete a dish',
        tags: ['Dishes'],
        parameters: [
            new OA\Parameter(
                name: 'dish',
                in: 'path',
                required: true,
                description: 'Dish ID',
                schema: new OA\Schema(type: 'integer', format: 'int64')
            ),
        ],
        security: [
            ['sanctum' => []],
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Dish deleted successfully'
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated'
            ),
            new OA\Response(
                response: 403,
                description: 'Forbidden - manager role required'
            ),
            new OA\Response(
                response: 404,
                description: 'Dish not found'
            ),
        ]
    )]
    public function destroy(Dish $dish)
    {
        if ($dish->photoPath) {
            Storage::disk('public')->delete($dish->photoPath);
        }

        $dish->delete();

        return response(status: Response::HTTP_OK);
    }
}
