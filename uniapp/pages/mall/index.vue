<template>
	<view>
		<view class="bg-white w--100" :style="{height:CustomBar+'px'}">
			<view class="flex z-index-999999 bg-white text-black align-center fixed top-0 w--100" :style="{height:CustomBar-StatusBar+'px',marginTop:StatusBar+'px'}"> 
					<view class="round relative flex align-center bg-gray margin-left-sm justify-center" :style="{width: MenuButtonHeight+4+'px',height:MenuButtonHeight+4+'px'}">
						<tn-icon icon="service-simple-fill" size="55" class="text-black"></tn-icon>
						<button open-type="contact" type="default" class="opacity-0 absolute w--100 h--100"></button>
					</view>
					<view class="round bg-gray margin-left-sm flex align-center" style="width:calc(100% - 165px)" :style="{height:MenuButtonHeight+4+'px'}">
						<input type="text" class="flex-1 text-df margin-left" :focus="searchFocus" @input="searchChange" confirm-type="search" @confirm='search' v-model='search_value' placeholder="输入搜索关键词..."/>
						<view class=""@click='search'>
							<tn-icon icon="search" size="40" top='-2rpx' class="margin-lr"></tn-icon> 
						</view>
					</view>
				</view>
			</view> 


		<scroll-view scroll-y class="page fixed bg-white" @scroll="scroll"  @scrolltolower="reachBottom"> 
			<view class="fixed bg-white z-index-999999 relative w--100 h-50" v-if='channelList && channelList.length>1'>
				<scroll-view scroll-x class="bg-white nav" scroll-with-animation :scroll-left="scrollLeft">
					<view class="cu-item relative text-black" v-for="(item,index) in channelList" :key="index" @tap="tabSelect" :data-index="index">
						<view class="round padding-lr" :class="index==tabcur?'cur bg-black':''">
							{{item}}
						</view> 
					</view>
				</scroll-view> 
				<view class="jbBox"></view>
			</view>
		 
			<view class="h-50" v-if='channelList && channelList.length>1'></view> 
			
			<view class="bg-white grid-2 column-gap-20 row-gap-20 margin-lr  margin-top-xs text-black"> 
				<view class="flex relative column hidden radius-24 bg-gray" @click="goProductDetail(item.id)" v-for="(item,index) in list" :key='index'>
					<view class="bg-img relative"  :style="{'background-image':'url('+item.images[0]+')'}" style="width:100%;height:335rpx">  
						<view class="absolute radius-30 hidden top-0 w--100 h--100 flex  align-center justify-center right-0" v-if="item.inventory == 0">
							<image src="/static/shouqing.png" style="width:90% !important;height:160rpx !important"></image>
						</view>
					</view>
					<view class="flex column padding-sm">
						<text class="text-df text-cut-2 titleBox">{{item.title}}</text>
						<view class="flex align-center margin-top-sm justify-between">
							<text class="text-price text-red text-xl text-bold">{{item.preferential_price}}</text> 	 
							<text class="text-gray text-sm">已售{{item.sales}}</text>
						</view>
					</view>
				</view> 
				 
			</view>
			
			
			<view class="flex margin-top text-gray justify-center opacity-06" v-if='!hasMore && list.length>0'>
				~ 没有更多了 ~
			</view>
			
			<view class="emptyBox left-0 right-0 w--100 flex flex align-center justify-center column align-center column" style="top:0" v-if='empty'>
				<image src="/static/empty.png"></image>
				<text class="text-gray text-df" style="margin-top:-70rpx">~ 暂无相关内容 ~</text>
			</view> 
			
			<view class="margin-top-xl radius-30 margin-lr hidden" v-if="config.ad && config.ad.ad_mall_footer && list.length>0">
			    <ad :unit-id="config.ad.ad_mall_footer" ad-type="video" ad-theme="white" bindload="adLoad" binderror="adError" bindclose="adClose"></ad>
			</view>
			
			<view class="bottonBlock-xl"></view>
		</scroll-view>
	</view>
</template>

<script>
	
	export default { 
		props:{ 
			config:''
		},
		data() {
			return {
				StatusBar: this.StatusBar,
				CustomBar: this.CustomBar, 
				MenuButtonWidth:this.MenuButtonWidth,
				MenuButtonHeight:this.MenuButtonHeight,
				bgColor:'#ffffff',
				current:0,
				scrollTop:0,
				tabcur:0, 
				scrollLeft: 0, 
				channel:[], 
				channelList:[], 
				channel_id:'',
				search_value:'',
				
				list:[],
				pageNo: 1,
				pageSize: 10,  
				hasMore:true,
				empty:false, 
			};
		},
		methods: {
			
			init(){
				this.list = [];
				this.pageNo = 1;
				this.hasMore = true;
				this.empty = false;
			},
			async getChannelList(){ 
				let res = await this.zxj.get('product/getChannelList'); 
				if(res.data.length>0){
					this.channel = res.data; 
					var channelList = [];
					res.data.forEach(function(item,index){
						channelList.push(item.name)
					})
					this.channelList = channelList;
				} 
			},
			searchChange(e){
				console.log(e)
				if(!e.detail.value){
					this.init()
					this.getProductList()
				}
			},
			search(){
				this.init()
				this.getProductList()
			},
			async getProductList(){
				var  params= {
					pageNo: this.pageNo,
					pageSize: this.pageSize, 
				}
				if(this.search_value){
					params.search_value = this.search_value;
				}
				if(this.channel_id){
					params.channel_id = this.channel_id;
				}
				let res = await this.zxj.get('product/getProductList',params); 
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
				this.getProductList(); 
			},
			tabSelect(e) {
				this.tabcur = e.currentTarget.dataset.index;
				this.scrollLeft = (e.currentTarget.dataset.index - 1) * 60;
				
				this.init()
				this.channel_id = this.channel[this.tabcur].id;
				this.getProductList();
			},
			swiperChnage(e){
				this.current = e.detail.current;
			},
			goProductDetail(e){
				this.zxj.href('/pages/productDetail/index?source=mall&product_id='+e);
			},  
			scroll(e){ 
				this.scrollTop = e.detail.scrollTop
			}, 
		}, 
		onPageScroll(e) {
		    this.handlePageScroll(e)
		},
		mounted() {
			this.init()
			this.channel_id= '';
			this.getChannelList()
		 	this.getProductList()
		},
		onShow() {
			console.log("success")
		}
	}
</script>

<style scoped> 
	.nav .cur{
		height:35px; 
		line-height: 35px; 
	}
	.nav .cu-item:first-child .cur{
		margin-left:30rpx
	}
	.nav .cu-item:last-child .cur{
		margin-right:30rpx
	}
	.nav .cu-item { 
	    margin: 0;
	    padding: 0;
	}
	.page { 
		height: 100vh; 
	} 
	.titleBox{
		height:80rpx;
	} 
	.coverBox{
		width:120rpx;
		height:120rpx;
	}
	.sticky{
		position: sticky;
		top: 60px;
		background: #fff;
	}
	.jbBox{
	  background: linear-gradient(to right, transparent, white);
	  width: 50rpx;
	  height: 100%;
	  position: absolute;
	  right: 0;
	  z-index: 9999;
	  top: 0;
	}
	
	.dot{
		background-color: #ffffff;
		opacity: 0.4;
		width: 10upx;
		height: 10upx;
		border-radius: 20upx;
		margin: 0 8upx !important;
	}
	.dot-cur{
	 	opacity: 1;
	 	width: 30upx;
	}
	.bgGray{
		background: rgba(255,255,255,.5);
	} 
</style>