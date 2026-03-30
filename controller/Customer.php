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
class Customer extends Controller
{  	
	
	public function customer_update(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		$user_id = $userInfo['data']['id'];  
		
		$customertags_id = $this->request->param('customertags_id','','trim');
		$customer_id = $this->request->param('customer_id','','trim');    
		if(!$customer_id || !$customertags_id){
			return $zxj->err('参数错误');
		}
		$res = Db::name('youyibusinesscard_customer')->where(['id'=>$customer_id,'staff_user_id'=>$user_id])->update(['customertags_id'=>$customertags_id]);
	 
		if(!$res && $res != 0){
			return $zxj->err('操作失败');
		}
		if($res == 0){
			return $zxj->err('操作无效');
		} 
		return $zxj->ok('操作成功');
	}
	
	public function customer_delete(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		$user_id = $userInfo['data']['id'];  
		
		$customer_id = $this->request->param('customer_id','','trim');    
		if(!$customer_id){
			return $zxj->err('参数错误');
		}
		$res = Db::name('youyibusinesscard_customer')->where(['id'=>$customer_id,'staff_user_id'=>$user_id])->update(['status'=>0]);
	 
		if(!$res || $res == 0){
			return $zxj->err('删除失败');
		} 
		return $zxj->ok('删除成功');
	}
	
	public function changeMyCustomer(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		$user_id = $userInfo['data']['id']; 
		$customertags_id = $this->request->param('customertags_id'); 
		$customer_id = $this->request->param('customer_id'); 
		if(!$customer_id){
			return $zxj->err('参数错误');
		} 
		$res = Db::name('youyibusinesscard_customer')->where(['id'=>$customer_id,'status'=>1])->update(['staff_user_id'=>$user_id,'customertags_id'=>$customertags_id]); 
		if(!$res && $res != 0){
			return $zxj->err('操作失败');
		}
		if($res == 0){
			return $zxj->err('更新客户信息失败');
		}
		return $zxj->ok('转换成功');
	}
	
	public function getClueCustomer(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		$user_id = $userInfo['data']['id']; 
		 
		$search_value = $this->request->param('search_value');  
		$pageNo = $this->request->param('pageNo');
		$pageSize = $this->request->param('pageSize');  
		$pageNo = $pageNo ? $pageNo : 1;
		$pageSize = $pageSize ? $pageSize :10; 
		
		$map = [];  
		$map['status'] = 1;
		
		$search = [];
		if($search_value){
		    $search = ['name'=>['like',"%".$search_value."%"]];
		}
		  
		$res = Db::name('youyibusinesscard_customer') 
		->where($map) 
		->order([ 
			'weigh'=>'desc',
			'id'=>'desc',
		])
		->where('staff_user_id', 'exp', 'IS NULL')
		->where('customertags_id', 'exp', 'IS NULL')
		->where($search) 
		->limit($pageSize)->page($pageNo)->select();
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		}
		if(count($res) > 0){
			foreach($res as $k => &$v){ 
				if($v['user_id']){
					$findUser = Db::name('youyibusinesscard_user')->where(['id'=>$v['user_id'],'status'=>1])->find();
					if($findUser){
						$v['avatar'] = $findUser['avatar']?cdnurl($findUser['avatar'],true):''; 
					}
				}
				  
				$v['createtime'] = date('Y-m-d H:i:s',$v['createtime']); 
			}
		} 
		
