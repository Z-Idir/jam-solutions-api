<?php
namespace DAO;

require_once __DIR__ . '/../../vendor/autoload.php';
use Illuminate\Database\Eloquent\Model;
use DAO\JobOffer;
use DAO\ResetCode;

class User extends Model {
    protected $table = 'users';
    protected $fillable = ['email', 'password', 'name'];

    public function jobOffers() {
        return $this->hasMany(JobOffer::class, 'creator_id');
    }

    public function resetCodes() {
        return $this->hasMany(ResetCode::class);
    }
}
