define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'youyibusinesscard/customerfollowup/index' + location.search,
                    add_url: 'youyibusinesscard/customerfollowup/add',
                    edit_url: 'youyibusinesscard/customerfollowup/edit',
                    del_url: 'youyibusinesscard/customerfollowup/del',
                    multi_url: 'youyibusinesscard/customerfollowup/multi',
                    import_url: 'youyibusinesscard/customerfollowup/import',
                    table: 'youyibusinesscard_customerfollowup',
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
                        {field: 'customer_id', title: __('Customer_id')},
                        {field: 'staff_user_id', title: __('Staff_user_id')},
                        {field: 'customer_nickname', title: __('Customer_nickname'), operate: false},
                        {field: 'staff_user_nickname', title: __('Staff_user_nickname'), operate: false},
                        {field: 'content', title: __('Content')},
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
