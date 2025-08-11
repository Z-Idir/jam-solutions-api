<?php
namespace DAO;

require_once __DIR__ . '/../../vendor/autoload.php';
use Illuminate\Database\Eloquent\Model;
use DAO\User;

class JobOffer extends Model {
    protected $table = 'job_offers';
    protected $fillable = [
        'title',
        'location',
        'contract_type',
        'work_time',
        'salary',
        'number_of_positions',
        'description',
        'creator_id',
        'status',
        'salary_period'
    ];

    public function creator() {
        return $this->belongsTo(User::class, 'creator_id');
    }
}
