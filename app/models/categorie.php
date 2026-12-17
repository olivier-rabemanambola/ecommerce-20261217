<?php
namespace App\Models;
use PDO;
class Categorie
{

    public function __construct(private PDO $db)
    {
    }

    public function liste_categories()
    {
        $query = "SELECT * FROM categorie";
        $stmt = $this->db->query($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

}
?>