<?php
namespace ProjetRestaurant\Reservation;

use ProjetRestaurant\Database\Connection;

class CancelHandler
{
    public function handle(string $token): void
    {
        if (!$token) {
            die("Token manquant.");
        }

        $pdo = Connection::get();

        // Vérifier si la réservation existe
        $stmt = $pdo->prepare("SELECT * FROM reservation WHERE token_annulation = :token");
        $stmt->execute([':token' => $token]);
        $reservation = $stmt->fetch();

        if (!$reservation) {
            die("Réservation introuvable ou déjà annulée.");
        }

        // Supprimer la réservation
        $delete = $pdo->prepare("DELETE FROM reservation WHERE token_annulation = :token");
        $delete->execute([':token' => $token]);

        echo "<h2>Votre réservation a été annulée avec succès.</h2>";
    }
}
