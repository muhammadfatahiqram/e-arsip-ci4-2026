<div class="row">
    <div class="col-md-12">
        <div class="box box-primary box-solid">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-list"></i> Hasil Pencarian Dokumen</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <?php
                // foreach ($hasilCari as $result) {
                //     echo $result . "\n";
                // }

                // print_r($hasilCari);
                // die;
                if (empty($hasilCari)){
                    echo "data tidak ada";
                } else {
                ?>

                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nomor Surat</th>
                            <th>Nama Dokumen</th>
                            <th>Kategori</th>
                            <th>Pengirim</th>
                            <th>Ditujukan</th>
                            <th>Tanggal Surat</th>
                            <th>Tanggal Diterima</th>
                            <th>Deskripsi</th>
                            <th>Berkas</th>
                            <?php
                            if (session()->get('level') == 3) {
                                // tidak menampilkan td.
                            } else {
                            ?>
                                <th width="200px"> Aksi</th>
                            <?php
                            }
                            ?>
                        </tr>
                    </thead>


                    <tbody>
                        <?php $no = 1;
                        foreach ($hasilCari as $key => $value) { ?>
                            <tr>
                                <td> <?= $no++; ?> </td>
                                <td> <?= $value['no_surat']; ?> </td>
                                <td> <?= $value['nama_file']; ?> </td>
                                <td> <?= $value['nama_kategori']; ?> </td>
                                <td> <?= $value['pengirim']; ?> </td>
                                <td> <?= $value['tujuan']; ?> </td>
                                <td> <?= $value['tgl_surat']; ?> </td>
                                <td> <?= $value['tgl_diterima']; ?> </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-default" data-toggle="modal" data-target="#lihatdeskripsi<?= $value['id_file']; ?>">
                                        <i class="fa fa-eye"></i> Lihat</button>
                                </td>
                                 <td class="text-center">
                                    <a href="<?= base_url('file/viewpdf/' . $value['id_file']) ?>" class="btn btn-sm btn-danger" style="background-color: #cc0000; border: none;">
                                        <i class=" fa fa-file-pdf-o fa-lg"></i> Lihat PDF</a><br>
                                </td>
                                <!-- UNTUK MENAMPILKAN NAMA FILE -->



                                <?php
                                if (session()->get('level') == 3) {
                                    // tidak menampilkan td.
                                } else {
                                ?>
                                    <td class="text-center">
                                        <div class="btn">
                                            <a href="<?= base_url('file/edit/' . $value['id_file']) ?>" class="btn btn-primary btn-block btn-sm">
                                                <i class="fa fa-gears"></i> Edit</a>
                                            <button class="btn btn-danger btn-block btn-sm" data-toggle="modal" data-target="#delete<?= $value['id_file']; ?>">
                                                <i class="fa fa-trash"></i> Delete</button>
                                        </div>
                                    </td>
                                <?php
                                }
                                ?>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
                <?php } ?>
            </div>

        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
</div>