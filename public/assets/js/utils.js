var Utils = {
    dataTable: function (id,targetColumnDefs) {
        $(`#${id}`).DataTable( {
            order:[],
            searching: true,
            select:true,
            paging: false,
            info:false,
            language: {url:`https://cdn.datatables.net/plug-ins/1.13.1/i18n/${document.documentElement.lang}.json`},
            "columnDefs":[
                {
                    "orderable":false,
                    "targets":targetColumnDefs
                }
            ]
        } );
    },
    autoComplete:function (identifier,data){
        $( identifier ).autocomplete({
            // minLength:2,
            // delay:500,
            source: data
    });
    }
}
