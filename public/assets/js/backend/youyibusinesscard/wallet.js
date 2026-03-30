define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'youyibusinesscard/wallet/index' + location.search,
                    add_url: 'youyibusinesscard/wallet/add',
                    edit_url: 'youyibusinesscard/wallet/edit',
                    del_url: 'youyibusinesscard/wallet/del',
                    multi_url: 'youyibusinesscard/wallet/multi',
                    import_url: 'youyibusinesscard/wallet/import',
                    table: 'youyibusinesscard_wallet',
                }
            });

            var table = $("#table");

            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                pk: 'id',
                sortName: 'id',
                columns: [ 
                    [
                        {checkbox: true},
                        {field: 'id', title: __('Id')},
                        {field: 'pay_type', title: __('Pay_type'), searchList: {"1":__('Pay_type 1')}, formatter: Table.api.formatter.normal},
                        {field: 'user_id', title: __('User_id')},
                        {field: 'account_id', title: __('Account_id')},
                        {field: 'account_name', title: __('Account_name')},
                        {field: 'account_type', title: __('Account_type')},
                        {field: 'account', title: __('Account')},
                        {field: 'amount', title: __('Amount')},
                        {field: 'createtime', title: __('Createtime'), operate:'RANGE', addclass:'datetimerange', autocomplete:false, formatter: Table.api.formatter.datetime},
                        {field: 'pay_time', title: __('Pay_time'), operate:'RANGE', addclass:'datetimerange', autocomplete:false, formatter: Table.api.formatter.datetime},
                        {field: 'status', title: __('Status'), searchList: {"1":__('Status 1'),"2":__('Status 2'),"3":__('Status 3')}, formatter: Table.api.formatter.status},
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
