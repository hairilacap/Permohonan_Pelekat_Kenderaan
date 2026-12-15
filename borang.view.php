<!DOCTYPE html>
<html lang="ms">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Borang Permohonan Pelekat Kenderaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<div class="container py-4">

    <!-- SESSION, COOKIES AND MYSQL BUTTONS -->
    <div class="d-flex justify-content-end gap-2 mb-3">

        <a href="index.php?sumber=session"
           class="btn <?php echo aktif($sumber, 'session'); ?>">
            Session
        </a>

        <a href="index.php?sumber=cookies"
           class="btn <?php echo aktif($sumber, 'cookies'); ?>">
            Cookies
        </a>

        <a href="index.php?sumber=mysql"
           class="btn <?php echo aktif($sumber, 'mysql'); ?>">
            MySQL
        </a>

    </div>

    <!-- FORM TITLE -->
    <h3 class="mb-4 text-center">
        Borang Permohonan Pelekat Kenderaan
    </h3>

    <form action="proses.php" method="post" novalidate>

        <input type="hidden" name="id" value="<?php echo h($editId); ?>">

        <!-- STUDENT INFORMATION -->

        <div class="mb-3">

            <label for="nama" class="form-label">
                Nama Penuh <span class="text-danger">*</span>
            </label>

            <input type="text"
                   class="form-control<?php echo salah('nama'); ?>"
                   id="nama"
                   name="nama"
                   value="<?php echo h($data['nama']); ?>">

            <?php mesej('nama'); ?>

        </div>

        <div class="mb-3">

            <label for="no_kp" class="form-label">
                Nombor Kad Pengenalan <span class="text-danger">*</span>
            </label>

            <input type="text"
                   class="form-control<?php echo salah('no_kp'); ?>"
                   id="no_kp"
                   name="no_kp"
                   value="<?php echo h($data['no_kp']); ?>">

            <?php mesej('no_kp'); ?>

        </div>

        <div class="mb-3">

            <label for="no_pendaftaran" class="form-label">
                Nombor Pendaftaran Pelajar <span class="text-danger">*</span>
            </label>

            <input type="text"
                   class="form-control<?php echo salah('no_pendaftaran'); ?>"
                   id="no_pendaftaran"
                   name="no_pendaftaran"
                   value="<?php echo h($data['no_pendaftaran']); ?>">

            <?php mesej('no_pendaftaran'); ?>

        </div>

        <div class="mb-3">

            <label for="kelas" class="form-label">
                Kelas <span class="text-danger">*</span>
            </label>

            <input type="text"
                   class="form-control<?php echo salah('kelas'); ?>"
                   id="kelas"
                   name="kelas"
                   value="<?php echo h($data['kelas']); ?>">

            <?php mesej('kelas'); ?>

        </div>

        <div class="mb-3">

            <label for="email" class="form-label">
                E-mel <span class="text-danger">*</span>
            </label>

            <input type="text"
                   class="form-control<?php echo salah('email'); ?>"
                   id="email"
                   name="email"
                   value="<?php echo h($data['email']); ?>">

            <?php mesej('email'); ?>

        </div>

        <div class="mb-3">

            <label for="no_telefon" class="form-label">
                Nombor Telefon <span class="text-danger">*</span>
            </label>

            <input type="text"
                   class="form-control<?php echo salah('no_telefon'); ?>"
                   id="no_telefon"
                   name="no_telefon"
                   value="<?php echo h($data['no_telefon']); ?>">

            <?php mesej('no_telefon'); ?>

        </div>

        <hr>

        <!-- VEHICLE INFORMATION -->

        <div class="mb-3">

            <label for="jenis_kenderaan" class="form-label">
                Jenis Kenderaan <span class="text-danger">*</span>
            </label>

            <select class="form-select<?php echo salah('jenis_kenderaan'); ?>"
                    id="jenis_kenderaan"
                    name="jenis_kenderaan">

                <option value="">-- Pilih Jenis Kenderaan --</option>

                <option value="Motosikal"
                    <?php echo ($data['jenis_kenderaan'] == 'Motosikal') ? 'selected' : ''; ?>>
                    Motosikal
                </option>

                <option value="Kereta"
                    <?php echo ($data['jenis_kenderaan'] == 'Kereta') ? 'selected' : ''; ?>>
                    Kereta
                </option>

            </select>

            <?php mesej('jenis_kenderaan'); ?>

        </div>

        <div class="mb-3">

            <label for="no_pendaftaran_kenderaan" class="form-label">
                Nombor Pendaftaran Kenderaan <span class="text-danger">*</span>
            </label>

            <input type="text"
                   class="form-control<?php echo salah('no_pendaftaran_kenderaan'); ?>"
                   id="no_pendaftaran_kenderaan"
                   name="no_pendaftaran_kenderaan"
                   value="<?php echo h($data['no_pendaftaran_kenderaan']); ?>">

            <?php mesej('no_pendaftaran_kenderaan'); ?>

        </div>

        <div class="mb-3">

            <label for="model_kenderaan" class="form-label">
                Model Kenderaan <span class="text-danger">*</span>
            </label>

            <input type="text"
                   class="form-control<?php echo salah('model_kenderaan'); ?>"
                   id="model_kenderaan"
                   name="model_kenderaan"
                   value="<?php echo h($data['model_kenderaan']); ?>">

            <?php mesej('model_kenderaan'); ?>

        </div>

        <div class="mb-3">

            <label for="warna_kenderaan" class="form-label">
                Warna Kenderaan <span class="text-danger">*</span>
            </label>

            <input type="text"
                   class="form-control<?php echo salah('warna_kenderaan'); ?>"
                   id="warna_kenderaan"
                   name="warna_kenderaan"
                   value="<?php echo h($data['warna_kenderaan']); ?>">

            <?php mesej('warna_kenderaan'); ?>

        </div>

        <div class="mb-3">

            <label for="sebab_permohonan" class="form-label">
                Sebab Permohonan <span class="text-danger">*</span>
            </label>

            <textarea class="form-control<?php echo salah('sebab_permohonan'); ?>"
                      id="sebab_permohonan"
                      name="sebab_permohonan"
                      rows="3"><?php echo h($data['sebab_permohonan']); ?></textarea>

            <?php mesej('sebab_permohonan'); ?>

        </div>

        <button type="submit" class="btn btn-success">
            Submit
        </button>

    </form>

</div>

</body>
</html>