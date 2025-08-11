<?php

namespace Schemas;

require_once __DIR__ . '/../../vendor/autoload.php';

use Respect\Validation\Validator as v;

class JobOfferSchema {

    public static function creationSchema() {
            return [
                'title' => v::stringType()->length(3, 100)->setName('Titre du poste'),
                'location' => v::stringType()->length(2, 100)->setName('Lieu'),
                'contract_type' => v::stringType()->in(['CDI', 'CDD', 'Freelance', 'Stage', 'Alternance'])->setName('Type de contrat'),
                'salary' => v::optional(v::stringType()->length(2, 200)->setName('Salaire')),
                'salary_period' => v::optional(v::stringType()->in(['hour', 'day', 'week', 'month', 'year'])->setName('Période de salaire')),
                'number_of_positions' => v::intVal()->min(1)->setName('Nombre de postes'),
                'description' => v::optional(v::stringType()->length(10, 1000)->setName('Description')),
                'status' => v::optional(v::stringType()->in(['draft', 'published', 'closed'])->setName('Statut')),
                'work_time' => v::stringType()->in(['full-time', 'part-time'])->setName('Temps de travail'),
            ];
    }

    public static function updateSchema() {
        return [
            'title' => v::optional(v::stringType()->length(3, 100)->setName('Titre du poste')),
            'location' => v::optional(v::stringType()->length(2, 100)->setName('Lieu')),
            'contract_type' => v::optional(v::stringType()->in(['CDI', 'CDD', 'Freelance', 'Stage'])->setName('Type de contrat')),
            'work_type' => v::optional(v::stringType()->in(['fulltime', 'parttime'])->setName('Temps de travail')),
            'salary' => v::optional(v::stringType()->length(2, 200)->setName('Salaire')),
            'number_of_positions' => v::optional(v::intVal()->min(1)->setName('Nombre de postes')),
            'description' => v::optional(v::stringType()->length(10, 1000)->setName('Description')),
            'status' => v::optional(v::stringType()->in(['draft', 'published', 'closed'])->setName('Statut')),
            'period' => v::optional(v::stringType()->length(1, 100)->setName('Durée du contrat')),
        ];
    }
}




