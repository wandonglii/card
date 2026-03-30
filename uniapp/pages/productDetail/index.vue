<template>
	<view>
		<view class=" z-index-999999 w--100 fixed  top-0 w--100" :style="{height:CustomBar+'px'}" :class="scrollTop > 280?'bg-white':''">
			<view class="flex  text-black align-center" :style="{height:CustomBar-StatusBar+'px',marginTop:StatusBar+'px'}"> 
				<view class="round bg-gray margin-left flex opacity-05 align-center justify-center" @click="goBack()" :style="{height:MenuButtonHeight+3+'px',width:MenuButtonHeight+3+'px'}"> 
					<tn-icon icon="left" size="46" class=""></tn-icon>
				</view> 
				 <view class="margin-left text-cut-1 text-lg text-bold" style="max-width: 440rpx;" v-if="scrollTop > 280">
				 	{{detail.title}}
				 </view>
			</view>
		</view>
		<scroll-view scroll-y class="page bg-white" @scroll="scroll">
			
			<view class="relative">
				<swiper class="screen-swiper hidden" :class="detail.images && detail.images.length>1?'square-dot':''"  :indicator-dots="detail.images && detail.images.length>1?true:false" :circular="true" :autoplay="true" interval="5000" duration="500" style="width:750rpx;height:750rpx;transform: translateY(0);">
					<swiper-item v-for="(item,index) in detail.images" :key="index">
						<image :src="item" mode="aspectFill"></image> 
					</swiper-item>
				</swiper> 
			</view> 
			
			<view class="margin-lr bg-white margin-top-lg radius-30 ">
				<view class="text-bold text-xl text-black"> {{detail.title}}</view>
				<view class="flex margin-top-sm align-center justify-between">
					<view class="flex align-center">
						<text class="text-red text-bold text-xxl">￥{{detail.preferential_price}}</text>
						<text class="text-gray margin-left text-through">市场价￥{{detail.market_price}}</text> 
						<text class="text-gray margin-left">已售{{detail.sales}}</text>  
						<text class="text-gray margin-left">{{detail.inventory == 0 ? '已售罄' : '库存'+detail.inventory}}</text> 
					</view>
					<view class="flex align-center justify-end">
						<view class="bg-gray round flex align-center justify-center" style="width: 80rpx;height:80rpx;" @click.stop="showPoster">
							<tn-icon icon="qr-code-circle" size="60" class="text-black"></tn-icon>
						</view>
						<!-- <view class="bg-gray round flex align-center justify-center margin-left " style="width: 80rpx;height:80rpx;">
							<tn-icon icon="send-fill" size="50" class="text-black"></tn-icon>
						</view> -->
					</view>
				</view> 
			</view> 
			
			<view class="text-black border-top-lg padding-lr margin-top padding-tb-lg">
				<view class="flex align-center justify-between  margin-bottom">
					<view class="text-cut-1">
						数量 <text class="text-cut-1 margin-left text-gray">{{detail.max_buy == 0 ?'不限购':'此商品每人限购'+detail.max_buy+'件'}}</text>
					</view>
					<view class="flex align-center solid radius-12"> 
						<view class=" flex align-center justify-center jj" :class="number== 0 || number== 1?'bg-gray':'bg-black'" style="border-radius: 6rpx 0 0 6rpx;" @click="decreaseQuantity(index)">
							<tn-icon icon="reduce" size="30" :class="number== 1?'text-gray':'text-white'"></tn-icon>
						</view>
						<text class="padding-lr text-lg solid-left solid-right flex align-center justify-center text-black jj-num">{{number}}</text>
						<view class="flex align-center justify-center jj" :class="detail.max_buy == number && number != 0?'bg-gray':'bg-black'" style="border-radius: 0  6rpx 6rpx 0 ;"  @click="increaseQuantity(index)">
							<tn-icon icon="add" size="30" class="" :class="detail.max_buy == number?'text-gray':'text-white'"></tn-icon>
						</view> 
					</view>
				</view>
				<view class="flex justify-between">
					<view class="text-cut-1">
						运费 <text class="text-cut-1 margin-left">{{detail.express_price > 0?"￥"+detail.express_price:'免运费'}}</text>
					</view> 
				</view> 
				<view class="flex justify-between margin-top" @click="goAddress">
					<view class="text-cut-1">
						送至 <text class="text-cut-1 margin-left" :class="selectedAddress?'text-black':'text-gray'">{{selectedAddress?selectedAddress:'请选择收货地址'}}</text>
					</view>
					<tn-icon icon="right" size="30" class="text-gray"></tn-icon>
				</view> 
				<view class="flex text-gray margin-top align-center justify-between"> 
					<view class="">
						<tn-icon icon="safe" size="30" class="margin-right-xs"></tn-icon>
						官方质量保证
					</view>
					<view class="">
						<tn-icon icon="time" size="30" class="margin-right-xs"></tn-icon>
						7天无理由退货
					</view>
					<view class="">
						<tn-icon icon="logistics" size="30" class="margin-right-xs"></tn-icon>
						极速发货
					</view>
				</view>
			</view>
			
			<template v-if="comment"> 
			<view class="flex  padding-lr border-top-lg padding-top justify-between"  @click="goComment">
				<text class=" text-lg text-bold relative" :class="tabIndex == 1?'text-black tabCur':'text-gray'">评价({{comment_total}})</text>
				<tn-icon icon="right" size="30" class="text-gray"></tn-icon>
			</view>
			<view class="flex margin-lr column"> 
				<view class="flex justify-between margin-top">
					<view class="cu-avatar xl radius-12 margin-right self-start" :style="{backgroundImage:'url('+comment.avatar+')'}" style="min-width:128rpx"></view>
					<view class="flex flex-1 justify-between align-center">
						<view class="h--100 flex column justify-between w--100">
							<view class="text-sm self-start text-black text-cut-2">
								<rich-text :nodes="comment.content"></rich-text>
							</view>
							<view class="flex align-center text-sm margin-top-sm justify-between">
								<text class="text-gray">{{comment.createtime}}</text>
								<view class="flex align-center">
									<view class="margin-right-sm">
										{{comment.nickname}}
									</view>
									<view class="cu-avatar sm bg-white round" :style="{backgroundImage:'url('+comment.avatar+')'}" >
										<tn-icon v-if="!comment.avatar" class="text-gray" icon="my" size="80"></tn-icon>
									</view>
								</view>
							</view>
						</view> 
					</view>
				</view>  
			</view>
			</template>
			 
			<view class="flex margin-top border-top-lg padding-top-lg">
				<view class="flex align-center justify-center opacity-04 flex-1 text-black"> 
					<tn-icon icon="circle-fill" size="10" class="opacity-04 flex align-center"></tn-icon>
					<tn-icon icon="circle-fill" size="16" class="opacity-06 flex align-center margin-lr-sm"></tn-icon>
					<tn-icon icon="circle-fill" size="25" class="opacity-06 flex align-center"></tn-icon>
					<text class="margin-lr text-lg ">商品详情</text>
					<tn-icon icon="circle-fill" size="25" class="opacity-06 flex align-center"></tn-icon>
					<tn-icon icon="circle-fill" size="16" class="opacity-06 flex align-center margin-lr-sm"></tn-icon>
					<tn-icon icon="circle-fill" size="10" class="opacity-04 flex align-center"></tn-icon>
				</view> 
			</view>
		 
			<view class="padding-lr padding-top"> 
				<rich-text :nodes="detail.content" class="text-justify" style="line-height:26px;"></rich-text> 
			</view>
			
			<template v-if='detail.buy_protocol'> 
			<view class="flex margin-top border-top-lg padding-top-lg">
				<view class="flex align-center justify-center opacity-04 flex-1 text-black"> 
					<tn-icon icon="circle-fill" size="10" class="opacity-04 flex align-center"></tn-icon>
					<tn-icon icon="circle-fill" size="16" class="opacity-06 flex align-center margin-lr-sm"></tn-icon>
					<tn-icon icon="circle-fill" size="25" class="opacity-06 flex align-center"></tn-icon>
					<text class="margin-lr text-lg ">购买须知</text>
					<tn-icon icon="circle-fill" size="25" class="opacity-06 flex align-center"></tn-icon>
					<tn-icon icon="circle-fill" size="16" class="opacity-06 flex align-center margin-lr-sm"></tn-icon>
					<tn-icon icon="circle-fill" size="10" class="opacity-04 flex align-center"></tn-icon>
				</view> 
			</view>
			<view class="padding-lr padding-top"> 
				<rich-text :nodes="detail.buy_protocol" class="text-justify" style="line-height:26px;"></rich-text> 
			</view>
			</template>
			
			<view class="margin-top radius-30 margin-lr hidden" v-if="config.ad && config.ad.ad_product_footer">
			    <ad :unit-id="config.ad.ad_product_footer" ad-type="video" ad-theme="white" bindload="adLoad" binderror="adError" bindclose="adClose"></ad>
			</view>
			
			<view class="flex footbar bottomBox bg-white justify-center">
				<view class="cu-bar tabbar bg-white padding-bottom-sm foot">
					<view class="margin-left shadow-gray relative align-center flex bg-black round hidden h--100 justify-center bottomBox IconBox" @click="goIndex">
						<tn-icon icon="home-fill" size="50"></tn-icon>
					</view>
					<view class="margin-lr-sm shadow-gray relative align-center flex bg-black round hidden h--100 justify-center bottomBox IconBox">
						<tn-icon icon="service-fill" size="50"></tn-icon>
						<button open-type="contact" type="default" class="opacity-0 absolute w--100 h--100"></button>
					</view>
					<view class="margin-right justify-center relative align-center flex round hidden h--100 flex-1  padding-lr-sm bottomBox" :class="detail.inventory == 0?'bg-gray text-gray':'bg-black shadow-gray'" @click="goOrderDetail"> 
						<tn-icon icon="basket-fill" size="50"></tn-icon>
						<text class="text-lg text-bold" v-if="total_price>0">￥{{total_price}}</text>
						<text class="text-lg text-bold margin-left">立即购买</text>
					</view> 
				</view> 
			</view>
			
			<view class="bottonBlock-lg"></view>
		</scroll-view>
		
		
		<!-- <view class="cu-modal bottom-modal" :class="modalName=='bottomModal'?'show':''" @click="modalName = ''">
			<view class="cu-dialog bg-white radius-t-l-40 radius-t-r-40 " @click.stop="">
				<view class="cu-bar bg-white text-lg">
					<view class="flex flex-1 align-start opacity-05 text-gray justify-center" style="margin-top:-40rpx" @click="modalName = ''">
						<tn-icon icon="title" size="130" style="transform:rotate(90deg);"></tn-icon>
					</view>
					 
				</view>
				<view class="padding-lr" v-if="detail.specs && detail.specs.length>0">
					<view class="flex align-center text-bold text-black"> 
						<text class="margin-left-xs text-lg ">选择规格</text>
					</view>
					<view class="flex align-center flex-wrap">
						<text class="padding-lr-sm margin-top radius margin-right padding-tb-xs" :class="item.checked?'bg-black':'bg-gray'" v-for="(item,index) in detail.specs" :key='index' @click="selectSpecs(item.id,index)">{{item.name}}</text>
					</view>
				</view>
				<view class="padding-bottom-xl border-top-lg flex align-center justify-between margin-lr  padding-top-lg margin-top-lg">
					<view class="flex align-center text-bold text-black"> 
						<text class="margin-left-xs text-lg ">购买数量</text>
					</view>
					<view class="flex align-center solid text-xl radius-12">
						<text class=" flex align-center justify-center jj" :class="number== 1?'bg-gray':'bg-black'" style="border-radius: 12rpx 0 0 12rpx;" @click="decreaseQuantity(index)">-</text>
						<text class="padding-lr solid-left solid-right flex align-center justify-center text-black jj-num">{{number}}</text>
						<text class="bg-black flex align-center justify-center jj"  style="border-radius: 0  12rpx 12rpx 0 ;"  @click="increaseQuantity(index)">+</text>
					</view>
				</view>
				
				<view class="margin margin-top-xl justify-center shadow-gray relative align-center flex bg-black round hidden h--100 flex-1  padding-lr bottomBox" @click="ok"> 
					<text class="text-lg text-bold margin-left-sm">确定</text>
				</view> 
			</view>
		</view> -->
 
		<l-painter ref="painter" custom-style="position: fixed; left: 200%"/>
	</view>
