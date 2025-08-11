<?php
require_once __DIR__."/vendor/autoload.php";

use App\EnvConfig;
use Utils\Uploader;

try{
    EnvConfig::setUp();
    print_r($_FILES);
    Uploader::uploadImage($_FILES['image']??null,'./testUploads',false,'image',true);

}catch(Exception $e){
    echo $e;
}