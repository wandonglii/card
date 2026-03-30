<template>
	<view>
		<scroll-view scroll-y class="page bg-white" @scrolltolower="reachBottom">
			<view class="bg-white">
				<cu-custom bgColor="bg-white" :isBack='true'>
					<view slot="content" class="text-bold text-black text-lg">建议反馈</view>
				</cu-custom>
			</view>
			 
			 <view class="bg-gray radius-24 padding margin-lr margin-top"> 
				<textarea v-model="sub.content" class="w--100" style='height:400rpx' count maxlength='500' :disableDefaultPadding="true" placeholderStyle="color: #808080" placeholder="欢迎对本系统提出宝贵的反馈或建议..."></textarea> 
			 	 
			 </view>  
			<view class="flex margin-lr  column margin-top-lg round bg-black hidden">
				<view class="text-lg align-center padding-tb text-bold flex justify-center text-white" @click="submit">提交</view>
			</view>
			 
			<template v-if="list.length>0">
			<view class="flex align-center margin-top-xl margin-lr text-bold text-black">
				<text class="margin-left-xs text-lg ">我提交的</text>
			</view> 
			 
			<view class="bg-gray padding radius-24 margin-lr hidden margin-top"   v-for="(item,index) in list" :key="index" @click="change(index)">
				<view class=" flex justify-between align-center">
					<view class="flex align-center text-cut-1 flex-1">
						<text class="text-sm bg-white margin-right-sm radius" :class="item.reply_content?'text-black':'text-gray'" style="padding:4rpx 8rpx;min-width:80rpx;text-align: center;" v-if="!item.reply_content">{{item.reply_content?'已答复':'待答复'}}</text>
						<text class="text-black text-cut-1">{{item.title}}asdf asdfasdf asdfasdfas fasasfsadfasf</text>
					</view>
					<tn-icon icon="down" :class="item.disabled?'rotate':''" size="35" top='-2rpx' class="margin-left text-gray transition"></tn-icon> 
				</view>
				<view class="transition text-justify" :class="item.disabled?'margin-top':''" :style="{height:item.disabled?'auto':'0',overflow: 'hidden'}">
					<rich-text class="break-word" :nodes='item.content'></rich-text>
					<view class="margin-top bg-white padding-sm" v-if="item.reply_content">
						<view class="text-gray  margin-bottom-sm">
							平台回复：
						</view>
						<rich-text class="break-word text-black" :nodes='item.reply_content'></rich-text>
					</view>
				</view>
			</view>  
			<view class="flex margin-top text-gray justify-center opacity-06" v-if='!hasMore && list.length != 0'>
				~ 没有更多了 ~
			</view> 
			</template> 
			
			 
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
				msg:'',
				sub:{
					content:''
				},
				pageNo: 1,
				pageSize: 10, 
				list: [], 
				hasMore:true,
				empty:false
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
				var res = await this.zxj.post('system/addFeedback',this.sub);
				this.sub.content = ''
				this.zxj.toast(res.msg); 
				
				this.init()
				this.getFeedback()
			},
			change(index) {
				let item = this.list[index];
				this.list.forEach(function(item,i){
					if(index == i){
						item.disabled = !item.disabled
					}else{
						item.disabled = false;
					}
				}) 
			},
			async getFeedback() {
				var params = {
					pageNo: this.pageNo,
					pageSize: this.pageSize
				}
				let res = await this.zxj.get("system/getFeedback", params); 
			 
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
					this.getFeedback();
				}
			}, 
		}, 
		onReady() {
		 	
		 },
		onShow() {
			this.getFeedback()
		}
	}
</script>

<style> 
	::v-deep .u-textarea{
		height:600rpx
	}
	.page { 
		height: 100vh; 
	} 
	.transition{transition: .5s;}
	.rotate{transform: rotate(180deg);}
	.break-word{word-wrap: break-word;}
</style>