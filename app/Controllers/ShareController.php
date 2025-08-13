<?php namespace App\Controllers;

use App\Models\ShareModel;
use App\Models\AlbumModel;

class ShareController extends BaseController
{
    protected $shareModel;
    protected $albumModel;

    public function __construct()
    {
        $this->shareModel = new ShareModel();
        $this->albumModel = new AlbumModel();
    }

    // Enregistrer un partage
    public function track($albumSlug, $platform)
    {
        $album = $this->albumModel->getAlbumBySlug($albumSlug);
        
        if (!$album) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $this->shareModel->recordShare($album['id'], $platform);
        
        // Rediriger vers la plateforme
        $shareLinks = [
            'whatsapp' => "https://wa.me/send?text=" . urlencode("Découvrez mon album ! " . site_url("albums/view/{$albumSlug}")),
            'facebook' => "https://www.facebook.com/sharer/sharer.php?u=" . urlencode(site_url("albums/view/{$albumSlug}")),
            'instagram' => "https://www.instagram.com/"
        ];
        
        if (isset($shareLinks[$platform])) {
            return redirect()->to($shareLinks[$platform]);
        }
        
        return redirect()->back()->with('error', 'Plateforme invalide');
    }

    // Télécharger le QR Code
    public function downloadQR($albumSlug)
    {
        $album = $this->albumModel->getAlbumBySlug($albumSlug);
        
        if (!$album || empty($album['qr_code'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        $filePath = WRITEPATH . 'uploads/' . $album['qr_code'];
        
        if (!file_exists($filePath)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }
        
        return $this->response->download($filePath, null);
    }
}