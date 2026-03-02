<?php
class Transaksi {

    private $conn;
    private $table = "transaksi";

    public $id;
    public $tanggal;
    public $keterangan;
    public $tipe;
    public $nominal;

    public function __construct($db){
        $this->conn = $db;
    }

    // READ
    public function read(){
        $query = "SELECT * FROM $this->table ORDER BY tanggal DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // CREATE
    public function create(){
        $query = "INSERT INTO $this->table
        (tanggal,keterangan,tipe,nominal)
        VALUES (?,?,?,?)";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            $this->tanggal,
            $this->keterangan,
            $this->tipe,
            $this->nominal
        ]);
    }

    // UPDATE
    public function update(){
        $query = "UPDATE $this->table
        SET tanggal=?, keterangan=?, tipe=?, nominal=?
        WHERE id=?";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            $this->tanggal,
            $this->keterangan,
            $this->tipe,
            $this->nominal,
            $this->id
        ]);
    }

    // DELETE
    public function delete(){
        $query = "DELETE FROM $this->table WHERE id=?";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute([$this->id]);
    }
}
?>