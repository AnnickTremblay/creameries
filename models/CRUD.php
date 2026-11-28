<?php
// Requêtes génériques utilisées par tous les modèles (select, insert, update, delete, unique).
namespace App\Models;

 abstract class CRUD extends \PDO {

    // Les accès à la DB viennent de config.php qui ne va pas sur GitHub.
    final public function __construct(){
        parent::__construct('mysql:host='.DB_HOST.'; dbname='.DB_NAME.'; port='.DB_PORT.'; charset=utf8mb4', DB_USER, DB_PASS);

        // FETCH_ASSOC : chaque ligne revient comme un tableau ['colonne' => valeur].
        $this->setAttribute(\PDO::ATTR_DEFAULT_FETCH_MODE, \PDO::FETCH_ASSOC);
        // ERRMODE_EXCEPTION : une erreur SQL arrête le code avec un message clair.
        $this->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);
    }

    // Retourne toutes les lignes de la table, triées par $field.
    final public function select($field = null, $order = "ASC"):array{
        if($field == null){
            $field = $this->primaryKey;
        }
        $sql = "SELECT * FROM $this->table ORDER BY $field $order";
        $stmt = $this->query($sql);
        return $stmt->fetchAll();
    }

    // Retourne une seule ligne selon sa clé primaire, ou false.
    final public function selectId(int|string $value):bool|array{
        $sql = "SELECT * FROM $this->table WHERE $this->primaryKey = :$this->primaryKey";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(":$this->primaryKey", $value);
        $stmt->execute();
        $count = $stmt->rowCount();
        if($count == 1){
            return $stmt->fetch();
        }else{
            return false;
        }
    }

    // Insère une ligne avec seulement les champs permis ($fillable) et retourne son id.
    final public function insert(array $data){
        $data_keys = array_fill_keys($this->fillable, '');
        $data = array_intersect_key($data, $data_keys);
        $fieldName = implode(', ', array_keys($data));
        $fieldBindValue = ":".implode(', :', array_keys($data));
        $sql = "INSERT INTO $this->table ($fieldName) VALUES ($fieldBindValue);";
        $stmt = $this->prepare($sql);
        
        foreach($data as $key=>$value){
            $stmt->bindValue(":$key", $value);
        }
        if($stmt->execute()){
            return $this->lastInsertId();
        }else{
            return false;
        }
    }

    // Modifie une ligne selon sa clé primaire.
    final public function update(array $data, $id){
        $data_keys = array_fill_keys($this->fillable, '');
        $data = array_intersect_key($data, $data_keys);
        $fieldName = null;
        foreach($data as $key=>$value){
            $fieldName .= "$key = :$key, ";
        }
        $fieldName = rtrim($fieldName, ', ');
        $sql = "UPDATE $this->table SET $fieldName WHERE $this->primaryKey = :$this->primaryKey;";
        $data[$this->primaryKey] = $id;

        $stmt = $this->prepare($sql);
        foreach($data as $key=>$value){
            $stmt->bindValue(":$key", $value);
        }
        if($stmt->execute()){
            return true;
        }else{
            return false;
        }
    }

    // Supprime une ligne selon sa clé primaire.
    final public function delete(int|string $value):bool{
        $sql = "DELETE FROM $this->table WHERE $this->primaryKey = :$this->primaryKey";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(":$this->primaryKey", $value);
        if($stmt->execute()){
            return true;
        }else{
            return false;
        }
    }

    // Cherche une valeur dans une colonne : retourne la ligne trouvée, ou false.
    final public function unique(string $field, string $value):array|bool{
        $sql = "SELECT * FROM $this->table WHERE $field = :$field";
        $stmt = $this->prepare($sql);
        $stmt->bindValue(":$field", $value);
        $stmt->execute();
        $count = $stmt->rowCount();
        if($count === 1){
            return $stmt->fetch();
        }else{
            return false;
        }
    }
}
