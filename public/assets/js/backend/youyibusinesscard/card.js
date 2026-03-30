define(['jquery', 'bootstrap', 'backend', 'table', 'form'], function ($, undefined, Backend, Table, Form) {

    var Controller = {
        index: function () {
            // 初始化表格参数配置
            Table.api.init({
                extend: {
                    index_url: 'youyibusinesscard/card/index' + location.search,
                    add_url: 'youyibusinesscard/card/add',
                    edit_url: 'youyibusinesscard/card/edit',
                    del_url: 'youyibusinesscard/card/del',
                    multi_url: 'youyibusinesscard/card/multi',
                    import_url: 'youyibusinesscard/card/import',
                    table: 'youyibusinesscard_card',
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
                        {field: 'user_id', title: __('User_id')},
                        {field: 'nickname', title: __('Nickname')},
                        {field: 'name', title: __('Name'), operate: 'LIKE'},
                        {field: 'position', title: __('Position'), operate: 'LIKE'}, 
                        {field: 'images', title: __('Images'), operate: false, events: Table.api.events.image, formatter: Table.api.formatter.images}, 
                        {field: 'video_image', title: __('Video_image'), operate: false, events: Table.api.events.image, formatter: Table.api.formatter.image},  
                        {field: 'isrecommend', title: __('Isrecommend'),searchList: {"1":__('Isrecommend 1'),"0":__('Isrecommend 0')},formatter:function(item,index){
							return item == 1?'是':'否'
						}},
                        {field: 'likes', title: __('Likes')},
                        {field: 'views', title: __('Views')},  
                        {field: 'weigh', title: __('Weigh'), operate: false},
                        {field: 'createtime', title: __('Createtime'), operate:'RANGE', addclass:'datetimerange', autocomplete:false, formatter: Table.api.formatter.datetime},
                        {field: 'status', title: __('Status'), searchList: {"1":__('Status 1'),"2":__('Status 2')}, formatter: Table.api.formatter.status},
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