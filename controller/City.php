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
class City extends Controller
{  	

	public function getCity(){ 
		$zxj = new Comm;
		
		$provinces = Db::name('youyibusinesscard_area')->field('name,code,short_name,parent_code,type')->order('sort asc')->where(['status'=>'normal','type'=>1])->select();
		if(!$provinces){
			return $this->err('获取省份列表失败');
		}
		 
		if(count($provinces) > 0){
			$list = [];
			foreach($provinces as $k => $v){
				$list[$k] = $v;
				$city = Db::name('youyibusinesscard_area')->field('name,code,short_name,parent_code,type')->where(['status'=>'normal','type'=>2,'parent_code'=>$v['code']])->select();
				$cityList = [];
				if($city){
					foreach($city as $i => $t){
						$cityList[$i] = $t; 
						
						$area = Db::name('youyibusinesscard_area')->field('name,code,short_name,parent_code,type')->where(['status'=>'normal','type'=>3,'parent_code'=>$t['code']])->select();
						$areaList = [];
						if($area){
							foreach($area as $p => $y){
								$areaList[$p] = $y;  
							}
						} 
						$cityList[$i]['children'] = $areaList;
					}
				}
				$list[$k]['children'] = $cityList;
			}
		} 
		return $zxj->ok('请求成功',$list); 
		 
	}
	
	
	
	
}