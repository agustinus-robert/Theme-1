<?php
$company = $GLOBALS['company_data'];

$contact_address = $company['address'];
$contact_phone = $company['phone'];
$contact_email = $company['email'];

$contact_subjects = [
    'Informasi Pelatihan',
    'Sertifikasi Kompetensi',
    'Konsultasi K3',
    'Kerja Sama Perusahaan',
    'Lainnya',
];
?>

<section class="contact-hero position-relative text-white">
    <div class="container custom-container position-relative py-5" style="z-index: 1;">
        <div class="row align-items-center py-lg-5">
            <div class="col-lg-8 py-3">
                <span class="badge rounded-pill bg-info bg-opacity-25 text-white px-3 py-2 mb-3">
                    HUBUNGI KAMI
                </span>

                <h1 class="fw-bold display-5 mb-3">
                    Mari Bangun Kompetensi dan Keselamatan Kerja Bersama
                </h1>

                <p class="text-white-50 fs-6 mb-0" style="max-width: 650px; line-height: 1.8;">
                    Punya pertanyaan mengenai pelatihan, sertifikasi kompetensi,
                    atau konsultasi K3? Tim Fresh Consultant siap membantu
                    menemukan solusi yang tepat untuk kebutuhan Anda.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="contact-section py-5 mb-5">
    <div class="container custom-container px-3 px-md-4 px-xl-5">
        <div class="row g-4 g-xl-5">

            <div class="col-lg-5">
                <div class="mb-4">
                    <span class="text-primary fw-semibold small text-uppercase">Informasi Kontak</span>
                    <h2 class="fw-bold mt-2 mb-3">Kami Siap Membantu Anda</h2>
                    <p class="text-secondary mb-0" style="line-height: 1.8;">
                        Silakan hubungi kami melalui informasi kontak berikut
                        atau kirimkan pertanyaan melalui formulir di samping.
                    </p>
                </div>

                <div class="contact-card bg-white p-4 mb-3">
                    <div class="d-flex gap-3">
                        <div class="contact-icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-2">Alamat Kantor</h6>
                            <p class="text-secondary small mb-0" style="line-height: 1.8;">
                                <?php echo esc_html($contact_address); ?>
                            </p>
                        </div>
                    </div>
                </div>

                <?php if ($contact_phone) : ?>
                    <div class="contact-card bg-white p-4 mb-3">
                        <div class="d-flex gap-3">
                            <div class="contact-icon">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-2">Telepon</h6>
                                <a class="contact-link small"
                                    href="<?php echo esc_attr('tel:' . $contact_phone); ?>">
                                    <?php echo esc_html($contact_phone); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($contact_email) : ?>
                    <div class="contact-card bg-white p-4 mb-3">
                        <div class="d-flex gap-3">
                            <div class="contact-icon">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div>
                                <h6 class="fw-bold mb-2">Email</h6>
                                <a class="contact-link small"
                                    href="<?php echo esc_attr('mailto:' . $contact_email); ?>">
                                    <?php echo esc_html($contact_email); ?>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="rounded-4 p-4 mt-4 text-white"
                    style="background: linear-gradient(120deg, #0c3157, #087eaa);">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <i class="fa-solid fa-headset fs-2"></i>
                        <h5 class="fw-bold mb-0">Butuh Konsultasi?</h5>
                    </div>
                    <p class="small text-white-50 mb-0" style="line-height: 1.8;">
                        Diskusikan kebutuhan pelatihan dan pengembangan kompetensi
                        tenaga kerja bersama tim Fresh Consultant.
                    </p>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="contact-card bg-white p-4 p-md-5">
                    <div class="mb-4">
                        <span class="text-primary fw-semibold small text-uppercase">Kirim Pesan</span>
                        <h2 class="fw-bold mt-2 mb-2">Ada yang Bisa Kami Bantu?</h2>
                        <p class="text-secondary small mb-0">
                            Lengkapi formulir berikut dan sampaikan kebutuhan Anda kepada kami.
                        </p>
                    </div>

                    <form id="contactForm" method="POST">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="contact-label mb-2">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control"
                                    placeholder="Masukkan nama lengkap" required>
                            </div>

                            <div class="col-md-6">
                                <label class="contact-label mb-2">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control"
                                    placeholder="nama@email.com" required>
                            </div>

                            <div class="col-md-6">
                                <label class="contact-label mb-2">Nomor Telepon <span class="text-danger">*</span></label>
                                <input type="tel" name="phone" class="form-control"
                                    placeholder="Masukkan nomor telepon" required>
                            </div>

                            <div class="col-md-6">
                                <label class="contact-label mb-2">Nama Perusahaan</label>
                                <input type="text" name="company" class="form-control"
                                    placeholder="Nama perusahaan Anda">
                            </div>

                            <div class="col-12">
                                <label class="contact-label mb-2">Subjek Pertanyaan <span class="text-danger">*</span></label>
                                <select name="subject" class="form-select" required>
                                    <option value="" selected disabled>Pilih subjek pertanyaan</option>
                                    <?php foreach ($contact_subjects as $subject) : ?>
                                        <option value="<?php echo esc_attr($subject); ?>">
                                            <?php echo esc_html($subject); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="col-12">
                                <label class="contact-label mb-2">Pesan Anda <span class="text-danger">*</span></label>
                                <textarea name="message" class="form-control"
                                    placeholder="Tuliskan pertanyaan atau kebutuhan Anda di sini..."
                                    required></textarea>
                            </div>

                            <div class="col-12 pt-2">
                                <button type="submit" class="btn btn-primary contact-submit rounded-pill px-4 py-3 fw-semibold">
                                    Kirim Pesan
                                    <i class="fa-solid fa-arrow-right ms-2"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>