</template>

<script>
	
	export default { 
		data() {
			return {
				StatusBar: this.StatusBar,
				CustomBar: this.CustomBar, 
				MenuButtonWidth:this.MenuButtonWidth,
				MenuButtonHeight:this.MenuButtonHeight,
				bgColor:'#ffffff',
				scrollTop:0,
				tabIndex:1,
				prevPage:'',//是否有上一页
				source:'',
				userInfo:'',
				modalName:'',
				detail:'',
				total_price:0,
				selectedAddress:'',
				address_id:'',
				product_id:'',
				comment:'',
				comment_total:'',
				// specs_id:'',
				number:1, 
				// specs_name:'', 
				poster:{},
				config:'',
			};
		},
		methods: {
			async getConfig(){
				let res = await this.zxj.get('comm/config'); 
				this.config = res.data 
			},
			goComment(){
				this.zxj.href('/pages/comment/index?product_id='+this.detail.id);
			},
			async getComment(){
				var  params= {
					pageNo:1,
					pageSize:1, 
					product_id:this.detail.id,
					isrecommend:1
				}
				let res = await this.zxj.get('product/getComment',params); 
				if(res.data.list.length>0){
					this.comment = res.data.list[0]; 
					this.comment_total = res.data.total; 
				}     
			},
			tabChange(index){
				this.tabIndex = index;
			},
			async showPoster(){
				var params = {
					product_id:this.product_id,
					path:'pages/productDetail/index'
				}
				var res = await this.zxj.get('product/getShareCode',params);
				var minicode = res.data.code;
				
				var poster = {
					css: {
						// 根节点若无尺寸，自动获取父级节点
						width: '690rpx',
						background: "#ffffff", 
						paddingBottom:'50rpx'
					},
					views: [
						{
							css: {   
								width: "690rpx", 
								height:'690rpx',
								backgroundImage:'url('+this.detail.images[0] +')',
								backgroundSize:'cover'
							},
							type: "view", 
						},
						{
							css: {   
								width: "610rpx",
								marginTop:'30rpx',
								marginLeft:'40rpx',
								marginRight:'40rpx',
								fontWeight:'bold',
								fontSize:'36rpx'
							},
							type: "text", 
							text:this.detail.title
						}, 
						{
							css: {   
								width: "690rpx",
								marginTop:'30rpx',
								marginLeft:'40rpx',
								marginRight:'40rpx',
								fontSize:'40rpx'
							},
							type: "views", 
							views:[ 
								{
									css: {     
										marginRight:'30rpx',
										fontWeight:'bold',
										fontSize:'50rpx',
										fontWeight:'bold',
										color:'red',
										display:'inline-block'
									},
									type: "text", 
									text:'￥'+this.detail.preferential_price
								},
								{
									css: {     
										marginRight:'30rpx', 
										fontSize:'30rpx',
										marginTop:'20rpx',
										color:'#aaaaaa',
										display:'inline-block'
									},
									type: "text", 
									text:'已售'+this.detail.sales
								},
								
								{
									css: {     
										width: '180rpx',
										height: '180rpx',
										marginTop: "-100rpx",
										marginLeft: "435rpx", 
									},
									type: "image", 
									src:minicode
								},
								
								{
									css: {     
										width: '100%', 
										fontSize:'30rpx',
										marginTop:'10rpx',
										color:'#aaaaaa',
										marginTop: "-60rpx",
									},
									type: "text", 
									text:'长按识别小程序码购买'
								},
							]
						},
					],
				}
				
				this.poster = poster;
				
				
				var that = this;
				// 渲染
				that.$refs.painter.render(poster);
				// 生成图片
				that.$refs.painter.canvasToTempFilePathSync({
				  fileType: "jpg",
				  // 如果返回的是base64是无法使用 saveImageToPhotosAlbum，需要设置 pathType为url
				  pathType: 'url',
				  quality: 1,
				  success: (res) => { 
					var checkSaveToPhotoAuth = that.zxj.saveToPhoto(); 
					wx.showShareImageMenu({
					  path: res.tempFilePath
					})
				  },
				});
				
				that.showPosterPop = true;
			},
			goIndex(){
				if(this.userInfo && this.userInfo.type == 1 && this.userInfo.card_id){
					var PageCur = 'card';
				}else{
					var PageCur = 'website';
				}
				this.zxj.href('/pages/index/index?PageCur='+PageCur);
			},
			async getProductList(){
				var  params= {
					product_id: this.product_id
				}
				if(this.channel_id){
					params.channel_id = this.channel_id;
				}
				let res = await this.zxj.get('product/getProductList',params); 
				if(res.data.length == 0){
					this.zxj.toast('产品不存在或已下架');
					return;
				} 
				// res.data[0].specs.forEach(function(item,index){
				// 	item.checked = false
				// })
				this.detail = res.data[0]; 
			},
			increaseQuantity() {
				if(this.detail.inventory == 0){
					this.zxj.toast('抱歉，当前商品已售罄');
					return;
				}
				if(this.number+1 > this.detail.max_buy && this.detail.max_buy != 0){
					this.zxj.toast('此商品每人限购'+this.detail.max_buy+'件');
					return;
			  }
				this.number++; 
				this.total_price = Number(this.detail.preferential_price * this.number)+Number(this.detail.express_price); 
			},
			decreaseQuantity() {
				if(this.detail.inventory == 0){
					this.zxj.toast('抱歉，当前商品已售罄');
					return;
				}
				if(this.number-1 == 0){
					this.zxj.toast('此商品至少订购1件');
					return;
				}
				if(this.number > 1) {
					this.number--;
				} 
				this.total_price = Number(this.detail.preferential_price * this.number)+Number(this.detail.express_price);
			},
			// selectSpecs(id,index){
			// 	var that = this; 
			// 	that.detail.specs.forEach(function(item,index){
			// 		if(item.id == id){
			// 			item.checked = !item.checked;
			// 			that.specs_id = item.checked ? item.id : '';
			// 			that.specs_name = item.checked ? item.name :'';
			// 			if(!item.checked){
			// 				that.number = 1;
			// 			} 
			// 		}else{
			// 			item.checked = false; 
			// 		}
			// 	}) 
			// },
			// ok(){ 
				// if(!this.specs_id && this.detail.specs.length>0){
				// 	this.zxj.toast('请选择规格');
				// 	return;
				// }
				// if(this.detail.specs && this.detail.specs.length>0){
				// 	this.total_price = this.detail.preferential_price * this.number;
				// } 
				// this.modalName = ''; 
			// },
			// showPop(){
			// 	this.modalName = 'bottomModal';
			// },
			goBack(){
				if(this.prevPage){
					uni.navigateBack()
				}else{
					this.goIndex()
				} 
			},
			scroll(e){ 
				this.scrollTop = e.detail.scrollTop
			}, 
			goOrderDetail(){
				if(this.detail.inventory == 0){
					this.zxj.toast('抱歉，当前商品已售罄');
					return;
				}
				// if(!this.specs_id && this.detail.specs.length>0){
				// 	this.zxj.toast('请选择规格');
				// 	return;
				// }
				if(this.number == 0){
					this.zxj.toast('订购数量至少为1件');
					return;
				}
				if(!this.address_id){  
					this.zxj.toast('请选择收货地址');
					return;
				}
				
				var sub = { 
					total_price:this.total_price,
					address_id:this.address_id, 
					product_id:this.product_id,
					express_price:this.detail.express_price,
					number:this.number,  
					preferential_price:this.detail.preferential_price,
					cover_image:this.detail.images[0],
					title:this.detail.title
				};
				// if(!this.detail.specs || this.detail.specs.length == 0){
				// 	sub.total_price = this.detail.preferential_price;
				// }
				uni.setStorageSync('orderInfo',sub)
				this.zxj.href('/pages/orderDetail/index?source=productDetail'); 
			}, 
			goAddress(){  
				if(this.detail.inventory == 0){
					this.zxj.toast('抱歉，当前商品已售罄');
					return;
				}
				this.zxj.href('/pages/address/index?source=productDetail'); 
			}, 
		}, 
		 onLoad(e) {
			var userInfo = uni.getStorageSync('userInfo');
			if(userInfo){
				this.userInfo = userInfo;
			}
			wx.showShareMenu({
				withShareTicket:true,
				menus:["shareAppMessage","shareTimeline"]
			})
			
		 	if(e && e.product_id){
				this.product_id = e.product_id;
			}
			if(e && e.source){
				this.source = e.source
			}
			this.getConfig();  
		 },
		async onShow() {
			var that = this;
			
			let pages = getCurrentPages(); // 获取当前页面栈的实例
			let currPage = pages[pages.length - 1]; //当前页面
			let prevPage = pages[pages.length - 2]; //上一个页面
			if (prevPage) {
				that.prevPage = true
			}
			
			if(that.source == 'mall' ||that.source == 'website'){
				uni.removeStorageSync('orderInfo')
			}
			await that.getProductList(); 
			await that.getComment();
			var address = uni.getStorageSync('selectedAddress'); 
			if(address){
				that.address_id = address.id;
				that.selectedAddress = address.province+address.city+address.area+address.address;
			}
 
			this.total_price = Number(this.detail.preferential_price * this.number)+Number(this.detail.express_price); 
 
			// var orderInfo = uni.getStorageSync('orderInfo');  
			// if(orderInfo){
			// 	that.specs_id = orderInfo.specs_id;
			// 	that.detail.specs.forEach(function(item,index){
			// 		if(item.id == that.specs_id){
			// 			item.checked = !item.checked;
			// 			that.specs_id = item.checked ? item.id : '';
			// 			that.specs_name = item.checked ? item.name :'';
			// 			if(!item.checked){
			// 				that.number = 1;
			// 			} 
			// 		}else{
			// 			item.checked = false; 
			// 		}
			// 	}) 
			// }
		}, 
		
		onShareAppMessage(res) {  
			return { 
				path: '/pages/productDetail/index?product_id='+this.detail.id,
				title: this.detail.title,
				imageUrl: this.detail.images[0],
			} 
		},
		//分享到朋友圈
		onShareTimeline(res) {   
			return { 
				path: '/pages/productDetail/index',
				title: this.detail.title,
				imageUrl: this.detail.images[0],
				query:'product_id='+this.detail.id
			} 
		},
	}
