<?php

namespace Sae\Models\Repository;

use Sae\Models\Accessor\SQLAccessor;
use Sae\Models\DataObject\User;
use Sae\Models\Http\Session;

/**
 * Classe représentant un dépôt d'utilisateurs
 */
class UserRepository extends ARepository {

    public static string $cookieName = "user_id";

    public function __construct() {
        parent::__construct("utilisateur", "id_utilisateur", ["id_utilisateur", "pseudo", "prenom", "nom", "email", "mot_de_passe", "date_creation", "date_connexion"]);
    }

    protected function createFromArray(array $data): ?User {
        return new User($data['id_utilisateur'], $data['pseudo'], $data['prenom'], $data['nom'], $data['email'], $data['mot_de_passe'], $data['date_creation'], $data['date_connexion']);
    }

    /**
     * Vérifie si un utilisateur est enregistré selon un pseudo ou un email et un mot de passe
     * @param string $input
     * @param string $password
     * @return bool
     */
    public function isRegistered(string $input, string $password) : bool {

        $pdo = SQLAccessor::getConnection();
        $sql = "SELECT * FROM utilisateur WHERE (pseudo = :input OR email = :input) AND mot_de_passe = :password";

        $statement = $pdo->prepare($sql);
        $statement->execute([
            'input' => $input,
            'password' => $password
        ]);

        $result = $statement->fetch();
        return (bool) $result;
    }

    /**
     * Retourne un utilisateur selon un pseudo ou un email
     * @param string $input
     * @return User|null
     */
    public function selectByInput(string $input) : ?User {

        $pdo = SQLAccessor::getConnection();
        $sql = "SELECT * FROM utilisateur WHERE pseudo = :input OR email = :input";

        $prepared = $pdo->prepare($sql);
        $prepared->execute([
            'input' => $input
        ]);

        return $this->performSQL($prepared);
    }

    /**
     * Vérifie si des colonnes sont utilisées
     * Nom, émail, pseudo, etc.
     * @param array $columns
     * @param string $validator
     * @return bool
     */
    public function isUsed(array $columns, string $validator = "AND") : bool {

        $pdo = SQLAccessor::getConnection();

        $sql = "SELECT * FROM utilisateur WHERE ";
        $i = 0;
        foreach($columns as $column => $value) {
            $sql .= $column . " = :" . $column;
            if($i < count($columns) - 1)
                $sql .= " " . $validator . " ";
            $i++;
        }

        $statement = $pdo->prepare($sql);
        $statement->execute($columns);

        $result = $statement->fetch();
        return (bool) $result;
    }

    /**
     * Insère un utilisateur dans la base de données
     * @param User $user
     */
    public function insert(User $user) : void {

        $pdo = SQLAccessor::getConnection();
        $sql = "INSERT INTO utilisateur (pseudo, prenom, nom, email, mot_de_passe, date_connexion) VALUES (:pseudo, :prenom, :nom, :email, :password, :connection)";

        $statement = $pdo->prepare($sql);
        $statement->execute([
            'pseudo' => $user->getPseudo(),
            'prenom' => $user->getName(),
            'nom' => $user->getLastName(),
            'email' => $user->getEmail(),
            'password' => $user->getPassword(),
            'connection' => $user->getLastLogin()
        ]);

    }

    /**
     * Récupère un utilisateur selon un identifiant stocké dans une session
     * @param User $user
     */
    public function selectFromSession(Session $session) : ?User {

        if(!$session->has(self::$cookieName))
            return null;

        $id = $session->get(self::$cookieName);
        return $this->select($id);
    }

    /**
     * Récupère l'utilisateur actuellement connecté
     * @return User|null
     */
    public function selectCurrent() : ?User {
        $session = Session::getInstance();
        return $this->selectFromSession($session);
    }

    /**
     * Insère un utilisateur dans une session
     * @param Session $session
     * @param User $user
     */
    public function insertIntoSession(Session $session, User $user) : void {
        $session->set(self::$cookieName, $user->getId());
    }

}