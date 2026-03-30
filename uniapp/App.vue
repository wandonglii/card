<script>
	import Vue from 'vue'
	export default { 
		onLaunch: function(options) { 
			  
			uni.getSystemInfo({
				success: function(e) {
					// #ifndef MP
					Vue.prototype.StatusBar = e.statusBarHeight;
					if (e.platform == 'android') {
						Vue.prototype.CustomBar = e.statusBarHeight + 50;
					} else {
						Vue.prototype.CustomBar = e.statusBarHeight + 45;
					};
					// #endif

					// #ifdef MP-WEIXIN
					Vue.prototype.StatusBar = e.statusBarHeight;
					let custom = wx.getMenuButtonBoundingClientRect();
					Vue.prototype.Custom = custom;
					Vue.prototype.CustomBar = custom.bottom + custom.top - e.statusBarHeight;
					Vue.prototype.MenuButtonHeight = custom.height;
					Vue.prototype.MenuButtonWidth = custom.width;
					// #endif		

					// #ifdef MP-ALIPAY
					Vue.prototype.StatusBar = e.statusBarHeight;
					Vue.prototype.CustomBar = e.statusBarHeight + e.titleBarHeight;
					// #endif
				}
			}) 
		},
		onShow: function() {
			console.log('App Show')
		},
		onHide: function() {
			console.log('App Hide')
		}

	}
</script>

<style>
	@import "colorui/main.css";
	.border-top-lg{
		border-top:20rpx solid #f9f9f9
	}
	.w-196{
		width: 196rpx;
	}
	.h-196 {
		height:196rpx
	}
	.h-50 {
		height:50px
	}
	.bgShadow{box-shadow: 4rpx 8rpx 10rpx rgba(26, 26, 26, 0.2);}
	.border-t-l{
			border-top-left-radius: 24rpx;
		}
		.border-t-r{
			border-top-right-radius: 24rpx;
		}
		.border-b-l{
			border-bottom-left-radius: 24rpx;
		}
		.border-b-r{
			border-bottom-right-radius: 24rpx;
		}
		.border-t-l-round{
			border-top-left-radius: 120rpx;
		}
		.border-t-r-round{
			border-top-right-radius: 120rpx;
		}
		.border-b-l-round{
			border-bottom-left-radius: 120rpx;
		}
		.border-b-r-round{
			border-bottom-right-radius: 120rpx;
		}
		.line-white::after{opacity: .1;}
		
		.bottonBlock{
			height:100rpx
		} 
		.bottonBlock-lg{
			height:260rpx
		}
		.bottonBlock-xl{
			height:460rpx
		}
		.cu-bar.foot { 
		    z-index: 9999; 
		}
		.cu-avatar { 
		    background-color: rgba(255, 255, 255, .1)!important; 
		}
		textarea::placeholder {
			color: #808080!important; /* 灰色的placeholder文本 */
		}
		.font-weight-200{font-weight:200;}
		.subBox{height: 126rpx!important;min-height: 126rpx!important;}
		.lightBg::before{
			display:block;
			content:'';
			background-color: rgba(255,255,255,.3);
			position: absolute;
			width: 100%;
			height:100%; 
			right:0; 
		}
		
		::v-deep .u-popup__content{ 
		    border-top-left-radius: 30rpx;
		    border-top-right-radius: 30rpx;
		    overflow: hidden;
		}
		.grid-3{
			display: grid;
			grid-template-columns:1fr 1fr 1fr;
		}
	.grid-4{
		display: grid;
		grid-template-columns:1fr 1fr 1fr 1fr;
	}
	.column-gap-15{
		column-gap:15rpx;
	}
	.row-gap-15{
		row-gap:15rpx;
	}
	.column-gap-20{
		column-gap:20rpx;
	}
	.cu-bar.foot { 
	    box-shadow: unset;
	}
	input{
		font-size: 32rpx;
	}
	.row-gap-20{
		row-gap:20rpx;
	} 
	.column-gap-30{
		column-gap:30rpx;
	}
	.row-gap-30{
		row-gap:30rpx;
	}  
	  
	.bottomBox{
		height: 126rpx!important;
		min-height: 126rpx!important;
	}
	.nav-list {
		display: flex;
		flex-wrap: wrap;
		padding: 0px 40upx 0px;
		justify-content: space-between;
	}

	.nav-li {
		padding: 30upx;
		border-radius: 12upx;
		width: 45%;
		margin: 0 2.5% 40upx; 
		background-size: cover;
		background-position: center;
		position: relative;
		z-index: 1;
	}

	.nav-li::after {
		content: "";
		position: absolute;
		z-index: -1;
		background-color: inherit;
		width: 100%;
		height: 100%;
		left: 0;
		bottom: -10%;
		border-radius: 10upx;
		opacity: 0.2;
		transform: scale(0.9, 0.9);
	}

	.nav-li.cur {
		color: #fff;
		background: rgb(94, 185, 94);
		box-shadow: 4upx 4upx 6upx rgba(94, 185, 94, 0.4);
	}

	.nav-title {
		font-size: 32upx;
		font-weight: 300;
	}

	.nav-title::first-letter {
		font-size: 40upx;
		margin-right: 4upx;
	}

	.nav-name {
		font-size: 28upx;
		text-transform: Capitalize;
		margin-top: 20upx;
		position: relative;
	}

	.nav-name::before {
		content: "";
		position: absolute;
		display: block;
		width: 40upx;
		height: 6upx;
		background: #fff;
		bottom: 0;
		right: 0;
		opacity: 0.5;
	}

	.nav-name::after {
		content: "";
		position: absolute;
		display: block;
		width: 100upx;
		height: 1px;
		background: #fff;
		bottom: 0;
		right: 40upx;
		opacity: 0.3;
	}

	.nav-name::first-letter {
		font-weight: bold;
		font-size: 36upx;
		margin-right: 1px;
	}

	.nav-li text {
		position: absolute;
		right: 30upx;
		top: 30upx;
		font-size: 52upx;
		width: 60upx;
		height: 60upx;
		text-align: center;
		line-height: 60upx;
	}

	.text-light {
		font-weight: 300;
	}

	@keyframes show {
		0% {
			transform: translateY(-50px);
		}

		60% {
			transform: translateY(40upx);
		}

		100% {
			transform: translateY(0px);
		}
	}

	@-webkit-keyframes show {
		0% {
			transform: translateY(-50px);
		}

		60% {
			transform: translateY(40upx);
		}

		100% {
			transform: translateY(0px);
		}
	}
</style>
