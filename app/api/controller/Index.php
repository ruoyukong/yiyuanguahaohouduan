<?php
// 声明命名空间，必须与目录结构一致
namespace app\api\controller;

// 引入基础控制器类
use app\BaseController;

// 定义 Index 控制器类，继承自 BaseController
class Index extends BaseController
{
    // 定义默认的 index 方法
    public function index()
    {
        // 返回一个简单的欢迎信息，可以用 json 格式
        return json([
            'code' => 200,
            'message' => '欢迎使用医院挂号系统 API 服务',
            'data' => [
                'api_version' => '1.0',
                'server_time' => date('Y-m-d H:i:s')
            ]
        ]);
    }
}