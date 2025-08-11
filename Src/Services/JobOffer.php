<?php
namespace Services;

require_once __DIR__ . '/../../vendor/autoload.php';

use DAO\JobOffer as JobOfferDAO;
use Exception;

class JobOffer {
    private JobOfferDAO $dao;

    public function __construct(JobOfferDAO $dao){
        $this->dao = $dao;
    }

    public function create(array $data) {
        try {
            $offer = $this->dao::create($data);
            return $offer;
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
        $offer = $this->dao::find($id);
        if (!$offer) return null;

        try {
            $offer->update($data);
            return $offer;
        } catch (Exception $e) {
            return null;
        }
    }

    public function delete(int $id): bool {
        try {
            $offer = $this->dao::find($id);
            return $offer ? $offer->delete() : false;
        } catch (Exception $e) {
            return false;
        }
    }

    public function getAll(int $page = 1, int $limit = 10, ?string $status = "published", ?int $creatorId = null, ?string $work_time = null, ?string $contract_type = null, ?string $title = null) {
        $offset = ($page - 1) * $limit;
        $query = $this->dao::query();

        if ($status) {
            $query->where('status', $status);
        }
        if ($title) {
            $query->where('title','Like', "%$title%");
        }

        if ($creatorId) {
            $query->where('creator_id', $creatorId);
        }
        if ($work_time) {
            $query->where('work_time', $work_time);
        }
        if ($contract_type) {
            $query->where('contract_type', $contract_type);
        }
        $count = $query->count();
        $offers = $query->offset($offset)->limit($limit)->orderBy('id', 'desc')->get();
        return [
            'offers' => $offers,
            'total' => $count,
            'page' => $page,
            'limit' => $limit,
            'totalPages' => ceil($count / $limit)
        ];
    }

    public function getCount() {
        return $this->dao::count();
    }
}
