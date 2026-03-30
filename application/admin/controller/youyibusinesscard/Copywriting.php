<?php

namespace app\admin\controller\youyibusinesscard;

use app\common\controller\Backend;
use think\Db;
/**
 * 推广文案管理
 *
 * @icon fa fa-circle-o
 */
class Copywriting extends Backend
{

    /**
     * Copywriting模型对象
     * @var \app\admin\model\youyibusinesscard\Copywriting
     */
    protected $model = null;

    public function _initialize()
    {
        parent::_initialize();
        $this->model = new \app\admin\model\youyibusinesscard\Copywriting;
        $this->view->assign("typeList", $this->model->getTypeList());
        $this->view->assign("isrecommendList", $this->model->getIsrecommendList());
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
				$findChannel = Db::name('youyibusinesscard_copywritingchannel')->where('id',$v['copywritingchannel_id'])->find();
				if($findChannel){
					$v['copywritingchannel_name'] = $findChannel['name'];
				}
			}
		}
		 	
	    $result = ['total' => count($list), 'rows' => $list];
	    return json($result);
	}
	
	
}
