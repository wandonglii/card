<?php 
namespace addons\youyibusinesscard\controller; 
use think\addons\Controller;   
use think\Db; 
use think\Request; 
use app\common\exception\UploadException;
use think\Exception;
 
use app\common\library\Upload;
use Qiniu\Auth;
use Qiniu\Storage\UploadManager; 
use think\Config; 
use think\Lang;
use think\Hook;
use think\App;   
 
/**
 * 企业名片系统 By 周小杰
 * 插件使用注意事项：
 * 1、插件禁止在第三方分发(商城)平台或者自建平台销售、转售、分享。
 * 2、不得使用插件的UI和代码申请软著。 
**/
class Comm extends Controller
{  	
	// 获取单个配置信息字段的值
	public function configField($field) {
		$info = get_addon_info('youyibusinesscard');
		if(!$info || !$info['state']){ 
			return $this->err('配置信息错误','',0,false); 
		}   
		
		$config = get_addon_config('youyibusinesscard');
		$data = [];
		if(!isset($config[$field])){
			return $this->err('配置文件没有该字段','',0,false); 
		}
		$data['content'] = $config[$field];
		 
		return $this->ok('请求成功',$data,1,false);  
	} 
	

	public function config() {
		$info = get_addon_info('youyibusinesscard');
		if(!$info || !$info['state']){
			return $this->err('配置信息错误');
		}  
		$field = $this->request->param('filed');
		
		$config = get_addon_config('youyibusinesscard');
		$data = [];
		if($field){
			if(!isset($config[$field])){
				return $this->err('配置文件没有该字段');
			}
			$data['content'] = $config[$field];
		}else{  
			$data['mall_status'] = $config['mall_status'];
			$data['enterprise_h5'] = $config['enterprise_h5']; 
			$data['ad']['ad_my_footer'] = $config['ad_my_footer']; 
			$data['ad']['ad_mall_footer'] = $config['ad_mall_footer']; 
			$data['ad']['ad_website_footer'] = $config['ad_website_footer']; 
			$data['ad']['ad_product_footer'] = $config['ad_product_footer']; 
			$data['ad']['ad_detail_footer'] = $config['ad_detail_footer']; 
			$data['ad']['ad_card_footer'] = $config['ad_card_footer']; 
			$data['ad']['ad_payok_footer'] = $config['ad_payok_footer'];   
		}
    
		return $this->ok('请求成功',$data);  
	}  
	 
	public function isValidPhoneNumber($number) {   
	    $pattern = '/^1\d{10}$/';   
	    // 使用preg_match函数进行匹配  
	    // 如果匹配成功，preg_match返回1，否则返回0  
	    if (preg_match($pattern, $number)) {  
	        return $this->ok('是有效的手机号','',1,false);
	    } else {  
	        return $this->err('手机号格式不正确','',0,false); 
	    }  
	} 
	
	
	
	public function upload()
	{ 
		 
	    // 自定义鉴权判断
	    // 强烈建议这里判断$file = $this->request->file('file');的后缀和mimetype
		
	    // 载入语言包，避免出现英文错误提示
	    Lang::load(APP_PATH . 'api/lang/zh-cn.php');
	    
	    // 获取上传配置
	    $uploadConfig = Config::get("upload");
	
	    // 兼容云存储上传
	    if ($uploadConfig['storage'] != 'local') {
	        // 这里可以修改允许上传文件的后缀或修改存储的文件路径，例如只允许上传图片
	        set_addon_config($uploadConfig['storage'], ['savekey' => '/uploads/youyibusinesscard/{year}{mon}{day}/{filemd5}{.suffix}', 'mimetype' => 'jpg,png,bmp,jpeg,gif,mp4'], false);
		
	        // 添加允许上传的行为
	        Hook::add('upload_config_checklogin', function () {
	            return true;
	        });
			
	        request()->param('isApi', true);
	        $res = App::invokeMethod(["\\addons\\{$uploadConfig["storage"]}\\controller\\Index", "upload"], ['isApi' => true]); 
			
	    } else {
	        // 这里可以修改允许上传文件的后缀或修改存储的文件路径，例如只允许上传图片
	        //Config::set('upload', array_merge($uploadConfig, ['savekey' => '/uploads/{year}{mon}{day}/{filemd5}{.suffix}', 'mimetype' => 'jpg,png,bmp,jpeg,gif']));
		
	        $attachment = null;
	        // 默认普通上传文件
	        $file = $this->request->file('file');
	        try {
	            $upload = new Upload($file);
	            $attachment = $upload->upload();
	        } catch (UploadException $e) {
	            $this->error($e->getMessage());
	        }
	        return $this->ok('上传成功',['url' => $attachment->url, 'fullurl' => cdnurl($attachment->url, true)]); 
	       
	    }
	}
	 
