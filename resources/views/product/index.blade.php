@extends('layout.app')

@section('title', 'Data Barang')

@section('content')
<div class="card shadow">
    <div class="card-header"></div>
        <h4 class="card-title">
            Data Barang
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
                        <th>Kategori</th>
                        <th>Subkategori</th>
                        <th>Nama Barang</th>
                        <th>Harga</th>
                        <th>on</th>
                        <th>Bahan</th>
                        <th>Sku</th>
                        <th>Ukuran/Warna</th>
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

            
                    <div class="form group">
                        <label for="">kategori</label>
                        <select name="id_kategori" id="id_kategori" class="form-control">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form group">
                        <label for="">Sub Kategori</label>
                        <select name="id_subkategori" id="id_subkategori" class="form-control">
                            @foreach ($subcategories as $subcategory)
                                <option value="{{ $subcategory->id }}">{{ $subcategory->nama_subkategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    {{-- <input type="hidden" name="type"> --}}

                     
                    <div class="form-group">
                        <label for="">Nama Barang</label>
                        <input type="text" class="form-control" name="nama_barang" 
                            placeholder="Nama Barang" required>
                    </div>
                    <div class="form-group">
                        <label for="">Harga</label>
                        <input type="text" class="form-control" name="harga" 
                            placeholder="Harga" required>
                    </div>
                        
                    <div class="form-group">
                        <label for="">Diskon</label>
                        <input type="text" class="form-control" name="diskon" 
                            placeholder="Diskon" required value="0">
                    </div>
                    <div class="form-group">
                        <label for="">Bahan</label>
                        <input type="text" class="form-control" name="bahan" 
                            placeholder="Bahan" required>
                    </div>
                    <div class="form-group">
                        <label for="">Tags</label>
                        <input type="text" class="form-control" name="tags" 
                            placeholder="Tags" required>
                    </div>
                    <div class="form-group">
                        <label for="">Sku</label>
                        <input type="text" class="form-control" name="sku" 
                            placeholder="Sku" required>
                    </div>
                    <div class="form-group">
                        <label for="">Warna</label>
                        <input type="text" class="form-control" name="warna" 
                            placeholder="Warna" required>
                    </div>
                    <div class="form-group">
                        <label for="">Ukuran</label>
                        <input type="text" class="form-control" name="ukuran" 
                            placeholder="ukuran" required>
                    </div>
                    <div class="form-group">
                        <label for="">Deskripsi</label>
                        <textarea name="deskripsi" placeholder="Deskripsi" class="form-control" cols="38" rows="10" required></textarea>
                    </div>
                   
                    <div class="form-group">
                        <label for="">Gambar</label>
                        <input type="file" class="form-controller" name="gambar">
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
            url : 'api/products',
            success : function ({data}) {
                let row;
               
              
             
                data.map(function (val, index) {
               
                    row += `<tr> <td>${index+1}</td>
                        <td>${val.category == null? "-": val.category.nama_kategori}</td>
                        <td>${val.subcategory == null? "-": val.subcategory.nama_subkategori}</td>
                         <td>${val.nama_barang}</td> 
                        <td>${val.harga}</td>
                         <td>${val.diskon}</td>
                         <td>${val.bahan}</td>
                         <td>${val.sku}</td>
                         <td>${val.ukuran} / ${val.warna}</td>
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
                    url : '/api/products/' + id,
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
            $('input[name="nama_barang"]').val('');
            $('input[name="harga"]').val('');
            $('input[name="diskon"]').val('');
            $('input[name="tags"]').val('');
            $('input[name="bahan"]').val('');
            $('input[name="sku"]').val('');
            $('input[name="ukuran"]').val('');
            $('input[name="warna"]').val('');
            $('textarea[name="deskripsi"]').val('');


        
            const csrf_token = $('meta[name="csrf-token"]').attr('content')

            $('.form-kategori'). submit(function(e){
                e.preventDefault()
                const token = localStorage.getItem('token')
                const frmdata = new FormData(this);


                $.ajax({
                    url : 'api/products',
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

            $.get('api/products/' + id, function({data}){
                $('select[name="id_kategori"]').val(data.id_kategori);
                $('select[name="id_subkategori"]').val(data.id_subkategori);
                            $('input[name="nama_barang"]').val(data.nama_barang);
                            $('input[name="tags"]').val(data.tags);
            $('input[name="harga"]').val(data.harga);
            $('input[name="diskon"]').val(data.harga);
            $('input[name="bahan"]').val(data.bahan);
            $('input[name="sku"]').val(data.sku);
            $('input[name="ukuran"]').val(data.ukuran);
            $('input[name="warna"]').val(data.warna);
            $('textarea[name="deskripsi"]').val(data.deskripsi);
            });

            $('.form-kategori'). submit(function(e){
                e.preventDefault()
                const token = localStorage.getItem('token')
                const frmdata = new FormData(this);


                $.ajax({
                    url : `api/products/${id}?_method=PUT`,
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