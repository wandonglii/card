<template>
	<view> 
		<view class="bg-white w--100" :style="{height:CustomBar+'px'}">
			<view class="flex z-index-999999 bg-white text-black align-center fixed top-0 w--100" :style="{height:CustomBar-StatusBar+'px',marginTop:StatusBar+'px'}"> 
				<view class="" @click="goBack">
					<tn-icon icon="left" size="40" class="margin-left-sm"></tn-icon>
				</view>
				<view class="round bg-gray margin-left-sm flex align-center" style="width:calc(100% - 150px)" :style="{height:MenuButtonHeight+4+'px'}">
					<input type="text" class="flex-1 text-df margin-left" :focus="searchFocus" @input="searchChange" confirm-type="search" @confirm='search' v-model='search_value' placeholder="输入电话、姓名搜索..."/>
					<view class=""@click='search'>
						<tn-icon icon="search" size="40" top='-2rpx' class="margin-lr"></tn-icon> 
					</view>
				</view>
			</view>
		</view> 
		
		<scroll-view scroll-y class="page fixed bg-white" @scrolltolower="reachBottom">
			 
			<view class="fixed bg-white z-index-999999 relative w--100 h-50">
				<scroll-view scroll-x class="bg-white nav" scroll-with-animation :scroll-left="scrollLeft">
					<view class="cu-item relative text-black" v-for="(item,index) in customertagsList" :key="index" @tap="tabSelect" :data-index="index">
						<view class="text-xl" :class="index==tabcur?' text-bold cur':''">
							{{item.name}}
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
							<view class="flex align-center justify-between">
								<view class="flex justify-center column">
									<view class="flex align-center">
										<text class="text-lg text-bold text-black">{{item.name||'微信用户'}}</text> 
										<!-- <text class="text-gray margin-left-sm">{{item.customertags_name}}</text> -->
									</view>
									<view class="flex margin-top-xs align-center" v-if="item.phone">
										<text class="text-sm text-black">{{item.phone}}</text> 
										<view class="" @click="callCustomer(item.phone)">
											<tn-icon icon="tel-circle-fill" size="40" class=" margin-lr"></tn-icon> 
										</view>
										<view class="" @click="copyTextToClipboard(item.phone+'','电话号码复制成功 ~')">
											<tn-icon icon="copy-fill" size="40"></tn-icon> 
										</view>
										
									</view>
									<view class="margin-top-xs"> 
										<text class="text-sm">{{item.recent_updates_content}}</text>
									</view>
									<text class="text-sm margin-top-sm text-gray">{{item.recent_updates_createtime}}</text>
								</view>
								<view class="cu-avatar solids xl round margin-left-lg self-start" style="min-width:128rpx;background-color: #ffffff!important;" :style="{'background-image':'url('+item.avatar+')'}">
									<tn-icon v-if="!item.avatar" class="text-gray" icon="my" size="80"></tn-icon> 
								</view>
							</view>
							
							<view class="flex align-center solid-top padding-top margin-top grid-4 column-gap-20 margin-top-sm">
								<view class="bg-white round  text-center padding-lr-sm padding-tb-xs" @click="customer_delete(index,item.id)"> 
									<text class="text-sm text-black">删除客户</text>
								</view> 
								<view class="bg-white round text-center padding-lr-sm padding-tb-xs" @click="customertagsUpdate(index,item.id)"> 
									<picker @change="customertagsChange" :value="customertagsIndex" :range="customertagsPicker">
										<text class="text-sm text-black">编辑标签</text>
									</picker>
									
								</view>
								<view class="bg-white round text-center padding-lr-sm padding-tb-xs" @click="goCustomerfollowup(item.id)">
									<text class="text-sm text-black">跟进记录</text>
								</view>
								<view class="bg-white round text-center padding-lr-sm padding-tb-xs" @click="goMycustomerviewslog(item.user_id)">
									<text class="text-sm text-black">访问详情</text>
								</view>
							</view>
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
			
			<view class="flex footbar justify-center">
				<view class="cu-bar tabbar border-t-l-round border-t-r-round  bg-white padding-bottom-sm foot">
					<view class="margin-lr shadow-gray relative align-center flex bg-black round hidden h--100 flex-1 justify-center  padding-lr bottomBox"  style="margin-top:-40rpx" @click="goMycustomer_add">
						<tn-icon icon="add-fill" size="50" class="text-white"></tn-icon>
						<text class="text-lg text-bold margin-left-sm">添加客户</text>
					</view> 
				</view> 
			</view>
			
			
			<view class="bottonBlock-xl"></view>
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
				list:[],
				pageNo: 1,
				pageSize: 10,  
				hasMore:true,
				empty:false,    
				customerIndex:'',
				search_value:'',
				customertagsIndex:0,
				customertags_id:'',
				customertagsList:[],
				customertagsPicker:[]
			};
		},
		methods: {
			
			callCustomer(phone){
				var that = this; 
				if(!phone){
					that.zxj.toast('此客户未上传手机号');
					return;
				} 
							 
				uni.makePhoneCall({
					phoneNumber: phone+'', // 电话号码
					success: function() { 
						console.log('拨打电话成功');
					},
					fail: function(err) {
						console.log('拨打电话失败：', err);
					}
				});
			},
			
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
			customertagsUpdate(index,customer_id){
				this.customerIndex = index;
				this.customer_id = customer_id;
			},
			async customertagsChange(e){ 
				var index = e.detail.value;
				var tags = this.customertagsList[index];
				var customertags_name = tags.name; 
				var params = {
					customertags_id:tags.id,
					customer_id:this.customer_id
				}; 
				 
				let res = await this.zxj.post('customer/customer_update',params);
				await this.zxj.confirm('提示','此客户信息已转移至【'+customertags_name+'】下，点击顶部菜单即可查看'); 
				this.list.splice(this.customerIndex,1); 
				this.empty = this.list.length == 0 ? true : false;
			}, 
			async customer_delete(e,customer_id){
				var confimRes = await this.zxj.confirm('提示','确定删除此客户信息吗？',true);
				if(!confimRes){
					return;
				}
				let res = await this.zxj.post('customer/customer_delete',{customer_id:customer_id});
				this.list.splice(e,1);
				this.zxj.toast(res.msg);
				this.empty = this.list.length == 0 ? true : false;
			},
			searchChange(e){
				if(!e.detail.value){
					this.init()
					this.getCustomer()
				}
			},
			search(){
				this.init()
				this.getCustomer()
			},
			tabSelect(e) {
				this.tabcur = e.currentTarget.dataset.index;
				this.scrollLeft = (e.currentTarget.dataset.index - 1) * 60 ;
				this.customertags_id = this.customertagsList[this.tabcur].id;
				this.customertagsIndex = this.tabcur 
				this.init();
				this.getCustomer();
			},
			init(){
				this.list = [];
				this.pageNo = 1;
				this.hasMore = true;
				this.empty = false;
			},
			async getCustomer(){
				var  params= {
					pageNo: this.pageNo,
					pageSize: this.pageSize, 
				} 
				if(this.customertags_id){
					params.customertags_id = this.customertags_id
				}
				if(this.search_value){
					params.search_value = this.search_value;
				} 
				let res = await this.zxj.get('customer/getCustomer',params); 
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
				this.getCustomer(); 
			},
			async getCustomertags(){ 
				let res = await this.zxj.get('channel/getCustomertags'); 
				if(res.data.length>0){
					this.customertagsList = res.data; 
					this.customertags_id = res.data[0].id;
					var tags = [];
					res.data.forEach(function(item,index){
						tags.push(item.name)
					})
					this.customertagsPicker = tags;
				}    
			},
			goBack(){
				uni.navigateBack()
			},
			
			goCustomerfollowup(customer_id){
				this.zxj.href('/pages/mycustomerfollowup/index?customer_id='+customer_id)
			}, 
			goMycustomer_add(){
				this.zxj.href('/pages/mycustomer_add/index')
			},
			goMycustomerviewslog(from_user_id){
				this.zxj.href('/pages/mycustomerviewslog/index?source=mycustomer&from_user_id='+from_user_id)
			} 
		}, 
		onLoad() {  
		},
		async onShow() {
			this.init() 
			await this.getCustomertags() 
			await this.getCustomer();
			
			var customertags_index = uni.getStorageSync('customertags_index')
			console.log(customertags_index)
			if(customertags_index || customertags_index === 0){
				this.tabcur = customertags_index;
				this.scrollLeft = (customertags_index - 1) * 60 ;
				this.customertags_id = this.customertagsList[customertags_index].id; 
				uni.removeStorageSync('customertags_index')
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