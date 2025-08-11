<?php
namespace Schemas;

use Respect\Validation\Validator as v;

class ContactSchema {
    public static function creationSchema() {
        return [
            'name' => v::stringType()->length(2, 100)->notEmpty()->setName("Nom"),
            'email' => v::email()->notEmpty()->setName("Email"),
            'phone' => v::optional(v::phone())->setName("Téléphone"),
            'message' => v::stringType()->length(1, 1000)->notEmpty()->setName("Message"),
        ];
    }
}
