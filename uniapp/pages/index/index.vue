<template>
	<view>
		<card v-if="PageCur=='card'" :source='PageCur' :share_card_id='share_card_id' :config='config'></card>
		<my v-if="PageCur=='my'" :version='config.version' :config='config'></my>
		<website v-if="PageCur=='website'" @changePage='changePage' :enterpriseh5='config.enterprise_h5' :config='config'></website>
		<mall v-if="PageCur=='mall' && config.mall_status == 1" :config='config'></mall> 
		
		<view class="flex footbar justify-center">
			<view class="cu-bar tabbar border-t-l-round border-t-r-round  bg-white padding-bottom-sm foot">
				<view class="margin-lr shadow-gray relative align-center flex bg-black round hidden h--100 flex-1 justify-between  padding-lr bottomBox"  style="margin-top:-40rpx"> 
				<view class="flex-1 flex justify-center column align-center" @click="NavChange" data-cur="card" :class="PageCur=='card'?'text-white':' text-gray opacity-08'" v-if="(userInfo.type == 1 && userInfo.card_id) || share_card_id">
					<tn-icon icon="home-fill" size="50"></tn-icon> 
					<view class="margin-top-xxs text-sm">首页</view>
				</view>
				<view class="flex-1 flex justify-center column align-center" @click="NavChange" data-cur="website" :class="PageCur=='website'?'text-white':' text-gray opacity-08'">
					<tn-icon :icon="userInfo.type == 1?'program-fill':'home-fill'" size="50"></tn-icon>
					<view class="margin-top-xxs text-sm">官网</view>
				</view> 
				<view class="flex-1 flex justify-center column align-center" @click="NavChange" data-cur="mall" :class="PageCur=='mall'?'text-white':' text-gray opacity-08'" v-if="config.mall_status == 1">
					<tn-icon icon="shop-fill" size="50"></tn-icon> 
					<view class="margin-top-xxs text-sm">商城</view>
				</view>
				<!-- <view class="flex-1 flex justify-center margin-lr-xs column align-center" @click="NavChange" data-cur="circle" :class="PageCur=='circle'?'text-white':' text-gray opacity-08'" v-if="PageCur=='circle'">
					<tn-icon icon="add-fill" size="110"></tn-icon>   
				</view> 
				<view class="flex-1 flex justify-center column align-center" @click="NavChange" data-cur="circle" :class="PageCur=='circle'?'text-white':' text-gray opacity-08'">
					<tn-icon icon="topics-fill" size="50"></tn-icon>  
					<view class="margin-top-xxs text-sm">种草</view>
				</view> -->
				<view class="flex-1 flex  justify-center column align-center" @click="NavChange" data-cur="my" :class="PageCur=='my'?'text-white':' text-gray opacity-08'">
					<tn-icon icon='my-job-fill'  size="50"></tn-icon>  
					<view class="margin-top-xxs text-sm">我的</view>
				</view> 
				
				</view>
			</view>
		</view>
 
		<l-painter ref="painter" custom-style="position: fixed; left: 200%"/>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				PageCur: 'website',
				share_card_id:'',
				userInfo:'',
				cardInfo:'',
				config:'',  
			}
		},
		async onLoad(e) {	
			this.userInfo = uni.getStorageSync('userInfo')
			// 当前登录用户的类型是员工 或者 当前页面有分享过来的名片ID
			if((this.userInfo.type == 1 && this.userInfo.card_id) || this.share_card_id){
				this.PageCur = 'card';
			}
			
			wx.showShareMenu({
				withShareTicket:true,
				menus:["shareAppMessage","shareTimeline"]
			})
			if(e && e.from_user_id){
				uni.setStorageSync('from_user_id',e.from_user_id)
			}
			if(e && e.PageCur){
				this.PageCur = e.PageCur;
			} 
			
			
			if(e && e.share_card_id){
				this.share_card_id = e.share_card_id
			} 
			if(e && e.card_id){
				this.share_card_id = e.card_id
			}
			
			var share_user_id = '';
			if(e && e.scene){
				var arr = e.scene.split('--');
				this.share_card_id = arr[0];
				share_user_id = arr[1];  
			}
			if(e && e.share_user_id){
				share_user_id = e.share_user_id; 
			}
			this.zxj.loginWeChat(share_user_id);  
		},
		onShow(){ 
			
			//编辑用户信息后返回到我的页面，更新用户信息会用到
			uni.$emit('getUserInfo');
		
			if(this.PageCur == 'card'){
				uni.$emit('getCardInfo');
			}
			this.getConfig(); 
		},
		methods: {
			
			async getConfig(){
				let res = await this.zxj.get('comm/config'); 
				this.config = res.data 
			},
			changePage(e){
				this.PageCur = e.page;
				console.log(e)
			},
			async NavChange(e){
				 
				await this.getConfig();
				await this.checkUserInof() 
				if(e.currentTarget.dataset.cur == 'mall' && this.config.mall_status == 0){
					if(this.userInfo.card_id){
						this.PageCur = 'card'; 
					}else{
						this.PageCur = 'website'; 
					} 
				}else{
					this.PageCur = e.currentTarget.dataset.cur; 
				}
				
			}, 
			 
			checkUserInof(){
				var that = this; 
				var userInfo = uni.getStorageSync('userInfo');
				if(!userInfo){return; }    
				if(!userInfo.avatar || !userInfo.nickname || !userInfo.phone){
					uni.showModal({
						title: '提示',
						content: '为了更好的为您服务，请完善用户信息',
						showCancel: true,
						cancelColor:'#cccccc',
						confirmText: '确定',
						confirmColor: '#000000',
						success: function(res) {
							if (res.confirm) {
								that.zxj.href('/pages/userInfo/index');
							}
						}
					});
				}
			},
			async shareInfo(e){
				var cardInfo = uni.getStorageSync('cardInfo')
				var userInfo = uni.getStorageSync('userInfo')
				await this.zxj.statistics({card_id:cardInfo.id,to_user_id:cardInfo.user_id,type:3});
				
				var params = '&share_user_id='+userInfo.id;
				var title = '';
				var imageUrl = '';
				if(cardInfo){
					params = params+'&share_card_id='+cardInfo.id;
					
					if(this.PageCur == 'card' || this.PageCur == 'my'){
						title = "您好，我是"+cardInfo.name+'，这是我的的企业电子名片，请惠存，谢谢~';
						imageUrl = cardInfo.images[0]; 
					}
					if(this.PageCur == 'website'){
						title = cardInfo.enterprise_name+'官网';
						imageUrl = cardInfo.enterprise_sharecover;
					}
					if(this.PageCur == 'mall'){
						title = cardInfo.enterprise_name+'商城';
						imageUrl = cardInfo.mall_sharecover;
					}
				} 
				if(e == 'onShareTimeline'){
					return {
						path: '/pages/index/index',
						title: title,
						imageUrl: imageUrl,
						query:'PageCur='+this.PageCur+params
					}
				}else{
					return {
						path: '/pages/index/index?PageCur='+this.PageCur+params,
						title: title,
						imageUrl: imageUrl
					}
				} 
			},
		},
		//发送给微信好友 
		 onShareAppMessage(res) { 
			return this.shareInfo();
		},
		//分享到朋友圈
		 onShareTimeline(res) {  
			return this.shareInfo('onShareTimeline');
		},
	}
</script>

<style>

</style>
