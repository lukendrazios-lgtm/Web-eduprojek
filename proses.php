<?php
// =========================================================================
// CONTROLLER BACKEND UTAMA (proses.php)
// Memproses Logika Login, CRUD Tabel, Upload Berkas, dan Canvas TTD
// =========================================================================
session_start();
header('Content-Type: application/json');
include 'koneksi.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';

// Folder penyimpanan file lampiran fisik di server hosting
$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) {
    // Membuat folder secara otomatis apabila belum ada di server
    mkdir($uploadDir, 0777, true);
}

switch ($action) {
    // ---------------- AUTHENTICATION SYSTEM ----------------
    case 'login':
        $username = isset($_POST['username']) ? trim($_POST['username']) : '';
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';

        // Autentikasi statis untuk penguji praktikum web
        if ($username === 'admin' && $password === 'admin123') {
            $_SESSION['logged_in'] = true;
            $_SESSION['username'] = $username;
            echo json_encode(['status' => 'success', 'message' => 'Login berhasil! Selamat datang penguji.']);
        } else {
            http_response_code(401);
            echo json_encode(['status' => 'error', 'message' => 'Username atau Password salah!']);
        }
        break;

    case 'logout':
        session_destroy();
        echo json_encode(['status' => 'success', 'message' => 'Berhasil keluar dari sistem.']);
        break;

    case 'check_session':
        if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
            echo json_encode(['status' => 'authenticated', 'username' => $_SESSION['username']]);
        } else {
            echo json_encode(['status' => 'unauthenticated']);
        }
        break;

    // ---------------- CRUD: BACA DATA (READ) ----------------
    case 'read':
        if (!isset($_SESSION['logged_in'])) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Sesi habis. Silakan login kembali.']);
            exit();
        }

        // Query mengambil data dari tabel proyek baru dosen
        $query = "SELECT * FROM `proyek_zios_2440511002` ORDER BY id DESC";
        $result = mysqli_query($conn, $query);
        $data = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $proyek_id = $row['id'];
            $row['project_cost'] = floatval($row['project_cost']);

            // Mengambil lampiran file dari tabel lampiran baru dosen
            $lampQuery = "SELECT id, file_name, file_path, file_type, file_size FROM `lampiran_zios_2440511002` WHERE proyek_id = $proyek_id";
            $lampResult = mysqli_query($conn, $lampQuery);
            $files = [];

            while ($lamp = mysqli_fetch_assoc($lampResult)) {
                $files[] = $lamp;
            }
            $row['files'] = $files;
            $data[] = $row;
        }

        echo json_encode(['status' => 'success', 'data' => $data]);
        break;

    // ---------------- CRUD: TAMBAH & EDIT (CREATE / UPDATE) ----------------
    case 'create_update':
        if (!isset($_SESSION['logged_in'])) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Akses ditolak.']);
            exit();
        }

        $id = isset($_POST['id']) ? trim($_POST['id']) : '';
        $studentName = mysqli_real_escape_string($conn, $_POST['studentName']);
        $studentNim = mysqli_real_escape_string($conn, $_POST['studentNim']);
        $projectName = mysqli_real_escape_string($conn, $_POST['projectName']);
        $projectCategory = mysqli_real_escape_string($conn, $_POST['projectCategory']);
        $projectCost = floatval($_POST['projectCost']);
        $projectDate = $_POST['projectDate'];

        if (empty($id)) {
            // INSERT baru ke tabel proyek_zios_2440511002
            $sql = "INSERT INTO `proyek_zios_2440511002` (student_name, student_nim, project_name, project_category, project_cost, project_date) 
                    VALUES ('$studentName', '$studentNim', '$projectName', '$projectCategory', $projectCost, '$projectDate')";
            
            if (mysqli_query($conn, $sql)) {
                $proyek_id = mysqli_insert_id($conn);
                processFileUploads($conn, $proyek_id, $uploadDir);
                echo json_encode(['status' => 'success', 'message' => 'Proyek baru berhasil disimpan ke database dosen!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan proyek: ' . mysqli_error($conn)]);
            }
        } else {
            // UPDATE data di tabel proyek_zios_2440511002
            $proyek_id = intval($id);
            $sql = "UPDATE `proyek_zios_2440511002` SET 
                        student_name='$studentName', 
                        student_nim='$studentNim', 
                        project_name='$projectName', 
                        project_category='$projectCategory', 
                        project_cost=$projectCost, 
                        project_date='$projectDate' 
                    WHERE id=$proyek_id";
            
            if (mysqli_query($conn, $sql)) {
                processFileUploads($conn, $proyek_id, $uploadDir);
                echo json_encode(['status' => 'success', 'message' => 'Portofolio proyek berhasil diperbarui!']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui proyek: ' . mysqli_error($conn)]);
            }
        }
        break;

    // ---------------- CRUD: HAPUS DATA (DELETE) ----------------
    case 'delete':
        if (!isset($_SESSION['logged_in'])) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Akses ditolak.']);
            exit();
        }

        $id = intval($_GET['id']);

        // Hapus file fisik dari direktori server terlebih dahulu
        $lampQuery = "SELECT file_path FROM `lampiran_zios_2440511002` WHERE proyek_id = $id";
        $lampResult = mysqli_query($conn, $lampQuery);
        while ($lamp = mysqli_fetch_assoc($lampResult)) {
            if (file_exists($lamp['file_path'])) {
                unlink($lamp['file_path']); // Menghapus berkas fisik di server hosting
            }
        }

        // Hapus data dari tabel database dosen
        $sql = "DELETE FROM `proyek_zios_2440511002` WHERE id = $id";
        if (mysqli_query($conn, $sql)) {
            echo json_encode(['status' => 'success', 'message' => 'Data proyek berhasil dibersihkan!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menghapus proyek: ' . mysqli_error($conn)]);
        }
        break;

    // ---------------- CANVAS: SAVE DIGITAL SIGNATURE ----------------
    case 'save_signature':
        if (!isset($_SESSION['logged_in'])) {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Akses ditolak.']);
            exit();
        }

        $id = intval($_POST['id']);
        $signature = mysqli_real_escape_string($conn, $_POST['signature']); // Data Base64 dari canvas

        // Simpan gambar tanda tangan digital ke tabel proyek_zios_2440511002
        $sql = "UPDATE `proyek_zios_2440511002` SET signature='$signature' WHERE id=$id";
        if (mysqli_query($conn, $sql)) {
            echo json_encode(['status' => 'success', 'message' => 'Tanda tangan digital berhasil diverifikasi!']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan tanda tangan: ' . mysqli_error($conn)]);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(['status' => 'error', 'message' => 'Aksi pengolahan tidak dikenal.']);
        break;
}

// Fungsi bantu untuk memproses unggah banyak file sekaligus secara fisik ke server
function processFileUploads($conn, $proyek_id, $uploadDir) {
    if (isset($_FILES['attachments'])) {
        $files = $_FILES['attachments'];
        $fileCount = count($files['name']);

        for ($i = 0; $i < $fileCount; $i++) {
            if ($files['error'][$i] === UPLOAD_ERR_OK) {
                $originalName = mysqli_real_escape_string($conn, $files['name'][$i]);
                $fileType = $files['type'][$i];
                $fileSize = $files['size'][$i];
                
                // Mengenkripsi nama berkas agar unik dan aman dari konflik penamaan
                $fileExt = pathinfo($originalName, PATHINFO_EXTENSION);
                $uniqueName = uniqid('file_', true) . '.' . $fileExt;
                $targetPath = $uploadDir . $uniqueName;

                if (move_uploaded_file($files['tmp_name'][$i], $targetPath)) {
                    // Simpan record data lampiran ke tabel lampiran_zios_2440511002
                    $sql = "INSERT INTO `lampiran_zios_2440511002` (proyek_id, file_name, file_path, file_type, file_size) 
                            VALUES ($proyek_id, '$originalName', '$targetPath', '$fileType', $fileSize)";
                    mysqli_query($conn, $sql);
                }
            }
        }
    }
}
?>