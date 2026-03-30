define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'youyibusinesscard/order/index' + location.search,
                    add_url: 'youyibusinesscard/order/add',
                    edit_url: 'youyibusinesscard/order/edit',
                    del_url: 'youyibusinesscard/order/del',
                    multi_url: 'youyibusinesscard/order/multi',
                    import_url: 'youyibusinesscard/order/import',
                    table: 'youyibusinesscard_order',
                }
            });

            var table = $("#table");
			Fast.config.openArea = ['100%','100%'];
            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                pk: 'id',
                sortName: 'id',
                fixedColumns: true,
                fixedRightNumber: 1,
                columns: [
                    [
                        {checkbox: true},
                        {field: 'id', title: __('Id')},
                        {field: 'out_trade_no', title: __('Out_trade_no'), operate: 'LIKE'}, 
                        {field: 'product_id', title: __('Product_id')},
                        {field: 'product_title', title: __('Product_title'), operate: 'LIKE', class: 'autocontent', formatter: Table.api.formatter.content},
						{field: 'product_image', title: __('Product_image'), operate: false, events: Table.api.events.image, formatter: Table.api.formatter.images},
                        {field: 'buy_num', title: __('Buy_num')},
                        {field: 'unit_price', title: __('Unit_price'), operate:'BETWEEN'},
                        {field: 'total_price', title: __('Total_price'), operate:'BETWEEN'},
                        {field: 'reality_price', title: __('Reality_price'), operate:'BETWEEN'},
                        {field: 'express_price', title: __('Express_price'), operate:'BETWEEN'},
                        {field: 'pay_status', title: __('Pay_status'), searchList: {"1":__('Pay_status 1'),"2":__('Pay_status 2')}, formatter: Table.api.formatter.status},
                        {field: 'order_status', title: __('Order_status'), searchList: {"1":__('Order_status 1'),"2":__('Order_status 2'),"3":__('Order_status 3'),"4":__('Order_status 4')}, formatter: Table.api.formatter.status},
                        {field: 'comment_status', title: __('Comment_status'), searchList: {"1":__('Comment_status 1'),"2":__('Comment_status 2')}, formatter: Table.api.formatter.status},
                        {field: 'express_status', title: __('Express_status'), searchList: {"1":__('Express_status 1'),"2":__('Express_status 2'),"3":__('Express_status 3')}, formatter: Table.api.formatter.status},
                        {field: 'express_name', title: __('Express_name'), operate: 'LIKE'},
                        {field: 'express_number', title: __('Express_number'), operate: 'LIKE'},
                        {field: 'user_name', title: __('User_name')},
                        {field: 'staff_user_name', title: __('Staff_user_name')},
						
						{field: 'address_name', title: __('Address_name'), operate: 'LIKE'},
						{field: 'address', title: __('Address'), operate: 'LIKE'},
						
                        {field: 'notes', title: __('Notes'), operate: 'LIKE', table: table, class: 'autocontent', formatter: Table.api.formatter.content},
                        {field: 'pay_time', title: __('Pay_time'), operate:'RANGE', addclass:'datetimerange', autocomplete:false, formatter: Table.api.formatter.datetime},
                        {field: 'express_time', title: __('Express_time'), operate:'RANGE', addclass:'datetimerange', autocomplete:false, formatter: Table.api.formatter.datetime},
                        {field: 'confirm_time', title: __('Confirm_time'), operate:'RANGE', addclass:'datetimerange', autocomplete:false, formatter: Table.api.formatter.datetime},
                        {field: 'createtime', title: __('Createtime'), operate:'RANGE', addclass:'datetimerange', autocomplete:false, formatter: Table.api.formatter.datetime},
                        {field: 'status', title: __('Status'), searchList: {"1":__('Status 1'),"2":__('Status 2')}, formatter: Table.api.formatter.status},
                       {
                       	field: 'operate',
                       	width: "150px",
                       	title: __('Operate'),
                       	table: table,
                       	events: Table.api.events.operate,
                       	buttons: [
							
							{
								name: 'detail',
                       			title: __('售后详情'),
                       			text:'售后详情', 
								classname: 'btn btn-xs btn-primary btn-dialog',
								icon: 'fa fa-list',
								url: 'youyibusinesscard/orderaftersales/detail?id={row.id}',
								callback: function (data) {
									Layer.alert("接收到回传数据：" + JSON.stringify(data), {title: "回传数据"});
								},
                       			visible: function (row) {
                       				//重点在这
                       				//返回true时按钮显示,返回false隐藏
                       				if (row.order_status == 4) {
                       					return true;
                       				}
                       				return false;
                       			}
							},
                       		{
                       			name: 'ajax',
                       			title: __('退款'),
                       			text:'退款',
                       			classname: 'btn btn-xs btn-success btn-magic btn-ajax',
                       			icon: 'fa fa-leaf',
                       			confirm: '确认退款？',
                       			url: 'youyibusinesscard/orderaftersales/refundAction?source=order', 
                       			success: function (data, ret) {
                       				console.log(JSON.stringify(data))
                       				Layer.alert(ret.msg);
                       				$('#table').bootstrapTable('refresh');
                       				//如果需要阻止成功提示，则必须使用return false;
                       				//return false;
                       			},
                       			error: function (data, ret) {
                       				console.log(data, ret);
                       				Layer.alert(ret.msg);
                       				return false;
                       			},
                       			visible: function (row) {
                       				//重点在这
                       				//返回true时按钮显示,返回false隐藏
                       				if (row.orderaftersales_examine_status == 2) {
                       					return true;
                       				}
                       				return false;
                       			}
                       		},
                       	],
                       	
                       	formatter: Table.api.formatter.operate
                       },
                    ]
                ]
            });

            // 为表格绑定事件
            Table.api.bindevent(table);
        },
        add: function () {
            Controller.api.bindevent();
        },
        edit: function () {
            Controller.api.bindevent();
        },
        api: {
            bindevent: function () {
                Form.api.bindevent($("form[role=form]"));
            }
        }
    };
    return Controller;
});
