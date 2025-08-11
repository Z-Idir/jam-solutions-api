<?php
namespace DAO;

use Illuminate\Database\Eloquent\Model;
use DAO\User;

class Member extends Model {
    protected $table = 'members';
    protected $fillable = [
        'first_name', 'last_name', 'title',
        'years_of_experience', 'creator_id', 'profile_picture', 'linkedin_profile'
    ];

    public function creator() {
        return $this->belongsTo(User::class, 'creator_id');
    }
}
