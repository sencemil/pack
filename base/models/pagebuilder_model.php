<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class PageBuilder_Model extends Model
{
    public function get_page($query,$data){
       return $this->db->select($query, $data);
    }

    /* YENİ: Dil + parent zinciri ile kategori çöz */
    public function resolveCategoryByPath(string $lang, array $segments): ?int {
        $parentId = null;
        foreach ($segments as $slug) {
            $sql = "SELECT category_id FROM category_slug_map
                    WHERE language_code=:lang AND slug=:slug AND ";
            $params = ['lang'=>$lang, 'slug'=>$slug];

            if (is_null($parentId)) {
                $sql .= "parent_id IS NULL";
            } else {
                $sql .= "parent_id=:pid";
                $params['pid'] = $parentId;
            }

            $row = $this->db->select($sql." LIMIT 1", $params, 'fetchOne');
            if (!$row) return null;

            $parentId = (int)$row['category_id'];
        }
        return $parentId; // son kategori id
    }

    /* YENİ: Kategorinin çocuklarını getir (liste sayfaları için) */
    public function getCategoryChildren(int $catId, string $lang) {
        $sql = "SELECT c.id, ci.title, ci.slug
                FROM category c
                JOIN category_i18n ci ON ci.category_id=c.id AND ci.language_code=:lang
                WHERE c.parent_id=:pid
                ORDER BY c.sort ASC, c.id ASC";
        return $this->db->select($sql, ['lang'=>$lang, 'pid'=>$catId]);
    }

    /* YENİ: Sayfayı kategori içinde slug'a göre bul */
    public function getPageBySlugInCategory(int $catId, string $lang, string $slug) {
        $sql = "SELECT p.*, pc.title, pc.slug, pc.content
                FROM pages p
                JOIN page_contents pc ON pc.page_id=p.id AND pc.language_code=:lang
                WHERE p.category_id=:cid AND pc.slug=:slug
                LIMIT 1";
        return $this->db->select($sql, ['lang'=>$lang, 'cid'=>$catId, 'slug'=>$slug], 'fetchOne');
    }

    /* YENİ: Bir kategorideki sayfaları listele */
    public function listPagesInCategory(int $catId, string $lang) {
        $sql = "SELECT p.id, pc.title, pc.slug
                FROM pages p
                JOIN page_contents pc ON pc.page_id=p.id AND pc.language_code=:lang
                WHERE p.category_id=:cid
                ORDER BY p.id ASC";
        return $this->db->select($sql, ['lang'=>$lang, 'cid'=>$catId]);
    }

    /* GÜNCELLE: tüm sayfaları diliyle oku (liste/menü için) */
    public function load_all_pages($lang) {
        $sql = "SELECT DISTINCT p.id, p.is_category, p.slug AS base_slug,
                       pc.language_code, pc.title, pc.slug, pc.content
                FROM pages p
                JOIN page_contents pc ON p.id = pc.page_id
                WHERE pc.language_code = :lang
                ORDER BY p.id ASC";
        return $this->db->select($sql, ['lang'=>$lang]);
    }

    /* GÜNCELLE: Güvenli sürüm (whitelist) */
    public function get_product_info($name, $table) {
        $whitelist = [
            'tbl_ana_kategoriler' => 'tbl_ana_kategoriler',
            'tbl_alt_kategoriler' => 'tbl_alt_kategoriler',
        ];
        if (!isset($whitelist[$table])) {
            throw new InvalidArgumentException("Invalid table");
        }
        $sql = "SELECT * FROM {$whitelist[$table]} WHERE catLink=:link";
        return $this->db->select($sql, ['link'=>$name]);
    }

    function get_product_categories($id) {
        $sql='SELECT * FROM tbl_alt_kategoriler WHERE ana_kategori_id=:id';
        return $this->db->select($sql,['id'=>$id]);
    }

    function get_product_list($id) {
        $sql='SELECT * FROM tbl_fotograflar WHERE parent=:id';
        return $this->db->select($sql,['id'=>$id]);
    }

    function get_site_info() {
        $sql='SELECT * FROM tbl_site_info';
        return $this->db->select($sql,[],'fetchOne');
    }   

    // base/models/your_model.php (eski load_categories yerine)
public function get_category_tree(string $lang = 'tr'): array {
    // Ana kategoriler
    $mains = $this->db->select("
        SELECT c.id AS main_id,
               COALESCE(ci.title, CONCAT('[',c.id,']')) AS ad,
               ci.slug AS catLink
        FROM category c
        LEFT JOIN category_i18n ci
               ON ci.category_id=c.id AND ci.language_code=:lang
        WHERE c.parent_id IS NULL
        ORDER BY c.sort, c.id
    ", ['lang'=>$lang]);

    // Alt kategoriler
    $subs = $this->db->select("
        SELECT c.id AS alt_id, c.parent_id,
               COALESCE(ci.title, CONCAT('[',c.id,']')) AS ad,
               ci.slug AS catLink
        FROM category c
        LEFT JOIN category_i18n ci
               ON ci.category_id=c.id AND ci.language_code=:lang
        WHERE c.parent_id IS NOT NULL
        ORDER BY c.sort, c.id
    ", ['lang'=>$lang]);

    // parent -> children
    $children = [];
    foreach ($subs as $s) {
        $children[(int)$s['parent_id']][] = [
            'alt_id'  => (int)$s['alt_id'],
            'ad'      => $s['ad'],
            'catLink' => $s['catLink'],
        ];
    }

    // ağaç
    foreach ($mains as &$m) {
        $m['subCategories'] = $children[(int)$m['main_id']] ?? [];
    }
    return $mains;
}

}
