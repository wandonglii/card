<template>
	<view> 
		<view class="bg-white w--100" :style="{height:CustomBar+'px'}">
			<view class="flex z-index-999999 bg-white text-black align-center fixed top-0 w--100" :style="{height:CustomBar-StatusBar+'px',marginTop:StatusBar+'px'}"> 
				<view class="" @click="goBack">
					<tn-icon icon="left" size="40" class="margin-left-sm"></tn-icon>
				</view>
				<view class="round bg-gray margin-left-sm flex align-center" style="width:calc(100% - 150px)" :style="{height:MenuButtonHeight+4+'px'}">
					<input type="text" class="flex-1 text-df margin-left" :focus="searchFocus" @input="searchChange" confirm-type="search" @confirm='search' v-model='search_value' placeholder="输入姓名搜索..."/>
					<view class=""@click='search'>
						<tn-icon icon="search" size="40" top='-2rpx' class="margin-lr"></tn-icon> 
					</view>
				</view>
			</view>
		</view> 
		
		<scroll-view scroll-y class="page fixed bg-white" @scrolltolower="reachBottom">
		  
			<view class="grid row-gap-30 margin-lr margin-top-sm">
				<view class="flex align-center bg-gray radius-30  padding justify-between " v-for="(item,index) in list" :key="index">
					<view class="flex align-center flex-1 justify-center">
						<view class="flex column w--100 text-black">
							<view class="flex align-center justify-between">
								<view class="flex column">
									<view class="flex align-center">
										<text class="text-lg text-bold text-black">{{item.name||'微信用户'}}</text>  
									</view>
									 
									<text class="text-sm margin-top-sm text-gray">{{item.createtime}}</text>
								</view>
								<view class="cu-avatar solids xl round margin-left-lg self-start" style="min-width:128rpx;background-color: #ffffff!important;" :style="{'background-image':'url('+item.avatar+')'}">
									<tn-icon v-if="!item.avatar" class="text-gray" icon="my" size="80"></tn-icon> 
								</view>
							</view>
							
							<view class="flex align-center solid-top padding-top margin-top grid-4 column-gap-20 margin-top-sm">
								
								<view class="bg-white round  text-center padding-lr-sm padding-tb-xs" @click="customerClick(index)"> 
									<picker @change="customertagsChange" :range="customertagsPicker">
										<text class="text-sm text-black">转为我的</text>
									</picker>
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
				list:[],
				pageNo: 1,
				pageSize: 10,  
				hasMore:true,
				empty:false,     
				search_value:'', 
				customerIndex:'',
				customertags_name:'',
				customertags_id:'',
				customertagsList:[],
				customertagsPicker:[]
			};
		},
		methods: { 
			customerClick(index){
				this.customerIndex = index;
			},
			async customertagsChange(e){
				var index = e.detail.value;
				this.customertags_id = this.customertagsList[index].id;
				this.customertags_name = this.customertagsList[index].name;
				this.changeMyCustomer()
			}, 
			async getCustomertags(){ 
				let res = await this.zxj.get('channel/getCustomertags'); 
				if(res.data.length>0){
					this.customertagsList = res.data;  
					var tags = [];
					res.data.forEach(function(item,index){
						tags.push(item.name)
					})
					this.customertagsPicker = tags;
				}    
			},
			async changeMyCustomer(){
				var confimRes = await this.zxj.confirm('提示','确定将此用户转为自己的客户吗？',true);
				if(!confimRes){ return; }
				
				var params = { customer_id:this.list[this.customerIndex].id,customertags_id:this.customertags_id };
				let res = await this.zxj.post('customer/changeMyCustomer',params);
				this.list.splice(this.customerIndex,1);
				var confimRes = await this.zxj.confirm('提示','转换成功！此客户信息已在【我的->我的客户->'+this.customertags_name+'】中展示',false);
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
				if(this.search_value){
					params.search_value = this.search_value;
				} 
				let res = await this.zxj.get('customer/getClueCustomer',params); 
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
			goBack(){
				uni.navigateBack()
			},  
			goMycustomerviewslog(from_user_id){
				this.zxj.href('/pages/mycustomerviewslog/index?source=clue&from_user_id='+from_user_id)
			} 
		}, 
		onLoad() {  
		},
		async onShow() {
			this.init()  
			await this.getCustomertags() 
			await this.getCustomer();
		 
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