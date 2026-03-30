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
class Login extends Controller
{   
	
	//获取openid后直接登录
	public function loginWeChat(){ 
		$zxj = new Comm;
		$code = $this->request->param('code');  
		$share_user_id = $this->request->param('share_user_id');  
		if(!$code){
			return $zxj->err('code不正确');
		} 
		$getOpenId = $zxj->getOpenId($code);
	
		if($getOpenId['code'] == 0){
			return $zxj->err($getOpenId['msg']);
		}
			
		$openid = $getOpenId['data']; 
	
		$findUser = Db::name('youyibusinesscard_user')->where(['openid'=>$openid])->find();
		  
		if($findUser){
			if($findUser['status'] == 0){
				return $zxj->err('此用户已被关进小黑屋，如有疑问请联系客服');
			}
			 
			$userInfo = $zxj->getUserInfo($findUser['token'],true);
			if($userInfo['code'] == 0){
				return $zxj->err($userInfo['msg']);
			}    
			$userInfo = $userInfo['data']; 
		}else{  
			$time = time();
			$token = $zxj->generateRandomString(50); 
			$map=[
				'openid' => $openid, 
				'nickname' => '微信用户'.$zxj->generateRandomTenDigitNumber(5), 
				'token' => $token,   
				'prelogintime'=>$time,
				'logintime'=>$time,
				'createtime'=>$time 
			]; 
			 
			$id = Db::name('youyibusinesscard_user')->insertGetId($map);
			if(!$id){
				return $zxj->err('登录失败');
			}
			$userInfo = $zxj->getUserInfo($token);
			if($userInfo['code'] == 0){
				return $zxj->err($userInfo['msg']);
			}  
			$userInfo = $userInfo['data'];
			
			// 将用户信息写入客户表,如果有邀请者用户ID就要检查邀请者是否存在,并且判断是不是员工
			$findShareUser = Db::name('youyibusinesscard_user')->where(['id'=>$share_user_id,'status'=>1])->find();
			if($share_user_id && $findShareUser['type'] == 1){ 
				$shareMap = [
					'user_id'=>$id, 
					'createtime'=>time(),
					'name'=>$userInfo['nickname'],
					'staff_user_id' =>$share_user_id
				]; 
				  
				$findCustomertags = Db::name('youyibusinesscard_customertags')->where(['is_default'=>1,'status'=>1])->find();
				if(!$findCustomertags){
					return $zxj->err('缺少默认的客户标签');
				} 
				$shareMap['customertags_id'] = $findCustomertags['id']; 
				 
				$insertCustomer = Db::name('youyibusinesscard_customer')->insert($shareMap);
				if(!$insertCustomer){
					return $zxj->err('写入客户信息失败');
				}
				
			} 
			 
			// 如果当前用户（通过手机号判断）在登录前就已经被员工添加为客户,就要将当前用户的ID写到这个客户的表中
			$findCustomer = Db::name('youyibusinesscard_customer')->where(['phone'=>$userInfo['phone'],'status'=>1])->find();
			if($findCustomer && !$findCustomer['user_id']){ 
				$customer_map = [
					'user_id'=>$id
				];
				if(!$findCustomer['name']){
					$customer_map['name'] = $userInfo['nickname'];
				}
				if(!$findCustomer['phone'] && $userInfo['phone']){
					$customer_map['phone'] = $userInfo['phone'];
				}
				$updateCustomer = Db::name('youyibusinesscard_customer')->where(['phone'=>$userInfo['phone'],'status'=>1])->update($customer_map);
				if(!$updateCustomer && $updateCustomer != 0){
					return $zxj->err('写入用户信息失败');
				}
			} 
		}   
		unset($userInfo['openid']);
		 
		return $zxj->ok('登录成功',$userInfo);
	}
	 
} 