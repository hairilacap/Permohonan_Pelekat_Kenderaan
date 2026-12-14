<?php

session_start();

if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "db_pelekat_kenderaan");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// AMBIL DATA
$fields = [
    'nama',
    'no_kp',
    'no_pendaftaran',
    'kelas',
    'email',
    'no_telefon',
    'jenis_kenderaan',
    'no_pendaftaran_kenderaan',
    'model_kenderaan',
    'warna_kenderaan',
    'sebab_permohonan'
];

$data = [];

foreach ($fields as $field) {
    $data[$field] = trim($_POST[$field] ?? '');
}

$id = (int)($_POST['id'] ?? 0);


// VALIDASI
$errors = [];

if ($data['nama'] == '') {
    $errors['nama'] = "Please enter your full name.";
}

if ($data['no_kp'] == '') {
    $errors['no_kp'] = "Please enter your IC number.";
} elseif (!ctype_digit($data['no_kp'])) {
    $errors['no_kp'] = "IC number must contain digits only.";
} elseif (strlen($data['no_kp']) != 12) {
    $errors['no_kp'] = "IC number must be exactly 12 digits.";
}

if ($data['no_pendaftaran'] == '') {
    $errors['no_pendaftaran'] = "Please enter your student registration number.";
}

if ($data['kelas'] == '') {
    $errors['kelas'] = "Please enter your class.";
}

if ($data['email'] == '') {
    $errors['email'] = "Please enter your email.";
} elseif (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = "Please enter a valid email address.";
}

if ($data['no_telefon'] == '') {
    $errors['no_telefon'] = "Please enter your phone number.";
} elseif (!ctype_digit($data['no_telefon'])) {
    $errors['no_telefon'] = "Phone number must contain digits only.";
}

if (!in_array($data['jenis_kenderaan'], ['Motosikal', 'Kereta'], true)) {
    $errors['jenis_kenderaan'] = "Please select your vehicle type.";
}

if ($data['no_pendaftaran_kenderaan'] == '') {
    $errors['no_pendaftaran_kenderaan'] = "Please enter vehicle registration number.";
}

if ($data['model_kenderaan'] == '') {
    $errors['model_kenderaan'] = "Please enter vehicle model.";
}

if ($data['warna_kenderaan'] == '') {
    $errors['warna_kenderaan'] = "Please enter vehicle colour.";
}

if ($data['sebab_permohonan'] == '') {
    $errors['sebab_permohonan'] = "Please enter application reason.";
}


// JIKA ADA ERROR
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;
    $_SESSION['old_input'] = $data;

    if ($id > 0) {
        $_SESSION['edit_id'] = $id;
    }

    $conn->close();

    header("Location: " . ($id > 0 ? "index.php?edit=$id" : "index.php"));
    exit();
}


// UPDATE ATAU INSERT
if ($id > 0) {

    // UPDATE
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

} else {

    // INSERT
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

    if (!$stmt) {
        die("SQL Error: " . $conn->error);
    }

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


// JALANKAN QUERY
if ($stmt->execute()) {

    // SESSION
    $_SESSION['permohonan_pelekat'] = $data;

    // COOKIES - 5 MINIT
    $expiry = time() + 60;

    setcookie(
        "permohonan_pelekat",
        json_encode($data),
        $expiry,
        "/",
        "",
        false,
        true
    );

    // COOKIE EXPIRY INFORMATION - 24 JAM
    setcookie(
        "permohonan_pelekat_expiry",
        $expiry,
        time() + 86400,
        "/",
        "",
        false,
        true
    );

    unset($_SESSION['errors']);
    unset($_SESSION['old_input']);
    unset($_SESSION['edit_id']);

    $stmt->close();
    $conn->close();

    header("Location: index.php?view=mysql");
    exit();

} else {

    echo "Error: " . $stmt->error;

}

$stmt->close();
$conn->close();

?>