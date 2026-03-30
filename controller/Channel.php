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
class Channel extends Controller
{  	
  
	 
	public function getWebsitechannel(){
		$zxj = new Comm;  
		$map = [];
		$map['status'] = 1;
		$map['isindex'] = 1;
		
		$websitechannel_id = $this->request->param('websitechannel_id','','trim');
		if($websitechannel_id){
			$map['id'] = $websitechannel_id;
		}  
		  
		$res = Db::name('youyibusinesscard_websitechannel') 
		->where($map) 
		->order([ 
			'weigh'=>'desc',
			'id'=>'desc'
		])
		->select();
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		}  
		
		foreach($res as $k => &$v){ 
			$v['image'] = $v['image']?cdnurl($v['image'],true):'';
			if($v['type'] == 2 && $websitechannel_id){ 
				$v['content'] = $zxj->getContent($v['content']);
			}
		}
		return $zxj->ok('请求成功',$res); 
	}
	
	
	
	public function getCopywritingChannel(){
		$zxj = new Comm;  
		$map = [];  
		$map['status'] = 1;
		 
		$res = Db::name('youyibusinesscard_copywritingchannel') 
		->where($map) 
		->field('id,name')
		->order([ 
			'weigh'=>'desc',
			'id'=>'desc',
		])
		->select();
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		}  
		array_unshift($res,['name'=>'全部']); 
		return $zxj->ok('请求成功',$res); 
	}
	
	
	public function getCustomertags(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		$map = [];  
		$map['status'] = 1;
		 
		$res = Db::name('youyibusinesscard_customertags') 
		->where($map) 
		->field('id,name')
		->order([ 
			'weigh'=>'desc',
			'id'=>'desc',
		])
		->select();
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		}   
		return $zxj->ok('请求成功',$res); 
	}
}

