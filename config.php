<?php
class Database
{
    private $db = "";
    private $servername = "sql313.ezyro.com";
    private $username = "ezyro_43724437";
    private $password = "44973e2005";
    private $dbname = "ezyro_43724437_halo_cetak_db";
    private $port="3306"; // 3306

    public function __construct()
    {

    try {
    $this->db = new PDO("mysql:host=$this->servername;port=$this->port;dbname=$this->dbname", $this->username, $this->password);
    $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (Exception $e) {
    die("Koneksi database gagal: " . $e->getMessage());
    }
}

public function show($tabel)
{
$query = $this->db->prepare("SELECT * FROM $tabel");
$query->execute();
$data = $query->fetchAll();
return $data;
}

public function getWhere($tabel,$where)
{
   $setCondition = [];
   $params = [];
   foreach ($where as $key => $value) {
        $setCondition[] = $key."=?";
        $params[] = $value;
    }
    
    $setCondition = implode(" AND ", $setCondition);
    $s="SELECT * FROM $tabel where $setCondition";
    
    $query = $this->db->prepare($s);
    $query->execute($params);
    return $query->fetchAll();
}



public function get($tabel,$where)
{
   $setCondition = [];
   $params = [];
   foreach ($where as $key => $value) {
        $setCondition[] = $key."=?";
        $params[] = $value;
    }
    
    $setCondition = implode(" AND ", $setCondition);
    $s="SELECT * FROM $tabel where $setCondition limit 1";
    
    $query = $this->db->prepare($s);
    $query->execute($params);
    return $query->fetch();
}

public function countWhere($tabel,$where)
{
    $setCondition = [];
   $params = [];
   foreach ($where as $key => $value) {
        $setCondition[] = $key."=?";
        $params[] = $value;
    }
    
    $setCondition = implode(" AND ", $setCondition);
    $query = $this->db->prepare("select * from $tabel where $setCondition");
    $query->execute($params);
    return $query->rowCount();
}


public function del($tabel,$where)
{
    $setCondition = [];
   $params = [];
   foreach ($where as $key => $value) {
        $setCondition[] = $key."=?";
        $params[] = $value;
    }
    
    $setCondition = implode(" AND ", $setCondition);
    
    $query = $this->db->prepare("DELETE FROM $tabel where $setCondition");
    $query->execute($params);
    return $query->rowCount();
}

public function insert($table, $data = [])
{

try {
    $columnsArray = array_keys($data);
    $columnsString = implode(',', $columnsArray);
    $valuesArray = array_values($data);
    $valuesCount = count($valuesArray);
    $valuesPlaceholder = '';
    for ($i=0; $i < $valuesCount; $i++) {
        $valuesPlaceholder .= '?,';
    }
    $valuesPlaceholder = rtrim($valuesPlaceholder, ',');
    $query = "INSERT INTO $table ($columnsString) VALUES ($valuesPlaceholder)";
    $statement = $this->db->prepare($query);
    $statement->execute($valuesArray);
    return 1;
} catch (\PDOException $e) {
return 0;
    die("Insert failed: " . $e->getMessage());
}

}

public function save($tabel, $setvals=[], $condition=[]){
    try {
        $setExp = [];
        $params = [];
        foreach ($setvals as $key => $value) {
            $setExp[] = $key."=?";
            $params[] = $value;
        }
        $setExp = implode(", ", $setExp);
        $setCondition = [];
        foreach ($condition as $key => $value) {
            $setCondition[] = $key."=?";
            $params[] = $value;
        }
        
        $setCondition = implode(" AND ", $setCondition);
        $stmt = $this->db->prepare("UPDATE $tabel SET $setExp WHERE $setCondition");
        $stmt->execute($params);
        return 1;
    } catch (Exception $e) {
        return 0;
        echo $e->getMessage();
    }
}

public function sql($sql)
{
$query = $this->db->prepare($sql);
$query->execute();
$data = $query->fetchAll();
return $data;
}

}
?>