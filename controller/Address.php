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
class Address extends Controller
{  	
	public function address_delete(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		$user_id = $userInfo['data']['id'];  
		
		$address_id = $this->request->param('address_id','','trim');    
		if(!$address_id){
			return $zxj->err('参数错误');
		}
		$res = Db::name('youyibusinesscard_address')->where(['id'=>$address_id,'user_id'=>$user_id])->delete();
		if(!$res){
			return $zxj->err('删除失败');
		}
		return $zxj->ok('删除成功');
	}
	
	public function address_default(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		$user_id = $userInfo['data']['id'];  
		
		$address_id = $this->request->param('address_id','','trim');    
		if(!$address_id){
			return $zxj->err('参数错误');
		}
		$map = [
			'is_default' =>1, 
		];
		
		$res = Db::name('youyibusinesscard_address')->where(['id'=>$address_id,'user_id'=>$user_id,'status'=>1])->update($map); 
		if($res == 0){
			return $zxj->err('没有更新项');
		}
		
		$res = Db::name('youyibusinesscard_address')->where(['id'=>['neq',$address_id],'user_id'=>$user_id,'status'=>1,'is_default'=>1])->update(['is_default'=>2]); 
		if($res == 0){
			return $zxj->err('取消旧的默认地址失败');
		}
		 
		return $zxj->ok('操作成功');
	}
	
	public function address_add(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		$user_id = $userInfo['data']['id'];  
		
		$address_id = $this->request->param('address_id','','trim');
		$province_code = $this->request->param('province_code','','trim'); 
		$city_code = $this->request->param('city_code','','trim');  
		$area_code = $this->request->param('area_code','','trim');   
		$province = $this->request->param('province','','trim'); 
		$city = $this->request->param('city','','trim');  
		$area = $this->request->param('area','','trim');  
		$address = $this->request->param('address','','trim');  
		$name = $this->request->param('name','','trim');    
		$phone = $this->request->param('phone','','trim');   
		
		if(!$province || !$city || !$area || !$address || !$name || !$phone){
			return $zxj->err('请完善收货地址信息');
		} 
		 
		$checkPhone = $zxj->isValidPhoneNumber($phone);
		if(!$phone || $checkPhone['code'] == 0){
			return $zxj->err($checkPhone['msg']);
		}  
		 
		$map = [
			'province_code' => $province_code,
			'city_code' => $city_code, 
			'area_code' => $area_code,  
			'province' => $province,
			'city' => $city, 
			'area' => $area,  
			'address' => $address, 
			'name' => $name,  
			'phone' => $phone
		];
		
		if($address_id){
			$res = Db::name('youyibusinesscard_address')->where(['id'=>$address_id,'user_id'=>$user_id,'status'=>1])->update($map);
			if($res == 0){
				return $zxj->err('没有更新项');
			}
		}else{
			$map['createtime'] = time();
			$map['user_id'] = $user_id;
			$findAddress = Db::name('youyibusinesscard_address')->where(['is_default'=>1,'status'=>1])->find();
			if(!$findAddress){
				$map['is_default'] = 1;
			}
			$res = Db::name('youyibusinesscard_address')->insert($map);
			if(!$res){
				return $zxj->err('提交失败');
			}
		}
		    
		return $zxj->ok('操作成功');
	}
	
	public function getAddressList(){
		$zxj = new Comm; 
		$userInfo = $zxj->getToken(true);
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		$user_id = $userInfo['data']['id'];  
		
		$address_id = $this->request->param('address_id');  
		$pageNo = $this->request->param('pageNo');
		$pageSize = $this->request->param('pageSize');  
		$pageNo = $pageNo ? $pageNo : 1;
		$pageSize = $pageSize ? $pageSize :10; 
		
		$map = [];  
		$map['status'] = 1;
		$map['user_id'] = $user_id;
		 
		if($address_id){
			$map['id'] = $address_id;
		} 
		  
		$res = Db::name('youyibusinesscard_address')
		->alias('a')  
		->where($map) 
		->order([  
			'id'=>'desc',
		])
		->limit($pageSize)->page($pageNo)->select();
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		} 
		return $zxj->ok('请求成功',$res); 
	}
	
}

