<?php defined('PATH_SERVER') OR exit('Direk erişim engellendi.');

class Pages_Model extends Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function get_pages()
    {
        $sql="SELECT p.id, p.slug, 
                    MAX(CASE WHEN pc.language_code = 'tr' THEN pc.title END) as title_tr,
                    MAX(CASE WHEN pc.language_code = 'en' THEN pc.title END) as title_en,
                    MAX(CASE WHEN pc.language_code = 'de' THEN pc.title END) as title_de,
                    MAX(CASE WHEN pc.language_code = 'tr' THEN pc.slug END) as slug_tr,
                    MAX(CASE WHEN pc.language_code = 'en' THEN pc.slug END) as slug_en,
                    MAX(CASE WHEN pc.language_code = 'de' THEN pc.slug END) as slug_de
                FROM pages p
                LEFT JOIN page_contents pc ON p.id = pc.page_id
                GROUP BY p.id
                ORDER BY p.id DESC";
        return $this->db->select($sql);
    }

    public function save_page($pageId, $slug)
    {
      // Slug kontrolü
            $arr=['slug'=> $slug,'id'=> $pageId];
            $stmt = $this->db->count("SELECT id FROM pages WHERE slug = :slug AND id != :id", $arr);
            
            if ($stmt > 0) {
                error_log('Bu URL adresi zaten kullanılıyor!');
                return false; // Slug zaten kullanılıyor
            }
            $ret=$this->db->upsert('pages', ['slug' => $slug], ['id' => $pageId]);
            if ($ret > 0) {
                return $ret; 
            }
            if (!is_array($ret) && $ret == 0) {
                return $pageId; // Sayfa kaydedilemedi
            }
    }

    public function check_page_contents($pageId, $languageCode)
    {
        $arr = ['page_id' => $pageId, 'language_code' => $languageCode];
        $stmt = $this->db->count("SELECT id FROM page_contents WHERE page_id = :page_id AND language_code = :language_code", $arr);
        return $stmt;
    }

    public function save_page_contents($data)
    {
        // Sayfa içeriğini kaydet
        return $this->db->insert('page_contents', $data);
    }

    public function update_page_contents($pageId, $languageCode,$data)
    {
        // Sayfa içeriğini güncelle 
        return $this->db->update('page_contents', $data, ['page_id' => $pageId, 'language_code' => $languageCode]);
    }

    public function delete_page($pageId)
    {
        // Sayfa içeriğini sil
        $this->db->delete('page_contents', ['page_id' => $pageId]);
        // Sayfayı sil
        $this->db->delete('pages', ['id' => $pageId]);
        return true;
    }
                
}