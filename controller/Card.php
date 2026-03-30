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
class Card extends Controller
{  
	public function getCardList(){ 
		$zxj = new Comm;
		$isrecommend = $this->request->param('isrecommend');  
		
		$pageNo = $this->request->param('pageNo');
		$pageSize = $this->request->param('pageSize');  
		$pageNo = $pageNo ? $pageNo : 1;
		$pageSize = $pageSize ? $pageSize :10; 
		
		$map = [];
		$map['status'] = 1;   
		if($isrecommend == 1){
			$map['isrecommend'] = 1; 
		}
   
		$res = Db::name('youyibusinesscard_card')
		->alias('a')  
		->where($map)
		->order([
			'isrecommend'=>'desc',
			'weigh' => 'desc',
			'id' => 'desc'
		])
		->limit($pageSize)->page($pageNo)->select();
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		}
		
		foreach($res as $k => &$v){
			$v['createtime'] = date('Y-m-d H:i:s',$v['createtime']);
			$v['images'] = $v['images']?$zxj->checkDouhao($v['images'],'image'):[];
		}
		return $zxj->ok('请求成功',$res); 
	}
	
	public function editCard(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		$user_id = $userInfo['data']['id']; 
		if($userInfo['data']['status'] != 1){
			return $zxj->err('此用户已被关进小黑屋，如有疑问请联系平台客服');
		}
  
		$card_id = $this->request->param('card_id','','trim');  
		$name = $this->request->param('name','','trim');  
		$phone = $this->request->param('phone','','trim');  
		$email = $this->request->param('email','','trim');  
		$wechat = $this->request->param('wechat','','trim');
		$wechat_image = $this->request->param('wechat_image','','trim'); 
		$images = $this->request->param('images','','trim'); 
		$video_image = $this->request->param('video_image','','trim'); 
		$video = $this->request->param('video','','trim');  
		$position = $this->request->param('position','','trim');  
		
		if(!$card_id){
			return $zxj->err('名片ID错误');
		}
		if(!$images){
			return $zxj->err('请上传名片封面');
		}   
		if(!$name){
			return $zxj->err('请输入姓名');
		} 
		if(!$phone){
			return $zxj->err('请输入手机号');
		}
		if(!$position){
			return $zxj->err('请输入职位');
		} 
		if($video && !$video_image){
			return $zxj->err('为了名片视频更好的展示，请上传名片视频的封面');
		} 
		 
		$checkPhone = $zxj->isValidPhoneNumber($phone);
		if(!$phone || $checkPhone['code'] == 0){
			return $zxj->err($checkPhone['msg']);
		}  
		 
		$map = [ 
			'name' => $name,
			'phone' => $phone,
			'email' => $email,
			'wechat' => $wechat,
			'wechat_image' => $wechat_image,
			'images' => $images,
			'video_image' => $video_image,
			'video' => $video,
			'position'=>$position
		];   
	  
		$res = Db::name('youyibusinesscard_card')->where(['id'=>$card_id,'user_id'=>$user_id,'status'=>1])->update($map);
		if($res == 0){
			return $zxj->err('没有更新项');
		}
		return $zxj->ok('更新成功');
	}
 
	public function getCardInfo(){
		
		$zxj = new Comm;
		$card_id = $this->request->param('card_id','','trim');
		if(!$card_id){
			return $zxj->err('名片参数错误');
		}  
		$findCard = Db::name('youyibusinesscard_card')->field('id,user_id,name,email,wechat,wechat_image,phone,status,images,video,video_image,position,likes,views')->where(['id'=>$card_id,'status'=>1])->find();
		if(!$findCard){
			return $zxj->err('请求失败');
		} 
		
		$findCard['images'] = $findCard['images']?$zxj->checkDouhao($findCard['images'],'image'):[];
		$findCard['video'] = $findCard['video'] ? cdnurl($findCard['video'],true):''; 
		$findCard['video_image'] = $findCard['video_image'] ? cdnurl($findCard['video_image'],true):''; 
		$findCard['wechat_image'] = $findCard['wechat_image'] ? cdnurl($findCard['wechat_image'],true):'';
		 
		$info = get_addon_info('youyibusinesscard');
		if(!$info || !$info['state']){
			return $this->err('配置信息错误');
		} 
		   
		$config = get_addon_config('youyibusinesscard'); 
		$findCard['enterprise_name'] = $config['enterprise_name']; 
		$findCard['enterprise_phone'] = $config['enterprise_phone']; 
		$findCard['enterprise_industry'] = $config['enterprise_industry']; 
		$findCard['enterprise_address'] = $config['enterprise_address']; 
		$findCard['enterprise_latitude'] = $config['enterprise_latitude']; 
		$findCard['enterprise_name'] = $config['enterprise_name'];  
		$findCard['enterprise_longitude'] = $config['enterprise_longitude'];
		$findCard['enterprise_h5'] = $config['enterprise_h5'];
		$findCard['enterprise_sharecover'] = $config['enterprise_sharecover']?cdnurl($config['enterprise_sharecover'],true):'';
		$findCard['mall_sharecover'] = $config['mall_sharecover']?cdnurl($config['mall_sharecover'],true):'';
		 
		return $zxj->ok('请求成功',$findCard);
	}
	
	// 获取小程序分享码
	public function getShareCode(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		// $user_id = $userInfo['data']['id']; 
		
		$card_id = $this->request->param('card_id');
		$share_user_id = $this->request->param('share_user_id');   
		$path = $this->request->param('path');
		if(!$card_id || !$path){
			return $zxj->err('参数错误');
		}
		
		$findCard = Db::name('youyibusinesscard_card')->where(['id'=>$card_id,'status'=>1])->find();
		if(!$findCard){
			return $zxj->err('名片不存在或已下架');
		}
		$minicode_image = $findCard['minicode_image'];
		
		if(!$minicode_image){
			$getCode = $zxj->getMiniAppCode($path,$card_id,$share_user_id);
			
			if($getCode['code'] == 0){
				return $zxj->err($getCode['msg']);
			}
			$minicode_image = $getCode['data']['code_img'];
			$res = Db::name('youyibusinesscard_card')->where(['id'=>$card_id,'status'=>1])->update(['minicode_image'=>$minicode_image]);
			if(!$res && $res != 0){
				return $zxj->err('写入小程序分享码失败');
			}
		}
		 
		return $zxj->ok('请求成功',['code'=>$minicode_image]);
	}
  
}

