<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title; ?></title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" crossorigin="anonymous">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>

<div class="container mt-4">
    <h1>DATA BARANG</h1>
    <br>
    <a href="#form" data-toggle="modal" class="btn btn-primary" onclick="submit('tambah')">Tambah Data</a>
    <br><br>

    <table class="table table-bordered">
        <thead class="bg-primary text-white">
            <tr>
                <th>NO</th>
                <th>KODE BARANG</th>
                <th>NAMA BARANG</th>
                <th>HARGA</th>
                <th>STOK</th>
                <th>AKSI</th>
            </tr>
        </thead>
        <tbody id="targetData">

        </tbody>
    </table>
</div>

<!-- Modal Tambah Data -->
<div class="modal fade" id="form" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content p-3">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Data Barang</h5>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
            </div>

            <center><p id="pesan" class="text-danger font-weight-bold"></p></center>

            <div class="modal-body">
                <table class="table table-borderless">
                    <tr>
                        <td>KODE BARANG</td>
                        <td><input type="text" name="kode_barang" class="form-control" placeholder="Kode Barang"></td>
                        <input type="hidden" name="id" value=""/>
                    </tr>
                    <tr>
                        <td>NAMA BARANG</td>
                        <td><input type="text" name="nama_barang" class="form-control" placeholder="Nama Barang"></td>
                    </tr>
                    <tr>
                        <td>HARGA</td>
                        <td><input type="text" name="harga" class="form-control" placeholder="Harga"></td>
                    </tr>
                    <tr>
                        <td>STOK</td>
                        <td><input type="text" name="stok" class="form-control" placeholder="Stok"></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>
                            <button type="button" id="btn-tambah" onclick="tambahdata()" class="btn btn-primary">Tambah</button>
                            <button type="button" id="btn-ubah" onclick="ubahdata()" class="btn btn-primary">Ubah</button>
                            <button type="button" data-dismiss="modal" class="btn btn-danger ml-2">Batal</button>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
    ambilData();

    function ambilData() {
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url("index.php/page/ambilData"); ?>',
            dataType: 'json',
            success: function(hasil) {
                var baris = '';
                for (var i = 0; i < hasil.length; i++) {
                    baris += '<tr>' +
                    '<td>' + (i+1) + '</td>' +
                    '<td>' + hasil[i].kode_barang + '</td>' +
                    '<td>' + hasil[i].nama_barang + '</td>' +
                    '<td>' + hasil[i].harga + '</td>' +
                    '<td>' + hasil[i].stok + '</td>' +
                    '<td>' +
                        '<a href="#form" data-toggle="modal" class="btn btn-primary" onclick="submit(' + hasil[i].id + ')">Ubah</a> ' +
                        '<a href="javascript:void(0);" onclick="hapusdata(' + hasil[i].id + ')" class="btn btn-danger ml-2">Hapus</a>' +
                    '</td>' +
                    '</tr>';
                }
                $('#targetData').html(baris);
            },
            error: function(xhr, status, error) {
                console.error("Gagal ambil data:", error);
            }
        });
    }

    function tambahdata() {
        var kode_barang = $("[name='kode_barang']").val().trim();
        var nama_barang = $("[name='nama_barang']").val().trim();
        var harga = $("[name='harga']").val().trim();
        var stok = $("[name='stok']").val().trim();

        if (kode_barang === "") {
            $("#pesan").html("Kode Barang harus diisi");
            return;
        }
        if (nama_barang === "") {
            $("#pesan").html("Nama Barang harus diisi");
            return;
        }
        if (harga === "") {
            $("#pesan").html("Harga harus diisi");
            return;
        }
        if (stok === "") {
            $("#pesan").html("Stok harus diisi");
            return;
        }

        $("#pesan").html("");

        $.ajax({
            type: 'POST',
            url: '<?php echo base_url("index.php/page/tambahdata"); ?>',
            data: {
                kode_barang: kode_barang,
                nama_barang: nama_barang,
                harga: harga,
                stok: stok
            },
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    $('#form').modal('hide');

                    $("[name='kode_barang'], [name='nama_barang'], [name='harga'], [name='stok']").val('');

                    ambilData();
                } else {
                    $("#pesan").html("Gagal menambah data.");
                }
            },
            error: function(xhr, status, error) {
                console.error("Tambah data error:", error);
                $("#pesan").html("Terjadi kesalahan sistem.");
            }
        });
    }

    function submit(x){
        console.log("Function submit dijalankan dengan x =", x);

        if(x=='tambah'){
            $('#btn-tambah').show();
            $('#btn-ubah').hide();
        } else {
            $('#btn-tambah').hide();
            $('#btn-ubah').show();

            $.ajax({
                type: "POST",
                data: 'id='+x,
                url: '<?php echo base_url(). "index.php/page/ambilId" ?>',
                dataType: 'json',
                success: function(hasil){
                    $('[name="id"]').val(hasil[0].id);
                    $('[name="kode_barang"]').val(hasil[0].kode_barang);
                    $('[name="nama_barang"]').val(hasil[0].nama_barang);
                    $('[name="harga"]').val(hasil[0].harga);
                    $('[name="stok"]').val(hasil[0].stok);
                }
            });
        }
    }

    function ubahdata() {
        var id = $("[name='id']").val().trim();
        var kode_barang = $("[name='kode_barang']").val().trim();
        var nama_barang = $("[name='nama_barang']").val().trim();
        var harga = $("[name='harga']").val().trim();
        var stok = $("[name='stok']").val().trim();

        $.ajax({
            type: 'POST',
            url: '<?php echo base_url("index.php/page/ubahdata"); ?>',
            data: {
                id: id,
                kode_barang: kode_barang,
                nama_barang: nama_barang,
                harga: harga,
                stok: stok
            },
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    $('#form').modal('hide');
                    $("[name='id'], [name='kode_barang'], [name='nama_barang'], [name='harga'], [name='stok']").val('');
                    ambilData();
                } else {
                    $("#pesan").html("Gagal mengubah data.");
                }
            },
            error: function(xhr, status, error) {
                console.error("Ubah data error:", error);
                $("#pesan").html("Terjadi kesalahan sistem.");
            }
        });
    }

    function hapusdata(id){
        var tanya = confirm('Apakah anda yakin akan menghapus data');

        if(tanya){
            $.ajax({
                type: 'POST',
                data: 'id='+id,
                url: '<?php echo base_url(). "index.php/page/hapusdata" ?>',
                success: function(){
                    ambilData();
                }
            })
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>

</body>
</html>