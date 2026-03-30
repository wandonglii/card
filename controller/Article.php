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
class Article extends Controller
{  	
	
	public function getArticleList(){ 
		$zxj = new Comm;
		$isrecommend = $this->request->param('isrecommend'); 
		
		$websitechannel_id = $this->request->param('websitechannel_id');
		$article_id = $this->request->param('article_id');  
		$pageNo = $this->request->param('pageNo');
		$pageSize = $this->request->param('pageSize');  
		$pageNo = $pageNo ? $pageNo : 1;
		$pageSize = $pageSize ? $pageSize :10; 
		  
		$map = [];  
		$map['a.status'] = 1;
		$map['b.status'] = 1;
		if($isrecommend == 1){
			$map['a.isrecommend'] = 1; 
		}
		if($websitechannel_id){
			$map['a.websitechannel_id'] = $websitechannel_id;
		}  
		if($article_id){
			$map['a.id'] = $article_id;
			@Db::name('youyibusinesscard_article')->where(['id'=>$article_id])->setInc('views');
		}
		  
		$res = Db::name('youyibusinesscard_article')
		->alias('a')  
		->join('youyibusinesscard_websitechannel b','a.websitechannel_id = b.id')
		->where($map) 
		->order([
			'a.isrecommend'=>'desc',
			'a.weigh'=>'desc',
			'a.id'=>'desc',
		])
		->field('a.*,b.name as channel_name')
		->limit($pageSize)->page($pageNo)->select();
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		}
		
		foreach($res as $k => &$v){
			$v['createtime'] = date('Y年m月d日',$v['createtime']);
			$v['cover_image'] = $v['cover_image']?cdnurl($v['cover_image'],true):''; 
			$v['content'] = $zxj->getContent($v['content']);
		} 
		return $zxj->ok('请求成功',$res); 
	}
	
	public function getNews(){
		$zxj = new Comm;
		$isrecommend = $this->request->param('isrecommend'); 
		 
		$source = $this->request->param('source');  
		$news_id = $this->request->param('news_id');  
		$pageNo = $this->request->param('pageNo');
		$pageSize = $this->request->param('pageSize');  
		$pageNo = $pageNo ? $pageNo : 1;
		$pageSize = $pageSize ? $pageSize :10; 
		
		$map = [];  
		$map['status'] = 1;
		if($isrecommend == 1){
			$map['isrecommend'] = 1; 
		} 
		if($news_id){
			$map['id'] = $news_id;
			@Db::name('youyibusinesscard_news')->where(['id'=>$news_id])->setInc('views');
		}
		  
		$res = Db::name('youyibusinesscard_news')
		->alias('a')  
		->where($map) 
		->order([
			'isrecommend'=>'desc',
			'weigh'=>'desc',
			'id'=>'desc',
		])
		->limit($pageSize)->page($pageNo)->select();
		if(!$res && count($res) != 0){
			return $zxj->err('请求失败');
		}
		
		foreach($res as $k => &$v){
			$v['createtime'] = date('Y年m月d日',$v['createtime']);
			$v['cover_image'] = $v['cover_image']?cdnurl($v['cover_image'],true):'';
		}
		return $zxj->ok('请求成功',$res); 
	}
}

