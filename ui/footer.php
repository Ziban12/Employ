<!-- javascript yang wajib yaa -->
<script src="assets/frontend/js/jquery-2.2.4.min.js"></script>
<script src="assets/frontend/js/main.js"></script>

<script src="assets/support/jquery-ui/jquery-ui.min.js"></script>

<!-- Wajib Modal FIX -->
<script src="assets/support/magnific-popup/magnific-popup.js"></script>
<script src="assets/support/ui-elements/examples.modals.js"></script>

<!-- BS 5
<script src="assets/support/bootstrap5/js/bootstrap.bundle.min.js"></script>
<script src="assets/support/bootstrap5/js/bootstrap.min.js"></script>
-->

<!-- Wajib Bootstrap-->
<script src="assets/support/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/support/bootstrap/js/bootstrap.min.js"></script>

<script src="assets/support/font_awesome/all.min.js"></script>

<!-- Kumpulan Animasi -->
<script src="assets/support/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<script src="assets/support/sweetalert2/sweetalert2.min.js"></script>

<!-- Wajib DataTables -->
<script src="assets/support/datatables/jquery.dataTables.min.js"></script>

<!-- Wajib DataTables Configuration Lengkap dan Banyak -->
<script src="assets/support/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="assets/support/datatables-buttons/js/buttons.flash.min.js"></script>
<script src="assets/support/datatables-jszip/jszip.min.js"></script>
<script src="assets/support/datatables-pdfmake/pdfmake.min.js"></script>
<script src="assets/support/datatables-pdfmake/vfs_fonts.js"></script>
<script src="assets/support/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="assets/support/datatables-buttons/js/buttons.print.min.js"></script>
<script src="assets/support/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="assets/support/datatables-buttons/js/buttons.colVis.min.js"></script>
<script src="assets/support/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="assets/support/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="assets/support/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<!-- <script src="assets/support/datatables-SearchBuilder/js/dataTables.searchBuilder.min.js"></script> -->
<!-- <script src="assets/support/datatables-SearchBuilder/js/searchBuilder.bootstrap4.min.js"></script> -->
<!-- <script src="assets/support/datatables-fixedcolumns/js/fixedColumns.bootstrap4.min"></script> -->
<!-- <script src="assets/support/js/dataTables.fixedColumns.min.js"></script> -->

<!-- CHART JS Plugin -->
<script src="assets/support/chart.js/Chart.min.js"></script>
<script src="assets/support/jquery/jquery.flot.js"></script>
<script src="assets/support/jquery/jquery.flot.resize.min.js"></script>
<script src="assets/support/jquery/jquery.flot.pie.js"></script>
<script src="assets/support/jquery/jquery.flot.pie.min.js"></script>

<!-- Wajib Calendar -->
<script src="assets/frontend/js/bootstrap.min.js"></script>
<script src="assets/frontend/js/moment.min.js"></script>
<script src="assets/frontend/js/fullcalendar.min.js"></script>

<!-- Select2 -->
<script src="assets/support/select2/js/select2.full.min.js"></script>
<!-- Bootstrap4 Duallistbox -->
<script src="assets/support/bootstrap4-duallistbox/jquery.bootstrap-duallistbox.min.js"></script>

<!-- DateRangePicker -->
<link rel="stylesheet" href="assets/support/daterangepicker/daterangepicker.css">
<script src="assets/support/daterangepicker/moment.min.js"></script>
<script src="assets/support/daterangepicker/daterangepicker.js"></script>
<script src="assets/support/monthpicker/monthpicker.js"></script>

<script src="assets/support/datetimepicker/jquery.datetimepicker.full.min.js"></script>

<!-- ChartJS Percentage Plugins -->
<script src="https://cdn.jsdelivr.net/gh/emn178/chartjs-plugin-labels/src/chartjs-plugin-labels.js"></script>



<script>
$(".datepicker").datepicker();

$("#date_range").daterangepicker({
    autoUpdateInput: true,
    dateFormat: 'YYYY/MM/DD',
    locale: {
        cancelLabel: 'Clear',
    }
});

