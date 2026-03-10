<?php
namespace app\api\controller;

use app\BaseController;
use app\api\model\Schedule as ScheduleModel;

class Schedule extends BaseController
{
    /**
     * GET /api/schedule/list/:dept
     * 返回指定科室的完整排班（含医生）
     */
    public function list($dept)
    {
        $list = ScheduleModel::listByDept((int)$dept);
        return json([
            'code' => 200,
            'msg'  => '获取成功',
            'data' => $list
        ]);
    }
     /**
     * POST /api/schedule/incrementUsed
     * 根据排班ID将used字段+1
     */
    public function incrementUsed()
    {
        $scheduleId = request()->post('schedule_id');
        if (empty($scheduleId)) {
            return json(['code' => 400, 'msg' => 'schedule_id不能为空']);
        }

        // 使用方法1：简单增加
        // $result = ScheduleModel::incrementUsed($scheduleId);

        // 使用方法2：带检查的增加（推荐）
        $result = ScheduleModel::checkAndIncrementUsed($scheduleId);

        if (is_array($result)) {
            return json($result);
        } else {
            return json([
                'code' => $result ? 200 : 500,
                'msg' => $result ? '操作成功' : '操作失败'
            ]);
        }
    }
}