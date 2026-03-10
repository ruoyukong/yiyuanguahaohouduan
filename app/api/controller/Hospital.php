<?php
namespace app\api\controller;

use app\BaseController;
use app\model\Hospital as HospitalModel;

class Hospital extends BaseController
{
    // 获取医院列表
    public function index()
    {
        $list = HospitalModel::select();
        return json([
            'code' => 200,
            'msg' => '获取成功',
            'data' => $list
        ]);
    }
}