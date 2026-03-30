define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'youyibusinesscard/customer/index' + location.search,
                    add_url: 'youyibusinesscard/customer/add',
                    edit_url: 'youyibusinesscard/customer/edit',
                    del_url: 'youyibusinesscard/customer/del',
                    multi_url: 'youyibusinesscard/customer/multi',
                    import_url: 'youyibusinesscard/customer/import',
                    table: 'youyibusinesscard_customer',
                }
            });

            var table = $("#table");

            // 初始化表格
            table.bootstrapTable({
                url: $.fn.bootstrapTable.defaults.extend.index_url,
                pk: 'id',
                sortName: 'weigh',
                columns: [
                    [
                        {checkbox: true},
                        {field: 'id', title: __('Id')}, 
                        {field: 'staff_user_nickname', title: __('Staff_user_nickname'), operate: false},
                        {field: 'name', title: __('Name'), operate: 'LIKE'}, 
                        {field: 'customertags_name', title: __('Customertags_name'), operate: false},
                        {field: 'customertags_id', title: __('Customertags_id')},
                        {field: 'weigh', title: __('Weigh'), operate: false},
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
