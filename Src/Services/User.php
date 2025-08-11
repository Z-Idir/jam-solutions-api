<?php
namespace Services;

require_once __DIR__ . '/../../vendor/autoload.php';

use DAO\User as UserDAO;
use Exception;

class User {
    private UserDAO $dao;

    public function __construct(UserDAO $dao){
        $this->dao = $dao;
    }

    public function create(array $data) {
        try {
            $user = $this->dao::create($data);
            return $user ? $user->makeHidden(['password']) : null;
        } catch (Exception $e) {
            echo $e->getMessage();
            return null;
        }
    }

    public function checkExistance(string $email): bool {
        return (bool) $this->dao::where('email', $email)->first();
    }

    public function getUserById(int $id) {
        try {
            $user = $this->dao::find($id);
            return $user ? $user->makeHidden(['password']) : null;
        } catch (Exception $e) {
            return null;
        }
    }

    public function findByEmail(string $email) {
        try {
            return $this->dao::where('email', $email)->first();
        } catch (Exception $e) {
            echo $e;
            return null;
        }
    }

    public function getAll(int $page = 1, int $limit = 10) {
        $offset = ($page - 1) * $limit;
        $count = $this->dao::count();
        $users = $this->dao::offset($offset)
            ->limit($limit)
            ->orderBy('id', 'desc')
            ->get()
            ->makeHidden(['password']);
        return [
            'users' => $users,
            'total' => $count,
            'page' => $page,
            'limit' => $limit,
            'totalPages' => ceil($count / $limit)
        ];
    }

    public function update(int $id, array $data) {
        $user = $this->dao::find($id);
        if (!$user) return null;

        try {
            $user->update($data);
            return $user->makeHidden(['password']);
        } catch (Exception $e) {
            return null;
        }
    }

    public function delete(int $id): bool {
        try {
            $user = $this->dao::find($id);
            return $user ? $user->delete() : false;
        } catch (Exception $e) {
            return false;
        }
    }

    public function updatePassword(int $id, string $passwordHash) {
        $user = $this->dao::find($id);
        if (!$user) return null;

        try {
            $user->update(['password' => $passwordHash]);
            return $user->makeHidden(['password']);
        } catch (Exception $e) {
            return null;
        }
    }
    public function getCount() {
        return $this->dao::count();
    }
}
