<?php

namespace app\admin\model\youyibusinesscard;

use think\Model;


class Account extends Model
{

    

    

    // 表名
    protected $name = 'youyibusinesscard_account';
    
    // 自动写入时间戳字段
    protected $autoWriteTimestamp = 'integer';

    // 定义时间戳字段名
    protected $createTime = 'createtime';
    protected $updateTime = false;
    protected $deleteTime = false;

    // 追加属性
    protected $append = [
        'account_type_text',
        'status_text'
    ];
    

    
    public function getAccountTypeList()
    {
        return ['1' => __('Account_type 1')];
    }

    public function getStatusList()
    {
        return ['1' => __('Status 1'), '2' => __('Status 2')];
    }


    public function getAccountTypeTextAttr($value, $data)
    {
        $value = $value ? $value : (isset($data['account_type']) ? $data['account_type'] : '');
        $list = $this->getAccountTypeList();
        return isset($list[$value]) ? $list[$value] : '';
    }


    public function getStatusTextAttr($value, $data)
    {
        $value = $value ? $value : (isset($data['status']) ? $data['status'] : '');
        $list = $this->getStatusList();
        return isset($list[$value]) ? $list[$value] : '';
    }




}
