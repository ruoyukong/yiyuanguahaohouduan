<?php
namespace app\api\controller;

use app\BaseController;
use app\api\model\Order as OrderModel;
use app\api\model\User as UserModel;
use think\facade\Request;

class Order extends BaseController
{
    // 创建预约单
    public function create()
    {
        $data = Request::post();
        
        // 必传参数校验
        $required = ['openid', 'real_name', 'id_card', 'disease_name', 'doctor_name', 'time_slot', 'unit_price', 'schedule_id','visit_date'];
        foreach ($required as $field) {
            if (empty($data[$field])) {
                return json(['code' => 400, 'msg' => "参数{$field}不能为空"]);
            }
        }

        // 验证用户是否存在
        $user = UserModel::where('openid', $data['openid'])->find();
        if (!$user) {
            return json(['code' => 404, 'msg' => '用户不存在，请先登录']);
        }

        try {
            // 创建预约单
            $order = OrderModel::create([
                'real_name' => $data['real_name'],
                'schedule_id' => $data['schedule_id'],
                'id_card' => $data['id_card'],
                'disease_name' => $data['disease_name'],
                'doctor_name' => $data['doctor_name'],
                'time_slot' => $data['time_slot'],
                'unit_price' => $data['unit_price'],
                'pay_status' => OrderModel::PAY_STATUS_UNPAID,
                'openid' => $data['openid'],
                'visit_date' => $data['visit_date'],
            ]);

            return json([
                'code' => 200,
                'msg' => '预约单创建成功',
                'data' => [
                    'order_id' => $order->id,
                    'schedule_id' => $order->schedule_id,
                    'real_name' => $order->real_name,
                    'disease_name' => $order->disease_name,
                    'doctor_name' => $order->doctor_name,
                    'time_slot' => $order->time_slot,
                    'unit_price' => $order->unit_price,
                    'pay_status' => $order->pay_status,
                    'create_time' => $order->create_time,
                     'visit_date' => $order->visit_date,
                ]
            ]);

        } catch (\Exception $e) {
            return json(['code' => 500, 'msg' => '创建预约单失败: ' . $e->getMessage()]);
        }
    }

    // 根据微信号获取预约单列表
    public function getByOpenid()
    {
        $openid = Request::get('openid');
        if (empty($openid)) {
            return json(['code' => 400, 'msg' => 'openid不能为空']);
        }

        try {
            $orders = OrderModel::where('openid', $openid)
                ->order('create_time', 'desc')
                ->select();

            $result = [];
            foreach ($orders as $order) {
                $result[] = [
                    'order_id' => $order->id,
                    'real_name' => $order->real_name,
                    'id_card' => substr($order->id_card, 0, 6) . '********' . substr($order->id_card, -4), // 隐藏中间数字
                    'disease_name' => $order->disease_name,
                    'doctor_name' => $order->doctor_name,
                    'time_slot' => $order->time_slot,
                    'unit_price' => $order->unit_price,
                    'pay_status' => $order->pay_status,
                    'pay_status_text' => $order->pay_status == OrderModel::PAY_STATUS_PAID ? '已支付' : '未支付',
                    'create_time' => $order->create_time,
                    'update_time' => $order->update_time,
                     'visit_date' => $order->visit_date,
                ];
            }

            return json([
                'code' => 200,
                'data' => $result
            ]);

        } catch (\Exception $e) {
            return json(['code' => 500, 'msg' => '获取预约单失败: ' . $e->getMessage()]);
        }
    }

    // 获取预约单详情
    public function detail()
    {
        $orderId = Request::get('order_id');
        if (empty($orderId)) {
            return json(['code' => 400, 'msg' => 'order_id不能为空']);
        }

        try {
            $order = OrderModel::find($orderId);
            if (!$order) {
                return json(['code' => 404, 'msg' => '预约单不存在']);
            }

            return json([
                'code' => 200,
                'data' => [
                    'order_id' => $order->id,
                    'real_name' => $order->real_name,
                    'id_card' => substr($order->id_card, 0, 6) . '********' . substr($order->id_card, -4),
                    'disease_name' => $order->disease_name,
                    'doctor_name' => $order->doctor_name,
                    'time_slot' => $order->time_slot,
                    'unit_price' => $order->unit_price,
                    'pay_status' => $order->pay_status,
                    'pay_status_text' => $order->pay_status == OrderModel::PAY_STATUS_PAID ? '已支付' : '未支付',
                    'create_time' => $order->create_time,
                    'update_time' => $order->update_time,
                     'visit_date' => $order->visit_date,
                ]
            ]);

        } catch (\Exception $e) {
            return json(['code' => 500, 'msg' => '获取预约单详情失败: ' . $e->getMessage()]);
        }
    }

    // 更新支付状态
    public function updatePayStatus()
    {
        $data = Request::post();
        if (empty($data['order_id']) || !isset($data['pay_status'])) {
            return json(['code' => 400, 'msg' => 'order_id和pay_status不能为空']);
        }

        try {
            $order = OrderModel::find($data['order_id']);
            if (!$order) {
                return json(['code' => 404, 'msg' => '预约单不存在']);
            }

            $order->pay_status = $data['pay_status'];
            $order->save();

            return json([
                'code' => 200,
                'msg' => '支付状态更新成功',
                'data' => [
                    'order_id' => $order->id,
                    'pay_status' => $order->pay_status,
                    'pay_status_text' => $order->pay_status == OrderModel::PAY_STATUS_PAID ? '已支付' : '未支付'
                ]
            ]);

        } catch (\Exception $e) {
            return json(['code' => 500, 'msg' => '更新支付状态失败: ' . $e->getMessage()]);
        }
    }

    
}