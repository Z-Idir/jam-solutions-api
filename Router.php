<?php

namespace App;

require_once __DIR__.'/vendor/autoload.php';

use AltoRouter;
use Controllers\JobOffer as JobOfferController;
use Controllers\Number as NumberController;
use Controllers\User as UserController;
use Controllers\Member as MemberController;
use Controllers\JobApplication as JobApplicationController;
use Controllers\GuideDemand as GuideDemandController;
use Controllers\Contact as ContactController;
use Controllers\Stats as StatsController;

use Services\JobOffer as JobOfferService;
use Services\Number as NumberService;
use Services\User as  UserService;
use Services\Member as MemberService;
use Services\GuideDemand as GuideDemandService;


use DAO\JobOffer as JobOfferDAO;
use DAO\Number as NumberDAO;
use DAO\User as UserDAO;
use DAO\Member as MemberDAO;
use DAO\GuideDemand as GuideDemandDAO;
use Illuminate\Auth\Middleware\Authenticate;
use Middlewares\Authenticator;
use Utils\Uploader;

class Router extends AltoRouter {
    private $jobOffer;
    private $number;
    private $user;
    private $member;
    private $jobApplication;
    private $guideDemand;
    private $contact;

    public function __construct()
    {
        $this->jobOffer = new JobOfferController(new JobOfferService(new JobOfferDAO()));
        $this->number = new NumberController(new NumberService(new NumberDAO()));
        $this->user = new UserController(new UserService(new UserDAO()));
        $this->member = new MemberController(new MemberService(new MemberDAO()));
        $this->jobApplication = new JobApplicationController();
        $this->guideDemand = new GuideDemandController(new GuideDemandService(new GuideDemandDAO()));
        $this->contact = new ContactController();
        $this->setupRoutes();
        // if($_ENV['ENVIRONMENT'] !== 'dev'){
        //     echo 'devvvv';
        //     $this->setBasePath('/jamSolutions/server');
        // }
    }
    private function setupRoutes() {
        $this->setBasePath($_ENV['API_BASE_URL']);
        $this->jobOfferRoutes();
        $this->numberRoutes();
        $this->userRoutes();
        $this->memberRoutes();
        $this->jobApplicationRoutes();
        $this->guideDemandRoutes();
        $this->statsRoutes();
        $this->map('POST',"/contact",function() {
            $this->contact->submitContactForm();
        });
        $this->map('GET | POST','/api',function(){
            echo 'Hey welcome to the API';
        });
        $this->map('POST','/Auth/[a:role]',function($role){
            Authenticator::authenticate($role,function(){
                echo json_encode(['message'=>'auth']);
            });
        });
    }
    private function jobOfferRoutes(){
    $cntrl = $this->jobOffer;

    $this->map('POST','/jobOffer',function() use ($cntrl){
        Authenticator::authenticate('admin', function() use ($cntrl) {
            $cntrl->create();
        });
    });

    $this->map('GET','/jobOffer',function() use ($cntrl){
        $cntrl->getAll();
    });

    $this->map('GET','/jobOffer/[i:id]',function($id) use ($cntrl){
        $cntrl->getOne($id);
    });

    $this->map('POST','/jobOffer/[i:id]',function($id) use ($cntrl){
        Authenticator::authenticate('admin', function() use ($cntrl,$id) {
            $cntrl->update($id);
        });
    });

    $this->map('DELETE','/jobOffer/[i:id]',function($id) use ($cntrl){
        Authenticator::authenticate('admin', function() use ($cntrl,$id) {
            $cntrl->delete($id);
        });
    });
}
private function statsRoutes() {
    $cntrl = new StatsController();
    $this->map('GET', '/stats', function() use($cntrl){
        Authenticator::authenticate('admin', function() use ($cntrl) {
            $cntrl->getStats();
        });
    });
}
private function numberRoutes(){
    $cntrl = $this->number;

    $this->map('POST','/number',function() use ($cntrl){
        Authenticator::authenticate('superadmin', function() use ($cntrl) {
            $cntrl->create();
        });
    });

    $this->map('GET','/number',function() use ($cntrl){
        $cntrl->getAll();
    });

    $this->map('GET','/number/[i:id]',function($id) use ($cntrl){
        $cntrl->getOne($id);
    });

    $this->map('POST','/number/[i:id]',function($id) use ($cntrl){
        Authenticator::authenticate('superadmin', function() use ($cntrl,$id) {
            $cntrl->update($id);
        });
    });

    $this->map('DELETE','/number/[i:id]',function($id) use ($cntrl){
        Authenticator::authenticate('superadmin', function() use ($cntrl,$id) {
            $cntrl->delete($id);
        });
    });
}

private function userRoutes(){
    $cntrl = $this->user;

    // Create/register user (admin only)
    $this->map('POST', '/user/register', function() use ($cntrl){
        Authenticator::authenticate('superadmin', function() use ($cntrl){
            $cntrl->registerUser();
        });
    });

    // Login
    $this->map('POST', '/user/login', function() use ($cntrl){
        $cntrl->login();
    });

    // Get all users for org (admin only)
    $this->map('GET', '/user', function() use ($cntrl){
        Authenticator::authenticate('admin', function() use ($cntrl){
            $cntrl->getAll();
        });
    });

    // Get one user
    $this->map('GET', '/user/[i:id]', function($id) use ($cntrl){
        Authenticator::authenticate('admin', function() use ($cntrl, $id){
            $cntrl->getOne($id);
        });
    });

    // Update user
    $this->map('POST', '/user/[i:id]', function($id) use ($cntrl){
        Authenticator::authenticate('admin', function() use ($cntrl, $id){
            $cntrl->update($id);
        });
    });

    // Delete user
    $this->map('DELETE', '/user/[i:id]', function($id) use ($cntrl){
        Authenticator::authenticate('superadmin', function() use ($cntrl, $id){
            $cntrl->delete($id);
        });
    });

    // Force password reset on first login
    $this->map('POST', '/user/forced_password_reset', function() use ($cntrl){
        Authenticator::allowForcedPasswordReset(function() use ($cntrl){
            $cntrl->resetPasswordOnFirstLogin();
        });
    });

    // Password reset request
    $this->map('POST', '/user/password/reset/request', function() use ($cntrl){
        $cntrl->requestReset();
    });

    // Password reset with token
    $this->map('POST', '/user/password/reset/verify/[a:token]', function($token) use ($cntrl){
        $cntrl->handlePasswordReset($token);
    });

    // Optional: form page for password reset (only if you render a page)
    $this->map('GET', '/user/password/forgot', function() use ($cntrl){
        $cntrl->renderForgotPasswordForm();
    });
}

private function memberRoutes() {
    $cntrl = $this->member;
    $uploadFolder = __DIR__."/uploads/members";
    // Create a new member
    $this->map('POST', '/member', function () use ($cntrl,$uploadFolder) {
        Authenticator::authenticate('admin', function () use ($cntrl,$uploadFolder) {
            $_POST['profile_picture'] = Uploader::uploadImage($_FILES['profile_picture']??null,$uploadFolder,false,'profile_picture',false);
            $cntrl->create();
        });
    });

    // Get all members
    $this->map('GET', '/member', function () use ($cntrl) {
        // Publicly accessible if you want to list members on the website
        $cntrl->getAll();
    });

    // Get one member by ID
    $this->map('GET', '/member/[i:id]', function ($id) use ($cntrl) {
        $cntrl->getOne($id);
    });

    // Update a member
    $this->map('POST', '/member/[i:id]', function ($id) use ($cntrl,$uploadFolder) {
        Authenticator::authenticate('admin', function () use ($cntrl, $id,$uploadFolder) {
            $_POST['profile_picture'] = Uploader::uploadImage($_FILES['profile_picture']??null,$uploadFolder,false,'profile_picture',false);
            $cntrl->update($id,$uploadFolder);
        });
    });

    // Delete a member
    $this->map('DELETE', '/member/[i:id]', function ($id) use ($cntrl,$uploadFolder) {
        Authenticator::authenticate('admin', function () use ($cntrl, $id,$uploadFolder) {
            $cntrl->delete($id,$uploadFolder);
        });
    });
}

private function jobApplicationRoutes() {
    $cntrl = $this->jobApplication;
    $uploadFolder = __DIR__."/uploads/members";
    // Create a new member
    $this->map('POST', '/application', function () use ($cntrl,$uploadFolder) {
            // $_POST['profile_picture'] = Uploader::uploadImage($_FILES['profile_picture']??null,$uploadFolder,false,'profile_picture',false);
            $cntrl->submit();
    });
    $this->map('POST', '/application/spontaneous', function () use ($cntrl,$uploadFolder) {
            // $_POST['profile_picture'] = Uploader::uploadImage($_FILES['profile_picture']??null,$uploadFolder,false,'profile_picture',false);
            $cntrl->submitSpontaneous();
    });
}
private function guideDemandRoutes() {
    $cntrl = $this->guideDemand;

    $this->map('POST', '/request_guide', function () use ($cntrl) {
        $cntrl->requestGuide();
    });
    $this->map('GET', '/request_guide', function() use ($cntrl) {
        Authenticator::authenticate("admin", function() use ($cntrl) {
            $cntrl->getAll();
        });
    });
    // Admin-protected endpoint to delete a specific guide request
    $this->map('DELETE', '/request_guide/[i:id]', function($id) use ($cntrl) {
        Authenticator::authenticate("admin", function() use ($cntrl, $id) {
            $cntrl->delete($id);
        });
    });
}




}