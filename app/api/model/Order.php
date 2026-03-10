<?php
namespace app\api\model;

use think\Model;

/**
 * 预约单表模型
 */
class Order extends Model
{
    // 表名
    protected $table = 'appointment_order';

    // 主键
    protected $pk = 'id';

    // 自动时间戳
    protected $autoWriteTimestamp = true;
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';

    // 可批量赋值字段
    protected $fillable = [
        'real_name',
        'schedule_id',      // 新增：排班id
        'id_card',
        'disease_name',
        'doctor_name',
        'time_slot',
        'unit_price',
        'pay_status',
        'openid',
        'visit_date'
    ];

    // 支付状态常量
    const PAY_STATUS_UNPAID = 0; // 未支付
    const PAY_STATUS_PAID = 1;   // 已支付

    // 身份证加密
    public function setIdCardAttr($value)
    {
        return openssl_encrypt($value, 'AES-128-ECB', 'abcd1234abcd1234');
    }

    // 身份证解密
    public function getIdCardAttr($value)
    {
        return openssl_decrypt($value, 'AES-128-ECB', 'abcd1234abcd1234');
    }

    // 关联用户（如果需要）
    public function user()
    {
        return $this->belongsTo(User::class, 'openid', 'openid');
    }
}