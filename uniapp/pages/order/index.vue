<template>
	<view> 
		<view class="bg-white w--100" :style="{height:CustomBar+'px'}">
			<view class="flex z-index-999 bg-white text-black align-center fixed top-0 w--100" :style="{height:CustomBar-StatusBar+'px',marginTop:StatusBar+'px'}"> 
				<view class="" @click="goBack">
					<tn-icon icon="left" size="40" class="margin-left-sm"></tn-icon>
				</view>
				<view class="round bg-gray margin-left-sm flex align-center" style="width:calc(100% - 150px)" :style="{height:MenuButtonHeight+4+'px'}">
					<input type="text" class="flex-1 text-df margin-left" :focus="searchFocus" @input="searchChange" confirm-type="search" @confirm='search' v-model='search_value' placeholder="输入搜索关键词..."/>
					<view class=""@click='search'>
						<tn-icon icon="search" size="40" top='-2rpx' class="margin-lr"></tn-icon> 
					</view>
				</view>
			</view>
		</view> 
		
		<scroll-view scroll-y class="page fixed bg-white">
			 
			<view class="fixed bg-white z-index-999999 relative w--100 h-50">
				<scroll-view scroll-x class="bg-white nav" scroll-with-animation :scroll-left="scrollLeft">
					<view class="cu-item relative text-black" v-for="(item,index) in clueList" :key="index" @tap="tabSelect" :data-index="index">
						<view class="text-xl" :class="index==tabcur?' text-bold cur':''">
							{{item}}
						</view>
						<view class="absolute bottom-0 left-0 w--100 flex justify-center" v-if='tabcur == index'>
							<tn-icon icon="tabs-smile" size="50" top='42rpx'></tn-icon> 
						</view>
					</view>
				</scroll-view> 
				<view class="jbBox"></view>
			</view>
			
			<view class="h-50"></view>
			
			<view class="grid row-gap-30 margin-lr margin-top-xs">
				<view class="flex align-center bg-gray radius-30  padding justify-between " v-for="(item,index) in list" :key="index">
					<view class="flex align-center flex-1 justify-center">
						<view class="flex column w--100 text-black">
							<view class="flex column w--100 text-black"  @click="goOrderDetail(item.id,item.out_trade_no,item.pay_status)">
							<view class="flex align-center justify-between"> 
								<text class="text-sm text-gray">订单号：{{item.out_trade_no}}</text>
								<text class="text-sm text-gray">{{item.order_status_tiltle}}</text>
							</view>
							<view class="flex justify-between margin-top">
								<view class="cu-avatar xl radius-12 margin-right self-start" :style="{'background-image':'url('+item.product_image+')'}" style="min-width:128rpx"></view>
								<view class="flex justify-between flex-1">
									<view class="">
										<view class="text-black text-cut-2">{{item.product_title}}</view> 
									</view>
									<view class="flex column margin-left-lg align-end">
										<text class="text-sm text-lg text-red">￥{{item.unit_price}}</text> 
										<text class="text-sm text-gray margin-top-xs">× {{item.buy_num}}</text> 
									</view>
								</view>
							</view>
							<view class="flex align-center flex-1 justify-between margin-top">
								<view class="flex align-center">
									<template v-if="orderType =='promotion'"> 
										<view class="cu-avatar sm bg-white round" :style="{backgroundImage:'url('+item.avatar+')','background-color': '#ffffff!important'}">
											<tn-icon v-if="!item.avatar" class="text-gray" icon="my" size="30"></tn-icon>
										</view>
										<view class="margin-left-xs text-gray text-sm">
											{{item.nickname || '微信用户'}}
										</view>
									</template> 
									<view class="flex margin-top-xs align-center " v-else>
										<text class="text-sm text-gray">{{item.createtime}}</text>
									</view>
								</view>
								<view class="self-end">
									<template v-if="item.express_price == 0">
										<text class="text-black">免运费，</text>
									</template>
									<template v-else>
										<text class="text-black">运费</text>
										<text class="">￥{{item.express_price}}，</text>
									</template>
									<text class="text-black">实付款</text>
									<text class="">￥{{item.reality_price}}</text>
								</view>
							</view> 
							</view>
							<view class="flex align-center justify-end solid-top padding-top margin-top" v-if="orderType !='promotion'">
								
								<view class="flex self-end align-center"> 
									<view class="bg-white round text-center ttBox padding-tb-sm" v-if="(item.order_status == 2 || item.order_status == 3) && item.express_status != 1" @click="deleteOrder(index)">
										<text class="text-sm text-black">删除订单</text>
									</view> 
									<view class="bg-white round margin-left-sm text-center ttBox padding-tb-sm" v-if="item.order_status == 3 && item.comment_status == 2  && item.express_status != 2" @click="showCommentPop(index)"> 
										<text class="text-sm text-black">立即评价</text>
									</view> 
									<view class="bg-white round margin-left-sm text-center ttBox padding-tb-sm" v-if="item.order_status == 3 && item.comment_status == 1" @click="showCommentDetailPop(index)">
										<text class="text-sm text-black">评价详情</text>
									</view>
									<view class="bg-white round margin-left-sm text-center ttBox padding-tb-sm" v-if="(tabcur == 0 || tabcur == 1) && item.pay_status == 2 && item.order_status == 1" @click="closeOrder(index)"> 
										<text class="text-sm text-black">取消订单</text>
									</view> 
									<view class="bg-black round margin-left-sm text-center ttBox padding-tb-sm" v-if='(tabcur == 0 || tabcur == 1) && item.pay_status == 2 && item.order_status == 1' @click="onceMorePay(index)">
										<text class="text-sm">立即支付</text>
									</view> 
									<view class="bg-white text-black round margin-left-sm ttBox text-center padding-tb-sm" v-if='(tabcur !=1 || tabcur != 4) && item.pay_status == 1 && item.aftersales_status == 1' @click="goArderAfterSales(item.id,item.product_id)">
										<text class="text-sm">售后详情</text>
									</view>
									<view class="bg-white text-black round margin-left-sm ttBox text-center padding-tb-sm" v-if='(((tabcur == 0 || tabcur == 4) && (item.aftersales_status == 0 || item.aftersalesInfo.examine_status == 3))|| tabcur == 2 || tabcur == 3 ||  tabcur == 5) && item.pay_status == 1' @click="showModalName(index)">
										<text class="text-sm">申请售后</text>
									</view> 
									
									<template v-if="(tabcur == 0 || tabcur == 3 || (tabcur == 4 && item.pay_status == 1)) && item.express_status == 1">
										<view class="bg-black round margin-left-sm text-center ttBox padding-tb-sm" @click='confirmOrder(index)'>
											<text class="text-sm">确认收货</text>
										</view>  
									</template>
								</view>
							</view>
						</view>
						
					</view>
				</view>
			</view> 
			 
			
			<view class="flex margin-top text-gray justify-center opacity-06" v-if='!hasMore  && list.length != 0'>
				~ 没有更多了 ~
			</view>
			
			<view class="emptyBox flex align-center column" style="position: unset;margin-top:100rpx"v-if='empty'>
				<image src="/static/empty.png"style='margin-top:0'></image>
				<text class="opacity-03 text-gray text-df">~ 暂无相关内容 ~</text>
			</view> 
			
			<view class="bottonBlock-lg"></view>
		</scroll-view>
		
		
		<!-- 申请售后弹窗 -->
		<view class="cu-modal text-left bottom-modal " :class="modalName=='bottomModal'?'show':''" @click="closeModalName">
			<view class="cu-dialog bg-white radius-t-l-40 radius-t-r-40 " @click.stop="">
				<view class="cu-bar bg-white text-lg">
					<view class="flex flex-1 align-start opacity-05 text-gray justify-center" style="margin-top:-40rpx" @click="closeModalName">
						<tn-icon icon="title" size="130" style="transform:rotate(90deg);"></tn-icon>
					</view> 
				</view>
				<scroll-view scroll-y style="max-height:800rpx">
					<view class="padding-lr">
						<view class="">
							<view class="flex align-center">
								<text class="text-bold text-lg text-black">售后类型</text><text class="text-red margin-left-xs m-t">*</text>
							</view> 
							<radio-group class="margin-top flex w--100"@change='radioChange'>
								<label class="bg-gray h-100 flex-1 padding-lr flex justify-between align-center radius-24">
									<text class="">仅退款</text>
									<radio :value="1" :checked="sub.afterSales_type == 1?'checked':''" name='aftersales' class="radio margin-left black scale_07"/>
								</label>
								<label class="bg-gray h-100  flex-1 padding-lr flex justify-between flex align-center radius-24 margin-left " v-if="thtk_showStatus">
									<text class="">退货退款</text>
									<radio :value="2" :checked="sub.afterSales_type == 2?'checked':''" name='aftersales' class="radio margin-left black scale_07"/>
								</label>
							</radio-group>
						</view>
						<view class="margin-top">
							<view class="flex align-center">
								<text class="text-bold text-lg text-black">退款金额</text><text class="text-red margin-left-xs m-t">*</text>
							</view>  
							<view class="bg-gray radius-24 padding-lr flex align-center margin-top h-100">
								<text class="text-xl text-bold" :class="focus && sub.aftersales_price>0?'text-black':'text-gray'">￥</text>
								<input type="digit" @focus="focus = true" :placeholder="'本次可退金额￥'+aftersales_price_total+'，请输入退款金额'" :value="sub.aftersales_price" @input="aftersales_price_change" class="text-left margin-left-xs h--100 flex-1" :class="sub.aftersales_price>0?'text-bold text-lg':''"></input>
							</view>
						</view>
						<view class="margin-top">
							<view class="flex align-center justify-between">
								<view class="flex align-center">
									<text class="text-bold text-lg text-black">申请说明</text><text class="text-red margin-left-xs m-t">*</text>
								</view>  
								<text class="text-sm text-gray">{{textLength}}/200</text>
							</view>
							<view class="bg-gray flex align-center radius-24 padding margin-top">
								<textarea @input='nodesChange' maxlength="200" placeholder="请您详细填写申请说明..." v-model="sub.notes" class="w--100 text-lg" style="height: 200rpx;"></textarea>
							</view>
						</view>
						<view class="margin-top"> 
							<view class="flex align-center justify-between">
								<view class="text-lg text-bold text-black">图片说明</view>
								<text class="text-sm text-gray">{{afterSales_images_list.length}}/3</text>
							</view>
							<view class="flex radius-24 padding-bottom flex-wrap padding-lr padding-bottom-xs margin-top bg-gray"> 
								<view class="grid-3 column-gap-20 row-gap-20 flex-sub margin-top  ">
									<view class="bg-img w-196 h-196 relative radius-12  hidden" :style="{backgroundImage:'url('+item+')'}" v-for="(item,index) in afterSales_images_list" :key="index">
										<view class="absolute right-0 top-0 z-index-9" @click="deleteImg('afterSales_images',index)">
											<tn-icon icon="close-fill" size="48" class="text-black"></tn-icon>
										</view>
									</view>
									<view class="w-196 flex align-center justify-center text-white  bg-white radius-12" style="height: 196rpx;padding:0" @click="uploadImg('afterSales_image')" v-if="afterSales_images_list.length < 3"> 
										<view class="">
											<tn-icon icon="add" size="80" class="text-black"></tn-icon>
										</view>
									</view>
								</view>  
							</view>
						</view>
					</view>
				</scroll-view>
				  
				<view class="margin margin-top-xl justify-center shadow-gray relative align-center flex bg-black round hidden h--100 flex-1  padding-lr bottomBox" @click="submit"> 
					<text class="text-lg text-bold margin-left-sm">确定</text>
				</view> 
			</view>
		</view> 
		
		<!-- 评价弹窗 -->
		<view class="cu-modal text-left bottom-modal " :class="commentPop?'show':''" @click="closeCommentPop">
			<view class="cu-dialog bg-white radius-t-l-40 radius-t-r-40 " @click.stop="">
				<view class="cu-bar bg-white text-lg">
					<view class="flex flex-1 align-start opacity-05 text-gray justify-center" style="margin-top:-40rpx" @click="closeCommentPop">
						<tn-icon icon="title" size="130" style="transform:rotate(90deg);"></tn-icon>
					</view> 
				</view>
				<scroll-view scroll-y style="max-height:800rpx">
					<view class="padding-lr"> 
						<view class="">
							<view class="flex align-center justify-between">
								<view class="flex align-center">
									<text class="text-bold text-lg text-black">评价内容</text><text class="text-red margin-left-xs m-t">*</text>
								</view>  
								<text class="text-sm text-gray">{{commentLength}}/200</text>
							</view>
							<view class="bg-gray flex align-center radius-24 padding margin-top">
								<textarea @input='commentChange' maxlength="200" placeholder="请您输入一些评价文字吧..." v-model="comment.content" class="w--100 text-lg" style="height: 200rpx;"></textarea>
							</view>
						</view>
						<view class="margin-top"> 
							<view class="flex align-center justify-between">
								<view class="text-lg text-bold text-black">上传图片</view>
								<text class="text-sm text-gray">{{comment_images_list.length}}/3</text>
							</view>
							<view class="flex radius-24 padding-bottom flex-wrap padding-lr padding-bottom-xs margin-top bg-gray"> 
								<view class="grid-3 column-gap-20 row-gap-20 flex-sub margin-top  ">
									<view class="bg-img w-196 h-196 relative radius-12  hidden" :style="{backgroundImage:'url('+item+')'}" v-for="(item,i) in comment_images_list" :key="i"  @click.stop="previewImage(i,'commentAdd')">
										<view class="absolute right-0 top-0 z-index-9" @click.stop="deleteImg('comment_images',i)">
											<tn-icon icon="close-fill" size="48" class="text-black"></tn-icon>
										</view>
									</view>
									<view class="w-196 flex align-center justify-center text-white  bg-white radius-12" style="height: 196rpx;padding:0" @click="uploadImg('comment_image')" v-if="comment_images_list.length < 3"> 
										<view class="">
											<tn-icon icon="add" size="80" class="text-black"></tn-icon>
										</view>
									</view>
								</view>  
							</view>
						</view>
					</view>
				</scroll-view>
				  
				<view class="margin margin-top-xl justify-center shadow-gray relative align-center flex bg-black round hidden h--100 flex-1  padding-lr bottomBox" @click="submitComment"> 
					<text class="text-lg text-bold margin-left-sm">确定</text>
				</view> 
			</view>
		</view>
		
		
		<!-- 评价详情弹窗 -->
		<view class="cu-modal text-left bottom-modal " :class="commentDetailPop?'show':''" @click="closeCommentDetailPop">
			<view class="cu-dialog bg-white radius-t-l-40 radius-t-r-40 " @click.stop="">
				<view class="cu-bar bg-white text-lg">
					<view class="flex flex-1 align-start opacity-05 text-gray justify-center" style="margin-top:-40rpx" @click="closeCommentDetailPop">
						<tn-icon icon="title" size="130" style="transform:rotate(90deg);"></tn-icon>
					</view> 
				</view>
				<scroll-view scroll-y style="max-height:800rpx">
					<view class="padding-lr padding-bottom-xl"> 
						<view class="">
							<view class="flex align-center justify-between">
								<view class="flex align-center">
									<text class="text-bold text-lg text-black">评价内容</text>
								</view>   
							</view>
							<view class="bg-gray flex align-center radius-24 padding margin-top">
								<rich-text :nodes="commentInfo.content"></rich-text>
							</view>
						</view>
						<view class="margin-top padding-bottom-xl" v-if="commentInfo.images&& commentInfo.images.length>0"> 
							<!-- <view class="flex align-center justify-between">
								<view class="text-lg text-bold text-black">图片说明</view> 
							</view> -->
							<view class="flex radius-24 padding-bottom flex-wrap padding-lr padding-bottom-xs margin-top bg-gray"> 
								<view class="grid-3 column-gap-20 row-gap-20 flex-sub margin-top  ">
									<view class="bg-img w-196 h-196 relative radius-12  hidden" :style="{backgroundImage:'url('+item+')'}" v-for="(item,i) in commentInfo.images" :key="i" @click="previewImage(i,'commentdetail')">
										 
									</view> 
								</view>  
							</view>
						</view>
					</view>
				</scroll-view> 
			</view>
		</view>
		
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
				clueList:['全部','待付款','待发货','待收货','退款/售后','待评价'],
				pageNo: 1,
				pageSize: 10,  
				hasMore:true,
				empty:false,    
				list: [],  
				
				source:'', 
				search_value:'',
				orderType:'',
				
				textLength:0,
				modalName:'',
				aftersales_price_total:0,
				focus:false,
				afterSales_images_list:[],  
				selectIndex:'',
				sub:{
					notes:'', 
					aftersales_price:'',
					afterSales_type:'', 
					afterSales_images:'',
					order_id:'',
					product_id:'',
				},
				commentInfo:'',
				commentDetailPop:false,
				commentDetail_images_list:[],
				commentLength:0,
				comment_images_list:[],
				commentPop:false,
				comment:{
					content:'',
					images:'',
					order_id:'',
					product_id:''
				},
				thtk_showStatus:true,
			};
		},
		methods: {
			goOrderDetail(order_id,out_trade_no,pay_status,address_id){ 
				if(this.orderType == 'promotion'){
					this.zxj.toast('推广订单无法查看详情');
					return;
				}
				this.zxj.href('/pages/orderDetail/index?source=order&order_id='+order_id+'&out_trade_no='+out_trade_no+'&pay_status='+pay_status+'&orderType='+this.orderType)
			},
			async deleteOrder(index) { 
				var conRes = await this.zxj.confirm('提示','确定删除订单？');
				if(!conRes){
					return;
				}
				this.selectIndex = index;  
				var params = {
					order_id : this.list[index].id
				}
			 
				let res = await this.zxj.post("order/deleteOrder",params);   
				this.list.splice(this.selectIndex,1);
				this.empty = this.list.length == 0 ? true : false;
			},
			async onceMorePay(index) { 
				this.selectIndex = index;  
				var order = this.list[index];
				var params = {
					order_id : order.id,
					out_trade_no : order.out_trade_no, 
					address_id : this.list[index].address_id,
				}
			 
				let res = await this.zxj.post("order/onceMorePay",params);   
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
						that.getOrderDetail(orderInfo.data.order_id,orderInfo.data.out_trade_no); 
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
									that.onceMorePay(that.selectIndex);
								}
							}
						});
					}
				  }) 
			},
			async getOrderDetail(order_id,out_trade_no){ 
				let res = await this.zxj.get("order/getOrderDetail?order_id="+order_id+'&out_trade_no='+out_trade_no); 
				if(res.data.pay_status == 2){
					await this.zxj.confirm('提示','订单未支付！如您已支付成功，请联系平台客服处理',false)  
					return;
				}
				if(res.data.pay_status == 1){
					uni.removeStorageSync('orderInfo');
					this.zxj.href('/pages/payok/index?order_id='+order_id+'&out_trade_no='+out_trade_no);
				} 
			},
			previewImage(i,type) {
				if(type == 'commentAdd'){
					var urls = this.comment_images_list
				}
				if(type =='commentdetail'){
					var urls = this.list[this.selectIndex].commentInfo.images
				}
				uni.previewImage({
					current: i, // 当前显示图片索引
					urls: urls // 需要预览的图片 URL 列表
				});
			}, 
			async submitComment(){
				if(!this.comment.content){
					this.zxj.toast('请输入评价内容');
					return;
				}  
				let res = await this.zxj.get('order/comment_add',this.comment);
				
				var confimRes = await this.zxj.confirm('提示',res.msg,false);
				this.closeCommentPop();
				this.init()
				this.getOrder()
				
			},
			commentChange(e){
				this.commentLength = e.detail.cursor;
			},
			closeCommentPop(){ 
				this.comment.order_id = '';
				this.comment.product_id = '';
				this.comment.content = '';
				this.comment_images_list = [];
				this.commentPop = !this.commentPop
			}, 
			closeCommentDetailPop(){   
				this.commentDetailPop = !this.commentDetailPop
			}, 
			showCommentDetailPop(index){
				this.selectIndex = index;  
				this.commentInfo = this.list[index].commentInfo; 
				this.commentDetailPop = !this.commentDetailPop
			}, 
			showCommentPop(index){
				this.selectIndex = index;  
				this.comment.order_id = this.list[index].id;
				this.comment.product_id = this.list[index].product_id;
				this.commentPop = !this.commentPop
			}, 
			async confirmOrder(index){
				this.selectIndex = index;
				var params = {
					order_id:this.list[index].id
				};
				let res = await this.zxj.post('order/confirmOrder',params);
				this.zxj.toast(res.msg);
				await this.zxj.sleep()
				this.init()
				this.getOrder() 
			},
			async closeOrder(index){
				this.selectIndex = index;
				var params = {
					order_id:this.list[index].id
				};
				let res = await this.zxj.post('order/closeOrder',params);
				this.zxj.toast(res.msg);
				this.list[index].order_status = 2;
			}, 
			uploadImg(type){
				var that = this;
				uni.chooseImage({
					count:3, // 默认9，设置图片的数量
					sizeType: ['original', 'compressed'], // 可以指定是原图还是压缩图，默认二者都有
					sourceType: ['album', 'camera'], // 可以指定来源是相册还是相机，默认二者都有
					success: (chooseImageRes) => {
						that.upload(chooseImageRes.tempFilePaths[0],type);
					},
					fail() {
						that.zxj.toast('选择失败');
						return;
					}
				}) 
			}, 
			async upload(temp,type=''){ 
				let res = await this.zxj.uploadFile('comm/upload',temp); 
				console.log(res)
				if(type == 'afterSales_image'){
					this.afterSales_images_list.push(res); 
					this.sub.afterSales_images = this.afterSales_images_list.join(',');  
				} 
				if(type == 'comment_image'){
					this.comment_images_list.push(res); 
					this.comment.images = this.comment_images_list.join(',');  
				} 
			}, 
			deleteImg(type,index=null){  
				if(type == 'afterSales_images'){ 
					this.afterSales_images_list.splice(index,1);
					this.sub.afterSales_image = this.afterSales_images_list.join(',');
				}  
				if(type == 'comment_images'){ 
					this.comment_images_list.splice(index,1);
					this.comment.images = this.comment_images_list.join(',');
				}  
			},
			nodesChange(e){
				this.textLength = e.detail.cursor;
			},
			radioChange(e){ 
				this.sub.afterSales_type = e.detail.value;
			}, 
			aftersales_price_change(e){
				this.sub.aftersales_price = e.detail.value
			},
			closeModalName(){
				this.modalName =''; 
				this.sub.afterSales_type = '';
				this.initAfterSales()
			},
			showModalName(index){
				this.selectIndex = index;
				this.modalName ='bottomModal'; 
				this.aftersales_price_total = this.list[index].reality_price
				this.sub.order_id = this.list[index].id;
				this.sub.product_id = this.list[index].product_id;
				 
				this.thtk_showStatus = this.list[index].express_status == 2?false:true;
				
			},
			async submit(){ 
				if(!this.sub.afterSales_type){
					this.zxj.toast('请选择售后类型');
					return;
				}
				if(!this.sub.aftersales_price){
					this.zxj.toast('请输入退款金额');
					return;
				}
				if(this.sub.aftersales_price > this.aftersales_price_total){
					this.zxj.toast('本次可申请退款最大金额为￥'+this.aftersales_price_total);
					return;
				}
				if(!this.sub.notes){
					this.zxj.toast('请填写申请说明');
					return;
				}
				let res = await this.zxj.get('order/afterSales_add',this.sub);
				this.zxj.toast(res.msg);
				await this.zxj.sleep()
				this.init()
				this.getOrder()
				this.initAfterSales()
			},
			goArderAfterSales(order_id,product_id){
				this.zxj.href('/pages/orderAfterSales/index?order_id='+order_id+'&product_id='+product_id)
			},
			initAfterSales(){
				this.modalName ='';
				this.sub.notes = '';
				this.sub.afterSales_images = '';
				this.afterSales_images_list = [];
				this.sub.aftersales_price = '';
				this.sub.product_id = '';
				this.sub.order_id = '';
				this.sub.afterSales_type=''; 
			},
			searchChange(e){
				console.log(e)
				if(!e.detail.value){
					this.init()
					this.getOrder()
				}
			},
			search(){
				this.init()
				this.getOrder()
			},
			async getOrder(){
				var  params= {
					pageNo: this.pageNo,
					pageSize: this.pageSize
				}
				console.log(this.tabcur)
				if(this.tabcur > 0){
					params.type = this.tabcur;
				}
				if(this.search_value){
					params.search_value = this.search_value;
				}
				if(this.orderType){
					params.orderType = this.orderType;
				} 
				let res = await this.zxj.get('order/getOrder',params); 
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
				this.getOrder(); 
			},
			goBack(){
				if(this.source == 'my'){
					uni.navigateBack()
				}
				if(this.source == 'orderDetail' || this.source == 'payok'){
					uni.redirectTo({
						url:'/pages/index/index?PageCur=my'
					})
				} 
			},
			tabSelect(e) {
				this.tabcur = e.currentTarget.dataset.index;
				this.scrollLeft = (e.currentTarget.dataset.index - 1) * 60;
				this.init()
				this.getOrder()
			},
			goMycustomer_add(){
				this.zxj.href('/pages/mycustomer_add/index')
			},
			goMycustomerviewslog(){
				this.zxj.href('/pages/mycustomerviewslog/index')
			},
			init(){
				this.pageNo = 1
				this.pageSize= 10 
				this.hasMore=true
				this.empty=false  
				this.list = []  
			},
		}, 
		onLoad(e) {
			console.log(e.tabcur)
			if(e && e.tabcur){ 
				this.tabcur = e.tabcur;  
				this.scrollLeft = (e.tabcur - 1) * 60; 
			}
			if(e && e.orderType){
				this.orderType = e.orderType
			}
			if(e && e.source){
				this.source = e.source
			}
		},
		onShow() {
			this.init()
			this.getOrder()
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
	.ttBox{
		width: 142.5rpx;
	}
</style>