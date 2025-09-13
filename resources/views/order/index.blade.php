@extends('layout.app')

@section('title', 'Data Pesanan Baru')

@section('content')
    <div class="card shadow">
        <div class="card-header">
        <h4 class="card-title">
            Data Pesanan Baru
        </h4>
    </div>
    <div class="card-body">
        <div class="d-flex justify-content-end mb-4">
            {{-- <button type="button" class="btn btn-primary" data-target="#modal-form">
                Tambah Data
              </button> --}}

            {{-- modal-tambah' --}}
            <a data-toogle="modal" class="btn modal-tambah btn-primary">Tambah Data</a>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered table-hover table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Invoice</th>
                        <th>Member</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
    </div>

    <div class="modal fade" id="modal-form" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Form Kategori</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-12">
                            <form class="form-kategori">
                                @csrf
                                <div class="form-group">
                                    <label for="">Nama Kategori</label>
                                    <input type="text" class="form controller" name="nama_kategori"
                                        placeholder="Nama Kategori" required>
                                </div>
                                {{-- <input type="hidden" name="type"> --}}
                                <div class="form-group">
                                    <label for="">Deskripsi</label>
                                    <textarea name="deskripsi" placeholder="Deskripsi" class="form-control" cols="38" rows="10" required></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="">Gambar</label>
                                    <input type="file" class="form controller" name="gambar">
                                </div>
                                <div class="form-group">
                                    <button type="submit" class="btn btn-primary btn-block">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

@endsection


@push('js')
    <script>
        $(function() {

            function rupiah(angka) {
                const format = angka.toString().split('').reverse().join('');
                const convert = format.match(/\d{1,3}/g);
                return 'Rp'+ convert.join(',').split('').reverse().join('');
            }

            function date(date) {
                var date = new Date(date);
                var day = date.getDate();
                var month = date.getMonth();
                var year = date.getFullYear();

                return `${day}-${month}-${year}`;
            }

            $.ajax({
                url: '/api/pesanan/baru',
                success: function({
                    data
                }) {
                    let row;
                    data.map(function(val, index) {
                        row += `<tr> <td>${index+1}</td>
                        <td>${date(val.created_at)}</td>
                         <td>${val.invoice}</td>
                          <td>${val.member.nama_member}</td>
                            <td>${rupiah(val.grand_total)}</td>

                         <td>
                            <a data-toggle="modal" href="modal-form" data-id="${val.id}" class="btn btn-aksi btn-success">Konfirmasi</al>
                        </td>
                            </tr>
                            `
                   
                            ;
                });

                $('tbody'). append(row)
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
                        data:{
                            status : "Dikonfirmasi",
                        },
                        headers: {
                            "Authorization":"Bearer "+ token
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
