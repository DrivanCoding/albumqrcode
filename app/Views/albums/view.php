<?php
// Données simulées pour la démonstration

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $album['title'] ?> - Maryland</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --accent-color: #e74c3c;
            --light-color: #ecf0f1;
            --dark-color: #2c3e50;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            overflow-x: hidden;
        }
        
        /* Header styles */
        header {
            background: linear-gradient(135deg, var(--secondary-color), var(--dark-color));
            color: white;
            padding: 2rem 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        header::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><polygon points="0,0 100,0 100,100" fill="rgba(0,0,0,0.1)"/></svg>');
            background-size: cover;
        }
        
        .album-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
            position: relative;
        }
        
        .album-subtitle {
            font-weight: 300;
            opacity: 0.9;
            position: relative;
        }
        
        /* Sharing section */
        .sharing-section {
            background-color: var(--light-color);
            padding: 1.5rem 0;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
        }
        
        .share-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }
        
        .share-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0,0,0,0.15);
            color: white;
            position: relative;
            overflow: hidden;
        }
        
        .share-btn::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.2);
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }
        
        .share-btn:hover::after {
            transform: translateY(0);
        }
        
        .whatsapp-btn { background: #25D366; }
        .facebook-btn { background: #3b5998; }
        .instagram-btn { 
            background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); 
        }
        .qr-btn { background: var(--dark-color); }
        
        /* Media gallery */
        .media-gallery {
            padding: 3rem 0;
        }
        
        .media-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
            padding: 0 15px;
        }
        
        .media-item {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(0,0,0,0.12);
            cursor: pointer;
            transform: translateY(0);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            aspect-ratio: 1/1;
            background: #000;
        }
        
        .media-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.2);
            z-index: 10;
        }
        
        .media-item img, 
        .media-item video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .media-item:hover img,
        .media-item:hover video {
            transform: scale(1.05);
        }
        
        .media-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.7), transparent);
            padding: 20px 15px 10px;
            color: white;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.3s ease;
        }
        
        .media-item:hover .media-overlay {
            opacity: 1;
            transform: translateY(0);
        }
        
        .media-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 10px;
        }
        
        .action-btn {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
        }
        
        .action-btn:hover {
            background: rgba(255,255,255,0.3);
            transform: scale(1.1);
        }
        
        .action-btn.liked {
            color: var(--accent-color);
        }
        
        .like-count {
            position: absolute;
            top: 15px;
            right: 15px;
            background: rgba(0,0,0,0.5);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        
        /* Lightbox */
        .lightbox {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.95);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s ease;
        }
        
        .lightbox.active {
            opacity: 1;
            visibility: visible;
        }
        
        .lightbox-content {
            width: 90%;
            max-width: 1200px;
            max-height: 90vh;
            position: relative;
            transform: scale(0.8);
            transition: transform 0.4s ease;
        }
        
        .lightbox.active .lightbox-content {
            transform: scale(1);
        }
        
        .lightbox-media {
            width: 100%;
            max-height: 80vh;
            object-fit: contain;
            border-radius: 8px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.5);
        }
        
        .lightbox-controls {
            position: absolute;
            top: 20px;
            right: 20px;
            display: flex;
            gap: 15px;
            z-index: 10;
        }
        
        .lightbox-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
        }
        
        .lightbox-btn:hover {
            background: rgba(255,255,255,0.2);
            transform: scale(1.1);
        }
        
        .lightbox-close {
            background: rgba(231, 76, 60, 0.8);
        }
        
        .lightbox-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 0 20px;
            z-index: 5;
        }
        
        .nav-btn {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            opacity: 0.7;
        }
        
        .nav-btn:hover {
            background: rgba(255,255,255,0.2);
            opacity: 1;
            transform: scale(1.1);
        }
        
        .lightbox-info {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 20px;
            border-bottom-left-radius: 8px;
            border-bottom-right-radius: 8px;
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }
        
        .lightbox-content:hover .lightbox-info {
            transform: translateY(0);
        }
        
        /* Footer */
        footer {
            background: var(--dark-color);
            color: white;
            padding: 3rem 0 2rem;
            text-align: center;
        }
        
        .footer-logo {
            width: 120px;
            margin-bottom: 1.5rem;
        }
        
        .footer-text {
            font-weight: 300;
            opacity: 0.8;
            margin-bottom: 0.5rem;
        }
        
        .copyright {
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            font-size: 0.9rem;
            opacity: 0.7;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .album-title {
                font-size: 2rem;
            }
            
            .media-grid {
                grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
                gap: 15px;
            }
            
            .lightbox-content {
                width: 95%;
            }
            
            .nav-btn {
                width: 45px;
                height: 45px;
                font-size: 1.5rem;
            }
            
            .lightbox-btn {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
            }
        }
        
        @media (max-width: 480px) {
            .media-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .album-title {
                font-size: 1.8rem;
            }
            
            .share-btn {
                width: 45px;
                height: 45px;
                font-size: 1.3rem;
            }
        }
        
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .animate-fade {
            animation: fadeIn 0.6s ease forwards;
        }
        
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.4s; }
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <h1 class="album-title animate-fade"><?= $album['title'] ?></h1>
            <p class="album-subtitle animate-fade delay-1">Album partagé avec Maryland</p>
        </div>
    </header>

    <!-- Sharing Section -->
    <section class="sharing-section">
        <div class="container">
            <div class="share-buttons">
                <a href="<?= $shareLinks['whatsapp'] ?>" class="share-btn whatsapp-btn animate-fade delay-2" target="_blank">
                    <i class="fab fa-whatsapp"></i>
                </a>
                <a href="<?= $shareLinks['facebook'] ?>" class="share-btn facebook-btn animate-fade delay-3" target="_blank">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="<?= $shareLinks['instagram'] ?>" class="share-btn instagram-btn animate-fade delay-4" target="_blank">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="<?= $shareLinks['qr_download'] ?>" class="share-btn qr-btn animate-fade delay-1" download>
                    <i class="fas fa-qrcode"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Media Gallery -->
    <section class="media-gallery">
        <div class="container">
            <div class="media-grid">
                <?php foreach ($medias as $index => $media): 
                    $mediaUrl = base_url('public/uploads/' . $media['file_path']);
                    $mediaType = $media['media_type'];
                    $mediaTitle = $album['title'] . ' - Photo ' . ($index + 1);
                    $shareText = urlencode("Regardez cette photo de l'album " . $album['title'] . " sur Maryland!");
                ?>
                <div class="media-item animate-fade <?= 'delay-' . ($index % 4) ?>">
                    <?php if ($mediaType === 'photo'): ?>
                        <img src="<?= $mediaUrl ?>" alt="<?= $mediaTitle ?>">
                    <?php else: ?>
                        <video>
                            <source src="#" type="video/mp4">
                        </video>
                    <?php endif; ?>
                    
                    <div class="like-count">
                        <i class="fas fa-heart"></i> <?= $media['likes'] ?>
                    </div>
                    
                    <div class="media-overlay">
                        <h5><?= $mediaTitle ?></h5>
                        <div class="media-actions">
                            <button class="action-btn like-btn" data-media-id="<?= $media['id'] ?>">
                                <i class="fas fa-heart"></i>
                            </button>
                            <button class="action-btn share-btn" 
                                    data-media-url="<?= $mediaUrl ?>"
                                    data-media-title="<?= $mediaTitle ?>"
                                    data-share-text="<?= $shareText ?>">
                                <i class="fas fa-share-alt"></i>
                            </button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Lightbox -->
    <div class="lightbox" id="lightbox">
        <div class="lightbox-content">
            <img src="" alt="" class="lightbox-media" id="lightbox-media">
            <video controls class="lightbox-media" id="lightbox-video" style="display:none;">
                <source src="#" type="video/mp4">
            </video>
            
            <div class="lightbox-controls">
                <button class="lightbox-btn like-btn" id="lightbox-like">
                    <i class="fas fa-heart"></i>
                </button>
                <button class="lightbox-btn share-btn" id="lightbox-share">
                    <i class="fas fa-share-alt"></i>
                </button>
                <button class="lightbox-btn lightbox-close" id="lightbox-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            
            <div class="lightbox-nav">
                <button class="nav-btn" id="prev-btn">
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button class="nav-btn" id="next-btn">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
            
            <div class="lightbox-info">
                <h3 id="lightbox-title">Titre du média</h3>
                <p>Cliquez sur l'icône de partage pour partager cette photo</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <img src="https://via.placeholder.com/120x40/2c3e50/ffffff?text=Maryland" alt="Maryland Logo" class="footer-logo">
            <p class="footer-text">Partagez vos moments inoubliables avec Maryland</p>
            <p class="footer-text">Créez, organisez et partagez vos albums photo et vidéo facilement</p>
            <p class="copyright">© <?= date('Y') ?> Maryland. Tous droits réservés.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Lightbox functionality
            const lightbox = document.getElementById('lightbox');
            const lightboxMedia = document.getElementById('lightbox-media');
            const lightboxVideo = document.getElementById('lightbox-video');
            const lightboxClose = document.getElementById('lightbox-close');
            const mediaItems = document.querySelectorAll('.media-item');
            
            // Media data for the lightbox
            const mediaData = [
                <?php foreach ($medias as $index => $media): ?>
                {
                    type: '<?= $media['media_type'] ?>',
                    src: '<?= base_url('public/uploads/' . $media['file_path'])?>',
                    title: "<?= $album['title'] ?> - Photo <?= $index + 1 ?>",
                    description: "Une magnifique photo de l'album <?= $album['title'] ?>"
                },
                <?php endforeach; ?>
            ];
            
            let currentIndex = 0;
            let currentMediaId = 0;
            
            // Open lightbox
            mediaItems.forEach((item, index) => {
                item.addEventListener('click', () => {
                    currentIndex = index;
                    currentMediaId = mediaData[index].id;
                    openLightbox();
                });
            });
            
            function openLightbox() {
                const media = mediaData[currentIndex];
                
                if (media.type === 'photo') {
                    lightboxMedia.style.display = 'block';
                    lightboxVideo.style.display = 'none';
                    lightboxMedia.src = media.src;
                    lightboxMedia.alt = media.title;
                } else {
                    lightboxMedia.style.display = 'none';
                    lightboxVideo.style.display = 'block';
                    lightboxVideo.src = media.src;
                }
                
                document.getElementById('lightbox-title').textContent = media.title;
                
                lightbox.classList.add('active');
                document.body.style.overflow = 'hidden';
            }
            
            // Close lightbox
            lightboxClose.addEventListener('click', closeLightbox);
            
            lightbox.addEventListener('click', (e) => {
                if (e.target === lightbox) {
                    closeLightbox();
                }
            });
            
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape') {
                    closeLightbox();
                }
            });
            
            function closeLightbox() {
                lightbox.classList.remove('active');
                document.body.style.overflow = 'auto';
                
                // Pause video when closing
                if (lightboxVideo.style.display === 'block') {
                    lightboxVideo.pause();
                }
            }
            
            // Navigation
            document.getElementById('prev-btn').addEventListener('click', () => {
                currentIndex = (currentIndex - 1 + mediaData.length) % mediaData.length;
                openLightbox();
            });
            
            document.getElementById('next-btn').addEventListener('click', () => {
                currentIndex = (currentIndex + 1) % mediaData.length;
                openLightbox();
            });
            
            // Like functionality
            const likeButtons = document.querySelectorAll('.like-btn');
            
            likeButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const mediaId = this.dataset.mediaId;
                    this.classList.toggle('liked');
                    
                    if (this.classList.contains('liked')) {
                        // Animation
                        this.animate([
                            { transform: 'scale(1)' },
                            { transform: 'scale(1.3)' },
                            { transform: 'scale(1)' }
                        ], {
                            duration: 300
                        });
                        
                        // Update like count visually
                        const likeCount = this.closest('.media-item').querySelector('.like-count');
                        const currentLikes = parseInt(likeCount.textContent.match(/\d+/)[0]);
                        likeCount.innerHTML = `<i class="fas fa-heart"></i> ${currentLikes + 1}`;
                        
                        // In a real app, you would send an AJAX request here
                        console.log(`Liked media ID: ${mediaId}`);
                    }
                });
            });
            
            // Lightbox like button
            document.getElementById('lightbox-like').addEventListener('click', function() {
                this.classList.toggle('liked');
                
                if (this.classList.contains('liked')) {
                    // Animation
                    this.animate([
                        { transform: 'scale(1)' },
                        { transform: 'scale(1.3)' },
                        { transform: 'scale(1)' }
                    ], {
                        duration: 300
                    });
                    
                    console.log(`Liked media in lightbox: ${currentMediaId}`);
                }
            });
            
            // Share functionality
            const shareButtons = document.querySelectorAll('.share-btn');
            
            shareButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const mediaUrl = this.dataset.mediaUrl;
                    const mediaTitle = this.dataset.mediaTitle;
                    const shareText = this.dataset.shareText;
                    
                    const whatsappUrl = `https://wa.me/?text=${shareText}%0A${encodeURIComponent(mediaUrl)}`;
                    window.open(whatsappUrl, '_blank');
                });
            });
            
            // Lightbox share button
            document.getElementById('lightbox-share').addEventListener('click', function() {
                const media = mediaData[currentIndex];
                const shareText = encodeURIComponent(`Regardez cette photo: ${media.title}`);
                const whatsappUrl = `https://wa.me/?text=${shareText}%0A${encodeURIComponent(media.src)}`;
                window.open(whatsappUrl, '_blank');
            });
        });
    </script>
</body>
</html>