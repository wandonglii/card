<?php 
namespace addons\youyibusinesscard\library; 
use think\Db; 
use think\Request;  
use Yansongda\Pay\Pay;
use Exception;
use addons\epay\library\Service;  
 
 
/**
 * 企业名片系统 By 周小杰
 * 插件使用注意事项：
 * 1、插件禁止在第三方分发(商城)平台或者自建平台销售、转售、分享。
 * 2、不得使用插件的UI和代码申请软著。 
**/
class Orderrefund 
{  	
	 /**
	  * epay提交退款订单
	  * @param array|float $amount    订单金额
	  * @param array|float $refund_money    退款金额
	  * @param string      $orderid   订单号
	  * @param string      $refund_sn   退款订单号
	  * @param string      $type      支付类型,可选alipay或wechat
	  * @param string      $remark     退款原因
	  * @param string      $notifyurl 通知回调URL
	  * @param string      $returnurl 跳转返回URL
	  * @param string      $method    支付方式
	  * @return Response|RedirectResponse|Collection
	  * @throws Exception
	  */
	 public function submitRefund($amount,$refund_money,$orderid,$refund_sn,$type,$remark = null,$notifyurl = null,$returnurl = null,$method = 'app'){
	      
	     if (!is_array($amount)) {
	         $params = [
	             'amount'    => $amount,
	             'type'      => $type,
	             'notifyurl' => $notifyurl,
	             'returnurl' => $returnurl,
	             'method'    => $method,
	         ];
	     } else {
	         $params = $amount;
	     }
		 
	     $type = isset($params['type']) && in_array($params['type'], ['alipay', 'wechat']) ? $params['type'] : 'wechat';
	     $request = request();
	     $notifyurl = isset($params['notifyurl']) ? $params['notifyurl'] : $request->root(true) . '/addons/epay/index/' . $type . 'notify';
	     // $returnurl = isset($params['returnurl']) ? $params['returnurl'] : $request->root(true) . '/addons/epay/index/' . $type . 'return/out_trade_no/' . $orderid;
	     $config = Service::getConfig($type);
	     $config['notify_url'] = $notifyurl;
	     $config['return_url'] = $returnurl;
	     $result = null;
	     //退款参数
	     $order_data = [
	         'out_trade_no' => $orderid//原订单号
	     ];
		 
	     if ($type == 'wechat') {
	         //创建支付对象
	         $pay = Pay::wechat($config);
	         $total_fee = $amount * 100;
	         $refund_fee = $refund_money * 100;
	         $order_data = array_merge($order_data, [
	             'out_refund_no' => $refund_sn,//退款订单号
	             'total_fee' => $total_fee,//支付金额
	             'refund_fee' => $refund_fee,//退款金额
	             'refund_desc' => $remark,//退款原因
	             'type' => $method  //支付方式
	         ]);
	     } else {
	         $pay = Pay::alipay($config);
	         $order_data = array_merge($order_data, [
	             'out_request_no' => $refund_sn,//退款订单号
	             'refund_amount' => $refund_money,
	         ]);
	     }
	    try{
			$result = $pay->refund($order_data);
			$result = $result->toArray();
		}catch(\Exception $e){
			return ['code'=>0,'msg'=>'退款失败:'.$e->getMessage()]; 
		}
	     
		 
	     if($result['return_code'] == 'SUCCESS'){
	        $tips = '退款成功';
		    $updateOrderRes = $this->updateOrder($result['out_refund_no']);
		    if($updateOrderRes['code'] == 0){
		        return ['code'=>0,'msg'=>$tips.'；'.$updateOrderRes['msg']]; 
		    }
 
    	    return ['code'=>1,'msg'=>$tips];
		}else{
		    return ['code'=>0,'msg'=>'退款失败']; 
		}  
	 }

     
    // 更新售后信息、如果是员工推荐的订单就退回员工收益
    protected function updateOrder($out_refund_no){  
        if(!$out_refund_no){
            return ['code'=>0,'msg'=>'参数错误'];
        }
        $findAftersales = Db::name('youyibusinesscard_orderaftersales')->where(['out_refund_no'=>$out_refund_no])->find(); 
        if(!$findAftersales){
            return ['code'=>0,'msg'=>'售后订单不存在'];
        }
        
        $updateAftersales = Db::name('youyibusinesscard_orderaftersales')->where(['out_refund_no'=>$out_refund_no])->update(['examine_status'=>1,'aftersales_time'=>time()]); 
        
         $findAftersales = Db::name('youyibusinesscard_orderaftersales')->where(['out_refund_no'=>$out_refund_no])->find(); 
        if(!$findAftersales){
            return ['code'=>0,'msg'=>'售后订单不存在'];
        }
       
		if(!$updateAftersales && $updateAftersales != 0){
			return ['code'=>0,'msg'=>'更新售后订单退款状态失败'];
		}
		if( $updateAftersales == 0){
			return ['code'=>0,'msg'=>'售后订单没有更新项'];
		}
	 
		//如果这个订单是员工推荐来的，那就需要退回员工获得的收益
		$findOrder = Db::name('youyibusinesscard_order')->where(['id'=>$findAftersales['order_id']])->find(); 
        if(!$findOrder){
            return ['code'=>0,'msg'=>'订单不存在'];
        }
        
        if(!$findOrder['staff_user_id']){
            return ['code'=>1,'msg'=>'非员工推荐订单'];
        }
        
        $findUser = Db::name('youyibusinesscard_user')->where(['id'=>$findOrder['staff_user_id']])->find();  
        if(!$findUser){
            return ['code'=>0,'msg'=>'查询员工信息失败'];
        }
        
        $addonConfig = get_addon_config('youyibusinesscard');
        if(!isset($addonConfig['mall_income'])){
            return ['code'=>0,'msg'=>'员工提成比例字段不存在'];
        } 
        
        $newIncome = $findAftersales['aftersales_price']*$addonConfig['mall_income'];
        
        $findUser = Db::name('youyibusinesscard_user')->where(['id'=>$findOrder['staff_user_id']])->setDec('amount',$newIncome); 
        
        $tips = '售后订单信息更新成功';
        if(!$findUser){
            return ['code'=>0,'msg'=>'员工收益退回失败'];
        }else{
            //写入收益记录
    		$map = [
    		    'user_id'=>$findOrder['user_id'],
    		    'amount'=>'-'.$newIncome,
    		    'staff_user_id'=>$findOrder['staff_user_id'],
    		    'order_id'=>$findOrder['id'],
    		    'createtime'=>time()
    		];
    		$updateIncome = Db::name('youyibusinesscard_income')->insert($map); 
    		if(!$updateIncome){
    		    return ['code'=>0,'msg'=>'写入收益记录失败']; 
    		} 
            $tips = '1、售后订单信息更新成功；2、员工收益退回成功';
        }
		
		return ['code'=>1,'msg'=>$tips];  
    }
     
	
}

