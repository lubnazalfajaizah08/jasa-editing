<?php
class Database
{
    private $db;
    private $servername = "127.0.0.1";
    private $username = "root";
    private $password = "";
    private $dbname = "jasa_editing_db";
    private $port = "3306";

    // KONEKSI DATABASE
    public function __construct()
    {
        try {
            $this->db = new PDO(
                "mysql:host={$this->servername};port={$this->port};dbname={$this->dbname};charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->db->setAttribute(
                PDO::ATTR_ERRMODE,
                PDO::ERRMODE_EXCEPTION
            );

            $this->db->setAttribute(
                PDO::ATTR_DEFAULT_FETCH_MODE,
                PDO::FETCH_ASSOC
            );

        } catch (PDOException $e) {
            die("Koneksi database gagal: " . $e->getMessage());
        }
    }

    // MENAMPILKAN SEMUA DATA
    public function show($tabel)
    {
        $query = $this->db->prepare("SELECT * FROM `$tabel`");
        $query->execute();

        return $query->fetchAll();
    }

    // MENGAMBIL DATA BERDASARKAN KONDISI
    public function getWhere($tabel, $where)
    {
        $conditions = [];
        $values = [];

        foreach ($where as $key => $value) {
            $conditions[] = "`$key` = ?";
            $values[] = $value;
        }

        $sql = "SELECT * FROM `$tabel` WHERE " . implode(" AND ", $conditions);

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return $query->fetchAll();
    }

    // MENGAMBIL SATU DATA
    public function get($tabel, $where)
    {
        $conditions = [];
        $values = [];

        foreach ($where as $key => $value) {
            $conditions[] = "`$key` = ?";
            $values[] = $value;
        }

        $sql = "SELECT * FROM `$tabel` WHERE " . implode(" AND ", $conditions) . " LIMIT 1";

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return $query->fetch();
    }

    // MENGHITUNG DATA BERDASARKAN KONDISI
    public function countWhere($tabel, $where)
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $tabel)) {
            throw new InvalidArgumentException("Nama tabel tidak valid");
        }

        $conditions = [];
        $values = [];

        foreach ($where as $key => $value) {

            if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $key)) {
                throw new InvalidArgumentException("Nama kolom tidak valid");
            }

            $conditions[] = "`$key` = ?";
            $values[] = $value;
        }

        $sql = "SELECT COUNT(*) FROM `$tabel`";

        if (!empty($conditions)) {
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return (int) $query->fetchColumn();
    }

    // MENGHAPUS DATA
    public function del($tabel, $where)
    {
        $conditions = [];
        $values = [];

        foreach ($where as $key => $value) {
            $conditions[] = "`$key` = ?";
            $values[] = $value;
        }

        $sql = "DELETE FROM `$tabel` WHERE " . implode(" AND ", $conditions);

        $query = $this->db->prepare($sql);
        $query->execute($values);

        return $query->rowCount();
    }

    // MENAMBAHKAN DATA
    public function insert($table, $data = [])
    {
        try {
            if (empty($data)) {
                return 0;
            }

            $columns = array_keys($data);
            $columnsString = implode(
                ',',
                array_map(function ($column) {
                    return "`$column`";
                }, $columns)
            );

            $placeholders = implode(',', array_fill(0, count($data), '?'));

            $sql = "INSERT INTO `$table` ($columnsString) VALUES ($placeholders)";

            $statement = $this->db->prepare($sql);
            $statement->execute(array_values($data));

            return 1;

        } catch (PDOException $e) {
            return 0;
        }
    }

    // MEMPERBARUI DATA
    public function save($tabel, $setvals = [], $condition = [])
    {
        try {
            $set = [];
            $values = [];

            foreach ($setvals as $key => $value) {
                $set[] = "`$key` = ?";
                $values[] = $value;
            }

            $where = [];

            foreach ($condition as $key => $value) {
                $where[] = "`$key` = ?";
                $values[] = $value;
            }

            $sql = "UPDATE `$tabel` SET " . implode(", ", $set) .
                   " WHERE " . implode(" AND ", $where);

            $stmt = $this->db->prepare($sql);
            $stmt->execute($values);

            return 1;

        } catch (PDOException $e) {
            return 0;
        }
    }

    // MENJALANKAN QUERY SQL
    public function sql($sql)
    {
        $query = $this->db->prepare($sql);
        $query->execute();

        return $query->fetchAll();
    }
}

?>