$("#date_range").on('apply.daterangepicker', function(ev, picker) {
    $(this).val(picker.startDate.format('YYYY/MM/DD') + ' - ' + picker.endDate.format('YYYY/MM/DD'));
});

$("#date_range").on('cancel.daterangepicker', function(ev, picker) {
    $(this).val('');
});

$(document).ready(function() {
    let myTable = $('#VoucherFinance').DataTable({
        columnDefs: [{
            orderable: false,
            className: 'select-checkbox',
            targets: 0,
        }],
        select: {
            style: 'os', // 'single', 'multi', 'os', 'multi+shift'
            selector: 'td:first-child',
        },
        order: [
            [1, 'asc'],
        ],
    });

    $('#MyTableCheckAllButton').click(function() {
        if (myTable.rows({
                selected: true
            }).count() > 0) {
            myTable.rows().deselect();
            return;
        }

        myTable.rows().select();
    });

    myTable.on('select deselect', function(e, dt, type, indexes) {
        if (type === 'row') {
            // We may use dt instead of myTable to have the freshest data.
            if (dt.rows().count() === dt.rows({
                    selected: true
                }).count()) {
                // Deselect all items button.
                $('#MyTableCheckAllButton i').attr('class', 'far fa-check-square');
                return;
            }

            if (dt.rows({
                    selected: true
                }).count() === 0) {
                // Select all items button.
                $('#MyTableCheckAllButton i').attr('class', 'far fa-square');
                return;
            }

            // Deselect some items button.
            $('#MyTableCheckAllButton i').attr('class', 'far fa-minus-square');
        }
    });
});













$("#MonthPicker").monthpicker({
    pattern: 'mm/yyyy',
    minValue: "01/2022",
    maxValue: "12/2024",
    monthNames: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
});

$(".timepicker").datetimepicker({
    timeFormat: "h:mm",
    // interval: 30, 
    // minTime: "01", 
    // maxTime: "23:55pm", 
    // defaultTime: "01", 
    // startTime: "01:00", 
    // dynamic: true, 
    // dropdown: true, 
    // scrollbar: false 
});

$('#tbl_do').DataTable({
    searchBuilder: true,
    dom: 'Blfrtip',
    // "responsive": false,
    buttons: [
        'excel', 'csv', 'pdf', 'print'
    ],
    paging: true,
    scrollX: false,
    scrollCollapse: false,
    fixedColumns: true,
    lengthChange: false,
    responsive: false,
    SearchPlaceholder: "Cari ..",
    Search: '',
    SearchPlaceholder: "Cari Data ..",
});

$('#tbl_cs').DataTable({
    searchBuilder: true,
    // "responsive": false,
    buttons: [
        'excel', 'csv', 'pdf', 'print'
    ],
    paging: true,
    scrollX: false,
    scrollCollapse: false,
    fixedColumns: true,
    lengthChange: false,
    responsive: false,
});

$('#tbl_in_packaging').DataTable({
    searchBuilder: true,
    dom: 'Blfrtip',
    buttons: [
        'excel', 'csv', 'pdf', 'print'
    ],
    paging: true,
    scrollX: false,
    scrollCollapse: false,
    lengthChange: false,
    responsive: false,
    SearchPlaceholder: "Cari ..",
    Search: '',
    SearchPlaceholder: "Cari Data ..",
});

// Inspection Quality Assurance
$('#tbl_review').DataTable({
    "scrollX": false,
});

$('#tbl_close').DataTable({
    searchBuilder: true,
    dom: 'Blfrtip',
    // "responsive": false,
    buttons: [
        'excel', 'csv', 'pdf', 'print'
    ],
    paging: true,
    scrollX: false,
    scrollCollapse: false,
    fixedColumns: true,
    lengthChange: false,
    responsive: false,
    SearchPlaceholder: "Cari ..",
    Search: '',
    SearchPlaceholder: "Cari Data ..",
});
$('#tbl_dashboard_approval').DataTable({
    "scrollX": false,
});






