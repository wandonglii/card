<template>
	<view>
		<scroll-view scroll-y class="page bg-white" @scrolltolower="reachBottom">
			<cu-custom bgColor="bg-white" :isBack="true"><view slot="content" class="text-black text-lg text-bold ">资讯动态</view></cu-custom>  
			
			<view class="margin-top grid  row-gap-30  margin-lr " >
			<view class="flex align-center radius-30  padding bg-gray" v-for="(item,index) in list" :key="index" @click="goDetail(item.id)"> 
				<view class="bg-img radius-20" :style="{'background-image':'url('+item.cover_image+')','height':'180rpx','width':'180rpx','min-width':'180rpx'}"></view>
				<view class="hidden flex h--100 flex-1 justify-between column relative margin-left"> 
					<view class="text-cut-2 text-lg text-black relative"><text class='text-xs bg-red radius margin-right-xs absolute left-0 margin-top-xxs' style='padding:4rpx 6rpx;' v-if='item.isrecommend'>推荐</text><text :class="item.isrecommend?'margin-left-xl padding-left-xs':''">{{item.title}}</text>  </view>
					<view class="flex text-gray text-sm margin-top align-center justify-between">
						<view class="flex align-center">
							<text>{{item.createtime}}</text>
						</view>
						<view class="flex align-center text-black">
							<tn-icon icon="eye" class="margin-right-xs" size="30"></tn-icon>
							<text class="text-sm">{{item.views}}</text>
						</view>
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
				 
				websitechannel_name:'',
				websitechannel_id:''
			};
		},
		methods: {  
			init(){
				this.list = [];
				this.pageNo = 1;
				this.hasMore = true;
				this.empty = false;
			},
			async getNews(){
				var  params= {
					pageNo: this.pageNo,
					pageSize: this.pageSize, 
				}
				if(this.websitechannel_id){
					params.websitechannel_id = this.websitechannel_id;
				}
				let res = await this.zxj.get('article/getNews',params); 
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
				this.getNews(); 
			},
			 
			goDetail(e){ 
				this.zxj.href('/pages/detail/index?news_id='+e);
			},  
		}, 
		onLoad(e){
		 	 
		},
		onShow() {
			this.init();
			this.getNews() 
		}
	}
</script>

<style scoped> 
	
	.page { 
		height: 100vh; 
	} 
	 
</style>