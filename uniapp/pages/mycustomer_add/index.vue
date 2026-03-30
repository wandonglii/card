<template>
	<view>
		<view class="bg-white">
			<view class="bg-white text-lg">
				<cu-custom bgColor="bg-white" :isBack="true"><view slot="content" class="text-black text-bold ">添加客户</view></cu-custom>
			</view> 
			
			<view class="flex padding-lr margin-top-xl column text-black">
				<view class="flex column">
					<view class="flex align-center">
						<text class="text-bold text-lg">姓名</text>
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
					</view>
				</view>
				<view class="flex column margin-top">
				 	<view class="flex align-center">
				 		<text class="text-bold text-lg">客户标签</text><text class="text-red margin-left-xs m-t">*</text>
				 	</view>
				 	<view class="bg-gray flex align-center justify-between radius-24 h-100 padding-lr margin-top">
				 		<picker @change="bindPickerChange" :value="tagsIndex" class="w--100 text-lg" :range="customertagsPicker">
							<view class="flex align-center flex-1 justify-between">
								<view class="text-black opacity-05" v-if="tagsIndex ==''">请选择客户标签</view>
								<view class="" v-else>
									{{customertagsPicker[tagsIndex]}}
								</view>
								<tn-icon icon="right" class="text-gray" size="40"></tn-icon> 
							</view>
						</picker>
				 	</view>
				</view> 
				<view class="flex column margin-top">
					<view class="flex align-center">
						<text class="text-bold text-lg">跟进信息</text> 
					</view>
					<view class="bg-gray flex align-center radius-24 padding margin-top">
						<textarea  placeholder="请输入跟进信息..." v-model="sub.customerfollowup_content" class="w--100 text-lg"></textarea>
					</view>
				</view>  
			</view> 
 
			
			<view class="flex footbar justify-center">
				<view class="cu-bar tabbar border-t-l-round border-t-r-round  bg-white padding-bottom-sm foot">
					<view class="margin-lr shadow-gray relative align-center flex bg-black round hidden h--100 flex-1 justify-center  padding-lr bottomBox"  style="margin-top:-40rpx" @click="submit"> 
						<text class="text-lg text-bold margin-left-sm">提交</text>
					</view> 
				</view> 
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
				tagsIndex: '',
				system:'',
				customertagsList:[],
				customertagsPicker:[],
				sub:{ 
					customerfollowup_content :'', 
					phone :'', 
					name:'',
					customertags_id:''
				}
			};
		},
		methods: {
			bindPickerChange(e){ 
				this.tagsIndex = e.detail.value;
				this.sub.customertags_id = this.customertagsList[this.tagsIndex].id; 
			},  
			async getCustomertags(){ 
				let res = await this.zxj.get('channel/getCustomertags'); 
				if(res.data.length>0){
					this.customertagsList = res.data; 
					var tags = [];
					res.data.forEach(function(item,index){
						tags.push(item.name)
					})
					this.customertagsPicker = tags;
				}    
			},
			async submit(){  
				if(!this.sub.phone){
					this.zxj.toast('请输入手机号');
					return;
				}  
				if(!this.sub.customertags_id){
					this.zxj.toast('请选择客户标签');
					return;
				}  
				var res = await this.zxj.post('customer/mycustomer_add',this.sub);
				uni.setStorageSync('customertags_index',this.tagsIndex)
				this.zxj.toast('提交成功');
				await this.zxj.sleep(); 
				this.zxj.back();
			},
		},
		onReady() { 
		},
		async onShow() { 
			await this.getCustomertags()  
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