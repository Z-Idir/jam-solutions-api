<?php
namespace Utils;
require_once __DIR__."/../../vendor/autoload.php";

use Respect\Validation\Validator as v;
use Respect\Validation\Exceptions\NestedValidationException as exc;

class Validator{
    public static function validate(array $data,array $schema){
        $errors = [];
        $validatedData = [];
        foreach($schema as $field=>$rule){
            $value = $data[$field] ?? null;
            try{
                if(! $rule->validate($value)){
                    $errors[$field] = "Valeur invalide pour '$field'.";
                }else{
                    if($value === null){
                        continue;
                    }
                    $validatedData[$field] = $value;
                }
            }catch(exc $e){
                $errors[$field] = $e->getMessages();
            }
        }
        if (!empty($errors)) {

            return [

                'valid' => false,

                'error' => reset($errors),

                'data' => null

            ];

        }

        return [

            'valid' => true,

            'error' => null,

            'data' => $validatedData

        ];
    }
}