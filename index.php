<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// DATABASE CONNECTION
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_nama = 'db_pelekat_kenderaan';

// SUMBER DATA
$sumber = $_GET['sumber'] ?? 'session';

// INITIAL DATA
$data = array(
    'nama' => '',
    'no_kp' => '',
    'no_pendaftaran' => '',
    'kelas' => '',
    'email' => '',
    'no_telefon' => '',
    'jenis_kenderaan' => '',
    'no_pendaftaran_kenderaan' => '',
    'model_kenderaan' => '',
    'warna_kenderaan' => '',
    'sebab_permohonan' => ''
);

$ralat = array();
$editId = 0;

// SESSION
if (isset($_SESSION['ralat'])) {

    $ralat = $_SESSION['ralat'];
    $data = $_SESSION['lama'];

    unset($_SESSION['ralat']);
    unset($_SESSION['lama']);

    if (isset($_SESSION['edit_id'])) {
        $editId = $_SESSION['edit_id'];
        unset($_SESSION['edit_id']);
    }

} elseif ($sumber == 'session') {

    if (isset($_SESSION['permohonan_pelekat'])) {
        $data = $_SESSION['permohonan_pelekat'];
    }

// COOKIES
} elseif ($sumber == 'cookies') {

    if (isset($_COOKIE['permohonan_pelekat'])) {

        $c = json_decode($_COOKIE['permohonan_pelekat'], true);

        if (is_array($c)) {
            $data = $c;
        }
    }

// MYSQL
} elseif ($sumber == 'mysql') {

    $db = @mysqli_connect(
        $db_host,
        $db_user,
        $db_pass,
        $db_nama
    );

    if ($db) {

        mysqli_set_charset($db, 'utf8mb4');

        $hasil = mysqli_query(
            $db,
            "SELECT * FROM permohonan_pelekat ORDER BY id DESC LIMIT 1"
        );

        if ($hasil) {

            $baris = mysqli_fetch_assoc($hasil);

            if ($baris) {
                $data = $baris;
                $editId = (int)$baris['id'];
            }
        }

        mysqli_close($db);
    }
}

// HTML ESCAPING
function h($teks) {
    return htmlspecialchars($teks ?? '', ENT_QUOTES, 'UTF-8');
}

// VALIDATION STYLE
function salah($nama) {
    global $ralat;

    return isset($ralat[$nama]) ? ' is-invalid' : '';
}

// ERROR MESSAGE
function mesej($nama) {
    global $ralat;

    if (isset($ralat[$nama])) {
        echo '<div class="invalid-feedback d-block">'
            . h($ralat[$nama]) .
            '</div>';
    }
}

// ACTIVE BUTTON
function aktif($a, $b) {
    return $a == $b ? 'btn-primary' : 'btn-outline-primary';
}

// LOAD INTERFACE
require 'borang.view.php';

?>