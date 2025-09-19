

<?php
// Load file koneksi.php
include "db_connect.php";
// Load file autoload.php
require 'vendor/autoload.php';
// Include librari PhpSpreadsheet
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
if(isset($_POST['import'])){ // Jika user mengklik tombol Import
  $nama_file_baru = $_POST['namafile'];
    $path = 'tmp/' . $nama_file_baru; // Set tempat menyimpan file tersebut dimana
    $reader = new \PhpOffice\PhpSpreadsheet\Reader\Xlsx();
    $spreadsheet = $reader->load($path); // Load file yang tadi diupload ke folder tmp
    $sheet = $spreadsheet->getActiveSheet()->toArray(null, true, true, true);
  $numrow = 1;
  foreach($sheet as $row){
    // Ambil data pada excel sesuai Kolom
    $employee_id = $row['A']; // Ambil data NIS
    $username = $row['B']; // Ambil data nama
    $email = $row['C']; // Ambil data jenis kelamin
    $jabatan = $row['D']; // Ambil data telepon
    $dept = $row['E']; // Ambil data alamat
    $company_id = $row['F']; // Ambil data alamat
    // Cek jika semua data tidak diisi
    if($employee_id == "" && $username == "" && $email == "" && $jabatan == "" && $dept == "" && $company_id == "")
      continue; // Lewat data pada baris ini (masuk ke looping selanjutnya / baris selanjutnya)
    // Cek $numrow apakah lebih dari 1
    // Artinya karena baris pertama adalah nama-nama kolom
    // Jadi dilewat saja, tidak usah diimport
    if($numrow > 1){
      // Buat query Insert
      $query = "INSERT INTO users(employee_id, username, email, password, jabatan, dept, company_id, avatar, login, date_created) values('$employee_id','$username','$email','','$jabatan','$dept','$company_id','',0,'".date('Y-m-d H:i:s')."')";
      // Eksekusi $query
      mysqli_query($conn, $query);
    }
    $numrow++; // Tambah 1 setiap kali looping
  }
    unlink($path); // Hapus file excel yg telah diupload, ini agar tidak terjadi penumpukan file
}
header('location: index.php'); //