	public function getToken($getUserInfo = false)
	{
		$request = Request::instance(); // 获取请求实例
		$token = $request->header('X-Access-Token'); // 获取header中的token
		if(!$token){
			return $this->err('获取用户标识失败','',0,false);
		} 
		if($getUserInfo){ 
			$findUser = $this->getUserInfo($token);
			if($findUser['code'] == 0){
				return $this->err('查询用户信息失败','',0,false);
			}
			return $this->ok('请求成功',$findUser['data'],1,false);  
		}else{ 
			return $this->ok('请求成功',['token' => $token],1,false);  
		}
		
	}
	/**
	 * 获取用户信息 
	 * $efreshToken == true 时代表更新用户的token，用在用户登录时 
	 **/
	public function getUserInfo($token,$efreshToken = false){ 
		 
		if(!$token){
			return $this->err('查询用户参数错误','',0,false);
		} 
		
		$findUser = Db::name('youyibusinesscard_user')
		->alias('a') 
		->field('a.id,a.openid,a.type,a.nickname,a.amount,a.avatar,a.token,a.phone,a.prelogintime,a.logintime,a.status')
		->where(['a.token'=>$token,'a.status'=>1])
		->find();
		 
		if(!$findUser){ 
			return $this->err('请先登录','',0,false);
		}
		 
		if($findUser['type'] == 1){
			$findUserCard = Db::name('youyibusinesscard_card')->where(['user_id'=>$findUser['id'],'status'=>1])->find();
			if(!$findUserCard){
				$findUserCard = Db::name('youyibusinesscard_card')->where(['phone'=>$findUser['phone'],'status'=>1])->find();
			}
			
			if($findUserCard){
				$findUser['card_id'] = $findUserCard['id'];
			}
		
			if($findUserCard && !$findUserCard['user_id']){
				$findUserCard = Db::name('youyibusinesscard_card')->where(['id'=>$findUserCard['id']])->update(['user_id'=>$findUser['id']]);
				if(!$findUserCard && $findUserCard != 0){
					return $this->err('更新名片的用户ID失败','',0,false);
				} 
			}
		}
		  
		if($efreshToken){
			$token = $this->generateRandomString(50);
			$map = [
				'token'=>$token,
				'logintime'=> time(),
				'prelogintime'=>$findUser['logintime']
			];
			$updateUserToken = Db::name('youyibusinesscard_user')->where(['id'=>$findUser['id']])->update($map);
			if(!$updateUserToken){
				return $this->err('更新用户TOKEN失败','',0,false);
			}
			$findUser['token'] = $token;
		}
		 
		$findUser['avatar'] = $findUser['avatar'] ? cdnurl($findUser['avatar'],true):''; 
		 
		return $this->ok('请求成功',$findUser,1,false); 
	}
	
	
	// 检查用户会员等级是否过期
	public function checkCardEx($token){  
		$map = [ 
			'token'=>$token,
			'status'=>1
		]; 
		$updateData = [
			'level_expirationtime' => null,
			'level_status' => 2
		]; 
		
		$find = Db::name('youyibusinesscard_user')->where($map)->find();
		if(!$find){
			return $this->err('未找到用户记录','',0,false);
		}
		
		if($find && $find['level_expirationtime'] != -1 && $find['level_expirationtime'] < time()){
			$update = Db::name('youyibusinesscard_user')->where($map)->update($updateData);
			if(!$update && $update != 0){
				return $this->err('更新过期状态失败','',0,false);
			}  
			return $this->err('用户会员等级已过期','',0,false);
		}
		     
		return $this->ok('未过期','',1,false);
	}
	
