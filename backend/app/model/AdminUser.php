<?php
declare(strict_types=1);

namespace app\model;

use think\Model;

class AdminUser extends Model
{
    protected $table = 'ws_admin_user';
    protected $pk = 'id';
    
    protected $hidden = ['password'];
    
    protected $type = [
        'id'         => 'integer',
        'status'     => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
    
    public static function onBeforeInsert(Model $model): void
    {
        $model->created_at = date('Y-m-d H:i:s');
        $model->updated_at = date('Y-m-d H:i:s');
    }
    
    public static function onBeforeUpdate(Model $model): void
    {
        $model->updated_at = date('Y-m-d H:i:s');
    }
    
    /**
     * 密码加密
     */
    public function setPasswordAttr($value): string
    {
        return password_hash($value, PASSWORD_DEFAULT);
    }
    
    /**
     * 验证密码
     */
    public function verifyPassword(string $password): bool
    {
        return password_verify($password, $this->getData('password'));
    }
}
