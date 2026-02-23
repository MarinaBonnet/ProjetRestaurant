<?php
namespace ProjetRestaurant\Newsletter;

use ProjetRestaurant\Database\Connection;

class UnsubscribeHandler
{
    public function handle(string $token): void
    {
        if (!$token) {
            die("Token manquant.");
        }

        $pdo = Connection::get();

        // Vérifier si l’email existe
        $stmt = $pdo->prepare("SELECT * FROM newsletter WHERE token = :token");
        $stmt->execute([':token' => $token]);
        $entry = $stmt->fetch();

        if (!$entry) {
            die("Lien invalide ou déjà désinscrit.");
        }

        // Supprimer
        $delete = $pdo->prepare("DELETE FROM newsletter WHERE token = :token");
        $delete->execute([':token' => $token]);

        echo "Vous avez été désinscrit avec succès.";
    }
}
