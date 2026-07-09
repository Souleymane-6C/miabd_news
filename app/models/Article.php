<?php
/**
 * Modèle Article — accès à la table `Article`
 * (jointure avec `Categorie` pour récupérer le libellé).
 */
class Article extends Model
{
    /** Colonnes communes + libellé de catégorie. */
    private const SELECT =
        'SELECT a.*, c.libelle AS categorie_libelle
         FROM Article a
         LEFT JOIN Categorie c ON a.categorie = c.id';

    /**
     * Liste des articles, filtrée éventuellement par catégorie.
     * @param int|null $categorieId
     */
    public function all(?int $categorieId = null): array
    {
        $sql = self::SELECT;
        $params = [];

        if ($categorieId !== null) {
            $sql .= ' WHERE a.categorie = ?';
            $params[] = $categorieId;
        }
        $sql .= ' ORDER BY a.dateCreation DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /** Un article par son id. */
    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare(self::SELECT . ' WHERE a.id = ?');
        $stmt->execute([$id]);
        return $stmt->fetch() ?: null;
    }

    /** Articles de la même catégorie (hors article courant). */
    public function related(?int $categorieId, int $excludeId, int $limit = 3): array
    {
        if ($categorieId === null) {
            return [];
        }
        $stmt = $this->db->prepare(
            self::SELECT . ' WHERE a.categorie = ? AND a.id <> ?
             ORDER BY a.dateCreation DESC LIMIT ' . (int) $limit
        );
        $stmt->execute([$categorieId, $excludeId]);
        return $stmt->fetchAll();
    }

    public function create(string $titre, string $contenu, ?int $categorie): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO Article (titre, contenu, categorie) VALUES (?, ?, ?)'
        );
        $stmt->execute([$titre, $contenu, $categorie]);
    }

    public function update(int $id, string $titre, string $contenu, ?int $categorie): void
    {
        $stmt = $this->db->prepare(
            'UPDATE Article SET titre = ?, contenu = ?, categorie = ? WHERE id = ?'
        );
        $stmt->execute([$titre, $contenu, $categorie, $id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare('DELETE FROM Article WHERE id = ?');
        $stmt->execute([$id]);
    }
}
