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
class Wallet extends Controller
{  	
	public function wallet_add(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}   
		$user_id = $userInfo['data']['id']; 
		
		$amount = $this->request->param('amount');
		$account_id = $this->request->param('account_id'); 
		
		$pattern = '/^(?!0$)(?:[1-9]\d*|0\.\d{1,2}|[1-9]\d*\.\d{1,2})$/'; 
		$pregRes = preg_match($pattern, $amount); 
		
		if(!$pregRes){
			return $zxj->err('请输入一个正确的提现金额，并且提现金额最多只允许2位小数');
		}
		
		if(!$account_id){
			return $zxj->err('请选择支付方式');
		} 
		$map = [ 
			'user_id' =>$user_id, 
			'amount' =>$amount,
			'account_id' =>$account_id, 
			'createtime' =>time(),
		];
	
		$res = Db::name('youyibusinesscard_wallet')->insert($map);
		
		if(!$res){
			return $zxj->err('提现申请失败');
		} 
		
		$desAmount = Db::name('youyibusinesscard_user')->where(['id'=>$user_id,'status'=>1])->setDec('amount',$amount);
		if(!$desAmount){
			return $zxj->err('更新用户钱包余额失败，请联系平台客服');
		}
		
		return $zxj->ok('申请提现成功，请耐心等待审核'); 
	}
	
	// 获取用户钱包充值记录
	public function getRechargelog(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		} 
		$user_id = $userInfo['data']['id']; 
		 
		$pageNo = $this->request->param('pageNo');
		$pageSize = $this->request->param('pageSize');   
		$pageNo = $pageNo ? $pageNo : 1;
		$pageSize = $pageSize ? $pageSize :5; 
		
		$map = []; 
		$map['user_id'] = $user_id;    
		$map['status'] = 1;  
		$map['order_type'] = 5;
		 
		$res = Db::name('youyibusinesscard_order') 
		->field('id,createtime,pay_time,user_id,out_trade_no,total_price,pay_status')
		->where($map)
		->order('id desc')
		->limit($pageSize)->page($pageNo)->select();
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		} 
		
	
		foreach($res as $k => &$v){ 
			$v['total_price'] = floatval($v['total_price']);
			$v['pay_time'] = $v['pay_time']?date('Y-m-d H:i:s',$v['pay_time']):''; 
			$v['createtime'] = $v['createtime']?date('Y-m-d H:i:s',$v['createtime']):''; 
		} 
		return $zxj->ok('请求成功',$res);  
	}
	 
	
	
	public function getWalletStatistics(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}   
  
		$user_id = $userInfo['data']['id'];
		$map = [];    
		 
		$wallet = []; 
		$wallet['withdrawal_dai'] = floatval($userInfo['data']['amount']);  //钱包余额，也就是待提现总额
		$wallet['withdrawal_ing'] = floatval(Db::name('youyibusinesscard_wallet')->where(['user_id'=>$user_id,'status'=>2])->sum('amount'));  //提现中
		$wallet['withdrawal_ed'] = floatval(Db::name('youyibusinesscard_wallet')->where(['user_id'=>$user_id,'status'=>1])->sum('amount')); //已提现
		
		$wallet['wallet_total'] = $wallet['withdrawal_dai'] + $wallet['withdrawal_ing'] + $wallet['withdrawal_ed'];  
		return $zxj->ok('请求成功',$wallet); 
	}
	
	public function getIncome(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}     
		 
		$pageNo = $this->request->param('pageNo');
		$pageSize = $this->request->param('pageSize');  
		     
		$pageNo = $pageNo ? $pageNo : 1;
		$pageSize = $pageSize ? $pageSize :5; 
		
		$user_id = $userInfo['data']['id'];
		$map = []; 
		$map['staff_user_id'] = $user_id;  
		
		$res = Db::name('youyibusinesscard_income') 
		->where($map)
		->order('id desc')
		->limit($pageSize)->page($pageNo)->select();
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		} 
		
		foreach($res as $k => &$v){
			$v['amount'] = floatval($v['amount']); 
			$v['createtime'] = date('Y-m-d H:i:s',$v['createtime']);
		}
		 
		return $zxj->ok('请求成功',$res); 
	}
	
	public function getWallet(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}     
		 
		$pageNo = $this->request->param('pageNo');
		$pageSize = $this->request->param('pageSize');  
		     
		$pageNo = $pageNo ? $pageNo : 1;
		$pageSize = $pageSize ? $pageSize :5; 
		
		$user_id = $userInfo['data']['id'];
		$map = []; 
		$map['a.user_id'] = $user_id;  
		
		$res = Db::name('youyibusinesscard_wallet')
		->alias('a')
		->join('youyibusinesscard_account b','a.account_id = b.id')
		->field('a.*,b.name as account_name,b.account,b.account_type')
		->where($map)
		->order('a.id desc')
		->limit($pageSize)->page($pageNo)->select();
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		} 
		
		foreach($res as $k => &$v){
			$v['amount'] = floatval($v['amount']);
			$v['pay_time'] = $v['pay_time']?date('Y-m-d H:i:s',$v['pay_time']):'';
			$v['createtime'] = date('Y-m-d H:i:s',$v['createtime']);
		}
		 
		return $zxj->ok('请求成功',$res); 
	}
	
}

