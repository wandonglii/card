<template>
	<view>
		<scroll-view scroll-y class="page bg-white">
			<view class="text-black ">
				<cu-custom bgColor="bg-white" :isBack='false'>
					<view slot="content" class="text-bold text-black text-lg"></view>
				</cu-custom>
				<view class="fixed flex align-center margin-left-sm top-0 z-index-999999 " :style="{height:(CustomBar-StatusBar)+'px','margin-top':StatusBar+'px','width':'120px'}" >
					<text class="round solid  padding-lr flex align-center line-gray" :style="{height:MenuButtonHeight+'px'}" @click="goMy">个人中心</text>
				</view>
			</view>
			<view class="flex justify-center"> 
				<image src="../../static/payok.png" class="okIcon"></image> 
			</view> 
			<view class="flex align-center column justify-center margin-top margin-bottom-xl" style="margin-top:-30rpx">
				<text class="text-bold text-lg">支付成功</text>
				<text class="text-black margin-top text-sl text-bold font-weight-400">{{orderDetail.total_price || 0}}</text>
			</view>  
			<view class="flex column radius-24 bg-gray padding margin-lr margin-top"> 
				<text class="">支付时间：{{orderDetail.pay_time}}</text>
				<text class="margin-top">创建时间：{{orderDetail.createtime}}</text> 
				<text class="margin-top">订单编号：{{orderDetail.out_trade_no}}</text>
			</view>
			 
			<view class="margin-top-xl padding-top">
				<view class="h-100 text-lg margin-top-xl margin-lr text-bold round bg-black flex justify-center align-center " @click="goOrder">
					查看订单
				</view>
				<view class="h-100 text-lg margin-top text-gray margin-lr text-bold round bg-gray flex justify-center align-center " @click="goIndex">
					返回首页
				</view>
			</view> 
			
			<view class="margin-top radius-30 margin-lr hidden" v-if="config.ad && config.ad.ad_payok_footer">
			    <ad :unit-id="config.ad.ad_payok_footer" ad-type="video" ad-theme="white" bindload="adLoad" binderror="adError" bindclose="adClose"></ad>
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
				MenuButtonHeight:this.MenuButtonHeight,
				orderDetail:'', 
				order_id:'',
				out_trade_no:'',
				config:''
			};
		},
		methods: {
			goOrder(){
				uni.redirectTo({
					url:'/pages/order/index?source=payok'
				}) 
			},
			goIndex(){
				uni.redirectTo({
					url:'/pages/index/index?PageCur=card'
				}) 
			},
			goMy(){
				uni.redirectTo({
					url:'/pages/index/index?PageCur=my'
				}) 
			},
			async getOrderDetail(){
				let res = await this.zxj.get("order/getOrderDetail?order_id="+this.order_id+'&out_trade_no='+this.out_trade_no); 
				if(res.data.pay_status == 2){
					this.zxj.toast('订单未支付！如您已支付成功，请联系平台客服处理');
					return;
				}
				if(res.data.pay_status == 1){
					this.orderDetail  = res.data;
				} 
			}, 	
			async getConfig(){
				let res = await this.zxj.get('comm/config'); 
				this.config = res.data 
			},
		}, 
		onLoad(e) { 
			this.getConfig();  
			if(e && e.order_id){
				this.order_id = e.order_id;
				this.out_trade_no = e.out_trade_no
				this.getOrderDetail()
			}else{
				this.zxj.toast('参数错误');
				return;
			} 
		 },
		onShow() { 
			
		}
	}
</script>

<style scoped> 
	
	.page { 
		height: 100vh; 
	} 
	
	@keyframes breathe {  
	  0% {  
	    transform: scale(1);  
	  }  
	  50% {  
	    transform: scale(1.1);  
	  }  
	  100% {  
	    transform: scale(1);  
	  }  
	}  
	  
	.breathing-element {  
	  animation: breathe 2s infinite;  
	}
	.topBox{
		height:840rpx
	}
	.m-t{
		top:770rpx
	}
	 .okIcon{
		 width:240rpx;
		 height:240rpx
	 }
	 .hengbox{ 
		 height:40rpx;
		 position: relative;
		 overflow: hidden;
	 }
	 
	.infoBox::before{
			 display:block;
			 top:0;
			 left:0;
			 content:'';
			 width:100%;
			 height:20rpx;
			 position: absolute;
			 z-index: 999999;
			 background: linear-gradient(to bottom,rgba(0,0,0,.3),rgba(255,255,255,.0));
	} 
	.infoBox{ 
		position: relative;
		margin-top:20rpx
	}
</style>