		return $zxj->ok('请求成功',$res);
	}
	
	public function getCustomer(){ 
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		$user_id = $userInfo['data']['id']; 
		
		$customertags_id = $this->request->param('customertags_id');
		$search_value = $this->request->param('search_value');  
		$pageNo = $this->request->param('pageNo');
		$pageSize = $this->request->param('pageSize');  
		$pageNo = $pageNo ? $pageNo : 1;
		$pageSize = $pageSize ? $pageSize :10; 
		
		$map = [];  
		$map['a.status'] = 1;
		$map['a.staff_user_id'] = $user_id; 
		 
		if($customertags_id){
			$map['a.customertags_id'] = $customertags_id;
		}  
		
		$search = [];
		if($search_value){
		    $search = ['a.name|a.phone'=>['like',"%".$search_value."%"]];
		}
		
		$res = Db::name('youyibusinesscard_customer')
		->alias('a')  
		->join('youyibusinesscard_customertags c','a.customertags_id  = c.id') 
		->field('a.*,c.name as customertags_name')
		->where($map) 
		->order([ 
			'a.weigh'=>'desc',
			'a.id'=>'desc',
		])
		->where($search) 
		->limit($pageSize)->page($pageNo)->select();
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		}
		if(count($res) > 0){
			foreach($res as $k => &$v){ 
				if($v['user_id']){
					$findUser = Db::name('youyibusinesscard_user')->where(['id'=>$v['user_id'],'status'=>1])->find();
					if($findUser){
						$v['avatar'] = $findUser['avatar']?cdnurl($findUser['avatar'],true):''; 
					}
				}
				 
				$findcCustomerfollowup = Db::name('youyibusinesscard_customerfollowup')->where(['customer_id'=>$v['id'],'status'=>1])->order('id desc')->find();
				if($findcCustomerfollowup){
					$v['recent_updates_createtime'] = date('Y-m-d H:i:s',$findcCustomerfollowup['createtime']);
					$v['recent_updates_content'] = $findcCustomerfollowup['content'];
				}
				$v['createtime'] = date('Y-m-d H:i:s',$v['createtime']); 
			}
		} 
		
		return $zxj->ok('请求成功',$res); 
	}
	
	public function mycustomer_add(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		$user_id = $userInfo['data']['id']; 
		$content = $this->request->param('customerfollowup_content','','trim'); 
		$customertags_id = $this->request->param('customertags_id'); 
		$name = $this->request->param('name'); 
		$phone = $this->request->param('phone'); 
		 
		$checkPhone = $zxj->isValidPhoneNumber($phone);
		if(!$phone || $checkPhone['code'] == 0){
			return $zxj->err($checkPhone['msg']);
		}  
		if(!$content){
			return $zxj->err('请输入跟进信息');
		}
		$map= [
			'name'=>$name,
			'staff_user_id' => $user_id,
			'customertags_id' => $customertags_id, 
			'phone' => $phone,
			'createtime' => time(),
		];
		$res = Db::name('youyibusinesscard_customer')->insert($map);
		if(!$res){
			return $zxj->err('添加失败');
		} 
		return $zxj->ok('添加成功'); 
	}
	
	public function customerfollowup_add(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		$user_id = $userInfo['data']['id']; 
		$content = $this->request->param('content','','trim'); 
		$customer_id = $this->request->param('customer_id'); 
		
		if(!$customer_id){
			return $zxj->err('参数错误');
		}
		if(!$content){
			return $zxj->err('请输入跟进信息');
		}
		$map= [
			'staff_user_id' => $user_id,
			'content' => $content,
			'customer_id' => $customer_id,
			'createtime' => time(),
		];
		$res = Db::name('youyibusinesscard_customerfollowup')->insert($map);
		if(!$res){
			return $zxj->err('添加失败');
		} 
		return $zxj->ok('添加成功'); 
	}
	
	public function getCustomerfollowup(){ 
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		$user_id = $userInfo['data']['id']; 
		
		$customer_id = $this->request->param('customer_id'); 
		$pageNo = $this->request->param('pageNo');
		$pageSize = $this->request->param('pageSize');  
		$pageNo = $pageNo ? $pageNo : 1;
		$pageSize = $pageSize ? $pageSize :10; 
		
		if(!$customer_id){
			return $zxj->err('参数错误');
		}
		  
		$map = [];  
		$map['status'] = 1;
		$map['staff_user_id'] = $user_id; 
		$map['customer_id'] = $customer_id; 
		
		$res = Db::name('youyibusinesscard_customerfollowup')  
		->where($map) 
		->order(['id'=>'desc']) 
		->limit($pageSize)->page($pageNo)->select();
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		}
		
		foreach($res as $k => &$v){
			$v['createtime'] = date('Y-m-d H:i:s',$v['createtime']); 
		}
		return $zxj->ok('请求成功',$res); 
	}
	
}

