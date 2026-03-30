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
class Product extends Controller
{  	
	
	// 获取小程序分享码
	public function getShareCode(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		// $user_id = $userInfo['data']['id']; 
		
		$product_id = $this->request->param('product_id');  
		$path = $this->request->param('path');
		if(!$product_id || !$path){
			return $zxj->err('参数错误');
		}
		
		$findCard = Db::name('youyibusinesscard_product')->where(['id'=>$product_id,'status'=>1])->find();
		if(!$findCard){
			return $zxj->err('名片不存在或已下架');
		}
		$minicode_image = $findCard['minicode_image'];
		
		if(!$minicode_image){
			$getCode = $zxj->getMiniAppCode($path,$product_id);
			
			if($getCode['code'] == 0){
				return $zxj->err($getCode['msg']);
			}
			$minicode_image = $getCode['data']['code_img'];
			$res = Db::name('youyibusinesscard_product')->where(['id'=>$product_id,'status'=>1])->update(['minicode_image'=>$minicode_image]);
			if(!$res && $res != 0){
				return $zxj->err('写入小程序分享码失败');
			}
		}
		 
		return $zxj->ok('请求成功',['code'=>$minicode_image]);
	}
	
	public function getChannelList(){
		$zxj = new Comm;  
		$map = [];  
		$map['status'] = 1;
		  
		$res = Db::name('youyibusinesscard_channel') 
		->where($map) 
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
	
	public function getProductList(){
		$zxj = new Comm;
		$isrecommend = $this->request->param('isrecommend'); 
		$search_value = $this->request->param('search_value');  
		$channel_id = $this->request->param('channel_id');  
		$product_id = $this->request->param('product_id');  
		$pageNo = $this->request->param('pageNo');
		$pageSize = $this->request->param('pageSize');  
		$pageNo = $pageNo ? $pageNo : 1;
		$pageSize = $pageSize ? $pageSize :10; 
		
		$map = [];  
		$map['status'] = 1;
		if($isrecommend == 1){
			$map['isrecommend'] = 1; 
		} 
		if($channel_id){
			$map['channel_id'] = $channel_id;
		}
		 
		if($product_id){
			$map['id'] = $product_id;
		} 
		  
		$res = Db::name('youyibusinesscard_product') 
		->where($map) 
		->order([
			'isrecommend'=>'desc',
			'weigh'=>'desc',
			'id'=>'desc',
		])
		->where('title','like','%'.$search_value.'%')
		->limit($pageSize)->page($pageNo)->select();
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		}
		
		foreach($res as $k => &$v){
			$v['createtime'] = date('Y年m月d日',$v['createtime']);
			$v['images'] = $v['images']?$zxj->checkDouhao($v['images'],'image'):[];
			$v['preferential_price'] = floatval($v['preferential_price']);
			$v['market_price'] = floatval($v['market_price']);
			$v['express_price'] = floatval($v['express_price']);
			
			$findConfig = $zxj->configField('buy_protocol');
			if($findConfig['code'] == 1){
				$v['buy_protocol'] = $findConfig['data']['content']; 
			}
			$v['content'] = $zxj->getContent($v['content']);
			
		}
		return $zxj->ok('请求成功',$res); 
	}
	
	
	
	public function getComment(){
		$zxj = new Comm;
		$product_id = $this->request->param('product_id'); 
		$isrecommend = $this->request->param('isrecommend');  
		$pageNo = $this->request->param('pageNo');
		$pageSize = $this->request->param('pageSize');  
		$pageNo = $pageNo ? $pageNo : 1;
		$pageSize = $pageSize ? $pageSize :10; 
		if(!$product_id){
			return $zxj->err('请求参数错误');
		}
		$map = [];  
		$map['a.status'] = 1;
		$map['a.product_id'] = $product_id;
		if($isrecommend == 1){
			$map['isrecommend'] = 1; 
		}    
		  
		$res = Db::name('youyibusinesscard_comment')
		->alias('a') 
		->join('youyibusinesscard_user b','a.user_id = b.id')
		->field('a.*,b.avatar,b.nickname')
		->where($map) 
		->order([
			'a.isrecommend'=>'desc', 
			'a.id'=>'desc',
		]) 
		->limit($pageSize)->page($pageNo)->select();
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		}
		
		foreach($res as $k => &$v){
			$v['createtime'] = date('Y年m月d日',$v['createtime']);
			$v['images'] = $v['images']?$zxj->checkDouhao($v['images'],'image'):[];
			$v['avatar'] = $v['avatar']?cdnurl($v['avatar'],true):'';  
		}
		
		unset($map['isrecommend']);
		$count = Db::name('youyibusinesscard_comment')  
		->where(['product_id'=>$product_id,'status'=>1]) 
		->count();
		
		$arr = [
			'total' =>$this->prependSingleBlockOfZeros($count),
			'list' =>$res
		];
		
		return $zxj->ok('请求成功',$arr); 
	}
	protected function prependSingleBlockOfZeros($number) {
		if($number <= 10){
			return $number;
		}
	    $numberStr = (string)$number;
	    $length = strlen($numberStr);
	    $firstDigit = $numberStr[0];
	    $zeros = str_repeat('0', $length - 1); // 注意这里是 $length - 1
	    $result = $firstDigit . $zeros;
	    return $result.'+';
	}
	
}

