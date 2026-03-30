<template>
	<view> 
		<scroll-view scroll-y class="page fixed bg-white"> 
			<view class="editCardBox w--100" :style="{height:CustomBar+'px',paddingTop:StatusBar+'px'}">
				<view class="flex text-black align-center" :style="{height:CustomBar-StatusBar+'px'}"> 
					<view class="round bg-gray margin-left flex align-center justify-center" @click="source == 'card'?goCard_edit():source == 'website'?goBack():''" :style="{height:MenuButtonHeight+3+'px',width:MenuButtonHeight+3+'px'}" v-if="(userInfo.type != 2 && source == 'card') || source == 'website'">
						<tn-icon icon="write-feather-fill" size="40" class="opacity-05" v-if="source == 'card'"></tn-icon>
						<tn-icon icon="left" size="46" class="opacity-05" v-if="source == 'website'"></tn-icon>
					</view> 
				</view>
			</view>
			<view class="padding-bottom-lg radius-30 margin-top-sm bg-white">
				<view class="hidden margin-lr">
					<swiper class="screen-swiper radius-20 radius-t-l-100 radius-b-r-100 hidden" :class=" cardInfo.images&&cardInfo.images.length>1?'square-dot':''"  :circular="true" :autoplay="false" interval="5000" duration="500" style="width:690rpx;height:690rpx;transform: translateY(0);">
						<swiper-item v-if='cardInfo.video' class="flex align-center justify-center relative" @click="played">
							<image :src="cardInfo.video_image" mode="aspectFill"></image>
							
							<tn-icon icon="play-fill" size="160" class="opacity-08 text-white z-index-9 absolute"></tn-icon>
						</swiper-item>
						<swiper-item v-for="(item,index) in cardInfo.images" :key="index">
							<image :src="item" mode="aspectFill"></image> 
						</swiper-item>
					</swiper>
				</view>
	 
				<view class="flex margin-top-lg  margin-lr align-center justify-between padding-left-xs">
					<view class="flex column">
						<view class="">
							<text class="text-xxl nameBox text-bold text-black text-cut-1">{{cardInfo.name || ''}}</text>
						</view>
						<view class="margin-top-xl align-center margin-top-sm"> 
							<text class=" text-gray text-cut-1 text-df margin-right-sm" v-if="cardInfo.enterprise_industry">{{cardInfo.enterprise_industry}}</text>
							<text class=" text-gray  text-df opacity-03" v-if="cardInfo.enterprise_industry && cardInfo.position">|</text>
							<text class=" text-gray text-df " :class="cardInfo.enterprise_industry && cardInfo.position?'margin-left-sm':''">{{cardInfo.position}}</text>
						</view>
					</view>
					<view class="bg-black self-start shadow margin-left-xl round shareBox flex  align-center justify-center padding-lr-xs">
						<view class="flex column align-center flex-1">
							<tn-icon icon="eye-fill" size="50" style="margin-top:-6rpx"></tn-icon>
							<text class="text-xs opacity-06">{{cardInfo.views}}</text>
						</view>
						<view class="flex column solid-left line-white align-center flex-1" @click="likes">
							<tn-icon icon="praise-simple-fill" size="50" style="margin-top:-6rpx"></tn-icon>
							<text class="text-xs opacity-06">{{cardInfo.likes}}</text>
						</view>
					</view>
					<!-- <view class="bg-black column shadow-gray margin-left-sm round shareBox flex  align-center justify-center">
						<tn-icon icon="send-fill" size="40" style="margin-top:-6rpx"></tn-icon>
						<text class="text-xs opacity-06">2423</text> 
					</view> -->
				</view>
		  
				<view class="flex column  margin-lr text-black margin-top padding-left-xs">
					<view class="flex align-center margin-top-sm" v-if="cardInfo.enterprise_name" @click="copyTextToClipboard(cardInfo.enterprise_name,'企业名称复制成功 ~',13)">
						<tn-icon icon="right" class="text-gray self-start" top='4rpx' size="30"></tn-icon>
						<view class="flex align-center">
							<text class="margin-left-sm text-gray text-cut-1 text-df w-80 self-start">企业</text>
							<text class="text-cut-1 text-df">{{cardInfo.enterprise_name}}</text>
						</view>
					</view> 
					<view class="flex align-center margin-top-sm" v-if="cardInfo.phone" @click="copyTextToClipboard(cardInfo.phone,'手机号复制成功 ~',14)">  
						<tn-icon icon="right" class="text-gray self-start" top='4rpx' size="30"></tn-icon>
						<view class="flex align-center">
							<text class="margin-left-sm  text-gray text-cut-1 text-df w-80 self-start">手机</text>
							<view class="flex column">
								<text class="text-cut-1 text-df">{{cardInfo.phone}}</text>
							</view>
						</view>
					</view> 
					<view class="flex align-center margin-top-sm" v-if="cardInfo.enterprise_phone" @click="copyTextToClipboard(cardInfo.enterprise_phone,'座机号复制成功 ~',15)">  
						<tn-icon icon="right" class="text-gray self-start" top='4rpx' size="30"></tn-icon>
						<view class="flex align-center">
							<text class="margin-left-sm  text-gray text-cut-1 text-df w-80 self-start">座机</text>
							<view class="flex column">
								<text class="text-cut-1 text-df">{{cardInfo.enterprise_phone}}</text>
							</view>
						</view>
					</view>  
					<view class="flex align-center margin-top-sm" v-if="cardInfo.wechat" @click="copyTextToClipboard(cardInfo.wechat,'微信号复制成功，去微信添加好友吧~',6)">  
						<tn-icon icon="right" class="text-gray self-start" top='4rpx' size="30"></tn-icon>
						<view class="flex align-center">
							<text class="margin-left-sm  text-gray text-cut-1 text-df w-80 self-start">微信</text>
							
							<view class="flex column">
								<text class="text-cut-1 text-df">{{cardInfo.wechat}}</text>
							</view>
						</view>
					</view>  
					<view class="flex align-center margin-top-sm" v-if="cardInfo.email"   @click="copyTextToClipboard(cardInfo.email,'邮箱复制成功 ~',8)">  
						<tn-icon icon="right" class="text-gray self-start" top='4rpx' size="30"></tn-icon>
						<view class="flex align-center">
							<text class="margin-left-sm  text-gray text-cut-1 text-df w-80 self-start">邮箱</text>
							<text class="text-cut-1 text-df">{{cardInfo.email}}</text>
						</view>
					</view> 
					<view class="flex align-center margin-top-sm" v-if="cardInfo.enterprise_address"   @click="copyTextToClipboard(cardInfo.enterprise_address,'企业地址复制成功 ~',16)">  
						<tn-icon icon="right" class="text-gray self-start" top='4rpx' size="30"></tn-icon>
						<view class="flex align-center">
							<text class="margin-left-sm  text-gray text-cut-1 text-df w-80 self-start">地址</text>
							<text class="text-cut-2 text-df">{{cardInfo.enterprise_address}}</text>
						</view>
					</view> 
					<view class="flex align-center margin-top-sm" v-if="cardInfo.enterprise_h5" @click="copyTextToClipboard(cardInfo.enterprise_h5,'官网链接复制成功 ~',17)">
						<tn-icon icon="right" class="text-gray self-start" top='4rpx' size="30"></tn-icon>
						<view class="flex align-center">
							<text class="margin-left-sm  text-gray text-cut-1 text-df w-80 self-start">官网</text>
							<view class="flex column">
								<text class="text-cut-1 text-df">{{cardInfo.enterprise_h5}}</text>
							</view>
						</view>
					</view>
				</view>
		  
		  
		  <view class="grid-3 row-gap-20  margin-lr column-gap-20 align-center justify-between margin-top-xl">
		  	<view class="flex justify-center column align-center radius-30 bg-gray padding-tb-xl" @click.stop="showPhone">
		  		<tn-icon icon="phone-fill" size="60"></tn-icon>  
		  		<view class="margin-top-xs text-lg text-bold">打电话</view>
		  	</view> 
		  	<view class="flex justify-center column align-center radius-30 bg-gray padding-tb-xl" @click.stop="clickWechat">
		  		<tn-icon icon="wechat-fill" size="60"></tn-icon>  
		  		<view class="margin-top-xs text-lg text-bold">加微信</view>
		  	</view> 
		  	<view class="flex justify-center column align-center radius-30 bg-gray padding-tb-xl" @click.stop="goVisit">
		  		<tn-icon icon="map-fill" size="60"></tn-icon>  
		  		<view class="margin-top-xs text-lg text-bold">去拜访</view>
		  	</view> 
		  	<view class="flex justify-center column align-center radius-30 bg-gray padding-tb-xl" @click.stop="savePhone">
		  		<tn-icon icon="address-fill" size="60"></tn-icon>  
		  		<view class="margin-top-xs text-lg text-bold">存电话</view>
		  	</view> 
		  	<view class="flex justify-center column align-center radius-30 bg-gray padding-tb-xl" @click.stop="showPoster">
		  		<tn-icon icon="qr-code-circle" size="60"></tn-icon>  
		  		<view class="margin-top-xs text-lg text-bold">名片码</view>
		  	</view> 
		  	<view class="flex justify-center column align-center relative radius-30 bg-gray padding-tb-xl">
		  		<tn-icon icon="send-fill" size="60"></tn-icon>  
		  		<view class="margin-top-xs text-lg text-bold">分享</view>
				<button type="" open-type='share' class="absolute bg-blue w--100 h--100 opacity-0"></button>
		  	</view> 
		  </view>
		  
				 
			</view>
			
			
			<view class="margin-top radius-30 margin-lr hidden" v-if="config.ad && config.ad.ad_card_footer">
			    <ad :unit-id="config.ad.ad_card_footer" ad-type="video" ad-theme="white" bindload="adLoad" binderror="adError" bindclose="adClose"></ad>
			</view> 
			
			
			<view class="bottonBlock-lg"></view>
		</scroll-view>
		
		<!-- 微信弹窗 -->
		<view class="cu-modal" :class="showWechatPop?'show':''" @click="showWechatPop = false">
			<view class="cu-dialog bg-white" @click.stop="">
				<view class="padding-tb-sm">
					<view class="padding padding-lr-xl" v-if="cardInfo.wechat_image">
						<image :src="cardInfo.wechat_image" @longpress="handleLongPress" :show-menu-by-longpress="true" mode="widthFix" class="w--60">
						</image>
					</view>
					<view class="bg-gray round text-black text-xl text-bold margin-lr-xl margin-top padding-tb" @click="copyTextToClipboard(cardInfo.wechat,'微信号复制成功，去微信添加好友吧~',6)" v-if="cardInfo.wechat">
						{{cardInfo.wechat}}
						<tn-icon icon="copy-fill" size="40" top='2rpx' class="margin-left-sm text-black"></tn-icon> 
					</view>
					<view class="text-gray text-sm padding-tb">
						长按复制微信号/长按二维码识别加好友
					</view>
				</view>
				<view class="absolute bottom-0 w--100" style="height:50px;line-height:50px;margin-bottom:-50px;color:#ffffff;" @click="showWechatPop = false">
					<tn-icon icon="close-fill" size="70"></tn-icon>
				</view>
			</view>
		</view>
		
		<!-- 视频弹窗 -->
		<view class="cu-modal" :class="showVideoPop?'show':'leftBig'" @click="showVideoPop = false">
			<view class="cu-dialog bg-black w--100 h--100" style="border-radius: 0;width:100%" @click.stop="">
				<view class="w--100 h--100 flex align-center"> 
					<view class="editCardBox absolute top-0 w--100 z-index-999" :style="{height:CustomBar+'px',paddingTop:StatusBar+'px'}">
						<view class="flex text-black align-center" :style="{height:CustomBar-StatusBar+'px'}"> 
							<view class="round editBox margin-left flex align-center justify-center" @click="showVideoPop = false" :style="{height:MenuButtonHeight+3+'px',width:MenuButtonHeight+3+'px'}">
								<tn-icon icon="close" size="40" class=""></tn-icon> 
							</view> 
						</view>
					</view>
					<video :src="cardInfo.video" id='video'  :show-center-play-btn="true" :show-play-btn="true" :controls="true" class="w--100 h--100"></video>
				</view>  
			</view>
		</view> 
		
		<!-- 电话弹窗 -->
		<view class="cu-modal bottom-modal" :class="showPhonePop?'show':''" @click="showPhonePop = ''">
			<view class="cu-dialog bg-white  radius-t-l-40 radius-t-r-40 hidden" @click.stop="">
				<view class="cu-bar bg-white text-lg  radius-t-l-40 radius-t-r-40 hidden">
					<view class="flex flex-1 align-start opacity-05 text-gray justify-center" style="margin-top:-40rpx" @click="showPhonePop = ''">
						<tn-icon icon="title" size="130" style="transform:rotate(90deg);"></tn-icon>
					</view> 
				</view>
				<view class="padding-lr">
					<view class="flex align-center text-bold text-black"> 
						<text class="margin-left-xs text-lg ">选择电话</text>
					</view>
					<view class="flex column flex-1 padding-bottom-xl">  
						<view class="bg-gray padding-lr text-lg margin-top radius-20 padding-tb flex justify-between" @click="callMe(cardInfo.phone)">
							<view class="flex align-center">
								<text>手机 </text>
								<text class="margin-left text-bold">{{cardInfo.phone}}</text>
							</view>
							<tn-icon icon="tel-circle-fill" size="60"></tn-icon>
						</view>
						<view class="bg-gray padding-lr text-lg margin-top margin-bottom-xl radius-20 padding-tb flex justify-between" @click="callMe(cardInfo.enterprise_phone)">
							<view class="flex align-center">
								<text>座机 </text>
								<text class="margin-left text-bold">{{cardInfo.enterprise_phone}}</text>
							</view>
							<tn-icon icon="tel-circle-fill" size="60"></tn-icon>
						</view> 
					</view>
				</view>
			</view>
		</view>
		
		<l-painter ref="painter" custom-style="position: fixed; left: 200%"/>
		
	</view>
