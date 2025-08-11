<?php
namespace Schemas;

use Respect\Validation\Validator as v;
use OpenApi\Attributes as OA;

class MemberSchema {
    #[OA\Schema(
        schema: 'Member',
        type: 'object',
        required: ['first_name', 'last_name', 'title', 'years_of_experience', 'creator_id'],
        properties: [
            new OA\Property(property: 'id', type: 'integer', example: 1),
            new OA\Property(property: 'first_name', type: 'string', minLength: 2, maxLength: 50, example: 'Idir'),
            new OA\Property(property: 'last_name', type: 'string', minLength: 2, maxLength: 50, example: 'Zeggane'),
            new OA\Property(property: 'title', type: 'string', minLength: 2, maxLength: 100, example: 'Senior Developer'),
            new OA\Property(property: 'years_of_experience', type: 'integer', minimum: 0, maximum: 100, example: 5),
            new OA\Property(property: 'creator_id', type: 'integer', example: 2),
            new OA\Property(
                property: 'profile_picture',
                type: 'string',
                nullable: true,
                example: 'http://localhost/uploads/members/idir.jpg'
            ),
            new OA\Property(
                property: 'linkedin_profile',
                type: 'string',
                format: 'uri',
                nullable: true,
                example: 'https://linkedin.com/in/idirzeggane'
            ),
            new OA\Property(
                property: 'created_at',
                type: 'string',
                format: 'date-time',
                example: '2025-07-16T10:15:30Z'
            )
        ]
    )]


    public static function creationSchema() {
        return [
            'first_name' => v::stringType()->length(2, 50)->notEmpty(),
            'last_name' => v::stringType()->length(2, 50)->notEmpty(),
            'title' => v::stringType()->length(2, 100)->notEmpty(),
            'years_of_experience' => v::intVal()->min(0)->max(100)->notEmpty(),
            'creator_id' => v::intVal()->positive()->notEmpty(),
            'profile_picture' => v::optional(v::stringType()->length(1, 255)), // image URL
            'linkedin_profile' => v::optional(v::url()->length(5, 255))
        ];
    }

    public static function updateSchema() {
        return [
            'first_name' => v::optional(v::stringType()->length(2, 50)),
            'last_name' => v::optional(v::stringType()->length(2, 50)),
            'title' => v::optional(v::stringType()->length(2, 100)),
            'years_of_experience' => v::optional(v::intVal()->min(0)->max(100)),
            'profile_picture' => v::optional(v::stringType()->length(1, 255)),
            'linkedin_profile' => v::optional(v::url()->length(5, 255))
        ];
    }
}
