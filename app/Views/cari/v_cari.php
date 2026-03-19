<div class="row">
    <div class="col-md-12">
        <div class="box box-primary box-solid">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-search"></i> Pencarian Dokumen Arsip</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">


                <section class="content">
                    <div class="row">
                        <!-- left column -->
                        <div class="col-md-12">
                            <!-- general form elements -->
                            <div class="box box-primary">
                                <div class="box-header with-border">
                                    <h3 class="box-title">Levenshtein Distance Searching</h3>
                                </div>
                                <!-- /.box-header -->
                                <!-- form start -->
                                <?php echo form_open_multipart('cari/hasil');
                                helper('text');
                                ?>
                                <div class="box-body">
                                    <div class="form-group">
                                        <label for="">Cari Dokumen</label>
                                        <input type="text" name="cari" class="form-control" placeholder="Masukkan nama dokumen...">
                                    </div>
                                    <!-- /.box-body -->

                                    <div class="form-group" style="margin-top: 15px;">
                                        <button type="submit" class="btn btn-primary btn-flat"><i class="fa fa-search"></i> Mulai Pencarian</button>
                                    </div>

                                </div>
                                <?php echo form_close() ?>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

        </div>
        <!-- /.box-body -->
    </div>
    <!-- /.box -->
</div>