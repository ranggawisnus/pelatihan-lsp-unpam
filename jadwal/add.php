<div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Tambah Jadwal</h1>
                    <p class="mb-4">DataTables is a third party plugin that is used to generate the demo table below.
                        For more information about DataTables, please visit the <a target="_blank"
                            href="https://datatables.net">official DataTables documentation</a>.</p>

                    <!-- DataTales Example -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Form Jadwal</h6>
                        </div>
                        
                        <div class="card-body">
                       
                            <div class="table-responsive">
                            <form method="POST" id="formJadwal">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Dosen</label>
                                    <select class="form-control" name="kd_dosen" required>
                                        <option value="">Pilih Dosen</option>
                                        <?php
                                        include "../db.php";
                                        $db=new db;
                                        $dosen=$db->get_allDosen();
                                        while ($result=$dosen->fetch_array()) {
                                            echo "<option value='".$result['kd_dosen']."'>".$result['nama']."</option>";
                                        }
                                        ?>
                                    </select>
                                   
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Mata Kuliah</label>
                                    <select class="form-control" name="kd_matkul" required>
                                        <option value="">Pilih Mata Kuliah</option>
                                        <?php
                                        $matkul=$db->get_allMatkul();
                                        while ($result=$matkul->fetch_array()) {
                                            echo "<option value='".$result['kd_matkul']."'>".$result['nama']."</option>";
                                        }
                                        ?>
                                    </select>
                                   
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Waktu</label>
                                    <input type="text" class="form-control" name="waktu" placeholder="Contoh: 19.00-20.00 WIB" required>
                                   
                                </div>
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Ruang</label>
                                    <input type="text" class="form-control" name="ruang" placeholder="Contoh: V.601" required>
                                   
                                </div>
                               
                                <button type="submit" class="btn btn-primary" id="simpanJadwal">Simpan</button>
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
    

   
