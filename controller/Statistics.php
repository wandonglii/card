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
class Statistics extends Controller
{  	
	// 类型:1=浏览名片,2=播放名片视频,3=分享名片到朋友圈,4=分享名片到微信好友或微信群,5=点击拨打电话,6=点击复制微信,7=长按微信二维码,8=点击复制邮箱,9=点击名片点赞,10=点击名片码,11=保存电话,12=打开去拜访导航,13=复制企业名称,14=复制手机号,15=复制座机号,16=复制企业地址,17=复制官网网址
	
	// 15=点击交换信息,16=浏览商品,17=提交商品订单(未支付),18=提交商品订单(已支付),19=分享商品到微信好友或微信群,20=分享商品到朋友圈,21=下载商品小程序码,22=浏览企业资讯动态,23=浏览企业介绍,24=浏览企业解决方案,25=浏览企业成功案例,26=浏览企业荣誉资质,27=浏览企业相册,28=浏览企业合作伙伴,29=浏览企业员工,30=下载官网小程序码,31=分享官网到微信好友或微信群
	 
	
	public function getStatistics(){
		
		
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		} 
		$user_id = $userInfo['data']['id'];
		
		$from_user_id = $this->request->param('from_user_id');
		$source = $this->request->param('source');
		$to_user_id = $user_id;
		
		if(!$from_user_id){
			return $zxj->err('参数错误');
		}
		 
		$pageNo = $this->request->param('pageNo');
		$pageSize = $this->request->param('pageSize');  
		$pageNo = $pageNo ? $pageNo : 1;
		$pageSize = $pageSize ? $pageSize :10; 
		
		$map = [
		    'a.from_user_id' => $from_user_id
		];
		
		// if($source == 'mycustomer'){
		// 	$actions = str_replace(array('浏览','播放','分享','点击','保存','复制','长按','打开'),array('浏览我的','播放我的','分享我的','点击我的','保存我的','复制我的','长按我的','打开我的'),$actions); 
		// 	$map['a.to_user_id'] =$to_user_id;
		// }
		
		$res = Db::name('youyibusinesscard_statistics')
		->alias('a')
		->join('youyibusinesscard_customer b','a.from_user_id = b.user_id') 
		->field('a.*,b.name,b.phone')
		->where($map)
		->order('a.id desc')->limit($pageSize)->page($pageNo)->select();
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		}
		
		if(count($res)>0){
			foreach($res as $k => &$v){ 
				if($source == 'mycustomer'){
					$v['info'] = $this->processAction($v['type'], '我的');  
				}
				if($source == 'clue'){
					$userNickname = Db::name('youyibusinesscard_user')  
					->where(['id'=>$v['to_user_id']])
					->value('nickname');
					$v['info'] = $this->processAction($v['type'], $userNickname.'的');  
				}
				$v['createtime'] = date('m-d H:i:s',$v['createtime']);
			}
		}
		 
		return $zxj->ok('请求成功',$res); 
	}
	
	protected function processAction($num, $variable) {
		$actions = array(
			1 => "浏览名片",
			2 => "播放名片视频",
			3 => "分享名片到朋友圈",
			4 => "分享名片到微信好友或微信群",
			5 => "点击拨打电话",
			6 => "点击复制微信",
			7 => "长按微信二维码",
			8 => "复制邮箱",
			9 => "点击名片点赞",
			10 => "点击名片码",
			11 => "保存电话",
			12 => "打开去拜访导航",
			13 => "复制企业名称",
			14 => "复制手机号",
			15 => "复制企业座机号",
			16 => "复制企业地址",
			17 => "复制企业官网网址"
		);
		
		if (isset($actions[$num])) {
			$actionStr = $actions[$num];
			// 处理中文字符，使用 mb_substr
			$firstPart = mb_substr($actionStr, 0, 2, 'UTF-8');
			$secondPart = mb_substr($actionStr, 2, null, 'UTF-8');
			return $firstPart . $variable . $secondPart;
		}
		
		return ''; // 如果数字不存在于数组中，返回空字符串或根据需求调整
	}
	
	public function statistics_add(){ 
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true); 
		
		if($userInfo['code'] == 1){
			$from_user_id = $userInfo['data']['id'];
		}
		
		$card_id = $this->request->param('card_id'); 
		$to_user_id = $this->request->param('to_user_id');
		$article_id = $this->request->param('article_id');
		$product_id = $this->request->param('product_id');
		$type = $this->request->param('type'); 
	    $ip = request()->ip();
	    
	    $map = [ 
	        'ip' => $ip, 
			'type' => $type,
	        'createtime'=>time()
	    ];
		if(isset($from_user_id)){
			$map['from_user_id'] = $from_user_id;
		}   
	    if($card_id){
	        $map['card_id'] = $card_id;
	    }
	    if($to_user_id){
	        $map['to_user_id'] = $to_user_id;
	    }
		if($article_id){
			$map['article_id'] = $article_id;
		}
		if($product_id){
			$map['product_id'] = $product_id;
		}
		
	    Db::name('youyibusinesscard_statistics')->insert($map);
	    
		if($type == 21 && $article_id){
			$articleIncView = Db::name('youyibusinesscard_article')->where(['id' => $article_id])->setInc('views',1);
			if(!$articleIncView){
				return $zxj->err('更新资讯动态浏览量失败');
			} 
		}
		if($type == 1 && $card_id){
			$cardIncViews = Db::name('youyibusinesscard_card')->where(['id' => $card_id])->setInc('views',1); 
			if(!$cardIncViews){
				return $zxj->err('更新名片浏览量失败');
			} 
		} 
		if($type == 9 && $card_id){
			$likes_count = Db::name('youyibusinesscard_statistics')->where(['ip' => $ip,'type'=>14])->whereTime('createtime','today')->count(); 
			if($likes_count >= 10){
				return $zxj->err('每天只能点赞 10 次哦~');
			}
			$cardIncLikes = Db::name('youyibusinesscard_card')->where(['id' => $card_id])->setInc('likes',1); 
			if(!$cardIncLikes){
				return $zxj->err('更新名片点赞量失败');
			} 
		} 
	    return $zxj->ok('请求成功');   
	}
	 
	   
}

