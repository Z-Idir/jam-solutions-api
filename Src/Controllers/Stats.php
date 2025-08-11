<?php

namespace Controllers;

require_once __DIR__ . '/../../vendor/autoload.php';

use Services\Number as NumberService;
use DAO\Number as NumberDAO;
use Utils\Validator;
use Schemas\NumberSchema;
use Controllers\HTTPResponse;
use Exception;
use Services\Member as MemberService;
use Services\GuideDemand as GuideDemandService;
use Services\JobOffer as JobOfferService;;
use Services\User as UserService;

use DAO\Member as MemberDAO;
use DAO\GuideDemand as GuideDemandDAO;
use DAO\JobOffer as JobOfferDAO;;
use DAO\User as UserDAO;

class Stats {

    private $userService;
    private $jobOfferService;
    private $guideDemandService;
    private $teamMemberService;

    public function __construct() {
        $this->userService = new UserService(new UserDAO());
        $this->jobOfferService = new JobOfferService(new JobOfferDAO());
        $this->guideDemandService = new GuideDemandService(new GuideDemandDAO());
        $this->teamMemberService = new MemberService(new MemberDAO());
    }

    public function getStats() {
        try {
            $stats = [
                'users' => $this->userService->getCount(),
                'job_offers' => $this->jobOfferService->getCount(),
                'guide_requests' => $this->guideDemandService->getCount(),
                'team_members' => $this->teamMemberService->getCount(),
            ];

            header('Content-Type: application/json');
            echo json_encode([
                'success' => true,
                'data' => $stats
            ]);
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
}
