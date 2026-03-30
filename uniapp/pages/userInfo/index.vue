<template>
	<view>
		<view  class=" bg-white">
			<view class="bg-white text-lg">
				<cu-custom bgColor="bg-white" :isBack="true"><view slot="content" class="text-black text-bold ">用户信息</view></cu-custom>
			</view>

		<button class="avatar-wrapper bg-none border-after-none padding-0 round  solids" open-type="chooseAvatar" @chooseavatar='chooseAvatar'>
			<view class="flex justify-center margin-top-xl">
				<view class="round  solids">
					<view class="cu-avatar avatarBox xl round" :style="{backgroundImage:'url('+sub.avatar+')'}"><tn-icon icon="my" size="100" class='text-gray' v-if="!sub.avatar"></tn-icon></view> 
					<view class="absolute z-index-9 right-0 flex  align-center justify-center margin-right-xs hidden bg-black bottom-0 flex align-end round" style="width:45rpx;height:45rpx;">
						<tn-icon icon="camera-fill" size="30"></tn-icon>
					</view>
				</view>
			</view>
		</button>

			<view class="flex padding-lr margin-top-xl column text-black">
				<view class="flex column">
					<view class="flex align-center">
						<text class="text-bold text-lg">昵称</text><text class="text-red margin-left-xs m-t">*</text>
					</view>
					<view class="bg-gray radius-24 padding-lr margin-top h-100">
						<input type="nickname" placeholder="请输入昵称" v-model='sub.nickname' class="text-left h--100"></input>
					</view>
				</view>  
				<view class="flex column margin-top">
					<view class="flex align-center">
						<text class="text-bold text-lg">手机号</text><text class="text-red margin-left-xs m-t">*</text>
					</view>
					<view class="bg-gray flex align-center justify-between radius-24 h-100 padding-lr margin-top">
						<input type="number" placeholder="请输入电话" maxlength="11" v-model='sub.phone' class="text-left flex-1 h--100"></input>
						<!-- #ifdef MP-WEIXIN -->
						<button open-type="getPhoneNumber" @getphonenumber="getPhone" class="bg-black  text-sm padding-lr-sm round">
							一键获取
						</button>
						<!-- #endif -->
					</view>
				</view>  
			</view> 

			<view class="flex margin-lr  column margin-top-lg radius-24 bg-black hidden" @click="submit">
				<view class="text-lg align-center padding-tb text-bold flex justify-center text-white">提交修改</view>
			</view>
			
			<view class="flex margin-lr  column margin-top-lg radius-24 bg-gray hidden" @click="exit">
				<view class="text-lg align-center padding-tb text-bold flex justify-center text-gray"><text class="cuIcon-exit margin-right-xs"></text> 退出</view>
			</view>

			<view class="bottonBlock"></view>
		</view>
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
				avatar:[],
				wechat_image_list:[], 
				images_list:'',
				video_list:[],
				video_image_list:[],
				system:'',
				userInfo:'',
				sub:{
					avatar :'',
					nickname :'', 
					phone :'', 
				}
			};
		},
		methods: { 
			async chooseAvatar(e){
				this.upload(e.detail.avatarUrl,'avatar') 
			}, 
			async submit(){
				if(!this.sub.avatar){
					this.zxj.toast('请上传头像');
					return;
				}
				if(!this.sub.nickname){
					this.zxj.toast('请输入昵称');
					return;
				} 
				if(!this.sub.phone){
					this.zxj.toast('请输入手机号');
					return;
				} 
				 
				var res = await this.zxj.post('user/editUserInfo',this.sub);
				console.log(res)
				this.zxj.toast('提交成功');
				await this.zxj.sleep();
				uni.setStorageSync('userInfo',this.sub); 
				this.zxj.back();
			},
			exit(){
				uni.removeStorageSync('userInfo');
				this.zxj.back(); 
			},
			
			uploadFile(type){
				var that = this;
				if(type == 'video'){
					uni.chooseVideo({
						count:1,
						compressed:true,//压缩视频
						mediaType:['video'],
						sourceType: ['camera', 'album'],
						success: function (res) { 
							that.upload(res.tempFilePath,type);
						},
						fail() {
							that.zxj.toast('选择失败');
							return;
						}
					});
				}else{
					uni.chooseImage({
						count: 1, // 默认9，设置图片的数量
						sizeType: ['original', 'compressed'], // 可以指定是原图还是压缩图，默认二者都有
						sourceType: ['album', 'camera'], // 可以指定来源是相册还是相机，默认二者都有
						success: (chooseImageRes) => {
							that.upload(chooseImageRes.tempFilePaths[0],type);
						},
						fail() {
							that.zxj.toast('选择失败');
							return;
						}
					})
				}
				
			}, 
			
			async upload(temp,type=''){  
				let fullurl = await this.zxj.uploadFile('comm/upload',temp);  
				if(type == 'avatar'){
					this.sub.avatar = fullurl
					this.avatar = [fullurl];
				} 
			},
			deleteImg(type,index=null){
				if(type == 'avatar'){
					this.sub.avatar = ''
					this.avatar = [];
				} 
			},
			async getPhone(e){
				var code = e.detail.code;
				console.log(code) 
				let res = await this.zxj.get('comm/getPhone',{code:code});
				if(res.code == 1){
					this.sub.phone = res.data.phone
				} 
			},
			 
			async getUserInfo(){ 
			 	var userInfo = uni.getStorageSync('userInfo'); 
			 	if(userInfo){
			 		var res = await this.zxj.get('user/getUserinfo'); 
			 		this.userInfo = res.data;
					this.sub = res.data 
			 		uni.setStorageSync('userInfo',res.data);  
			 	} 
			},
		},
		async onLoad() {
			var userInfo = uni.getStorageSync('userInfo'); 
			if(!userInfo){
				await this.zxj.loginWeChat();
			} 
			await  this.getUserInfo(); 
		},
		onShow() {
			
		}
	}
</script>

<style>
	.page {
		height: 100vh;
	}
	.re_add{
		height: 40rpx;
		    display: flex;
		    align-items: center;
		    justify-content: center;
			background-color: rgba(0,0,0,.5);
	}
	.avatarBox{
		width: 168rpx;height:168rpx;min-width: 168rpx;min-height:168rpx
	}
	.cu-avatar {
	    background-color:#f9f9f9!important;
	}
</style>