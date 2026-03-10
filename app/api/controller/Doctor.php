<?php
namespace app\api\controller;

use app\BaseController;
use app\api\model\Doctor as DoctorModel;

class Doctor extends BaseController
{
    // 获取医生列表（传科室ID）
    public function index($dept)
    {
        $list = DoctorModel::where('dept_id', $dept)->select();
        return json([
            'code' => 200,
            'msg' => '获取成功',
            'data' => $list
        ]);
    }
}