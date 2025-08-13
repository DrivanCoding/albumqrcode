<?php namespace App\Controllers;

use App\Models\AlbumModel;
use App\Models\MediaModel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class AlbumController extends BaseController
{
    protected $albumModel;
    protected $mediaModel;

    public function __construct()
    {
        $this->albumModel = new AlbumModel();
        $this->mediaModel = new MediaModel();
    }

    // Créer un nouvel album
    public function create()
    {
        // Vérifier si l'utilisateur est connecté
        // if (!session()->has('user_id')) {
        //     return redirect()->to('/login');
        // }

        if ($this->request->getMethod() === 'post') {
            $validation = \Config\Services::validation();
            $validation->setRules([
                'title' => 'required|min_length[3]|max_length[255]'
            ]);

            if (!$validation->withRequest($this->request)->run()) {
                return redirect()->back()->withInput()->with('errors', $validation->getErrors());
            }

            $title = $this->request->getPost('title');
            $slug = $this->albumModel->generateUniqueSlug($title);
            
            $data = [
                'user_id' => session()->get('user_id'),
                'title' => $title,
                'slug' => $slug
            ];
            
            $albumId = $this->albumModel->insert($data);
            
            // Génération QR Code
            $qrCode = new QrCode(site_url("albums/view/{$slug}"));
            $writer = new PngWriter();
            $qrPath = "qr_{$albumId}.png";
            $result = $writer->write($qrCode);
            $result->saveToFile(WRITEPATH . 'uploads/' . $qrPath);
            
            $this->albumModel->update($albumId, ['qr_code' => $qrPath]);
            
            return redirect()->to("/albums/edit/{$albumId}");
        }
        
        return view('albums/create');
    }

    // Éditer un album existant
    public function edit($id)
    {
        $album = $this->albumModel->find($id);
        
        // Vérifier la propriété
        if ($album['user_id'] != session()->get('user_id')) {
            return redirect()->to('/')->with('error', 'Accès non autorisé');
        }

        $data = [
            'album' => $album,
            'medias' => $this->mediaModel->getAlbumMedia($id)
        ];
        
        return view('albums/edit', $data);
    }

    // Afficher un album public
    public function view($slug)
    {
        $album = $this->albumModel->getAlbumBySlug($slug);
        
        if (!$album) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $data = [
            'album' => $album,
            'medias' => $this->mediaModel->getAlbumMedia($album['id']),
            'shareLinks' => $this->generateShareLinks($slug)
        ];
        
        return view('albums/view', $data);
    }

    // Supprimer un album
    public function delete($id)
    {
        $album = $this->albumModel->find($id);
        
        // Vérifier la propriété
        if ($album['user_id'] != session()->get('user_id')) {
            return redirect()->to('/')->with('error', 'Accès non autorisé');
        }

        // Supprimer les médias associés
        $this->mediaModel->deleteAlbumMedia($id);
        
        // Supprimer l'album
        $this->albumModel->delete($id);
        
        return redirect()->to('/dashboard')->with('success', 'Album supprimé avec succès');
    }

    // Générer les liens de partage
    private function generateShareLinks($slug)
    {
        $url = urlencode(site_url("albums/view/{$slug}"));
        $text = urlencode("Découvrez mon album photo !");
        $qrUrl = urlencode(site_url("public/uploads/{$this->albumModel->getAlbumBySlug($slug)['qr_code']}"));
        
        return [
            'whatsapp' => "https://wa.me/send?text={$text}%0A{$url}",
            'facebook' => "https://www.facebook.com/sharer/sharer.php?u={$url}",
            'instagram' => "https://www.instagram.com/?url={$url}",
            'qr_download' => $qrUrl
        ];
    }
}