//   $('#tbl_report').DataTable( {
// 		searchBuilder: true,
//         dom: 'Blfrtip',
//         // "responsive": false,
//         buttons: [
//             'excel', 'csv', 'pdf', 'print'
//         ],
//                 paging	: true,
//                 scrollX			: false,
//                 scrollCollapse	: false,
//                 fixedColumns	: true,
//                 lengthChange	: false,
//                 responsive	: false,
//                 SearchPlaceholder: "Cari ..",
//                 Search: '',
//                 SearchPlaceholder: "Cari Data ..",
// } );

$("#date-range").daterangepicker({
    autoUpdateInput: true,
    dateFormat: 'YYYY/MM/DD',
    locale: {
        cancelLabel: 'Clear',
    }
});


$("#date-range").daterangepicker({
    autoUpdateInput: false,
    locale: {
        cancelLabel: 'Clear'
    }
});

$("#date-range").on('apply.daterangepicker', function(ev, picker) {
    $(this).val(picker.startDate.format('YYYY/MM/DD') + ' - ' + picker.endDate.format('YYYY/MM/DD'));
});

$("#date-range").on('cancel.daterangepicker', function(ev, picker) {
    $(this).val('');
});






























































































































































$("#absenOnline1").DataTable({
    dom: 'Bfrtip',
    buttons: [
        'copy'
    ],
    paging: false

});

$("#cekshift").DataTable({

    paging: true

});


$("#TableParticipant_1").DataTable({

    paging: false

});

$("#indikator").DataTable({
    "responsive": false,
    dom: 'Bfrtip',
    buttons: [
        'excel'
    ],
    order: []


});

$("#SudahIsi").DataTable({
    "responsive": false,
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    paging: true

});

$("#productionmachining").DataTable({
    "responsive": false,
    dom: 'Bfrtip',
    buttons: [
        'excel', 'pdf'
    ],
    paging: true

});


$("#kriteria").DataTable({
    "responsive": false,
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    paging: true

});

$("#tbl_it_activity").DataTable({
    "responsive": false,
    paging: false,
    fixedColumns: {
        leftColumns: 2,
        rightColumns: 0
    },
    lengthChange: false

});

$("#TableResumeVaksin").DataTable({
    "responsive": false,
    dom: 'Bfrtip',
    buttons: [
        'excel', 'pdf', 'colvis'
    ],
    paging: false,
    fixedColumns: {
        leftColumns: 2,
        rightColumns: 0
    },
    lengthChange: false

});

$("#ResumeBelumDeklarasi1").DataTable({
    "responsive": false,
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    paging: true

});

$("#MonitoringAbsen").DataTable({
    "responsive": false,
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    paging: true,
    order: []

});

$("#ResumeBelumDeklarasi3").DataTable({
    "responsive": false,
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    paging: true

});

$("#kwh").DataTable({
    "responsive": true,
    dom: 'f',

    paging: false

});

$("#ResumeBelumDeklarasi2").DataTable({
    "responsive": false,
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    paging: false

});

$("#ResumeBelumDeklarasi4").DataTable({
    "responsive": false,
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    paging: false

});

$("#TableParticipant_2").DataTable({

    paging: false

});

//IN
$("#absenOnline2").DataTable({
    dom: 'Bfrtip',
    buttons: [
        'copy'
    ],
    paging: false

});

//IN
$("#absenOnline3").DataTable({
    dom: 'Bfrtip',
    buttons: [
        'copy'
    ],
    paging: false

});

//IN
$("#ControlKaryawan").DataTable({

    paging: true,
    lengthChange: true

});

//IN
$("#absenOnline4").DataTable({
    dom: 'Bfrtip',
    buttons: [
        'copy'
    ],
    paging: false

});

//Tabel List 1
$("#DTlist_1").DataTable({
    "responsive": true,
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ]
});

$("#IzinSakit").DataTable({
    "responsive": false,
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ]
});

//Tabel List 2
$("#DTlist_2").DataTable({
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ]

});



//Tabel List 2
$("#DTlist_3").DataTable({
    "responsive": true,
    scrollY: "400px",
    scrollX: true,
    scrollCollapse: false,
    paging: false,
    fixedColumns: true,
    lengthChange: true,
});

