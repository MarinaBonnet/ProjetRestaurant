<?php
namespace ProjetRestaurant\Newsletter;

use ProjetRestaurant\Database\Connection;

class SubscribeHandler
{
    public function handle(array $data): void
    {
        $email = trim($data['email_news'] ?? '');

        if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            die("Email invalide.");
        }

        $pdo = Connection::get();

        // Vérifier si déjà inscrit
        $check = $pdo->prepare("SELECT id FROM newsletter WHERE email = :email");
        $check->execute([':email' => $email]);

        if ($check->fetch()) {
            die("Vous êtes déjà inscrit.");
        }

        // Générer un token de désinscription
        $token = bin2hex(random_bytes(16));

        // Insérer
        $stmt = $pdo->prepare("INSERT INTO newsletter (email, token) VALUES (:email, :token)");
        $stmt->execute([
            ':email' => $email,
            ':token' => $token
        ]);

        // Lien de désinscription
        $unsubscribeLink = "http://127.0.0.1/backend/public/unsubscribe.php?token=$token";

        // Email de confirmation
        $subject = "Inscription à la newsletter";
        $message = "Merci pour votre inscription !\n\nPour vous désinscrire : $unsubscribeLink";
        $headers = "From: noreply@restaurant.com\r\n";

        mail($email, $subject, $message, $headers);

        echo "Inscription réussie.";
    }
}
