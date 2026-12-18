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

        public function fiche_produit($id)
    {
        $stmt = $this->db->prepare(
            "SELECT p.*, c.nom AS categorie_nom
             FROM produit p
             LEFT JOIN categorie c ON c.id = p.categorie_id
             WHERE p.id = ?"
        );
        $stmt->execute([$id]);
        $produit = $stmt->fetch();

        return $produit ?: null;
    }

    public function produits_similaires($id, $categorieId, $limite)
    {
        $limite = (int) $limite;

        $stmt = $this->db->prepare(
            "SELECT * FROM produit
             WHERE id != ?
             ORDER BY (categorie_id = ?) DESC, id DESC
             LIMIT $limite"
        );
        $stmt->execute([$id, $categorieId]);
        return $stmt->fetchAll();
    }
}