<div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Tambah KRS</h1>
                    <p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below.
                        For more information about DataTables, please visit the <a target="_blank"
                            href="https://datatables.net">official DataTables documentation</a>.</p>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Form KRS</h6>
                        </div>
                        
                        <div class="card-body">
                       
                            <div class="table-responsive">
                            <form method="POST" id="formKrs">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Mahasiswa</label>
                                    <select class="form-control" name="nim" required>
                                        <option value="">Pilih Mahasiswa</option>
                                        <?php
                                        include "../db.php";
                                        $db=new db;
                                        $mahasiswa=$db->get_allMhs();
                                        while ($result=$mahasiswa->fetch_array()) {
                                            echo "<option value='".$result['nim']."'>".$result['nama']." (".$result['nim'].")</option>";
                                        }
                                        ?>
                                    </select>
                                   
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Jadwal</label>
                                    <select class="form-control" name="id_jadwal" required>
                                        <option value="">Pilih Jadwal</option>
                                        <?php
                                        $jadwal=$db->get_allJadwal();
                                        while ($result=$jadwal->fetch_array()) {
                                            echo "<option value='".$result['id']."'>".$result['nama_dosen']." - ".$result['nama_matkul']." (".$result['waktu']." - ".$result['ruang'].")</option>";
                                        }
                                        ?>
                                    </select>
                                   
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Semester</label>
                                    <select class="form-control" name="kd_semester" required>
                                        <option value="">Pilih Semester</option>
                                        <?php
                                        $semester=$db->get_allSemester();
                                        while ($result=$semester->fetch_array()) {
                                            echo "<option value='".$result['kd_semester']."'>".$result['semester']."</option>";
                                        }
                                        ?>
                                    </select>
                                   
                                </div>
                               
                                <button type="submit" class="btn btn-primary" id="simpanKrs">Simpan</button>
                                </form>
                                
                            </div>
                        </div>
                    </div>

                </div>

                 <!-- Page level plugins -->
    <script src="asset/vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="asset/vendor/datatables/dataTables.bootstrap4.min.js"></script>

    <!-- Page level custom scripts -->
    <script src="asset/js/demo/datatables-demo.js"></script>
    

   
