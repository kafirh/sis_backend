<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

final class AuthEndpoints
{
    #[OA\Post(
        path: '/api/auth/login',
        operationId: 'login',
        summary: 'Login',
        description: 'Login menggunakan username dan password. Password dikirim sebagai request body biasa melalui HTTPS dan diverifikasi terhadap hash password Laravel.',
        tags: ['Authentication'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                required: ['username', 'password'],
                properties: [
                    new OA\Property(
                        property: 'username',
                        type: 'string',
                        example: 'admin',
                    ),
                    new OA\Property(
                        property: 'password',
                        type: 'string',
                        format: 'password',
                        example: '12345678',
                    ),
                ],
                example: [
                    'username' => 'superadmin',
                    'password' => '12345678',
                ],
            ),
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Login berhasil',
                content: new OA\JsonContent(
                    required: ['access_token', 'token_type', 'expires_in', 'user'],
                    properties: [
                        new OA\Property(
                            property: 'access_token',
                            type: 'string',
                            example: 'eyJ0eXAiOiJKV1QiLCJhbGciOiJFUzI1NiJ9.eyJzdWIiOiIxIiwidXNlcm5hbWUiOiJzdXBlcmFkbWluIiwicm9sZSI6InN1cGVyYWRtaW4ifQ.signature',
                        ),
                        new OA\Property(property: 'token_type', type: 'string', example: 'Bearer'),
                        new OA\Property(property: 'expires_in', type: 'integer', example: 3600),
                        new OA\Property(
                            property: 'user',
                            type: 'object',
                            required: ['id', 'username', 'name', 'role'],
                            properties: [
                                new OA\Property(property: 'id', type: 'integer', example: 1),
                                new OA\Property(property: 'username', type: 'string', example: 'superadmin'),
                                new OA\Property(property: 'name', type: 'string', nullable: true, example: 'Super Admin'),
                                new OA\Property(property: 'role', type: 'string', example: 'superadmin'),
                            ],
                        ),
                    ],
                ),
            ),
            new OA\Response(response: 401, description: 'Username atau password salah'),
            new OA\Response(response: 422, description: 'Validasi gagal'),
        ],
    )]
    public function login(): void {}

    #[OA\Post(
        path: '/api/auth/logout',
        operationId: 'logout',
        summary: 'Logout dan invalidasi JWT',
        tags: ['Authentication'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Logout berhasil',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(
                            property: 'message',
                            type: 'string',
                            example: 'Logged out successfully',
                        ),
                    ],
                ),
            ),
            new OA\Response(response: 401, description: 'Token tidak ada, tidak valid, atau kedaluwarsa'),
        ],
    )]
    public function logout(): void {}

    #[OA\Get(
        path: '/api/auth/profile',
        operationId: 'profile',
        summary: 'Ambil profil pengguna yang sedang login',
        tags: ['Authentication'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Profil pengguna',
                content: new OA\JsonContent(
                    required: ['id', 'username', 'name', 'role'],
                    properties: [
                        new OA\Property(property: 'id', type: 'integer', example: 1),
                        new OA\Property(property: 'username', type: 'string', example: 'superadmin'),
                        new OA\Property(property: 'name', type: 'string', nullable: true, example: 'Super Admin'),
                        new OA\Property(property: 'role', type: 'string', example: 'superadmin'),
                    ],
                ),
            ),
            new OA\Response(response: 401, description: 'Token tidak ada, tidak valid, atau kedaluwarsa'),
        ],
    )]
    public function profile(): void {}
}
