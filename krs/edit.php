<div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Edit KRS</h1>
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

                            <?php
                            include "../db.php";
                            $id=$_GET['id'];
                            $db=new db;

                            $krs=$db->get_KrsById($id);
                            $result=$krs->fetch_array();
                            ?>
                            <form method="POST" id="formEditKrs">
                                <input type="hidden" name="id" value="<?php echo $result['id']; ?>">
                                
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Mahasiswa</label>
                                    <select class="form-control" name="nim" required>
                                        <option value="">Pilih Mahasiswa</option>
                                        <?php
                                        $mahasiswa=$db->get_allMhs();
                                        while ($mhs_result=$mahasiswa->fetch_array()) {
                                            $selected = ($mhs_result['nim'] == $result['nim']) ? 'selected' : '';
                                            echo "<option value='".$mhs_result['nim']."' ".$selected.">".$mhs_result['nama']." (".$mhs_result['nim'].")</option>";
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
                                        while ($jadwal_result=$jadwal->fetch_array()) {
                                            $selected = ($jadwal_result['id'] == $result['id_jadwal']) ? 'selected' : '';
                                            echo "<option value='".$jadwal_result['id']."' ".$selected.">".$jadwal_result['nama_dosen']." - ".$jadwal_result['nama_matkul']." (".$jadwal_result['waktu']." - ".$jadwal_result['ruang'].")</option>";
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
                                        while ($semester_result=$semester->fetch_array()) {
                                            $selected = ($semester_result['kd_semester'] == $result['kd_semester']) ? 'selected' : '';
                                            echo "<option value='".$semester_result['kd_semester']."' ".$selected.">".$semester_result['semester']."</option>";
                                        }
                                        ?>
                                    </select>
                                   
                                </div>
                               
                                <button type="submit" class="btn btn-primary" >Simpan</button>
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
    

   
