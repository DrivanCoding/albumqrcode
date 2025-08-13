<?php namespace App\Controllers;

use App\Models\AlbumModel;

class DashboardController extends BaseController
{
    protected $albumModel;

    public function __construct()
    {
        $this->albumModel = new AlbumModel();
    }

    // Tableau de bord utilisateur
    public function index()
    {
        // if (!session()->has('user_id')) {
        //     return redirect()->to('/login');
        // }

        $userId = session()->get('user_id');
        $data = [
            'albums' => $this->albumModel->getAlbumsWithMedia($userId)
        ];
        
        return view('dashboard', $data);
    }
}