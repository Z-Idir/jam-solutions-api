<?php
namespace DAO;

use Illuminate\Database\Eloquent\Model;

class GuideDemand extends Model {
    protected $table = 'guide_demands';
    protected $fillable = [
        'first_name', 'last_name', 'company', 'email'
    ];
}
