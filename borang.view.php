<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Permohonan Pelekat Kenderaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

</head>

<body>

<div class="container mt-5 mb-5">

    <!-- 3 BUTTONS -->

    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="index.php?view=session"
           class="btn btn-primary">
            Session
        </a>

        <a href="index.php?view=cookies"
           class="btn btn-success">
            Cookies
        </a>

        <a href="index.php?view=mysql"
           class="btn btn-warning">
            MySQL
        </a>

    </div>


    <!-- COOKIES STATUS -->

    <?php if ($view == 'cookies'): ?>

        <div class="alert alert-info">

            <h5>Maklumat Cookies</h5>

            <p>
                Status:
                <strong><?= htmlspecialchars($cookieStatus) ?></strong>
            </p>

            <p>
                Tarikh dan Masa Tamat:
                <strong><?= htmlspecialchars($cookieExpiry) ?></strong>
            </p>

        </div>

    <?php endif; ?>


    <!-- MYSQL TABLE -->

    <?php if ($view == 'mysql' && !$editMode): ?>

        <h2 class="text-center mb-4">
            SENARAI PEMOHON PELEKAT KENDERAAN
        </h2>

        <table class="table table-bordered table-striped">

            <thead class="table-dark">

                <tr>
                    <th>Bil.</th>
                    <th>Nama Pemohon</th>
                    <th>No. Pendaftaran</th>
                    <th>Kelas</th>
                    <th>No. Telefon</th>
                    <th>Tindakan</th>
                </tr>

            </thead>

            <tbody>

                <?php if (!empty($applicants)): ?>

                    <?php $bil = 1; ?>

                    <?php foreach ($applicants as $applicant): ?>

                        <tr>

                            <td><?= $bil++ ?></td>

                            <td>
                                <?= htmlspecialchars($applicant['nama']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($applicant['no_pendaftaran']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($applicant['kelas']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($applicant['no_telefon']) ?>
                            </td>

                            <td>

                                <a href="index.php?edit=<?= (int)$applicant['id'] ?>"
                                   class="btn btn-primary btn-sm">
                                    Edit
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td colspan="6" class="text-center">
                            Tiada rekod pemohon.
                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    <?php endif; ?>


    <!-- APPLICATION FORM -->

    <?php if ($view != 'mysql' || $editMode): ?>

        <h2 class="text-center mb-4">
            BORANG PERMOHONAN PELEKAT KENDERAAN
        </h2>

        <form action="proses.php" method="POST">

            <input type="hidden"
                   name="id"
                   value="<?= (int)$editId ?>">

            <!-- NAMA -->

            <div class="mb-3">

                <label class="form-label">
                    Nama Penuh <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="nama"
                       class="form-control"
                       value="<?= value('nama', $data) ?>">

                <?= errorMessage('nama', $errors) ?>

            </div>


            <!-- NO KP -->

            <div class="mb-3">

                <label class="form-label">
                    Nombor Kad Pengenalan <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="no_kp"
                       class="form-control"
                       value="<?= value('no_kp', $data) ?>">

                <?= errorMessage('no_kp', $errors) ?>

            </div>


            <!-- NO PENDAFTARAN -->

            <div class="mb-3">

                <label class="form-label">
                    Nombor Pendaftaran Pelajar <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="no_pendaftaran"
                       class="form-control"
                       value="<?= value('no_pendaftaran', $data) ?>">

                <?= errorMessage('no_pendaftaran', $errors) ?>

            </div>


            <!-- KELAS -->

            <div class="mb-3">

                <label class="form-label">
                    Kelas <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="kelas"
                       class="form-control"
                       value="<?= value('kelas', $data) ?>">

                <?= errorMessage('kelas', $errors) ?>

            </div>


            <!-- EMAIL -->

            <div class="mb-3">

                <label class="form-label">
                    Emel <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="email"
                       class="form-control"
                       value="<?= value('email', $data) ?>">

                <?= errorMessage('email', $errors) ?>

            </div>


            <!-- TELEFON -->

            <div class="mb-3">

                <label class="form-label">
                    Nombor Telefon <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="no_telefon"
                       class="form-control"
                       value="<?= value('no_telefon', $data) ?>">

                <?= errorMessage('no_telefon', $errors) ?>

            </div>


            <!-- JENIS KENDERAAN -->

            <div class="mb-3">

                <label class="form-label">
                    Jenis Kenderaan <span class="text-danger">*</span>
                </label>

                <select name="jenis_kenderaan" class="form-select">

                    <option value="">-- Sila Pilih --</option>

                    <option value="Motosikal"
                        <?= value('jenis_kenderaan', $data) == 'Motosikal' ? 'selected' : '' ?>>
                        Motosikal
                    </option>

                    <option value="Kereta"
                        <?= value('jenis_kenderaan', $data) == 'Kereta' ? 'selected' : '' ?>>
                        Kereta
                    </option>

                </select>

                <?= errorMessage('jenis_kenderaan', $errors) ?>

            </div>


            <!-- NO PENDAFTARAN KENDERAAN -->

            <div class="mb-3">

                <label class="form-label">
                    Nombor Pendaftaran Kenderaan <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="no_pendaftaran_kenderaan"
                       class="form-control"
                       value="<?= value('no_pendaftaran_kenderaan', $data) ?>">

                <?= errorMessage('no_pendaftaran_kenderaan', $errors) ?>

            </div>


            <!-- MODEL -->

            <div class="mb-3">

                <label class="form-label">
                    Model Kenderaan <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="model_kenderaan"
                       class="form-control"
                       value="<?= value('model_kenderaan', $data) ?>">

                <?= errorMessage('model_kenderaan', $errors) ?>

            </div>


            <!-- WARNA -->

            <div class="mb-3">

                <label class="form-label">
                    Warna Kenderaan <span class="text-danger">*</span>
                </label>

                <input type="text"
                       name="warna_kenderaan"
                       class="form-control"
                       value="<?= value('warna_kenderaan', $data) ?>">

                <?= errorMessage('warna_kenderaan', $errors) ?>

            </div>


            <!-- SEBAB -->

            <div class="mb-3">

                <label class="form-label">
                    Sebab Permohonan <span class="text-danger">*</span>
                </label>

                <textarea name="sebab_permohonan"
                          class="form-control"
                          rows="3"><?= value('sebab_permohonan', $data) ?></textarea>

                <?= errorMessage('sebab_permohonan', $errors) ?>

            </div>


            <!-- SUBMIT / UPDATE -->

            <button type="submit" class="btn btn-primary">

                <?= $editMode ? 'Update' : 'Submit' ?>

            </button>

        </form>

    <?php endif; ?>

</div>

</body>
</html>