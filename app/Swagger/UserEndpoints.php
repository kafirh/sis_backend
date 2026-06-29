<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

final class UserEndpoints
{
    #[OA\Get(
        path: '/api/users',
        operationId: 'getUsers',
        summary: 'Get list of users',
        description: 'Mengambil daftar seluruh user. Dapat difilter berdasarkan role menggunakan query parameter role.',
        tags: ['Users'],
        security: [['bearerAuth' => []]],

        parameters: [
            new OA\Parameter(
                name: 'role',
                description: 'Filter berdasarkan role',
                in: 'query',
                required: false,
                schema: new OA\Schema(
                    type: 'string',
                    enum: [
                        'superadmin',
                        'supersite',
                        'manager_security',
                        'petugas',
                        'client',
                    ]
                )
            ),
        ],

        responses: [

            new OA\Response(
                response: 200,
                description: 'Daftar user berhasil diambil',

                content: new OA\JsonContent(

                    properties: [

                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Users retrieved successfully.',
                        ),

                        new OA\Property(
                            property: 'data',
                            type: 'array',

                            items: new OA\Items(

                                properties: [

                                    new OA\Property(
                                        property: 'id',
                                        type: 'integer',
                                        example: 1,
                                    ),

                                    new OA\Property(
                                        property: 'username',
                                        type: 'string',
                                        example: 'superadmin',
                                    ),

                                    new OA\Property(
                                        property: 'name',
                                        type: 'string',
                                        nullable: true,
                                        example: 'Super Admin',
                                    ),

                                    new OA\Property(
                                        property: 'role',
                                        type: 'string',
                                        example: 'superadmin',
                                    ),

                                    new OA\Property(
                                        property: 'created_at',
                                        type: 'string',
                                        format: 'date-time',
                                    ),

                                    new OA\Property(
                                        property: 'updated_at',
                                        type: 'string',
                                        format: 'date-time',
                                    ),

                                ]
                            )
                        ),

                    ]
                )
            ),

            new OA\Response(
                response: 401,
                description: 'Unauthorized',
            ),

        ]
    )]
    public function index(): void
    {
    }

    #[OA\Post(
        path: '/api/users',
        operationId: 'storeUser',
        summary: 'Create new user',
        description: 'Membuat user baru dan memberikan satu role.',

        tags: ['Users'],

        security: [['bearerAuth' => []]],

        requestBody: new OA\RequestBody(

            required: true,

            content: new OA\JsonContent(

                required: [
                    'username',
                    'password',
                    'password_confirmation',
                    'role',
                ],

                properties: [

                    new OA\Property(
                        property: 'username',
                        type: 'string',
                        example: 'petugas01',
                    ),

                    new OA\Property(
                        property: 'name',
                        type: 'string',
                        nullable: true,
                        example: 'Petugas Shift Pagi',
                    ),

                    new OA\Property(
                        property: 'password',
                        type: 'string',
                        format: 'password',
                        example: '12345678',
                    ),

                    new OA\Property(
                        property: 'password_confirmation',
                        type: 'string',
                        format: 'password',
                        example: '12345678',
                    ),

                    new OA\Property(
                        property: 'role',
                        type: 'string',
                        enum: [
                            'superadmin',
                            'supersite',
                            'manager_security',
                            'petugas',
                            'client',
                        ],
                        example: 'petugas',
                    ),

                ]
            )
        ),

        responses: [

            new OA\Response(
                response: 201,
                description: 'User berhasil dibuat',
            ),

            new OA\Response(
                response: 422,
                description: 'Validation error',
            ),

            new OA\Response(
                response: 401,
                description: 'Unauthorized',
            ),

        ]
    )]
    public function store(): void
    {
    }
    #[OA\Get(
        path: '/api/users/{user}',
        operationId: 'showUser',
        summary: 'Get user detail',
        tags: ['Users'],
        security: [['bearerAuth' => []]],
        parameters: [
            new OA\Parameter(
                name: 'user',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
                example: 1
            ),
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'User detail',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'data',
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'username', type: 'string', example: 'superadmin'),
                                new OA\Property(property: 'name', type: 'string', nullable: true, example: 'Super Admin'),
                                new OA\Property(property: 'role', type: 'string', example: 'superadmin'),
                            ]
                        )
                    ]
                )
            ),
            new OA\Response(response: 404, description: 'User not found'),
        ]
    )]
    public function show(): void {}
    #[OA\Put(
        path: '/api/users/{user}',
        operationId: 'updateUser',
        summary: 'Update user',
        tags: ['Users'],
        security: [['bearerAuth' => []]],
    
        parameters: [
            new OA\Parameter(
                name: 'user',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
                example: 1
            ),
        ],
    
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['username', 'role'],
                properties: [
                    new OA\Property(property: 'username', type: 'string', example: 'petugas01'),
                    new OA\Property(property: 'name', type: 'string', nullable: true, example: 'Petugas Baru'),
                    new OA\Property(property: 'password', type: 'string', nullable: true, format: 'password'),
                    new OA\Property(property: 'password_confirmation', type: 'string', nullable: true, format: 'password'),
                    new OA\Property(
                        property: 'role',
                        type: 'string',
                        enum: [
                            'superadmin',
                            'supersite',
                            'manager_security',
                            'petugas',
                            'client',
                        ],
                        example: 'petugas'
                    ),
                ]
            )
        ),
    
        responses: [
            new OA\Response(
                response: 200,
                description: 'User updated successfully'
            ),
            new OA\Response(response: 404, description: 'User not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function update(): void {}
    #[OA\Delete(
        path: '/api/users/{user}',
        operationId: 'deleteUser',
        summary: 'Delete user',
        description: 'Soft delete user.',
        tags: ['Users'],
        security: [['bearerAuth' => []]],
    
        parameters: [
            new OA\Parameter(
                name: 'user',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
                example: 1
            ),
        ],
    
        responses: [
            new OA\Response(
                response: 200,
                description: 'User deleted successfully'
            ),
            new OA\Response(
                response: 404,
                description: 'User not found'
            ),
        ]
    )]
    public function destroy(): void {}
}