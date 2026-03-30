define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'youyibusinesscard/orderaftersales/index' + location.search,
                    add_url: 'youyibusinesscard/orderaftersales/add',
                    edit_url: 'youyibusinesscard/orderaftersales/edit',
                    del_url: 'youyibusinesscard/orderaftersales/del',
                    multi_url: 'youyibusinesscard/orderaftersales/multi',
                    import_url: 'youyibusinesscard/orderaftersales/import',
                    table: 'youyibusinesscard_orderaftersales',
                }
            });

            var table = $("#table");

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
                        {field: 'order_id', title: __('Order_id')},
                        {field: 'out_refund_no', title: __('Out_refund_no'), operate: 'LIKE'},
                        {field: 'type', title: __('Type'), searchList: {"1":__('Type 1'),"2":__('Type 2')}, formatter: Table.api.formatter.normal},
                        {field: 'examine_status', title: __('Examine_status'), searchList: {"1":__('Examine_status 1'),"2":__('Examine_status 2'),"3":__('Examine_status 3')}, formatter: Table.api.formatter.status},
                        {field: 'aftersales_price', title: __('Aftersales_price'), operate:'BETWEEN'},
                        {field: 'images', title: __('Images'), operate: false, events: Table.api.events.image, formatter: Table.api.formatter.images},
                        {field: 'notes', title: __('Notes'), operate: 'LIKE', table: table, class: 'autocontent', formatter: Table.api.formatter.content},
                        {field: 'merchant_message', title: __('Merchant_message'), operate: 'LIKE', table: table, class: 'autocontent', formatter: Table.api.formatter.content},
                        {field: 'aftersales_time', title: __('Aftersales_time'), operate:'RANGE', addclass:'datetimerange', autocomplete:false, formatter: Table.api.formatter.datetime},
                        {field: 'createtime', title: __('Createtime'), operate:'RANGE', addclass:'datetimerange', autocomplete:false, formatter: Table.api.formatter.datetime},
                        {
							field: 'operate',
							width: "150px",
							title: __('Operate'),
							table: table,
							events: Table.api.events.operate,
							buttons: [ 
								{
									name: 'ajax',
									title: __('退款'),
									text:'退款',
									classname: 'btn btn-xs btn-success btn-magic btn-ajax',
									icon: 'fa fa-leaf',
									confirm: '确认退款？',
									url: 'youyibusinesscard/orderaftersales/refundAction', 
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
										if (row.examine_status == 2) {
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
