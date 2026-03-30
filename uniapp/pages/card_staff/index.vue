<template>
	<view>
		 
		<card :source='source' :share_card_id='share_card_id'></card>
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
				source:'website',
				share_card_id: ''
			};
		},
		methods: {  
		}, 
		onLoad(e) {
			if(e && e.share_card_id){
				this.share_card_id = e.share_card_id
			}
		},
		onShow() {
			console.log("success")
		}
	}
</script>

<style scoped> 
	
	.page { 
		height: 100vh; 
	} 
	::v-deep .bottonBlock-lg{
		height:40rpx;
	}
 
</style>