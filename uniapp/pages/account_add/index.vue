<template>
	<view>
		<view class=" bg-white">
			<view class="bg-black">
				<cu-custom bgColor="bg-white" :isBack='true'>
					<view slot="content" class="text-bold text-black text-lg">{{sub.account_id ? '编辑收款账号' : '添加收款账号'}}</view>
				</cu-custom>
			</view> 
			

			<view class="flex padding-lr margin-top-xl column text-black">
				<view class="flex column">
					<view class="flex align-center">
						<text class="text-bold text-lg">账号类型</text><text class="text-red margin-left-xs m-t">*</text>
					</view>
					<view class="bg-gray flex text-lg align-center justify-between radius-24 margin-top relative"> 
						<picker @change="accountTypeConfirm" disabled class="w--100 padding-lr h-100" :value="accountTypeIndex" :range="accountTypeList"> 
							<view class="flex align-center h-100 justify-between">
								<view class="">
									<view class="text-black" v-if="accountTypeIndex >= 0">{{accountTypeList[accountTypeIndex]}}</view>
									<view class="text-black opacity-06" v-if='accountTypeIndex === ""'>请选择账号类型</view>
								</view>
								<!-- <tn-icon icon="right" size="35"></tn-icon>   -->
							</view>
						</picker> 
					</view>
				</view>   
				<view class="flex column margin-top">
					<view class="flex align-center">
						<text class="text-bold text-lg">姓名</text><text class="text-red margin-left-xs m-t">*</text>
					</view>
					<view class="bg-gray radius-24 padding-lr  h-100 margin-top">
						<input type="text" placeholder="请输入姓名" v-model='sub.name' class="text-left h-100"></input>
					</view>
				</view>
				<view class="flex column margin-top">
					<view class="flex align-center">
						<text class="text-bold text-lg">收款账号</text><text class="text-red margin-left-xs m-t">*</text>
					</view>
					<view class="bg-gray radius-24 padding-lr  h-100 margin-top">
						<input type="text" placeholder="请输入收款账号" v-model='sub.account' class="text-left flex-1 h-100"></input> 
					</view>
				</view>
				 
				 <view class="flex column margin-top hide">
				 	<view class="flex align-center">
				 		<text class="text-bold text-lg">收款码</text>
				 	</view>
				 	 
				 	<view class="flex radius-24 flex-wrap padding-lr padding-bottom-xs margin-top bg-gray"> 
				 		<view class="grid flex-sub margin-top col-3 grid-square">
				 			<view class="bg-img relative radius-12  hidden" :style="{backgroundImage:'url('+item+')'}" v-for="(item,index) in account_image_list" :key="index">
				 				<view class="absolute right-0 top-0 z-index-9" @click="deleteImg(index,'account_image')">
				 					<tn-icon icon="close-fill" size="48" class="text-black"></tn-icon>
				 				</view>
				 			</view>
				 			<view class="w-196 flex align-center justify-center text-white  bg-white radius-12" style="height: 196rpx;padding:0" @click="uploadImg('account_image')" v-if="account_image_list.length == 0"> 
				 				<view class="">
				 					<tn-icon icon="add" size="80" class="text-black"></tn-icon>
				 				</view>
				 			</view>
				 		</view>  
				 	</view>
				 </view>
				 
			</view>  
			
			
			<view class="flex footbar justify-center">
				<view class="cu-bar tabbar border-t-l-round border-t-r-round  bg-white padding-bottom-sm foot">
					<view class="margin-lr shadow-gray relative align-center flex bg-black round hidden h--100 flex-1 justify-center  padding-lr bottomBox"  style="margin-top:-40rpx" @click="submit">
						<tn-icon :icon="select ? 'add-fill':'write-fill'" size="50" class="text-white"></tn-icon>
						<text class="text-lg text-bold margin-left-sm">{{sub.account_id?'提交修改':'创建'}}</text>
					</view> 
				</view> 
			</view>  

			<view class="bottonBlock-lg"></view>
		</view>
	</view>
</template>

<script>
	export default {
		data() {
			return {
				StatusBar: this.StatusBar,
				CustomBar: this.CustomBar,
				userInfo:{},
				accountTypeIndex:2,
				accountTypeList:['微信','支付宝','银行卡'],
				account_image_list:[], 
				sub:{ 
					name:'',
					account_id:'',
					account_type:3,
					account:'',
					account_image:'',
					shop_id:'',
				}
			};
		},
		methods: { 
			
			
			async getaccount() {
				var params = { 
					account_id:this.sub.account_id,
					shop_id:this.sub.shop_id
				}
				let res = await this.zxj.get("account/getaccount", params); 
				var detail = res.data[0]; 
				this.sub.name = detail.name;
				this.sub.account_id = detail.id;
				this.sub.account_type = detail.account_type;
				this.sub.account = detail.account;
				this.sub.account_image = detail.account_image;
				this.sub.shop_id = detail.shop_id;
				
				this.account_image_list = detail.account_image?[detail.account_image]:'';
				this.accountTypeIndex = Number(detail.account_type) - 1;
			},
			accountTypeConfirm(e){
				this.accountTypeIndex = e.detail.value
				this.sub.account_type = Number(e.detail.value)+1
			},
			deleteImg(index,type = ''){
				if(type == 'account_image'){ 
					this.account_image_List.splice(index,1);
					this.sub.account_image = '';
				} 
			},
			uploadImg(type){
				uni.chooseImage({
					count: 1, // 默认9，设置图片的数量
					sizeType: ['original', 'compressed'], // 可以指定是原图还是压缩图，默认二者都有
					sourceType: ['album', 'camera'], // 可以指定来源是相册还是相机，默认二者都有
					success: (chooseImageRes) => {
						this.upload(chooseImageRes.tempFilePaths[0],type);
					},
					fail() {
						this.zxj.toast('选择失败');
						return;
					}
				}) 
			}, 
			async upload(temp,type=''){ 
				let res = await this.zxj.uploadFile('comm/upload',temp); 
				console.log(res)
				if(type == 'account_image'){
					this.sub.account_image = res
					this.account_image_list = [res];
				} 
			}, 
			
			async submit(){ 
				if(!this.sub.account_type){
					this.zxj.toast('请选择收款账号类型');
					return;
				}
				if(!this.sub.name){
					this.zxj.toast('请填写收款人姓名');
					return;
				}
				if(!this.sub.account){
					this.zxj.toast('请填写收款收款账号');
					return;
				} 
				 
				
				var res = await this.zxj.post('account/account_add',this.sub);
				this.zxj.toast(res.msg)
				setTimeout(function(){uni.navigateBack()},1200)
			}, 
		},
		onLoad(e) { 
			 
			if(e && e.account_id){
				this.sub.account_id = e.account_id;
				this.getaccount();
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
	.avatarBox{
		width: 168rpx;height:168rpx;min-width: 168rpx;min-height:168rpx
	}
</style>