<?php
namespace ProjetRestaurant\Reservation;

use ProjetRestaurant\Database\Connection;

class ReservationHandler {

    public function handle(array $data): void {
        $pdo = Connection::get();
        $fullname = trim($data['fullname'] ?? '');
        $email    = trim($data['email'] ?? '');
        $date     = $data['date'] ?? '';
        $time     = $data['time'] ?? '';
        $persons  = intval($data['persons'] ?? 0);
        $message  = trim($data['message'] ?? '');

        if (!$fullname || !$email || !$date || !$time || !$persons) {
            die("Champs manquants.");
        }

        $token = bin2hex(random_bytes(16));

        $sql = "INSERT INTO reservation (fullname, email, date_resa, time_resa, persons, messages, token_annulation)
                VALUES (:fullname, :email, :date_resa, :time_resa, :persons, :messages, :token)";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':fullname' => $fullname,
            ':email'    => $email,
            ':date_resa'=> $date,
            ':time_resa'=> $time,
            ':persons'  => $persons,
            ':messages' => htmlspecialchars($message),
            ':token'    => $token
        ]);

        header("Location: /frontend/merci.html");
        exit;
       

    }
}
