<?php
namespace Controllers;

use Schemas\JobApplicationSchema;
use Utils\Validator;
use Utils\EmailService;
use Controllers\HTTPResponse;
use Exception;

use Services\JobOffer as JobOfferService;
use DAO\JobOffer as JobOfferDAO;
class JobApplication {

    // Inside your class:
    private JobOfferService $jobOfferService;

    public function __construct() {
        $this->jobOfferService = new JobOfferService(new JobOfferDAO());
    }

    public function submit() {
        try {
            $validation = Validator::validate($_POST, JobApplicationSchema::submissionSchema());

            if (!$validation['valid']) {
                return HTTPResponse::badRequest(new Exception($validation['error']));
            }

            if (!isset($_FILES['cv']) || $_FILES['cv']['error'] !== UPLOAD_ERR_OK) {
                return HTTPResponse::badRequest(new Exception('CV manquant ou invalide'));
            }

            $offerId = $_POST['job_offer_id'] ?? null;
            if (!$offerId || !is_numeric($offerId)) {
                return HTTPResponse::badRequest(new Exception('Offre non spécifiée ou invalide'));
            }

            $offer = $this->jobOfferService->getById($offerId);
            if (!$offer) {
                return HTTPResponse::badRequest(new Exception('Offre introuvable'));
            }

            $cvPath = $_FILES['cv']['tmp_name'];
            $cvName = $_FILES['cv']['name'];

            $name = $validation['data']['name'];
            $email = $validation['data']['email'];
            $telephone = $validation['data']['telephone'] ?? 'Non fourni';
            $address = $validation['data']['address'] ?? 'Non fournie';
            $motivation = $validation['data']['motivation_letter'] ?? 'Non fournie';

            $subject = "Nouvelle candidature de {$name} pour '{$offer->title}'";
            $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
            $body = "Nom: {$name}\n"
                . "post: {$offer->title}\n"
                . "Email: {$email}\n"
                . "Téléphone: {$telephone}\n"
                . "Adresse: {$address}\n\n"
                . "Offre: {$offer->title} ({$offer->contract_type}) - {$offer->location}\n\n"
                . "Lettre de motivation:\n{$motivation}";
            $body = mb_convert_encoding($body, 'UTF-8', 'auto');

            $mailService = new EmailService();
            $mailService->sendWithAttachment(
                $_ENV['RECEPTION_EMAIL'],
                $encodedSubject,
                $body,
                $cvPath,
                $cvName
            );

            echo json_encode([
                'success' => true,
                'message' => 'Candidature envoyée avec succès'
            ]);

        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }

    public function submitSpontaneous() {
        try {
            $validation = Validator::validate($_POST, JobApplicationSchema::spontaneousSchema());

            if (!$validation['valid']) {
                return HTTPResponse::badRequest(new Exception($validation['error']));
            }

            if (!isset($_FILES['cv']) || $_FILES['cv']['error'] !== UPLOAD_ERR_OK) {
                return HTTPResponse::badRequest(new Exception('CV manquant ou invalide'));
            }

            $cvPath = $_FILES['cv']['tmp_name'];
            $cvName = $_FILES['cv']['name'];

            $name = $validation['data']['name'];
            $email = $validation['data']['email'];
            $telephone = $validation['data']['telephone'] ?? 'Non fourni';
            $address = $validation['data']['address'] ?? 'Non fournie';
            $motivation = $validation['data']['motivation_letter'] ?? 'Non fournie';

            $subject = "Candidature spontanée de {$name}";
            $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';

            $body = "Nom: {$name}\n"
                . "Email: {$email}\n"
                . "Téléphone: {$telephone}\n"
                . "Adresse: {$address}\n\n"
                . "Lettre de motivation:\n{$motivation}";
            $body = mb_convert_encoding($body, 'UTF-8', 'auto');

            $mailService = new EmailService();
            $mailService->sendWithAttachment(
                $_ENV['RECEPTION_EMAIL'],
                $encodedSubject,
                $body,
                $cvPath,
                $cvName
            );

            echo json_encode([
                'success' => true,
                'message' => 'Candidature spontanée envoyée avec succès'
            ]);

        } catch (Exception $e) {
            HTTPResponse::internalServerErr($e->getMessage());
        }
    }


}
