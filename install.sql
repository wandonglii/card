CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_account` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `name` varchar(30) DEFAULT NULL COMMENT '收款人姓名',
  `account_type` tinyint(1) DEFAULT NULL COMMENT '收款方式:1=微信,2=支付宝',
  `account_image` varchar(255) DEFAULT NULL COMMENT '收款码',
  `account` varchar(50) DEFAULT NULL COMMENT '收款账号',
  `user_id` int(10) DEFAULT NULL COMMENT '用户ID',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `status` tinyint(1) DEFAULT '1' COMMENT '展示状态:1=正常,2=隐藏',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COMMENT='收款账号管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_express` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `name` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL COMMENT '快递名称',
  `code` varchar(50) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL COMMENT '代码',
  `initial` varchar(10) CHARACTER SET utf8 COLLATE utf8_unicode_ci DEFAULT NULL COMMENT '首字母',
  `status` tinyint(1) DEFAULT '1' COMMENT '展示状态:1=正常,2=隐藏',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=738 DEFAULT CHARSET=utf8mb4 COMMENT='快递公司管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_address` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `user_id` int(10) DEFAULT NULL COMMENT '用户ID',
  `province_code` int(10) DEFAULT NULL COMMENT '省份编码',
  `city_code` int(10) DEFAULT NULL COMMENT '城市编码',
  `area_code` int(10) DEFAULT NULL COMMENT '区县编码',
  `province` varchar(50) DEFAULT NULL COMMENT '省份',
  `city` varchar(50) DEFAULT NULL COMMENT '城市',
  `area` varchar(50) DEFAULT NULL COMMENT '区县',
  `address` varchar(50) DEFAULT NULL COMMENT '详细地址',
  `name` varchar(10) DEFAULT NULL COMMENT '姓名',
  `phone` bigint(11) DEFAULT NULL COMMENT '电话',
  `is_default` tinyint(1) DEFAULT '2' COMMENT '是否默认:1=是,2=否',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `status` tinyint(1) DEFAULT '1' COMMENT '展示状态:1=正常,2=隐藏',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COMMENT='用户收货地址管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_area` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `code` varchar(40) NOT NULL COMMENT '城市编码',
  `name` varchar(50) NOT NULL COMMENT '名称',
  `short_name` varchar(50) NOT NULL COMMENT '简称',
  `type` int(1) NOT NULL COMMENT '层级:1=省份,2=城市,3=区县,4=街道',
  `parent_code` varchar(255) DEFAULT NULL COMMENT '父级城市编码',
  `lng` varchar(20) DEFAULT NULL COMMENT '经度',
  `lat` varchar(20) DEFAULT NULL COMMENT '纬度',
  `sort` int(6) DEFAULT NULL COMMENT '排序',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `status` enum('normal','hidden') DEFAULT 'normal' COMMENT '开放状态',
  PRIMARY KEY (`id`),
  KEY `idx_code` (`code`),
  KEY `idx_parentcode` (`parent_code`),
  KEY `idx_sort` (`sort`) USING BTREE,
  KEY `idx_id` (`id`) USING BTREE,
  KEY `idx_status` (`status`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=3841 DEFAULT CHARSET=utf8mb4 COMMENT='省市区管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_article` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `websitechannel_id` int(10) DEFAULT NULL COMMENT '官网栏目ID',
  `title` varchar(100) DEFAULT '' COMMENT '标题',
  `content` longtext COMMENT '内容',
  `cover_image` varchar(255) DEFAULT '' COMMENT '封面',
  `weigh` int(10) DEFAULT '0' COMMENT '权重',
  `views` int(10) DEFAULT '0' COMMENT '浏览量',
  `isrecommend` tinyint(1) DEFAULT '0' COMMENT '推荐:1=是,0=否',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `status` tinyint(1) DEFAULT '1' COMMENT '展示状态:1=正常,0=隐藏',
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`) USING BTREE,
  KEY `weigh` (`weigh`) USING BTREE,
  KEY `idx_id` (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COMMENT='资讯动态管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_card` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `user_id` int(10) DEFAULT NULL COMMENT '用户ID',
  `name` varchar(50) DEFAULT NULL COMMENT '姓名',
  `position` varchar(100) DEFAULT NULL COMMENT '职位',
  `email` varchar(50) DEFAULT NULL COMMENT '邮箱',
  `likes` int(10) DEFAULT '0' COMMENT '点赞数',
  `views` int(10) DEFAULT NULL COMMENT '浏览数',
  `wechat` varchar(100) DEFAULT NULL COMMENT '微信号',
  `wechat_image` varchar(255) DEFAULT NULL COMMENT '微信二维码',
  `images` varchar(2000) DEFAULT NULL COMMENT '名片封面',
  `video` varchar(255) DEFAULT NULL COMMENT '名片视频',
  `video_image` varchar(255) DEFAULT NULL COMMENT '名片视频封面',
  `phone` varchar(100) DEFAULT NULL COMMENT '手机号',
  `minicode_image` varchar(255) DEFAULT NULL COMMENT '名片小程序码',
  `weigh` int(10) DEFAULT NULL COMMENT '权重',
  `isrecommend` int(11) DEFAULT '0' COMMENT '推荐:1=是,0=否',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `status` tinyint(1) DEFAULT '1' COMMENT '展示状态:1=正常,2=隐藏',
  PRIMARY KEY (`id`),
  KEY `idx_id` (`id`) USING BTREE,
  KEY `idx_phone` (`phone`) USING BTREE,
  KEY `idx_name` (`name`) USING BTREE,
  KEY `idx_status` (`status`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COMMENT='名片管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_channel` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `name` varchar(30) DEFAULT '' COMMENT '名称',
  `weigh` int(1) DEFAULT '0' COMMENT '权重',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `status` tinyint(1) DEFAULT '1' COMMENT '展示状态:1=正常,0=隐藏',
  PRIMARY KEY (`id`),
  KEY `weigh` (`weigh`,`id`),
  KEY `status` (`status`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COMMENT='产品分类管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_comment` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `order_id` int(10) DEFAULT NULL COMMENT '订单ID',
  `product_id` int(10) DEFAULT NULL COMMENT '商品ID',
  `user_id` int(1) DEFAULT NULL COMMENT '用户ID',
  `content` longtext COMMENT '内容',
  `images` varchar(1000) DEFAULT NULL COMMENT '图片',
  `isrecommend` tinyint(1) DEFAULT '0' COMMENT '推荐:1=是,0=否',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `status` tinyint(1) DEFAULT '1' COMMENT '展示状态:1=正常,2=隐藏',
  PRIMARY KEY (`id`),
  KEY `idx_id` (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COMMENT='评论管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_copywriting` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `copywritingchannel_id` int(10) DEFAULT NULL COMMENT '文案栏目ID',
  `type` tinyint(1) DEFAULT '1' COMMENT '展示类型:1=图文,2=视频',
  `title` varchar(100) DEFAULT '' COMMENT '标题',
  `content` longtext COMMENT '内容',
  `images` varchar(2000) DEFAULT '' COMMENT '图片',
  `video` varchar(255) DEFAULT NULL COMMENT '视频',
  `weigh` int(10) DEFAULT '0' COMMENT '权重',
  `copys` int(10) DEFAULT '0' COMMENT '复制数',
  `downs` int(10) DEFAULT '0' COMMENT '下载数',
  `isrecommend` tinyint(1) DEFAULT '0' COMMENT '推荐:1=是,0=否',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `status` tinyint(1) DEFAULT '1' COMMENT '展示状态:1=正常,0=隐藏',
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`) USING BTREE,
  KEY `weigh` (`weigh`) USING BTREE,
  KEY `idx_id` (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COMMENT='推广文案管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_copywritingchannel` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `name` varchar(30) DEFAULT '' COMMENT '名称',
  `weigh` int(1) DEFAULT '0' COMMENT '权重',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `status` tinyint(1) DEFAULT '1' COMMENT '展示状态:1=正常,0=隐藏',
  PRIMARY KEY (`id`),
  KEY `weigh` (`weigh`,`id`),
  KEY `status` (`status`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COMMENT='推广文案分类管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_customer` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `user_id` int(10) DEFAULT NULL COMMENT '客户用户ID',
  `staff_user_id` int(10) DEFAULT NULL COMMENT '员工用户ID',
  `customertags_id` int(10) DEFAULT NULL COMMENT '标签ID',
  `name` varchar(30) DEFAULT NULL COMMENT '客户姓名',
  `phone` bigint(11) DEFAULT NULL COMMENT '手机号码',
  `weigh` int(1) DEFAULT '0' COMMENT '权重',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `status` tinyint(1) DEFAULT '1' COMMENT '展示状态:1=正常,0=隐藏',
  PRIMARY KEY (`id`),
  KEY `weigh` (`weigh`,`id`),
  KEY `status` (`status`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COMMENT='客户管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_customerfollowup` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `customer_id` int(10) DEFAULT NULL COMMENT '客户ID',
  `staff_user_id` int(11) DEFAULT NULL COMMENT '员工用户ID',
  `content` longtext COMMENT '跟进内容',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `status` tinyint(1) DEFAULT '1' COMMENT '展示状态:1=正常,0=隐藏',
  PRIMARY KEY (`id`),
  KEY `weigh` (`id`),
  KEY `status` (`status`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COMMENT='客户跟进记录管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_customertags` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `name` varchar(30) DEFAULT '' COMMENT '名称',
  `is_default` tinyint(1) DEFAULT '2' COMMENT '是否默认:1=是,2=否',
  `weigh` int(1) DEFAULT '0' COMMENT '权重',
  `status` tinyint(1) DEFAULT '1' COMMENT '展示状态:1=正常,0=隐藏',
  PRIMARY KEY (`id`),
  KEY `weigh` (`weigh`,`id`),
  KEY `status` (`status`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='客户标签管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_feedback` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) DEFAULT NULL COMMENT '用户ID',
  `title` varchar(30) DEFAULT NULL COMMENT '标题',
  `content` varchar(2000) DEFAULT '' COMMENT '建议反馈内容',
  `reply_content` varchar(2000) DEFAULT NULL COMMENT '平台回复',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `status` enum('normal','hidden') DEFAULT 'normal' COMMENT '状态',
  PRIMARY KEY (`id`),
  KEY `type` (`title`),
  KEY `weigh` (`id`),
  KEY `type_2` (`title`)
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COMMENT='意见反馈管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_help` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(30) DEFAULT NULL COMMENT '标题',
  `content` varchar(2000) DEFAULT '' COMMENT '内容',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `status` enum('normal','hidden') DEFAULT 'normal' COMMENT '状态',
  PRIMARY KEY (`id`),
  KEY `weigh` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COMMENT='使用帮助管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_income` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `user_id` int(10) DEFAULT NULL COMMENT '用户ID',
  `staff_user_id` int(10) DEFAULT NULL COMMENT '员工用户ID',
  `order_id` int(10) DEFAULT NULL COMMENT '订单ID',
  `amount` decimal(10,2) DEFAULT NULL COMMENT '收益金额',
  `createtime` bigint(16) DEFAULT NULL COMMENT '时间',
  `status` tinyint(1) DEFAULT '1' COMMENT '状态:1=正常,2=隐藏',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COMMENT='收益管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_order` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `out_trade_no` varchar(50) DEFAULT NULL COMMENT '商户订单号',
  `transaction_id` varchar(50) DEFAULT NULL COMMENT '微信支付订单号',
  `user_id` int(10) DEFAULT NULL COMMENT '下单用户ID',
  `staff_user_id` int(10) DEFAULT NULL COMMENT '员工用户ID',
  `product_id` int(10) DEFAULT NULL COMMENT '产品ID',
  `product_title` varchar(50) DEFAULT NULL COMMENT '产品标题',
  `product_image` varchar(255) DEFAULT NULL COMMENT '产品图片',
  `address_id` int(11) DEFAULT NULL COMMENT '收货地址ID',
  `address` varchar(255) DEFAULT NULL COMMENT '详细地址',
  `address_province` varchar(30) DEFAULT NULL COMMENT '收货地址省份',
  `address_city` varchar(30) DEFAULT NULL COMMENT '收货地址城市',
  `address_area` varchar(30) DEFAULT NULL COMMENT '收货地址区县',
  `address_name` varchar(30) DEFAULT NULL COMMENT '收货人姓名',
  `address_phone` bigint(11) DEFAULT NULL COMMENT '收货人电话',
  `buy_num` int(10) DEFAULT '0' COMMENT '购买数量',
  `unit_price` decimal(10,2) DEFAULT '0.00' COMMENT '产品单价',
  `total_price` decimal(10,2) DEFAULT '0.00' COMMENT '应付款',
  `reality_price` decimal(10,2) DEFAULT '0.00' COMMENT '实际支付金额',
  `express_price` decimal(10,2) DEFAULT '0.00' COMMENT '配送费用',
  `pay_status` tinyint(1) DEFAULT '2' COMMENT '支付状态:1=已支付,2=未支付',
  `order_status` tinyint(1) DEFAULT '1' COMMENT '订单状态:1=正常,2=已取消,3=已完成,4=退货/退款中',
  `comment_status` tinyint(1) DEFAULT '2' COMMENT '评价状态:1=已评价,2=未评价',
  `express_status` tinyint(1) DEFAULT '2' COMMENT '发货状态:1=已发货,2=待发货,3=已收货',
  `express_name` varchar(30) DEFAULT NULL COMMENT '快递名称',
  `express_number` varchar(30) DEFAULT NULL COMMENT '快递单号',
  `notes` varchar(500) DEFAULT NULL COMMENT '备注',
  `express_time` bigint(16) DEFAULT NULL COMMENT '发货时间',
  `confirm_time` bigint(16) DEFAULT NULL COMMENT '确认收货时间',
  `pay_time` bigint(16) DEFAULT NULL COMMENT '支付时间',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `status` tinyint(1) DEFAULT '1' COMMENT '展示状态:1=正常,2=隐藏',
  PRIMARY KEY (`id`) USING BTREE,
  KEY `idx_id` (`id`) USING BTREE,
  KEY `idx_user_id` (`user_id`) USING BTREE,
  KEY `idx_out_trade_no` (`out_trade_no`) USING BTREE,
  KEY `idx_status` (`status`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COMMENT='订单管理';


CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_orderaftersales` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `order_id` int(10) DEFAULT NULL COMMENT '订单ID',
  `out_refund_no` varchar(50) DEFAULT NULL COMMENT '退款订单号',
  `type` tinyint(1) DEFAULT '2' COMMENT '售后类型:1=仅退款,2=退货退款',
  `examine_status` tinyint(1) DEFAULT '2' COMMENT '退款状态:1=已退款,2=审核中,3=拒绝',
  `aftersales_price` decimal(10,2) DEFAULT NULL COMMENT '退款金额',
  `images` varchar(2000) DEFAULT NULL COMMENT '图片',
  `notes` varchar(500) DEFAULT NULL COMMENT '申请说明',
  `merchant_message` varchar(500) DEFAULT NULL COMMENT '商家回复',
  `aftersales_time` bigint(16) DEFAULT NULL COMMENT '退款时间',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  PRIMARY KEY (`id`),
  KEY `idx_id` (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COMMENT='售后管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_product` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `channel_id` int(10) DEFAULT NULL COMMENT '产品分类ID',
  `title` varchar(100) DEFAULT '' COMMENT '标题',
  `content` longtext COMMENT '详情',
  `images` varchar(255) DEFAULT '' COMMENT '封面',
  `weigh` int(10) DEFAULT '0' COMMENT '权重',
  `sales` int(10) DEFAULT NULL COMMENT '销售数量',
  `preferential_price` decimal(10,2) DEFAULT NULL COMMENT '优惠价',
  `market_price` decimal(10,2) DEFAULT NULL COMMENT '市场价',
  `inventory` int(10) DEFAULT NULL COMMENT '库存',
  `max_buy` int(10) DEFAULT NULL COMMENT '限购数量',
  `express_price` decimal(10,2) DEFAULT '0.00' COMMENT '配送费用',
  `minicode_image` varchar(255) DEFAULT NULL COMMENT '商品小程序码',
  `isrecommend` tinyint(1) DEFAULT '0' COMMENT '推荐:1=是,0=否',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `status` tinyint(1) DEFAULT '1' COMMENT '展示状态:1=正常,0=隐藏',
  PRIMARY KEY (`id`),
  KEY `idx_status` (`status`) USING BTREE,
  KEY `weigh` (`weigh`) USING BTREE,
  KEY `idx_id` (`id`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COMMENT='产品管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_statistics` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `ip` varchar(30) DEFAULT NULL COMMENT 'IP',
  `type` tinyint(3) DEFAULT NULL COMMENT '类型:1=浏览名片,2=播放名片视频,3=分享名片到朋友圈,4=分享名片到微信好友或微信群,5=点击拨打电话,6=点击复制微信,7=长按微信二维码,8=点击复制邮箱,9=点击名片点赞,10=点击名片码,11=保存电话,12=打开去拜访导航,13=复制企业名称,14=复制手机号,15=复制座机号,16=复制企业地址,17=复制官网网址',
  `card_id` int(10) DEFAULT NULL COMMENT '名片ID',
  `from_user_id` int(10) DEFAULT NULL COMMENT '来访用户ID',
  `to_user_id` int(10) DEFAULT NULL COMMENT '名片主用户ID',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  PRIMARY KEY (`id`),
  KEY `id` (`id`) USING BTREE,
  KEY `user_id` (`to_user_id`) USING BTREE,
  KEY `createtime` (`createtime`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=1436 DEFAULT CHARSET=utf8mb4 COMMENT='用户访问管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_user` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `openid` varchar(60) DEFAULT NULL COMMENT 'Openid',
  `type` tinyint(1) DEFAULT '2' COMMENT '用户类型:1=员工,2=微信用户',
  `avatar` varchar(255) DEFAULT NULL COMMENT '用户头像',
  `nickname` varchar(50) DEFAULT NULL COMMENT '用户昵称',
  `amount` decimal(10,2) DEFAULT NULL COMMENT '钱包余额',
  `token` varchar(100) DEFAULT NULL COMMENT 'TOKEN',
  `phone` varchar(100) DEFAULT NULL COMMENT '手机号',
  `prelogintime` bigint(16) DEFAULT NULL COMMENT '上次登陆时间',
  `logintime` bigint(16) DEFAULT NULL COMMENT '本次登录时间',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `status` tinyint(1) DEFAULT '1' COMMENT '展示状态:1=正常,2=隐藏',
  PRIMARY KEY (`id`),
  KEY `idx_id` (`id`) USING BTREE,
  KEY `idx_phone` (`phone`) USING BTREE,
  KEY `idx_token` (`token`) USING BTREE,
  KEY `idx_status` (`status`) USING BTREE,
  KEY `idx_openid` (`openid`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COMMENT='用户管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_wallet` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `pay_type` tinyint(1) DEFAULT NULL COMMENT '打款方式:1=微信,2=支付宝',
  `user_id` int(10) DEFAULT NULL COMMENT '用户ID',
  `account_id` int(10) DEFAULT NULL COMMENT '收款账号ID',
  `amount` decimal(10,2) DEFAULT NULL COMMENT '提现金额',
  `createtime` bigint(16) DEFAULT NULL COMMENT '提现时间',
  `pay_time` bigint(16) DEFAULT NULL COMMENT '打款时间',
  `status` tinyint(1) DEFAULT '2' COMMENT '提现状态:1=打款成功,2=审核中,3=审核拒绝',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COMMENT='提现管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_websitechannel` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `name` varchar(30) DEFAULT '' COMMENT '名称',
  `type` tinyint(4) DEFAULT '1' COMMENT '栏目类型:1=列表,2=单页',
  `content` longtext COMMENT '内容',
  `image` varchar(255) DEFAULT NULL COMMENT '封面',
  `weigh` int(1) DEFAULT '0' COMMENT '权重',
  `createtime` bigint(16) DEFAULT NULL COMMENT '创建时间',
  `isindex` tinyint(1) DEFAULT '1' COMMENT '官网首页展示:1=是,0=否',
  `status` tinyint(1) DEFAULT '1' COMMENT '展示状态:1=正常,0=隐藏',
  PRIMARY KEY (`id`),
  KEY `weigh` (`weigh`,`id`),
  KEY `status` (`status`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COMMENT='官网栏目管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_websitenotice` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `title` varchar(30) DEFAULT NULL COMMENT '标题',
  `content` longtext COMMENT '内容',
  `createtime` bigint(26) DEFAULT NULL COMMENT '创建时间',
  `status` tinyint(1) DEFAULT '1' COMMENT '展示状态:1=正常,2=隐藏',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COMMENT='官网通知管理';

CREATE TABLE IF NOT EXISTS `__PREFIX__youyibusinesscard_websiteswiper` (
  `id` int(10) NOT NULL AUTO_INCREMENT COMMENT 'ID',
  `title` varchar(30) DEFAULT NULL COMMENT '标题',
  `image` varchar(255) DEFAULT NULL COMMENT '图片',
  `href` varchar(255) DEFAULT NULL COMMENT '跳转小程序页面',
  `createtime` bigint(26) DEFAULT NULL COMMENT '创建时间',
  `status` tinyint(1) DEFAULT '1' COMMENT '展示状态:1=正常,2=隐藏',
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COMMENT='官网轮播图管理';