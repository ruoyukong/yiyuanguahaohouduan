<?php
namespace app\api\model;

use think\Model;

class Disease extends Model
{
    protected $table = 'disease_treatment'; // 指向真实表

    protected $pk = 'id';
    protected $autoWriteTimestamp = true;
    protected $createTime = 'created_at';

    public static function listByDept(int $deptId): array
    {
        $rows = self::where('dept_id', $deptId)
            ->field('dept_id, disease_name, doctor_id')
            ->select();

        $map = [];
        $dept_id = null;
        
        // 只需要一个循环
        foreach ($rows as $r) {
            // 获取 dept_id (由于是按 deptId 查询的，所有结果的 dept_id 都应该相同)
            if ($dept_id === null) {
                $dept_id = $r['dept_id'];
            }
            // 将 doctor_id 按 disease_name 分组
            $map[$r['disease_name']][] = $r['doctor_id'];
        }

        // 从 map 中提取所有不重复的 doctor_id
        $doctorIds = array_unique(array_merge(...array_values($map)));
        
        $doctors   = \app\api\model\Doctor::whereIn('id', $doctorIds)
            ->field('id,name,title,avatar,good_at')
            ->select()
            ->toArray();

        $doctorMap = array_column($doctors, null, 'id');

        $result = [];
        foreach ($map as $disease => $docIds) {
            $result[] = [
                'dept_id'      => $dept_id,
                'disease_name' => $disease,
                'doctors'      => array_map(fn($id) => $doctorMap[$id], $docIds),
            ];
        }

        return $result;
    }
}