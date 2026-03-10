<?php
namespace app\api\controller;

use app\BaseController;
use app\api\model\Disease as DiseaseModel;

class Disease extends BaseController
{
    /**
     * 前端 GET /api/disease/list/:dept
     * 返回该科室全部疾病 + 能看这些病的医生
     */
    public function list($dept)
    {
        $data = DiseaseModel::listByDept((int)$dept);
        return json([
            'code' => 200,
            'msg'  => '获取成功',
            'data' => $data,
        ]);
    }
}