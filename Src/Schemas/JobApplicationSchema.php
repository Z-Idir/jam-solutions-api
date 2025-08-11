<?php
namespace Schemas;

use Respect\Validation\Validator as v;

class JobApplicationSchema {
    public static function submissionSchema() {
        return [
            'name' => v::stringType()->length(2, 100)->notEmpty()->setName('Nom complet'),
            'email' => v::email()->notEmpty()->setName('Email'),
            'telephone' => v::phone()->notEmpty()->setName('Téléphone'),
            'address' => v::stringType()->length(5, 255)->notEmpty()->setName('Adresse'),
            'job_offer_id' => v::intVal()->positive()->notEmpty()->setName("Offre d'emploi"),
            'motivation_letter' => v::stringType()->length(20, null)->notEmpty()->setName('Lettre de motivation'),
            'cv' => v::optional(v::stringType()->notEmpty()->setName('CV')) // Assume the file has already been uploaded and path is passed
        ];
    }
    public static function spontaneousSchema() {
        return [
            'name' => v::stringType()->length(2, 100)->notEmpty()->setName('Nom complet'),
            'email' => v::email()->notEmpty()->setName('Email'),
            'telephone' => v::phone()->notEmpty()->setName('Téléphone'),
            'address' => v::stringType()->length(5, 255)->notEmpty()->setName('Adresse'),
            'motivation_letter' => v::stringType()->length(20, null)->notEmpty()->setName('Lettre de motivation'),
            'cv' => v::optional(v::stringType()->notEmpty()->setName('CV')) // Assume the file has already been uploaded and path is passed
        ];
    }
}