	public function checkLogin($token){
		if(!$token){
			return $this->err('请先登录','',0,false);
		}
		$findUser = Db::name('youyibusinesscard_user')->where(['token'=>$token,'status'=>1])->find();
		if($findUser['status']){
			return $this->err('此用户已被关进小黑屋，如有疑问请联系平台客服','',0,false);
		} 
		if(!$findUser){
			return $this->err('查询用户信息失败','',0,false);
		} 
		return $this->ok('请求成功',$findUser,1,false); 
	}
	
	
	// 字符串中有小数点的话再判断小数点最后一位或最后两位是否为0，并相应地去掉这些0
	public function trimTrailingZeros($str) {  
	    // 检查字符串是否为空或不是数字（非严格，只是基本检查）  
	    if (empty($str) || !is_numeric($str)) {  
	        return $str;  
	    }  
	  
	    // 检查是否包含小数点  
	    if (strpos($str, '.') !== false) {  
	        // 分割小数点前后的字符串  
	        list($beforeDecimal, $afterDecimal) = explode('.', $str, 2);  
	  
	        // 去除小数点后字符串末尾的0  
	        $afterDecimal = rtrim($afterDecimal, '0');  
	  
	        // 如果小数点后部分只有0，则去掉小数点和小数点后的部分  
	        if ($afterDecimal == '') {  
	            return $beforeDecimal;  
	        }  
	  
	        // 重新组合字符串  
	        return $beforeDecimal . '.' . $afterDecimal;  
	    }  
	  
	    // 如果没有小数点，则直接返回原字符串  
	    return $str;  
	}  
	
	// 一键获取手机号
	public function getPhone(){
		$code = $this->request->param('code');
		$phone = $this->phone($code);
		if($phone['code'] == 0){
			return $this->err('获取手机号失败');
		}
		return $this->ok('请求成功',['phone'=>$phone['data']['phone']]);   
	}
	
	// 获取手机号的公共方法
	public function phone($getPhoneCode){ 
		if(!$getPhoneCode){
			return $this->err('参数错误','',0,false);
		}
		$accessInfo = $this->getAccessToken(); 
		if($accessInfo['code'] == 0){
			return $this->err($accessInfo['msg'],'',0,false);
		}
		$access_token = $accessInfo['data'];
		// 获取手机号
		$res = \fast\Http::sendRequest("https://api.weixin.qq.com/wxa/business/getuserphonenumber?access_token={$access_token}",json_encode(['code'=>$getPhoneCode]));
	
		if ($res['ret'] != 1) {
			return $this->err('请求失败','',0,false);
		}  
		$phonInfo = json_decode($res['msg'],true); 
		if ($phonInfo['errmsg'] != 'ok') {
			return $this->err('获取手机号失败','',0,false);
		} 
		 
		$phone = $phonInfo['phone_info']['phoneNumber'];
		return $this->ok('请求成功',['phone'=>$phone],1,false);   
	}
	
	public function getAccessToken(){
		$config = get_addon_config('youyibusinesscard'); 
		$appId = $config['wx_appid'];
		$appSecret = $config['wx_appsecret']; 
		if (!$appId || !$appSecret) {
			return $this->err('请在插件后台配置appid和appsecret','',0,false);
		}
		
		// 获取access_token
		$access_token = \fast\Http::sendRequest("https://api.weixin.qq.com/cgi-bin/token?grant_type=client_credential&appid={$appId}&secret={$appSecret}"); 
		if ($access_token['ret'] != 1) {
			return $this->err('请求微信接口失败','',0,false);
		}   
		$res = json_decode($access_token['msg'], true); 
		if(!$res['access_token'] || !$res['expires_in']){
			return $this->err('获取ACCESS_TOKEN失败','',0,false);
		}
		return $this->ok('请求成功',$res['access_token'],1,false); 
	}
	
