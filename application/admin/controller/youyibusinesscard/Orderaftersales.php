<?php

namespace app\admin\controller\youyibusinesscard;

use app\common\controller\Backend;
use addons\youyibusinesscard\library\Orderrefund;
use think\Db; 

/**
 * 售后管理
 *
 * @icon fa fa-circle-o
 */
class Orderaftersales extends Backend
{

    /**
     * Orderaftersales模型对象
     * @var \app\admin\model\youyibusinesscard\Orderaftersales
     */
    protected $model = null; 

    public function _initialize()
    {
        parent::_initialize(); 
        $this->model = new \app\admin\model\youyibusinesscard\Orderaftersales;
        $this->view->assign("typeList", $this->model->getTypeList());
        $this->view->assign("examineStatusList", $this->model->getExamineStatusList());
    }
 
	/**
	 * 详情
	 */
	public function detail($ids)
	{  
		if (!$ids) {
			$this->error('参数错误');
		} 
		$find = Db::name('youyibusinesscard_orderaftersales')->where('order_id',$ids)->find();
		if($find){
			$find['createtime'] = date('Y-m-d H:i:s');
			$find['type'] = $find['type'] == 1?'仅退款':'退货退款'; 
			$find['images'] = $find['images']?$this->checkDouhao($find['images'],'image'):''; 
			
			$examine_status = '';
			if($find['examine_status'] == 1){
				$examine_status = '已退款';
			}else if($find['examine_status'] == 2){
				$examine_status = '审核中';
			}else if($find['examine_status'] == 3){
				$examine_status = '拒绝';
			}
			$find['examine_status'] = $examine_status;
		}
		 
		$this->view->assign("row", $find);
		return $this->view->fetch();
	}
    

    /**
     * 默认生成的控制器所继承的父类中有index/add/edit/del/multi五个基础方法、destroy/restore/recyclebin三个回收站方法
     * 因此在当前控制器中可不用编写增删改查的代码,除非需要自己控制这部分逻辑
     * 需要将application/admin/library/traits/Backend.php中对应的方法复制到当前控制器,然后进行修改
     */
	 
