<?php namespace App\Models;

use CodeIgniter\Model;

class MediaModel extends Model
{
    protected $table = 'medias';
    protected $primaryKey = 'id';
    protected $allowedFields = ['album_id', 'file_path', 'media_type', 'likes'];
 
    // Incrémente les likes pour un média
    public function incrementLikes($mediaId)
    {
        $this->set('likes', 'likes + 1', false)
             ->where('id', $mediaId)
             ->update();
        
        return $this->find($mediaId)['likes'];
    }

    // Récupère les médias d'un album
    public function getAlbumMedia($albumId)
    {
        return $this->where('album_id', $albumId)
                    ->orderBy('created_at', 'ASC')
                    ->findAll();
    }

    // Supprime les médias d'un album
    public function deleteAlbumMedia($albumId)
    {
        return $this->where('album_id', $albumId)->delete();
    }
}