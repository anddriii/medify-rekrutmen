<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function() {
        $('#table').DataTable({
            searching: false,
            order: [[0, 'desc']],
            language: {
                emptyTable: 'Belum ada data',
                zeroRecords: 'Data tidak ditemukan',
                info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                infoFiltered: '(difilter dari _MAX_ total data)',
                lengthMenu: 'Tampilkan _MENU_ data',
                search: 'Cari:',
                paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' }
            },
        });
        getData()
    });

    $('.btn-get-data').click(function() {
        getData()
    })

    $('#btn-reset-filter').click(function() {
        $('#filter-kode').val('')
        $('#filter-nama').val('')
        getData()
    })

    function getData(){
        $('#loading-filter').show();
        var dataTableObj = $('#table').DataTable();
        var filter_kode = $('#filter-kode').val()
        var filter_nama = $('#filter-nama').val()
        dataTableObj.clear().draw();

        $.ajax({
            url: '{{url("kategori-items/search")}}',
            dataType: 'json',
            data: 'kode=' + filter_kode + '&nama=' + filter_nama,
            success: function(results) {
                $.each(results.data, function(index, item) {
                    var html = `<a href="{{url('kategori-items/view/')}}/` + item.kode + `" class="btn btn-primary">View</a>`;
                    dataTableObj.row.add([item.kode, item.nama, item.items_count, html]).draw(true);
                });
                $('#loading-filter').hide();
            },
            error: function(xhr, textStatus, errorThrown) {
                alert('Terjadi kesalahan server, tidak dapat mengambil data')
                $('#loading-filter').hide();
            }
        })
    }
</script>
