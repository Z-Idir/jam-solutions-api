<?php

namespace Schemas;
require_once __DIR__.'/../../vendor/autoload.php';

use Respect\Validation\Validator as v;

class UserSchema {
    public static function creationSchema() {
        return [
            'name' => v::stringType()->notEmpty()->length(3, 50)->setName('Nom'),
            'email' => v::email()->notEmpty()->setName('Email'),
            'password' => v::stringType()
                ->notEmpty()
                ->length(8, 100)
                ->regex('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&])[\w@$!%*#?&]{8,}$/')
                ->setName('Mot de passe'),
        ];
    }

    public static function updateSchema() {
        return [
            'name' => v::optional(v::stringType()->notEmpty()->length(3, 50)->setName('Nom')),
            'email' => v::optional(v::email()->setName('Email')),
            'password' => v::optional(v::stringType()->length(8, 100)->setName('Mot de passe')),
        ];
    }

    public static function loginSchema() {
        return [
            'email' => v::email()->notEmpty()->setName('Email'),
            'password' => v::stringType()->notEmpty()->setName('Mot de passe'),
        ];
    }

    public static function passwordSchema() {
        return [
            'password' => v::stringType()
                ->notEmpty()
                ->length(8)
                ->regex('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*#?&])[\w@$!%*#?&]{8,}$/')
                ->setName('Mot de passe'),
        ];
    }

    public static function requestResetSchema() {
        return [
            'email' => v::email()->notEmpty()->setName('Email'),
        ];
    }
}
