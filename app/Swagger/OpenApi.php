<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

#[OA\Info(
    version: '1.0.0',
    title: 'SIS Backend API',
    description: 'Dokumentasi API autentikasi SIS Backend.',
)]
#[OA\Server(
    url: '/',
    description: 'Current application host',
)]
#[OA\SecurityScheme(
    securityScheme: 'bearerAuth',
    type: 'http',
    scheme: 'bearer',
    bearerFormat: 'JWT',
    description: 'Masukkan JWT dengan format: Bearer <token>.',
)]
#[OA\Tag(
    name: 'Authentication',
    description: 'Login, logout, dan profil pengguna',
)]
#[OA\Tag(
    name: 'Users',
    description: 'Manajemen pengguna dan role',
)]
#[OA\Tag(
    name: 'Sites',
    description: 'Manajemen Site',
)]
final class OpenApi {}
