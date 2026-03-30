<template>
	<view> 
		<view class="bg-white w--100" :style="{height:CustomBar+'px'}">
			<view class="flex z-index-999999 bg-white text-black align-center fixed top-0 w--100" :style="{height:CustomBar-StatusBar+'px',marginTop:StatusBar+'px'}"> 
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
		 
		<scroll-view scroll-y class="page fixed bg-white" @scrolltolower="reachBottom">  
		 
			<view class="fixed bg-white z-index-999999 relative w--100 h-50">
				<scroll-view scroll-x class="bg-white nav" scroll-with-animation :scroll-left="scrollLeft">
					<view class="cu-item relative text-black" v-for="(item,index) in channelList" :key="index" @tap="tabSelect" :data-index="index">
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
		 
			<view class="cu-card dynamic">
				<view class="cu-item border-top-lg padding-top-xs"v-for="(item,index) in list" :key="index"> 
					<view class="margin-top text-black padding-lr">
						<rich-text :nodes="item.content"></rich-text>
					</view>
					<view class="text-gray flex align-center padding-lr margin-top-sm text-sm">
						{{item.createtime}}
					</view>
					<view class="padding-lr column-gap-15  row-gap-15 margin-top" :class="item.type == 1 ?'grid-3':'grid-1'">
						<template v-if="item.type == 1">
							<view class="bg-img hidden radius" :style="{'background-image':'url('+vo+')'}"  style="padding-top:100%" v-for="(vo,i) in item.images" :key="i" @click="previewImage(index,i)">
							</view>
						</template>
						<template v-else>
							<video :src="item.video" controls class='w--100'></video>
						</template>
					</view>
					
					<view class="text-gray text-sm text-right padding align-center">
						<view class="bg-gray radius-12 hidden flex align-center flex-1">
							<view class="flex align-center padding-lr padding-tb-sm flex-1 bg-gray">
								<view class="flex align-center" @click="down(index,item.type)">
									<tn-icon icon="folder-download-fill" class="text-black margin-right-xs" size="40"></tn-icon>下载素材 
								</view>
								<text class="text-gray margin-left">{{item.downs}}次</text>
							</view>
							<view class="flex align-center padding-lr padding-tb-sm flex-1 bg-gray">
								<view class="flex align-center" @click="copyTextToClipboard(item.content,index)">
									<tn-icon icon="copy-fill" class="text-black margin-right-xs" size="40"></tn-icon>复制文案
								</view>
								<text class="text-gray margin-left">{{item.copys}}次</text>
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
				tabcur: 0,
				scrollLeft: 0, 
				channelList:[],
				copywritingchannel_id:'',
				search_value:'',
				
				list:[],
				pageNo: 1,
				pageSize: 10,  
				hasMore:true,
				empty:false,    
			};
		},
		methods: {
			
			previewImage(index,i) {
				uni.previewImage({
					current: i, // 当前显示图片索引
					urls: this.list[index].images // 需要预览的图片 URL 列表
				});
			}, 
			down(index,type){
				var that = this;
				var arr = [];
				if(type == 1){
					arr = that.list[index].images
				}
				if(type == 2){
					arr = [that.list[index].video] 
				} 
				var n = 0
				 
			
				arr.forEach(function(item,index){  
					uni.downloadFile({
					    url: item, // 图片的网络地址
					    success: (res) => { 
					        if (res.statusCode === 200) {
					            const tempFilePath = res.tempFilePath; // 临时文件路径
					            // 你可以在这里使用tempFilePath来显示图片，或者进一步处理
					 
					            // （可选）保存到相册
					            uni.saveImageToPhotosAlbum({
					                filePath: tempFilePath,
					                success: () => {
										n++;
										if(arr.length == n){
											that.setInc(that.list[index].id,'downs');
											that.list[index].downs = that.list[index].downs+1
										} 
										that.zxj.toast('图片已保存到相册')   
					                },
					                fail: (err) => {
										that.zxj.toast('保存图片到相册失败')  
					                }
					            });
					        } else {
								that.zxj.toast('下载图片失败')  
					        }
					    },
					    fail: (err) => {
							that.zxj.toast('下载图片失败') 
					    }
					});
				})
				 
			},
			async setInc(id,type){
				let res = await this.zxj.get('copywriting/setInc',{copywriting_id:id,type:type});  
			},
			stripHTMLTagsAndStyles(htmlString) {
			    // 正则表达式解释：
			    // <[^>]*?> 匹配所有 HTML 标签（包括带有属性的标签）
			    // \s*style="[^"]*"\s* 匹配 style 属性及其内容（包括前后的空白字符）
			    // 替换为空字符串，即删除这些匹配的内容
			    return htmlString.replace(/<[^>]*?>|\s*style="[^"]*"\s*/g, '');
			},
			copyTextToClipboard(text,index) {
				text = this.stripHTMLTagsAndStyles(text)
				var that = this; 
				uni.setClipboardData({
					data: text,
					success: function () {  
						that.zxj.toast('复制成功')
						that.setInc(that.list[index].id,'copys');
						that.list[index].copys = that.list[index].copys+1
					},
					fail: function () { 
					  console.error('复制失败'); 
					}
				});
			},
			searchChange(e){ 
				if(!e.detail.value){
					this.init()
					this.getCopywriting()
				}
			},
			search(){
				this.init()
				this.getCopywriting()
			},
			async getCopywritingChannel(){ 
				let res = await this.zxj.get('channel/getCopywritingChannel'); 
				if(res.data.length>0){
					this.channelList = res.data; 
				}    
			},
			init(){
				this.list = [];
				this.pageNo = 1;
				this.hasMore = true;
				this.empty = false;
			},
			async getCopywriting(){
				var  params= {
					pageNo: this.pageNo,
					pageSize: this.pageSize, 
				}  
				if(this.search_value){
					params.search_value = this.search_value;
				}
				if(this.copywritingchannel_id){
					params.copywritingchannel_id = this.copywritingchannel_id;
				}
				let res = await this.zxj.get('copywriting/getCopywriting',params); 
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
				this.getCopywriting(); 
			},
			goBack(){
				uni.navigateBack()
			},
			tabSelect(e) {
				this.tabcur = e.currentTarget.dataset.index;
				this.scrollLeft = (e.currentTarget.dataset.index - 1) * 60 ;
				this.copywritingchannel_id = this.channelList[this.tabcur].id;
				this.init();
				this.getCopywriting();
			},
		}, 
		onReady() {
		 	
		 },
		onShow() {
			this.init();
			this.getCopywriting() 
			this.getCopywritingChannel()
		}
	}
</script>

<style scoped> 
	
	.page { 
		height: 100vh; 
	}
	.two-img{
		width:230rpx;
		height:230rpx;
		max-width:230rpx;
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
	.cu-card>.cu-item { 
	    margin: 0;
	} 
	.cu-list.menu-avatar>.cu-item:after, .cu-list.menu>.cu-item:after {
		border:none
	}
</style>