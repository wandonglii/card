<?php

namespace app\admin\controller\youyibusinesscard;

use app\common\controller\Backend;
use think\Db;
/**
 * 提现管理
 *
 * @icon fa fa-circle-o
 */
class Wallet extends Backend
{

    /**
     * Wallet模型对象
     * @var \app\admin\model\youyibusinesscard\Wallet
     */
    protected $model = null;

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new \app\admin\model\youyibusinesscard\Wallet;
        $this->view->assign("payTypeList", $this->model->getPayTypeList());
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
				$findAccount = Db::name('youyibusinesscard_account')->where('id',$v['account_id'])->find();
				if($findAccount){
					$v['account_name'] = $findAccount['name'];
					$v['account'] = $findAccount['account'];
					if($findAccount['account_type']==1){
						$v['account_type'] = '微信';
					}
					if($findAccount['account_type']==2){
						$v['account_type'] = '支付宝';
					}
					if($findAccount['account_type']==3){
						$v['account_type'] = '银行卡';
					}
				}
			}	
		} 
			
		$result = ['total' => count($list), 'rows' => $list];	
			 
	    return json($result);
	}
	
	
	/**
	 * 添加
	 *
	 * @return string
	 * @throws \think\Exception
	 */
	public function add()
	{
	    if (false === $this->request->isPost()) {
	        return $this->view->fetch();
	    }
	    $params = $this->request->post('row/a');
	    if (empty($params)) {
	        $this->error(__('Parameter %s can not be empty', ''));
	    }
	    $params = $this->preExcludeFields($params);
		if($params['status'] == 1){
			if(!$params['user_id']){
				$this->error('请选择收款用户');
			} 
			if(!$params['account_id']){
				$this->error('请选择收款账号');
			} 
			if(!$params['amount']){
				$this->error('请输入一个正确的提现金额');
			} 
			if(!$params['pay_time']){
				$this->error('请选择打款时间');
			} 
		} 
	    if ($this->dataLimit && $this->dataLimitFieldAutoFill) {
	        $params[$this->dataLimitField] = $this->auth->id;
	    }
	    $result = false;
	    Db::startTrans();
	    try {
	        //是否采用模型验证
	        if ($this->modelValidate) {
	            $name = str_replace("\\model\\", "\\validate\\", get_class($this->model));
	            $validate = is_bool($this->modelValidate) ? ($this->modelSceneValidate ? $name . '.add' : $name) : $this->modelValidate;
	            $this->model->validateFailException()->validate($validate);
	        }
	        $result = $this->model->allowField(true)->save($params);
	        Db::commit();
	    } catch (ValidateException|PDOException|Exception $e) {
	        Db::rollback();
	        $this->error($e->getMessage());
	    }
	    if ($result === false) {
	        $this->error(__('No rows were inserted'));
	    }
	    $this->success();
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
		if($params['status'] == 1){ 
			if(!$params['user_id']){
				$this->error('请选择收款用户');
			} 
			if(!$params['account_id']){
				$this->error('请选择收款账号');
			} 
			if(!$params['amount']){
				$this->error('请输入一个正确的提现金额');
			} 
			if(!$params['pay_time']){
				$this->error('请选择打款时间');
			} 
		} 
		
		if($params['status'] == 3){
			$findUser = Db::name('youyibusinesscard_user')->where(['id'=>$params['user_id'],'status'=>1])->find();
			if(!$findUser){
				$this->error('用户不存在');
			}
			$findUser = Db::name('youyibusinesscard_user')->where(['id'=>$params['user_id'],'status'=>1])->setInc('amount',$params['amount']);
			if(!$findUser){
				$this->error('更新用户余额失败');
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
