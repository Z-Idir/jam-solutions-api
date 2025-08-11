<?php
namespace Controllers;

use Schemas\GuideDemandSchema;
use Utils\Validator;
use Utils\EmailService;
use Services\GuideDemand as GuideDemandService;
use Exception;
use Controllers\HTTPResponse;

use OpenApi\Attributes as OA;

class GuideDemand {
    private GuideDemandService $service;

    public function __construct(GuideDemandService $service) {
        $this->service = $service;
    }
    #[OA\Post(
        path: '/guide-demands',
        summary: 'Request a guide',
        description: 'Send a PDF guide to the user and save their request.',
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent( // You can also use x-www-form-urlencoded if needed
                required: ['email', 'first_name'],
                properties: [
                    new OA\Property(property: 'email', type: 'string', format: 'email', example: 'user@example.com'),
                    new OA\Property(property: 'first_name', type: 'string', example: 'doe')
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Guide sent successfully',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Le guide a été envoyé à votre adresse email')
                    ]
                )
            ),
            new OA\Response(response: 400, description: 'Validation error'),
            new OA\Response(response: 500, description: 'Server error')
        ]
    )]

    public function requestGuide() {
        try {
            $validation = Validator::validate($_POST, GuideDemandSchema::creationSchema());

            if (!$validation['valid']) {
                return HTTPResponse::badRequest(new Exception($validation['error']));
            }

            $data = $validation['data'];

            // Send guide (assume a PDF path or static link to guide)
            $mail = new EmailService();
            $mail->sendWithAttachment(
                $data['email'],
                "Votre guide Jam Solutions",
                "Bonjour {$data['first_name']},\n\nMerci pour votre demande. Vous trouverez ci-joint le guide demandé.",
                __DIR__ . '/../../guide.pdf', // or any path you store it in
                'guide-jam-solutions.pdf'
            );

            // Save the demand
            $this->service->create($data);

            echo json_encode([
                'success' => true,
                'message' => "Le guide a été envoyé à votre adresse email"
            ]);

        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }

    public function getAll() {
        try{
            $limit = $_GET['limit'] ?? 10;
            $page = $_GET['page'] ?? 1;
            $data = $this->service->getAll($page,$limit);
            echo json_encode(['success' => true, 'data' => $data]);

        }catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }
    public function delete($id) {
    try {
        $deleted = $this->service->delete($id);
        if (!$deleted) {
            return HTTPResponse::notFound("Demande introuvable");
        }

        echo json_encode([
            'success' => true,
            'message' => "Demande supprimée avec succès"
        ]);
    } catch (Exception $e) {
        HTTPResponse::internalServerErr($e->getMessage());
    }
    }


    
}
