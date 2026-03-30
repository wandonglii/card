<template>
	<view>
		<scroll-view scroll-y class="page fixed bg-white" @scrolltolower="reachBottom">
			<view class="bg-white">
				<cu-custom bgColor="bg-white" :isBack='true'>
					<view slot="content" class="text-bold text-black text-lg">使用帮助</view>
				</cu-custom>
			</view>
			
			<view class="margin-top-lg margin-lr">
				<view class="bg-gray padding radius-24 hidden margin-bottom"   v-for="(item,index) in list" :key="index" @click="change(index)"> 
					<view class=" flex justify-between align-center">
						<text class="text-black text-cut-1">{{item.title}}</text>
						<tn-icon icon="down" :class="item.disabled?'rotate':''" size="35" top='-2rpx' class="margin-left text-gray transition"></tn-icon> 
					</view>
					<view class="transition text-justify" :class="item.disabled?'margin-top':''" :style="{height:item.disabled?'auto':'0',overflow: 'hidden'}">
						<rich-text class="" :nodes='item.content'></rich-text>
					</view>
				</view>  
			</view>
			
			
			<view class="flex margin-top text-gray justify-center opacity-06" v-if='!hasMore && list.length != 0'>
				~ 没有更多了 ~
			</view>
			
			<view class="emptyBox flex align-center column top-0"  v-if='empty'>
				<img src="/static/empty.png" class="w--100">
				<text class="opacity-03 text-gray text-df">~ 暂无相关内容 ~</text>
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
				pageNo: 1,
				pageSize: 20, 
				list: [], 
				hasMore:true,
				empty:false
			};
		},
		methods: {  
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
			async getHelp() {
				var params = {
					pageNo: this.pageNo,
					pageSize: this.pageSize
				}
				let res = await this.zxj.get("system/gethelp", params); 
			 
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
					this.getHelp();
				}
			}, 
		}, 
		onReady() {
		 	
		 },
		onShow() {
			this.getHelp()
		}
	}
</script>

<style scoped> 
	
	.page { 
		height: 100vh; 
	} 
	.transition{transition: .5s;}
	.rotate{transform: rotate(180deg);}
</style>