<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class products_model extends Model {
    public function __construct() {
        parent::__construct();
        Auth::handleLogin(); 
    }

    // Çok dilli kategori ağacı döndür
    public function get_category_tree(string $lang = 'tr'): array
    {
        // Ana kategoriler (parent NULL)
        $sqlMain = "
            SELECT 
                c.id            AS main_id,
                COALESCE(ci.title, CONCAT('[', c.id, ']')) AS ad,
                ci.slug         AS catLink
            FROM category c
            LEFT JOIN category_i18n ci 
                ON ci.category_id = c.id 
                AND ci.language_code = :lang
            WHERE c.parent_id IS NULL
            ORDER BY c.sort, c.id
        ";
        $mains = $this->db->select($sqlMain, ['lang' => $lang]); // -> array of assoc rows

        // Alt kategoriler (parent NOT NULL)
        $sqlSub = "
            SELECT 
                c.id            AS alt_id,
                c.parent_id     AS parent_id,
                COALESCE(ci.title, CONCAT('[', c.id, ']')) AS ad,
                ci.slug         AS catLink
            FROM category c
            LEFT JOIN category_i18n ci 
                ON ci.category_id = c.id 
                AND ci.language_code = :lang
            WHERE c.parent_id IS NOT NULL
            ORDER BY c.sort, c.id
        ";
        $subs = $this->db->select($sqlSub, ['lang' => $lang]);

        // parent_id => çocuklar map’i
        $childrenByParent = [];
        foreach ((array)$subs as $row) {
            if (!is_array($row)) continue;
            $pid = (int)$row['parent_id'];
            $childrenByParent[$pid][] = [
                'id'      => (int)$row['alt_id'],
                'alt_id'  => (int)$row['alt_id'], // frontend eski isimle istiyor
                'ad'      => $row['ad'],
                'catLink' => $row['catLink'] ?? null,
            ];
        }

        // Ağacı kur
        $tree = [];
        foreach ((array)$mains as $row) {
            if (!is_array($row)) continue;
            $mid = (int)$row['main_id'];
            $tree[] = [
                'id'            => $mid,
                'main_id'       => $mid,               // frontend eski isimle istiyor
                'ad'            => $row['ad'],
                'catLink'       => $row['catLink'] ?? null,
                'subCategories' => $childrenByParent[$mid] ?? [],
            ];
        }

        return $tree;
    }

    // Kategori ekle
    public function create_category(?int $parent_id, int $sort = 0, int $status = 1): int
    {
        $this->db->insert("category", [
            "parent_id" => $parent_id,
            "sort"      => $sort,
            "status"    => $status
        ]);
        return (int)$this->db->lastInsertId();
    }

    // Kategori güncelle
    public function update_category(int $id, ?int $parent_id, int $sort = 0, int $status = 1): bool
    {
        return (bool)$this->db->update(
            "category",
            [
                "parent_id" => $parent_id,
                "sort"      => $sort,
                "status"    => $status
            ],
            ["id" => $id]
        );
    }

    // Çoklu dil ekle/güncelle
    public function upsert_category_i18n($category_id, $language_code, $title, $slug){
        // Önce bu kategori ve dil için kayıt var mı diye kontrol et
        $exists = $this->db->select(
            "SELECT 1 FROM category_i18n 
            WHERE category_id = :cid AND language_code = :lang 
            LIMIT 1",
            [
                'cid'  => $category_id,
                'lang' => $language_code
            ]
        );

        if ($exists && count($exists) > 0) {
            // Kayıt varsa UPDATE
            return $this->db->update(
                'category_i18n',
                [
                    'title' => $title,
                    'slug'  => $slug
                ],
                [
                    'category_id'   => $category_id,
                    'language_code' => $language_code
                ]
            );
        } else {
            // Kayıt yoksa INSERT
            return $this->db->insert(
                'category_i18n',
                [
                    'category_id'   => $category_id,
                    'language_code' => $language_code,
                    'title'         => $title,
                    'slug'          => $slug
                ]
            );
        }
    }

    public function get_children(int $parentId, string $lang): array {
        $rows = $this->db->select("
            SELECT c.id, ci.title AS ad, ci.slug AS catLink
            FROM category c
            JOIN category_i18n ci ON ci.category_id=c.id AND ci.language_code=:lang
            WHERE c.parent_id=:pid
            ORDER BY c.sort, c.id
        ", ['lang'=>$lang,'pid'=>$parentId]);

        foreach ($rows as &$r) {
            $r['alt_id'] = (int)$r['id']; // eski isimle uyum
        }
        return $rows;
    }

    public function get_category_translations(int $category_id): array
    {
        return $this->db->select(
            "SELECT language_code, title, slug
            FROM category_i18n
            WHERE category_id = :cid
            ORDER BY language_code",
            ['cid' => $category_id]
        );
    }

    public function get_category_by_id($id) {
        return $this->db->select(
            "SELECT id, parent_id FROM category WHERE id = :id",
            ['id' => $id],
            'fetchOne'
        );
    }

    public function count_subcategories($parent_id) {
        $row = $this->db->select(
            "SELECT COUNT(*) as cnt FROM category WHERE parent_id = :pid",
            ['pid' => $parent_id],
            'fetchOne'
        );
        return (int)($row['cnt'] ?? 0);
    }

    public function delete_category($id) {
        // Önce çevirileri sil
        $this->db->delete('category_i18n', ['category_id' => $id]);
        // Sonra kategoriyi sil
        $this->db->delete('category', ['id' => $id]);
    }


}