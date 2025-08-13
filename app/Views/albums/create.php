<?= $this->extend('layout/dashmenu') ?>


<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Créer un nouvel album</h1>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="<?= base_url('albums/create') ?>" method="post">
                <div class="form-group">
                    <label for="title">Titre de l'album *</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                    <?php if (isset($errors['title'])): ?>
                        <small class="text-danger"><?= $errors['title'] ?></small>
                    <?php endif; ?>
                </div>
                
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Créer l'album
                </button>
                <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Annuler
                </a>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>