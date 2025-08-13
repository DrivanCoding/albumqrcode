<?php namespace App\Models;

use CodeIgniter\Model;

class AlbumModel extends Model
{
    protected $table = 'albums';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'title', 'slug', 'qr_code'];

  
    // Génère un slug unique
    public function generateUniqueSlug($title)
    {
        $slug = url_title($title, '-', true);
        $i = 0;
        $baseSlug = $slug;
        
        while ($this->where('slug', $slug)->first()) {
            $i++;
            $slug = $baseSlug . '-' . $i;
        }
        
        return $slug;
    }

    // Récupère les albums avec leurs médias
    public function getAlbumsWithMedia($userId = null)
    {
        $builder = $this->db->table('albums a');
        $builder->select('a.*, COUNT(m.id) as media_count');
        $builder->join('medias m', 'm.album_id = a.id', 'left');
        
        if ($userId) {
            $builder->where('a.user_id', $userId);
        }
        
        $builder->groupBy('a.id');
        return $builder->get()->getResultArray();
    }

    // Récupère un album par son slug
    public function getAlbumBySlug($slug)
    {
        return $this->where('slug', $slug)->first();
    }
}