	/**
	 * 编辑
	 *
	 * @param $ids
	 * @return string
	 * @throws DbException
	 * @throws \think\Exception
	 */
	public function edit($ids = null)
	{
	    $row = $this->model->get($ids);
	    if (!$row) {
	        $this->error(__('No Results were found'));
	    }
	    $adminIds = $this->getDataLimitAdminIds();
	    if (is_array($adminIds) && !in_array($row[$this->dataLimitField], $adminIds)) {
	        $this->error(__('You have no permission'));
	    }
	    if (false === $this->request->isPost()) {
	        $this->view->assign('row', $row);
	        return $this->view->fetch();
	    }
	    $params = $this->request->post('row/a');
	    if (empty($params)) {
	        $this->error(__('Parameter %s can not be empty', ''));
	    }
		
		$findOrder = Db::name('youyibusinesscard_order')->where(['id'=>$params['order_id']])->find();
		if(!$findOrder){
			$this->error('订单信息不存在');
		}
		if($findOrder['express_status'] == 3 && $params['examine_status'] == 3){
			$findOrder = Db::name('youyibusinesscard_order')->where(['id'=>$params['order_id']])->update(['order_status'=>3]);
		}
		
	    $params = $this->preExcludeFields($params);
	    $result = false;
	    Db::startTrans();
	    try {
	        //是否采用模型验证
	        if ($this->modelValidate) {
	            $name = str_replace("\\model\\", "\\validate\\", get_class($this->model));
	            $validate = is_bool($this->modelValidate) ? ($this->modelSceneValidate ? $name . '.edit' : $name) : $this->modelValidate;
	            $row->validateFailException()->validate($validate);
	        }
	         
	        $rowArr = $row->toArray(); 
	        
    	    if($params['examine_status'] == 1 && $rowArr['examine_status'] == 2){
    	        $refundsRes = $this->edit_refundAction($ids);
        	    if($refundsRes['code'] == 0){
        	        $this->error($refundsRes['msg']);
        	    }else{ 
        	        unset($params['examine_status'],$params['aftersales_time']);
        	    }
    	    }
    	     
	        $result = $row->allowField(true)->save($params);
	        Db::commit();
	    } catch (ValidateException|PDOException|Exception $e) {
	        Db::rollback();
	        $this->error($e->getMessage());
	    }
	    if (false === $result) {
	        $this->error(__('No rows were updated'));
	    }
	     
	    $this->success();
	}
	// 编辑售后页面当售后状态为1时执行
	private function  edit_refundAction($id){ 
		$findOrder = Db::name('youyibusinesscard_orderaftersales')
		->alias('a')
		->join('youyibusinesscard_order b','a.order_id = b.id')
		->field('a.aftersales_price,a.id,a.order_id,a.examine_status,a.out_refund_no,b.reality_price,b.order_status,b.out_trade_no')
		->where(['a.id'=>$id,'a.examine_status'=>2,'b.order_status'=>4])->find();
		if(!$findOrder){
			$this->error('售后订单已处理或不存在');
		}
		
		if($findOrder['aftersales_price'] < 0){
			$this->error('退款金额不能未负数');
		}
		
		if($findOrder['aftersales_price'] > $findOrder['reality_price']){
			$this->error('退款金额不能超过订单实际支付金额');
		}    
		 
		$response = (new Orderrefund())->submitRefund( $findOrder['reality_price'], $findOrder['aftersales_price'], $findOrder['out_trade_no'], $findOrder['out_refund_no'], 'wechat',  '退款', '', '', 'miniapp'
		); 
		return $response;
	}
	public function refundAction($id = ''){
		if(!$id){
			$id = $this->request->param('ids');//售后订单ID
			$source = $this->request->param('source','','trim');//source=order 订单列表，默认是售后列表
			 
			if($source == 'order'){
				$id = Db::name('youyibusinesscard_orderaftersales')->where('order_id',$id)->value('id');
			}
		}
		 	  
		$findOrder = Db::name('youyibusinesscard_orderaftersales')
		->alias('a')
		->join('youyibusinesscard_order b','a.order_id = b.id')
		->field('a.aftersales_price,a.id,a.order_id,a.examine_status,a.out_refund_no,b.reality_price,b.order_status,b.out_trade_no')
		->where(['a.id'=>$id,'a.examine_status'=>2,'b.order_status'=>4])->find();
		if(!$findOrder){
			$this->error('售后订单已处理或不存在');
		}
		
		if($findOrder['aftersales_price'] < 0){
			$this->error('退款金额不能未负数');
		}
		
		if($findOrder['aftersales_price'] > $findOrder['reality_price']){
			$this->error('退款金额不能超过订单实际支付金额');
		}   

		$response = (new Orderrefund())->submitRefund( $findOrder['reality_price'], $findOrder['aftersales_price'], $findOrder['out_trade_no'], $findOrder['out_refund_no'], 'wechat',  '退款', '', '', 'miniapp'
		); 
		if($response['code'] == 0){
		    $this->error($response['msg']);
		}
		$this->success($response['msg']);
	}
	
	protected function checkDouhao($str,$type = null){
		
		if(!trim($str)){
			return [];
		}
		if(strstr($str,'，')){
			$str = str_replace('，',',',$str);
		}
		if(!strstr($str,',')){
		    if($type == 'image'){
		        return [cdnurl(trim($str),true)];
		    }else{
		        return [trim($str)];
		    } 
		}
		$arr = explode(',',$str); 
		
		$newArr = [];
		foreach($arr as $k => $v){
			if(($v || $v == 0) && !in_array($v,$newArr) && $v != ''){
				if($type == 'image'){
					$newArr[] = cdnurl($v,true);
				}else{
					$newArr[] = trim($v);
				}
				
			}
		}
		return $newArr;
	} 
}
