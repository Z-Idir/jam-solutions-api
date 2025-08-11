<?php
namespace Controllers;

use Schemas\ContactSchema;
use Utils\Validator;
use Utils\EmailService;
use Services\GuideDemand as GuideDemandService;
use Exception;
use Controllers\HTTPResponse;

use OpenApi\Attributes as OA;

class Contact {
    public function submitContactForm() {
        try {
            // $data = [
            //     'name' => trim($_POST['name'] ?? ''),
            //     'email' => trim($_POST['email'] ?? ''),
            //     'phone' => trim($_POST['phone'] ?? ''),
            //     'message' => trim($_POST['message'] ?? ''),
            // ];

            $validation = Validator::validate($_POST, ContactSchema::creationSchema());

            if (!$validation['valid']) {
                return HTTPResponse::badRequest(new Exception($validation['error']));
            }
            $name = $validation['data']['name'];
            $email = $validation['data']['email'];
            $phone = $validation['data']['phone'];
            $message = $validation['data']['message'];

            $subject = "Nouveau message de contact de {$name}";
            $body = "
                <h2>Nouvelle demande de contact</h2>
                <p><strong>Nom:</strong> {$name}</p>
                <p><strong>Email:</strong> {$email}</p>
                <p><strong>Téléphone:</strong> {$phone}</p>
                <p><strong>Message:</strong><br>{$message}</p>
            ";

            $emailService = new EmailService();
            $emailService->sendEmail($subject, $body);

            echo json_encode([
                'success' => true,
                'message' => "Message envoyé avec succès"
            ]);
        } catch (Exception $e) {
            return HTTPResponse::internalServerErr($e->getMessage());
        }
    }

}
