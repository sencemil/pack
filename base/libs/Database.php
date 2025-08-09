<?php

class Database extends PDO
{

    public function __construct($DB_TYPE, $DB_HOST, $DB_NAME, $DB_USER=null, $DB_PASS)
    {
        try {
            $DB_LANG = array(
                PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4",
                PDO::MYSQL_ATTR_FOUND_ROWS => true
            );
            parent::__construct($DB_TYPE . ':host=' . $DB_HOST . ';dbname=' . $DB_NAME, $DB_USER, $DB_PASS, $DB_LANG);
            parent::setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch (PDOException $err){
            try {
                throw new HataYakala('0001:');
            }catch (HataYakala $e){
                HataYakala::ErrorPage($e->errorMessage());
                exit;
                }
            }
    }

    /**
    *
    * @param string $sql Çalıştırılacak SQL sorgusu
    * @param array $array Sorgu parametreleri
    * @param int $fetchMode PDO fetch modu (PDO::FETCH_ASSOC, PDO::FETCH_OBJ vb.)
    * @return array|false Sorgu sonucu veya hata durumunda false
    */
    public function select($sql, $array = [], $fetchMode = 'fetchAll'){
        try {
            $sth = $this->prepare($sql);
            
            foreach ($array as $key => $value) {
                $paramType = PDO::PARAM_STR;
                if (is_int($value)) {
                    $paramType = PDO::PARAM_INT;
                } elseif (is_bool($value)) {
                    $paramType = PDO::PARAM_BOOL;
                } elseif (is_null($value)) {
                    $paramType = PDO::PARAM_NULL;
                }
                
                $sth->bindValue($key, $value, $paramType);
            }
            
            $sth->execute();
            if ($fetchMode === 'fetchAll') {
                return $sth->fetchAll(PDO::FETCH_ASSOC);
            } elseif ($fetchMode === 'fetchOne') {
                return $sth->fetch(PDO::FETCH_ASSOC);
            } elseif ($fetchMode === 'fetchColumn') {
                return $sth->fetchColumn();
            }

        } catch (PDOException $e) {
            $this->logError("SELECT sorgusunda PDO hatası", $e, $sql, $array);
            return ['status' => false, 'message' => $e->getMessage()];
        } catch (Exception $e) {
            $this->logError("SELECT sorgusunda genel hata", $e, $sql, $array);
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    

    /**
     * COUNT sorguları için özel metot
     * 
     * @param string $sql COUNT sorgusu
     * @param array $array Parametreler
     * @return int|false Başarılıysa sayı, başarısızsa false
     */
    public function count($sql, $array = [])
    {
        try {
            $sth = $this->prepare($sql);
            foreach ($array as $key => $value) {
                $this->bindValue($sth, $key, $value);
            }
            $sth->execute();
            return (int)$sth->fetchColumn();
            
        } catch (PDOException $e) {
            $this->logError("COUNT sorgusunda PDO hatası", $e, $sql, $array);
            return false;
        } catch (Exception $e) {
            $this->logError("COUNT sorgusunda genel hata", $e, $sql, $array);
            return false;
        }
    }

    private function bindValue($statement, $key, $value)
    {
        if (is_int($value)) {
            $param = PDO::PARAM_INT;
        } elseif (is_bool($value)) {
            $param = PDO::PARAM_BOOL;
        } elseif (is_null($value)) {
            $param = PDO::PARAM_NULL;
        } else {
            $param = PDO::PARAM_STR;
        }
        
        $statement->bindValue($key, $value, $param);
    }

        /**
     * Hata loglama yardımcı metodu
     */
    private function logError($message, $exception, $sql = '', $params = [])
    {
        $errorMessage = sprintf(
            "%s: %s\nSQL: %s\nParams: %s\nStack Trace: %s",
            $message,
            $exception->getMessage(),
            $sql,
            json_encode($params),
            $exception->getTraceAsString()
        );
        
        error_log($errorMessage);
    }


    /**
     * insert
     * @param string $table A name of table to insert into
     * @param array $data An associative array
     */
    public function insert($table, $data=[])
    {
        try {
            ksort($data);

            $fieldNames = implode('`, `', array_keys($data));
            $fieldValues = ':' . implode(', :', array_keys($data));

            $sth = $this->prepare("INSERT INTO $table (`$fieldNames`) VALUES ($fieldValues)");

            foreach ($data as $key => $value) {
                $sth->bindValue(":$key", $value);
            }

            $sth->execute();

            return $this->lastInsertId();
        } catch (PDOException $e) {
            error_log("Veri tabanına veri eklenirken hata : ".$e->getMessage());
            return ['status'=>false,'message'=>$e->getMessage()];
            //error_log("Sending Data: ".json_encode($data,true));
        } catch (Exception $e) {
            error_log("Genel Hata : Veritabanına kayıt edilemedi=>".$e->getMessage());
            return ['status'=>false,'message'=>$e->getMessage()];
        }
    }
    
    /**
     * upsert
     * @param string $table A name of table to insert or update into
     * @param array $data An associative array
     */
    public function upsert($table,$data=[]) {
        try {
            // Tablo adı güvenlik kontrolü (opsiyonel)
            if (!preg_match('/^[a-zA-Z0-9_]+$/', $table)) {
                throw new Exception('Geçersiz tablo adı');
            }
            ksort($data);

            $fieldNames = implode('`, `', array_keys($data));
            $fieldValues = ':' . implode(', :', array_keys($data));

            $updateParts = [];
            foreach (array_keys($data) as $key) {
                $updateParts[] = "`$key` = VALUES(`$key`)";
            }
            $updateClause = implode(', ', $updateParts);

            $sql = "INSERT INTO `$table` (`$fieldNames`) VALUES ($fieldValues) 
            ON DUPLICATE KEY UPDATE $updateClause";
    
            $sth = $this->prepare($sql);

            foreach ($data as $key => $value) {
                $sth->bindValue(":$key", $value);
            }

            $sth->execute();

            return $this->lastInsertId();
        } catch (PDOException $e) {
            error_log("Veri tabanına veri eklenirken hata: ".$e->getMessage());
            return ['status' => false, 'message' => $e->getMessage()];
        } catch (Exception $e) {
            error_log("Genel Hata: Veritabanına kayıt edilemedi => ".$e->getMessage());
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * update
     * @param string $table A name of table to insert into
     * @param array $data An associative array
     * @param array $where the WHERE query part
     */
    public function update($table, $data = [], $where = [])
    {
        try {
            // Prepare SET part
            ksort($data);
            $fieldDetails = NULL;
            foreach ($data as $key => $value) {
                $fieldDetails .= "`$key`=:$key,";
            }
            $fieldDetails = rtrim($fieldDetails, ',');

            // Prepare WHERE part
            $whereDetails = '';
            $whereParams = [];
            
            if (is_array($where)) {
                $whereConditions = [];
                foreach ($where as $key => $value) {
                    $param = "where_$key";
                    $whereConditions[] = "`$key` = :$param";
                    $whereParams[$param] = $value;
                }
                $whereDetails = implode(' AND ', $whereConditions);
            } else {
                // Backward compatibility for string WHERE
                $whereDetails = $where;
            }

            $sql = "UPDATE $table SET $fieldDetails WHERE $whereDetails";
            $sth = $this->prepare($sql);

            // Bind SET values
            foreach ($data as $key => $value) {
                $sth->bindValue(":$key", $value);
            }

            // Bind WHERE values
            foreach ($whereParams as $key => $value) {
                $sth->bindValue(":$key", $value);
            }

            $sth->execute();
            return $sth->rowCount();
        } catch (PDOException $err) {
            error_log("Database line 74 is error : " . $err->getMessage());
            error_log("SQL =>" . $sql);
            return ['status' => false, 'message' => $err->getMessage()];
        }
    }

    /**
     * delete
     *
     * @param string $table
     * @param array $whereParams
     * @param integer $limit
     * @return integer Affected Rows
     */
    public function delete($table, $whereParams = [], $limit = 1){
        $where = '';
        $params = [];
        
        foreach ($whereParams as $column => $value) {
            $where .= "$column = ? AND ";
            $params[] = $value;
        }
        
        $where = rtrim($where, ' AND ');
        
        $sql = "DELETE FROM $table WHERE $where";
        $sql .= $limit >= 1 ? " LIMIT $limit" : "";
        
        $stmt = $this->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->rowCount();
    }

    /**
     * delete
     *
     * @param string $table
     * @param string $where
     * @param integer $limit
     * @return integer Affected Rows
     */
    public function delete_all($table, $where, $limit = 1)
    {
        return $this->exec("DELETE FROM $table WHERE $where");
    }

    public function create_database($path)
    {
        $templine = '';
        $filename = PATH_SERVER.'/'.$path;
        if (file_exists($filename)) {
            $lines = file($filename);
            foreach ($lines as $line) {
                if (substr($line, 0, 2) == '--' || $line == '')
                    continue;
                $templine .= $line;
                if (substr(trim($line), -1, 1) == ';') {
                    $this->query($templine);
                    $templine = '';
                }
            }
        }
    }

    public function backup_tables()
    {
        $date=new DateTime('now');
        $sql  = '-- Veritabanı Adı: ' . DB_NAME . str_repeat(PHP_EOL, 2);
        $sql .= '-- Yedekleme Tarihi: ' . $date->format('Y-m-d H:i:s') . str_repeat(PHP_EOL, 2);
        $sql .= 'SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";'. str_repeat(PHP_EOL, 1);
        $sql .= 'START TRANSACTION;'. str_repeat(PHP_EOL, 1);
        $sql .= 'SET time_zone = "+00:00";'. str_repeat(PHP_EOL, 1);
       
        
        $tables = $this->getAll('SHOW TABLES');
        foreach ($tables as $table) {
            $tableName = current($table);
            $rows = $this->getAll('SELECT * FROM %s', [$tableName]);
            $sql .= '-- Tablo Adı: ' . $tableName . "\n-- Satır Sayısı: " . count($rows) . str_repeat(PHP_EOL, 2);
            $sql .= 'DROP TABLE IF EXISTS `' . $tableName . '`;' . str_repeat(PHP_EOL, 1);
            $tableDetail = $this->getFirst('SHOW CREATE TABLE %s', [$tableName]);
            $sql .= $tableDetail['Create Table'] . ';' . str_repeat(PHP_EOL, 2);
            if (count($rows) > 0) {
                $columns = $this->getAll('SHOW COLUMNS FROM %s', [$tableName]);
                $columns = array_map(function ($column) {
                    return $column['Field'];
                }, $columns);

                $sql .= 'LOCK TABLES `' . $tableName . '` WRITE;' . str_repeat(PHP_EOL, 1);
                $sql .= 'INSERT INTO `' . $tableName . '` (`' . implode('`,`', $columns) . '`) VALUES ' . PHP_EOL;

                $columnsData = [];
                foreach ($rows as $row) {
                    $row = array_map(function ($item) {
                        return $this->quote($item ?? '');
                    }, $row);
                    $columnsData[] = '(' . implode(',', $row) . ')';
                }
                $sql .= implode(',' . PHP_EOL, $columnsData) . ';' . str_repeat(PHP_EOL, 1);
                $sql .= 'UNLOCK TABLES;' . str_repeat(PHP_EOL, 2);
            }
        }
        $ds=DIRECTORY_SEPARATOR;
        $fileDate = date('Y-m-d_H-i-s');
        $file = PATH_SERVER.$ds.'yedek_'.DB_NAME.'_'.$fileDate . '.sql';
        $zipFile = PATH_SERVER.$ds.'yedek_'.DB_NAME.'_'.$fileDate . '.zip';
        if (file_exists($zipFile)) {
            unlink($zipFile);
        }
        file_put_contents($file, $sql);
        $zip = new ZipArchive();
        $zip->open($zipFile, ZipArchive::CREATE);
        $zip->addFile(basename($file));
        $zip->close();
        if (file_exists($file)) {
            unlink($file);
        }
        return ['status'=>true,'message'=>'Backup created successfully.','link'=>$zipFile];
    }

    private function getFirst($query, $params = [])
    {
        return $this->query(vsprintf($query, $params))->fetch(PDO::FETCH_ASSOC);
    }

    private function getAll($query, $params = [])
    {
        return $this->query(vsprintf($query, $params))->fetchAll(PDO::FETCH_ASSOC);
    }

    public function empty_table ($table)
    {
        return $this->exec("TRUNCATE TABLE $table");
    }

}
