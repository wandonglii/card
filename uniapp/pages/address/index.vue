<template>
	<view>
		<scroll-view scroll-y class="page bg-white"@scrolltolower="reachBottom">
			<cu-custom bgColor="bg-white" :isBack="true"><view slot="content" class="text-black text-lg text-bold ">收货地址</view></cu-custom>
			
			<view class="margin-top-sm"></view>
			
			<radio-group name="" class="w--100">
			<view class="grid row-gap-30 ">
				<view class="bg-gray padding radius-30 margin-lr" v-for="(item,index) in list" :key='index'>
					<view class="flex align-center justify-between" @click="source == 'productDetail' || source == 'orderDetail'?select(index):''">
						<view class="flex column">
							<view class="text-lg flex justify-between align-center text-black">
								<view class="flex-1">
									<text class="margin-right text-bold">{{item.name}}</text>
									<text class="">{{item.phone}}</text>
								</view>
							</view>
							<view class="flex column text-gray margin-top-sm">
								{{item.province+item.city+item.area+item.address}}
							</view>
						</view> 
					</view>
					<view class="flex solid-top padding-top margin-top align-center text-gray justify-between" v-if="source == 'my'">
						<view class="flex align-center flex-1 justify-center" @click="goAddress_edit(item.id)">
							<tn-icon icon="edit" class="margin-right-xs"></tn-icon>
							<text>编辑</text>
						</view> 
						<view class="flex align-center solid-left flex-1 justify-center" @click="address_delete(index,item.id)">
							<tn-icon icon="delete" class="margin-right-xs"></tn-icon>
							<text>删除</text>
						</view> 
						<view class="flex align-center solid-left flex-1 justify-center">
							<label class="radio flex  align-center" @click.stop='address_default(index,item.id)'>
								<radio class='black radio checked' :checked="item.is_default == 1" name='address' value=""style="transform:scale(0.6)"></radio>
								<text>设为默认</text>
							</label> 
						</view>
					</view>
				</view>  
			</view> 
			</radio-group>
			
			
			<view class="flex footbar justify-center">
				<view class="cu-bar tabbar border-t-l-round border-t-r-round  bg-white padding-bottom-sm foot">
					<view class="margin-lr shadow-gray relative align-center flex bg-black round hidden h--100 flex-1 justify-center  padding-lr bottomBox"  style="margin-top:-40rpx" @click="goAddress_add">
						<tn-icon icon="add-fill" size="50" class="text-white"></tn-icon>
						<text class="text-lg text-bold margin-left-sm">添加地址</text>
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
				source:'', 
				list:[],
				pageNo: 1,
				pageSize: 10,  
				hasMore:true,
				empty:false,  
			};
		},
		methods: { 
			select(index){
				uni.setStorageSync('selectedAddress',this.list[index]);
				uni.navigateBack()
			},
			async address_delete(e,address_id){
				let res = await this.zxj.get('address/address_delete',{address_id:address_id});
				this.list.splice(e,1);
				this.zxj.toast(res.msg);
			},
			async address_default(e,address_id){
				let res = await this.zxj.get('address/address_default',{address_id:address_id});
				this.list.forEach(function(item,index){
					if(index == e){
						item.is_default = 1
					}else{
						item.is_default = 2
					}
				})
				this.zxj.toast(res.msg);
			},
			init(){
				this.list = [];
				this.pageNo = 1;
				this.hasMore = true;
				this.empty = false;
			},
			async getAddressList(){
				var  params= {
					pageNo: this.pageNo,
					pageSize: this.pageSize, 
				}
				let res = await this.zxj.get('address/getAddressList',params); 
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
				this.getAddressList(); 
			},
			
			goAddress_add(){ 
				this.zxj.href('/pages/address_add/index');
			},  
			goAddress_edit(e){ 
				this.zxj.href('/pages/address_add/index?address_id='+e);
			}, 
		}, 
		onLoad(e) {
		 	if(e && e.source){
				this.source = e.source
			}
		},
		onShow() {
			this.init()
			this.getAddressList()
		}
	}
</script>

<style scoped> 
	
	.page { 
		height: 100vh; 
	} 
	 
</style>