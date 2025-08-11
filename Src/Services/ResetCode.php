<?php
namespace Services;

require_once __DIR__ . '/../../vendor/autoload.php';

use DAO\ResetCode as ResetCodeDAO;
use Exception;
use Carbon\Carbon;

class ResetCode {
    private ResetCodeDAO $dao;

    public function __construct(ResetCodeDAO $dao){
        $this->dao = $dao;
    }

    public function createResetCode(int $userId, string $code) {
        try {
            return $this->dao::updateOrCreate(
                ['user_id' => $userId],
                [
                    'code' => $code,
                    'used' => false,
                    'expires_at' => Carbon::now()->addMinutes(15)
                ]
            );
        } catch (Exception $e) {
            return null;
        }
    }

    public function getResetCode(string $code) {
        try {
            return $this->dao::where('code', $code)->first();
        } catch (Exception $e) {
            return null;
        }
    }

    public function markAsUsed(int $id) {
        try {
            $reset = $this->dao::find($id);
            if (!$reset) return null;

            $reset->used = true;
            $reset->save();
            return $reset;
        } catch (Exception $e) {
            return null;
        }
    }
}