	public function getOpenId($code){ 
		if(!$code){ 
			return $this->err('Code参数错误','',0,false);
		}
		$config = get_addon_config('youyibusinesscard');  
		$appId = $config['wx_appid'];
		$appSecret = $config['wx_appsecret']; 
		if (!$appId || !$appSecret) {
			return $this->err('请在插件后台配置appid和appsecret','',0,false);
		}
		 
		// 获取openid
		$getOpendId =  \fast\Http::sendRequest("https://api.weixin.qq.com/sns/jscode2session?appid={$appId}&secret={$appSecret}&js_code={$code}&grant_type=authorization_code");  
		if ($getOpendId['ret'] != 1) {  
			return $this->err('网络错误，请稍后再试','',0,false);
		}  
		
		$data = json_decode($getOpendId['msg'], true);  
		
		if(!$data['openid'] || !$data['session_key']){
			return $this->err('请求错误','',0,false);
		} 
		
		return $this->ok('请求成功',$data['openid'],1,false);
	}
	
	public function generateRandomString($length) {
		$characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';  
		$charactersLength = strlen($characters);  
		$randomString = '';  
		for ($i = 0; $i < $length; $i++) {  
			$randomString .= $characters[rand(0, $charactersLength - 1)];  
		}  
		return $randomString;  
	}
  
	public function submitOrder($amount,$orderid,$type,$title,$method,$openid){
		$notify_url = request()->root(true).'/addons/youyibusinesscard/comm/notifyx';
		$params = [
		    'amount'=>$amount,
		    'orderid'=>$orderid,
		    'type'=>$type,
		    'title'=>$title,
		    'notifyurl'=>$notify_url,
		    'returnurl'=>"返回地址",
		    'method'=>$method,
		    'openid'=>$openid
		];
	
		$response = \addons\epay\library\Service::submitOrder($params);
		if(!$response){
			return $this->err('请求失败','',0,false); 
		}
		unset($response['appId']);
		return $this->ok('请求成功',$response,1,false); 
	}
	
	public function notifyx(){
		$paytype = 'wechat';
		$pay = \addons\epay\library\Service::checkNotify($paytype);
		if (!$pay) {
			return json(['code' => 'FAIL', 'message' => '失败'], 500, ['Content-Type' => 'application/json']);
		}
		
		// 获取回调数据，V3和V2的回调接收不同
		$data = \addons\epay\library\Service::isVersionV3() ? $pay->callback() : $pay->verify(); 
		\think\Log::write("通知信息：{$data}");
		try {
			   
			if($data['result_code'] == 'SUCCESS'){
			    $this->updateInfo($data); 
			    echo $pay->success(); 
				
			}  
			//你可以在此编写订单逻辑
		} catch (Exception $e) { 
			\think\Log::write("回调逻辑处理错误:" . $e->getMessage(), "error");
		}
	
	    return;
	}

	protected function updateInfo($orderInfo = null){ 
	    
	   // $orderInfo = [
	   //     'out_trade_no'=>'9411341733726224524410',
	   //     'transaction_id'=>'4200002499202412094185823156'
	   //    ];
        $orderMap = ['out_trade_no'=>$orderInfo['out_trade_no'],'status'=>1,'pay_status'=>2]; 
        $findOrder = Db::name('youyibusinesscard_order')->where($orderMap)->find(); 
        if(!$findOrder){
             exit;
        }
        
		@Db::name('youyibusinesscard_order')->where($orderMap)->update(['pay_status'=>1,'transaction_id'=> $orderInfo['transaction_id'],'pay_time'=>time()]);  
		@Db::name('youyibusinesscard_product')->where(['id'=>$findOrder['product_id']])->setInc('sales');
	}
	
