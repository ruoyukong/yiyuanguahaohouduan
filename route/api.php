<?php
use think\facade\Route;
// 必须写在最顶部，防止框架走默认解析

Route::group('api', function () {
    // 1. 医院列表
    Route::get('hospital/list', 'app\api\controller\Hospital@index');

    // 2. 科室列表（传医院ID）
    Route::get('api/department/list/:hosp', 'app\api\controller\Department@index');

    // 3. 医生列表（传科室ID）
    Route::get('doctor/list/:dept', 'app\api\controller\Doctor@index');

    // 4. 号源排班（传医生ID和日期）
    Route::get('schedule/:doctor/:date', 'app\api\controller\Schedule@index');

    // 5. 创建预约订单
    Route::post('order/create', 'app\api\controller\Order@create');

    // 6. 我的预约（传用户openid）
    Route::get('order/list/:openid', 'app\api\controller\Order@list');

    // 7. 取消订单（传订单ID）
    Route::put('order/cancel/:id', 'app\api\controller\Order@cancel');

    // 8. 订单详情（传订单ID）
    Route::get('order/detail/:id', 'app\api\controller\Order@detail');

    // 9. 伪支付接口（传订单ID）
    Route::get('order/pay/:id', 'app\api\controller\Order@pay');
});

// ========== 用户相关接口 ==========
Route::group('api/user', function () {
    Route::post('login', 'app\api\controller\User@login');
    Route::post('bindIdCard', 'app\api\controller\User@bindIdCard');
    Route::get('info', 'app\api\controller\User@info');
});