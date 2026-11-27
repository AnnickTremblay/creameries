<?php
// Modèle de la table des utilisateurs.
namespace App\Models;
use App\Models\CRUD;

// La classe User hérite de CRUD : elle reçoit select(), insert(), etc.
class User extends CRUD{
    protected $table = 'user';
    protected $primaryKey = 'id';
    // fillable : les colonnes qu'on peut remplir à partir d'un formulaire.
    protected $fillable = ['name', 'username', 'password', 'email', 'privilege_id'];

    // Retourne le mot de passe haché.
    public function hashPassword(string $password, $cost = 10):string {
        $options = [
            'cost' => $cost
        ];
        // password_hash : chiffre le mot de passe avec bcrypt.
        return password_hash($password, PASSWORD_BCRYPT, $options);
    }

    // Vérifie le courriel et le mot de passe, puis crée la session.
    public function checkUser(string $username, string $password):bool{
        $user = $this->unique('username', $username);
        if($user){
            // password_verify : compare le mot de passe tapé au mot de passe haché de la base.
            if(password_verify($password, $user['password'])){
                session_regenerate_id();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_privilege'] = $user['privilege_id'];
                // fingerPrint : navigateur + adresse IP, pour protéger la session.
                $_SESSION['fingerPrint'] = md5($_SERVER['HTTP_USER_AGENT'].$_SERVER['REMOTE_ADDR']);
                return true;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }
}
