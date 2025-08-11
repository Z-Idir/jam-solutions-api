<?php

namespace Middlewares;

require_once __DIR__."/../../vendor/autoload.php";

use Exception;

use Services\User as UserService;
use Controllers\HTTPResponse;

use Firebase\JWT\JWT;

use Firebase\JWT\Key;
use Firebase\JWT\ExpiredException;
use GrahamCampbell\ResultType\Success;

use DAO\User as UserDAO;

use function PHPUnit\Framework\isEmpty;

class Authenticator {
    private static $requestContext = [];
    private static function getBearerToken(){
        try{
            $headers = getallheaders();
            $authHeader = $headers['Authorization'] ?? null;
            if(!$authHeader){
                return null;
            }
            $token = str_replace('Bearer ', '', $authHeader);
            return $token;
        }catch(Exception $e){
            throw $e;
        }
    }

    public static  function protect($next){

        try {

            $userService = new UserService(new UserDAO());

            $token = static::getBearerToken();

            if (!$token) {
                return static::unauthorized(new Exception('Aucun jeton fourni'));
            }

            $decoded = static::verifyToken($token);
            $userId = $decoded->id ?? null;

            if(!$userId || !($user = $userService->getUserById($userId))){
                return static::unauthorized(new Exception('Jeton invalide'));
            }

            return $next($userId);

        } catch (Exception $e) {
            // echo $e;
            return static::unauthorized($e);

        }

    }

    public static function admin($id,$next){

        try{
            //to avoid any userId injection in the request body
            $_POST['userId'] = null;

            $userService = new UserService(new UserDAO());

            if($userService->getUserById($id)) {

                $_POST['userId'] = $id;
                return $next();
            }

        }catch(Exception $e){
            return static::unauthorized($e);
        }
    }
    public static function authenticate($requiredRole = "admin", $next = null) {
        if ($next === null) {
            $next = function() {
                return true;
            };
        }

        try {
            $token = static::getBearerToken();
            if (!$token) {
                throw new Exception('Aucun jeton fourni');
            }

            $decoded = static::verifyToken($token);
            if (!$decoded) {
                throw new Exception('Jeton invalide');
            }

            $userId = $decoded->id ?? null;
            // Case 1: Special logic for SUPERADMIN
            if ($requiredRole === 'superadmin') {
                $superEmail = $_ENV['SUPER_ADMIN_EMAIL'] ?? null;

                if (!$superEmail) {
                    throw new Exception("Email du superadmin non défini dans l'environnement");
                }

                $userService = new UserService(new UserDAO());
                $user = $userId ? $userService->getUserById($userId) : null;

                if (!$user || $user->email !== $superEmail) {
                    throw new Exception("Accès réservé au superadmin");
                }

                // if ($user->must_reset_password) {
                //     return HTTPResponse::forbidden('', [
                //         'error' => 'password_reset_required',
                //         'message' => "La réinitialisation du mot de passe est requise avant d'accéder à cette ressource"
                //     ]);
                // }

                static::setRequestContext('user', $user);
                static::setRequestContext('user_id', $user->id);

                return $next();
            }

            // Case 2: Default behavior (for 'admin' and others)
            $userService = new UserService(new UserDAO());
            $user = $userId ? $userService->getUserById($userId) : null;

            if (!$userId || !$user) {
                throw new Exception('Jeton invalide');
            }

            // if ($user->must_reset_password) {
            //     return HTTPResponse::forbidden('', [
            //         'error' => 'password_reset_required',
            //         'message' => "La réinitialisation du mot de passe est requise avant d'accéder à cette ressource"
            //     ]);
            // }

            static::setRequestContext('user', $user);
            static::setRequestContext('user_id', $user->id);

            return $next();

        } catch (Exception $e) {
            return static::unauthorized($e);
        }
    }
    public static function tryToken(){
        try {
            $token = static::getBearerToken();
            if (!$token) return null;

            $decoded = static::verifyToken($token);
            if (!$decoded) return null;

            $userId = $decoded->id ?? null;
            if (!$userId) return null;

            $userService = new UserService(new UserDAO());
            $user = $userService->getUserById($userId);
            if (!$user) return null;

            static::setRequestContext('user', $user);
            static::setRequestContext('user_id', $user->id);

            return $user;

        } catch (Exception $e) {
            return null; // Token invalid or some error → just treat as unauthenticated
        }
    }


