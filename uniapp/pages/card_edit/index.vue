<template>
	<view>
		<scroll-view scroll-y class="page bg-white">
			<view class="bg-white text-lg">
				<cu-custom bgColor="bg-white" :isBack="true"><view slot="content" class="text-black text-bold ">编辑名片信息</view></cu-custom>
			</view> 

			<view class="flex padding-lr column text-black">
				
				<view class="flex column margin-top">
					<view class="flex align-center justify-between">
						<view class="flex align-center">
							<text class="text-bold text-lg">名片封面/头像</text><text class="text-red margin-left-xs m-t">*</text>
						</view> 
						<text class="text-gray text-lg">{{images_list.length}}/9</text>
					</view>
					 
					<view class="flex radius-24 flex-wrap padding-lr padding-bottom margin-top bg-gray"> 
						<view class="grid-3 column-gap-20 row-gap-20 flex-sub margin-top  ">
							<view class="bg-img w-196 h-196 relative radius-12 relative  hidden" :style="{backgroundImage:'url('+item+')'}" v-for="(item,index) in images_list" :key="index">
								<view class="absolute right-0 top-0 z-index-9" @click="deleteImg('images',index)">
									<tn-icon icon="close-fill" size="40" class="text-black"></tn-icon>
								</view>
							</view>
							<view class="w-196 h-196 bg-white flex align-center justify-center text-white radius-12" style="height: 196rpx;padding:0" @click="uploadFile('images')" v-if='images_list.length < 9'> 
								<tn-icon icon="add" size="80" class="text-black"></tn-icon>
							</view> 
						</view>  
					</view>
				</view>
				<view class="flex column margin-top">
					<view class="flex align-center">
						<text class="text-bold text-lg">姓名</text><text class="text-red margin-left-xs m-t">*</text>
					</view>
					<view class="bg-gray radius-24 padding-lr margin-top h-100">
						<input type="text" placeholder="请输入姓名" v-model='sub.name' class="text-left h--100"></input>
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
				<view class="flex column margin-top">
					<view class="flex align-center">
						<view class="flex align-center">
							<text class="text-bold text-lg">职位</text><text class="text-red margin-left-xs m-t">*</text>
						</view>  
					</view>
					<view class="bg-gray radius-24 padding-lr margin-top h-100">
						<input type="text" placeholder="请输入职位" v-model='sub.position' class="text-left h--100"></input>
					</view>
				</view>
				<view class="flex column margin-top">
					<view class="flex align-center">
						<text class="text-bold text-lg">邮箱</text>
					</view>
					<view class="bg-gray radius-24 padding-lr margin-top h-100">
						<input type="text" placeholder="请输入邮箱" v-model='sub.email' class="text-left h--100"></input>
					</view>
				</view>
				<template>
				<view class="flex column margin-top">
					<view class="flex align-center">
						<text class="text-bold text-lg">微信号</text>
					</view>
					<view class="bg-gray radius-24 padding-lr margin-top h-100">
						<input type="text" placeholder="请输入微信号" v-model='sub.wechat' class="text-left h--100"></input>
					</view>
				</view> 
				<view class="flex column margin-top">
					<view class="flex align-center">
						<text class="text-bold text-lg">微信二维码</text>
					</view>
					 
					<view class="flex radius-24 flex-wrap padding-lr padding-bottom margin-top bg-gray"> 
						<view class="grid-3 column-gap-20 row-gap-20 flex-sub margin-top  ">
							<view class="bg-img w-196 h-196 relative radius-12 relative  hidden" :style="{backgroundImage:'url('+item+')'}" v-for="(item,index) in wechat_image_list" :key="index">
								<view class="absolute right-0 top-0 z-index-9" @click="deleteImg('wechat_image')">
									<tn-icon icon="close-fill" size="40" class="text-black"></tn-icon>
								</view>
							</view>
							<view class="w-196 h-196 bg-white flex align-center justify-center text-white radius-12" style="height: 196rpx;padding:0" @click="uploadFile('wechat_image')" v-if='wechat_image_list == 0'> 
								<tn-icon icon="add" size="80" class="text-black"></tn-icon>
							</view> 
						</view>  
					</view>
				</view>
				<view class="flex column margin-top">
					<view class="flex align-center">
						<text class="text-bold text-lg">名片视频</text>
					</view>
					 
					<view class="flex radius-24 flex-wrap padding-lr padding-bottom margin-top bg-gray"  > 
						<view class=" margin-top flex align-center justify-center w--100">
							<view class="bg-img w--100 relative relative  hidden" v-for="(item,index) in video_list" :key="index">
								<video :src='item' class='w--100 radius-12'style='height:350rpx'></video>
								<view class="absolute right-0 top-0 z-index-9" @click="deleteImg('video')">
									<tn-icon icon="close-fill" size="40" class="text-white"></tn-icon>
								</view>
							</view>
							<view class="flex align-center justify-center" style="height: 196rpx;padding:0" @click="uploadFile('video')" v-if='video_list == 0'> 
								<tn-icon icon="add" size="80" class="text-black"></tn-icon>
							</view> 
						</view>  
					</view>
				</view>
				<view class="flex column margin-top">
					<view class="flex align-center">
						<text class="text-bold text-lg">名片视频封面</text>
					</view>
					 
					<view class="flex radius-24 flex-wrap padding-lr padding-bottom margin-top bg-gray"> 
						<view class="grid-3 column-gap-20 row-gap-20 flex-sub margin-top  ">
							<view class="bg-img w-196 h-196 relative radius-12 relative  hidden" :style="{backgroundImage:'url('+item+')'}" v-for="(item,index) in video_image_list" :key="index">
								<view class="absolute right-0 top-0 z-index-9" @click="deleteImg('video_image')">
									<tn-icon icon="close-fill" size="40" class="text-black"></tn-icon>
								</view>
							</view>
							<view class="w-196 h-196 bg-white flex align-center justify-center text-white radius-12" style="height: 196rpx;padding:0" @click="uploadFile('video_image')" v-if='video_image_list == 0'> 
								<tn-icon icon="add" size="80" class="text-black"></tn-icon>
							</view> 
						</view>  
					</view>
				</view>
				 
				</template>
			</view> 

			<view class="flex margin-lr  column margin-top-lg radius-24 bg-black hidden" @click="submit">
				<view class="text-lg align-center padding-tb text-bold flex justify-center text-white">提交修改</view>
			</view> 

			<view class="bottonBlock"></view>
		</scroll-view>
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
				wechat_image_list:[], 
				images_list:'',
				video_list:[],
				video_image_list:[],
				system:'',
				userInfo:'',
				card_user_id:'',
				sub:{ 
					card_id:'',
					name :'',
					phone :'',
					position:'',
					email :'',
					wechat :'',
					wechat_image :'', 
					images :'',
					video :'',
					video_image:''
				}
			};
		},
		methods: {  
			async submit(){ 
				if(!this.sub.images){
					this.zxj.toast('请上传名片封面/头像');
					return;
				} 
				if(!this.sub.name){
					this.zxj.toast('请输入姓名');
					return;
				}
				if(!this.sub.phone){
					this.zxj.toast('请输入手机号');
					return;
				}
				if(!this.sub.position){
					this.zxj.toast('请输入职位');
					return;
				}
				 
				var res = await this.zxj.post('card/editCard',this.sub); 
				this.zxj.toast('提交成功');
				await this.zxj.sleep(); 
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
			 
				if(type == 'wechat_image'){
					this.sub.wechat_image = fullurl; 
					this.wechat_image_list = [fullurl];
				}
				if(type == 'images'){  
					var images_list = JSON.parse(JSON.stringify(this.images_list));
					images_list.push(fullurl);
					this.images_list = images_list; 
					this.sub.images = this.images_list.join(',');
				}
				if(type == 'video'){
					this.sub.video = fullurl; 
					this.video_list = [fullurl];
				}
				if(type == 'video_image'){
					this.sub.video_image = fullurl; 
					this.video_image_list = [fullurl];
				} 
			},
			deleteImg(type,index=null){ 
				if(type == 'wechat_image'){
					this.sub.wechat_image = ''; 
					this.wechat_image_list = [];
				} 
				if(type == 'images'){ 
					this.images_list.splice(index,1);
					this.sub.images = this.images_list.join(',');
				} 
				if(type == 'video'){
					this.sub.video = ''; 
					this.video_list = [];
				} 
				if(type == 'video_image'){
					this.sub.video_image = ''; 
					this.video_image_list = [];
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
			async getCardInfo(){
				var params = {
					card_id:this.sub.card_id
				}; 
				
			 	var res = await this.zxj.get('card/getCardInfo',params);
				var data = res.data;
			 	this.cardInfo = data;  
				
				this.sub.name = data.name;
				this.sub.phone = data.phone;
				this.sub.email = data.email;
				this.sub.position = data.position;
				this.sub.wechat = data.wechat;
				this.wechat_image_list = data.wechat_image?[data.wechat_image]:[];
				this.images_list = data.images?data.images:[];
				this.sub.images = data.images?data.images.join(','):'';
				
				this.video_image_list = data.video_image?[data.video_image]:[]; 
				this.video_list = data.video?[data.video]:[];   
			},  
		},
		async onLoad(e) {
			var userInfo = uni.getStorageSync('userInfo'); 
			if(!userInfo){
				this.zxj.toast('请先登录');
				await this.zxj.sleep();
				uni.navigateBack()
			}
			this.userInfo = userInfo;
			if(e && e.card_id){
				this.sub.card_id = e.card_id;
				this.getCardInfo(); 
			} 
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
	 
</style>