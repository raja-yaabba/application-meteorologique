<?php

namespace Sae\Models\DataObject;

use models\Accessors\SQLAccessor;


/**
 * Classe représentant un utilisateur
 */
class User extends ADataObject {

    private int $id;

    private string $pseudo;
    private string $name;
    private string $lastName;

    private string $email;
    private string $password;

    private string $creation, $lastLogin;

    public function __construct(int $id, string $pseudo, string $name, string $lastName, string $email, string $password, string $creation, string $lastLogin) {
        $this->id = $id;
        $this->pseudo = $pseudo;
        $this->name = $name;
        $this->lastName = $lastName;
        $this->email = $email;
        $this->password = $password;
        $this->creation = $creation;
        $this->lastLogin = $lastLogin;
    }

    public function toArray(): array {
        return [
            "id_utilisateur" => $this->id,
            "pseudo" => $this->pseudo,
            "prenom" => $this->name,
            "nom" => $this->lastName,
            "email" => $this->email,
            "mot_de_passe" => $this->password,
            "date_creation" => $this->creation,
            "date_connexion" => $this->lastLogin
        ];
    }

    public function getId(): int {
        return $this->id;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function getPseudo(): string {
        return $this->pseudo;
    }

    public function setPseudo(string $pseudo): void {
        $this->pseudo = $pseudo;
    }

    public function getName(): string {
        return $this->name;
    }

    public function setName(string $name): void {
        $this->name = $name;
    }

    public function getLastName(): string {
        return $this->lastName;
    }

    public function setLastName(string $lastName): void {
        $this->lastName = $lastName;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function setEmail(string $email): void {
        $this->email = $email;
    }

    public function getPassword(): string {
        return $this->password;
    }

    public function setPassword(string $password): void {
        $this->password = $password;
    }

    public function getCreation(): string {
        return $this->creation;
    }

    public function setCreation(string $creation): void {
        $this->creation = $creation;
    }

    public function getLastLogin(): string {
        return $this->lastLogin;
    }

    public function setLastLogin(string $lastLogin): void {
        $this->lastLogin = $lastLogin;
    }

}