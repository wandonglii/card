<?php

namespace app\admin\controller\youyibusinesscard;

use app\common\controller\Backend;
use think\Db;
/**
 * 订单管理
 *
 * @icon fa fa-circle-o
 */
class Order extends Backend
{

    /**
     * Order模型对象
     * @var \app\admin\model\youyibusinesscard\Order
     */
    protected $model = null;

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new \app\admin\model\youyibusinesscard\Order;
        $this->view->assign("payStatusList", $this->model->getPayStatusList());
        $this->view->assign("orderStatusList", $this->model->getOrderStatusList());
        $this->view->assign("commentStatusList", $this->model->getCommentStatusList());
        $this->view->assign("expressStatusList", $this->model->getExpressStatusList());
        $this->view->assign("statusList", $this->model->getStatusList()); 
    }



    /**
     * 默认生成的控制器所继承的父类中有index/add/edit/del/multi五个基础方法、destroy/restore/recyclebin三个回收站方法
     * 因此在当前控制器中可不用编写增删改查的代码,除非需要自己控制这部分逻辑
     * 需要将application/admin/library/traits/Backend.php中对应的方法复制到当前控制器,然后进行修改
     */

	
	/**
	 * 查看
	 *
	 * @return string|Json
	 * @throws \think\Exception
	 * @throws DbException
	 */
	public function index()
	{
	    //设置过滤方法
	    $this->request->filter(['strip_tags', 'trim']);
	    if (false === $this->request->isAjax()) {
	        return $this->view->fetch();
	    }
	    //如果发送的来源是 Selectpage，则转发到 Selectpage
	    if ($this->request->request('keyField')) {
	        return $this->selectpage();
	    }
	    [$where, $sort, $order, $offset, $limit] = $this->buildparams();
	    $list = $this->model
	        ->where($where)
	        ->order($sort, $order)
	        ->paginate($limit);
		
		$list = $list->toArray()['data'];
		
		if(count($list) > 0){
			foreach($list as $k => &$v){ 
				$v['orderaftersales_examine_status'] = $this->getfield('youyibusinesscard_orderaftersales',['order_id'=>$v['id']],'examine_status');  
				
				$user_name = $this->getfield('youyibusinesscard_user',['id'=>$v['user_id']],'nickname');
				$staff_user_name = $this->getfield('youyibusinesscard_user',['id'=>$v['staff_user_id']],'nickname');
				$v['user_name'] = $user_name?$user_name:''; 
				$v['staff_user_name'] = $staff_user_name?$staff_user_name:''; 
				
				if($v['express_name']){
					$findExpress = Db::name('youyibusinesscard_express')->where(['id'=>$v['express_name']])->find();
					$v['express_name'] = $findExpress?$findExpress['name']:'';
				} 
				 
			}
		}
			 
	    $result = ['total' => count($list), 'rows' => $list];
	    return json($result);
	}
	
	protected function getfield($table,$map,$field){
		return Db::name($table)->where($map)->value($field);
	}
	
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
	    $params = $this->preExcludeFields($params);
		if(isset($params['express_status']) && ($params['express_status'] == 1 || $params['express_status'] == 3)){
			if(!$params['express_name']){
				$this->error('请选择快递公司');
			}
			if(!$params['express_number']){
				$this->error('请输入快递单号');
			}
		}
		
		$findOrder = $this->model
		    ->where(['id'=>$ids])
		    ->find();
		 
		if($params['express_status'] == 1 && $findOrder['express_status'] == 2){
			$params['express_time'] = time();
		}
		
		if($findOrder['pay_status'] == 2){
			if($params['express_name'] || $params['express_number']){
				$this->error('订单为【待支付】状态，请勿填写快递信息');
			} 
		}
		
	    $result = false;
	    Db::startTrans();
	    try {
	        //是否采用模型验证
	        if ($this->modelValidate) {
	            $name = str_replace("\\model\\", "\\validate\\", get_class($this->model));
	            $validate = is_bool($this->modelValidate) ? ($this->modelSceneValidate ? $name . '.edit' : $name) : $this->modelValidate;
	            $row->validateFailException()->validate($validate);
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
}
