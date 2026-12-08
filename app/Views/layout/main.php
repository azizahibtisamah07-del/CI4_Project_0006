
<!-- Header -->
<?= $this->include('layout/header') ?>

<!-- Sidebar -->
<?= $this->include('layout/sidebar') ?>

<!-- Topbar -->
<?= $this->include('layout/topbar') ?>


<!-- Content Wrapper -->
<div class="content-wrapper">

    <!-- Content Header -->
    <div class="content-header">

        <div class="container-fluid">

            <div class="row mb-2">

                <div class="col-sm-6">

                    <h1 class="m-0">
                        <?= esc($heading ?? 'Dashboard') ?>
                    </h1>

                </div>

                <div class="col-sm-6">

                    <ol class="breadcrumb float-sm-right">

                        <li class="breadcrumb-item">
                            <a href="<?= base_url('dashboard') ?>">
                                Home
                            </a>
                        </li>

                        <li class="breadcrumb-item active">
                            <?= esc($heading ?? 'Dashboard') ?>
                        </li>

                    </ol>

                </div>

            </div>

        </div>

    </div>


    <!-- Main Content -->
    <section class="content">

        <div class="container-fluid">

            <?= $this->renderSection('content') ?>

        </div>

    </section>

</div>


<!-- Footer -->
<?= $this->include('layout/footer') ?>
