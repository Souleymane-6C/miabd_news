<?php
/**
 * Model — classe mère de tous les modèles.
 * Met à disposition la connexion PDO (`$this->db`).
 */
abstract class Model
{
    protected PDO $db;

    public function __construct()
    {
        $this->db = Database::connection();
    }
}
