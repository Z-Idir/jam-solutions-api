<?php
namespace DAO;

require_once __DIR__ . '/../../vendor/autoload.php';
use Illuminate\Database\Eloquent\Model;
use DAO\User;

class ResetCode extends Model {
    protected $table = 'reset_codes';
    protected $fillable = ['user_id', 'code', 'expires_at', 'used'];
    protected $casts = [
    'used' => 'boolean',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
