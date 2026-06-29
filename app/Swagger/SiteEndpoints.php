<?php

namespace App\Swagger;

use OpenApi\Attributes as OA;

final class SiteEndpoints
{
    #[OA\Get(
        path: '/api/sites',
        operationId: 'getSites',
        summary: 'Get list of sites',
        tags: ['Sites'],
        security: [['bearerAuth' => []]],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Sites retrieved successfully'
            ),
            new OA\Response(
                response: 401,
                description: 'Unauthorized'
            )
        ]
    )]
    public function index(): void {}
    #[OA\Post(
        path: '/api/sites',
        operationId: 'createSite',
        summary: 'Create site',
        tags: ['Sites'],
        security: [['bearerAuth' => []]],
    
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
    
                required: [
                    'nama_site',
                    'kode_site',
                    'username',
                    'password',
                ],
    
                properties: [
    
                    new OA\Property(
                        property: 'nama_site',
                        type: 'string',
                        example: 'Site Surabaya',
                    ),
    
                    new OA\Property(
                        property: 'kode_site',
                        type: 'string',
                        example: 'SBY001',
                    ),
    
                    new OA\Property(
                        property: 'area',
                        type: 'string',
                        nullable: true,
                        example: 'Surabaya',
                    ),
    
                    new OA\Property(
                        property: 'alamat',
                        type: 'string',
                        nullable: true,
                        example: 'Jl. Ahmad Yani',
                    ),
    
                    new OA\Property(
                        property: 'domain',
                        type: 'string',
                        nullable: true,
                        example: 'https://site-a.com',
                    ),
    
                    new OA\Property(
                        property: 'status',
                        type: 'string',
                        nullable: true,
                        example: 'active',
                    ),
    
                    new OA\Property(
                        property: 'username',
                        type: 'string',
                        example: 'site_sby',
                    ),
    
                    new OA\Property(
                        property: 'password',
                        type: 'string',
                        format: 'password',
                        example: '12345678',
                    ),
    
                    new OA\Property(
                        property: 'manager_security_id',
                        type: 'integer',
                        nullable: true,
                        example: 5,
                    ),
    
                ]
            )
        ),
    
        responses: [
            new OA\Response(response: 201, description: 'Site created successfully'),
            new OA\Response(response: 422, description: 'Validation error'),
        ]
    )]
    public function store(): void {}
    #[OA\Get(
        path: '/api/sites/{site}',
        operationId: 'showSite',
        summary: 'Get site detail',
        tags: ['Sites'],
        security: [['bearerAuth' => []]],
    
        parameters: [
            new OA\Parameter(
                name: 'site',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
                example: 1
            ),
        ],
    
        responses: [
            new OA\Response(response: 200, description: 'Site detail'),
            new OA\Response(response: 404, description: 'Site not found'),
        ]
    )]
    public function show(): void {}
    #[OA\Put(
        path: '/api/sites/{site}',
        operationId: 'updateSite',
        summary: 'Update site',
        tags: ['Sites'],
        security: [['bearerAuth' => []]],
    
        parameters: [
            new OA\Parameter(
                name: 'site',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
                example: 1
            ),
        ],
    
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
    
                required: [
                    'nama_site',
                    'kode_site',
                    'username',
                ],
    
                properties: [
    
                    new OA\Property(property: 'nama_site', type: 'string'),
                    new OA\Property(property: 'kode_site', type: 'string'),
                    new OA\Property(property: 'area', type: 'string', nullable: true),
                    new OA\Property(property: 'alamat', type: 'string', nullable: true),
                    new OA\Property(property: 'domain', type: 'string', nullable: true),
                    new OA\Property(property: 'status', type: 'string', nullable: true),
    
                    new OA\Property(
                        property: 'username',
                        type: 'string',
                        example: 'site_surabaya',
                    ),
    
                    new OA\Property(
                        property: 'password',
                        type: 'string',
                        format: 'password',
                        nullable: true,
                    ),
    
                    new OA\Property(
                        property: 'manager_security_id',
                        type: 'integer',
                        nullable: true,
                    ),
    
                ]
            )
        ),
    
        responses: [
            new OA\Response(response: 200, description: 'Site updated successfully'),
            new OA\Response(response: 422, description: 'Validation error'),
            new OA\Response(response: 404, description: 'Site not found'),
        ]
    )]
    public function update(): void {}
    #[OA\Delete(
        path: '/api/sites/{site}',
        operationId: 'deleteSite',
        summary: 'Delete site',
        description: 'Soft delete site beserta akun supersite.',
        tags: ['Sites'],
        security: [['bearerAuth' => []]],
    
        parameters: [
            new OA\Parameter(
                name: 'site',
                in: 'path',
                required: true,
                schema: new OA\Schema(type: 'integer'),
                example: 1
            ),
        ],
    
        responses: [
            new OA\Response(response: 200, description: 'Site deleted successfully'),
            new OA\Response(response: 404, description: 'Site not found'),
        ]
    )]
    public function destroy(): void {}
}