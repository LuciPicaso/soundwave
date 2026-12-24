<?php

class Server
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function saveFeedback(string $name, string $phone, string $message): bool
    {
        $query = "
            INSERT INTO feedback (name, phone, message)
            VALUES (:name, :phone, :message)
        ";

        $statement = $this->pdo->prepare($query);

        return $statement->execute([
            'name' => $name,
            'phone' => $phone,
            'message' => $message
        ]);
    }
}