</script>

<style scoped> 
	
	.page { 
		height: 100vh; 
	} 
	.IconBox{
		height:126rpx;
		width:126rpx; 
	}
	.cu-bar.tabbar {
	    padding: 0;
	    height: calc(146rpx + env(safe-area-inset-bottom) / 2);
	    padding-bottom: calc(env(safe-area-inset-bottom) / 2);
	}
	.jbBox_1{
	  background: linear-gradient(to bottom, transparent, #f9f9f9);
	  width:  100%;
	  height:130rpx;
	  position: absolute;
	  right: 0;
	  z-index: 9999;
	  bottom: 0;
	}
	 .shareBox{
	 	width:90rpx;
	 	min-width:90rpx;
	 	height:90rpx
	 }
	 .cu-modal{
		 z-index: 9999;
	 }
	 .cu-bar .action:first-child {
	     margin-left: 0; 
	 }
	 .cu-modal .cu-dialog>.cu-bar:first-child .action {
	     min-width: 140rpx; 
		 font-size: 32rpx;
	 }
	 .jj{
		 width:50rpx;
		 min-width:50rpx;
		 height:50rpx
	 }
	 .jj-num{
		 height:50rpx
	 }
	/* .tabCur::after{
		display: block;
		content:'';
		position: absolute;
		bottom:-20rpx;
		width: 100%;
		height:4rpx;
		background-color: #000000;
		
	} */
</style>