    public static function allowForcedPasswordReset($next = null){
        if ($next === null) {
            $next = function() {
                return true;
            };
        }
        try {
            $userService = new UserService(new UserDAO());
            $token = static::getBearerToken();
            if (!$token) {
                throw new Exception('Aucun jeton fourni');
            }
    
            $decoded = static::verifyToken($token);
            if (!$decoded) {
                throw new Exception('Jeton invalide');
            }
            $userId = $decoded->id ?? null;
            $orgId = $decoded->organization_id ?? null;
            $forceReset = $decoded->force_reset ?? false;
    
            $user = $userId ? $userService->getUserById($userId) : null;
    
            if (!$orgId || !$userId || !$user) {
                throw new Exception('Jeton invalide');
            }
            static::setRequestContext('user', $user);
            
            // Enforce password reset if flag is set in token OR in database
            if ($forceReset || $user->must_reset_password) {
                return $next();
            }
        } catch (Exception $e) {
            return static::unauthorized($e);
        }
    }
    
    private static function setRequestContext(string $key,$value){
        try{
            static::$requestContext[$key] = $value;
            return true;
        }catch(Exception $e){
            throw $e;
        }
    }
    public static function getRequestContext(string $key){
        try{
            return static::$requestContext[$key] ? static::$requestContext[$key] : null;
        }catch(Exception $e){
            throw $e;
        }
    }

    public static function generateToken($id,$forceReset = false) {
        $expireIn = isset($_ENV['JWT_EXPIRE']) ? intval($_ENV['JWT_EXPIRE']) : 3600;// Expiration: defaults to 1 hour
        $payload = [
            'force_reset'=> $forceReset,    //Force reset password flag
            'id' => $id,                    // User ID
            'iat' => time(),                // Issued at: current time
            'exp' => time() + $expireIn
        ];
        $token = JWT::encode($payload, $_ENV['JWT_SECRET'], 'HS256');
        return [
            'token' => $token,
            'expires_in' => $expireIn
        ];
    }

    public static function verifyToken($token) {
        try {
            $decoded = JWT::decode($token, new Key($_ENV['JWT_SECRET'], 'HS256'));
            return $decoded; // Token is valid
        }catch (Exception $e) {
            // if(isEmptyOrNullString($token))
            return null;
        } catch (ExpiredException $e) {
            throw new Exception("Le jeton a expiré", 401);
        } 
    }
    
    public static function visitor($req, $res, $next)

    {

        $user = $req->user;

        if ($user && $user->role === "visitor" && $user->is_verified) {

            return $next($req, $res);

        }



        return $res->withJson(["message" => "Accès refusé: Vous devez vous authentifier en tant que visiteur."], 401);

    }



    

    



    

    public static function visitorOrAdmin($req, $res, $next)

    {

        $user = $req->user;

        if ($user && ($user->role === "visitor" || $user->role === "admin") && $user->is_verified) {

            return $next($req, $res);

        }



        return $res->withJson(["message" => "Accès refusé: Vous devez être un visiteur ou un admin vérifié."], 401);

    }

    



    

   
    public static function unauthorized($error){
        http_response_code(401);

        echo json_encode([

            'success' => false,

            'error' => $error->getMessage()

        ]);

        exit;

    }

}

//example usage 

// Authenticator::protect(function($id){

//     Authenticator::admin($id,function(){

//         Authenticator::hello();

//     });

// });



