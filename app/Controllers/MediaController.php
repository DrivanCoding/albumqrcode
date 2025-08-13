<?php namespace App\Controllers;

use App\Models\AlbumModel;
use App\Models\MediaModel;

class MediaController extends BaseController
{
    protected $mediaModel;
    protected $albumModel;

    public function __construct()
    {
        $this->mediaModel = new MediaModel();
        $this->albumModel = new AlbumModel();
    }

    // Uploader plusieurs médias
    public function upload($albumId)
    {
        // Vérifier la propriété
        $album = $this->albumModel->find($albumId);
        // if ($album['user_id'] != session()->get('user_id')) {
        //     return redirect()->to('/')->with('error', 'Accès non autorisé');
        // }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'media.*' => [
                'label' => 'Fichier média',
                'rules' => 'uploaded[media]'
                    . '|max_size[media,10240]' // 10MB
                    . '|mime_in[media,image/jpeg,image/png,image/gif,video/mp4,video/quicktime]'
            ]
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $files = $this->request->getFileMultiple('media');
        $uploadedCount = 0;
        
        foreach ($files as $file) {
            if ($file->isValid() && !$file->hasMoved()) {
                $type = (in_array($file->getClientExtension(), ['mp4', 'mov'])) 
                    ? 'video' : 'photo';
                
                $newName = $file->getRandomName();
                $file->move(FCPATH . 'public/uploads/albums', $newName);
                
                $this->mediaModel->save([
                    'album_id' => $albumId,
                    'file_path' => "albums/{$newName}",
                    'media_type' => $type
                ]);
                
                $uploadedCount++;
            }
        }
        
        $message = $uploadedCount > 0 
            ? "{$uploadedCount} média(s) ajouté(s) avec succès" 
            : "Aucun média n'a été ajouté";
        
        return redirect()->back()->with('success', $message);
    }

    // Supprimer un média (inchangé)
    public function delete($id)
    {
        $media = $this->mediaModel->find($id);
        $album = $this->albumModel->find($media['album_id']);
        
        // Vérifier la propriété
        if ($album['user_id'] != session()->get('user_id')) {
            return redirect()->to('/')->with('error', 'Accès non autorisé');
        }

        // Supprimer le fichier physique
        $filePath = FCPATH . 'public/uploads/' . $media['file_path'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        
        // Supprimer de la base de données
        $this->mediaModel->delete($id);
        
        return redirect()->back()->with('success', 'Média supprimé avec succès');
    }

    // Gestion des likes (inchangé)
    public function like()
    {
        $mediaId = $this->request->getPost('media_id');
        
        if (!$mediaId) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'ID média manquant'
            ]);
        }
        
        $newLikes = $this->mediaModel->incrementLikes($mediaId);
        
        return $this->response->setJSON([
            'status' => 'success',
            'likes' => $newLikes
        ]);
    }
}