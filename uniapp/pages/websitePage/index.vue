<template>
	<view>
		<view class=" z-index-999999 w--100 fixed  top-0 w--100" :style="{height:CustomBar+'px'}">
			<view class="flex  text-black align-center" :style="{height:CustomBar-StatusBar+'px',marginTop:StatusBar+'px'}"> 
				<view class="round bg-gray margin-left flex opacity-05 align-center justify-center" @click="goBack()" :style="{height:MenuButtonHeight+3+'px',width:MenuButtonHeight+3+'px'}"> 
					<tn-icon icon="left" size="46" class=""></tn-icon>
				</view> 
				 
			</view>
		</view>
		
		<scroll-view scroll-y class="page bg-white" @scroll='scroll'> 
			
			<view class="" v-if="content">
				<rich-text :nodes="content" class="text-justify " style="line-height:26px;"></rich-text> 
			</view>
			
			<view class="emptyBox fixed left-0 right-0 h--100 w--100 flex flex align-center justify-center column align-center column" style="top:200rpx" v-else>
				<image src="/static/empty.png"style='margin-top:-360rpx'></image>
				<text class="text-gray text-df" style="margin-top:-70rpx">~ 暂无相关内容 ~</text>
			</view>  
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
				scrollTop:0,
				websitepage_id:'',
				websitepage_name:'', 
				content:''
			};
		},
		methods: { 
			
			scroll(e){ 
				this.scrollTop = e.detail.scrollTop
			},  
			async getWebsitePageDetail(){
				var  params= {websitechannel_id : this.websitepage_id} 
				let res = await this.zxj.get('channel/getWebsitechannel',params); 
				if(res.data[0].content){
					this.content = this.zxj.processRichTextImages(res.data[0].content);  
				}
				
			},
			goBack(){
				uni.navigateBack()
			},
		}, 
		onLoad(e){
		 
		 	if(e && e.websitepage_id){
				this.websitepage_id = e.websitepage_id;
			}
			if(e && e.websitepage_name){
				this.websitepage_name = e.websitepage_name;
			} 
			 
			this.getWebsitePageDetail() 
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