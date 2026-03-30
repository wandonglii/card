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
class Order extends Controller
{  
    
    
	public function comment_add(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}
		$findUser = $userInfo['data'];
		$user_id = $findUser['id']; 
		
		$order_id = $this->request->param('order_id');
		$product_id = $this->request->param('product_id');
		$images = $this->request->param('images');
		$content = $this->request->param('content','','trim');
		if(!$content){
			return $zxj->err('请输输入一些评论文字吧');
		}
		$map=[
			'order_id'=>$order_id,
			'user_id'=>$user_id,
			'product_id'=>$product_id,
			'images'=>$images,
			'content'=>$content,
			'createtime'=>time()
		];
		$comment_status_config = $zxj->configField('comment_status');
		if($comment_status_config['code'] == 0){
			return $zxj->err($comment_status_config['msg']);
		}
		
		$tips = '评价提交成功';
		$comment_status = $comment_status_config['data']['content'];
		if($comment_status == 1){
			$map['status'] = 0;
			$tips = '提交成功！评价内容需审核，暂仅对自己可见';
		}
		
		$res = Db::name('youyibusinesscard_comment')->insert($map);
		if(!$res){
			return $zxj->err('提交评论失败');
		} 
		$updateOrder = Db::name('youyibusinesscard_order')->where(['id'=>$order_id,'user_id'=>$user_id])->update(['comment_status'=>1]);
		if(!$updateOrder && $updateOrder != 0){
			return $zxj->err('更新订单评价状态失败');
		}
		return $zxj->ok($tips);  
	}
	
	public function deleteOrder(){
	    $zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}
		
		$findUser = $userInfo['data'];
		$user_id = $findUser['id']; 
		$order_id = $this->request->param('order_id'); 
		if(!$order_id){
		    return $zxj->err('参数错误');
		}
		
		$updateOrder = Db::name('youyibusinesscard_order') 
		->where(['id'=>$order_id,'user_id'=>$user_id,'status'=>1])
		->update(['status'=>2]);
		
		if(!$updateOrder && $updateOrder != 0){
		    return $zxj->err('删除失败，请稍后再试');
		}
		
	    return $zxj->ok('删除成功');  
	}
	
	public function onceMorePay(){
	    $zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}
		
		$findUser = $userInfo['data'];
		$user_id = $findUser['id']; 
		$order_id = $this->request->param('order_id'); 
		$out_trade_no = $this->request->param('out_trade_no'); 
		$address_id = $this->request->param('address_id');  
		
		if(!$order_id || !$out_trade_no || !$address_id){
		   	return $zxj->err('参数错误');
		}
		
		$findOrder = Db::name('youyibusinesscard_order')
		->alias('a') 
		->field('a.*')
		->where(['a.id'=>$order_id,'a.out_trade_no'=>$out_trade_no,'a.status'=>1])
		->find();
		
		if(!$findOrder){
		    return $zxj->err('订单不存在，如有疑问请联系客服');
		}
		
		if($findOrder['address_id'] != $address_id){
			$updateOrder = Db::name('youyibusinesscard_order')
			->where(['id'=>$order_id,'out_trade_no'=>$out_trade_no,'status'=>1])
			->update(['address_id'=>$address_id]);
			if(!$updateOrder){
				return $zxj->err('更新订单收货地址失败');
			}
		}
		
		$response = $zxj->submitOrder($findOrder['reality_price'],$findOrder['out_trade_no'],'wechat',$findOrder['product_title'],'miniapp',$findUser['openid']);
		if($response['code'] == 0){
			return $this->err('请求失败');
		}
		unset($response['appId']);
		return $zxj->ok('请求成功',['response'=>$response['data'],'out_trade_no'=>$out_trade_no,'order_id'=>$order_id]);
		
		
	}
	
	public function createOrder(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}
		
		$findUser = $userInfo['data'];
		$user_id = $findUser['id']; 
		
		 
		$product_id = $this->request->param('product_id'); 
		$address_id = $this->request->param('address_id');
		$express_price = $this->request->param('express_price'); 
		$number = $this->request->param('number'); 
		$preferential_price = $this->request->param('preferential_price'); 
		$total_price = $this->request->param('total_price'); 
		$order_title = $this->request->param('title','','trim'); 
		$notes = $this->request->param('notes'); 
		
		if(!$product_id || !$address_id || !$number){
		    return $zxj->err('参数错误');
		} 
		 
		
		//检查产品价格是否变动
		$findProduct = Db::name('youyibusinesscard_product')->where(['id'=>$product_id,'status'=>1])->find();
		if(!$findProduct){
		    return $zxj->err('商品不存在或已下架');
		}
		$findBuy_num = Db::name('youyibusinesscard_order')->where(['product_id'=>$product_id,'user_id'=>$user_id,'pay_status'=>1])->sum('buy_num'); 
		if($findProduct['max_buy']!=0 && ($number > $findProduct['max_buy']|| $findBuy_num >= $findProduct['max_buy'])){
		    return $zxj->err('此商品每人限购'.$findProduct['max_buy'].'件');
		}
	
		if(($findProduct['preferential_price']*$number + $findProduct['express_price']) != $total_price){
		    return $zxj->err('订单总价与系统计算的总价不一致，可能商品价格发生变化，您可刷新页面重新下单');
		}
		
		$findAddress = Db::name('youyibusinesscard_address')->where(['id'=>$address_id,'status'=>1])->find();
		if(!$findAddress){
		    return $zxj->err('收货地址不存在');
		}
		 
		$map = [];
		$map['createtime'] = time();  
		$map['product_id'] = $product_id; //产品ID
		$map['product_title'] = $findProduct['title'];//下单者用户ID
		$map['product_image'] = isset($findProduct['images']) ? $zxj->checkDouhao($findProduct['images'],'image')[0] : '';
		$map['user_id'] = $user_id;//下单者用户ID
		$map['address_id'] = $address_id; //地址ID
		$map['address_name'] = $findAddress['name'];
		$map['address'] = $findAddress['address']; 
		$map['address_province'] = $findAddress['province']; 
		$map['address_city'] = $findAddress['city']; 
		$map['address_area'] = $findAddress['area'];  
		$map['address_phone'] = $findAddress['phone'];  
		$map['express_price'] = $express_price; //运费
		$map['buy_num'] = $number;  //购买数量
		$map['unit_price'] = $preferential_price; //单价
		$map['total_price'] = $total_price; //下单总价
		$map['reality_price'] = $total_price; //实际支付
		$map['notes'] = $notes;
		$map['out_trade_no'] = $zxj->generateRandomTenDigitNumber(5).time().$zxj->generateRandomTenDigitNumber(5);
		
		//检查当前用户是否被邀请
        $findCustomerInfo = Db::name('youyibusinesscard_customer')->where(['user_id'=>$user_id,'status'=>1])->find();
		if($findCustomerInfo){
		    $map['staff_user_id'] = $findCustomerInfo['staff_user_id'];
		} 
		
		$order_id = Db::name('youyibusinesscard_order')->insertGetId($map);
		if(!$order_id){
			return $zxj->err('订单生成失败，请稍后再试');
		} 
		$response = $zxj->submitOrder($map['reality_price'],$map['out_trade_no'],'wechat',$order_title,'miniapp',$findUser['openid']);
		if($response['code'] == 0){
			return $this->err('请求失败');
		}
		unset($response['appId']);
		return $zxj->ok('请求成功',['response'=>$response['data'],'out_trade_no'=>$map['out_trade_no'],'order_id'=>$order_id]);  
	}
	
	public function getOrderDetail(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}
		$user_id = $userInfo['data']['id'];
		
		$order_id = $this->request->param('order_id'); 
		$out_trade_no = $this->request->param('out_trade_no');
		 
		if(!$order_id || !$out_trade_no){
			return $zxj->err('参数错误');
		}
		
		$map = [];  
		$map['status'] = 1; 
		$map['id'] = $order_id; 
		$map['out_trade_no'] = $out_trade_no;
		
		$res = Db::name('youyibusinesscard_order')->where($map)->find(); 
		if(!$res){
			return $zxj->err('未查询到订单信息');
		}
		
		if($res['express_name']){
			$findExpress = Db::name('youyibusinesscard_express')->where(['id'=>$res['express_name']])->find(); 
			$res['express_name'] = $findExpress?$findExpress['name']:'';
			 
		} 
		 
        $res['product_image'] = $res['product_image']?$zxj->checkDouhao($res['product_image'],'image'):'';
		$res['createtime'] = date('Y-m-d H:i:s',$res['createtime']);
		$res['pay_time'] = date('Y-m-d H:i:s',$res['pay_time']);
	  
		return $zxj->ok('请求成功',$res); 
	}
	
	protected function getCommentInfo($order_id){
		$zxj = new Comm;
		if(!$order_id){
			return $zxj->err('订单ID错误','',0,false); 
		}
		$findComment = Db::name('youyibusinesscard_comment')
		->where(['order_id'=>$order_id]) 
		->find();
		if(!$findComment){
			return $zxj->err('未查询到此订单的评价','',0,false); 
		}
		
// 		if(count($findComment) > 0){
// 		    foreach ($findComment as $k => $v){
// 		        $v['images'] = $v['images']?$zxj->checkDouhao($v['images'],'image')[0]:'';
// 		    } 
// 		}
			
		return $zxj->ok('请求成功',$findComment,1,false);
	}
	 
	
	public function getAftersales(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		} 
		
		$order_id = $this->request->param('order_id');
		$pageNo = $this->request->param('pageNo');
		$pageSize = $this->request->param('pageSize');  
		$pageNo = $pageNo ? $pageNo : 1;
		$pageSize = $pageSize ? $pageSize :10; 
		if(!$order_id){
			return $zxj->err('订单ID错误'); 
		}
		
		$findOrder = Db::name('youyibusinesscard_order')
		->field('reality_price')
		->where(['id'=>$order_id,'status'=>1]) 
		->find();
		if(!$findOrder){
			return $zxj->err('订单不存在');
		}
		
		$res = Db::name('youyibusinesscard_orderaftersales')
		->where(['order_id'=>$order_id]) 
		->order('id desc')->limit($pageSize)->page($pageNo)->select();
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		}
		
		foreach($res as $k => &$v){
			$v['createtime'] = date('Y-m-d H:i:s',$v['createtime']);  
			$v['aftersales_time'] = $v['aftersales_time']?date('Y-m-d H:i:s',$v['aftersales_time']):''; 
			$v['images'] = $zxj->checkDouhao($v['images'], 'image');  
		}
		
		$data = [
			'list'=>$res,
			'order_info'=>$findOrder,
		];
		return $zxj->ok('请求成功',$data); 
	}
	
	protected function getAftersalesInfo($order_id){
		$zxj = new Comm;
		if(!$order_id){
			return $zxj->err('订单ID错误','',0,false); 
		}
		$findAftersales = Db::name('youyibusinesscard_orderaftersales')
		->order('id desc')
		->where(['order_id'=>$order_id]) 
		->find();
		if(!$findAftersales){
			return $zxj->err('未查询到售后订单','',0,false); 
		}
		return $zxj->ok('请求成功',$findAftersales,1,false);
	}
	 
	public function confirmOrder(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}
		$user_id = $userInfo['data']['id'];
		$order_id = $this->request->param('order_id'); 
		if(!$order_id){
		    return $zxj->err('参数错误'); 
		} 
		$findOrder = Db::name('youyibusinesscard_order')
		->where(['id'=>$order_id,'user_id'=>$user_id,'status'=>1]) 
		->find();
		if(!$findOrder){
			return $zxj->err('未查询到订单信息'); 
		}
		
		$updateOrder = Db::name('youyibusinesscard_order')
		->where(['id'=>$order_id,'user_id'=>$user_id,'status'=>1]) 
		->update(['express_status'=>3,'order_status'=>3,'confirm_time'=>time()]);
		if(!$updateOrder && $updateOrder != 0){
			return $zxj->err('操作失败'); 
		}
		if($updateOrder == 0){
			return $zxj->err('订单信息没有更新项'); 
		}
		if($findOrder['staff_user_id']){
			$incomeChangeRes = $this->calculateIncome($findOrder['staff_user_id'],$findOrder['reality_price'],$user_id,$order_id); 
		
			if($incomeChangeRes['code'] == 0){
				return $zxj->err($incomeChangeRes['msg']); 
			} 
		}
		return $zxj->ok('操作成功！'); 
	} 
	
	
