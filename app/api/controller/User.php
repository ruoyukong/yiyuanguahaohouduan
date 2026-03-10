<?php
namespace app\api\controller;

use app\BaseController;
use app\api\model\User as UserModel;
use think\facade\Request;

class User extends BaseController
{
    // 登录/同步微信用户信息
    public function login()
    {
        $data = Request::post();
        // 必传参数校验
        if (empty($data['openid'])) {
            return json(['code' => 400, 'msg' => 'openid不能为空']);
        }

        // 查找用户，不存在则创建，存在则更新头像和昵称
        $user = UserModel::where('openid', $data['openid'])->find();
        if ($user) {
            // 更新头像和昵称（如果前端传递了新值）
            if (!empty($data['nickname'])) $user->nickname = $data['nickname'];
            if (!empty($data['avatar_url'])) $user->avatar_url = $data['avatar_url'];
            $user->save();
        } else {
            // 新建用户
            $user = UserModel::create([
                'openid' => $data['openid'],
                'nickname' => $data['nickname'] ?? '',
                'avatar_url' => $data['avatar_url'] ?? ''
            ]);
        }

        return json([
            'code' => 200,
            'msg' => '登录成功',
            'data' => [
                'user_id' => $user->id,
                'nickname' => $user->nickname,
                'avatar_url' => $user->avatar_url,
                'has_id_card' => !empty($user->id_card) // 是否已绑定身份证
            ]
        ]);
    }
        // 绑定身份证
    public function bindIdCard()
    {
        $data = Request::post();
        // 参数校验
        if (empty($data['openid']) || empty($data['id_card']) || empty($data['real_name'])) {
            return json(['code' => 400, 'msg' => '参数不完整（openid/id_card/real_name）']);
        }

        // 查找用户
        $user = UserModel::where('openid', $data['openid'])->find();
        if (!$user) {
            return json(['code' => 404, 'msg' => '用户不存在，请先登录']);
        }

        // 存储身份证信息（演示用，正式环境需加密存储）
        $user->id_card = $data['id_card'];
        $user->real_name = $data['real_name'];
        $user->save();

        return json(['code' => 200, 'msg' => '身份证绑定成功']);
    }
        // 获取用户信息（含头像、昵称、身份证绑定状态）
    public function info()
    {
        $openid = Request::get('openid');
        if (empty($openid)) {
            return json(['code' => 400, 'msg' => 'openid不能为空']);
        }

        $user = UserModel::where('openid', $openid)->find();
        if (!$user) {
            return json(['code' => 404, 'msg' => '用户不存在']);
        }

        return json([
            'code' => 200,
            'data' => [
                'nickname' => $user->nickname,
                'avatar_url' => $user->avatar_url,
                'real_name' => $user->real_name, // 可只显示姓氏，如“张**”
                'id_card' => $user->id_card ? substr($user->id_card, 0, 6) . '********' . substr($user->id_card, -4) : '', // 隐藏中间数字
                'has_id_card' => !empty($user->id_card)
            ]
        ]);
    }
    // app/api/controller/User.php 新增方法
public function openid()
{
    $data = Request::post();
    if (empty($data['code'])) {
        return json(['code' => 400, 'msg' => 'code不能为空']);
    }

    // 微信小程序 AppID 和 AppSecret（需替换为自己的）
    $appId = 'wx5095da32ec2d1029';
    $appSecret = 'e5bb10e26216589c4568009c76fffbed';

    // 调用微信接口兑换 openid
    $url = "https://api.weixin.qq.com/sns/jscode2session?appid={$appId}&secret={$appSecret}&js_code={$data['code']}&grant_type=authorization_code";
    $result = file_get_contents($url);
    $result = json_decode($result, true);

    if (isset($result['openid'])) {
        return json([
            'code' => 200,
            'data' => [
                'openid' => $result['openid'],
                'session_key' => $result['session_key'] // 可选，用于后续解密用户信息
            ]
        ]);
    } else {
        return json(['code' => 400, 'msg' => '兑换openid失败', 'error' => $result]);
    }
}
}