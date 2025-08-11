<?php
namespace Services;

require_once __DIR__ . '/../../vendor/autoload.php';

use DAO\Number as NumberDAO;
use Exception;

class Number {
    private NumberDAO $dao;

    public function __construct(NumberDAO $dao){
        $this->dao = $dao;
    }

    public function create(array $data) {
        try {
            return $this->dao::create($data);
        } catch (Exception $e) {
            echo $e->getMessage();
            return null;
        }
    }

    public function getById(int $id) {
        try {
            return $this->dao::find($id);
        } catch (Exception $e) {
            return null;
        }
    }

    public function update(int $id, array $data) {
        $number = $this->dao::find($id);
        if (!$number) return null;

        try {
            $number->update($data);
            return $number;
        } catch (Exception $e) {
            return null;
        }
    }

    public function delete(int $id): bool {
        try {
            $number = $this->dao::find($id);
            return $number ? $number->delete() : false;
        } catch (Exception $e) {
            return false;
        }
    }

    public function getAll(?string $tag = null) {
        $query = $this->dao::query();

        if ($tag) {
            $query->where('tag', 'like', "%$tag%");
        }

        return $query->orderBy('display_order')->orderBy('id', 'desc')->get();
    }
}
