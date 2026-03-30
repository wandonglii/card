<template>
	<view>  
		<scroll-view scroll-y class="page fixed bg-white" @scrolltolower="reachBottom">   
			<view class="bg-white text-lg">
				<cu-custom bgColor="bg-white" :isBack="true"><view slot="content" class="text-black text-bold ">评价</view></cu-custom>
			</view> 
			<view class="cu-card dynamic">
				<view class="cu-item border-top-lg padding-lr padding-tb"v-for="(item,index) in list" :key="index"> 
					<view class="flex align-center text-sm justify-between">
						<view class="flex align-center">
							<view class="cu-avatar sm bg-white round" :style="{backgroundImage:'url('+item.avatar+')'}" >
								<tn-icon v-if="!item.avatar" class="text-gray" icon="my" size="80"></tn-icon>
							</view>
							<view class="margin-left-sm">
								{{item.nickname}}
							</view>
						</view>
						<text class="text-gray">{{item.createtime}}</text>
					</view>
					<view class="margin-top-sm text-black">
						<rich-text :nodes="item.content"></rich-text>
					</view>
					<view class=" column-gap-15  row-gap-15 margin-top grid-3">
						<view class="bg-img hidden radius" :style="{'background-image':'url('+vo+')'}"  style="padding-top:100%" v-for="(vo,i) in item.images" :key="i" @click="previewImage(index,i)">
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
			<view class="bottonBlock-lg"></view>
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
				product_id:'',
				list:[],
				pageNo: 1,
				pageSize: 10,  
				hasMore:true,
				empty:false,    
			};
		},
		methods: {
			previewImage(index,i) {
				uni.previewImage({
					current: i, // 当前显示图片索引
					urls: this.list[index].images // 需要预览的图片 URL 列表
				});
			},
			init(){
				this.list = [];
				this.pageNo = 1;
				this.hasMore = true;
				this.empty = false;
			},
			async getComment(){
				if(!this.product_id){
					this.zxj.toast('参数错误');
					await this.zxj.sleep();
					this.zxj.back()
					return
				}
				var  params= {
					pageNo: this.pageNo,
					pageSize: this.pageSize, 
					product_id : this.product_id
				}    
				let res = await this.zxj.get('product/getComment',params); 
				if(res.data.list.length>0){
					this.list = this.list.concat(res.data.list); 
				}    
				this.empty = res.data.list.length == 0 && this.pageNo ==1 ? true : false;
				this.hasMore = res.data.list.length < this.pageSize ? false :true;
			},
			
			reachBottom() {  
				console.log('s')
				if(!this.hasMore){  
					return false; 
				}
				this.pageNo = this.pageNo + 1
				this.getComment(); 
			},
			goBack(){
				uni.navigateBack()
			}, 
		}, 
		onLoad(e) {
		 	if(e && e.product_id){
				this.product_id = e.product_id;
			}
		},
		onShow() {
			this.init();
			this.getComment()  
		}
	}
</script>

<style scoped> 
	
	.page { 
		height: 100vh; 
	}
	.cu-item:last-child{
		border-bottom: 20rpx solid #f9f9f9;
	}
	.two-img{
		width:230rpx;
		height:230rpx;
		max-width:230rpx;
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
	.cu-card>.cu-item { 
	    margin: 0;
	} 
	.cu-list.menu-avatar>.cu-item:after, .cu-list.menu>.cu-item:after {
		border:none
	}
</style>