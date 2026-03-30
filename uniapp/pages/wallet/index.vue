<template>
	<view>
			
		<scroll-view scroll-y class="page bg-white" @scroll="scroll"  @scrolltolower="reachBottom">
		 
		<cu-custom bgColor="bg-white" :isBack="true">
			<view slot="content" class="text-lg text-bold text-black" >我的钱包</view>
		</cu-custom> 
			 
		
		
		<!-- <view class="flex align-center margin-lr margin-top-sm bg-black radius-30 padding justify-between" @click="goAccount">
			<view class="flex align-center">
				<tn-icon icon="identity-fill" size="44" class="text-white "></tn-icon>
				<text class="text-bold text-white text-lg margin-left-sm" >收款账号</text>
			</view>
			<tn-icon icon="right" size="40" class="text-white "></tn-icon>
		</view> -->
		
		<!-- 第一部分：钱包信息 --> 
		<view class="column hidden margin-top-sm justify-center padding-xl radius-30 relative flex bg-black margin-lr ">
			<!-- <view class="text-xl">
				<text class="cuIcon-questionfill text-white absolute right-0 margin top-0" @click.stop="goArticle('user_withdrawal','商家钱包使用协议')"></text>
			</view> -->
			<view class="flex justify-between">
				<view class="flex column">
				   <text class="text-df margin-bottom-sm opacity-06">钱包余额</text>
				   <text class="text-sl text-bold">{{ wallet.withdrawal_dai }}</text>
				 </view>
				<view class="">
					<view class="flex align-center">
						<text class="text-gray text-df margin-right-xs" @click="goAccount">收款账号</text>
						<tn-icon icon="right" size="30" class="text-gray "></tn-icon>
					</view>
				</view> 
			</view>
			<view class="flex margin-top-xl padding-top align-center justify-between">
				<view class="flex align- flex-1">
				  <text class="text-df margin-right-xs opacity-06">总收益</text>
				  <text class="text-xl text-bold">{{ wallet.wallet_total}}</text>
				</view>
				<view class="flex align-center justify-center flex-1">
				  <text class="text-df margin-right-xs opacity-06">提现中</text>
				  <text class="text-xl text-bold">{{ wallet.withdrawal_ing }}</text>
				</view>
				<view class="flex align-center flex-1 justify-end">
				  <text class="text-df margin-right-xs opacity-06">已提现</text>
				  <text class="text-xl text-bold">{{ wallet.withdrawal_ed }}</text>
				</view>
			</view>
			
			<view class="text-ABC absolute text-white text-sl text-bold margin-right-xl opacity-01 right-0">wallet</view>
		</view>
	  
		<view class="margin-top">
			<view class="w--100">
				<view class="flex radius-30 margin-lr bg-gray flex-1 flex round hidden">  
					<view class="flex-1 flex padding-tb align-center justify-center radius-12 text-center round relative hidden" @click="tabChange" data-index='0' :class='curIndex == 0 ?"text-lg text-bold bg-black text-white" :" text-black"'>
						<text>收益记录</text>
					</view> 
					<view class="flex-1 flex padding-tb align-center justify-center radius-12 text-center round relative hidden"@click="tabChange" data-index='1' :class='curIndex == 1 ?"text-lg text-bold bg-black text-white" :" text-black"'>
						<text>提现记录</text>
					</view>  
				</view>
			</view>
		</view>
		
		<!-- 收益记录 -->
		<view class="flex column margin-lr margin-top" v-if="curIndex == 0">
		  <view class="bg-gray column flex justify-between margin-bottom padding w--100 radius-24 hidden"v-for="(item,index) in list" :key='index'> 
				<view class="flex column">
					<view class="text-bold text-black text-lg">收益金额<text class="text-red  text-xl margin-left">{{item.amount}}</text> </view> 
					<text class="margin-top text-gray">收益时间：{{item.createtime}}</text>
					 
				</view>   
			</view>
		</view>
		
		<!-- 第二部分：提现记录列表 -->
		<view class="flex column margin-lr margin-top" v-if="curIndex == 1">
		  <view class="bg-gray flex align-center justify-between margin-bottom padding w--100 radius-24 hidden"v-for="(item,index) in list" :key='index'> 
				<view class="flex column">
				<view class="text-bold text-black text-lg">提现到{{item.account_type ==1 ?'微信':'支付宝'}}<text class="text-red text-xl margin-left">{{item.amount}}</text> </view> 
				<text class="margin-top text-gray">收款人名：{{item.account_name}}</text>
				<text class="margin-top-xs text-gray">收款账号：{{item.account}}</text> 
				<text class="margin-top-xs text-gray">提现时间：{{item.createtime}}</text>
				<text class="margin-top-xs text-gray" v-if="item.pay_time">打款时间：{{item.pay_time}}</text>
				</view>
			   <text :class="item.status == 1?'text-cyan':item.status == 2?'text-yellow':item.status == 3?'text-red':''">{{item.status == 1?'已通过':item.status == 2?'审核中':item.status == 3?'已拒绝':''}}</text>
			</view>
		  </view>
			  
			  
			<view class="flex margin-top text-gray justify-center opacity-06" v-if='!hasMore  && list.length != 0 '>
				~ 没有更多了 ~
			</view>
			
			<view class="emptyBox flex align-center column" style="position: unset;margin-top:100rpx"v-if='empty'>
				<image src="/static/empty.png"style='margin-top:0'></image>
				<text class="opacity-03 text-gray text-df">~ 暂无相关内容 ~</text>
			</view> 
			  
			<view class="bottonBlock-lg"></view>
			 
			<view class="cu-bar tabbar border-t-l-round border-t-r-round  bg-white padding-bottom-sm foot z-index-9" v-if="wallet.withdrawal_dai > 0">
				<view class="margin-lr relative align-center flex bg-black round hidden flex-1 justify-between subBox"  style="margin-top:-40rpx" @click="showModal"> 
					<view class="flex-1 padding-tb-sm  text-xl flex justify-center align-center" > 
						<tn-icon icon="money-fill" size="50" class="text-white"></tn-icon>
						<text class="text-lg text-white text-bold margin-left-sm">立即提现</text>
					</view> 
				</view> 
			</view>
			
		</scroll-view>
		
		<view class="cu-modal" style="z-index: 999999;" :class="modalNameImage=='Image'?'show':''" @click="modalNameImage = ''">
			<view class="cu-dialog bg-white" style="top: 0; bottom: 0; max-height: 800rpx; max-width: 690rpx; right: 0; margin: auto; border-radius: 40rpx;overflow: unset;" @click.stop="">
				<view class="padding-tb-sm" >
					<view class="padding padding-lr-xl" v-if="account_image">
						<image :src="account_image" :show-menu-by-longpress="true" mode="widthFix" class="w--100"></image>
					</view> 
					<view class="text-bold text-lg text-gray padding-tb">
						收款码
					</view>
				</view> 
				<view class="absolute bottom-0 text-white w--100"style="height:50px;line-height:50px;margin-bottom:-50px;color:#ffffff;font-size:70rpx"@click="modalNameImage = ''">
					<tn-icon icon="close-fill'" size="70" class="text-white"></tn-icon>
				</view>
			</view>
		</view>
		
		<view class="cu-modal" :class="modalName=='bottomModal'?'show':''">
			<view class="cu-dialog radius-t-l-40 radius-t-r-40">
				<view class="cu-bar text-xxl bg-white">
					<view class="action text-cyan margin-right"></view>
					<text class="text-bold text-black text-lg">提现</text>
					<view class="action opacity-03 text-gray" @click="hideModal"><tn-icon icon="close-fill" size="50" class="text-black"></tn-icon></view> 
				</view>
				<view class="bg-white">
					<scroll-view scroll-y class="flex column" style="max-height: 800rpx;margin-bottom: 50rpx;"> 
						<view class="padding-lr padding-bottom">
							<view class="flex">
								<text class="text-bold text-black text-lg">提现金额</text>
							</view>
							<view class="bg-gray margin-top flex align-center justify-between radius-24 padding-lr  h-100">
								<input type="number" :value="amount" placeholder="请输入提现金额" @input="amountChange" class="text-left h--100 flex-1"></input>
								<text class="text-gray opacity-03 margin-right">|</text>
								<text class="text-gray" @click="amountAll">全部提现</text>
							</view>
							<view class="flex margin-top">
								<text class="text-bold text-black text-lg">收款账号</text>
							</view>
							<radio-group name="pay_type" @change="payTypeChange" class="w--100 flex-1 margin-top">
								<label v-for="(item,index) in account" :key="index">
									<view class="flex align-center justify-between padding margin-bottom-sm shadow-gray-light radius-24">
										<view class="flex column"> 
											<text class='text-lg flex text-black '>{{item.name}}</text>
											<view class="flex align-center text-gray margin-top-sm">
												<text class=' flex'>{{item.account_type == 1?'微信':item.account_type == 2?'支付宝':'银行卡'}}账号：{{item.account}}</text>
												<view class=""v-if="item.account_image" @click.stop="showModalImage(item.account_image)">
													<tn-icon icon="qr-code" size="50" class="margin-left-xl text-gray text-lg"></tn-icon>
												</view> 
											</view>
										</view>
										<radio class='black radio checked' :checked="wxChecked":value="item.id" style="transform:scale(0.6)"></radio>
									</view>
								</label> 
							</radio-group>
							<view class="bottonBlock"></view>
						</view>
					</scroll-view>
					 
					<view class="padding-tb-sm cu-bar tabbar foot"  style="box-shadow:unset;position: unset;">
					<view class="margin-lr relative align-center flex bg-black round hidden flex-1 justify-between subBox"   style="margin-top:-40rpx;" @click="withdrawal_ok">
						<view class="flex-1 padding-tb-sm  text-xl flex justify-center align-center" >
							<text class="margin-right-xs " :class="sub.account_id  ? 'cuIcon-writefill' : 'cuIcon-roundaddfill'"></text>
							<text class="text-lg text-bold">确定</text>
						</view> 
					</view> 
					</view>
				</view>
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
				userInfo:'',
				curIndex:0,
				modalName:'',
				modalNameImage:'',
				pageNo: 1,
				pageSize: 10,  
				hasMore:true,
				empty:false,    
				list: [],  
				wallet:{
					withdrawal_dai:0,
					wallet_total:0,
					withdrawal_ing:0,
					withdrawal_ed:0
				},
				amount:'',
				account_id:'', 
				wxChecked:false,
				scrollTop:'',
				
				account:'',
				account_image:'',
		    };
		  },
		methods: {
			goAccount(){
				this.zxj.href('/pages/account/index');
			},
			tabChange(e) {
				this.init()
				this.curIndex = e.currentTarget.dataset.index;
				if(this.curIndex == 0){
					this.getIncome()
				}else{
					this.getWallet()
				}
			},
			async getAccount() { 
				let res = await this.zxj.get("account/getAccount");  
				return res.data
			},
			goArticle(type,title){
				this.zxj.href('/pages/article/index?source=login&type='+type+'&title='+title);
			},
			scroll(e){
				this.scrollTop = e.detail.scrollTop
			},
			payTypeChange(e){
				this.account_id = e.detail.value; 
			},
			amountChange(e){ 
				this.amount = e.detail.value;
				if(e.detail.value > this.wallet.withdrawal_dai){
					this.zxj.toast('最大提现金额为'+this.wallet.withdrawal_dai); 
					this.amount = '';
					return;
				}
			},
			amountAll(e){ 
				this.amount = this.wallet.withdrawal_dai
			},
			init(){
				this.pageNo = 1
				this.pageSize= 10 
				this.hasMore=true
				this.empty=false  
				this.list = []  
			},
			async withdrawal_ok(){ 
				var  params= {
					amount: this.amount, 
					account_id: this.account_id
				} 
				let res = await this.zxj.post('wallet/wallet_add',params); 
				this.zxj.toast(res.msg);
				await this.zxj.sleep()
				this.modalName = ''
				this.amount = '' 
				
				this.curIndex = 1;
				this.init()
				this.getWallet();
				this.getWalletStatistics();
			},
			async getWalletStatistics(){ 
				let res = await this.zxj.get('wallet/getWalletStatistics'); 
				this.wallet = res.data; 
			},
			async showModalImage(image){
				this.modalNameImage = 'Image';
				this.account_image = image;
			},
			async showModal(){ 
				var account = await this.getAccount();
				
				if(account.length == 0){
					var confirm = await this.zxj.confirm('提示','你还没有添加收款账号，现在去添加？');
					if(confirm){
						this.zxj.href('/pages/account_add/index');
					}
					return;
				}
				this.account = account;
				this.modalName = 'bottomModal'
			}, 
			hideModal(){
				this.modalName = ''
			}, 
			async getWallet(){
				var  params= {
					pageNo: this.pageNo,
					pageSize: this.pageSize, 
				} 
				let res = await this.zxj.get('wallet/getWallet',params); 
				if(res.data.length>0){
					this.list = this.list.concat(res.data); 
				} 
				this.empty = res.data.length == 0 && this.pageNo ==1 ? true : false;
				this.hasMore = res.data.length < this.pageSize ? false :true;
			},
			async getIncome(){
				var  params= {
					pageNo: this.pageNo,
					pageSize: this.pageSize, 
				} 
				let res = await this.zxj.get('wallet/getIncome',params); 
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
				this.getWallet(); 
			},
			async getUserInfo(){ 
				var userInfo = uni.getStorageSync('userInfo'); 
				if(userInfo){
					var res = await this.zxj.get('user/getUserinfo'); 
					this.userInfo = res.data;
					uni.setStorageSync('userInfo',res.data);  
					 
				}else{
					uni.removeStorageSync('userInfo');
					this.userInfo = '';
				} 
			}, 
		}, 
		onLoad() {
		 	
		},
		async onShow() { 
			this.init()
			this.getWalletStatistics()
			this.getIncome()
			this.getUserInfo()
		}
	}
</script>

<style scoped> 
	
	.page { 
		height: 100vh; 
	} 
 ::v-deep .cu-custom .cu-bar .action .cuIcon-back {
    opacity: 1;
}
 ::v-deep .cu-bar .action:last-child {
    margin-right: 0rpx!important;
}

.cu-modal.show { 
    z-index: 99999; 
}
.cu-dialog { 
    width: 750rpx;  
    border-radius: 0; 
    bottom: 0;
    left: 0;
    position: fixed;
}
.cardBox{ 
	height: 360rpx;
}
 
</style>