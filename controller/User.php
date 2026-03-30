<?php 
namespace addons\youyibusinesscard\controller; 
use think\addons\Controller;  
use think\Db; 
use addons\youyibusinesscard\controller\Comm;  
/**
 * 企业名片系统 By 周小杰
 * 插件使用注意事项：
 * 1、插件禁止在第三方分发(商城)平台或者自建平台销售、转售、分享。
 * 2、不得使用插件的UI和代码申请软著。 
**/
class User extends Controller
{  
	
	public function getUserInfo(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		unset($userInfo['data']['openid']);
		 
		return $zxj->ok('请求成功',$userInfo['data']);
	}
	
 
	public function editUserInfo(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		$user_id = $userInfo['data']['id']; 
		if($userInfo['data']['status'] != 1){
			return $zxj->err('此用户已被关进小黑屋，如有疑问请联系平台客服');
		}
		$avatar = $this->request->param('avatar','','trim');
		$nickname = $this->request->param('nickname','','trim');  
		$phone = $this->request->param('phone','','trim');      
		
		if(!$avatar){
			return $zxj->err('请上传头像');
		}
		if(!$nickname){
			return $zxj->err('请输入昵称');
		} 
		 
		$checkPhone = $zxj->isValidPhoneNumber($phone);
		if(!$phone || $checkPhone['code'] == 0){
			return $zxj->err($checkPhone['msg']);
		}  
		 
		$map = [
			'avatar' => $avatar,
			'nickname' => $nickname, 
			'phone' => $phone, 
		];   
	  
		$res = Db::name('youyibusinesscard_user')->where(['id'=>$user_id,'status'=>1])->update($map);
		if($res == 0){
			return $zxj->err('没有更新项');
		}
		
		$updateCustomerInfo = Db::name('youyibusinesscard_customer')->where(['user_id'=>$user_id,'status'=>1])->update(['name' => $nickname,'phone' => $phone]);
		if(!$updateCustomerInfo && $updateCustomerInfo != 0){
			return $zxj->err('同步用户信息失败');
		}
		
		return $zxj->ok('更新成功');
	}
	 
}

