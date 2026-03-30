<template>
	<view> 
		<scroll-view scroll-y class="page fixed bg-white"scroll-y  @scrolltolower="reachBottom">
			<cu-custom bgColor="bg-white" :isBack="true">
				<view slot="content" class="text-lg text-black text-bold" >访问明细</view>
			</cu-custom>
			
			<view class="margin-top-sm"></view>
			 
			
			<view class="grid margin-lr-sm margin-top column-gap-20">
				<view class="bg-gray flex align-center hidden radius-20 w--100 margin-bottom-sm"  v-for="(item,index) in list" :key="index"> 
					<view class="padding flex-1"> 
						<view class="flex justify-between align-center">
							<view class="text-black text-df"> 
								<text class="text-bold">{{item.name||'微信用户'}}</text> 
								<text class=" margin-left-xs">在</text> 
								<text class="margin-lr-xs">{{item.createtime}}</text>
								<text class="text-bold">{{item.info}}</text>
							</view> 
						</view> 
						 
						<!-- <view class="flex margin-top radius-12 bg-white padding-sm raidus-20 justify-between align-center">
							<view class="text-gray text-df">
								阿基拉可视对讲发了开始打飞机
							</view> 
							<tn-icon icon="right-circle-simple-fill" size="40" class="text-black"></tn-icon>
						</view> -->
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
			
			
			
			<view class="flex footbar justify-center" v-if="!empty && source == 'mycustomer'">
				<view class="cu-bar tabbar border-t-l-round border-t-r-round  bg-white padding-bottom-sm foot">
					<view class="margin-lr shadow-gray relative align-center flex bg-black round hidden h--100 flex-1 justify-center  padding-lr bottomBox"  style="margin-top:-40rpx" @click="callCustomer">
						<tn-icon icon="tel-circle-fill" size="50" class="text-white"></tn-icon>
						<text class="text-lg text-bold margin-left-sm">联系客户</text>
					</view> 
				</view> 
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
				source:'mycustomer',
				from_user_id:'',
				userInfo:'',
				
				pageNo: 1,
				pageSize:20, 
				list: [], 
				hasMore:true,
				empty:false 
			};
		},
		methods: {  
			callCustomer(){
				var that = this;
				var phone = that.list[0].phone;
				if(!phone){
					that.zxj.toast('此客户未上传手机号');
					return;
				} 
							 
				uni.makePhoneCall({
					phoneNumber: phone+'', // 电话号码
					success: function() { 
						console.log('拨打电话成功');
					},
					fail: function(err) {
						console.log('拨打电话失败：', err);
					}
				});
			},
			async getStatistics() {
				var params = {
					pageNo: this.pageNo,
					pageSize: this.pageSize,
					from_user_id : this.from_user_id,
					to_user_id : this.userInfo.id?this.userInfo.id:'',
					source:this.source
				}
				let res = await this.zxj.get("statistics/getStatistics", params); 
			 
				res.data.forEach(function(value,index){
					value.disabled = false
				}) 
				this.list = this.list.concat(res.data)  
				this.empty = res.data.length == 0 && this.pageNo ==1 ? true : false;
				this.hasMore = res.data.length < this.pageSize ? false :true;
			}, 
			reachBottom() {
				if(this.hasMore){
					this.pageNo = this.pageNo + 1
					this.getStatistics();
				}
			},  
		}, 
		onLoad(e) { 
			this.userInfo = uni.getStorageSync('userInfo'); 
			if(e && e.from_user_id){
				this.from_user_id = e.from_user_id;
			}
			if(e && e.source){
				this.source = e.source;
			}
		},
		onShow() {
			this.getStatistics()
		}
	}
</script>

<style scoped> 
	
	.page { 
		height: 100vh; 
	}  
</style>