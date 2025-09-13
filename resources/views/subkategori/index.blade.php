@extends('layout.app')

@section('title', 'Data Subkategori')

@section('content')
<div class="card shadow">
    <div class="card-header"></div>
        <h4 class="card-title">
            Data Subkategori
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
                        <th>Nama Kategori</th>
                        <th>Nama Subkategori</th>
                        <th>Deskripsi</th>
                        <th>Gambar</th>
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
          <h5 class="modal-title">Form Subkategori</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="row">
            <div class="col-md-12">
                <form class="form-Subkategori">
                    @csrf
                    <div class="form-group">
                        <label for="">Nama Subkategori</label>
                        <input type="text" class="form controller" name="nama_subkategori" 
                            placeholder="Nama Subkategori" required>
                    </div>
                    <div class="form group">
                        <label for="">kategori</label>
                        <select name="id_kategori" id="id_kategori" class="form-control">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->nama_kategori }}</option>
                            @endforeach
                        </select>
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
        $(function(){
          $.ajax({
            url : 'api/subcategories',
            success : function ({data}) {
                let row;
               
              
             
                data.map(function (val, index) {
                    // console.log(val.category);
                    row += `<tr> <td>${index+1}</td>
                                                <td>${val.category == null ? "-": val.category.nama_kategori}</td>

                        <td>${val.nama_subkategori}</td>
                         <td>${val.deskripsi}</td>
                         <td><img src=/uploads/${val.gambar} width="150"</td>
                         <td>
                            <a data-toggle="modal" href="modal-form" data-id="${val.id}" class="btn btn-warning modal-ubah">Edit</al>
                            <a data-toggle="modal" href="modal-form" data-id="${val.id}" class="btn btn-hapus btn-danger">Hapus</al>
                        </td>
                            </tr>
                            `
                    ;
                });

                $('tbody'). append(row)
            }
          });

          $(document).on('click', '.btn-hapus', function(){
            const id = $(this).data('id')
            const token = localStorage.getItem('token');

            confirm_dialog = confirm('Apakah anda yakin?');


            if (confirm_dialog) {
                $.ajax({
                    url : '/api/subcategories/' + id,
                    type : "DELETE",
                    headers: {
                        "Authorization": token
                    },
                    success : function(data){
                        if (data.message == 'success') { 
                            alert('Data berhasil dihapus')
                            window.location.reload()                       }
                    }
                });
            }


          });

          $('.modal-tambah').click(function(){
            $('#modal-form').modal('show')
            $('input[name="nama_subkategori"]').val('');
            $('textarea[name="deskripsi"]').val('');

            const csrf_token = $('meta[name="csrf-token"]').attr('content')

            $('.form-Subkategori'). submit(function(e){
                e.preventDefault()
                const token = localStorage.getItem('token')
                const frmdata = new FormData(this);


                $.ajax({
                    url : 'api/subcategories',
                    type : 'POST',
                    data : frmdata,
                    cache : false,
                    contentType : false,
                    processData : false,
                    enctype: 'multipart/form-data',

                    headers: {
                        // "X-CSRF-TOKEN":csrf_token,
                        "Authorization":token
                    },
                    success : function(data){
                        if (data.success) { 
                            alert('Data berhasil ditambah')
                            window.location.reload();
                        }
                    }
                })
            });
          });

          $(document).on('click', '.modal-ubah', function(){
            $('#modal-form').modal('show')
            const id = $(this).data('id');

            $.get('api/subcategories/' + id, function({data}){
                $('input[name="nama_subkategori"]').val(data.nama_subkategori);
                $('select[name="id_kategori"]').val(data.id_kategori);
                $('textarea[name="deskripsi"]').val(data.deskripsi);
            });

            $('.form-Subkategori'). submit(function(e){
                e.preventDefault()
                const token = localStorage.getItem('token')
                const frmdata = new FormData(this);


                $.ajax({
                    url : `api/subcategories/${id}?_method=PUT`,
                    type : 'POST',
                    data : frmdata,
                    cache : false,
                    contentType : false,
                    processData : false,
                    enctype: 'multipart/form-data',

                    headers: {
                        // "X-CSRF-TOKEN":csrf_token,
                        "Authorization":token
                    },
                    success : function(data){
                        if (data.success) { 
                            alert('Data berhasil diubah')
                            window.location.reload();
                        }
                    }
                })
            });

          });

        });
    </script>
@endpush