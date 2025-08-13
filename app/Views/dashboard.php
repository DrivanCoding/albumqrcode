<?= $this->extend('layout/dashmenu') ?>


<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Mes Albums</h1>
        <a href="<?= base_url('albums/create') ?>" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Créer un Album
        </a>
    </div>

    <!-- Albums Grid -->
    <div class="row">
        <?php foreach ($albums as $album): ?>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                <?= $album['title'] ?>
                            </div>
                            <div class="h6 mb-0 font-weight-bold text-gray-800">
                                <?= $album['media_count'] ?> médias
                            </div>
                        </div>
                        <div class="col-auto">
                            <a href="<?= base_url('albums/view/' . $album['slug']) ?>" target="_blank">
                                <img src="<?= base_url('public/uploads/' . $album['qr_code']) ?>" 
                                     class="img-fluid" width="60" alt="QR Code">
                            </a>
                        </div>
                    </div>
                    <div class="mt-3">
                        <a href="<?= base_url('albums/edit/' . $album['id']) ?>" class="btn btn-sm btn-info">
                            <i class="fas fa-edit"></i> Modifier
                        </a>
                        <a href="<?= base_url('albums/delete/' . $album['id']) ?>" 
                           class="btn btn-sm btn-danger" 
                           onclick="return confirm('Supprimer cet album?')">
                            <i class="fas fa-trash"></i> Supprimer
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?= $this->endSection() ?>