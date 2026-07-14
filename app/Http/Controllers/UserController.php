<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use OpenApi\Attributes as OA;
use Symfony\Component\HttpFoundation\Response;

class UserController extends Controller
{

    #[OA\Get(
        path: '/users',
        summary: 'List all users',
        tags: ['Users'],
        security: [
            ['sanctum' => []],
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'List of users',
                content: new OA\JsonContent(
                    type: 'array',
                    items: new OA\Items(ref: '#/components/schemas/User')
                )
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated'
            ),
        ]
    )]
    public function index(Request $request) {
        $user = $request->user();
        $role = $user->role;
        if($role === 'manager') {
            $users = User::all();
        } else if ($role === 'worker') {
            $users = User::whereIn(column: 'role', values: ['worker', 'client']);
        }
        return response()->json($users);
    }

    #[OA\Post(
        path: '/users',
        summary: 'Create a new user',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['name', 'email', 'password', 'role'],
                properties: [
                    new OA\Property(property: 'name', type: 'string', maxLength: 255, description: 'User name'),
                    new OA\Property(property: 'email', type: 'string', format: 'email', description: 'User email'),
                    new OA\Property(property: 'password', type: 'string', minLength: 8, description: 'User password (must be confirmed)'),
                    new OA\Property(property: 'password_confirmation', type: 'string', description: 'Password confirmation'),
                    new OA\Property(property: 'role', type: 'string', enum: ['manager', 'worker', 'client'], description: 'User role'),
                ],
                type: 'object'
            )
        ),
        tags: ['Users'],
        security: [
            ['sanctum' => []],
        ],
        responses: [
            new OA\Response(
                response: 201,
                description: 'User created successfully',
                content: new OA\JsonContent(ref: '#/components/schemas/User')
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
                description: 'Forbidden - only managers can create manager or worker users'
            ),
        ]
    )]
    public function store(Request $request) {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|in:manager,worker,client',
        ]);
        
        $user = $request->user();
        file_put_contents('php://stdout', $user."!\n");
        if(
            ($validated['role'] === 'manager' || $validated['role'] === 'worker') && 
            ($user === null || $user->role !== 'manager')
        ) {
            return response(status: Response::HTTP_FORBIDDEN);
        }

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        return response()->json($user, Response::HTTP_CREATED);
    }

    #[OA\Post(
        path: '/users/login',
        summary: 'Login and get a Sanctum API token',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['email', 'password'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', description: 'User email'),
                    new OA\Property(property: 'password', type: 'string', description: 'User password'),
                ],
                type: 'object'
            )
        ),
        tags: ['Users'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Login successful',
                content: new OA\JsonContent(ref: '#/components/schemas/LoginResponse')
            ),
            new OA\Response(
                response: 401,
                description: 'Invalid credentials'
            ),
            new OA\Response(
                response: 422,
                description: 'Validation error'
            ),
        ]
    )]
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::whereEmail($request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials.'], Response::HTTP_UNAUTHORIZED);
        }

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user' => $user,
        ], Response::HTTP_OK);
    }

    #[OA\Get(
        path: '/users/your-account',
        summary: 'Get the authenticated user account',
        tags: ['Users'],
        security: [
            ['sanctum' => []],
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Authenticated user details',
                content: new OA\JsonContent(ref: '#/components/schemas/User')
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthenticated'
            ),
        ]
    )]
    public function getPersonalAccount(Request $request)
    {
        return response()->json($request->user(), Response::HTTP_OK);
    }
}
