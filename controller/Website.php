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
class Website extends Controller
{  	
	public function getWebsiteInfo(){
		$zxj = new Comm;
		$arr = [];
		//获取轮播
		$selectSwiper = Db::name('youyibusinesscard_websiteswiper')->where(['status'=>1])->select();
		if(!$selectSwiper && count($selectSwiper) != 0){
			return $zxj->err('查询轮播图失败');
		}
		foreach($selectSwiper as $k => &$v){
			$v['image'] = $v['image']?cdnurl($v['image'],true):'';
		}
		
		//获取通知
		$selectNotice = Db::name('youyibusinesscard_websitenotice')->where(['status'=>1])->select();
		if(!$selectNotice && count($selectNotice) != 0){
			return $zxj->err('查询轮播图失败');
		}
		
		$enterprise_logo = $zxj->configField('enterprise_logo')['data']['content'];
		$enterprise_staff = $zxj->configField('enterprise_staff')['data']['content'];
		
		$arr['swiper'] = $selectSwiper;
		$arr['notice'] = $selectNotice; 
		$arr['logo'] = $enterprise_logo?cdnurl($enterprise_logo,true):''; 
		$arr['enterprise_staff'] = $enterprise_staff; 
		return $zxj->ok('请求成功',$arr);
		
	}
	
	
	public function getNotice(){
		$zxj = new Comm; 
		 
		$notice_id = $this->request->param('notice_id');  
		if(!$notice_id){
			return $zxj->err('ID错误');
		} 
		$map = [];  
		$map['status'] = 1; 
		$map['id'] = $notice_id;
		 
		  
		$res = Db::name('youyibusinesscard_websitenotice')
		->alias('a')  
		->where($map)  
		->find();
		if(!$res){
			return $zxj->err('请求失败');
		}
		$res['createtime'] = date('Y年m月d日',$res['createtime']); 
		return $zxj->ok('请求成功',[$res]); 
	}
	 
}

