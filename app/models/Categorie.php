<?php
/**
 * Modèle Categorie — accès à la table `Categorie`.
 */
class Categorie extends Model
{
    /** Toutes les catégories, triées par libellé. */
    public function all(): array
    {
        return $this->db->query('SELECT * FROM Categorie ORDER BY libelle ASC')->fetchAll();
    }

    /** Une catégorie par son id. */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM Categorie WHERE id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /** Nombre d'articles par catégorie : [id => nombre]. */
    public function countArticles(): array
    {
        $rows = $this->db->query(
            'SELECT categorie, COUNT(*) AS n FROM Article GROUP BY categorie'
        )->fetchAll();

        $counts = [];
        foreach ($rows as $r) {
            $counts[(int) $r['categorie']] = (int) $r['n'];
        }
        return $counts;
    }

    /** Vérifie si un libellé existe déjà (hors un id donné). */
    public function existsByLibelle(string $libelle, int $exceptId = 0): bool
    {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM Categorie WHERE LOWER(libelle) = LOWER(?) AND id <> ?'
        );
        $stmt->execute([$libelle, $exceptId]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(string $libelle): void
    {
        $stmt = $this->db->prepare('INSERT INTO Categorie (libelle) VALUES (?)');
        $stmt->execute([$libelle]);
    }

    public function update(int $id, string $libelle): void
    {
        $stmt = $this->db->prepare('UPDATE Categorie SET libelle = ? WHERE id = ?');
        $stmt->execute([$libelle, $id]);
    }

    /** Supprime une catégorie (les articles liés passent à NULL via la FK). */
    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM Categorie WHERE id = ?');
        $stmt->execute([$id]);
    }
}
