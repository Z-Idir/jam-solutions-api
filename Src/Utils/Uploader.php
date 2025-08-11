<?php

namespace Utils;

require_once __DIR__."/../../vendor/autoload.php";

use Exception;



use function Illuminate\Filesystem\join_paths;




class Uploader{

    /**

     * upload an image to a set folder and append the filename to post superglobal under ['image']

     * 

     * 

     * @param string $imageFile the image file to be uploaded

     * @param string $uploadFolder the folder in which to upload

     * @param boolean $pathReturn defaults to false determines whether the function should return the relative path of the image upon creation

     * @param string $varAppend the var name to which append the image name in the post super global

     * @return string return the uploaded image fileName

     * @throws Exception when a mime type isnt accepted

     */

    public static function uploadImage($imageFile,$uploadFolder='../../../uploads',$pathReturn = false,$varAppend='image',$required=true){
        try{
            // this is the limit for images to be saved without compression, above this will have to get compressed
            $maxSize = 3 * 1024 * 1024; // 3MB
            // this is the hard limit images above this size wont be compressed and be rejected as too big
            $hardSizeLimit =  8 * 1024 * 1024; // 8MB
            if(!$required ){
                if(!$imageFile ||$imageFile['error'] == UPLOAD_ERR_NO_FILE){
                    return;
                }
            }elseif(!isset($imageFile)){
                throw new Exception('image file required');
            }
            
            if( $imageFile['error'] != UPLOAD_ERR_OK){
                
                throw new Exception('No file uploaded or an error occurred during upload');
                
            }
            
            
            $fileType = mime_content_type($imageFile['tmp_name']);
            
            $allowedMimeType = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            
            if(!in_array($fileType,$allowedMimeType)){
                
                throw new Exception('Invalid file type. Only JPEG, PNG, GIF, and WEBP files are allowed');
                
            }
            
            //creer le dossier des uploads si il n'existe pas
            
            if(!file_exists($uploadFolder)){
                
                mkdir($uploadFolder,0755,true);
                
            }
            
            $imageFileName = uniqid().'_'. basename($imageFile['name']);
            
            $destination = rtrim($uploadFolder,'/').'/'. $imageFileName;
            // we check wether the image size exceeds the limit , if so we try to compress it, else we upload it as is 
            if ($imageFile['size'] <= $maxSize) {
                if(!move_uploaded_file($imageFile['tmp_name'],$destination)){
                    throw new Exception('failed to move the uploaded image');
                }
            }elseif($imageFile['size'] > $hardSizeLimit) {
                throw new Exception("L'image est trop grande. La taille maximale autorisée est de 8 Mo");
            }else{
                switch ($fileType) {
                    case 'image/jpeg':
                        $image = imagecreatefromjpeg($imageFile['tmp_name']);
                        imagejpeg($image, $destination, 75);
                        break;

                    case 'image/webp':
                        $image = imagecreatefromwebp($imageFile['tmp_name']);
                        imagewebp($image, $destination, 80); // 0-100 quality
                        break;

                    case 'image/png':
                        $image = imagecreatefrompng($imageFile['tmp_name']);
                        imagepng($image, $destination, 6); // 0-9 compression
                        break;

                    case 'image/gif':
                        move_uploaded_file($imageFile['tmp_name'], $destination); // No compression
                        break;

                    default:
                        throw new Exception("Type d'image non pris en charge pour la compression");
                }
            }
            

            $_POST[$varAppend] = $imageFileName;

            if($pathReturn){

                [

                    'imageFileName'=>$imageFileName,

                    'uploadFolder'=>$uploadFolder

                ];

            }

            return $imageFileName;

        }catch(Exception $e){

            throw $e;

        }

    }

    public static function deleteImage($oldImage,$uploadFolder='../../../uploads'){

        try{

            if(isset($oldImage)){

                $oldImagePath = join_paths($uploadFolder,$oldImage);

                if(file_exists($oldImagePath)){

                    if(!unlink($oldImagePath)){

                        throw new Exception('failed to delete  image');

                    }

                }

            }

            return true;

        }catch(Exception $e){

            throw $e;

        }

    }

    public static function generateUniqueFileName($originalName) 

{

    // Get file extension

    $extension = pathinfo($originalName, PATHINFO_EXTENSION);

    

    // Generate unique name using timestamp and random string

    $uniqueName = date('Y-m-d_His') . '_' . bin2hex(random_bytes(8));

    

    // Return unique name with original extension

    return $uniqueName . ($extension ? '.' . $extension : '');

}


}