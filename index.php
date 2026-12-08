
<?php
session_start();

// Sambungan database untuk butang MySQL
$host = "localhost";
$user = "root";
$password = "";
$database = "db_pelekat_kenderaan";

$view = $_GET['view'] ?? '';
$data = [];

// Paparkan data daripada Session
if ($view == "session") {
    $data = $_SESSION['permohonan_pelekat'] ?? [];
}

// Paparkan data daripada Cookies
elseif ($view == "cookies") {
    if (isset($_COOKIE['permohonan_pelekat'])) {
        $data = json_decode($_COOKIE['permohonan_pelekat'], true) ?? [];
    }
}

// Paparkan data daripada MySQL
elseif ($view == "mysql") {
    $conn = new mysqli($host, $user, $password, $database);

    if (!$conn->connect_error) {
        $sql = "SELECT * FROM permohonan_pelekat WHERE id = 1";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            $data = $result->fetch_assoc();
        }

        $conn->close();
    }
}

// Data lama dan mesej ralat daripada proses.php
if (isset($_SESSION['old_input'])) {
    $data = $_SESSION['old_input'];
}

$errors = $_SESSION['errors'] ?? [];

unset($_SESSION['old_input']);
unset($_SESSION['errors']);

// Fungsi untuk memaparkan nilai dengan selamat
function value($field, $data) {
    return htmlspecialchars($data[$field] ?? '', ENT_QUOTES, 'UTF-8');
}

// Fungsi untuk memaparkan mesej ralat
function errorMessage($field, $errors) {
    if (isset($errors[$field])) {
        echo '<div class="text-danger">' .
             htmlspecialchars($errors[$field], ENT_QUOTES, 'UTF-8') .
             '</div>';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Permohonan Pelekat Kenderaan</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <!-- Tiga Butang di Bahagian Atas -->
    <div class="text-end mb-4">
        <a href="index.php?view=session" class="btn btn-primary">Session</a>
        <a href="index.php?view=cookies" class="btn btn-success">Cookies</a>
        <a href="index.php?view=mysql" class="btn btn-dark">MySQL</a>
    </div>

    <!-- Tajuk Borang -->
    <h2 class="text-center mb-4">BORANG PERMOHONAN PELEKAT KENDERAAN</h2>

    <form action="proses.php" method="POST">

        <!-- Maklumat Pemohon -->
        <h5 class="mb-3">Maklumat Pemohon</h5>

        <div class="mb-3">
            <label class="form-label">
                Nama Penuh <span class="text-danger">*</span>
            </label>
            <input type="text" name="nama" class="form-control"
                   value="<?php echo value('nama', $data); ?>">
            <?php errorMessage('nama', $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Nombor Kad Pengenalan <span class="text-danger">*</span>
            </label>
            <input type="text" name="no_kp" class="form-control"
                   value="<?php echo value('no_kp', $data); ?>"
                   placeholder="Contoh: 000000000000">
            <?php errorMessage('no_kp', $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Nombor Pendaftaran Pelajar <span class="text-danger">*</span>
            </label>
            <input type="text" name="no_pendaftaran" class="form-control"
                   value="<?php echo value('no_pendaftaran', $data); ?>">
            <?php errorMessage('no_pendaftaran', $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Kelas <span class="text-danger">*</span>
            </label>
            <input type="text" name="kelas" class="form-control"
                   value="<?php echo value('kelas', $data); ?>">
            <?php errorMessage('kelas', $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Alamat Emel <span class="text-danger">*</span>
            </label>
            <input type="text" name="email" class="form-control"
                   value="<?php echo value('email', $data); ?>"
                   placeholder="Contoh: nama@email.com">
            <?php errorMessage('email', $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Nombor Telefon <span class="text-danger">*</span>
            </label>
            <input type="text" name="no_telefon" class="form-control"
                   value="<?php echo value('no_telefon', $data); ?>">
            <?php errorMessage('no_telefon', $errors); ?>
        </div>

        <!-- Maklumat Kenderaan -->
        <h5 class="mb-3 mt-4">Maklumat Kenderaan</h5>

        <div class="mb-3">
            <label class="form-label">
                Jenis Kenderaan <span class="text-danger">*</span>
            </label>
            <select name="jenis_kenderaan" class="form-select">
                <option value="">-- Pilih Jenis Kenderaan --</option>
                <option value="Motosikal"
                    <?php if (value('jenis_kenderaan', $data) == 'Motosikal') echo 'selected'; ?>>
                    Motosikal
                </option>
                <option value="Kereta"
                    <?php if (value('jenis_kenderaan', $data) == 'Kereta') echo 'selected'; ?>>
                    Kereta
                </option>
            </select>
            <?php errorMessage('jenis_kenderaan', $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Nombor Pendaftaran Kenderaan <span class="text-danger">*</span>
            </label>
            <input type="text" name="no_pendaftaran_kenderaan" class="form-control"
                   value="<?php echo value('no_pendaftaran_kenderaan', $data); ?>"
                   placeholder="Contoh: ABC1234">
            <?php errorMessage('no_pendaftaran_kenderaan', $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Model Kenderaan <span class="text-danger">*</span>
            </label>
            <input type="text" name="model_kenderaan" class="form-control"
                   value="<?php echo value('model_kenderaan', $data); ?>">
            <?php errorMessage('model_kenderaan', $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Warna Kenderaan <span class="text-danger">*</span>
            </label>
            <input type="text" name="warna_kenderaan" class="form-control"
                   value="<?php echo value('warna_kenderaan', $data); ?>">
            <?php errorMessage('warna_kenderaan', $errors); ?>
        </div>

        <div class="mb-3">
            <label class="form-label">
                Sebab Permohonan <span class="text-danger">*</span>
            </label>
            <textarea name="sebab_permohonan" class="form-control"
                      rows="3"><?php echo value('sebab_permohonan', $data); ?></textarea>
            <?php errorMessage('sebab_permohonan', $errors); ?>
        </div>

        <!-- Butang Submit -->
        <div class="text-center mt-4 mb-4">
            <button type="submit" class="btn btn-primary">Submit</button>
        </div>

    </form>
</div>

</body>
</html>
