<?php
namespace app\api\model;

use think\Model;

class Department extends Model
{
    protected $table = 'department';
    protected $autoWriteTimestamp = false;
    
    // 关联医院
    public function hospital()
    {
        return $this->hasOne(Hospital::class, 'id', 'hospital_id');
    }
}