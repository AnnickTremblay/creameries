<?php
// Valide les champs des formulaires et garde les messages d'erreur.
namespace App\Providers;
use App\Models;

class Validator {

    private $errors = array();
    private string $key;
    private string $value;
    private string $name;

    // Choisit le champ à valider. $name : le nom affiché dans le message d'erreur.
    public function field(string $key, string $value, $name = null){
        $this->key = $key;
        $this->value = $value;
        if($name == null){
            $this->name = ucfirst($key);
        }else{
            $this->name = ucfirst($name);
        }
        return $this;
    }

    // Règles : chacune retourne $this pour pouvoir les enchaîner.
    public function required(){
        if(empty($this->value)){
            $this->errors[$this->key]="$this->name est obligatoire.";
        }
        return $this;
    }

    public function min(int $length){
        if(strlen($this->value) < $length){
            $this->errors[$this->key]="$this->name doit contenir au moins $length caractères.";
        }
        return $this;
    }

    public function max(int $length){
        if(strlen($this->value) > $length){
            $this->errors[$this->key]="$this->name doit contenir au plus $length caractères.";
        }
        return $this;
    }

    public function int(){
        if(!filter_var($this->value, FILTER_VALIDATE_INT)){
             $this->errors[$this->key]="$this->name doit être un nombre entier.";
        }
        return $this;
    }

    public function email(){
        if(!empty($this->value) && !filter_var($this->value, FILTER_VALIDATE_EMAIL)){
             $this->errors[$this->key]="$this->name n'a pas un format valide.";
        }
        return $this;
    }

    // Vérifie que la valeur est une adresse web (ex. lien d'une image). Vide = accepté.
    public function url(){
        if(!empty($this->value) && !filter_var($this->value, FILTER_VALIDATE_URL)){
             $this->errors[$this->key]="$this->name doit être une adresse web valide.";
        }
        return $this;
    }

    // Vérifie que la valeur est un nombre positif, avec ou sans décimales (ex. un prix).
    public function number(){
        if(!is_numeric($this->value) || $this->value < 0){
             $this->errors[$this->key]="$this->name doit être un nombre positif.";
        }
        return $this;
    }

    // Vérifie que la valeur est identique à une autre (ex. confirmation du mot de passe).
    public function same(string $other){
        if($this->value != $other) {
             $this->errors[$this->key]="$this->name ne correspond pas au mot de passe choisi précédemment.";
        }
        return $this;
    }

    // Vérifie dans la base que la valeur n'existe pas déjà. $model : ex. 'User'.
    public function unique(string $model){
        $model = 'App\\Models\\'.$model;
        $model = new $model;
        $unique = $model->unique($this->key, $this->value);
        if($unique){
            $this->errors[$this->key] = "$this->name est déjà utilisé.";
        }
        return $this;
    }

    // Retourne true s'il n'y a aucune erreur.
    public function isSuccess(){
        if(empty($this->errors)) return true;
    }

    // Retourne le tableau des erreurs.
    public function getErrors(){
        if(!$this->isSuccess()) return $this->errors;
    }
}