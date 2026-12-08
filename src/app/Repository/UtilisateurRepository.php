<?php

declare(strict_types=1);

namespace App\Repository;

/** Requêtes SQL de la table utilisateur (comptes). */
class UtilisateurRepository extends Repository
{
    /** Retourne l'utilisateur qui a ce mail (ou téléphone), ou null s'il n'existe pas. */
    public function findByMailTelephone(string $mailTelephone): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM utilisateur WHERE mail_telephone = :mail_telephone');
        $stmt->execute(['mail_telephone' => $mailTelephone]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    /** Retourne l'utilisateur qui a cet id, ou null s'il n'existe pas. */
    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM utilisateur WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    /** Ajoute un nouvel utilisateur. Le mot de passe doit déjà être haché. */
    public function add(string $nom, string $prenom, string $mailTelephone, string $npa, string $motDePasseHache): void
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO utilisateur (nom, prenom, mail_telephone, npa, mot_de_passe, role)
             VALUES (:nom, :prenom, :mail_telephone, :npa, :mot_de_passe, :role)'
        );
        $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'mail_telephone' => $mailTelephone,
            'npa' => $npa,
            'mot_de_passe' => $motDePasseHache,
            'role' => 'user', // Par défaut, les nouveaux comptes ont le rôle "user"
        ]);
    }
}
