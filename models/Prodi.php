<?php
require_once "config/Database.php";
class Prodi {
    private $koneksi;
    public function __construct() {
        $db = new Database();
        $this->koneksi = $db->koneksi();
    }
    public function tampil() { return $this->koneksi->query("SELECT * FROM prodi"); }
    public function simpan($prodi,$kode,$status,$jenjang,$kaprodi,$fakultas){
        $sql="INSERT INTO prodi (prodi,kode_prodi,status,jenjang,kaprodi,fakultas)
        VALUES ('$prodi','$kode','$status','$jenjang','$kaprodi','$fakultas')";
        return $this->koneksi->query($sql);
    }
    public function getById($id){ return $this->koneksi->query("SELECT * FROM prodi WHERE id=$id"); }
    public function update($id,$prodi,$kode,$status,$jenjang,$kaprodi,$fakultas){
        $sql="UPDATE prodi SET prodi='$prodi', kode_prodi='$kode', status='$status',
        jenjang='$jenjang', kaprodi='$kaprodi', fakultas='$fakultas' WHERE id=$id";
        return $this->koneksi->query($sql);
    }
    public function hapus($id){ return $this->koneksi->query("DELETE FROM prodi WHERE id=$id"); }
}
?>