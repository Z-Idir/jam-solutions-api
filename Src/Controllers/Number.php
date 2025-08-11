<?php

namespace Controllers;

require_once __DIR__ . '/../../vendor/autoload.php';

use Services\Number as NumberService;
use DAO\Number as NumberDAO;
use Utils\Validator;
use Schemas\NumberSchema;
use Controllers\HTTPResponse;
use Exception;

class Number {
    private NumberService $service;

    public function __construct() {
        $this->service = new NumberService(new NumberDAO());
    }

    public function create() {
        try {
            $validation = Validator::validate($_POST, NumberSchema::creationSchema());

            if (!$validation['valid']) {
                HTTPResponse::badRequest(new Exception($validation['error']));
            }

            $number = $this->service->create($validation['data']);

            http_response_code(201);
            echo json_encode(['success' => true, 'data' => $number]);
        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }

    public function getAll() {
        try {
            $tag = $_GET['tag'] ?? null;
            $numbers = $this->service->getAll($tag);
            echo json_encode(['success' => true, 'data' => $numbers]);
        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }

    public function getOne($id) {
        try {
            $number = $this->service->getById($id);

            if (!$number) {
                HTTPResponse::notFound("Statistique non trouvée");
            }

            echo json_encode(['success' => true, 'data' => $number]);
        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }

    public function update($id) {
        try {
            $validation = Validator::validate($_POST, NumberSchema::updateSchema());

            if (!$validation['valid']) {
                HTTPResponse::badRequest(new Exception($validation['error']));
            }

            $number = $this->service->update($id, $validation['data']);

            if (!$number) {
                HTTPResponse::notFound("Statistique introuvable");
            }

            echo json_encode(['success' => true, 'data' => $number]);
        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }

    public function delete($id) {
        try {
            $deleted = $this->service->delete($id);

            if (!$deleted) {
                HTTPResponse::notFound("Statistique introuvable");
            }

            echo json_encode(['success' => true, 'message' => "Statistique supprimée avec succès"]);
        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }
}
