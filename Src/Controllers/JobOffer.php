<?php

namespace Controllers;

require_once __DIR__ . '/../../vendor/autoload.php';

use Services\JobOffer as JobOfferService;
use DAO\JobOffer as JobOfferDAO;
use Utils\Validator;
use Schemas\JobOfferSchema;
use Controllers\HTTPResponse;
use Middlewares\Authenticator;
use Exception;

class JobOffer {
    private JobOfferService $service;

    public function __construct() {
        $this->service = new JobOfferService(new JobOfferDAO());
    }

    public function create() {
        try {
            $validation = Validator::validate($_POST, JobOfferSchema::creationSchema());

            if (!$validation['valid']) {
                HTTPResponse::badRequest(new Exception($validation['error']));
            }

            $creatorId = Authenticator::getRequestContext('user_id');
            if (!$creatorId) {
                HTTPResponse::unauthorized(new Exception("Créateur non identifié"));
            }

            $validation['data']['creator_id'] = $creatorId;

            $offer = $this->service->create($validation['data']);

            http_response_code(201);
            echo json_encode(['success' => true, 'data' => $offer]);
        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }

    public function getAll() {
        function filterAdminRequest(&$status) {
            $user = Authenticator::tryToken();
            if((!$user && $status !== 'published')){
                $status = 'published';
            }
        }
        try {
            $page = $_GET['page'] ?? 1;
            $limit = $_GET['limit'] ?? 10;
            $status = $_GET['status'] ?? null;
            filterAdminRequest($status);
            $creatorId = $_GET['creator_id'] ?? null;
            $work_time = $_GET['work_time'] ?? null;
            $contract_type = $_GET['contract_type'] ?? null;
            $title = $_GET['title'] ?? null;


            $offers = $this->service->getAll($page, $limit, $status, $creatorId, $work_time, $contract_type,$title);

            echo json_encode(['success' => true, 'data' => $offers]);
        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
        
    }

    public function getOne($id) {
        try {
            $offer = $this->service->getById($id);

            if (!$offer) {
                HTTPResponse::notFound("Offre non trouvée");
            }

            echo json_encode(['success' => true, 'data' => $offer]);
        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }

    public function update($id) {
        try {
            $validation = Validator::validate($_POST, JobOfferSchema::updateSchema());

            if (!$validation['valid']) {
                HTTPResponse::badRequest(new Exception($validation['error']));
            }
            $offer = $this->service->update($id, $validation['data']);

            if (!$offer) {
                HTTPResponse::notFound("Offre non trouvée");
            }

            echo json_encode(['success' => true, 'data' => $offer]);
        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }

    public function delete($id) {
        try {
            $deleted = $this->service->delete($id);

            if (!$deleted) {
                HTTPResponse::notFound("Offre introuvable ou déjà supprimée");
            }

            echo json_encode(['success' => true, 'message' => "Offre supprimée avec succès"]);
        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }
}
