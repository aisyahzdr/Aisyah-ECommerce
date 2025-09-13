@extends('layout.app')

@section('title', 'Laporan Pesanan')

@section('content')
    <div class="card shadow">
        <div class="card-header">
            <h4 class="card-title">
                Laporan Pesanan
            </h4>
        </div>
        <div class="card-body">
            {{-- <div class="d-flex justify-content-end mb-4"> --}}
            <form action="">
                <div class="row">
                    <div class="col-md-5">
                        <div class="form-group">
                            <label for="">Dari</label>
                            <input type="date" name="dari" id="dari" class="form-control"
                            value="{{ request()->input('dari') }}">
                            
                        </div>
                    </div>
                    <div class="col-md-5">
                        <div class="form-group">
                            <label for="">sampai</label>
                            <input type="date" name="sampai" id="sampai" class="form-control"
                            value="{{ request()->input('sampai') }}">
                        </div>
                    </div>
                    <div class="col-md-2 justify-center " style="margin-top:auto">
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-block">Submit</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        @if (request()->input('dari'))
      
        <div class="table-responsive p-2">
            <table class="table table-bordered table-hover table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Barang</th>
                        <th>Harga</th>
                        <th>Jumlah Dibeli</th>
                        <th>Total Qty</th>
                        <th>Pendapatan</th>
                    

                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
              
        @endif
    </div>
    </div>

@endsection

@push('js')
    <script>
        $(function() {

            const dari = '{{ request()->input('dari')}}';
            const sampai = '{{ request()->input('sampai')  }}';

            function rupiah(angka) {
                const format = angka.toString().split('').reverse().join('');
                const convert = format.match(/\d{1,3}/g);
                return 'Rp' + convert.join(',').split('').reverse().join('');
            }

            // function date(date) {
            //     var date = new Date(date);
            //     var day = date.getDate();
            //     var month = date.getMonth();
            //     var year = date.getFullYear();

            //     return `${day}-${month}-${year}`;
            // }

            $.ajax({
                url: `/api/reports?dari=${dari}&sampai=${sampai}`,
                success: function({
                    data
                }) {
                    let row;
                    data.map(function(val, index) {
                        row += `<tr> <td>${index+1}</td>
                        <td>${val.nama_barang}</td>
                         <td>${rupiah(val.harga)}</td>
                          <td>${val.jumlah_dibeli}</td>
                           <td>${val.total_qty}</td>
                            <td>${rupiah(val.pendapatan)}</td>
                           
                            </tr>
                            `

                        ;
                    });

                    $('tbody').append(row)
                }
            });
            // $('tbody').append(row)
            $(document).on('click', '.btn-aksi', function() {
                const id = $(this).data('id')
                const token = localStorage.getItem('token');

                confirm_dialog = confirm('Apakah anda yakin?');


                if (confirm_dialog) {
                    $.ajax({
                        url: '/api/pesanan/ubah_status/' + id,
                        type: "POST",
                        data: {
                            status: "Dikonfirmasi",
                        },
                        headers: {
                            "Authorization": "Bearer " + token
                        },
                        success: function(data) {
                            if (data.message == 'success') {
                                alert('Data berhasil di ubah')
                                window.location.reload()
                            }
                        }
                    });
                }


            });





        });
    </script>
@endpush
