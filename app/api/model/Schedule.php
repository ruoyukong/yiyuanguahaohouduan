<?php
namespace app\api\model;

use think\Model;

class Schedule extends Model
{
    protected $table = 'schedule';

    // 排班所属医生
    public function doctor()
    {
        return $this->hasOne(Doctor::class, 'id', 'doctor_id');
    }

    /**
     * 某科室完整排班（含医生）
     * @param int $deptId 科室ID
     * @return array
     */
    public static function listByDept(int $deptId): array
    {
        return self::where('dept_id', $deptId)
            ->with(['doctor' => function ($q) {
                $q->field('id,name,title,avatar,good_at');
            }])
            ->field('id,doctor_id,dept_id,week_day,time_slot,total,used')
            ->order(['week_day', 'time_slot'])
            ->select()
            ->toArray();
    }
    /**
     * 根据排班ID将used字段+1
     * @param int $scheduleId 排班ID
     * @return bool 是否成功
     */
    public static function incrementUsed($scheduleId)
    {
        try {
            $schedule = self::find($scheduleId);
            if (!$schedule) {
                return false;
            }

            // 使用原子操作增加used字段
            $result = $schedule->save([
                'used' => $schedule->used + 1
            ]);

            return $result !== false;
        } catch (\Exception $e) {
            // 记录错误日志
            \think\facade\Log::error('增加排班使用次数失败: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * 检查并增加排班使用次数（带并发控制）
     * @param int $scheduleId 排班ID
     * @return array 操作结果
     */
    public static function checkAndIncrementUsed($scheduleId)
    {
        try {
            $schedule = self::find($scheduleId);
            if (!$schedule) {
                return ['code' => 404, 'msg' => '排班不存在'];
            }

            // 检查是否已约满
            if ($schedule->used >= $schedule->total) {
                return ['code' => 400, 'msg' => '该时段已约满'];
            }

            // 使用原子操作增加used字段
            $result = $schedule->save([
                'used' => $schedule->used + 1
            ]);

            if ($result) {
                return ['code' => 200, 'msg' => '操作成功'];
            } else {
                return ['code' => 500, 'msg' => '操作失败'];
            }
        } catch (\Exception $e) {
            \think\facade\Log::error('增加排班使用次数失败: ' . $e->getMessage());
            return ['code' => 500, 'msg' => '系统错误'];
        }
    }
}