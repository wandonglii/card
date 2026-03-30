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
class Copywriting extends Controller
{  	
	
	
	public function getCopywriting(){ 
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		
		$copywritingchannel_id = $this->request->param('copywritingchannel_id');
		$search_value = $this->request->param('search_value'); 
		$pageNo = $this->request->param('pageNo');
		$pageSize = $this->request->param('pageSize');  
		$pageNo = $pageNo ? $pageNo : 1;
		$pageSize = $pageSize ? $pageSize :10; 
		
		$map = [];  
		$map['status'] = 1;
		 
		if($copywritingchannel_id){
			$map['copywritingchannel_id'] = $copywritingchannel_id;
		}  
		$res = Db::name('youyibusinesscard_copywriting')
		->alias('a')  
		->where($map) 
		->order([
			'isrecommend'=>'desc',
			'weigh'=>'desc',
			'id'=>'desc',
		])
		->where('content','like','%'.$search_value.'%')
		->limit($pageSize)->page($pageNo)->select();
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		}
		
		foreach($res as $k => &$v){
			$v['createtime'] = date('Y年m月d日',$v['createtime']);
			$v['images'] = $v['images']?$zxj->checkDouhao($v['images'],'image'):'';
		}
		return $zxj->ok('请求成功',$res); 
	}
	
	public function setInc(){
		$zxj = new Comm;
		$type = $this->request->param('type');
		$copywriting_id = $this->request->param('copywriting_id'); 
		
		$res = Db::name('youyibusinesscard_copywriting')
		->where('id',$copywriting_id)
		->setInc($type); 
		if(!$res){
			return $zxj->err('请求失败');
		}
		return $zxj->ok('请求成功',$res);  
	}
	 
}

