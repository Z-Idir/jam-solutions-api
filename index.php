<?php
require_once __DIR__.'/vendor/autoload.php';
use DB\Bootstrap;
use App\EnvConfig;
use App\Router;
use Controllers\HTTPResponse;

try{
    define('ENVIRONMENT','prod');
    header("Access-Control-Allow-Origin: *");
    header("Access-Control-Allow-Methods: GET, POST, OPTIONS,DELETE");
    header("Access-Control-Allow-Headers: Content-Type ,Authorization");
    if($_SERVER['REQUEST_METHOD'] == 'OPTIONS'){
        http_response_code(200);
        exit;
    }
    EnvConfig::setUp();
    Bootstrap::boot([
        'driver'    => 'mysql',
        'host'      => $_ENV['MYSQL_HOST'],
        'database'  => $_ENV['MYSQL_DATABASE'],
        'username'  => $_ENV['MYSQL_USER'],
        'password'  => $_ENV['MYSQL_PASSWORD'],
        'charset'   => 'utf8',
        'collation' => 'utf8_unicode_ci',
        'prefix'    => '',
    ]);
    $router = new Router();
    $uri = $_SERVER['REQUEST_URI'];
    parseRequestBody();
    // $router->setBasePath('/server.php');
    $match = $router->match();
    if($match){
        if(is_array($match) && is_callable($match['target'])){
            call_user_func($match['target'],...$match['params']);
        }
    }else{
        HTTPResponse::notFound("Route $uri non trouvée");
    }
    $requestBody = $_POST;
}catch(\Exception $e){
    http_response_code(500);
    if( ENVIRONMENT === "dev"){
        echo json_encode(['success'=>false,'error'=>$e->getMessage()]);
    }else{
        echo json_encode(['success'=>false,'error'=>"une erreur interne du serveur s'est produite"]);
    }
    die;
}
function parseRequestBody(){
    try{
        $headers = apache_request_headers();
        $methodsWithBodies = ['POST','PATCH','PUT'];
        if(!in_array($_SERVER['REQUEST_METHOD'],$methodsWithBodies)) return;
        $headers = apache_request_headers();
        $contentType = $headers['Content-Type'] ?? null;
        if($contentType == 'application/json'){
            $body = json_decode(file_get_contents('php://input'),true);
            $table = [];
            foreach($body as $key=>$thing){
                $table[$key] = $thing;
            }
            $_POST =  array_merge($table,$_POST);
        }
    }catch(Exception $e){
        throw $e;
    }
}

// echo HELLO;