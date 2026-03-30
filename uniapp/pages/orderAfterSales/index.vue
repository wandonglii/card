<template>
	<view>
		<scroll-view scroll-y class="page bg-white">
			<cu-custom bgColor="bg-white" :isBack="true"><view slot="content" class="text-black text-lg text-bold ">售后详情</view></cu-custom>
			
			<view class="margin-top-lg"></view>
			
			<view class="grid row-gap-30">
			<view class="padding-lr" v-for="(item,index) in list" :key='index'> 
				<view class="flex  align-center justify-between" v-if="index == 0">
					<view class="flex padding-tb-sm align-center bg-black  padding-lr flex-1 radius-t-l-30 radius-t-r-30 justify-between">  
						<view class="flex align-center">
							<text class="text-white min-width-150">申请结果：</text>
							<text class="text-white text-bold">{{item.examine_status == 1 ?'退款成功':item.examine_status == 2?'审核中':item.examine_status == 3?'审核未通过':''}}</text>
						</view>
						<view class="flex align-center bg-white round padding-lr padding-tb-sm text-black" @click="showModalName(index)" v-if="item.examine_status == 3">
							<text class="text-sm">申请售后</text>
						</view>
					</view>
				</view>
				<view class="bg-gray padding-tb-sm padding-lr" :class="index == 0?'radius-b-l-30 radius-b-r-30':'radius-24'">
					<view class="flex align-center margin-top-sm" v-if="index != 0">
						<text class="text-black min-width-150">申请结果：</text>
						<text class="" :class="item.examine_status == 1 ?'text-red':item.examine_status == 2?'text-black':item.examine_status == 3?'text-gray':''">{{item.examine_status == 1 ?'退款成功':item.examine_status == 2?'审核中':item.examine_status == 3?'审核未通过':''}}</text>
					</view>
					<view class="flex align-center margin-top-sm">
						<text class="text-black min-width-150">售后类型：</text>
						<text class="">{{item.type == 1?'仅退款':'退货退款'}}</text>
					</view>
					<view class="flex align-center margin-top-sm">
						<text class="text-black min-width-150">退款金额：</text>
						<text class="">￥{{item.aftersales_price}}</text>
					</view>
					<view class="flex  align-center margin-top-sm">
						<text class="text-black min-width-150">申请时间：</text>
						<text class="">{{item.createtime}}</text>
					</view>
					<view class="flex  align-center margin-top-sm" v-if="item.aftersales_time">
						<text class="text-black min-width-150">退款时间：</text>
						<text class="">{{item.aftersales_time}}</text>
					</view>
					<view class="flex  align-center margin-top-sm">
						<text class="text-black min-width-150 self-start">申请原因：</text>
						<rich-text :nodes="item.notes"></rich-text>
					</view>
					<view class="flex  align-center margin-top-sm" v-if='item.merchant_message'>
						<text class="text-black min-width-150 self-start">商家回复：</text>
						<rich-text :nodes="item.merchant_message"></rich-text>
					</view>
					<view class="flex  align-center margin-top-sm"v-if="item.images && item.images.length>0">
						<text class="text-black min-width-150 self-start">图片说明：</text>
						<view class="flex bg-gray radius-24" >
							<view class="grid-3 column-gap-20 row-gap-20 flex-sub ">
								<view class="bg-img w-100 h-100 relative radius-12  hidden" @click="imgview(index,i)" :style="{backgroundImage:'url('+vo+')'}"  v-for="(vo,i) in item.images" :key='i'>
								</view>
							</view>  
						</view> 
					</view>
					<view class="margin-top-sm"></view>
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
				orderInfo:'',
				textLength:0,
				modalName:'',
				bottomPop:false,
				thtk_showStatus:false,
				aftersales_price_total:0,
				focus:false,
				sub:{
					notes:'',
					aftersales_price:'',
					afterSales_type:'', 
					afterSales_images:'',
					order_id:'',
					product_id:'',
				},
				afterSales_images_list:[], 
				selectAfterSalesIndex:'',
				
				pageNo: 1,
				pageSize: 20, 
				list: [], 
				hasMore:true,
				empty:false,
				order_id:''
			};
		},
		methods: {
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
			async submit(){ 
				if(!this.sub.afterSales_type){
					this.zxj.toast('请选择售后类型');
					return;
				}
				if(!this.sub.aftersales_price){
					this.zxj.toast('请输入退款金额');
					return;
				}
				console.log(this.sub.aftersales_price)
				console.log(this.aftersales_price_total)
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
				this.getAftersales()
				this.initAfterSales()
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
			init(){
				this.pageNo = 1
				this.pageSize= 10 
				this.hasMore=true
				this.empty=false  
				this.list = []  
			},
			closeModalName(){
				this.modalName =''; 
				this.sub.afterSales_type = '';
				this.initAfterSales()
			},
			showModalName(index){ 
				this.modalName ='bottomModal';   
				this.thtk_showStatus = this.list[index].express_status == 2?false:true; 
			},
			imgview(index,i){
				// var imgCur = this.list[index].images[i];
				var list = this.list[index].images;
				uni.previewImage({
					current: i, // 当前显示图片索引
					urls: list // 需要预览的图片 URL 列表
				});
			},
			async getAftersales() {
				var params = {
					pageNo: this.pageNo,
					pageSize: this.pageSize,
					order_id:this.order_id
				}
				let res = await this.zxj.get("order/getAftersales", params); 
				
				if(res.data.list.length>0){
					this.list = this.list.concat(res.data.list)  
				}
				this.aftersales_price_total =  res.data.order_info.reality_price;
				this.empty = res.data.list.length == 0 && this.pageNo ==1 ? true : false;
				this.hasMore = res.data.list.length < this.pageSize ? false :true;
			}, 
			reachBottom() {
				if(this.hasMore){
					this.pageNo = this.pageNo + 1
					this.getAftersales();
				}
			}, 
		}, 
		async onLoad(e) {
		 	if(e && e.order_id){
				this.order_id = e.order_id
				this.sub.order_id = e.order_id
			}else{
				this.zxj.toast('缺少订单ID');
				await this.zxj.sleep();
				this.zxj,back();
			}
			if(e && e.product_id){
				this.sub.product_id = e.product_id
			}
		 },
		onShow() {
			this.init()
			this.getAftersales()
		}
	}
</script>

<style scoped> 
	
	.page { 
		height: 100vh; 
	} 
	 
</style>