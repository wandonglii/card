<template>
	<view>  
 
		<view class="bg-white w--100" :style="{height:CustomBar+'px'}">
			<view class="flex text-xl z-index-999999 bg-white text-black align-center margin-left fixed top-0 w--100" :style="{height:CustomBar-StatusBar+'px',marginTop:StatusBar+'px'}">
				<view class="bg-white text-gray flex align-center justify-between" :style="{width:'calc(100% - 120px)'}">
					
					<view class="bg-img" :style="{height:MenuButtonHeight+4+'px',width:'200rpx','background-image':'url('+websiteInfo.logo+')'}"></view>
					
					<!-- <view class="bg-gray round flex align-center justify-center" :style="{width: MenuButtonHeight+4+'px',height:MenuButtonHeight+4+'px'}">
						<tn-icon icon="qr-code-circle" size="55" class="text-black"></tn-icon>
					</view> -->
				</view>
			</view>
		</view> 
		<scroll-view scroll-y class="page fixed bg-white">
			 
			<view class="relative margin-lr margin-top-sm" v-if="websiteInfo.swiper && websiteInfo.swiper.length>0">
				<swiper class="screen-swiper radius-30 hidden square-dot"  :indicator-dots="true" :circular="true" :autoplay="true" interval="5000" duration="500" style="width:690rpx;height:400rpx;transform: translateY(0);">
					<swiper-item v-for="(item,index) in websiteInfo.swiper" :key="index" @click="goSwiperDetail(item.id,index)">
						<image :src="item.image" mode="aspectFill"></image> 
					</swiper-item>
				</swiper> 
			</view>
			
			<view class="flex margin-top align-center margin-lr" v-if='websiteInfo.notice && websiteInfo.notice.length>0'>
				<tn-icon icon='sound-fill'  size="40" class="text-black"></tn-icon>  
				<swiper class="flex-1 margin-left-sm flex align-center" circular vertical autoplay interval="3000" duration="500" style="height:50rpx"> 
					<swiper-item class="flex align-center" v-for="(item,index) in websiteInfo.notice" :key="index" @click="goNoticeDetail(item.id,index)">
						<view class="text-cut-1">{{item.title}}</view>
					</swiper-item> 
				</swiper>
			</view> 
			
			<view class="grid-2 column-gap-20 row-gap-20 margin-top margin-lr">
				<view class="bg-gray relative hidden radius-30 padding" :style="{'grid-row':index==0?'1 / 3':'','height':index>0?'158rpx':''}" @click="item.type == 2?goWebsitePage(item.id,item.name):goArticleList(item.id,item.name)" v-for="(item,index) in websitechannelList" :key='index'>
					<view class="flex column">
						<text class="text-bold text-lg">{{item.name}}</text>
						<tn-icon icon="right-circle-simple-fill" size="40" class="text-gray margin-top-xs"></tn-icon>
					</view> 
					<view class="absolute right-0 bottom-0 iconT w--100 flex" :class="index>0?' justify-end':' justify-center'" style="transform: unset;">
						<image :src="item.image" class="iconItem" :class="'iconItem_'+index"></image>
					</view>
				</view>  
			</view> 
			
			<template v-if='cardList.length>0 && websiteInfo.enterprise_staff == 1'>
			<view class="flex margin-top align-center justify-between">
				<view class="flex align-center padding-left text-bold text-black">
					<tn-icon icon="my-job-fill" class="" size="40"></tn-icon>
					<text class="margin-left-sm text-lg">优秀员工</text>
				</view>
				<view class="flex text-gray align-center margin-right-sm" v-if='cardList.length>0' @click="goStaffList">
					<text class="margin-right-xs">更多</text>
					<tn-icon icon="right" class="" size="35"></tn-icon>
				</view>
			</view>
			 
			<scroll-view class="scroll-view_H" scroll-x="true" >
				<view class="margin-lr">
					<view class="bg-white scroll-view-item_H  margin-top text-black" :class="index > 0 ?'margin-left-sm':''" v-for="(item,index) in cardList" :key='index' @click="goCard_staff(item.id)" >
						<view class="flex column hidden padding-lg radius-30 bg-gray" :class="index == cardList.length-1?'margin-right':''">
							<view class="bg-img round solids" :style="{backgroundImage: 'url('+item.images[0]+')'}" style="width:220rpx;height:220rpx"> 
							</view>
							<view class="flex column align-center margin-top-sm">
								<text class="text-df text-cut-1 text-bold titleBox">{{item.name}}</text>
								<text class="text-sm margin-top-xxs text-cut-1 text-gray">{{item.position}}</text>
								<view class="flex justify-center margin-top">
									<view class="flex bg-black shadow-gray round padding-lr-lg padding-tb-sm text-gray align-center">
										<tn-icon icon="tel-circle-fill" size="30"></tn-icon>
										<text class="margin-left-xs text-sm">联系他</text>
									</view>
								</view>
							</view>
						</view> 
						 
					</view>
				</view>
			</scroll-view> 
			</template>
			
			<template v-if='productList.length>0 && config.mall_status == 1'>
			<view class="flex margin-top align-center justify-between">
				<view class="flex align-center padding-left text-bold text-black">
					<tn-icon icon="buy-fill"  class="" size="40"></tn-icon>
					<text class="margin-left-sm text-lg ">产品推荐</text>
				</view>
				<view class="flex text-gray align-center margin-right-sm" @click='goMall'>
					<text class="margin-right-xs">更多</text>
					<tn-icon icon="right" class="" size="35"></tn-icon>
				</view>
			</view>
			
			<view class="bg-white grid-2 column-gap-20 row-gap-20 margin-lr margin-top text-black"> 
				<view class="flex column hidden radius-30 bg-gray" @click="goProductDetail(item.id)" v-for="(item,index) in productList" :key='index'>
					<view class="bg-img relative"  :style="{'background-image':'url('+item.images[0]+')'}" style="width:100%;height:335rpx">  
						<view class="absolute radius-30 hidden top-0 w--100 h--100 flex  align-center justify-center right-0" v-if="item.inventory == 0">
							<image src="/static/shouqing.png" style="width:90% !important;height:160rpx !important"></image>
						</view>
					</view>
					<view class="flex column padding-sm flex-1 justify-between">
						<text class="text-df text-cut-2 titleBox">{{item.title}}</text>
						<view class="flex align-center margin-top-sm justify-between">
							<text class="text-price text-red text-xl text-bold">{{item.preferential_price}}</text> 	
							<text class="text-gray text-sm">已售{{item.sales}}</text> 
						</view>
					</view>
				</view> 
				 
			</view>
			</template>
			
			<template v-if='articleList.length>0'>
			<view class="flex margin-top align-center justify-between">
				<view class="flex align-center padding-left text-bold text-black">
					<tn-icon icon="inventory-fill" top='2rpx' class="" size="45"></tn-icon>
					<text class="margin-left-sm text-lg ">资讯动态</text>
				</view>
			</view> 
			<view class="margin-top grid row-gap-30 radius-30 padding margin-lr bg-gray" >
			<view class="flex align-center" v-for="(item,index) in articleList" :key="index" @click="goDetail(item.id)"> 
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
			<view class="flex justify-center margin-top">
				<view class="flex bg-black round shadow-gray padding-lr-xl padding-tb-sm text-gray align-center" @click="goArticleList(articleList[0].websitechannel_id,articleList[0].channel_name)">
					<text class="margin-right-xxs">查看更多</text>
					<tn-icon icon="right-circle-simple-fill" class="margin-left" size="30"></tn-icon>
				</view>
			</view> 
			</template>
			
			<view class="margin-top-xl radius-30 margin-lr hidden" v-if="config.ad && config.ad.ad_website_footer">
			    <ad :unit-id="config.ad.ad_website_footer" ad-type="video" ad-theme="white" bindload="adLoad" binderror="adError" bindclose="adClose"></ad>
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
				cardList:[],
				articleList:[],
				productList:[],
				websitechannelList:[],
				websiteInfo:''
			};
		},
		methods: {
			goSwiperDetail(id,index){
				var swiperInfo = this.websiteInfo.swiper;
				if(swiperInfo.length> 0 && swiperInfo[index].href){
					this.zxj.href(swiperInfo[index].href);
				}
			},
			goNoticeDetail(id,index){
				var noticeInfo = this.websiteInfo.notice;
				if(noticeInfo.length> 0 && noticeInfo[index].content){
					this.zxj.href('/pages/detail/index?notice_id='+id);
				}
			},
			async getWebsiteInfo(){ 
				let res = await this.zxj.get('website/getWebsiteInfo'); 
				this.websiteInfo = res.data; 
			},
			goMall(){
				this.$emit('changePage',{page:'mall'});
			},
			async getWebsitechannel(){
				var  params= {
					pageSize:4, 
					isrecommend:1
				}
				let res = await this.zxj.get('channel/getWebsitechannel',params); 
				if(res.data.length>0){
					this.websitechannelList = this.websitechannelList.concat(res.data); 
				} 
			},
			async getProductList(){
				var  params= {
					pageSize:4, 
					isrecommend:1
				}
				let res = await this.zxj.get('product/getProductList',params); 
				if(res.data.length>0){
					this.productList = this.productList.concat(res.data); 
				} 
			},
			async getArticleList(){
				var  params= {
					pageSize:3, 
					isrecommend:1
				}
				let res = await this.zxj.get('article/getArticleList',params); 
				if(res.data.length>0){
					this.articleList = this.articleList.concat(res.data); 
				}   
			},
			async getCardList(){ 
				var  params= {
					pageSize:10, 
					isrecommend:1
				}
				let res = await this.zxj.get('card/getCardList',params); 
				if(res.data.length>0){
					this.cardList = this.cardList.concat(res.data); 
				}   
			},
			goProductDetail(e){
				this.zxj.href('/pages/productDetail/index?source=website&product_id='+e);
			}, 
			goDetail(e){
				this.zxj.href('/pages/detail/index?news_id='+e);
			},
			goStaffList(e){
				this.zxj.href('/pages/staffList/index');
			}, 
			
			goCard_staff(e){ 
				this.zxj.href('/pages/card_staff/index?share_card_id='+e);
			}, 
			goArticleList(websitechannel_id,websitechannel_name){ 
				this.zxj.href('/pages/articleList/index?websitechannel_id='+websitechannel_id+'&websitechannel_name='+websitechannel_name);
			}, 
			goDetail(e){ 
				this.zxj.href('/pages/detail/index?article_id='+e);
			}, 
			goWebsitePage(websitepage_id,websitepage_name){
				this.zxj.href('/pages/websitePage/index?websitepage_id='+websitepage_id+'&websitepage_name='+websitepage_name);
			},
		}, 
		mounted() { 
			console.log(this.config)
			this.getWebsiteInfo()
			this.getWebsitechannel()
		 	this.getCardList()
			this.getArticleList()
			this.getProductList()
		},
		onShow() {
			console.log("success")
		}
	}
</script>

<style scoped> 
	
	.page { 
		height: 100vh; 
	}
	.iconItem{
		width:160rpx;
		height:160rpx;
	}
	.iconItem_0{
		width:230rpx;
		height:230rpx;
	}
	.iconT{
	} 
	.scroll-view_H {
		white-space: nowrap;
		width: 100%;
	}
	.scroll-view-item_H {
		display: inline-block; 
	}
	 
</style>