// 	计算收益
	protected function calculateIncome($staff_user_id,$reality_price,$user_id,$order_id){
	    $zxj = new Comm;
	    if(!$staff_user_id || !$user_id || !$order_id ){
			return $zxj->err('参数有误','',0,false); 
		}
		
		$findIncome = Db::name('youyibusinesscard_income')
		->where(['id'=>$order_id,'staff_user_id'=>$staff_user_id]) 
		->find();
		if($findIncome){
			return $zxj->ok('员工已获得该笔订单的收益','',1,false);  
		}
		
		$incomeVal = $zxj->configField('mall_income'); 
		if($incomeVal['code'] == 0){
		    return $zxj->err($incomeVal['msg'],'',0,false);  
		}
		$proportion = $incomeVal['data']['content'];
		
		if($proportion == 0){
		    return $zxj->ok('提成比例为0','',1,false);  
		}
		if(!preg_match("/^-?\d+\.\d+$/", $proportion) && $proportion != 0){
		    return $zxj->err('提成比例仅支持两位小数','',0,false);  
		} 
 
		$income = floatval($reality_price) * floatval($proportion); 
        if(strstr($income,'.')){
		    $numArr = explode('.',$income);
		    if(strlen($numArr[1]) > 2){
		        $income = round($income,2); 
		    }
		}
	
		if($income == 0){
		    return $zxj->ok('提成金额为0，不记录收益','',1,false);  //提成金额为0时，不记录收益
		}
		 
        $updateUserAmount = Db::name('youyibusinesscard_user')
		->where(['id'=>$staff_user_id,'status'=>1]) 
		->setInc('amount',$income); 
		if(!$updateUserAmount){
			return $zxj->err('更新钱包余额失败','',0,false);  
		}
		
		//写入收益记录
		$map = [
		    'user_id'=>$user_id,
		    'amount'=>$income,
		    'staff_user_id'=>$staff_user_id,
		    'order_id'=>$order_id,
		    'createtime'=>time()
		];
		$res = Db::name('youyibusinesscard_income')->insert($map); 
		if(!$res){
			return $zxj->err('写入收益记录失败','',0,false);  
		} 
  
		return $zxj->ok('请求成功','',1,false);  
	}
	 
	public function closeOrder(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}
		$user_id = $userInfo['data']['id'];
		$order_id = $this->request->param('order_id'); 
		
		$updateOrder = Db::name('youyibusinesscard_order')
		->where(['id'=>$order_id,'user_id'=>$user_id,'status'=>1]) 
		->update(['order_status'=>2]);
		if(!$updateOrder && $updateOrder != 0){
			return $zxj->err('取消失败'); 
		}
		return $zxj->ok('订单已取消');
	} 
	 
	public function getOrder(){ 
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}
		$user_id = $userInfo['data']['id'];
		 
		$orderType = $this->request->param('orderType');  
		$type = $this->request->param('type');  
		$search_value = $this->request->param('search_value');  
		$pageNo = $this->request->param('pageNo');
		$pageSize = $this->request->param('pageSize');  
		$pageNo = $pageNo ? $pageNo : 1;
		$pageSize = $pageSize ? $pageSize :10;  
		
		$map = [];  
		
		$map['a.status'] = 1;
		
		if($type == 1){ 
			$map['a.pay_status'] = 2; 
			$map['a.order_status'] = 1; 
		}
		if($type == 2){ 
			$map['a.pay_status'] = 1; 
			$map['a.express_status'] = 2; 
			$map['a.order_status'] = 1; 
		}
		if($type == 3){ 
			$map['a.express_status'] = 1; 
		}
		if($type == 4){ 
			$map['a.order_status'] = 4; 
		}  
		if($type == 5){ 
			$map['a.comment_status'] = 2;
			$map['a.order_status'] = 3; 
		}
		// 员工
		if($userInfo['data']['type'] == 1){ 
			if($orderType == 'promotion'){
				// 推广订单
				$map['a.staff_user_id'] = $user_id; 
			}else{
				// 员工自己下的订单
				$map['a.user_id'] = $user_id; 
			} 
		}
		// 微信用户
		if($userInfo['data']['type'] == 2){ 
			$map['a.user_id'] = $user_id; 
		}
		
		// ['全部','代付款','待发货','待收货','售后中','待评价'] 
		if(!$type || $type == 1 || $type == 2 || $type == 3 || $type == 5){ 
			$res = Db::name('youyibusinesscard_order')
			->alias('a') 
			->join('youyibusinesscard_user c','a.user_id = c.id') 
			->field('a.*,c.nickname,c.avatar')
			->order('a.id desc')
			->where($map)
			->where('a.product_title','like','%'.$search_value.'%')
			->limit($pageSize)->page($pageNo)->select(); 
		}
		// 售后中
		if($type == 4){ 
			$res = Db::name('youyibusinesscard_order')
			->alias('a')  
			->join('youyibusinesscard_user c','a.user_id = c.id') 
			->field('a.*,c.nickname,c.avatar')
			->order('a.id desc')
			->where($map)
			->where('a.product_title','like','%'.$search_value.'%')
			->limit($pageSize)->page($pageNo)->select(); 
		}
		
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		}
		
		if(count($res) > 0){ 
			foreach($res as $k => &$v){ 
				 
				$v['order_status_tiltle'] = '';   
				if($type == 1 || !$type){
					if($v['pay_status'] == 1){
						$v['order_status_tiltle'] = '待发货';
					}else{
						$v['order_status_tiltle'] = '待付款';
					}
				}
				
				if($type == 2 || $type == 3 || !$type){
					if($v['express_status'] == 1){
						$v['order_status_tiltle'] = '待收货';
					}else if($v['express_status'] == 2 && $v['pay_status'] == 1){
						$v['order_status_tiltle'] = '待发货';
					}else if($v['express_status'] == 3){
						$v['order_status_tiltle'] = '已收货';
					}
				}
				
				if($type == 4 || !$type){
					if($v['order_status'] == 2){
						$v['order_status_tiltle'] = '已取消';
					}else if($v['order_status'] == 3){
						$v['order_status_tiltle'] = '已完成';
					}else if($v['order_status'] == 4){
						$v['order_status_tiltle'] = '售后中';
					}
				} 
				
				if(($type == 5 || !$type ) && $v['express_status'] == 3){
					if($v['comment_status'] == 2){
						$v['order_status_tiltle'] = '待评价';
					}
					if($v['comment_status'] == 1){
						$commentRes = $this->getCommentInfo($v['id']);
						if($commentRes['code'] == 0){
							$v['commentInfo'] = '';
						}else{
							$v['commentInfo'] = $commentRes['data'];
							$v['commentInfo']['images'] = $v['commentInfo']['images']?$zxj->checkDouhao($v['commentInfo']['images'],'image'):'';
						} 
					} 
				}
				
				$v['createtime'] = date('Y-m-d H:i',$v['createtime']);
				$v['pay_time'] = $v['pay_time']?date('Y-m-d H:i',$v['pay_time']):'';
				$v['product_image'] = $v['product_image']?$zxj->checkDouhao($v['product_image'],'image')[0]:'';
				
				$v['avatar'] = $v['avatar']?cdnurl($v['avatar'],true):'';
				$v['total_price'] = floatval($v['total_price']);
				$v['unit_price'] = floatval($v['unit_price']);
				$v['reality_price'] = floatval($v['reality_price']);
				$v['express_price'] = floatval($v['express_price']);
				$v['aftersales_status'] = 0;
				
				if(($type == 0 && ($v['order_status'] == 3 || $v['order_status'] == 4)) || $type == 3 || $type == 4 || $type == 5){
					$afterSalesInfo = $this->getAftersalesInfo($v['id']);
					 
					if($afterSalesInfo['code'] == 1){
						$afterSalesInfo = $afterSalesInfo['data'];
						$v['aftersales_status'] = 1;
						 
						$afterSalesInfo['images'] = $afterSalesInfo['images']?$zxj->checkDouhao($afterSalesInfo['images'],'image'):[];
						$afterSalesInfo['createtime'] = date('Y-m-d H:i',$afterSalesInfo['createtime']);
						$afterSalesInfo['aftersales_time'] = $afterSalesInfo['aftersales_time']?date('Y-m-d H:i',$afterSalesInfo['aftersales_time']):'';
						$afterSalesInfo['aftersales_price'] = floatval($afterSalesInfo['aftersales_price']);
						$v['aftersalesInfo'] = $afterSalesInfo;
						
						if($type == 0|| $type == 4){
							if($afterSalesInfo['examine_status'] == 1){
								$v['order_status_tiltle'] = '退款成功';
							}
							if($afterSalesInfo['examine_status'] == 2){
								$v['order_status_tiltle'] = '审核中';
							}
							if($afterSalesInfo['examine_status'] == 3){
								$v['order_status_tiltle'] = '审核未通过';
							}
						}  
					} 
				}
				
				
			}
		}
		
		return $zxj->ok('请求成功',$res); 
	}
	
	public function afterSales_add(){
		$zxj = new Comm;
		$userInfo = $zxj->getToken(true);   
		if($userInfo['code'] == 0){
			return $zxj->err('请先登录','',1000);
		}
		$user_id = $userInfo['data']['id'];
		 
		$order_id = $this->request->param('order_id');
		$afterSales_type = $this->request->param('afterSales_type');  
		$aftersales_price = $this->request->param('aftersales_price'); 
		$aftersales_images = $this->request->param('afterSales_images'); 
		$notes= $this->request->param('notes','','trim'); 
		
		if(!$order_id || !$afterSales_type){
			return $zxj->err('请求参数错误');
		}
		
		$map = [];   
		$map['status'] = 1;
		$map['id'] = $order_id;
		$map['user_id'] = $user_id;
		
		$updateOrder = Db::name('youyibusinesscard_order')->where($map)->update(['order_status'=>4]);
		if(!$updateOrder && $updateOrder != 0){
			return $zxj->err('申请失败');
		} 
		
		$add_map = [
			'order_id'=>$order_id,
			'type'=>$afterSales_type,
			'aftersales_price'=>$aftersales_price,
			'notes'=>$notes,
			'merchant_message'=>'',
			'images'=>$aftersales_images, 
			'createtime'=>time(),
			'out_refund_no'=>$zxj->generateRandomTenDigitNumber(5).time().$zxj->generateRandomTenDigitNumber(5)
		];
		$res = Db::name('youyibusinesscard_orderaftersales')->insert($add_map); 
		if(!$res){
			return $zxj->err('创建售后信息失败');
		}
		
		return $zxj->ok('申请成功，请耐心等待平台审核！'); 
	}
	
	/**
	 * 定时任务
	 * 检查并更新过期订单状态
	 * 查找所有已支付(pay_status=2)但未处理的订单，超过30分钟未处理的标记为过期(order_status=2)
	 */
	public function isOrderExpired()
	{
	    $expireMinutes = 30;
	    $expireSeconds = $expireMinutes * 60;
	    $currentTime = time();
	    
	    // 1. 直接查询出所有可能过期的订单（减少内存占用）
	    $expiredOrders = Db::name('youyibusinesscard_order')
	        ->field('id, createtime')
	        ->where([
	            'pay_status' => 2,
	            'order_status' => ['neq', 2] // 只查询未标记为过期的订单
	        ])
	        ->where('createtime', '<', $currentTime - $expireSeconds)
	        ->select();
	    
	    // 2. 批量更新过期订单（提高性能）
	    if (!empty($expiredOrders)) {
	        $expiredIds = array_column($expiredOrders, 'id');
	        
	        Db::name('youyibusinesscard_order')
	            ->where('id', 'in', $expiredIds)
	            ->update(['order_status' => 2]);
	    }
	    
	    return count($expiredOrders); // 返回处理的过期订单数量
	}
	
	/**
	 * 定时任务
	 * 自动确认发货超过7天未收货的订单
	 * @return array
	 */
	public function autoConfirmReceivedOrders()
	{
		// 获取当前时间戳
		$now = time();
		
		// 查询：已支付 + 已发货 + 未确认收货 + 发货时间早于(当前时间-7天)
		$orders = $this->where([
				'pay_status' => 1,          // 已支付
				'express_status' => 1,      // 已发货
			])
			->where('express_status', '<>', 3) // 未确认收货
			->where('express_time', '<', $now - (7 * 86400)) // 关键修改：发货时间 < (当前时间-7天)
			->select();

		$successCount = 0;
		
		foreach ($orders as $order) {
			$this->where('id', $order['id'])
				->update([
					'express_status' => 3,  // 标记为已收货
					'confirm_time' => $now  // 记录确认时间
				]);
			$successCount++;
		}

		return [
			'total' => count($orders),
			'success' => $successCount
		];
	}
	 
}

