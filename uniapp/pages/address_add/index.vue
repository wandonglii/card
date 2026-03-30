<template>
	<view>
		<view class="page bg-white">
			<view class="bg-white text-lg">
				<cu-custom bgColor="bg-white" :isBack="true"><view slot="content" class="text-black text-bold ">{{sub.address_id?'编辑':'添加'}}地址</view></cu-custom>
			</view> 
			
			<view class="flex padding-lr margin-top-sm column text-black">
				<view class="flex column">
					<view class="flex align-center">
						<text class="text-bold text-lg">姓名</text><text class="text-red margin-left-xs m-t">*</text>
					</view>
					<view class="bg-gray radius-24 padding-lr margin-top h-100">
						<input type="text" placeholder="请输入姓名" v-model='sub.name' class="text-left h--100"></input>
					</view>
				</view>
				<view class="flex column margin-top">
					<view class="flex align-center">
						<text class="text-bold text-lg">手机号</text><text class="text-red margin-left-xs m-t">*</text>
					</view>
					<view class="bg-gray flex align-center justify-between radius-24 h-100 padding-lr margin-top">
						<input type="number" placeholder="请输入电话" maxlength="11" v-model='sub.phone' class="text-left flex-1 h--100"></input>
						<!-- #ifdef MP-WEIXIN -->
						<button open-type="getPhoneNumber" @getphonenumber="getPhone" class="bg-black  text-sm padding-lr-sm round">
							一键获取
						</button>
						<!-- #endif -->
					</view>
				</view>   
				<view class="flex column margin-top">
				 	<view class="flex align-center">
				 		<text class="text-bold text-lg">省市区</text><text class="text-red margin-left-xs m-t">*</text>
				 	</view>
				 	<view class="bg-gray flex align-center justify-between radius-24 h-100 padding-lr margin-top">
				 		<picker @columnchange="pickerChange" @change="picker" :value="cityIndex" class="w--100 text-lg" mode='multiSelector' :range="city">
							<view class="flex align-center flex-1 justify-between">
								<view class="text-black opacity-05" v-if="cityIndex ==''">请选择省市区</view>
								<view :class="sub.cityText?'text-black':'text-gray'" v-else>
									{{sub.cityText?sub.cityText:'请选择省市区'}}
								</view>
								<tn-icon icon="right" class="text-gray" size="40"></tn-icon> 
							</view>
						</picker>
				 	</view>
				</view> 
				<view class="flex column margin-top">
					<view class="flex align-center">
						<text class="text-bold text-lg">详细地址</text><text class="text-red margin-left-xs m-t">*</text>
					</view>
					<view class="bg-gray flex align-center radius-24 padding margin-top">
						<textarea  placeholder="请输入详细地址..." v-model='sub.address' class="w--100 text-lg"></textarea>
					</view> 
				</view>
			</view> 
  
			
			<view class="flex footbar justify-center">
				<view class="cu-bar tabbar border-t-l-round border-t-r-round  bg-white padding-bottom-sm foot">
					<view class="margin-lr shadow-gray relative align-center flex bg-black round hidden h--100 flex-1 justify-center  padding-lr bottomBox"  style="margin-top:-40rpx" @click="submit"> 
						<text class="text-lg text-bold margin-left-sm">{{sub.address_id?'提交修改':'提交'}}</text>
					</view> 
				</view> 
			</view>
			
			<view class="bottonBlock-lg"></view>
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
				cityList:'',
				city:[],
				cityIndex:[0,0,0],
				 
				sub:{
					name:'', 
					phone:'',
					province_code:'',
					city_code:'',
					area_code:'',
					province:'',
					city:'',
					area:'',
					address:'',
					cityText:'',
					address_id:''
				}
			};
		},
		methods: {
			async getAddressList(){ 
				var  params= {
					address_id: this.sub.address_id
				}
				let res = await this.zxj.get('address/getAddressList',params);
				var data = res.data[0]
				this.sub.name = data.name;
				this.sub.phone = data.phone;
				this.sub.province_code = data.province_code;
				this.sub.city_code = data.city_code;
				this.sub.area_code = data.area_code;
				this.sub.province = data.province;
				this.sub.city = data.city;
				this.sub.area = data.area;
				this.sub.address = data.address;
				this.sub.cityText = data.cityText;
				
				this.sub.cityText = data.province + " " + data.city + " " + data.area;
				
				
				var that = this; 
				var provinceChildren = '';
				var cityChildren = '';
				
				that.cityList.forEach(function(item,index){
					if(item.type == 1 && item.name == data.province){
						that.cityIndex[0] = index;
						// provinceChildren = that.toArr(item.children)
					}
				})
 

				var provinceChildren = that.cityList[that.cityIndex[0]].children; 
				that.city[1] = that.toArr(provinceChildren); 
				
				provinceChildren.forEach(function(item,index){  
					if(item.name == data.city){
						that.cityIndex[1] = index; 
					}
				})
		 
				var cityChildren = that.cityList[that.cityIndex[0]].children[that.cityIndex[1]].children; 
				that.city[2] = that.toArr(cityChildren); 
			
				cityChildren.forEach(function(item,index){
					if(item.name == data.area){
						that.cityIndex[2] = index; 
					}
				}) 
			},
			picker: function(e) {
				let value = e.detail.value;
				if (this.cityList.length > 0) {
					let province_code = this.cityList[value[0]].code
					let city_code = this.cityList[value[0]].children[value[1]].code
					let area_code = this.cityList[value[0]].children[value[1]].children[value[2]].code
					let province = this.cityList[value[0]].name
					let city = this.cityList[value[0]].children[value[1]].name
					let area = this.cityList[value[0]].children[value[1]].children[value[2]].name
					this.sub.province_code = province_code;
					this.sub.city_code = city_code;
					this.sub.area_code = area_code;
					this.sub.province = province;
					this.sub.city = city;
					this.sub.area = area;
					this.sub.cityText = province + " " + city + " " + area; 
				}
			},
			toArr(object) {
				let arr = [];
				for (let i in object) {
					arr.push(object[i].name);
				}
				return arr;
			},
			pickerChange(e){
				//第几列 下标从0开始
				let column = e.detail.column;
				//第几行 下标从0开始
				let value = e.detail.value;
				if (column === 0) {
					this.city = [
						this.city[0],
						this.toArr(this.cityList[value].children),
						this.toArr(this.cityList[value].children[0].children),
					];
					this.cityIndex = [value, 0, 0]
				}
				if(column === 1){
					this.city = [
						this.city[0],
						this.city[1],
						this.toArr(this.cityList[this.cityIndex[0]].children[value].children)
					];
					this.cityIndex = [this.cityIndex[0], value, 0]
				}
				if(column === 2){ 
					this.cityIndex = [this.cityIndex[0], this.cityIndex[1], value]
				}
				console.log(this.city) 
			},
			async getCity(){
				var res = await this.zxj.get('city/getCity');
				this.cityList = res.data;
				
				var provinces = []; 
				this.city[0] = this.toArr(res.data);
				
				var city = []; 
				this.city[1] = this.toArr(res.data[0].children);
				
				var area = []; 
				this.city[2] = this.toArr(res.data[0].children[0].children);
				
			},
			async submit(){
				if(!this.sub.name){
					this.zxj.toast('请输入收货人姓名');
					return;
				} 
				if(!this.sub.phone){
					this.zxj.toast('请输入收货人手机号');
					return;
				} 
				if(!this.sub.cityText){
					this.zxj.toast('请选择收货城市');
					return;
				}  
				if(!this.sub.address){
					this.zxj.toast('请输入详细收货地址');
					return;
				}
				 
				var res = await this.zxj.post('address/address_add',this.sub);
				console.log(res)
				this.zxj.toast('提交成功');
				await this.zxj.sleep(); 
				this.zxj.back();
			},
			async getPhone(e){
				var code = e.detail.code;
				console.log(code) 
				let res = await this.zxj.get('comm/getPhone',{code:code});
				if(res.code == 1){
					this.sub.phone = res.data.phone
				} 
			},
			 
			async getUserInfo(){ 
			 	var userInfo = uni.getStorageSync('userInfo'); 
			 	if(userInfo){
			 		var res = await this.zxj.get('user/getUserinfo'); 
			 		this.userInfo = res.data;
					this.sub = res.data 
			 		uni.setStorageSync('userInfo',res.data); 
			 		 
			 	} 
			},
		},
		async onLoad(e) {  
			await this.getCity();
			if(e && e.address_id){
				this.sub.address_id = e.address_id; 
				this.getAddressList()
			}
		},
		onShow() {
			
		}
	}
</script>

<style>
	.page {
		height: 100vh;
	}
	.re_add{
		height: 40rpx;
		    display: flex;
		    align-items: center;
		    justify-content: center;
			background-color: rgba(0,0,0,.5);
	}
	.avatarBox{
		width: 168rpx;height:168rpx;min-width: 168rpx;min-height:168rpx
	}
	
</style>