	public function generateRandomTenDigitNumber($length = 9) 	{  
	    // 生成首位不为0的数字（1-9）  
	    $firstDigit = rand(1, 9);  
	      
	    // 生成剩下的9位数字（0-9）  
	    $remainingDigits = '';  
	    for ($i = 0; $i < $length; $i++) {  
	        $remainingDigits .= rand(0, $length);  
	    }  
	      
	    // 拼接首位和剩下的数字  
	    $randomNumber = $firstDigit . $remainingDigits;  
	      
	    return $randomNumber;  
	}
	  
	
	public function getMiniAppCode($path,$id,$share_user_id=''){  
		$accessInfo = $this->getAccessToken();
		if($accessInfo['code'] == 0){
			return $this->err($accessInfo['msg'],'',0,false);
		}
		$access_token = $accessInfo['data'];
		 
		// 参数
		$data = [
		    'scene' => $id.'--'.$share_user_id, // $id=名片id，$share_user_id=名片所属用户ID
		    'page' => $path, // 小程序页面路径
			'check_path'=>false,
		    'width' => 430 // 二维码的宽度
		];
		
		// 生成小程序码
		$getMiniCode = \fast\Http::sendRequest("https://api.weixin.qq.com/wxa/getwxacodeunlimit?access_token={$access_token}",json_encode($data));
		 
		if ($getMiniCode['ret'] != 1) {
			return $this->err('获取小程序码失败','',0,false); 
		}   
		$binaryContent = $getMiniCode['msg'];
		
		// 指定图片要保存的路径和文件名
		$filePath = 'uploads/youyibusinesscard/'.date('Ymd',time());
		$codeName = time().$this->generateRandomString(10).'_'.$id.'.jpg';
		
		// 检查文件夹是否存在
		if (!is_dir($filePath)) {
		    // 文件夹不存在，尝试创建
		    if (mkdir($filePath, 0755, true)) {
		        
		    } else {
				return $this->err('创建附件文件夹失败','',0,false);  
		    }
		}
		
		$image = $filePath.'/'.$codeName;
	
		// 打开文件准备写入
		$file = fopen($image, 'wb');
	
		// 判断文件是否打开成功
		if ($file === false) {
			return $this->err('文件打开失败','',0,false);  
		}
		 
		// 写入二进制数据到文件
		fwrite($file, $binaryContent);
		  
		// 关闭文件资源
		fclose($file);
		$minicode_image = cdnurl('/'.$image,true);
			
		$qiniuinfo = get_addon_info('qiniu');
		if($qiniuinfo && isset($qiniuinfo['state']) && $qiniuinfo['state'] == 1){   
			try{ 
				$res = $this->uploadQINIU($codeName, $image);
				
			}catch(\Exception $e){
				return $this->err('上传失败:'.$e->getMessage());
			}
			
			$minicode_image = $res['fullurl'];
		} 
		
		return $this->ok('请求成功',['code_img'=>$minicode_image],1,false);
	}
	
