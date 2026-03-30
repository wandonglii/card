<?php

namespace addons\youyibusinesscard;

use app\common\library\Menu;
use think\Addons;
 
use app\common\model\User;
use fast\Date; 
use think\Config;
use think\Request;
use think\Route;

/**
 * 插件
 */
class Youyibusinesscard extends Addons
{

	
	/**
	 * Mydemo插件
	 */
	 
	    protected $menu = [
	    	[
	    		'name'    => 'youyibusinesscard', //权限规则标识，首个菜单标识必须和插件标识相同
	    		'title'   => '企业名片系统', //菜单标题
	    		'icon'    => 'fa fa-list', //菜单按钮，可使用Font-Awesome的图标
	    		'ismenu'  => 1, //是否为菜单
	    		'weigh'   => 88, //权重，值越大越靠前
	    		'remark'  => '', //菜单描述内容，在列表处显示
	    		'sublist' => [
					
					[
						'name'    => 'youyibusinesscard/card',
						'title'   => '名片',
						'icon'    => 'fa fa-circle-o',
						'ismenu'  => 1,
						'weigh'   => 99,
						'remark'  => '用户登录后默认是普通用户，后台设置后即可显示名片，步骤如下：
1、需要在后台将这个用户的身份改成【员工】；
2、在后台名片管理中创建一个新的名片，并且绑定该用户；
3、用户的手机号和新创建的名片中的手机号必须一致；
4、重新进入小程序既可以显示名片（首页）。',
						'sublist' => [
							["name"  => "youyibusinesscard/card/index","title" => "查看"],
							["name"  => "youyibusinesscard/card/add","title" => "添加"],
							["name"  => "youyibusinesscard/card/edit","title" => "编辑"],
							["name"  => "youyibusinesscard/card/del","title" => "删除"],
							["name"  => "youyibusinesscard/card/multi","title" => "批量更新"],
						]
					],
					[
						'name'    => 'youyibusinesscard/website',
						'title'   => '官网',
						'icon'    => 'fa fa-list',
						'ismenu'  => 1,
						'weigh'   => 0,
						'sublist' => [
							[
								'name'    => 'youyibusinesscard/article',
								'title'   => '资讯动态管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/article/index","title" => "查看"],
									["name"  => "youyibusinesscard/article/add","title" => "添加"],
									["name"  => "youyibusinesscard/article/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/article/del","title" => "删除"],
									["name"  => "youyibusinesscard/article/multi","title" => "批量更新"],
								]
							],
							[
								'name'    => 'youyibusinesscard/websitechannel',
								'title'   => '栏目管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/websitechannel/index","title" => "查看"],
									["name"  => "youyibusinesscard/websitechannel/add","title" => "添加"],
									["name"  => "youyibusinesscard/websitechannel/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/websitechannel/del","title" => "删除"],
									["name"  => "youyibusinesscard/websitechannel/multi","title" => "批量更新"],
								]
							],
							[
								'name'    => 'youyibusinesscard/websitenotice',
								'title'   => '通知管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/websitenotice/index","title" => "查看"],
									["name"  => "youyibusinesscard/websitenotice/add","title" => "添加"],
									["name"  => "youyibusinesscard/websitenotice/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/websitenotice/del","title" => "删除"],
									["name"  => "youyibusinesscard/websitenotice/multi","title" => "批量更新"],
								]
							],
							[
								'name'    => 'youyibusinesscard/websiteswiper',
								'title'   => '轮播图管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/websiteswiper/index","title" => "查看"],
									["name"  => "youyibusinesscard/websiteswiper/add","title" => "添加"],
									["name"  => "youyibusinesscard/websiteswiper/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/websiteswiper/del","title" => "删除"],
									["name"  => "youyibusinesscard/websiteswiper/multi","title" => "批量更新"],
								]
							],
						]
					],
					[
						'name'    => 'youyibusinesscard/walletmanagement',
						'title'   => '钱包',
						'icon'    => 'fa fa-list',
						'ismenu'  => 1,
						'weigh'   => 0,
						'sublist' => [
							[
								'name'    => 'youyibusinesscard/account',
								'title'   => '收款账号管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/account/index","title" => "查看"],
									["name"  => "youyibusinesscard/account/add","title" => "添加"],
									["name"  => "youyibusinesscard/account/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/account/del","title" => "删除"],
									["name"  => "youyibusinesscard/account/multi","title" => "批量更新"],
								]
							],
							[
								'name'    => 'youyibusinesscard/wallet',
								'title'   => '提现管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'remark'      =>'后台只处理状态，不会发起转账，请自行转账和完税处理。',
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/wallet/index","title" => "查看"],
									["name"  => "youyibusinesscard/wallet/add","title" => "添加"],
									["name"  => "youyibusinesscard/wallet/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/wallet/del","title" => "删除"],
									["name"  => "youyibusinesscard/wallet/multi","title" => "批量更新"],
								]
							],
							[
								'name'    => 'youyibusinesscard/income',
								'title'   => '收益管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/income/index","title" => "查看"],
									["name"  => "youyibusinesscard/income/add","title" => "添加"],
									["name"  => "youyibusinesscard/income/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/income/del","title" => "删除"],
									["name"  => "youyibusinesscard/income/multi","title" => "批量更新"],
								]
							]
						]
					],
					[
						'name'    => 'youyibusinesscard/usermanagement',
						'title'   => '用户',
						'icon'    => 'fa fa-list',
						'ismenu'  => 1,
						'weigh'   => 0,
						'sublist' => [
							[
								'name'    => 'youyibusinesscard/user',
								'title'   => '用户管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/user/index","title" => "查看"],
									["name"  => "youyibusinesscard/user/add","title" => "添加"],
									["name"  => "youyibusinesscard/user/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/user/del","title" => "删除"],
									["name"  => "youyibusinesscard/user/multi","title" => "批量更新"],
								]
							],
							[
								'name'    => 'youyibusinesscard/address',
								'title'   => '用户收货地址管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/address/index","title" => "查看"],
									["name"  => "youyibusinesscard/address/add","title" => "添加"],
									["name"  => "youyibusinesscard/address/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/address/del","title" => "删除"],
									["name"  => "youyibusinesscard/address/multi","title" => "批量更新"],
								]
							],
							[
								'name'    => 'youyibusinesscard/statistics',
								'title'   => '用户访问管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/statistics/index","title" => "查看"],
									["name"  => "youyibusinesscard/statistics/add","title" => "添加"],
									["name"  => "youyibusinesscard/statistics/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/statistics/del","title" => "删除"],
									["name"  => "youyibusinesscard/statistics/multi","title" => "批量更新"],
								]
							]
						]
					],
					[
						'name'    => 'youyibusinesscard/system',
						'title'   => '系统',
						'icon'    => 'fa fa-list',
						'ismenu'  => 1,
						'weigh'   => 0,
						'sublist' => [
							[
								'name'    => 'youyibusinesscard/area',
								'title'   => '省市区管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/area/index","title" => "查看"],
									["name"  => "youyibusinesscard/area/add","title" => "添加"],
									["name"  => "youyibusinesscard/area/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/area/del","title" => "删除"],
									["name"  => "youyibusinesscard/area/multi","title" => "批量更新"],
								]
							],
							[
								'name'    => 'youyibusinesscard/feedback',
								'title'   => '意见反馈管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/feedback/index","title" => "查看"],
									["name"  => "youyibusinesscard/feedback/add","title" => "添加"],
									["name"  => "youyibusinesscard/feedback/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/feedback/del","title" => "删除"],
									["name"  => "youyibusinesscard/feedback/multi","title" => "批量更新"],
								]
							],
							[
								'name'    => 'youyibusinesscard/help',
								'title'   => '使用帮助管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/help/index","title" => "查看"],
									["name"  => "youyibusinesscard/help/add","title" => "添加"],
									["name"  => "youyibusinesscard/help/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/help/del","title" => "删除"],
									["name"  => "youyibusinesscard/help/multi","title" => "批量更新"],
								]
							],
							[
								'name'    => 'youyibusinesscard/express',
								'title'   => '快递公司管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/express/index","title" => "查看"],
									["name"  => "youyibusinesscard/express/add","title" => "添加"],
									["name"  => "youyibusinesscard/express/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/express/del","title" => "删除"],
									["name"  => "youyibusinesscard/express/multi","title" => "批量更新"],
								]
							],
							[
								'name'    => 'youyibusinesscard/sys',
								'title'   => '系统配置',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'url'     => '/addon/config?name=youyibusinesscard&ref=addtabs',
								'menutype'=>'addtabs'
							]
						]
					],
					[
						'name'    => 'youyibusinesscard/commentmanagement',
						'title'   => '订单',
						'icon'    => 'fa fa-list',
						'ismenu'  => 1,
						'weigh'   => 0,
						'sublist' => [
							[
								'name'    => 'youyibusinesscard/order',
								'title'   => '订单管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/order/index","title" => "查看"],
									["name"  => "youyibusinesscard/order/add","title" => "添加"],
									["name"  => "youyibusinesscard/order/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/order/del","title" => "删除"],
									["name"  => "youyibusinesscard/order/multi","title" => "批量更新"],
								]
							],
							[
								'name'    => 'youyibusinesscard/orderaftersales',
								'title'   => '售后管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/orderaftersales/index","title" => "查看"],
									["name"  => "youyibusinesscard/orderaftersales/add","title" => "添加"],
									["name"  => "youyibusinesscard/orderaftersales/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/orderaftersales/del","title" => "删除"],
									["name"  => "youyibusinesscard/orderaftersales/multi","title" => "批量更新"],
									["name"  => "youyibusinesscard/orderaftersales/refundAction","title" => "售后订单退款"],
									["name"  => "youyibusinesscard/orderaftersales/detail","title" => "查看售后详情"],
								]
							],
							[
								'name'    => 'youyibusinesscard/comment',
								'title'   => '评论管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/comment/index","title" => "查看"],
									["name"  => "youyibusinesscard/comment/add","title" => "添加"],
									["name"  => "youyibusinesscard/comment/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/comment/del","title" => "删除"],
									["name"  => "youyibusinesscard/comment/multi","title" => "批量更新"],
								]
							] 
						]
					],
					[
						'name'    => 'youyibusinesscard/productmanagement',
						'title'   => '产品',
						'icon'    => 'fa fa-list',
						'ismenu'  => 1,
						'weigh'   => 0,
						'sublist' => [
							[
								'name'    => 'youyibusinesscard/channel',
								'title'   => '产品分类管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/channel/index","title" => "查看"],
									["name"  => "youyibusinesscard/channel/add","title" => "添加"],
									["name"  => "youyibusinesscard/channel/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/channel/del","title" => "删除"],
									["name"  => "youyibusinesscard/channel/multi","title" => "批量更新"],
								]
							],
							[
								'name'    => 'youyibusinesscard/product',
								'title'   => '产品管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/product/index","title" => "查看"],
									["name"  => "youyibusinesscard/product/add","title" => "添加"],
									["name"  => "youyibusinesscard/product/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/product/del","title" => "删除"],
									["name"  => "youyibusinesscard/product/multi","title" => "批量更新"],
								]
							],
							[
								'name'    => 'youyibusinesscard/specs',
								'title'   => '产品规格',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 0,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/specs/index","title" => "查看"],
									["name"  => "youyibusinesscard/specs/add","title" => "添加"],
									["name"  => "youyibusinesscard/specs/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/specs/del","title" => "删除"],
									["name"  => "youyibusinesscard/specs/multi","title" => "批量更新"],
								]
							]
						]
					],
					[
						'name'    => 'youyibusinesscard/copywritingmanagement',
						'title'   => '文案',
						'icon'    => 'fa fa-list',
						'ismenu'  => 1,
						'weigh'   => 0,
						'sublist' => [
							[
								'name'    => 'youyibusinesscard/copywriting',
								'title'   => '推广文案管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/copywriting/index","title" => "查看"],
									["name"  => "youyibusinesscard/copywriting/add","title" => "添加"],
									["name"  => "youyibusinesscard/copywriting/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/copywriting/del","title" => "删除"],
									["name"  => "youyibusinesscard/copywriting/multi","title" => "批量更新"],
								]
							],
							[
								'name'    => 'youyibusinesscard/copywritingchannel',
								'title'   => '推广文案分类管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/copywritingchannel/index","title" => "查看"],
									["name"  => "youyibusinesscard/copywritingchannel/add","title" => "添加"],
									["name"  => "youyibusinesscard/copywritingchannel/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/copywritingchannel/del","title" => "删除"],
									["name"  => "youyibusinesscard/copywritingchannel/multi","title" => "批量更新"],
								]
							]
						]
					],
					[
						'name'    => 'youyibusinesscard/customermanagement',
						'title'   => '客户',
						'icon'    => 'fa fa-list',
						'ismenu'  => 1,
						'weigh'   => 0,
						'sublist' => [
							[
								'name'    => 'youyibusinesscard/customer',
								'title'   => '客户管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/customer/index","title" => "查看"],
									["name"  => "youyibusinesscard/customer/add","title" => "添加"],
									["name"  => "youyibusinesscard/customer/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/customer/del","title" => "删除"],
									["name"  => "youyibusinesscard/customer/multi","title" => "批量更新"],
								]
							],
							[
								'name'    => 'youyibusinesscard/customertags',
								'title'   => '客户标签管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'remark'  => '必须要有一个默认的客户标签，否则员工在邀请客户后，不会展示到我的客户列表中。',
								'sublist' => [
									["name"  => "youyibusinesscard/customertags/index","title" => "查看"],
									["name"  => "youyibusinesscard/customertags/add","title" => "添加"],
									["name"  => "youyibusinesscard/customertags/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/customertags/del","title" => "删除"],
									["name"  => "youyibusinesscard/customertags/multi","title" => "批量更新"],
								]
							],
							[
								'name'    => 'youyibusinesscard/customerfollowup',
								'title'   => '客户跟进记录管理',
								'icon'    => 'fa fa-circle-o',
								'ismenu'  => 1,
								'weigh'   => 0,
								'sublist' => [
									["name"  => "youyibusinesscard/customerfollowup/index","title" => "查看"],
									["name"  => "youyibusinesscard/customerfollowup/add","title" => "添加"],
									["name"  => "youyibusinesscard/customerfollowup/edit","title" => "编辑"],
									["name"  => "youyibusinesscard/customerfollowup/del","title" => "删除"],
									["name"  => "youyibusinesscard/customerfollowup/multi","title" => "批量更新"],
								]
							]
						]
					],
					
				]
			]
		];



    /**
     * 应用初始化
     */
    public function appInit()
    {
         
    }

    /**
     * 插件安装方法
     * @return bool
     */
    public function install()
    {
        Menu::create($this->menu);
        return true;
    }

    /**
     * 插件卸载方法
     * @return bool
     */
    public function uninstall()
    {
        Menu::delete("youyibusinesscard");
        return true;
    }

    /**
     * 插件启用方法
     * @return bool
     */
    public function enable()
    {
        Menu::enable("youyibusinesscard");
        return true;
    }

    /**
     * 插件禁用方法
     * @return bool
     */
    public function disable()
    {
        Menu::disable("youyibusinesscard");
        return true;
    }

}
