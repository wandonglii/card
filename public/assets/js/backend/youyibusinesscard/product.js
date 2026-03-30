define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'youyibusinesscard/product/index' + location.search,
                    add_url: 'youyibusinesscard/product/add',
                    edit_url: 'youyibusinesscard/product/edit',
                    del_url: 'youyibusinesscard/product/del',
                    multi_url: 'youyibusinesscard/product/multi',
                    import_url: 'youyibusinesscard/product/import',
                    table: 'youyibusinesscard_product',
                }
            });

            var table = $("#table");

            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                pk: 'id',
                sortName: 'weigh',
                fixedColumns: true,
                fixedRightNumber: 1,
                columns: [
                    [
                        {checkbox: true},
                        {field: 'id', title: __('Id')},
                        {field: 'channel_name', title: __('Channel_name')},
                        {field: 'title', title: __('Title'), operate: 'LIKE'}, 
                        {field: 'images', title: __('Images'), operate: false, events: Table.api.events.image, formatter: Table.api.formatter.images},
                        {field: 'sales', title: __('Sales')},
                        {field: 'preferential_price', title: __('Preferential_price'), operate:'BETWEEN'},
                        {field: 'market_price', title: __('Market_price'), operate:'BETWEEN'},
                        {field: 'inventory', title: __('Inventory')},
                        {field: 'max_buy', title: __('Max_buy'),formatter:function(value,index){
							if(value == 0){
								return '不限购'
							}else{
								return value;
							}
						}},
                        {field: 'express_price', title: __('Express_price'), operate:'BETWEEN'}, 
                        {field: 'weigh', title: __('Weigh'), operate: false},
                        {field: 'isrecommend', title: __('Isrecommend'), searchList: {"1":__('Isrecommend 1'),"0":__('Isrecommend 0')}, formatter: Table.api.formatter.normal},
                        {field: 'createtime', title: __('Createtime'), operate:'RANGE', addclass:'datetimerange', autocomplete:false, formatter: Table.api.formatter.datetime},
                        {field: 'status', title: __('Status'), searchList: {"1":__('Status 1'),"0":__('Status 0')}, formatter: Table.api.formatter.status},
                        {field: 'operate', title: __('Operate'), table: table, events: Table.api.events.operate, formatter: Table.api.formatter.operate}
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
