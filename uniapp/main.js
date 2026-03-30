import Vue from 'vue'
import App from './App'

import zxj from './utils/httpRequest.js' 
Vue.prototype.zxj = zxj;

import card from './pages/card/index.vue'
Vue.component('card',card)

import my from './pages/my/index.vue'
Vue.component('my',my)

import mall from './pages/mall/index.vue'
Vue.component('mall',mall)

import website from './pages/website/index.vue'
Vue.component('website',website) 

import cuCustom from './colorui/components/cu-custom.vue'
Vue.component('cu-custom',cuCustom)

Vue.config.productionTip = false

App.mpType = 'app'

const app = new Vue({
    ...App
})
app.$mount()

 



