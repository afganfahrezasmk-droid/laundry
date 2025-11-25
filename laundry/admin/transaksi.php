<?php
include 'header.php';
?>
<div class="container">
    <div class ="panel">
        <div class="panel-heading">
            <h4>Data Transaksi Laundry</h4>
</div>
<div class="panel-body">
    <a href="transaksi_tambah.php" class="btn btn-sm btn-info pull-right">Transaksi Baru</a>
    <br><br>
    <table class="table table-bordered table-striped">
        <tr>
            <th width="1%">No</th>
            <th>Invoice</th>
            <th>Tanggal</th>
            <th>Transaksi ID</th>
            <th>Transaksi Harga</th>
            <th>Transaksi Berat</th>
            <th>Transaksi Tanggal Selesai</th>
            <th>Transaksi Status</th>
            <th width="17%">OPSI</th>
</tr>
<?php
include '../koneksi.php';
$data = mysqli_query($koneksi, "SELECT * FROM transaksi, pelanggan WHERE transaksi.pelanggan_id = pelanggan.pelanggan_id ORDER BY transaksi.transaksi_id DESC LIMIT 10");
$no=1;
while ($d=mysqli_fetch_array($data)){
?>
    <tr>
        <td><?php echo $no++; ?></td>
        <td><?php echo $d['pelanggan_id']; ?></td>
        <td><?php echo $d['transaksi_tgl']; ?></td>
        <td>INVOICE-<?php echo $d['transaksi_id']; ?></td>
        <td><?php echo $d['transaksi_harga'];?></td>
        <td><?php echo $d['transaksi_berat'];?></td>
        <td><?php echo $d['transaksi_tgl_selesai'];?></td>
        <td>
    <?php
    if ($d['transaksi_status']=='0'){
        echo "<div class='label label-warning'>PROSES</div>";
    }elseif ($d['transaksi_status']=='1'){
        echo"<div class='label label-info'>DICUCI</div>";
    }elseif($d['transaksi_status']=='2'){
        echo"<div class='label label-success'>SELESAI</div>";
    }
    ?>
    </td>
        <td>
            <a href="transaksi_invoice.php?id=<?php echo $d['transaksi_id']; ?>" target="_blank" class="btn btn-sm btn-warning">invoice</a>
            <a href="transaksi_edit.php?id=<?php echo $d['transaksi_id']; ?>" class="btn btn-sm btn-info">Edit</a>
            <a href="transaksi_hapus.php?id=<?php echo $d['transaksi_id']; ?>" class="btn btn-sm btn-danger">Hapus</a>
        </td>
    </tr>
<?php
}
?>
</table>
</div>
</div>