//Tabel List 1
$("#TableResumeCovid").DataTable({
    "responsive": false,
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    paging: false
});

//Tabel List 2
$("#DTlist_4").DataTable({
    "responsive": false
});

//Tabel List 2
$("#DTlist_40").DataTable({
    "responsive": false
});

//Tabel List 2
$("#GetData").DataTable({
    "responsive": false
});

//Tabel List 2
$("#GetData1").DataTable({
    "responsive": false
});

//Tabel List 2
$("#Canteen").DataTable({
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    "responsive": true,

    paging: false,
    fixedColumns: {
        leftColumns: 3,
        rightColumns: 0
    },
    lengthChange: false,
});


$('#regmp1').DataTable({
    "scrollY": 500,
    "scrollX": true,
    "paging": false
});

$('#regmp2').DataTable({
    "scrollY": 500,
    "scrollX": true,
    "paging": false
});


//Tabel List 2
$("#CovidResult").DataTable({
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    "responsive": false,
    scrollY: "600px",
    scrollX: true,
    scrollCollapse: true,
    paging: false,
    fixedColumns: {
        leftColumns: 2,
        rightColumns: 0
    },
    lengthChange: false,
});

//Tabel List 2
$("#ControlKaryawan1").DataTable({
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    "responsive": false,
    scrollY: "600px",
    scrollX: true,
    scrollCollapse: true,
    paging: false,
    fixedColumns: {
        leftColumns: 2,
        rightColumns: 0
    },
    lengthChange: false,
});

//Tabel List 2
$("#Bus").DataTable({
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    "responsive": false,
    scrollY: "600px",
    scrollX: true,
    scrollCollapse: true,
    paging: false,
    fixedColumns: {
        leftColumns: 3,
        rightColumns: 0
    },
    lengthChange: false,
});

//Tabel List 2
$("#Bus_1").DataTable({
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    "responsive": false,
    scrollY: "600px",
    scrollX: true,
    scrollCollapse: true,
    paging: false,
    fixedColumns: {
        leftColumns: 3,
        rightColumns: 0
    },
    lengthChange: false,
});

//Tabel List 2
$("#DTlist_5").DataTable({
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    "responsive": true,
    scrollY: "600px",
    scrollX: true,
    scrollCollapse: true,
    paging: false,
    fixedColumns: true,
    lengthChange: false,

});

//Tabel List 2
$("#DTlist_6").DataTable({
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    "responsive": true,
    scrollY: "600px",
    scrollX: true,
    scrollCollapse: true,
    paging: false,
    fixedColumns: true,
    lengthChange: false,

});

//Tabel General
$("#DT1").DataTable({
    "responsive": true,
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf', 'print'
    ],
    scrollY: "400px",
    scrollX: true,
    scrollCollapse: true
});

//Tabel List 1
$("#tidakshaum").DataTable({
    responsive: {
        details: {
            display: $.fn.dataTable.Responsive.display.childRowImmediate,
            type: ''
        }
    },
    dom: 'Bfrtip',
    buttons: [
        'excel', 'pdf', 'print'
    ],
    paging: false
});

$("#Antigen").DataTable({
    "responsive": false,
    dom: 'Bfrtip',
    buttons: [
        'copy', 'csv', 'excel', 'pdf'
    ],
    paging: false,

});

$('#EmployeeEdit').DataTable({
    responsive: {
        details: {
            display: $.fn.dataTable.Responsive.display.childRowImmediate,
            type: ''
        }
    },
    paging: false,
    "searching": false,
    "bInfo": false,
    "ordering": false
});

$('#FamilyEdit').DataTable({
    responsive: {
        details: {
            display: $.fn.dataTable.Responsive.display.childRowImmediate,
            type: ''
        }
    },
    paging: false,
    "searching": true,
    "bInfo": false,
    "ordering": false
});

var table = $('#example').DataTable({
    "responsive": true,
    dom: 'Bfrtip',
    buttons: [
        'excel', 'pdf', 'print'
    ],
    paging: false
});

