<template>
	<view>
		<scroll-view scroll-y class="page bg-white" @scroll='scroll'>
			<cu-custom bgColor="bg-white" :isBack="true"><view slot="content" class="text-black text-lg text-bold text-cut-1">{{scrollTop > CustomBar? detail.title:''}}</view></cu-custom>
			
			<view class="radius-30 margin-lr margin-top">
				<view class="text-black text-xl text-bold">
					{{detail.title}}
				</view>
				<view class="flex margin-top-xs justify-between align-center" v-if="!notice_id">
					<text class="margin-right text-sm text-gray">{{detail.createtime}}</text>
					<view class="flex align-center text-black">
						<tn-icon icon="eye" class="margin-right-xs" size="30"></tn-icon>
						<text class="text-sm">{{detail.views}}</text>
					</view>
				</view>
				<view class="solid-top margin-top padding-top" >
					<rich-text :nodes="detail.content" class="text-justify " style="line-height:26px;"></rich-text> 
				</view>
			</view>
			
			<view class="margin-top radius-30 margin-lr hidden" v-if="config.ad && config.ad.ad_detail_footer">
			    <ad :unit-id="config.ad.ad_detail_footer" ad-type="video" ad-theme="white" bindload="adLoad" binderror="adError" bindclose="adClose"></ad>
			</view>
			
			<!-- <template v-if="(!notice_id && article_id != articleList[0].id) || articleList.length>1">
			<view class="flex margin-top align-center justify-between">
				<view class="flex align-center padding-left text-bold text-black">
					<tn-icon icon="inventory-fill" top='2rpx' class="" size="45"></tn-icon>
					<text class="margin-left-sm text-lg ">资讯推荐</text> 
				</view>
				<view class="flex text-gray align-center margin-right-sm" @click="goArticleList">
					<text class="margin-right-xs">更多</text>
					<tn-icon icon="right" class="" size="35"></tn-icon>
				</view>
			</view> 
			<view class="margin-top grid row-gap-30 radius-30 padding margin-lr bg-gray">
				<view class="flex align-center" v-for="(item,index) in articleList" :key="index" @click="goNewsDetail(item.id)" v-if="item.id != article_id"> 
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
			</template> -->
			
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
				type:'', 
				websitechannel_id:'',
				article_id:'',
				news_id:'',
				notice_id:'',
				detail:'',
				scrollTop:0,
				articleList:[],
				source:'',
				config:''
			};
		},
		methods: { 
			async getMoreList(){
				var that = this;
				var  params= { 
					pageSize:3,  
				} 
				if(that.news_id){ 
					var url = 'article/getNews'
				}
				if(that.article_id){
					var url = 'article/getArticleList'; 
					params.websitechannel_id = that.websitechannel_id
				} 
				let res = await that.zxj.get(url,params); 
				
				if(res.data.length>0){
					
					var arr = [];
					res.data.forEach(function(item,index){
						if(that.news_id && item.id != that.news_id){
							arr.push(item)
						}
						if(that.article_id && item.id != that.article_id){
							arr.push(item)
						}
					})
					if(arr.length>0){
						that.articleList = that.articleList.concat(arr); 
					}
					
				}   
			},
			goArticleList(e){
				this.zxj.href('/pages/articleList/index');
			}, 
			scroll(e){
				this.scrollTop = e.detail.scrollTop
			},
			
			goNewsDetail(e){
				this.zxj.href('/pages/detail/index?news_id='+e);
			},
			async getArticleDetail(){
				var  params= {}
				
				if(this.news_id){
					var url = 'article/getNews';
					params.news_id = this.news_id
				}
				if(this.article_id){
					var url = 'article/getArticleList'
					params.article_id = this.article_id;
				}
				if(this.notice_id){
					var url = 'website/getNotice'
					params.notice_id = this.notice_id;
				}
				let res = await this.zxj.get(url,params);  
				res.data[0].content = this.zxj.processRichTextImages(res.data[0].content);
				this.detail = res.data[0] 
			},
			async getConfig(){
				let res = await this.zxj.get('comm/config'); 
				this.config = res.data 
			},
		}, 
		onLoad(e){
			if(e && e.source){
				this.source = e.source;
			}
		 	if(e && e.article_id){
				this.article_id = e.article_id;
			}
			if(e && e.news_id){
				this.news_id = e.news_id;
			}
		 	if(e && e.websitechannel_id){
				this.websitechannel_id = e.websitechannel_id;
			}
		 	if(e && e.notice_id){
				this.notice_id = e.notice_id;
			}
			this.getConfig();  
			this.getArticleDetail()
			
		},
		onShow() {
			console.log("success")
		},
		// //发送给微信好友
		// // path,imageUrl,title,desc = '',params=''
		// onShareAppMessage(res) { 
		// 	return this.zxj.shareInfo('/pages/detail/index?article_id=234234');
		// },
		// //分享到朋友圈
		// onShareTimeline(res) {  
		// 	// return this.zxj.shareInfo();
		// },
	}
</script>

<style scoped> 
	
	.page { 
		height: 100vh; 
	} 
	 
</style>