<?php
namespace App;
require_once __DIR__.'/vendor/autoload.php'; 
use Dotenv\Dotenv; 
use Exception;
class EnvConfig{
    private static $dotenv = null;
    public static function setUp(){
        try{
            if(!self::$dotenv){
                self::$dotenv = Dotenv::createImmutable(__DIR__,'./.env');
                self::$dotenv->load();
            }
        }catch(Exception $e){
            throw new Exception("failed to load env variables",0,$e);
        }
    }
    public static function test() {
        echo 'env config test';
    }
}