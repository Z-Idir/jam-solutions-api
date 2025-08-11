<?php

namespace Controllers;

require_once __DIR__ . "/../../vendor/autoload.php";

use Services\User as UserService;
use Services\ResetCode as CodeService;
use DAO\ResetCode as CodeDAO;
use Utils\Validator;
use Schemas\UserSchema;
use Controllers\HTTPResponse;
use Middlewares\Authenticator;
use Utils\EmailService;
use Carbon\Carbon;
use Exception;

class User {
    private UserService $service;
    private CodeService $codeService;

    public function __construct(UserService $service) {
        $this->service = $service;
        $this->codeService = new CodeService(new CodeDAO());
    }

    public function registerUser() {
        try {
            $validation = Validator::validate($_POST, UserSchema::creationSchema());

            if (!$validation['valid']) {
                HTTPResponse::badRequest(new Exception($validation['error']));
            }

            if ($this->service->checkExistance($validation['data']['email'])) {
                HTTPResponse::conflict("L'utilisateur existe déjà");
            }

            $validation['data']['password'] = password_hash($validation['data']['password'], PASSWORD_BCRYPT);
            $user = $this->service->create($validation['data']);

            // for added security
            // $resetLink = $this->createResetCode($user->id);
            // $emailService = new EmailService();
            // $emailService->sendFirstPasswordSet($user->email, $user->name, $resetLink);

            http_response_code(201);
            echo json_encode(['success' => true, 'data' => $user]);

        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }

    public function login() {
        try {
            $validation = Validator::validate($_POST, UserSchema::loginSchema());

            if (!$validation['valid']) {
                HTTPResponse::badRequest(new Exception($validation['error']));
            }
            $user = $this->service->findByEmail($validation['data']['email']);
            // print_r($validation['data']['email']);
            if (!$user || !password_verify($validation['data']['password'], $user->password)) {
                HTTPResponse::unauthorized(new Exception("Identifiants invalides"));
            }

            $tokenData = Authenticator::generateToken($user->id);
            $user->makeHidden(['password']);

            echo json_encode([
                'success' => true,
                'data' => [
                    'token' => $tokenData['token'],
                    'user' => $user,
                    'expires_in' => $tokenData['expires_in']
                ]
            ]);
        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }

    public function getAll() {
        try {
            $users = $this->service->getAll($_GET['page'] ?? 1, $_GET['limit'] ?? 10);
            echo json_encode(['success' => true, 'data' => $users]);
        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }

    public function getOne($id) {
        try {
            $user = $this->service->getUserById($id);
            if ($user) {
                echo json_encode(['success' => true, 'data' => $user]);
            } else {
                HTTPResponse::notFound('Utilisateur non trouvé');
            }
        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }

    public function update($id) {
        try {
            $validation = Validator::validate($_POST, UserSchema::updateSchema());

            if (!$validation['valid']) {
                HTTPResponse::badRequest(new Exception($validation['error']));
            }
            if(array_key_exists('password',$validation['data'])){
                $validation['data']['password'] = password_hash($validation['data']['password'], PASSWORD_BCRYPT);
            }
            $user = $this->service->update($id, $validation['data']);
            if (!$user) {
                HTTPResponse::notFound('Utilisateur non trouvé');
            }

            echo json_encode(['success' => true, 'data' => $user]);
        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }

    public function delete($id) {
        try {
            $deleted = $this->service->delete($id);
            if ($deleted) {
                echo json_encode(['success' => true, 'message' => "L'utilisateur a été supprimé avec succès"]);
            } else {
                HTTPResponse::notFound("Utilisateur introuvable");
            }
        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }

    public function requestReset() {
        try {
            $validation = Validator::validate($_POST, UserSchema::requestResetSchema());
            if (!$validation['valid']) {
                HTTPResponse::badRequest(new Exception($validation['error']));
            }

            $user = $this->service->findByEmail($validation['data']['email']);
            if ($user) {
                $token = bin2hex(random_bytes(32));
                $this->codeService->createResetCode($user->id, $token);
                $resetLink = $_ENV['PASSWORD_RESET_LINK'] . "?token={$token}";

                $mailer = new EmailService();
                $mailer->sendTo(
                    $user->email,
                    'Réinitialisation du mot de passe',
                    $user->name,
                    $resetLink
                );
            }

            echo json_encode([
                'success' => true,
                'message' => "Si l'email est enregistré, vous recevrez un lien de réinitialisation"
            ]);

        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }

    public function handlePasswordReset($token) {
        try {
            $validation = Validator::validate($_POST, UserSchema::passwordSchema());
            if (!$validation['valid']) {
                HTTPResponse::badRequest(new Exception($validation['error']));
            }

            $resetCode = $this->codeService->getResetCode($token);
            if (
                !$resetCode ||
                $resetCode->used ||
                Carbon::now()->greaterThan($resetCode->expires_at)
            ) {
                HTTPResponse::unauthorized(new Exception('Lien de réinitialisation invalide ou expiré'));
            }

            $user = $this->service->getUserById($resetCode->user_id);
            if (!$user) {
                HTTPResponse::unauthorized(new Exception('Utilisateur introuvable'));
            }

            $passwordHash = password_hash($validation['data']['password'], PASSWORD_BCRYPT);
            $user = $this->service->updatePassword($user->id, $passwordHash);
            $this->codeService->markAsUsed($resetCode->id);

            $token = Authenticator::generateToken($user->id);

            echo json_encode([
                'success' => true,
                'message' => 'Mot de passe réinitialisé avec succès',
                'data' => $user,
                'token' => $token
            ]);
        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }

    private function createResetCode($userId) {
        $token = bin2hex(random_bytes(32));
        $this->codeService->createResetCode($userId, $token);
        return $_ENV['PASSWORD_RESET_LINK'] . "?token={$token}";
    }
}
