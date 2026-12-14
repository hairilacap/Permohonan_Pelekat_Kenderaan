<?php
session_start();

$conn = new mysqli("localhost", "root", "", "db_pelekat_kenderaan");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$view = $_GET['view'] ?? '';
$data = [];
$errors = [];
$applicants = [];
$editMode = false;
$editId = 0;

$cookieStatus = "Tiada data Cookies";
$cookieExpiry = "Tidak tersedia";

// SESSION
if ($view == 'session') {

    $data = $_SESSION['permohonan_pelekat'] ?? [];

}

// COOKIES
elseif ($view == 'cookies') {

    $expiry = $_COOKIE['permohonan_pelekat_expiry'] ?? '';

    if (isset($_COOKIE['permohonan_pelekat'])) {

        $data = json_decode(
            $_COOKIE['permohonan_pelekat'],
            true
        ) ?? [];

        if ($expiry != '') {

            $cookieExpiry = date(
                "d/m/Y h:i:s A",
                (int)$expiry
            );

            $cookieStatus = time() < (int)$expiry
                ? "Aktif"
                : "Tamat Tempoh";

        } else {

            $cookieStatus = "Tempoh tidak direkodkan";

        }

    } else {

        if ($expiry != '') {

            $cookieExpiry = date(
                "d/m/Y h:i:s A",
                (int)$expiry
            );

            $cookieStatus = time() >= (int)$expiry
                ? "Tamat Tempoh"
                : "Data Cookies tidak dijumpai";

        }
    }
}

// MYSQL - PAPAR SENARAI PEMOHON
elseif ($view == 'mysql') {

    $sql = "SELECT * FROM permohonan_pelekat ORDER BY id DESC";

    $result = $conn->query($sql);

    if ($result) {

        while ($row = $result->fetch_assoc()) {
            $applicants[] = $row;
        }

    }
}

// EDIT REKOD
if (isset($_GET['edit'])) {

    $editId = (int)$_GET['edit'];

    $stmt = $conn->prepare(
        "SELECT * FROM permohonan_pelekat WHERE id = ?"
    );

    $stmt->bind_param("i", $editId);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $data = $result->fetch_assoc();
        $editMode = true;

    }

    $stmt->close();
}

// ERROR VALIDATION
if (isset($_SESSION['errors'])) {

    $errors = $_SESSION['errors'];

    unset($_SESSION['errors']);

}

// INPUT LAMA
if (isset($_SESSION['old_input'])) {

    $data = $_SESSION['old_input'];

    unset($_SESSION['old_input']);

}

// KEKALKAN ID SEMASA EDIT JIKA VALIDASI GAGAL
if (isset($_SESSION['edit_id'])) {

    $editId = (int)$_SESSION['edit_id'];

    $editMode = true;

    unset($_SESSION['edit_id']);

}

$conn->close();

// PAPAR NILAI INPUT
function value($field, $data)
{
    return htmlspecialchars(
        $data[$field] ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}

// PAPAR ERROR
function errorMessage($field, $errors)
{
    if (isset($errors[$field])) {

        return '<div class="text-danger small mt-1">' .
            htmlspecialchars($errors[$field], ENT_QUOTES, 'UTF-8') .
            '</div>';

    }

    return '';
}

// PAPAR INTERFACE
require 'borang.view.php';

?>