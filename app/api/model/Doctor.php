<?php
namespace app\api\model;

use think\Model;

class Doctor extends Model
{
    protected $table = 'doctor';
    protected $autoWriteTimestamp = false;
    
    // 关联科室
    public function department()
    {
        return $this->hasOne(Department::class, 'id', 'dept_id');
    }
}