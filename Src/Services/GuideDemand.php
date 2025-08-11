<?php
namespace Services;

use DAO\GuideDemand as GuideDemandDAO;
use Exception;

class GuideDemand {
    private GuideDemandDAO $dao;

    public function __construct(GuideDemandDAO $dao){
        $this->dao = $dao;
    }
    public function create($data) {
        return $this->dao::create($data);
    }
    public function getAll($page,$limit) {
        try{
            $offset = ($page -1) * $limit;
            $query = $this->dao->offset($offset)->limit($limit);
            $count = $this->dao->count();
            $requests = $query->orderBy('id', 'desc')->get();
            return [
                'guide_demands' => $requests,
                'total' => $count,
                'page' =>$page,
                'limit' =>$limit,
                'totalPages' => ceil($count / $limit)
            ];
        }catch(Exception $e){
            throw $e;
        }

    }

    public function delete($id){
        try{
            $request = $this->dao::find($id);
            if (!$request) return false;
            return $request->delete();
        }catch(Exception $e) {
            throw $e;
        }
    }
    public function getCount() {
        return $this->dao::count();
    }
}
