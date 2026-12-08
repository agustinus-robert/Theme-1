
<?php
$theme_uri = get_template_directory_uri();
$json_path = get_template_directory() . '/assets/data/dummy-pelatihan.json';

$current_url = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$slug = substr($current_url, strlen('registration/'));

$trainings = [];

if (file_exists($json_path)) {
    $decoded_data = json_decode(file_get_contents($json_path), true);

    if (is_array($decoded_data)) {
        $trainings = $decoded_data;
    }
}

$training = null;

foreach ($trainings as $item) {
    if (($item['slug'] ?? '') === $slug) {
        $training = $item;
        break;
    }
}

if (!$training) :
?>

<div class="container py-5">
    <div class="alert alert-warning">
        Data pelatihan tidak ditemukan.
    </div>
</div>

<?php else : ?>

<div class="container-fluid px-3 px-md-4 px-xl-5 py-5 mb-5">

    <div class="row align-items-stretch g-0 bg-white rounded-4 shadow-sm overflow-hidden">

        <div class="col-lg-5 d-none d-lg-block">
            <div class="position-relative h-100">

                <img
                    src="<?php echo esc_url($theme_uri . '/assets/images/card.jpg'); ?>"
                    alt="Pendaftaran Pelatihan"
                    class="w-100 h-100 object-fit-cover position-absolute top-0 start-0"
                    style="min-height: 750px;"
                >

                <div class="position-absolute top-0 start-0 w-100 h-100 bg-dark opacity-50"></div>

                <div class="position-relative text-white p-5 d-flex flex-column justify-content-between h-100">

                    <div>
                        <span class="badge bg-primary rounded-pill px-3 py-2 mb-4">
                            Pendaftaran Pelatihan
                        </span>

                        <h1 class="display-5 fw-bold mb-4">
                            Tingkatkan Kompetensi dan Keselamatan Kerja Anda
                        </h1>

                        <p class="fs-5 text-white-50">
                            Ikuti program pelatihan dan sertifikasi bersama
                            instruktur profesional untuk meningkatkan
                            kemampuan serta kompetensi kerja Anda.
                        </p>
                    </div>

                    <div>
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <i class="fa-solid fa-certificate fa-2x"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Sertifikasi Kompetensi</h6>
                                <small class="text-white-50">Pengakuan kompetensi tenaga kerja</small>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3 mb-3">
                            <i class="fa-solid fa-user-tie fa-2x"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Instruktur Profesional</h6>
                                <small class="text-white-50">Pembelajaran bersama tenaga ahli</small>
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-3">
                            <i class="fa-solid fa-shield-halved fa-2x"></i>
                            <div>
                                <h6 class="fw-bold mb-1">Standar Keselamatan</h6>
                                <small class="text-white-50">Meningkatkan kesadaran keselamatan kerja</small>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-lg-7">

            <div class="p-4 p-md-5">
                <div class="bg-primary-subtle rounded-3 p-3 mb-4">
                    <small class="text-secondary d-block mb-1">
                        Pelatihan yang dipilih
                    </small>

                    <h6 class="fw-bold text-primary-emphasis mb-0">
                        <?php echo esc_html($training['title']); ?>
                    </h6>
                </div>

                <div class="mb-5">

                    <div class="d-flex justify-content-between mb-3">

                        <div class="text-center step-indicator active" data-step-indicator="1">
                            <div class="step-circle mx-auto mb-2">1</div>
                            <small class="fw-semibold">Data Peserta</small>
                        </div>

                        <div class="text-center step-indicator" data-step-indicator="2">
                            <div class="step-circle mx-auto mb-2">2</div>
                            <small class="fw-semibold">Data Perusahaan</small>
                        </div>

                        <div class="text-center step-indicator" data-step-indicator="3">
                            <div class="step-circle mx-auto mb-2">3</div>
                            <small class="fw-semibold">Konfirmasi</small>
                        </div>

                    </div>

                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success" id="registrationProgress" role="progressbar" style="width: 33.33%;" aria-valuenow="33" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>

                    <div class="d-flex justify-content-between mt-2">
                        <small class="text-secondary" id="stepText">Langkah 1 dari 3</small>
                        <small class="text-primary fw-semibold" id="stepPercentage">33%</small>
                    </div>

                </div>

                <form id="registrationForm">

                    <input type="hidden" name="training_slug" value="<?php echo esc_attr($training['slug']); ?>">
                    <input type="hidden" name="training_name" value="<?php echo esc_attr($training['title']); ?>">

                    <div class="registration-step" data-step="1">

                        <h5 class="fw-bold mb-1">Data Peserta</h5>
                        <p class="text-secondary small mb-4">Masukkan informasi pribadi peserta pelatihan.</p>

                        <div class="row g-3">

                            <div class="col-12">
                                <label class="form-label fw-semibold">Nama Lengkap</label>
                                <input type="text" name="name" class="form-control form-control-lg" placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">NIK</label>
                                <input type="text" name="nik" class="form-control" placeholder="Masukkan NIK" maxlength="16" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jenis Kelamin</label>
                                <select name="gender" class="form-select" required>
                                    <option value="">Pilih jenis kelamin</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="nama@email.com" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nomor Telepon</label>
                                <input type="tel" name="phone" class="form-control" placeholder="08xxxxxxxxxx" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Alamat Lengkap</label>
                                <textarea name="address" class="form-control" rows="3" placeholder="Masukkan alamat lengkap" required></textarea>
                            </div>

                        </div>

                    </div>

                    <div class="registration-step d-none" data-step="2">

                        <h5 class="fw-bold mb-1">Data Perusahaan</h5>
                        <p class="text-secondary small mb-4">Lengkapi informasi perusahaan dan kebutuhan pelatihan.</p>

                        <div class="row g-3">

                            <div class="col-12">
                                <label class="form-label fw-semibold">Nama Perusahaan</label>
                                <input type="text" name="company" class="form-control form-control-lg" placeholder="Masukkan nama perusahaan" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jabatan</label>
                                <input type="text" name="position" class="form-control" placeholder="Contoh: Staff" required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jumlah Peserta</label>
                                <input type="number" name="total_participants" class="form-control" min="1" placeholder="Jumlah peserta" required>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Alamat Perusahaan</label>
                                <textarea name="company_address" class="form-control" rows="3" placeholder="Masukkan alamat perusahaan" required></textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Pilihan Metode Pelatihan</label>
                                <select name="training_method" class="form-select" required>
                                    <option value="">Pilih metode</option>
                                    <option value="Offline">Offline</option>
                                    <option value="Online">Online</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Rencana Tanggal Pelatihan</label>
                                <input type="date" name="training_date" class="form-control" required>
                            </div>

                        </div>

                    </div>

                    <div class="registration-step d-none" data-step="3">

                        <h5 class="fw-bold mb-1">Konfirmasi Pendaftaran</h5>
                        <p class="text-secondary small mb-4">Periksa kembali informasi yang sudah Anda masukkan.</p>

                        <div class="alert alert-info border-0 rounded-3">
                            <i class="fa-solid fa-circle-info me-2"></i>
                            Pastikan data peserta dan perusahaan sudah benar sebelum mengirimkan pendaftaran.
                        </div>

                        <div class="bg-body-tertiary rounded-3 p-4 mb-4">

                            <h6 class="fw-bold mb-3">Ringkasan Pendaftaran</h6>

                            <div class="mb-3">
                                <small class="text-secondary d-block">Pelatihan</small>
                                <span class="fw-semibold"><?php echo esc_html($training['title']); ?></span>
                            </div>

                            <div class="mb-3">
                                <small class="text-secondary d-block">Nama Peserta</small>
                                <span class="fw-semibold" id="summaryName">-</span>
                            </div>

                            <div class="mb-3">
                                <small class="text-secondary d-block">Email</small>
                                <span class="fw-semibold" id="summaryEmail">-</span>
                            </div>

                            <div class="mb-3">
                                <small class="text-secondary d-block">Perusahaan</small>
                                <span class="fw-semibold" id="summaryCompany">-</span>
                            </div>

                            <div class="mb-3">
                                <small class="text-secondary d-block">Jumlah Peserta</small>
                                <span class="fw-semibold" id="summaryParticipants">-</span>
                            </div>

                            <div class="mb-3">
                                <small class="text-secondary d-block">Metode Pelatihan</small>
                                <span class="fw-semibold" id="summaryMethod">-</span>
                            </div>

                            <div>
                                <small class="text-secondary d-block">Tanggal Pelatihan</small>
                                <span class="fw-semibold" id="summaryDate">-</span>
                            </div>

                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" type="checkbox" value="1" id="agreement" required>
                            <label class="form-check-label text-secondary" for="agreement">
                                Saya menyatakan bahwa seluruh data yang diberikan sudah benar dan dapat dipertanggungjawabkan.
                            </label>
                        </div>

                    </div>

                    <div class="d-flex justify-content-between align-items-center gap-3 mt-5">

                        <button type="button" class="btn btn-light border px-4 py-2" id="prevButton" disabled>
                            <i class="fa-solid fa-arrow-left me-2"></i>
                            Kembali
                        </button>

                        <button type="button" class="btn btn-primary px-4 py-2" id="nextButton">
                            Selanjutnya
                            <i class="fa-solid fa-arrow-right ms-2"></i>
                        </button>

                        <button type="submit" class="btn btn-success px-4 py-2 d-none" id="submitButton">
                            Kirim Pendaftaran
                            <i class="fa-solid fa-paper-plane ms-2"></i>
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<?php endif; ?>
