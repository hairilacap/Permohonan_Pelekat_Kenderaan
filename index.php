<?php
session_start();

// DATABASE CONNECTION
$conn = new mysqli("localhost", "root", "", "db_pelekat_kenderaan");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// INITIALIZE VARIABLES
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

        $data = json_decode($_COOKIE['permohonan_pelekat'], true) ?? [];

        if ($expiry != '') {

            $cookieExpiry = date("d/m/Y h:i:s A", (int)$expiry);

            if (time() < (int)$expiry) {
                $cookieStatus = "Aktif";
            } else {
                $cookieStatus = "Tamat Tempoh";
            }

        } else {

            $cookieStatus = "Tempoh belum direkodkan";
            $cookieExpiry = "Sila hantar semula borang.";

        }

    } else {

        if ($expiry != '') {

            $cookieExpiry = date("d/m/Y h:i:s A", (int)$expiry);

            if (time() >= (int)$expiry) {
                $cookieStatus = "Tamat Tempoh";
            } else {
                $cookieStatus = "Data Cookies tidak dijumpai";
            }

        } else {

            $cookieStatus = "Tiada data Cookies";
            $cookieExpiry = "Tidak tersedia";

        }
    }
}

// MYSQL - DISPLAY ALL APPLICANTS
elseif ($view == 'mysql') {

    $sql = "SELECT * FROM permohonan_pelekat ORDER BY id DESC";
    $result = $conn->query($sql);

    if ($result) {

        while ($row = $result->fetch_assoc()) {
            $applicants[] = $row;
        }

    }
}

// EDIT EXISTING RECORD
if (isset($_GET['edit'])) {

    $id = (int)$_GET['edit'];

    $stmt = $conn->prepare(
        "SELECT * FROM permohonan_pelekat WHERE id = ?"
    );

    $stmt->bind_param("i", $id);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $data = $result->fetch_assoc();
        $editMode = true;
        $editId = $id;

    }

    $stmt->close();
}

// GET VALIDATION ERRORS
if (isset($_SESSION['errors'])) {

    $errors = $_SESSION['errors'];
    unset($_SESSION['errors']);

}

// GET PREVIOUS INPUT
if (isset($_SESSION['old_input'])) {

    $data = $_SESSION['old_input'];
    unset($_SESSION['old_input']);

}

// KEEP EDIT ID IF VALIDATION FAILS
if (isset($_SESSION['edit_id'])) {

    $editId = (int)$_SESSION['edit_id'];
    $editMode = true;

    unset($_SESSION['edit_id']);

} elseif (!empty($data['id'])) {

    $editId = (int)$data['id'];

}

$conn->close();

// FUNCTION TO DISPLAY INPUT VALUE
function value($field, $data)
{
    return htmlspecialchars(
        $data[$field] ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
}

// FUNCTION TO DISPLAY ERROR MESSAGE
function errorMessage($field, $errors)
{
    if (isset($errors[$field])) {

        return '<div class="text-danger small mt-1">' .
            htmlspecialchars($errors[$field], ENT_QUOTES, 'UTF-8') .
            '</div>';

    }

    return '';
}

// LOAD INTERFACE
require 'borang.view.php';

?>