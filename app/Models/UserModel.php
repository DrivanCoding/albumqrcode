<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    // Mise à jour du nom de la table et de la clé primaire
    protected $table = 'users';
    protected $primaryKey = 'idUser';
    
    // Mise à jour des champs autorisés selon la nouvelle structure
    protected $allowedFields = [
        'nomuser',
        'teluser',
        'emailuser',
        'loginuser',
        'etatuser',   // ENUM('0','1') : 0 inactif, 1 actif
        'profiluser', // ENUM('1','2','3') : 1 admin, 2 personnel, 3 user
        'imguser',
        'pwduser'
    ];

    /**
     * Récupérer les utilisateurs actifs ou inactifs.
     * 
     * @param bool $isActive true pour actif, false pour inactif
     * @return array
     */
    public function getUsers(bool $isActive = true)
    {
        // Utilisation de l'état utilisateur pour filtrer les résultats
        return $this->where('etatuser', $isActive ? '1' : '0')->findAll();
    }

    /**
     * Récupérer un utilisateur par son email.
     * 
     * @param string $email
     * @return array|null
     */
    public function getUsersByemail(string $email)
    {
        return $this->where('emailuser', $email)->first();
    }

    /**
     * Compter le nombre de collaborateurs (profil '3').
     * 
     * @return int
     */
    public function countCollaborateurs()
    {
        return $this->where('profiluser', '3')->countAllResults();
    }
}