</template>

<script>
	
	export default { 
		props:{
			source:'',
			share_card_id:'',
			config:''
		},
		data() {
			return {
				StatusBar: this.StatusBar,
				CustomBar: this.CustomBar, 
				MenuButtonWidth:this.MenuButtonWidth,
				MenuButtonHeight:this.MenuButtonHeight,
				bgColor:'#ffffff', 
				userInfo:'', 
				cardInfo:'',
				showWechatPop:false,
				showVideoPop:false,
				showPhonePop:false,
				showPosterPop:false,
				card_phone:'',
				poster:{},
				videoContext:null
			};
		},
		methods: {
			handleLongPress(){
				this.zxj.statistics({card_id:this.cardInfo.id,to_user_id:this.cardInfo.user_id,type:7});
			},
			played() {
				this.showVideoPop = true;
				this.videoContext.play()
				this.zxj.statistics({card_id:this.cardInfo.id,to_user_id:this.cardInfo.user_id,type:2});
			},
			showPhone(){
				this.showPhonePop = true
			}, 
			async showPoster(){
				this.zxj.statistics({card_id:this.cardInfo.id,to_user_id:this.cardInfo.user_id,type:10});
				var params = {
					card_id:this.cardInfo.id,
					path:'pages/index/index'
				}
				var res = await this.zxj.get('card/getShareCode',params);
				var minicode = res.data.code;
				
				var poster = {
					css: {
						// 根节点若无尺寸，自动获取父级节点
						width: '690rpx',
						background: "#ffffff", 
						paddingBottom:'70rpx'
					},
					views: [
						{
							css: {
								width: "690rpx", 
								height:'690rpx',
								backgroundImage:'url('+this.cardInfo.images[0] +')',
								backgroundSize:'cover'
							},
							type: "view", 
						},
						{
							type: 'view', 
							css: {
								width: '430rpx',
								display:'inline-block'
							},
							views:[
								
								{
									css: {    
										marginLeft: "30rpx",
										marginRight: "30rpx",
										marginTop: "30rpx",
									},
									type: "view",
									views: [
										
										{
											type: 'text',
											text: this.cardInfo.name,
											css: {
												// 设置居中对齐
												fontWeight: 'bold',
												fontSize:'40rpx', 
												with:'100%'
											}
										},
									],
								}, 
								{
									css: {   
										display: "inline-block",
										marginLeft: "30rpx",
										marginRight: "30rpx",
										marginTop: "15rpx",
										fontSize:'30rpx', 
										color:'#aaaaaa'
									},
									type: "view",
									views: [ 
										{
											type: 'text',
											text: this.cardInfo.position,
											css: { 
											}
										},
									],
								},
							]
						}, 
						{
							type: 'view',
							css: { 
							},
							views:[
								{
									type: 'view',
									css: {
										width: '200rpx',
										height: '200rpx',
										marginTop: "-130rpx",
										marginLeft: "30rpx",
										marginRight: "30rpx",
									},
									views: [
										{
											type: 'view', 
											css: {
												width: '250rpx',
												height: '250rpx',
												marginTop: "-125rpx",
												marginLeft: "380rpx", 
												backgroundColor:'#ffffff',
												borderRadius:'120rpx',
												'box-shadow':'20rpx 20rpx 20rpx rgba(26, 26, 26, 0.2)'
											}
										},
										{
											type: 'image',
											src: minicode,
											css: {
												width: '180rpx',
												height: '180rpx',
												marginTop: "-215rpx",
												marginLeft: "415rpx", 
												// borderRadius:'100rpx'
											}
										},
									],
								},
							]
						},
						
						{
							type: 'view', 
							css: {
								width: '690rpx', 
								marginTop: "-15rpx",
								marginLeft: "30rpx",
								marginRight: "30rpx",
							},
							views:[
								{
									type: 'view',
									css: {
										fontSize: '30rpx',
										color: '#aaaaaa', 
										width:'150rpx',
										display:'inline-block'
									},
									views:[
										{
											type: 'text',
											text:'◎',
											css: {
												fontSize: '30rpx',
												color: '#aaaaaa', 
											}
										},
										{
											type: 'text',
											text:'手机',
											css: {
												fontSize: '28rpx',
												color: '#aaaaaa', 
												marginLeft: "30rpx",
												marginRight: "30rpx",
												
											}
										},
									],
								},
								
								{
									type: 'text',
									text:this.cardInfo.phone,
									css: {
										fontSize: '28rpx',
										color: '#000000', 
										width:'500rpx'
									}
								},
							]
						}, 
					]
				}
			 
				if(this.cardInfo.enterprise_industry){
					var shuxian = {
						type: 'text',
						text: '|',
						css: { 
							color:'#f1f1f1',
							marginLeft: "20rpx",
							marginRight: "20rpx",
						}
					}
					var enterprise_phone = {
						type: 'text',
						text: this.cardInfo.enterprise_industry,
						css: { 
						}
					}
					poster.views[1].views[1].views.unshift(shuxian)
					poster.views[1].views[1].views.unshift(enterprise_phone)
				} 
				if(this.cardInfo.enterprise_phone){
					var enterprise_phone = {
							type: 'view', 
							css: {
								width: '690rpx', 
								marginTop: "10rpx",
								marginLeft: "30rpx",
								marginRight: "30rpx",
							},
							views:[
							{
								type: 'view',
								css: {
									fontSize: '30rpx',
									color: '#aaaaaa', 
									width:'150rpx',
									display:'inline-block'
								},
								views:[
									{
										type: 'text',
										text:'◎',
										css: {
											fontSize: '30rpx',
											color: '#aaaaaa', 
										}
									},
									{
										type: 'text',
										text:'座机',
										css: {
											fontSize: '28rpx',
											color: '#aaaaaa', 
											marginLeft: "30rpx",
											marginRight: "30rpx",
											
										}
									},
								],
							},
							
							{
								type: 'text',
								text:this.cardInfo.enterprise_phone,
								css: {
									fontSize: '28rpx',
									color: '#000000', 
									width:'500rpx'
								}
							},
						]
					}
					poster.views.push(enterprise_phone)
				} 
				if(this.cardInfo.wechat){
					var wechat = {
							type: 'view', 
							css: {
								width: '690rpx', 
								marginTop: "10rpx",
								marginLeft: "30rpx",
								marginRight: "30rpx",
							},
							views:[
							{
								type: 'view',
								css: {
									fontSize: '30rpx',
									color: '#aaaaaa', 
									width:'150rpx',
									display:'inline-block'
								},
								views:[
									{
										type: 'text',
										text:'◎',
										css: {
											fontSize: '30rpx',
											color: '#aaaaaa', 
										}
									},
									{
										type: 'text',
										text:'微信',
										css: {
											fontSize: '28rpx',
											color: '#aaaaaa', 
											marginLeft: "30rpx",
											marginRight: "30rpx",
											
										}
									},
								],
							},
							
							{
								type: 'text',
								text:this.cardInfo.wechat,
								css: {
									fontSize: '28rpx',
									color: '#000000', 
									width:'500rpx'
								}
							},
						]
					}
					poster.views.push(wechat)
				} 
				if(this.cardInfo.email){
					var email = {
							type: 'view', 
							css: {
								width: '690rpx', 
								marginTop: "10rpx",
								marginLeft: "30rpx",
								marginRight: "30rpx",
							},
							views:[
								{
									type: 'view',
									css: {
										fontSize: '30rpx',
										color: '#aaaaaa', 
										width:'150rpx',
										display:'inline-block'
									},
									views:[
										{
											type: 'text',
											text:'◎',
											css: {
												fontSize: '30rpx',
												color: '#aaaaaa', 
											}
										},
										{
											type: 'text',
											text:'邮箱',
											css: {
												fontSize: '28rpx',
												color: '#aaaaaa', 
												marginLeft: "30rpx",
												marginRight: "30rpx",
												
											}
										},
									],
								},
								
								{
									type: 'text',
									text:this.cardInfo.email,
									css: {
										fontSize: '28rpx',
										color: '#000000', 
										width:'500rpx'
									}
								},
							]
						}
					poster.views.push(email)
				}
				if(this.cardInfo.enterprise_name){
					var enterprise_name = {
							type: 'view', 
							css: {
								width: '690rpx', 
								marginTop: "10rpx", 
								marginLeft: "30rpx",
								marginRight: "30rpx",
							},
							views:[
								{
									type: 'view',
									css: {
										fontSize: '30rpx',
										color: '#aaaaaa', 
										width:'150rpx',
										display:'inline-block'
									},
									views:[
										{
											type: 'text',
											text:'◎',
											css: {
												fontSize: '30rpx',
												color: '#aaaaaa', 
											}
										},
										{
											type: 'text',
											text:'企业',
											css: {
												fontSize: '28rpx',
												color: '#aaaaaa', 
												marginLeft: "30rpx",
												marginRight: "30rpx",
												
											}
										},
									],
								},
								
								{
									type: 'text',
									text:this.cardInfo.enterprise_name,
									css: {
										fontSize: '28rpx',
										color: '#000000', 
										width:'500rpx'
									}
								},
							]
						}
					poster.views.push(enterprise_name)
				}
				if(this.cardInfo.enterprise_address){
					var enterprise_address = {
							type: 'view', 
							css: {
								width: '690rpx', 
								marginTop: "10rpx",
								marginLeft: "30rpx",
								marginRight: "30rpx",
							},
							views:[
								{
									type: 'view',
									css: {
										fontSize: '30rpx',
										color: '#aaaaaa', 
										width:'150rpx',
										display:'inline-block'
									},
									views:[
										{
											type: 'text',
											text:'◎',
											css: {
												fontSize: '30rpx',
												color: '#aaaaaa', 
											}
										},
										{
											type: 'text',
											text:'地址',
											css: {
												fontSize: '28rpx',
												color: '#aaaaaa', 
												marginLeft: "30rpx",
												marginRight: "30rpx",
												
											}
										},
									],
								},
								
								{
									type: 'text',
									text:this.cardInfo.enterprise_address,
									css: {
										fontSize: '28rpx',
										color: '#000000', 
										width:'500rpx'
									}
								},
							]
						}
					poster.views.push(enterprise_address)
				}
				if(this.cardInfo.enterprise_h5){
					var enterprise_h5 = {
							type: 'view', 
							css: {
								width: '690rpx', 
								marginTop: "10rpx",
								marginLeft: "30rpx",
								marginRight: "30rpx",
							},
							views:[
								{
									type: 'view',
									css: {
										fontSize: '30rpx',
										color: '#aaaaaa', 
										width:'150rpx',
										display:'inline-block'
									},
									views:[
										{
											type: 'text',
											text:'◎',
											css: {
												fontSize: '30rpx',
												color: '#aaaaaa', 
											}
										},
										{
											type: 'text',
											text:'官网',
											css: {
												fontSize: '28rpx',
												color: '#aaaaaa', 
												marginLeft: "30rpx",
												marginRight: "30rpx",
												
											}
										},
									],
								},
								
								{
									type: 'text',
									text:this.cardInfo.enterprise_h5,
									css: {
										fontSize: '28rpx',
										color: '#000000', 
										width:'500rpx'
									}
								},
							]
						}
					poster.views.push(enterprise_h5)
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
			 
			async likes(){ 
				var res = await this.zxj.statistics({card_id:this.cardInfo.id,to_user_id:this.cardInfo.user_id,type:9});
				if(res.code == 1){
					uni.showToast({
						title:'点赞成功'
					})
					this.cardInfo.likes = this.cardInfo.likes+1;
				}  
			}, 
			goBack(){
				uni.navigateBack()
			},
			goCard_edit(){
				this.zxj.href('/pages/card_edit/index?card_id='+this.cardInfo.id); 
			}, 
			splitName(fullName) {
			  let nameParts = fullName.split(/\s+/); // 使用空白字符作为分隔符分割字符串
			  let surname = nameParts[0].slice(0, 1); // 获取姓氏的第一个字
			  let givenName = nameParts[0].slice(1); // 获取姓氏除第一个字以外的其余字
			  nameParts[0] = surname; // 重写数组中的姓氏
			  if (givenName) {
			    nameParts[1] = givenName + (nameParts[1] ? ' ' + nameParts[1] : ''); // 拼接名字
			  }
			  return nameParts; // 返回数组，包含分割后的姓和名
			},
			checkAuth(auth,tips){
				var that = this;
				uni.getSetting({
				  success(res) {  
				    if (!res.authSetting[auth]) {
				      uni.authorize({
				        scope:auth,
				        success() {
				            that.addPhoneContact();
				        },
				        fail() {
							uni.showModal({
								title: '提示',
								content: tips,
								showCancel: true,
								cancelColor:'#cccccc',
								confirmText: '确定',
								confirmColor: '#000000',
								success: function(res) {
									if (res.confirm) {
										uni.openSetting();
									}
								}
							});					
				        }
				      });
				    }else{
						that.addPhoneContact();
					}
				  }
				});
			}, 
			addPhoneContact(){
				var that = this; 
				var addressArr = that.zxj.extractAddressComponents(that.cardInfo.enterprise_address);
				var nameArr = that.splitName(that.cardInfo.name);
	 
				uni.addPhoneContact({
					nickName: that.cardInfo.name,  
					lastName:nameArr[0],
					firstName:nameArr[1],
					addressCountry:'中国',
					mobilePhoneNumber:  that.cardInfo.phone,
					weChatNumber: that.cardInfo.wechat,
					organization:'',
					organization:that.cardInfo.enterprise_name,
					title:that.cardInfo.position,
					hostNumber:that.cardInfo.enterprise_phone,
					url:that.cardInfo.enterprise_h5,
					email:that.cardInfo.email,
					addressState:addressArr[1],
					addressCity:addressArr[2],
					addressStreet:addressArr[4],
					success: function () {
						console.log('success');
					},
					fail: function () {
						that.zxj.toast('保存失败') 
					}
				}); 
			},
			savePhone(){
				this.zxj.statistics({card_id:this.cardInfo.id,to_user_id:this.cardInfo.user_id,type:11});
				this.checkAuth('scope.addPhoneContact','保存电话需要授权，是否确定打开设置授权？')
			},
			goVisit(){
				this.zxj.statistics({card_id:this.cardInfo.id,to_user_id:this.cardInfo.user_id,type:12});
				var latitude = this.cardInfo.enterprise_latitude ;
				var longitude = this.cardInfo.enterprise_longitude;
				if(!latitude|| !longitude){
					that.zxj.toast('此名片的企业地址未配置经纬信息，无法导航');
					return;
				}
				uni.openLocation({
					latitude: Number(latitude), // 目标地点的纬度，浮点数，范围为-90~90
					longitude: Number(longitude), // 目标地点的经度，浮点数，范围为-180~180
					scale: 18, // 缩放比例，范围5~18
					name: this.cardInfo.enterprise_name, // 位置名
					address: this.cardInfo.enterprise_address, // 地址的详细说明
					success() {
						console.log('导航打开成功');
					},
					fail(error) {
						that.zxj.toast('导航打开失败') 
					}
				});
			},
			copyTextToClipboard(text,tips,type) { 
				var that = this; 
				
				uni.setClipboardData({
					data: text,
					success: function () {  
						that.zxj.statistics({card_id:that.cardInfo.id,to_user_id:that.cardInfo.user_id,type:type});
						that.zxj.toast(tips)
					},
					fail: function () { 
					  console.error('复制失败'); 
					}
				});
			},
			clickWechat(){
				if(this.cardInfo.wechat && !this.cardInfo.wechat_image){ 
					this.copyTextToClipboard(this.cardInfo.wechat,'微信号复制成功，去微信添加好友吧~',6);
					return
				}else{
					this.showWechatPop = true
				} 
			},
			callMe(phone) {
				var that = this;
				if(!phone){
					that.youyi.toast('此名片未配置电话号码');
					return;
				} 
			 
				uni.makePhoneCall({
					phoneNumber: phone+'', // 电话号码
					success: function() {
						that.zxj.statistics({card_id:that.cardInfo.id,to_user_id:that.cardInfo.user_id,type:5});
						console.log('拨打电话成功');
					},
					fail: function(err) {
						console.log('拨打电话失败：', err);
					}
				});
			}, 
			
			async getCardInfo(){
				var params = {}; 
				if(this.userInfo && this.userInfo.type == 1 && this.userInfo.card_id){
					params.card_id = this.userInfo.card_id;  
				} 
				if(this.share_card_id){
					params.card_id = this.share_card_id 
				} 
				if(!params.card_id){
					this.zxj.toast('名片参数错误');
					uni.removeStorageSync('cardInfo')
					return;
				} 
				
			 	var res = await this.zxj.get('card/getCardInfo',params);
			 	this.cardInfo = res.data;  
				//这里存一个名片id给名片页面的分享按钮使用
				uni.setStorageSync('cardInfo',this.cardInfo)
				
				this.viewCard();
			},
			
			async viewCard(){  
				var res = await this.zxj.statistics({card_id:this.cardInfo.id,to_user_id:this.cardInfo.user_id,type:1});
				if(res.code == 1){
					this.cardInfo.views = this.cardInfo.views+1;
				} 
			},
		},
		mounted() { 
			var that = this;
			that.userInfo = uni.getStorageSync('userInfo');  
			that.getCardInfo();  
			
			
			this.videoContext = uni.createVideoContext('video', this);
		}, 
		onReady() {
		 	
		},
		onShow() {
			
				
		},
		
	}
</script>

<style scoped> 
	.page{
		height: 100vh;
	}
 
	.filterBox{
		backdrop-filter: saturate(180%) blur(20px);
		background: hsla(0, 0%, 100%, .56);
	}
	.shareBox{
		width:240rpx;
		min-width:240rpx;
		height:106rpx
	}
	.w-80{
		width:80rpx;
		min-width:80rpx;
	}
	.w-100{
		width:106rpx;
		min-width:106rpx;
	}
	.w-200{
		width:200rpx
	}
	
	.cu-modal {
		z-index: 9999999;
	}
	.cu-dialog {
		overflow: unset;
		border-radius: 40rpx;
	}
	 
	.nameBox{
		position: relative;
	}
	.nameBox::after{
		position: absolute;
		display: block;
		content: '';
		bottom:0;
		width:100%;
		height:4rpx;
		background-color: #000000;
		margin-bottom:-30rpx;
	}
	
	.editBox{
		background: rgba(255,255,255,.5);
	} 
	.line-white::after {
	    opacity: .3;
	}
	.leftBig{
		width:0;
		height:0
	}
</style>