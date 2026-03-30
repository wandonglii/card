<template>
	<view>
		<scroll-view scroll-y class="page fixed bg-white"scroll-y  @scrolltolower="reachBottom">
			<cu-custom bgColor="bg-white" :isBack="true">
				<view slot="content" class="text-lg text-black text-bold" >跟进记录</view>
			</cu-custom>
			
			<view class="margin-top-sm"></view>
			 
			
			<view class="grid margin-lr-sm margin-top column-gap-20">
				<view class="bg-gray flex align-center hidden radius-20 w--100 margin-bottom-sm" v-for="(item,index) of list" :key="index"> 
					<view class="padding flex-1">  
						<view class="text-black text-lg text-justify">
							<rich-text :nodes="item.content"></rich-text>
						</view>
						<view class="flex text-gray justify-between margin-top-sm align-center">
							<text class="">{{item.createtime}}</text>  
						</view>  
					</view> 
				</view> 
			</view> 
			 
			<view class="flex margin-top text-gray justify-center opacity-06" v-if='!hasMore && list.length>0'>
				~ 没有更多了 ~
			</view>
			
			<view class="emptyBox fixed left-0 right-0 h--100 w--100 flex flex align-center justify-center column align-center column" style="top:200rpx" v-if='empty'>
				<image src="/static/empty.png"style='margin-top:-360rpx'></image>
				<text class="text-gray text-df" style="margin-top:-70rpx">~ 暂无相关内容 ~</text>
			</view> 
			
			
			
			<view class="flex footbar justify-center">
				<view class="cu-bar tabbar border-t-l-round border-t-r-round  bg-white padding-bottom-sm foot">
					<view class="margin-lr shadow-gray relative align-center flex bg-black round hidden h--100 flex-1 justify-center  padding-lr bottomBox"  style="margin-top:-40rpx" @click="modalName = 'Modal'">
						<tn-icon icon="add-fill" size="50" class="text-white"></tn-icon>
						<text class="text-lg text-bold margin-left-sm">添加跟进记录</text>
					</view> 
				</view> 
			</view> 
			
			<view class="bottonBlock"></view>
		</scroll-view>
		
		<view class="cu-modal" :class="modalName=='Modal'?'show':''" @click="closePop">
			<view class="cu-dialog bg-white" @click.stop="">
				<view class="cu-bar bg-white justify-end" style="border-top-left-radius: 40rpx;border-top-right-radius: 40rpx;">
					<view class="content text-bold text-black">添加跟进信息</view>
					<view class="action" @tap="closePop">
						<text class="cuIcon-close text-red"></text>
					</view>
				</view>
				<view class="padding-lr-lg padding-bottom-lg">
					<textarea name="content" v-model="content" maxlength="-1" placeholder="请输入跟进信息......" id="" class="padding w--100 bg-gray text-left text-lg radius-30"></textarea>
					<view class="margin-top shadow-gray relative align-center flex bg-black round hidden h-100 flex-1 justify-center  padding-lr" @click="submit"> 
						<text class="text-lg text-bold">提交</text>
					</view> 
				</view>
				
				<view class="absolute bottom-0 w--100"
					style="height:50px;line-height:50px;margin-bottom:-50px;color:#ffffff;" @click="closePop">
					<tn-icon icon="close-fill" size="70"></tn-icon>
				</view>
			</view>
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
				modalName:'',
				customer_id:'',
				content:'',
				
				pageNo: 1,
				pageSize: 10,  
				hasMore:true,
				empty:false,   
				list: [], 
			};
		},
		methods: { 
			
			init(){
				this.list = [];
				this.pageNo = 1;
				this.hasMore = true;
				this.empty = false;
			},
			async submit(){
				if(!this.content){
					this.zxj.toast('请输入跟进信息');
					return;
				}
				if(!this.customer_id){
					this.zxj.toast('参数错误');
					return;
				}
				var  params= {
					content: this.content,
					customer_id: this.customer_id, 
				}  
				let res = await this.zxj.post('customer/customerfollowup_add',params);
				this.zxj.toast(res.msg);
				await this.zxj.sleep();
				this.closePop();
				this.init();
				this.getCustomerfollowup(); 
			},
			closePop(){
				this.modalName = '';
				this.content = ''
			},
			async getCustomerfollowup(){
				var  params= {
					pageNo: this.pageNo,
					pageSize: this.pageSize, 
				} 
				if(this.customer_id){
					params.customer_id = this.customer_id
				} 
				let res = await this.zxj.get('customer/getCustomerfollowup',params); 
				if(res.data.length>0){
					this.list = this.list.concat(res.data); 
				}    
				this.empty = res.data.length == 0 && this.pageNo ==1 ? true : false;
				this.hasMore = res.data.length < this.pageSize ? false :true;
			},
			reachBottom() {
				if(!this.hasMore){  
					return false; 
				}
				this.pageNo = this.pageNo + 1
				this.getCustomerfollowup(); 
			},
		}, 
		onLoad(e) {
			if(e && e.customer_id){
				this.customer_id = e.customer_id
			}else{
				this.zxj.toast('参数错误');
				return;
			}
		},
		onShow() {
			this.getCustomerfollowup()
		}
	}
</script>

<style scoped> 
	
	.page { 
		height: 100vh; 
	} 
	.cu-dialog {
		overflow: unset;
		border-radius: 40rpx;
	}
</style>