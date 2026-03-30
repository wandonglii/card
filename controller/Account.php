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
class Account extends Controller
{  	
	 
	public function getAccount(){ 
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		} 
		
		$user_id = $userInfo['data']['id'];   
		$account_id = $this->request->param('account_id');    
		 
		$pageNo = $this->request->param('pageNo');
		$pageSize = $this->request->param('pageSize');  
		$pageNo = $pageNo ? $pageNo : 1;
		$pageSize = $pageSize ? $pageSize :10; 
		
		$map = []; 
		$map['user_id'] = $user_id; 
		$map['status'] = 1; 
		
		if($account_id){
			$map['id'] = $account_id; 
		}
	  
		$res = Db::name('youyibusinesscard_account')->where($map)->order('id desc')->limit($pageSize)->page($pageNo)->select(); 
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		} 
		
		foreach($res as $k => &$v){ 
			$v['account_image'] = $v['account_image'] ?  cdnurl($v['account_image'],true) :'';
		}
		  
		return $zxj->ok('请求成功',$res); 
	}
	
	public function deleteAccount(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		$user_id = $userInfo['data']['id']; 
		
		$account_id = $this->request->param('account_id');  
		 if(!$account_id){
		 	return $zxj->err('参数错误');
		 }
		$delete = Db::name('youyibusinesscard_account')->where(['user_id'=>$user_id,'id' => $account_id])->update(['status'=>2]);
		if(!$delete){
			return $zxj->err('删除失败，请稍后再试');
		}
		return $zxj->ok('删除成功');
	}
	
	
	public function account_add(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}   
		$user_id = $userInfo['data']['id']; 
		 
		$name = $this->request->param('name'); 
		$account_id = $this->request->param('account_id'); 
		$account_type = $this->request->param('account_type'); 
		$account = $this->request->param('account'); 
		$account_image = $this->request->param('account_image');  
		
		if(!$account_type){
			return $zxj->err('请选择收款账号类型');  
		}
		if(!$name){
			return $zxj->err('请填写收款人姓名');  
		}
		if(!$account){
			return $zxj->err('请填写收款账号');  
		}  
		
		$map = [
			'name' => $name,
			'account_type' => $account_type,
			'account' => $account
		];
		 
		if($account_id){
			$map['id'] = ['neq',$account_id];
			// 查询同一个账号是否已经添加过
			
			$findAccount = Db::name('youyibusinesscard_account')->where($map)->find();
			
			if($findAccount){
				return $zxj->err('该收款账号已存在，请勿重复操作');  
			}
			
			if($account_image){
				$map['account_image'] = $account_image;
			}
			$res = Db::name('youyibusinesscard_account')->where(['status'=>1,'id' => $account_id])->update($map);
			if(!$res && $res != 0){
				return $zxj->err('更新失败');  
			}
			if($res == 0){
				return $zxj->err('没有更新项');  
			}
			return $zxj->ok('更新成功'); 
		}else{
			// 查询同一个账号是否已经添加过
			$findAccount = Db::name('youyibusinesscard_account')->where($map)->find();
			if($findAccount){
				return $zxj->err('该收款账号已存在，请勿重复操作');  
			}
			if($account_image){
				$map['account_image'] = $account_image;
			}
			$map['user_id'] = $user_id;
			$map['createtime'] = time();
			$res = Db::name('youyibusinesscard_account')->insert($map);
			if(!$res){
				return $zxj->err('创建失败');   
			} 
			return $zxj->ok('创建成功'); 
		} 
		 
		
	}
	
	 
	
}

