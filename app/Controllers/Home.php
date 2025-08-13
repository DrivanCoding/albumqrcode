<?php

namespace App\Controllers;

class Home extends BaseController
{
  
    public function __construct()
    {
    }

    public function index(): string
    {
        
        $userModel = new \App\Models\UserModel();
        $reservationModel = new \App\Models\ReservationModel();
        $busModel = new \App\Models\VehiculeModel();
        $historiqueModel = new \App\Models\HistoVoyageModel();
        $voyageModel = new \App\Models\VoyageModel();

        $data['nb_users'] = $userModel->countAllResults();
        $data['nb_reservations'] = $reservationModel->countAllResults();
        $data['nb_bus'] = $busModel->countAllResults();
        $data['nb_ticket'] = $historiqueModel->countAllResults();

        // Récupérer les 5 derniers tickets
        $lastTickets = $historiqueModel->orderBy('date_aqui', 'DESC')->limit(5)->findAll();
        
        $data['last_tickets'] = [];
        foreach ($lastTickets as $ticket) {
            $user = $userModel->find($ticket['idUser']);
            $voyage = $voyageModel->find($ticket['idvoyage']);

            $data['last_tickets'][] = [
                'idvoyage' => $ticket['idvoyage'],
                'userName' => $user ? $user['nomuser'] : 'N/A',
                'prixvoyage' => $voyage ? $voyage['prixvoyage'] : 'N/A',
                'heuredepart' => $voyage ? $voyage['heuredepart'] : 'N/A',
            ];
        }

        return view('welcome_message',$data);
    }
}
