<template>
	<view>
		<scroll-view scroll-y class="page bg-white" @scrolltolower="reachBottom">
			<cu-custom bgColor="bg-white" :isBack='true'>
				<view slot="content" class="text-bold text-black text-lg">收款账号</view>
			</cu-custom>
			
			<view class="margin-top-sm"></view>
			
			<radio-group name="" class="flex-1 margin-lr flex column" v-if="list.length>0"> 
				<view class="margin-bottom " v-for="(item,index) in list" :key="index">
					<label>
					<view class="bg-gray flex column w--100 flex  radius-30 padding">
						<view class="flex align-center">
							<view class="flex column flex-1">
								<text class="text-bold text-lg">{{item.account_type == 1?'微信':item.account_type == 2?'支付宝':'银行卡'}}收款</text>
								<view class="flex align-center margin-top">
									<view class="">
										收款人：{{item.name}}
									</view> 
								</view>
								<view class="margin-top-sm flex align-center">
									收款账号：{{item.account}} 
									<!-- <view class="" v-if="item.account_image" @click.stop="showModal(index)">
										<tn-icon icon="qr-code" size="50" class="margin-left-xl text-gray text-lg"></tn-icon>
									</view> -->
								</view>
							</view> 
							<radio :value="index" name='pey_type' class="cyan" v-if="select" /> 
						</view>
						<view class="flex justify-between margin-top solid-top padding-top">
							<view class="flex justify-center align-center text-gray flex-1" @click="goaccount_edit(item.id)">
								<tn-icon icon="edit" class="margin-right-xs"></tn-icon>
								<text class="text-gray">编辑</text>
							</view> 
							<view class="flex solid-left line-white text-gray justify-center align-center flex-1" @click="deleteAccount(item.id,index)">
								<text class="cuIcon-edit margin-right-xs text-gray"></text>
								<text class="text-gray">删除</text>
							</view> 
						</view>
					</view>
					</label> 
				</view>  
			</radio-group>
			
			
			
			
			<view class="flex margin-top text-gray justify-center opacity-06" v-if='!hasMore && list.length>0'>
				~ 没有更多了 ~
			</view>
			
			<view class="emptyBox fixed left-0 right-0 h--100 w--100 flex flex align-center justify-center column align-center column" style="top:200rpx" v-if='empty'>
				<image src="/static/empty.png"style='margin-top:-360rpx'></image>
				<text class="text-gray text-df" style="margin-top:-70rpx">~ 暂无相关内容 ~</text>
			</view>  
			
			
			<view class="flex footbar justify-center">
				<view class="cu-bar tabbar border-t-l-round border-t-r-round  bg-white padding-bottom-sm foot">
					<view class="margin-lr shadow-gray relative align-center flex bg-black round hidden h--100 flex-1 justify-center  padding-lr bottomBox"  style="margin-top:-40rpx" @click="goaccount_add">
						<tn-icon icon="add-fill" size="50" class="text-white"></tn-icon>
						<text class="text-lg text-bold margin-left-sm">添加收款账号</text>
					</view> 
				</view> 
			</view> 
			
			
			<view class="cu-modal" :class="modalName=='Image'?'show':''" @click="modalName = ''">
				<view class="cu-dialog bg-white" @click.stop="">
					<view class="padding-tb-sm" >
						<view class="padding padding-lr-xl" v-if="account_image">
							<image :src="account_image" :show-menu-by-longpress="true" mode="widthFix" class="w--100"></image>
						</view> 
						<view class="text-bold text-lg text-gray padding-tb">
							收款码
						</view>
					</view> 
					<view class="absolute bottom-0 text-white w--100"style="height:50px;line-height:50px;margin-bottom:-50px;color:#ffffff;font-size:70rpx"@click="modalName = ''">
						<tn-icon icon="close-fill'" size="70" class="text-white"></tn-icon>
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
				pageNo: 1,
				pageSize:10, 
				list: [], 
				hasMore:true,
				empty:false,
				modalName:'',
				account_image:'',
				select:false
			};
		},
		methods: { 
			init(){
				this.pageNo = 1;
				this.pageSize = 10;
				this.list = [];
				this.hasMore = true;
				this.empty = false;
			},
			async deleteAccount(account_id,index) {
				var params = {
					account_id:account_id, 
				}
				let res = await this.zxj.get("Account/deleteAccount", params); 
				this.zxj.toast(res.msg); 
				if(this.list.length > 0){
					this.list.splice(index,1)
				}
				this.empty = this.list.length == 0 ? true : false; 
				this.hasMore = this.list.length < this.pageSize ? false :true;
			}, 
			showModal(index){ 
				this.modalName = 'Image';
				if(!this.list[index].account_image){
					this.zxj.toast('此账号未上传收款码 ');
					return;
				}
				this.account_image = this.list[index].account_image
			},
			goaccount_edit(account_id){
				this.zxj.href('/pages/account_add/index?account_id='+account_id);
			},
			goaccount_add(){
				this.zxj.href('/pages/account_add/index');
			},
			async getAccount() {
				var params = {
					pageNo: this.pageNo,
					pageSize: this.pageSize, 
				}
				let res = await this.zxj.get("Account/getAccount", params);  
				this.list = this.list.concat(res.data)
				this.empty = res.data.length == 0 && this.pageNo ==1 ? true : false;
				this.hasMore = res.data.length < this.pageSize ? false :true;
			},
			reachBottom() {
				if(this.hasMore){
					this.pageNo = this.pageNo + 1
					this.getAccount();
				}
			}, 
		}, 
		onLoad() { 
			 
		 },
		onShow() {
			this.init()
			this.getAccount()
		}
	}
</script>

<style scoped> 
	
	.page { 
		height: 100vh; 
	} 
	radio{
		transform: scale(.7);
	} 
	.cu-dialog { 
	    overflow: unset;
	}
	.cu-modal { 
	    z-index: 999999;
	}
	.cu-dialog {
	    border-radius: 40rpx; 
	}
</style>