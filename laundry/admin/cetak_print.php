<?php
include 'header.php';
?>
<div class="container">
<div class="panel">
    <div class="panel-heading">
        <?php
        if(isset($_GET['dari']) && isset($_GET['sampai'])){
            $dari = $_GET['dari'];
            $sampai = $_GET['sampai'];
            echo "<h4>Data Laporan Laundry Dari <b>$dari</b> Sampai <b>$sampai</b></h4>";
        } else {
            echo "<h4>Data Laporan Laundry</h4>";
        }
        ?>
    </div>
        <div class="panel-body">
        <br>
        <br>
        <table class="table table-bordered table-striped">
            <tr>
                <th width="1%">No</th>
                <th>Invoice</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Berat (Kg)</th>
                <th>Tgl. Selesai</th>
                <th>Harga</th>
                <th>Status</th>
            </tr>
            <?php
                include '../koneksi.php';
                $data = mysqli_query($koneksi, "select * from pelanggan,transaksi where pelanggan.pelanggan_id =transaksi.pelanggan_id and date(transaksi_tgl) > '$dari' and date(transaksi_tgl) < '$sampai' order by transaksi_id desc");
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
            </tr>
            <?php
                }
            ?>
        </table>
        </div>
    </div>
</div>
    <script type="text/javascript">
        window.print();
    </script>