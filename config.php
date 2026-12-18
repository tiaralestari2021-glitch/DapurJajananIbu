
<?php

class Database
{
    private $db = "";
    private $servername = "sql211.ezyro.com";
    private $username = "ezyro_43724768";
    private $password = "2d68fce63";
    private $dbname = "ezyro_43724768_dapur_jajanan_ibu";
    private $port = "3306";

    // Koneksi database
    public function __construct()
    {
        try {

            $this->db = new PDO(
                "mysql:host=$this->servername;port=$this->port;dbname=$this->dbname;charset=utf8mb4",
                $this->username,
                $this->password
            );

            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            $this->db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);

        } catch (PDOException $e) {

            throw new Exception("Koneksi database gagal: " . $e->getMessage());

        }
    }

    // Validasi nama tabel dan kolom
    private function cekNama($nama)
    {
        if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $nama)) {
            throw new Exception("Nama tabel atau kolom tidak valid!");
        }

        return "`$nama`";
    }

    // Membuat kondisi WHERE
    private function buatWhere($where)
    {
        $kondisi = [];
        $nilai = [];

        foreach ($where as $key => $value) {

            $kolom = $this->cekNama($key);

            $kondisi[] = "$kolom = ?";
            $nilai[] = $value;

        }

        $sql = "";

        if (!empty($kondisi)) {
            $sql = " WHERE " . implode(" AND ", $kondisi);
        }

        return [$sql, $nilai];
    }

    // Menampilkan semua data
    public function show($tabel)
    {
        $tabel = $this->cekNama($tabel);

        $query = $this->db->prepare("SELECT * FROM $tabel");
        $query->execute();

        return $query->fetchAll();
    }

    // Alias untuk show()
    public function getAll($tabel)
    {
        return $this->show($tabel);
    }

    // Mengambil beberapa data berdasarkan kondisi
    public function getWhere($tabel, $where)
    {
        $tabel = $this->cekNama($tabel);

        list($kondisi, $nilai) = $this->buatWhere($where);

        $query = $this->db->prepare("SELECT * FROM $tabel $kondisi");
        $query->execute($nilai);

        return $query->fetchAll();
    }

    // Mengambil satu data berdasarkan kondisi
    public function get($tabel, $where)
    {
        $tabel = $this->cekNama($tabel);

        if (empty($where)) {
            return false;
        }

        list($kondisi, $nilai) = $this->buatWhere($where);

        $query = $this->db->prepare("SELECT * FROM $tabel $kondisi LIMIT 1");
        $query->execute($nilai);

        return $query->fetch();
    }

    // Menghitung jumlah data
    public function countWhere($tabel, $where)
    {
        $tabel = $this->cekNama($tabel);

        list($kondisi, $nilai) = $this->buatWhere($where);

        $query = $this->db->prepare("SELECT COUNT(*) FROM $tabel $kondisi");
        $query->execute($nilai);

        return (int) $query->fetchColumn();
    }

    // Menghapus data
    public function del($tabel, $where)
    {
        if (empty($where)) {
            return 0;
        }

        $tabel = $this->cekNama($tabel);

        list($kondisi, $nilai) = $this->buatWhere($where);

        $query = $this->db->prepare("DELETE FROM $tabel $kondisi");
        $query->execute($nilai);

        return $query->rowCount();
    }

    // Menambahkan data
    public function insert($tabel, $data = [])
    {
        try {

            if (empty($data)) {
                return 0;
            }

            $tabel = $this->cekNama($tabel);

            $kolom = [];
            $placeholder = [];
            $nilai = [];

            foreach ($data as $key => $value) {

                $kolom[] = $this->cekNama($key);
                $placeholder[] = "?";
                $nilai[] = $value;

            }

            $kolom = implode(", ", $kolom);
            $placeholder = implode(", ", $placeholder);

            $sql = "INSERT INTO $tabel ($kolom) VALUES ($placeholder)";

            $query = $this->db->prepare($sql);
            $query->execute($nilai);

            return 1;

        } catch (PDOException $e) {

            return 0;

        }
    }

    // Mengubah data
    public function save($tabel, $setvals = [], $condition = [])
    {
        try {

            if (empty($setvals) || empty($condition)) {
                return 0;
            }

            $tabel = $this->cekNama($tabel);

            $set = [];
            $nilai = [];

            foreach ($setvals as $key => $value) {

                $kolom = $this->cekNama($key);

                $set[] = "$kolom = ?";
                $nilai[] = $value;

            }

            list($kondisi, $nilaiWhere) = $this->buatWhere($condition);

            $sql = "UPDATE $tabel SET " . implode(", ", $set) . $kondisi;

            $query = $this->db->prepare($sql);
            $query->execute(array_merge($nilai, $nilaiWhere));

            return 1;

        } catch (PDOException $e) {

            return 0;

        }
    }

    // Menjalankan query SQL
    public function sql($sql)
    {
        $query = $this->db->prepare($sql);
        $query->execute();

        return $query->fetchAll();
    }

}

?>
