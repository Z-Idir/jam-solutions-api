<?php
namespace Schemas;

use Respect\Validation\Validator as v;

class GuideDemandSchema {
    public static function creationSchema() {
        return [
            'first_name' => v::stringType()->notEmpty()->length(2, 50),
            'last_name'  => v::stringType()->notEmpty()->length(2, 50),
            'email'      => v::email()->notEmpty(),
            'company'    => v::optional(v::stringType()->length(2, 100))
        ];
    }
}
