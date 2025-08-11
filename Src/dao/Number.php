<?php
namespace DAO;

require_once __DIR__ . '/../../vendor/autoload.php';
use Illuminate\Database\Eloquent\Model;

class Number extends Model {
    protected $table = 'numbers';
    protected $fillable = ['tag', 'value', 'display_order'];
}
