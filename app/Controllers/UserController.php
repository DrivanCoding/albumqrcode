<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class UserController extends Controller
{
    /**
     * Login Function
     */
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    /**
     * Index Function
     */
    public function index()
    {
        $data['users'] = $this->userModel->getUsers();
     
        return view('userview', $data);
    }

    /**
     * Show Login Form
     */
    public function loginshow()
    {
        return view('login');
    }

    /**
     * Logout Function
     */
    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }

    /**
     * Login Function
     */
    public function login()
    {
        // Validation des données d'entrée
        $validation = \Config\Services::validation();
        $validation->setRules([
            'email'    => 'required|valid_email',
            'password' => 'required|min_length[6]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return json_encode([
                "status" => 401,
                "error"  => $validation->getErrors()
            ]);
        }

        // Récupération des données
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel->getUsersByemail($email);
        if ($user && password_verify($password, $user['pwduser'])) {
            // Vérification de l'état de l'utilisateur (1 pour actif, 0 pour inactif)
            if ($user['etatuser'] != '1') {
                return json_encode([
                    "status" => 400,
                    "error"  => "Votre compte est désactivé ou en attente d'approbation.",
                ]);
            }

            session()->set([
                'user_id'    => $user['idUser'],
                'email_user' => $user['emailuser'],
                'nom'        => $user['nomuser'],
                'profil'     => $user['profiluser'],
            ]); 
            session()->markAsTempdata([
                'user_id', 'email_user', 'nom', 'profil'
            ], 86400); // 1 jour en secondes

            $redirect = ($user['profiluser'] == '1') ? base_url("/") : base_url("/");
            return json_encode([
                "status"   => 200,
                "redirect" => $redirect,
            ]);
        }

        return json_encode([
            "status" => 400,
            "error"  => "Identifiants incorrects. Veuillez réessayer.",
        ]);
    }

    /**
     * Register Function
     */
    public function register()
    {
        // Validation des données d'entrée
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nomuser'   => 'required|alpha',
            // Le champ 'prenom_user' est supprimé puisque la table ne le contient plus
            'emailuser' => 'required|valid_email|is_unique[users.emailuser]',
            'teluser'   => 'required|numeric|min_length[8]|max_length[15]',
            'pwd'       => 'required|min_length[6]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return json_encode([
                "status" => 401,
                "error"  => $validation->getErrors(),
            ]);
        }

        // Traitement des données validées
        $data = [
            'nomuser'    => $this->request->getPost('nomuser'),
            'emailuser'  => $this->request->getPost('emailuser'),
            'teluser'    => $this->request->getPost('teluser'),
            // Vous pouvez définir 'loginuser' si nécessaire, ici il est omis ou peut être dérivé
            'pwduser'    => password_hash($this->request->getPost('pwd'), PASSWORD_DEFAULT),
            'profiluser' => $this->request->getPost('profiluser') ?? '3', // Par défaut : utilisateur (3)
            // Par convention, on active l'utilisateur par défaut lors de l'enregistrement
            'etatuser'   => '1',
            // 'imguser' peut être ajouté si fourni dans le formulaire
        ];

        if ($this->userModel->insert($data)) {
            return json_encode([
                "status"  => 200,
                "message" => "Utilisateur enregistré avec succès.",
            ]);
        }

        return json_encode([
            "status" => 400,
            "error"  => "Échec de l'enregistrement. Veuillez réessayer.",
        ]);
    }

    /**
     * Update User Function
     */
    public function update()
    {
        // Validation des données d'entrée
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nomuser'   => 'required|alpha',
            'emailuser' => 'required|valid_email',
            'teluser'   => 'required|numeric|min_length[8]|max_length[15]',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return json_encode([
                "status" => 400,
                "error"  => $validation->getErrors(),
            ]);
        }

        // Récupération de l'identifiant de l'utilisateur
        $id = $this->request->getPost('idUser');
        $data = $this->request->getPost();
        if ($this->userModel->update($id, $data)) {
            return json_encode([
                "status"  => 200,
                "message" => "Utilisateur mis à jour avec succès.",
            ]);
        }

        return json_encode([
            "status" => 400,
            "error"  => "Échec de la mise à jour. Veuillez réessayer.",
        ]);
    }
}
