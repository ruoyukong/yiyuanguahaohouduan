<?php
namespace app\api\controller;

use app\BaseController;
use app\api\model\Department as DepartmentModel; // 确保命名空间正确

class Department extends BaseController
{
    // 把 index 改成 list，适配框架解析
    public function list($hosp)
    {
        $list = DepartmentModel::where('hospital_id', $hosp)->select();
        return json([
            'code' => 200,
            'msg' => '获取成功',
            'data' => $list
        ]);
    }
}