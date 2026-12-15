<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

// DATABASE CONNECTION
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_nama = 'db_pelekat_kenderaan';

// COOKIE DURATION - 1 MINUTE
$tempoh_cookie = 60;

// CHECK REQUEST METHOD
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header('Location: index.php');
    exit;
}

// GET FORM DATA
$data = array(
    'nama' => trim($_POST['nama'] ?? ''),
    'no_kp' => trim($_POST['no_kp'] ?? ''),
    'no_pendaftaran' => trim($_POST['no_pendaftaran'] ?? ''),
    'kelas' => trim($_POST['kelas'] ?? ''),
    'email' => trim($_POST['email'] ?? ''),
    'no_telefon' => trim($_POST['no_telefon'] ?? ''),
    'jenis_kenderaan' => trim($_POST['jenis_kenderaan'] ?? ''),
    'no_pendaftaran_kenderaan' => trim($_POST['no_pendaftaran_kenderaan'] ?? ''),
    'model_kenderaan' => trim($_POST['model_kenderaan'] ?? ''),
    'warna_kenderaan' => trim($_POST['warna_kenderaan'] ?? ''),
    'sebab_permohonan' => trim($_POST['sebab_permohonan'] ?? '')
);

$id = (int)($_POST['id'] ?? 0);

// VALIDATION
$ralat = array();

if ($data['nama'] == '') {
    $ralat['nama'] = 'Sila isi nama penuh.';
}

if ($data['no_kp'] == '') {
    $ralat['no_kp'] = 'Sila isi nombor kad pengenalan.';
} elseif (!ctype_digit($data['no_kp'])) {
    $ralat['no_kp'] = 'Nombor kad pengenalan mestilah angka semata-mata.';
} elseif (strlen($data['no_kp']) != 12) {
    $ralat['no_kp'] = 'Nombor kad pengenalan mestilah 12 digit.';
}

if ($data['no_pendaftaran'] == '') {
    $ralat['no_pendaftaran'] = 'Sila isi nombor pendaftaran pelajar.';
}

if ($data['kelas'] == '') {
    $ralat['kelas'] = 'Sila isi kelas.';
}

if ($data['email'] == '') {
    $ralat['email'] = 'Sila isi e-mel.';
} elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $ralat['email'] = 'E-mel anda tidak lengkap.';
}

if ($data['no_telefon'] == '') {
    $ralat['no_telefon'] = 'Sila isi nombor telefon.';
} elseif (!ctype_digit($data['no_telefon'])) {
    $ralat['no_telefon'] = 'Nombor telefon mestilah angka semata-mata.';
}

if (!in_array($data['jenis_kenderaan'], ['Motosikal', 'Kereta'], true)) {
    $ralat['jenis_kenderaan'] = 'Sila pilih jenis kenderaan.';
}

if ($data['no_pendaftaran_kenderaan'] == '') {
    $ralat['no_pendaftaran_kenderaan'] = 'Sila isi nombor pendaftaran kenderaan.';
}

if ($data['model_kenderaan'] == '') {
    $ralat['model_kenderaan'] = 'Sila isi model kenderaan.';
}

if ($data['warna_kenderaan'] == '') {
    $ralat['warna_kenderaan'] = 'Sila isi warna kenderaan.';
}

if ($data['sebab_permohonan'] == '') {
    $ralat['sebab_permohonan'] = 'Sila isi sebab permohonan.';
}

// IF VALIDATION ERROR
if (count($ralat) > 0) {

    $_SESSION['ralat'] = $ralat;
    $_SESSION['lama'] = $data;

    if ($id > 0) {
        $_SESSION['edit_id'] = $id;
    }

    header('Location: index.php');
    exit;
}

// CONNECT DATABASE
$conn = new mysqli(
    $db_host,
    $db_user,
    $db_pass,
    $db_nama
);

if ($conn->connect_error) {
    die('Tidak dapat menyambung MySQL: ' . $conn->connect_error);
}

$conn->set_charset('utf8mb4');

// INSERT OR UPDATE
// CHECK EXISTING RECORD
$result = $conn->query("SELECT id FROM permohonan_pelekat LIMIT 1");

if (!$result) {
    die("SQL Error: " . $conn->error);
}

$existing = $result->fetch_assoc();

// IF RECORD EXISTS, UPDATE
if ($existing) {

    $id = (int)$existing['id'];

    $sql = "UPDATE permohonan_pelekat SET
        nama = ?,
        no_kp = ?,
        no_pendaftaran = ?,
        kelas = ?,
        email = ?,
        no_telefon = ?,
        jenis_kenderaan = ?,
        no_pendaftaran_kenderaan = ?,
        model_kenderaan = ?,
        warna_kenderaan = ?,
        sebab_permohonan = ?
        WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssssssssi",
        $data['nama'],
        $data['no_kp'],
        $data['no_pendaftaran'],
        $data['kelas'],
        $data['email'],
        $data['no_telefon'],
        $data['jenis_kenderaan'],
        $data['no_pendaftaran_kenderaan'],
        $data['model_kenderaan'],
        $data['warna_kenderaan'],
        $data['sebab_permohonan'],
        $id
    );

// IF NO RECORD, INSERT
} else {

    $sql = "INSERT INTO permohonan_pelekat
    (
        nama,
        no_kp,
        no_pendaftaran,
        kelas,
        email,
        no_telefon,
        jenis_kenderaan,
        no_pendaftaran_kenderaan,
        model_kenderaan,
        warna_kenderaan,
        sebab_permohonan
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssssssssss",
        $data['nama'],
        $data['no_kp'],
        $data['no_pendaftaran'],
        $data['kelas'],
        $data['email'],
        $data['no_telefon'],
        $data['jenis_kenderaan'],
        $data['no_pendaftaran_kenderaan'],
        $data['model_kenderaan'],
        $data['warna_kenderaan'],
        $data['sebab_permohonan']
    );
}

// EXECUTE QUERY
if ($stmt->execute()) {

    // SAVE SESSION
    $_SESSION['permohonan_pelekat'] = $data;

    // SAVE COOKIES
    setcookie(
        'permohonan_pelekat',
        json_encode($data),
        time() + $tempoh_cookie,
        '/'
    );

    unset($_SESSION['ralat']);
    unset($_SESSION['lama']);
    unset($_SESSION['edit_id']);

    $stmt->close();
    $conn->close();

    // REDIRECT
    header('Location: index.php?sumber=session');
    exit;

} else {

    die('Gagal menyimpan data: ' . $stmt->error);
}

$stmt->close();
$conn->close();

?>