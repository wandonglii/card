<?php

namespace app\admin\controller\youyibusinesscard;

use app\common\controller\Backend;
use think\Db;
/**
 * 用户收货地址管理
 *
 * @icon fa fa-circle-o
 */
class Address extends Backend
{

    /**
     * Address模型对象
     * @var \app\admin\model\youyibusinesscard\Address
     */
    protected $model = null;
	protected $noNeedRight = ['getCity'];

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new \app\admin\model\youyibusinesscard\Address;
        $this->view->assign("isDefaultList", $this->model->getIsDefaultList());
        $this->view->assign("statusList", $this->model->getStatusList());
    }



    /**
     * 默认生成的控制器所继承的父类中有index/add/edit/del/multi五个基础方法、destroy/restore/recyclebin三个回收站方法
     * 因此在当前控制器中可不用编写增删改查的代码,除非需要自己控制这部分逻辑
     * 需要将application/admin/library/traits/Backend.php中对应的方法复制到当前控制器,然后进行修改
     */
	
	
	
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
		
		$params['province'] = $this->getCityName($params['province_code']);
		$params['city'] = $this->getCityName($params['city_code']);
		$params['area'] = $this->getCityName($params['area_code']);
		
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
		$params['province'] = $this->getCityName($params['province_code']);
		$params['city'] = $this->getCityName($params['city_code']);
		$params['area'] = $this->getCityName($params['area_code']);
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
	
	protected function getCityName($code){
		return Db::name('youyibusinesscard_area')->where('code',$code)->value('name');
	}
	
		public function getCity(){
			$type = $this->request->param('type');
			$code = $this->request->param('code');
			$keyValue = $this->request->param('keyValue');
			 
			$map = [];
			if($code && $type != 1){
				$map['parent_code'] = $code; 
			}
			
			$list = Db::name('youyibusinesscard_area')->where(['status'=>'normal','type'=>$type])->where($map)->select();
		
			if(!$list){
				$this->error('获取列表失败');
			}
			
			
			if($keyValue){
				foreach($list as $k => $v){
					if($v['code'] == $keyValue){
						$list = $v;
						break;
					}
				}
			}
			
			$p = [
				'list'=>$list,
				'total'=> count($list)
			]; 
			
			return  $p; 
		}

}
