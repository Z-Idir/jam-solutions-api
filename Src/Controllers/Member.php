<?php
namespace Controllers;

use Services\Member as MemberService;
use Schemas\MemberSchema;
use Utils\Validator;
use Controllers\HTTPResponse;
use Exception;
use Middlewares\Authenticator;
use OpenApi\Attributes as OA;

class Member {
    private MemberService $service;
    private $pfpBaseUrl;

    public function __construct(MemberService $service) {
        $this->service = $service;
        $this->pfpBaseUrl = $_ENV['UPLOADS_URL']."members";
    }
    #[OA\Post(
        path: '/members',
        summary: 'Create a new member',
        description: 'Creates a member. Requires authentication. Accepts a profile picture and basic info.',
        security: [['bearerAuth' => []]], // requires #[OA\SecurityScheme] somewhere globally
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\MediaType(
                mediaType: 'multipart/form-data',
                schema: new OA\Schema(
                    type: 'object',
                    required: ['first_name', 'last_name', 'years_of_experience'],
                    properties: [
                        new OA\Property(
                            property: 'first_name',
                            type: 'string',
                            example: 'Idir'
                        ),
                        new OA\Property(
                            property: 'last_name',
                            type: 'string',
                            example: 'Zeggane'
                        ),
                        new OA\Property(
                            property: 'years_of_experience',
                            type: 'integer',
                            example: 4
                        ),
                        new OA\Property(
                            property: 'linkedin_profile',
                            type: 'string',
                            example: 'https://linkedin.com/in/idir'
                        ),
                        new OA\Property(
                            property: 'profile_picture',
                            type: 'string',
                            format: 'binary',
                            description: 'Optional profile image upload'
                        ),
                        new OA\Property(
                            property: 'title',
                            type: 'string',
                            description: 'Job title or position of the member'
                        )
                    ]
                )
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Member successfully created',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'data', ref: '#/components/schemas/Member')
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Validation error'),
            new OA\Response(response: 401, description: 'Unauthorized'),
            new OA\Response(response: 500, description: 'Internal server error')
        ]
    )]

    public function create() {
        try {
            $authUser = Authenticator::getRequestContext('user');
            $_POST['creator_id'] = $authUser->id;

            $validation = Validator::validate($_POST, MemberSchema::creationSchema());
            if (!$validation['valid']) {
                return HTTPResponse::badRequest(new Exception($validation['error']));
            }
            if(array_key_exists('profile_picture',$validation['data'])){
                $validation['data']['profile_picture'] = $this->pfpBaseUrl.DIRECTORY_SEPARATOR.$validation['data']['profile_picture'] ;
            }
            $member = $this->service->create($validation['data']);
            echo json_encode(['success' => true, 'data' => $member]);
        } catch (\Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }

    public function getAll() {
        try {
            $page = $_GET['page'] ?? 1;
            $limit = $_GET['limit'] ?? 10;

            $members = $this->service->getAll($page, $limit);
            echo json_encode(['success' => true, 'data' => $members]);
        } catch (\Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }

    public function getOne($id) {
        $member = $this->service->getById($id);
        if (!$member) return HTTPResponse::notFound("Membre introuvable");
        echo json_encode(['success' => true, 'data' => $member]);
    }

    public function update($id,$uploadFolder) {
        try {
            $validation = Validator::validate($_POST, MemberSchema::updateSchema());
            if (!$validation['valid']) return HTTPResponse::badRequest(new Exception($validation['error']));
            if(array_key_exists('profile_picture',$validation['data'])){
                $validation['data']['profile_picture'] = $this->pfpBaseUrl.DIRECTORY_SEPARATOR.$validation['data']['profile_picture'] ;
            }
            $member = $this->service->update($id, $validation['data'],$uploadFolder);
            if (!$member) return HTTPResponse::notFound("Membre introuvable");
            echo json_encode(['success' => true, 'data' => $member]);
        } catch (\Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }

    public function delete($id,$uploadFolder) {
        $deleted = $this->service->delete($id,$uploadFolder);
        if (!$deleted) return HTTPResponse::notFound("Suppression impossible");
        echo json_encode(['success' => true, 'message' => 'Membre supprimé']);
    }
}
