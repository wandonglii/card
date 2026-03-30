/**
 * 常用方法封装 请求，文件上传等
 * 
 * https://www.example.com为演示域名，上线前请修改成自己的域名并开通ssl认证。
 * addons/youyimember 为接口目录，没有代码基础请不要删除或者修改。 
 **/

const businesscard = { 
	test:'',
	//接口地址
	interfaceUrl: function() { 
		return businesscard.HOST()+'/addons/youyibusinesscard/';
	},
	
	HOST: function() {   
		return 'https://smart.oymfurniture.com'; 
	},
	back(){
		uni.navigateBack({
			fail:()=>{
				uni.switchTab({
					url:'/pages/index/index'
				})
			}
		});
	}, 
	processRichTextImages(richText) {
	    // 正则表达式匹配 <img> 标签，捕获 src 属性和可选的 style 属性
	    const imgRegex = /<img\s+([^>]*)>/g;
	    let match;
	    let lastIndex = 0;
	    let result = '';
	 
	    while ((match = imgRegex.exec(richText)) !== null) {
	        const tagContents = match[1]; // 捕获组中的 img 标签内容
	        let styleAttribute = '';
	        let otherAttributes = tagContents;
	 
	        // 查找 style 属性
	        const styleMatch = tagContents.match(/style="([^"]*)"/);
	        if (styleMatch) {
	            styleAttribute = `style="${styleMatch[1].replace(/;\s*width:\s*[^;]*;/gi, '').trim()}; width: 100%;display:block"`;
	            // 移除原有的 width 样式（如果存在），并添加新的 width: 100%
	            otherAttributes = tagContents.replace(`style="${styleMatch[1]}"`, '');
	            // 移除 style 属性后可能留下的多余空格
	            otherAttributes = otherAttributes.replace(/\s+style\s*=\s*"[^"]*"\s*/g, '').trim();
	        } else {
	            // 如果没有 style 属性，则直接添加
	            styleAttribute = 'style="width: 100%;display:block"';
	        }
	 
	        // 构造新的 <img> 标签
	        const newImgTag = `<img ${otherAttributes} ${styleAttribute}>`;
	 
	        // 将匹配到的部分替换为新的 <img> 标签
	        result += richText.slice(lastIndex, match.index) + newImgTag;
	        lastIndex = match.index + match[0].length;
	    }
	 
	    // 添加最后一段未匹配到的文本（如果有）
	    result += richText.slice(lastIndex);
	 
	    return result;
	},
	// 从地址里面获取省市区
	extractAddressComponents:function(address) {
		const reg = /(?<province>[^省]+自治区|.*?省|.*?行政区|.*?市)(?<city>[^市]+自治州|.*?地区|.*?行政单位|.*?盟|市辖区|.*?市|.*?县)(?<county>[^县]+县|.*?区|.*?市|.*?旗|.*?海域|.*?岛)?(?<village>.*)/;
		const cityArr = address.match(reg); 
		return cityArr;
	},
	shareInfo(path,imageUrl='',title='',desc = '') {
		if(!path){
			return;
		}
		return { 
			path: path, 
			imageUrl:imageUrl,
			title:title,
			desc:desc
		}
	},
	async statistics(info){
		var data = {
			to_user_id:info.to_user_id,
			type:info.type
		}
		if(info.card_id){
			data.card_id = info.card_id;
		}
		var res = await businesscard.post('statistics/statistics_add',data);
		return res; 
	},
	async loginWeChat(share_user_id = ''){
		var sub = {};
		var code  = await businesscard.wxLoginSys();
		if(!code){
			return;
		} 
		sub.code =  code; 
		// var share_user_id = uni.getStorageSync('share_user_id');
		if(share_user_id){
			sub.share_user_id = share_user_id;
		} 
 console.log(sub)
		let res = await businesscard.post("login/loginWeChat",sub);
		uni.setStorageSync("userInfo", res.data);  
		// uni.removeStorageSync('share_user_id')
	},
	// 判断结束日期是否大于开始日期
	isEndDateAfterStartDate(endDate,startDate='') {
	  const start = startDate ? new Date(startDate) : new Date() ;
	  const end = new Date(endDate);  
	  return end.getTime() > start.getTime();
	},
	/**
	 * 定义延时函数
	 * delaytime 延时时长，单位毫秒
	 */
	sleep: async function(delaytime = 1000){
		return new Promise(resolve => setTimeout(resolve, delaytime));
	},
	toWebView(url){
		businesscard.toast('模拟跳转')
	},
	toast: function(text, duration, success) {
		uni.showToast({
			title: text || "出错啦~",
			icon: success ? 'success' : 'none',
			duration: duration || 1200
		})
	},
	ask:function(str,callback){
		uni.showActionSheet({
			title:str,
			itemList: ['确定'],
			success: function (res) {
				callback && callback();
			},
			fail: function (res) {
				console.log(res.errMsg);
			}
		});
	},
	confirm: async function(title,desc,showCancel=true){ 
		return new Promise((resolve, reject) => {
				uni.showModal({
					title: title,
					showCancel:showCancel,
					content:desc || '',
					cancelColor:'#cccccc',
					confirmColor:'#000000',
					success: function (res) {
						if (res.confirm) {
							resolve(true);
						} else if (res.cancel) {
							reject(false);
						}
					}
				});
			}
		);
	}, 
	//获取当前的地理位置
	getLocation:async function() {
		return new Promise((resolve, reject) => {
			uni.getLocation({
				type: 'gcj02',
				isHighAccuracy: false,
				geocode: false,
				highAccuracyExpireTime: 3500,
				success: (res) => {
					resolve(res);
				},
				fail: (res) => {
					console.log('err,location,',res);
					if (res.errMsg == "getLocation:fail auth deny") {
						uni.showModal({
							content: '检测到您没打开获取信息功能权限，是否去设置打开？',
							confirmText: "确认",
							cancelText: '取消',
							success: (res) => {
								if (res.confirm) {
									uni.openSetting({
										success: (res) => {}
									})
								} else {
									return false;
								}
							}
						})
						return;
					}
					reject();
				}
			})
		})
	},
	saveToPhoto:function(callback){
		uni.authorize({
			/* scope.writePhotosAlbum 类型是保存到相册 */
			scope: 'scope.writePhotosAlbum',
			success() {
				callback && callback();
			},
			complete(res) {
				/* 判断如果没有授权就打开设置选项让用户重新授权 */
				uni.getSetting({
					success(res) {
						if (!res.authSetting['scope.writePhotosAlbum']) {
						   /* 打开设置的方法 */
							businesscard.openInstall(callback);
						}
					}
				});
			}
		});
	},
	openInstall:function(callback) {
		uni.showModal({
			content: '没有授权保存图片到相册,点击确定去允许授权',
			success: function(res) {
				if (res.confirm) {
					/* 打开设置的API*/
					uni.openSetting({
						success(res) {
							console.log(res.authSetting);
						}
					});
				} else if (res.cancel) {
					uni.showModal({
						cancelText: '取消',
						confirmText: '重新授权',
						content: '你点击了取消，将无法进行保存操作',
						success: function(res) {
							if (res.confirm) {
								uni.openSetting({
									success(res) {
										callback && callback();
									}
								});
							} else if (res.cancel) {
								businesscard.toast('没有授权，无法保存')
							}
						}
					});
				}
			}
		});
	},
	alert(str,tip,callback){
		uni.showModal({
			title: str,
			content: tip || '',
			showCancel: false,
			confirmColor: "#4fc789",
			confirmText: "我知道了",
			success(res) {
				if (res.confirm) {
					callback && callback()
				}
			}
		})
	}, 
	modal: function(title, content, showCancel, callback, confirmColor, confirmText,cancelText) {
		uni.showModal({
			title: title || '提示',
			content: content,
			showCancel: showCancel,
			cancelColor: "#555",
			cancelText:cancelText || '取消',
			confirmColor: confirmColor || "#000000",
			confirmText: confirmText || "确定", 
			success(res) {
				if (res.confirm) { 
					return callback && callback(true)
				} else { 
					return callback && callback(false)
				}
			}
		})
	},
	 
	constNum: function() {
		let time = 0;
		// #ifdef APP-PLUS
		time = this.isAndroid() ? 300 : 0;
		// #endif
		return time
	},
	delayed: null,
	showLoading: function(title, mask = true) {
		uni.showLoading({
			mask: mask,
			title: title || '加载中...'
		})
	},
	wxLoginSys:async function(){
		return new Promise((reslove) => {
			// #ifdef H5 || APP-PLUS
				reslove('123123')
				return ;
			// #endif
		    wx.login({
		      success(res) { 
		        reslove(res.code);
		      } 
		    })
		})
	},
	  
	post: async function(url,  postData={}, hideLoading=true,isDelay=false) {
		return businesscard.request(url,'post',postData, isDelay, false, hideLoading);
	},
	get: async function(url,  getData={}, hideLoading=true,isDelay=false) {
		return businesscard.request(url,'get',getData, isDelay, false, hideLoading);
	},
	put: async function(url,  getData={}, hideLoading=true,isDelay=false) {
		return businesscard.request(url,'put',getData, isDelay, false, hideLoading);
	},
	del: async function(url,  getData={}, hideLoading=true,isDelay=false) {
		return businesscard.request(url,'DELETE',getData, isDelay, false, hideLoading);
	},
	getMiniProgramExtConfig(){
		const extConfig = uni.getExtConfigSync ? uni.getExtConfigSync() : {saas_id:0};
		console.log(extConfig)
		return extConfig;
	},
	/**
	 * 请求数据处理
	 * @param string url 请求地址
	 * @param string method 请求方式
	 *  GET or POST
	 * @param {*} postData 请求参数
	 * @param bool isDelay 是否延迟显示loading
	 * @param bool isForm 数据格式
	 *  true: 'application/x-www-form-urlencoded'
	 *  false:'application/json'
	 * @param bool hideLoading 是否隐藏loading
	 *  true: 隐藏
	 *  false:显示
	 */
	request: async function(url, method, postData, isDelay, isForm, hideLoading) {
		//接口请求
		let loadding = false;
		businesscard.delayed && uni.hideLoading();
		clearTimeout(businesscard.delayed);
		businesscard.delayed = null;
		if (!hideLoading) {
			if (isDelay) {
				businesscard.delayed = setTimeout(() => {
					loadding = true
					businesscard.showLoading()
				}, 1000)
			} else {
				loadding = true
				businesscard.showLoading()
			}
		}else{
			businesscard.showLoading()
		}
		isForm = isForm ?isForm:true;
		isForm=false;
		return new Promise((resolve, reject) => {
			uni.request({
				// url: businesscard.interfaceUrl() + url+"?t="+Date.now(),
				url: businesscard.interfaceUrl() + url,
				data: postData,
				header: {
					'Content-Type': isForm ? 'application/x-www-form-urlencoded' : 'application/json', 
					'X-Access-Token': businesscard.getToken()
				},
				timeout:10*1000,
				method: method, //'GET','POST'
				dataType: 'json',
				success: (res) => { 
					clearTimeout(businesscard.delayed)
					businesscard.delayed = null;
					if(res.data.code == 2000){
						businesscard.toast(res.data.msg);
						setTimeout(function(){uni.navigateBack()},1200)
						return false;
					}
					if(res.data.code == 1000){
						businesscard.loginWeChat();
						return false;
					}
					if(res.data.code==1){
						setTimeout(function(){uni.hideLoading()},200)
						resolve(res.data);
						return;
					}
					if(res.data.code == 0){
						businesscard.toast(res.data.msg || '出错了，请稍后再试~');
					}
					reject(res.data)
				},
				fail: (res) => {
					clearTimeout(businesscard.delayed)
					businesscard.delayed = null;
					businesscard.toast("网络不给力，请稍后再试~")
					reject(res)
				}
			})
		})
	},
	/**
	 * 上传文件
	 * @param string url 请求地址
	 * @param string src 文件路径
	 */
	uploadFile: function(url, src, hideLoading=false,formData={}) {
		hideLoading && businesscard.showLoading();
		return new Promise((resolve, reject) => {
			const uploadTask = uni.uploadFile({
				url: businesscard.interfaceUrl() + url,
				filePath: src,
				name: 'file',
				header: { 
					'X-Access-Token': businesscard.getToken()
				},
				formData: formData,
				success: function(res) {
					console.log('upload:',res)
					hideLoading &&  uni.hideLoading()
					let d = JSON.parse(res.data.replace(/\ufeff/g, "") || "{}")
					 
					if (d.code == 1) {
						//返回图片地址
						let fileObj = d.data.fullurl;
						resolve(fileObj)
					} else {
						businesscard.toast(res.msg);
						reject(res.msg);
					}
				},
				fail: function(res) {
					hideLoading &&  uni.hideLoading()
					reject(res)
					businesscard.toast('err:'+res.errMsg);
				}
			})
		})
	},
	yyJsonp: function(url, callback, callbackname) {
		// #ifdef H5
		window[callbackname] = callback;
		let yyScript = document.createElement("script");
		yyScript.src = url;
		yyScript.type = "text/javascript";
		document.head.appendChild(yyScript);
		document.head.removeChild(yyScript);
		// #endif
	},
	setToken(token) {
		return uni.setStorageSync("user_token",token);
	},
	//获取token
	getToken() {
		var token = uni.getStorageSync("userInfo").token;
		return token ? token :'';
	},
	//设置token
	setWxToken(token) {
		return uni.setStorageSync("wx_token",token);
	},
	getWxToken() {
		return uni.getStorageSync("wx_token");
	},
	//判断是否登录
	isLogin: function() {
		return uni.getStorageSync("userInfo").token ? true : false
	},
	 
	//判断登录并跳转
	checkLogin:async function(){
		return new Promise((resolve, reject) => {
			if(businesscard.isLogin()){
				resolve();
				return;
			}
			 
			reject();
		})
	},
	//跳转页面，校验登录状态
	href(url, isVerify) {
		if (isVerify && !businesscard.isLogin()) {
			uni.navigateTo({
				url: '/pages/login/index'
			})
		} else {
			uni.navigateTo({
				url: url
			});
		}
	},
	//版本更新
	//版本升级提示
	upgradeTip(){
		if (!wx.canIUse('getUpdateManager')) {
			wx.showModal({
				title: '提示',
				content: '当前微信版本过低，无法使用该功能，请升级到最新微信版本后重试。'
			})
			return;
		}
		const updateManager = wx.getUpdateManager();
		// 监听向微信后台请求检查更新结果事件
		updateManager.onCheckForUpdate(function (res) {
			//如果hasUpdate为true表示有版本更新
			if (!res.hasUpdate) {
				return;
			}
			//小程序有版本更新事件回调
			updateManager.onUpdateReady(function () {
				wx.showModal({
				  title: '更新提示',
				  content: '新版本已经准备好，是否重启小程序？',
				  showCancel:false,
				  success: function (res) {
					if (res.confirm) {
					  //强制小程序重启并使用新版本
					  updateManager.applyUpdate();
					}
				  }
				})
			});
			//监听小程序更新失败事件
			updateManager.onUpdateFailed(function () {
				wx.showModal({
				  title: '已经有新版本了哟~',
				  content: '新版本已经上线啦~，请关掉微信APP，重新进入',
				  showCancel:false,
				  confirmText:'我知道了'
				})
			});
		})
	},
}

export default businesscard;
