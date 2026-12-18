<?php
namespace App\Models;

use PDO;

class Produit
{
    public function __construct(private PDO $db)
    {
    }

    public function tous_les_produits()
    {
        $stmt = $this->db->query("SELECT * FROM produit");
        return $stmt->fetchAll();
    }

    public function produits_par_categorie($idCategorie)
    {
        $stmt = $this->db->prepare("SELECT * FROM produit WHERE categorie_id = ?");
        $stmt->execute([$idCategorie]);
        return $stmt->fetchAll();
    }

    public function derniers_produits($idCategorie, $limite)
    {
        $limite = (int) $limite;

        $stmt = $this->db->prepare("SELECT * FROM produit WHERE categorie_id = ? ORDER BY id DESC LIMIT $limite");
        $stmt->execute([$idCategorie]);
        return $stmt->fetchAll();
    }
}