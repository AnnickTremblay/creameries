<?php
// Contrôleur du profil client : la page Mon compte
namespace App\Controllers;

// Importe les modèles CustomerProfile et City et les classes View, Validator et Auth
use App\Models\CustomerProfile;
use App\Models\City;
use App\Providers\View;
use App\Providers\Validator;
use App\Providers\Auth;

class ProfileController{

    // Affiche le profil de la personne connectée
    public function show($data = []){
        // Auth redirige vers le login, mais le code continue, donc on arrête avec return
        if(!Auth::session()) return;

        // unique : cherche la ligne dont user_id est celui de la session, false si pas encore de profil
        $profile = new CustomerProfile;
        $myProfile = $profile->unique('user_id', $_SESSION['user_id']);

        $city = new City;
        return View::render('account/show', [
            'profile' => $myProfile,
            'cities' => $city->selectWithProvince(),
            // saved : vient de la redirection après l'enregistrement, ex. /account?saved=1
            'saved' => isset($data['saved']),
            'scripts' => ['profile-form.js']
        ]);
    }

    // Valide le formulaire et enregistre le profil
    public function update(array $data){
        if(!Auth::session()) return;

        $val = new Validator;
        $val->field('phone', $data['phone'] ?? '', 'Téléphone')->max(20);
        $val->field('address', $data['address'] ?? '', 'Adresse')->max(255);
        $val->field('postal_code', $data['postal_code'] ?? '', 'Code postal')->max(7);
        // La ville est facultative, mais si elle est choisie ce doit être un id de ville
        if(!empty($data['city_id'])){
            $val->field('city_id', $data['city_id'], 'Ville')->int();
        }

        if($val->isSuccess()){
            // On garde seulement les champs du formulaire, un champ vide devient NULL dans la base
            $fields = [
                'phone' => $data['phone'] ?: null,
                'address' => $data['address'] ?: null,
                'city_id' => $data['city_id'] ?: null,
                'postal_code' => $data['postal_code'] ? strtoupper($data['postal_code']) : null,
                'birth_date' => $data['birth_date'] ?: null
            ];

            $profile = new CustomerProfile;
            $myProfile = $profile->unique('user_id', $_SESSION['user_id']);

            // Le profil est créé au premier enregistrement, ensuite on le modifie
            if($myProfile){
                $profile->update($fields, $myProfile['id']);
            }else{
                $fields['user_id'] = $_SESSION['user_id'];
                $profile->insert($fields);
            }
            return View::redirect('account?saved=1');
        }else{
            $city = new City;
            return View::render('account/show', [
                'errors' => $val->getErrors(),
                'profile' => $data,
                'cities' => $city->selectWithProvince(),
                'scripts' => ['profile-form.js']
            ]);
        }
    }
}
