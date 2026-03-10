<?php
namespace app\api\model;

use think\Model;

/**
 * 用户表模型
 * 主键：id
 * 自动时间戳：create_time / update_time
 */
class User extends Model
{
    // 表名（默认自动小写+下划线，可显式指定）
    protected $table = 'user';

    // 主键
    protected $pk = 'id';

    // 自动时间戳
    protected $autoWriteTimestamp = true;

    // 可批量赋值字段
    protected $fillable = [
        'openid',
        'nickname',
        'avatar_url',
        'real_name',
        'id_card',
    ];

    // 敏感字段加密（可选）
    public function setIdCardAttr($value)
    {
        return openssl_encrypt($value, 'AES-128-ECB', config('app.aes_key'));
    }

    public function getIdCardAttr($value)
    {
        return openssl_decrypt($value, 'AES-128-ECB', config('app.aes_key'));
    }
}