// Handle click on "Expand All" button
$('#btn-show-all-children').on('click', function() {
    // Expand row details
    table.rows(':not(.parent)').nodes().to$().find('td:first-child').trigger('click');
});

// Handle click on "Collapse All" button
$('#btn-hide-all-children').on('click', function() {
    // Collapse row details
    table.rows('.parent').nodes().to$().find('td:first-child').trigger('click');
});



$(document).ready(function() {
    var table = $('#tblvaksin').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'copy', 'excel', 'pdf'
        ],

        scrollY: "1000px",
        scrollX: true,
        scrollCollapse: true,
        paging: false,
        searching: false,
        fixedColumns: {
            leftColumns: 1,
            rightColumns: 0
        }

    });

    var table = $('#tblvaksin1').DataTable({
        dom: 'Bfrtip',
        buttons: [
            'copy', 'excel', 'pdf'
        ],

        scrollY: "1000px",
        scrollX: true,
        scrollCollapse: true,
        paging: false,
        searching: false,
        fixedColumns: {
            leftColumns: 1,
            rightColumns: 0
        }

    });

    $(document).on('keypress', '.enter_popup', function() {
        $("#peringatan-alasan").text("*Total " + $(this).val().length +
            " Kata (Maksimal 150 Kata)");
    });

    $("#answer").keyup(function() {
        $("#peringatan-alasan").text("*Total " + $(this).val().length +
            " Kata (Maksimal 150 Kata)");
    });

});

$('.select2').select2()

$("#CustomerCode").select2().on('change', function(e) {
    id = $("#CustomerCode").select2("data", e.choice)
    CustomerCode = id[0].id;
    html_route = ''
    html_part = ''
    $.ajax({
        url: "module/delivery/action/get_route_byid.php",
        data: {
            data: CustomerCode
        },
        success: function(data) {
            $.each(data.data, function(key, value) {
                html_route += '<option value="' + value.RouteName + '" title="' + data
                    .data_customer + '">' + value.RouteName + '</option>';
                $('#RouteName').html(html_route);
            })
        }
    })

    $.ajax({
        url: "module/delivery/action/get_part_byid.php",
        data: {
            data: CustomerCode
        },
        success: function(data) {
            $.each(data.data, function(key, value) {
                html_part += '<option value="' + value.productCode + '" title="' + data
                    .data_customer + '">' + value.PartName + '</option>';
                $('#BoxType').html(html_part);
            })
        }
    })

}).trigger('change');

$("#RouteName").select2().on('change', function(e) {
    ids = $("#RouteName").select2("data", e.choice)
    CustomerCode = ''
    RouteName = ''
    if (ids[0]) {
        CustomerCode = ids[0].title;
        RouteName = ids[0].id;
    }
    html_cycle = ''
    $.ajax({
        url: "module/delivery/action/get_cycle_byid.php",
        data: {
            CustomerCode: CustomerCode,
            RouteName: RouteName
        },
        success: function(data) {
            console.log(data)
            $.each(data.data, function(key, value) {
                html_cycle += '<option value="' + value.RouteCode + '">' + value
                    .CycleNumber + '</option>';
                $('#RouteCode').html(html_cycle);
            })
        }
    })
}).trigger('change');

//Initialize Select2 Elements
$('.select2bs4').select2({
    theme: 'bootstrap4'
})

$('.select222').select2({
    theme: 'bootstrap4'
})

$('.DocumentID').select2({
    theme: 'bootstrap4'
})

//Bootstrap Duallistbox
$('.duallistbox').bootstrapDualListbox()

$('.my-colorpicker2').on('colorpickerChange', function(event) {
    $('.my-colorpicker2 .fa-square').css('color', event.color.toString());
});

$("input[data-bootstrap-switch]").each(function() {
    $(this).bootstrapSwitch('state', $(this).prop('checked'));
});
</script>

<!--
<footer class="main-footer text-center">
	<strong style="color :black; font-size:14px; font-family: arial;">Copyright &copy; 2020 <a href="http://at-indonesia.co.id"> IT Team - PT. AT Indonesia</a></strong>
</footer>
-->