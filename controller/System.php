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
class System extends Controller
{   
	 
	// 获取使用帮助列表
	public function getHelp(){ 
		$zxj = new Comm;
		
		$pageNo = $this->request->param('pageNo');
		$pageSize = $this->request->param('pageSize');  
		$pageNo = $pageNo ? $pageNo : 1;
		$pageSize = $pageSize ? $pageSize :10; 
		
		$res = Db::name('youyibusinesscard_help')->where('status','normal')->order('id desc')->limit($pageSize)->page($pageNo)->select();
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		}
		return $zxj->ok('请求成功',$res); 
	}
	
	// 获取我提交的建议反馈列表
	public function getFeedback(){ 
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}
		$user_id = $userInfo['data']['id'];
		
		$pageNo = $this->request->param('pageNo');
		$pageSize = $this->request->param('pageSize');  
		$pageNo = $pageNo ? $pageNo : 1;
		$pageSize = $pageSize ? $pageSize :10; 
		
		$res = Db::name('youyibusinesscard_feedback')->where(['status'=>'normal','user_id'=>$user_id])->order('id desc')->limit($pageSize)->page($pageNo)->select();
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		}
		return $zxj->ok('请求成功',$res); 
	}
	
	// 提交建议反馈
	public function addFeedback(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}  
		$user_id = $userInfo['data']['id']; 
		
		$content = $this->request->param('content','','trim');  
		if(!$content){
			return $zxj->err('请输入一些文字吧');
		}

		$map = [];
		$map['user_id'] = $user_id; 
		$map['content'] = $content;
		$map['title'] = mb_substr($content, 0, 20, "UTF-8");  
		$map['createtime'] = time(); 
		
		$res = Db::name('youyibusinesscard_feedback')->insert($map);
		if(!$res){
			return $zxj->err('提交失败');
		}
		return $zxj->ok('提交成功，客服会在第一时间处理您的建议或反馈');
	}
	  
}

