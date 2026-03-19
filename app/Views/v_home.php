<div class="row">
    <?php if (session()->get('level') != 3) { ?>
        <div class="col-lg-3 col-xs-6">
            <!-- small box -->
            <div class="small-box" style="background-color: #0044cc; color: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                <div class="inner">
                    <h3><?= $tot_kategori ?></h3>
                    <p style="font-weight: bold; font-size: 16px;">Kategori Dokumen</p>
                </div>
                <div class="icon">
                    <i class="ion ion-pricetags" style="color: rgba(255, 255, 255, 0.2);"></i>
                </div>
                <a href="<?= base_url('kategori') ?>" class="small-box-footer" style="background: rgba(0,0,0,0.1);">Selengkapnya <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-xs-6">
            <!-- small box -->
            <div class="small-box" style="background-color: #ffcc00; color: #333; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                <div class="inner">
                    <h3 style="color: #003399;"><?= $tot_dep ?></h3>
                    <p style="font-weight: bold; font-size: 16px;">Instansi / Unit</p>
                </div>
                <div class="icon">
                    <i class="ion ion-university" style="color: rgba(0, 51, 153, 0.1);"></i>
                </div>
                <a href="<?= base_url('dep') ?>" class="small-box-footer" style="background: rgba(0,0,0,0.05); color: #003399;">Selengkapnya <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
    <?php } ?>

    <div class="col-lg-3 col-xs-6">
        <!-- small box -->
        <div class="small-box" style="background-color: #003399; color: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
            <div class="inner">
                <h3><?= $tot_file ?></h3>
                <p style="font-weight: bold; font-size: 16px;">Total Arsip</p>
            </div>
            <div class="icon">
                <i class="fa fa-file-pdf-o" style="color: rgba(255, 255, 255, 0.2);"></i>
            </div>
            <a href="<?= base_url('file') ?>" class="small-box-footer" style="background: rgba(0,0,0,0.1);">Selengkapnya <i class="fa fa-arrow-circle-right"></i></a>
        </div>
    </div>

    <?php if (session()->get('level') == 1) { ?>
        <div class="col-lg-3 col-xs-6">
            <!-- small box -->
            <div class="small-box" style="background-color: #555; color: white; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                <div class="inner">
                    <h3><?= $tot_user ?></h3>
                    <p style="font-weight: bold; font-size: 16px;">Pengguna Sistem</p>
                </div>
                <div class="icon">
                    <i class="ion ion-person-stalker" style="color: rgba(255, 255, 255, 0.2);"></i>
                </div>
                <a href="<?= base_url('user') ?>" class="small-box-footer" style="background: rgba(0,0,0,0.1);">Selengkapnya <i class="fa fa-arrow-circle-right"></i></a>
            </div>
        </div>
    <?php } ?>
</div>

<div class="row" style="margin-top: 30px;">
    <div class="col-md-12">
        <div class="box box-primary">
            <div class="box-header with-border">
                <h3 class="box-title"><i class="fa fa-bar-chart"></i> Statistik Pengarsipan - BULOG Langsa</h3>
            </div>
            <div class="box-body">
                <canvas id="myChart" width="200" height="60"></canvas>
            </div>
        </div>
    </div>
</div>

<script>
    var ctx = document.getElementById('myChart');
    var myChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            datasets: [{
                label: 'Jumlah Dokumen Terunggah',
                data: [12, 19, 13, 15, 22, 13, 10, 15, 20, 25, 18, 12],
                backgroundColor: 'rgba(0, 51, 153, 0.7)',
                borderColor: 'rgba(0, 51, 153, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            scales: {
                yAxes: [{
                    ticks: {
                        beginAtZero: true
                    }
                }]
            }
        }
    });
</script>