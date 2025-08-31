<?php

class db{
    private $koneksi;
    function __construct()
    {
        $this->koneksi= $koneksi=new mysqli("127.0.0.1","root","","db_latihan");
        
    }
    function get_user($username,$password){
        $data=$this->koneksi->query("select * from tbl_user where username='$username' and password='$password'");
        return $data;
    }
    // mahasiswa
    function get_allMhs(){
        $data=$this->koneksi->query("select * from tbl_mahasiswa");
        return $data;
    }

    function add_mhs($nim,$nama,$alamat,$jurusan){
        $this->koneksi->query("insert into tbl_mahasiswa(nim,nama,alamat,jurusan) values('$nim','$nama','$alamat','$jurusan')");
        return true;

    }

    function update_mhs($nim,$nama,$alamat,$jurusan){
            $this->koneksi->query("UPDATE tbl_mahasiswa SET nama = '$nama', alamat = '$alamat', jurusan = '$jurusan' WHERE nim='$nim'");
            return true;
    }

    function get_MhdByNim($nim){
        $data=$this->koneksi->query("select * from tbl_mahasiswa where nim='$nim'");
        return $data;
    }

    function del_mhs($nim){
        $this->koneksi->query("delete from tbl_mahasiswa where nim='$nim'");
        return true;

    }

    // dosen
    function get_allDosen(){
        $data=$this->koneksi->query("select * from tbl_dosen");
        return $data;
    }

    function add_dosen($kd_dosen,$nama,$alamat){
        $this->koneksi->query("insert into tbl_dosen(kd_dosen,nama,alamat) values('$kd_dosen','$nama','$alamat')");
        return true;

    }

    function update_dosen($kd_dosen,$nama,$alamat){
            $this->koneksi->query("UPDATE tbl_dosen SET nama = '$nama', alamat = '$alamat' WHERE kd_dosen='$kd_dosen'");
            return true;
    }

    function get_DosenByKd($kd_dosen){
        $data=$this->koneksi->query("select * from tbl_dosen where kd_dosen='$kd_dosen'");
        return $data;
    }

    function del_dosen($kd_dosen){
        $this->koneksi->query("delete from tbl_dosen where kd_dosen='$kd_dosen'");
        return true;

    }

    // matkul
    function get_allMatkul(){
        $data=$this->koneksi->query("select * from tbl_matkul");
        return $data;
    }

    // semester
    function get_allSemester(){
        $data=$this->koneksi->query("select * from tbl_semester");
        return $data;
    }

    // jadwal
    function get_allJadwal(){
        $data=$this->koneksi->query("SELECT j.id, j.kd_dosen, j.kd_matkul, j.waktu, j.ruang, 
                                   d.nama as nama_dosen, m.nama as nama_matkul 
                                   FROM tbl_jadwal j 
                                   JOIN tbl_dosen d ON j.kd_dosen = d.kd_dosen 
                                   JOIN tbl_matkul m ON j.kd_matkul = m.kd_matkul");
        return $data;        
    }

    function add_jadwal($kd_dosen,$kd_matkul,$waktu,$ruang){
        $this->koneksi->query("insert into tbl_jadwal(kd_dosen,kd_matkul,waktu,ruang) values('$kd_dosen','$kd_matkul','$waktu','$ruang')");
        return true;

    }

    function update_jadwal($id,$kd_dosen,$kd_matkul,$waktu,$ruang){
            $this->koneksi->query("UPDATE tbl_jadwal SET kd_dosen = '$kd_dosen', kd_matkul = '$kd_matkul', waktu = '$waktu', ruang = '$ruang' WHERE id='$id'");
            return true;
    }

    function get_JadwalById($id){
        $data=$this->koneksi->query("select * from tbl_jadwal where id='$id'");
        return $data;
    }

    function del_jadwal($id){
        $this->koneksi->query("delete from tbl_jadwal where id='$id'");
        return true;

    }

    // krs
    function get_allKrs(){
        $data=$this->koneksi->query("SELECT k.id, k.nim, k.id_jadwal, k.kd_semester,
                                   m.nama as nama_mahasiswa,
                                   CONCAT(d.nama, ' - ', mk.nama, ' (', j.waktu, ' - ', j.ruang, ')') as jadwal_info,
                                   s.semester
                                   FROM tbl_krs k 
                                   JOIN tbl_mahasiswa m ON k.nim = m.nim 
                                   JOIN tbl_jadwal j ON k.id_jadwal = j.id 
                                   JOIN tbl_dosen d ON j.kd_dosen = d.kd_dosen 
                                   JOIN tbl_matkul mk ON j.kd_matkul = mk.kd_matkul 
                                   JOIN tbl_semester s ON k.kd_semester = s.kd_semester");
        return $data;
    }

    function add_krs($nim,$id_jadwal,$kd_semester){
        $this->koneksi->query("insert into tbl_krs(nim,id_jadwal,kd_semester) values('$nim','$id_jadwal','$kd_semester')");
        return true;

    }

    function update_krs($id,$nim,$id_jadwal,$kd_semester){
            $this->koneksi->query("UPDATE tbl_krs SET nim = '$nim', id_jadwal = '$id_jadwal', kd_semester = '$kd_semester' WHERE id='$id'");
            return true;
    }

    function get_KrsById($id){
        $data=$this->koneksi->query("select * from tbl_krs where id='$id'");
        return $data;
    }

    function del_krs($id){
        $this->koneksi->query("delete from tbl_krs where id='$id'");
        return true;

    }



} 

?>


