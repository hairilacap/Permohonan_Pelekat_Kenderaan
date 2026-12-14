<?php

session_start();

// CHECK REQUEST METHOD
if ($_SERVER['REQUEST_METHOD'] != 'POST') {

    header("Location: index.php");
    exit();

}

// DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "db_pelekat_kenderaan");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}


// GET FORM DATA
$nama = trim($_POST['nama'] ?? '');
$no_kp = trim($_POST['no_kp'] ?? '');
$no_pendaftaran = trim($_POST['no_pendaftaran'] ?? '');
$kelas = trim($_POST['kelas'] ?? '');
$email = trim($_POST['email'] ?? '');
$no_telefon = trim($_POST['no_telefon'] ?? '');
$jenis_kenderaan = trim($_POST['jenis_kenderaan'] ?? '');
$no_pendaftaran_kenderaan = trim($_POST['no_pendaftaran_kenderaan'] ?? '');
$model_kenderaan = trim($_POST['model_kenderaan'] ?? '');
$warna_kenderaan = trim($_POST['warna_kenderaan'] ?? '');
$sebab_permohonan = trim($_POST['sebab_permohonan'] ?? '');

$id = (int)($_POST['id'] ?? 0);


// STORE FORM DATA
$data = [

    'nama' => $nama,
    'no_kp' => $no_kp,
    'no_pendaftaran' => $no_pendaftaran,
    'kelas' => $kelas,
    'email' => $email,
    'no_telefon' => $no_telefon,
    'jenis_kenderaan' => $jenis_kenderaan,
    'no_pendaftaran_kenderaan' => $no_pendaftaran_kenderaan,
    'model_kenderaan' => $model_kenderaan,
    'warna_kenderaan' => $warna_kenderaan,
    'sebab_permohonan' => $sebab_permohonan

];

$_SESSION['old_input'] = $data;


// VALIDATION
$errors = [];

if ($nama == '') {
    $errors['nama'] = "Please enter your full name.";
}

if ($no_kp == '') {

    $errors['no_kp'] = "Please enter your IC number.";

} elseif (!ctype_digit($no_kp)) {

    $errors['no_kp'] = "IC number must contain digits only.";

} elseif (strlen($no_kp) != 12) {

    $errors['no_kp'] = "IC number must be exactly 12 digits.";

}

if ($no_pendaftaran == '') {
    $errors['no_pendaftaran'] = "Please enter your student registration number.";
}

if ($kelas == '') {
    $errors['kelas'] = "Please enter your class.";
}

if ($email == '') {

    $errors['email'] = "Please enter your email.";

} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    $errors['email'] = "Please enter a valid email address.";

}

if ($no_telefon == '') {

    $errors['no_telefon'] = "Please enter your phone number.";

} elseif (!ctype_digit($no_telefon)) {

    $errors['no_telefon'] = "Phone number must contain digits only.";

}

if (!in_array($jenis_kenderaan, ['Motosikal', 'Kereta'], true)) {
    $errors['jenis_kenderaan'] = "Please select your vehicle type.";
}

if ($no_pendaftaran_kenderaan == '') {
    $errors['no_pendaftaran_kenderaan'] = "Please enter vehicle registration number.";
}

if ($model_kenderaan == '') {
    $errors['model_kenderaan'] = "Please enter vehicle model.";
}

if ($warna_kenderaan == '') {
    $errors['warna_kenderaan'] = "Please enter vehicle colour.";
}

if ($sebab_permohonan == '') {
    $errors['sebab_permohonan'] = "Please enter application reason.";
}


// IF VALIDATION FAILS
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;

    if ($id > 0) {
        $_SESSION['edit_id'] = $id;
    }

    $conn->close();

    header("Location: index.php");
    exit();

}


// INSERT OR UPDATE
if ($id > 0) {

    // UPDATE EXISTING RECORD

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

    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param(
        "sssssssssssi",
        $nama,
        $no_kp,
        $no_pendaftaran,
        $kelas,
        $email,
        $no_telefon,
        $jenis_kenderaan,
        $no_pendaftaran_kenderaan,
        $model_kenderaan,
        $warna_kenderaan,
        $sebab_permohonan,
        $id
    );

} else {

    // INSERT NEW RECORD

    $sql = "INSERT INTO permohonan_pelekat

            (nama, no_kp, no_pendaftaran, kelas, email,
             no_telefon, jenis_kenderaan, no_pendaftaran_kenderaan,
             model_kenderaan, warna_kenderaan, sebab_permohonan)

            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

    $stmt->bind_param(
        "sssssssssss",
        $nama,
        $no_kp,
        $no_pendaftaran,
        $kelas,
        $email,
        $no_telefon,
        $jenis_kenderaan,
        $no_pendaftaran_kenderaan,
        $model_kenderaan,
        $warna_kenderaan,
        $sebab_permohonan
    );

}


// EXECUTE QUERY
if ($stmt->execute()) {

    // SAVE SESSION
    $_SESSION['permohonan_pelekat'] = $data;


    // SET COOKIES EXPIRY (5 MINUTES)
    $expiry = time() + 300;


    // SAVE COOKIES DATA
    setcookie(
        "permohonan_pelekat",
        json_encode($data),
        $expiry,
        "/",
        "",
        false,
        true
    );


    // SAVE COOKIES EXPIRY INFORMATION (24 HOURS)
    setcookie(
        "permohonan_pelekat_expiry",
        $expiry,
        time() + 86400,
        "/",
        "",
        false,
        true
    );


    // CLEAR TEMPORARY DATA
    unset($_SESSION['old_input']);
    unset($_SESSION['errors']);
    unset($_SESSION['edit_id']);


    $stmt->close();
    $conn->close();


    // REDIRECT TO MYSQL LIST
    header("Location: index.php?view=mysql");
    exit();

} else {

    echo "Error: " . $stmt->error;

}

$stmt->close();
$conn->close();

?>