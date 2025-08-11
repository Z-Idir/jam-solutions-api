<?php
namespace Services;

use DAO\Member as MemberDAO;
use Exception;
use Utils\Uploader;

class Member {
    private MemberDAO $dao;

    public function __construct(MemberDAO $dao) {
        $this->dao = $dao;
    }

    public function create(array $data) {
        try {
            return $this->dao::create($data);
        } catch (Exception $e) {
            return null;
        }
    }

    public function getAll($page, $limit) {
        $offset = ($page -1) * $limit;
        $query = $this->dao::query()->offset($offset)->limit($limit);
        $count = $this->dao::count();
        $members = $query->orderBy('id', 'desc')->get();

        return [
            'members' => $members,
            'total' => $count,
            'page' =>$page,
            'limit' =>$limit,
            'totalPages' => ceil($count / $limit)
        ];
    }

    public function getById($id) {
        return $this->dao::find($id);
    }

    public function update($id, array $data,$uploadFolder) {
        $member = $this->dao::find($id);
        if (!$member) return null;
        if(isset($data['profile_picture'])){
                $oldImage = $member->profile_picture;
                $filename = basename($oldImage);
                Uploader::deleteImage($filename,$uploadFolder);
                $member->profile_picture = $data['profile_picture'];
        }
        $member->update($data);
        return $member;
    }

    public function delete($id,$uploadFolder) {
        $member = $this->dao::find($id);
        if (!$member) return false;
        $oldImage = $member->profile_picture;
        Uploader::deleteImage($oldImage, $uploadFolder);
        return $member->delete();
    }
    
    public function getCount() {
        return $this->dao::count();
    }

}
