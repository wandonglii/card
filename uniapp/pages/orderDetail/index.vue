<template>
	<view>  
		
		<scroll-view scroll-y class="page fixed bg-white">
			<cu-custom bgColor="bg-white" :isBack="true"><view slot="content" class="text-black text-lg text-bold ">{{order_id?'订单详情':'确认订单'}}</view></cu-custom> 
			
			<view class="margin-lr margin-top-sm">
				
				<view class="flex align-center bg-gray margin-top-sm radius-24  padding-tb padding-left padding-right-xs justify-between " @click="(order_id && orderInfo.pay_status == 2) || source == 'productDetail' ?goAddress():''">
					<view class="flex column">
						<view class="text-lg flex justify-between align-center text-black">
							<view class="flex-1">
								<text class="margin-right text-bold">{{selectedAddress.name}}</text>
								<text class="">{{selectedAddress.phone}}</text>
							</view>
						</view>
						<view class="flex column text-gray margin-top-sm">
							{{selectedAddress.province+selectedAddress.city+selectedAddress.area+selectedAddress.address}}
						</view>
					</view>
					<view class="min-width-50 margin-left text-gray" v-if="(order_id && orderInfo.pay_status == 2) || source == 'productDetail'">
						<tn-icon icon="right" class="" size="40"></tn-icon>
					</view>
				</view>
				
				<view class="flex align-center bg-gray radius-24 margin-top padding justify-between " >
					<view class="flex align-center flex-1 justify-center">
						<view class="flex column w--100 text-black">
							<!-- <view class="flex align-center justify-between margin-bottom"> 
								<text class="text-sm text-gray">2023年10月23日</text>
								<text class="text-sm text-gray">交易成功</text>
							</view> -->
							<view class="flex justify-between">
								<view class="cu-avatar xl radius-12 margin-right self-start" :style="{backgroundImage:'url('+orderInfo.cover_image+')'}" style="min-width:128rpx"></view>
								<view class="flex justify-between w--100 align-center">
									<view class="h--100">
										<view class=" self-start text-black text-cut-2">{{orderInfo.title}}</view>
										<!-- <view class="flex margin-top-xs align-center "  v-if="orderInfo.specs_id"> 
											<text class="text-sm text-gray">已选：{{orderInfo.specs_name}}</text> 
										</view> -->
									</view>
									<view class="flex column margin-left-lg h--100 align-end">
										<text class="text-lg text-red">￥{{orderInfo.preferential_price}}</text> 
										<text class="text-sm text-gray margin-top-xs">× {{orderInfo.number}}</text> 
									</view>
								</view>
							</view> 
						</view> 
					</view>
				</view>
				
				<view class="flex  bg-gray column margin-top radius-24  padding " >
					<view class="flex align-center flex-1 justify-between ">
						<text class="text-black">商品总价</text>
						<text class="text-lg  text-black">￥{{orderInfo.number*orderInfo.preferential_price}}</text>
					</view>
					<view class="flex align-center flex-1 justify-between margin-top">
						<text class="text-black">运费</text>
						<text class="text-lg  text-black">￥{{orderInfo.express_price}}</text>
					</view>
					
					<view class="flex align-center flex-1 justify-between margin-top">
						<text class="text-black"></text>
						<view class="">
							<text class="text-black">共 {{orderInfo.number}} 件，实付款：</text>
							<text class="text-xl text-bold text-red">￥{{orderInfo.total_price}}</text>
						</view>
					</view>
				</view>
				
				<view class="margin-top bg-gray padding radius-24" v-if="orderInfo.express_status != 2 && source != 'productDetail'"> 
					<view class="bg-gray relative justify-between flex align-center ">
						<text class="text-black">{{orderInfo.express_name || ''}}</text> 
						<view class="flex align-center" @click="copyTextToClipboard(orderInfo.express_number+'','快递单号复制成功 ~')">
							<text class="text-lg margin-right-sm text-black">{{orderInfo.express_number||''}}</text>
							<tn-icon icon="copy-fill" size="35" class="text-gray"></tn-icon> 
						</view>
					</view>
				</view>
				
				<view class="bg-gray text-gray relative flex align-center radius-24 padding-lr  margin-top" style="height: 100rpx;" v-if="order_id && orderInfo.pay_status == 1 && !notes">您未填写订单备注。</view> 
				<view class="bg-gray relative flex align-center radius-24 padding margin-top" v-else>
					<textarea  :placeholder="placeholder" @input="notesChange" style="height:200rpx" maxlength="200" v-model="notes" class="w--100 text-df text-justify" :disabled="(order_id && orderInfo.pay_status == 2) || source == 'productDetail' ?false:true"></textarea>
					<text class="absolute bottom-0 text-sm right-0 text-gray margin-right" v-if="(order_id && orderInfo.pay_status == 2) || !order_id">{{notesCursor}}/250</text>
				</view>
			</view>  
			
			<view class="flex footbar justify-center" v-if="(order_id && (orderInfo.pay_status == 2 || orderInfo.order_status == 1)) || !order_id">
				<view class="cu-bar tabbar border-t-l-round border-t-r-round  bg-white padding-bottom-sm foot">
					<view class="margin-lr shadow-gray relative align-center flex bg-black round hidden h--100 flex-1 justify-center  padding-lr bottomBox"  style="margin-top:-40rpx"  @click="order_id?onceMorePay():createOrder()"> 
						<text class="text-lg text-bold margin-left-sm">{{order_id && orderInfo.pay_status == 2 ?'立即支付':'提交订单'}}</text>
					</view> 
				</view> 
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
				tabcur: 0,
				scrollLeft: 0, 
				clueList:['全部','代付款','待发货','待收货','退款/售后','待评价'],
				selectedAddress:'',
				orderInfo:'',
				notes:'',
				notesCursor:0,
				order_id:'',
				out_trade_no:'',
				address_id:'',
				placeholder:'请输入订单备注...',
				source:'',
				order_pay_status:'',
				orderType:''
			}
		},
		methods: {
			
			copyTextToClipboard(text,tips) { 
				var that = this;  
				uni.setClipboardData({
					data: text,
					success: function () {   
						that.zxj.toast(tips)
					},
					fail: function () { 
					  console.error('复制失败'); 
					}
				});
			},
			async onceMorePay() {  
				var params = {
					order_id : this.order_id,
					out_trade_no : this.out_trade_no,
					address_id:this.selectedAddress.id
				} 
				let res = await this.zxj.post("order/onceMorePay",params);   
				this.pay(res); 
			},
			 
			notesChange(e){
				this.notesCursor =  e.detail.cursor
			},
			async createOrder() {
				if(!this.orderInfo){
					this.zxj.toast('请先选择商品');
					return;
				} 
				this.orderInfo.notes = this.notes;
			 
				let res = await this.zxj.post("order/createOrder",this.orderInfo);   
				this.pay(res); 
			},
			pay(orderInfo){
				var that = this;
				wx.requestPayment({
					timeStamp: orderInfo.data.response.timeStamp,
					nonceStr: orderInfo.data.response.nonceStr,
					package: orderInfo.data.response.package,
					signType: 'MD5',
					paySign: orderInfo.data.response.paySign,
					success(res) { 
						var res = that.getOrderStatus(orderInfo.data.order_id,orderInfo.data.out_trade_no); 
					},
					fail(res) { 
						uni.showModal({
							title: '提示',
							showCancel:true,
							content:'确定放弃支付吗？',
							cancelText:'放弃',
							confirmText:'继续支付',
							cancelColor:'#cccccc',
							confirmColor:'#000000',
							success: function (res) {
								if (res.confirm) {
									that.order_id = orderInfo.data.order_id;
									that.out_trade_no = orderInfo.data.out_trade_no;
									that.onceMorePay();
								} else if (res.cancel) {
									uni.removeStorageSync('selectedAddress');
									uni.redirectTo({
										url:'/pages/order/index?source=orderDetail'
									})
								}
							}
						});
					}
				  }) 
			},
			async getOrderStatus(order_id,out_trade_no){
				var res = await this.getOrder(order_id,out_trade_no);
				if(res.data.pay_status == 2){
					await this.zxj.confirm('提示','订单未支付！如您已支付成功，请联系平台客服处理',false)  
					return;
				}
				if(res.data.pay_status == 1){
					uni.removeStorageSync('orderInfo');
					uni.removeStorageSync('selectedAddress');
					this.zxj.href('/pages/payok/index?order_id='+order_id+'&out_trade_no='+out_trade_no);
				} 
			},
			async getOrder(order_id,out_trade_no){ 
				let res = await this.zxj.get("order/getOrderDetail?order_id="+order_id+'&out_trade_no='+out_trade_no); 
				return res; 
			},
			async getOrderInfo(){
				var res = await this.getOrder(this.order_id,this.out_trade_no);
				var data = res.data;
				console.log(res)
				this.orderInfo = { 
					address_id:data.address_id,
					total_price:data.total_price, 
					product_id:data.id,
					express_price:data.express_price,
					express_name:data.express_name,
					express_status:data.express_status,
					express_number:data.express_number,
					number:data.buy_num,  
					preferential_price:data.unit_price,
					cover_image:data.product_image,
					title:data.product_title, 
					pay_status:data.pay_status
				}
				uni.setStorageSync('orderInfo',this.orderInfo);
				this.notes = data.notes
				if(this.order_id){
					if(data.pay_status == 1){
						this.placeholder = data.notes?data.notes:'您未添加订单备注';
					}
				}
				
				this.selectedAddress = {
					address: data.address,
					area: data.address_area,
					city: data.address_city, 
					name: data.address_name,
					phone: data.address_phone,
					province: data.address_province, 
					id: data.address_id,
					is_default: 1,
					user_id: 1
				};
			},
			goBack(){
				uni.navigateBack()
			},
			tabSelect(e) {
				this.tabcur = e.currentTarget.dataset.index;
				this.scrollLeft = (e.currentTarget.dataset.index - 1) * 60   
			},
			goAddress(){
				this.zxj.href('/pages/address/index?source=orderDetail')
			},
		}, 
		onLoad(e) {  
			if(e && e.order_id){
				this.order_id = e.order_id;
				this.out_trade_no = e.out_trade_no; 
				this.getOrderInfo()
			}
			if(e && e.source){
				this.source = e.source
			}
			if(e && e.pay_status){
				this.order_pay_status = e.pay_status
			}
		},
		onShow() {  
			if(this.source == 'productDetail' || (this.source == 'order' && this.order_pay_status == 2)){
				var orderInfo = uni.getStorageSync('orderInfo');
				if(orderInfo){
					this.orderInfo = orderInfo;
				}
				var address = uni.getStorageSync('selectedAddress');
				if(address){
					var orderInfo = uni.getStorageSync('orderInfo');
					
					orderInfo.address_id = address.id;
					uni.setStorageSync('orderInfo',orderInfo);
					this.selectedAddress = address;
				}
			}
			
		}
	}
</script>

<style scoped> 
	
	.page { 
		height: 100vh; 
	} 
	.nav .cu-item.cur {
	    border-bottom:none;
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
</style>