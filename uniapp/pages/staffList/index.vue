<template>
	<view>
		<scroll-view scroll-y class="page bg-white"  @scrolltolower="reachBottom">
			<cu-custom bgColor="bg-white" :isBack="true"><view slot="content" class="text-black text-lg text-bold ">员工列表</view></cu-custom>
			
			<view class="margin-top-sm"></view>
			
			<view class="margin-lr grid row-gap-30">
				<view class="bg-white text-black" v-for="(item,index) in list" :key='index' @click="goCard(item.id)"  >
					<view class="flex align-center hidden padding radius-30 bg-gray">
						<view class="bg-img w-130 h-130 round solids" :style="{backgroundImage: 'url('+item.images[0]+')'}"> 
						</view>
						<view class="flex justify-between flex-1 align-center margin-left">
							<view class="flex column">
								<text class="text-lg text-cut-1 text-bold titleBox">{{item.name}}</text>
								<text class="text-sm margin-top-xs text-cut-1 text-gray">{{item.position}}</text>
							</view>
							<tn-icon icon="right" class="text-gray" size="40"></tn-icon>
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
				
				list:[],
				pageNo: 1,
				pageSize: 10,  
				hasMore:true,
				empty:false,    
			};
		},
		methods: {  
			async getCardList(){
				var  params= {
					pageNo: this.pageNo,
					pageSize: this.pageSize, 
				}
				let res = await this.zxj.get('card/getCardList',params); 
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
				this.getCardList(); 
			},
			goCard(e){ 
				this.zxj.href('/pages/card_staff/index?share_card_id='+e);
			},  
		}, 
		onReady() {
		 	
		 },
		onShow() {
			this.list = [];
			this.pageNo= 1;
			this.hasMore=true;
			this.empty=false; 
			this.getCardList()
		}
	}
</script>

<style scoped> 
	
	.page { 
		height: 100vh; 
	} 
	 
</style>