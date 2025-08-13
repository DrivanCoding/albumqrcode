<?php namespace App\Models;

use CodeIgniter\Model;

class ShareModel extends Model
{
    protected $table = 'shares';
    protected $primaryKey = 'id';
    protected $allowedFields = ['album_id', 'platform'];

    protected $createdField = 'shared_at';
    protected $updatedField = '';

    // Enregistre un partage
    public function recordShare($albumId, $platform)
    {
        return $this->insert([
            'album_id' => $albumId,
            'platform' => $platform
        ]);
    }

    // Compte les partages par album
    public function getShareCounts($albumId)
    {
        $builder = $this->db->table($this->table);
        $builder->select('platform, COUNT(id) as count');
        $builder->where('album_id', $albumId);
        $builder->groupBy('platform');
        
        $result = $builder->get()->getResultArray();
        
        $counts = [];
        foreach ($result as $row) {
            $counts[$row['platform']] = $row['count'];
        }
        
        return $counts;
    }
}