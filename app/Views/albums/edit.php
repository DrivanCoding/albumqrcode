<?= $this->extend('layout/dashmenu') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Éditer l'album: <?= $album['title'] ?></h1>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Ajouter des médias</h6>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('media/upload/' . $album['id']) ?>" method="post" enctype="multipart/form-data" id="uploadForm">
                        <div class="form-group">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="media" name="media[]" multiple required>
                                <label class="custom-file-label" for="media" id="fileLabel">Choisir un ou plusieurs fichiers...</label>
                            </div>
                            <small class="form-text text-muted">Formats acceptés: JPG, PNG, MP4 (Max: 10MB par fichier)</small>
                            <div id="filePreview" class="mt-3 d-flex flex-wrap gap-2"></div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload"></i> Uploader les fichiers sélectionnés
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Partager</h6>
                </div>
                <div class="card-body text-center">
                    <img src="<?= site_url('public/uploads/' . $album['qr_code']) ?>" 
                         class="img-fluid mb-3" alt="QR Code">
                    <a href="<?= site_url('download/qr/' . $album['slug']) ?>" 
                       class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-download"></i> Télécharger QR Code
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Media Grid -->
    <div class="row">
        <?php foreach ($medias as $media): ?>
        <div class="col-xl-3 col-md-4 col-sm-6 mb-4">
            <div class="card h-100">
                <?php if ($media['media_type'] === 'photo'): ?>
                    <img src="<?= base_url('public/uploads/' . $media['file_path']) ?>" 
                         class="card-img-top" style="height: 200px; object-fit: cover;">
                <?php else: ?>
                    <video class="card-img-top" style="height: 200px; object-fit: cover;" controls>
                        <source src="<?= base_url('public/uploads/' . $media['file_path']) ?>" 
                                type="video/mp4">
                    </video>
                <?php endif; ?>
                
                <div class="card-body p-2 d-flex flex-column">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="badge badge-info">
                            <?= $media['media_type'] === 'photo' ? 'Photo' : 'Vidéo' ?>
                        </span>
                        <span class="text-primary">
                            <i class="fas fa-heart"></i> <?= $media['likes'] ?>
                        </span>
                    </div>
                    
                    <div class="mt-auto text-center">
                        <a href="<?= base_url('media/delete/' . $media['id']) ?>" 
                           class="btn btn-sm btn-danger"
                           onclick="return confirm('Supprimer ce média?')">
                            <i class="fas fa-trash"></i> Supprimer
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<script>
    // Afficher les noms des fichiers sélectionnés
    document.getElementById('media').addEventListener('change', function(e) {
        const fileLabel = document.getElementById('fileLabel');
        const previewContainer = document.getElementById('filePreview');
        previewContainer.innerHTML = '';
        
        if (this.files.length > 0) {
            fileLabel.textContent = `${this.files.length} fichier(s) sélectionné(s)`;
            
            // Afficher les aperçus
            for (let i = 0; i < this.files.length; i++) {
                const file = this.files[i];
                const fileType = file.type.split('/')[0]; // 'image' ou 'video'
                
                const previewDiv = document.createElement('div');
                previewDiv.className = 'preview-item';
                previewDiv.style.width = '80px';
                previewDiv.style.height = '80px';
                previewDiv.style.position = 'relative';
                previewDiv.style.overflow = 'hidden';
                previewDiv.style.borderRadius = '5px';
                previewDiv.style.border = '1px solid #ddd';
                
                if (fileType === 'image') {
                    const img = document.createElement('img');
                    img.src = URL.createObjectURL(file);
                    img.style.width = '100%';
                    img.style.height = '100%';
                    img.style.objectFit = 'cover';
                    previewDiv.appendChild(img);
                } else if (fileType === 'video') {
                    const videoIcon = document.createElement('div');
                    videoIcon.className = 'd-flex align-items-center justify-content-center h-100';
                    videoIcon.innerHTML = '<i class="fas fa-video text-muted fa-2x"></i>';
                    previewDiv.appendChild(videoIcon);
                }
                
                // Ajouter le nom du fichier
                const fileName = document.createElement('div');
                fileName.className = 'text-truncate text-center small mt-1';
                fileName.textContent = file.name;
                fileName.style.width = '80px';
                
                const container = document.createElement('div');
                container.className = 'd-flex flex-column align-items-center me-2 mb-2';
                container.appendChild(previewDiv);
                container.appendChild(fileName);
                
                previewContainer.appendChild(container);
            }
        } else {
            fileLabel.textContent = 'Choisir un ou plusieurs fichiers...';
        }
    });
</script>

<style>
    .preview-item {
        transition: transform 0.2s;
    }
    .preview-item:hover {
        transform: scale(1.05);
    }
</style>
<?= $this->endSection() ?>