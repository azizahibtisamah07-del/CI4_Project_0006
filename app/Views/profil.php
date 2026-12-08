
<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>
<div class="row">

    <!-- Foto dan Identitas -->
    <div class="col-md-4">
        <div class="card card-primary card-outline">

        <div class="card-header">
           <h3 class="card-title"><i class="fas fa-id-card mr-1"></i> Identitas Mahasiswa</h3>
        </div>
            <div class="card-body box-profile text-center">
                <div class="mx-auto mb-2 d-flex align-items-center justify-content-center rounded-circle"
                     style="width: 100px; height: 100px; background: linear-gradient(135deg, #0f172a 0%, #1e40af 65%, #2563eb 100%); border: 2.5px solid #38bdf8; box-shadow: 0 0 16px rgba(56, 189, 248, 0.5); color: #ffffff; font-size: 2.5rem;">
                     <i class="fas fa-user-graduate"></i>
                </div>

                <h3 class="profile-username mt-2">
                    Azizah
                </h3>

                <p class="text-muted">
                    Mahasiswa Sistem Informasi
                </p>

                <ul class="list-group list-group-unbordered mb-3 text-left">

                    <li class="list-group-item">
                        <b>NIM</b>
                        <span class="float-right">
                            25.230.0006
                        </span>
                    </li>

                    <li class="list-group-item">
                        <b>Semester</b>
                        <span class="float-right">
                            3
                        </span>
                    </li>

                    <li class="list-group-item">
                        <b>Status</b>
                        <span class="float-right badge badge-success">
                            Aktif
                        </span>
                    </li>

                </ul>

                <a href="<?= base_url('dashboard') ?>"
                   class="btn btn-primary btn-block">

                    Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>


    <!-- Informasi Mahasiswa -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user mr-1"></i>
                    Data Profil Mahasiswa
                </h3>
            </div>

            <div class="card-body">
                <table class="table table-bordered table-striped">

                    <tr>
                        <th width="35%">Nama Lengkap</th>
                        <td>Azizah Ibtisamah</td>
                    </tr>

                    <tr>
                        <th>NIM</th>
                        <td>25.230.0006</td>
                    </tr>

                    <tr>
                        <th>Program Studi</th>
                        <td>Sistem Informasi</td>
                    </tr>

                    <tr>
                        <th>Fakultas</th>
                        <td>Teknologi Informasi</td>
                    </tr>

                    <tr>
                        <th>Perguruan Tinggi</th>
                        <td>Institut Widya Pratama</td>
                    </tr>

                    <tr>
                        <th>Semester</th>
                        <td>3</td>
                    </tr>

                    <tr>
                        <th>Status Mahasiswa</th>
                        <td>
                            <span class="badge badge-success">
                                Aktif
                            </span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>


        <!-- Tentang Mahasiswa -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-address-card mr-1"></i>
                    Tentang Mahasiswa
                </h3>
            </div>

            <div class="card-body">
                <p>
                    Mahasiswa Program Studi Sistem Informasi
                    Institut Widya Pratama.
                </p>

                <p>
                    Memiliki ketertarikan pada bidang teknologi
                    informasi, pengembangan website,
                    dan pengolahan data.
                </p>

            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