	protected function uploadQINIU($fileName,$tmpName){
		
		$qiniuConfig = get_addon_config("qiniu");
		if(!trim($qiniuConfig['cdnurl']) || !trim($qiniuConfig['bucket']) || !trim($qiniuConfig['accessKey']) || !trim($qiniuConfig['secretKey'])){
			
			throw new \Exception('七牛插件配置信息不全');
		}
		$localFile=APP_PATH.'../public/'.$tmpName;
		
		$domain = rtrim($qiniuConfig['cdnurl'],'/').'/';
		$bucket = $qiniuConfig['bucket'];
		$accessKey = $qiniuConfig['accessKey'];
		$secretKey = $qiniuConfig['secretKey'];  
		
		$auth = new \Qiniu\Auth($accessKey, $secretKey);
		// 生成上传Token
		$token = $auth->uploadToken($bucket);
		
		// 构建 UploadManager 对象 
		$uploadMgr = new UploadManager();
		//文件绝对路径 
		list($ret, $err) = $uploadMgr ->putFile($token, 'uploads/youyibusinesscard/'.date('Ymd').'/'.$fileName, $localFile);
		if ($err !== null) {
		    throw new \Exception('上传失败.');
		} 
		@unlink($localFile);
		$findAttachment = Db::name('attachment')->where(['filename'=>$tmpName])->find();
		if($findAttachment){
			@Db::name('attachment')->where(['filename'=>$tmpName])->delete();
		}
		return ['url' => $ret['key'], 'fullurl' => ($domain . $ret['key'])];
	} 
	
	
	// 处理内容中的图片地址,补全
	public function getContent($content){ 
	
	    $pattern = '/<img\s+([^>]*)>/i';
	    $processedContent = preg_replace_callback(
	        $pattern,
	        function ($matches) {
	            $attributes = $matches[1];
	    
	            // 移除 class/style 属性
	            $cleanAttributes = preg_replace(
	                ['/\s*alt\s*=\s*["\'][^"\']*["\']/i', '/\s*class\s*=\s*["\'][^"\']*["\']/i', '/\s*style\s*=\s*["\'][^"\']*["\']/i'],
	                '',
	                $attributes
	            );
	    
	            // 提取原始 src 值
	            preg_match('/src\s*=\s*(["\' ]*)([^"\' >]+)/i', $cleanAttributes, $srcMatch);
	            $originalSrc = $srcMatch[2] ?? '';
	    
	            // 处理 CDN 地址
	            $cdnSrc = $originalSrc ? cdnurl($originalSrc, true) : '';
	    
	            // 移除旧 src 属性
	            $cleanAttributes = preg_replace('/\s*src\s*=\s*["\'][^"\']*["\']/i', '', $cleanAttributes);
	    
	            // 构建新属性：强制 width=100% + 替换 src + 清理多余空格
	            $newAttributes = trim(preg_replace(
	                [
	                    '/\s*width\s*=\s*["\'][^"\']*["\']/i',
	                    '/\s+/',
	                    '/(\s*=\s*["\'])\s*([^"\']*)\s*\1/'
	                ],
	                ['', ' ', '$1$2$1'],
	                "style=\"width:100%\" src=\"{$cdnSrc}\" {$cleanAttributes}"
	            ));
	    
	            return "<img {$newAttributes}>";
	        },
	        $content
	    ); 
		
		return $processedContent;
	}
	 
	public function checkDouhao($str,$type = null){
		
		if(!trim($str)){
			return [];
		}
		if(strstr($str,'，')){
			$str = str_replace('，',',',$str);
		}
		if(!strstr($str,',')){
		    if($type == 'image'){
		        return [cdnurl($str,true)];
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
	
	// 检查一个字符串是不是大于0
	public function  isStrictlyPositiveNumber($str) {  
	    // 使用正则表达式检查字符串是否只包含可选的正号、数字、以及一个可选的小数点和更多数字  
	    if (!preg_match('/^\+?(?!0\d)\d*(\.\d+)?$/', $str)) {  
	        return $this->err('请输入一个大于0的数字','',0,false);
	    }  
	      
	    // 尝试将字符串转换为浮点数并检查是否大于0  
	    $number = (float)$str;  
		if($number > 0){
			return $this->ok('请求成功','',1,false);
		}else{
			return $this->err('请输入一个大于0的数字','',0,false);
		} 
	}   
	
	public function err($msg = '请求错误',$data = '',$code = 0,$is_encode = true){
		$data = ['code'=>$code,'msg'=>$msg,'data'=>$data];
		return $is_encode ? json_encode($data) : $data; 
	}   
	
	public function ok($msg = '请求成功',$data = '',$code = 1,$is_encode = true){ 
		$data = ['code'=>$code,'msg'=>$msg,'data'=>$data];
		return $is_encode ? json_encode($data) : $data; 
	} 
	
	
}

