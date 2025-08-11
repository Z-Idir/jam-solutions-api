<?php

namespace Schemas;

require_once __DIR__ . '/../../vendor/autoload.php';

use Respect\Validation\Validator as v;

class NumberSchema {

    public static function creationSchema() {
        return [
            'tag' => v::stringType()->notEmpty()->length(3, 100)->setName('Tag'),
            'value' => v::stringType()->notEmpty()->length(1, 100)->setName('Valeur'),
            'display_order' => v::optional(v::intVal()->min(0)->setName('Ordre d\'affichage')),
        ];
    }

    public static function updateSchema() {
        return [
            'tag' => v::optional(v::stringType()->length(3, 100)->setName('Tag')),
            'value' => v::optional(v::stringType()->length(1, 100)->setName('Valeur')),
            'display_order' => v::optional(v::intVal()->min(0)->setName('Ordre d\'affichage')),
        ];
    }
}
