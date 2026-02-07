<?php 
include 'header.php'; 
include 'koneksi.php'; 

$status_pesan = ''; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    
    $nama = $koneksi->real_escape_string($_POST['nama'] ?? '');
    $email = $koneksi->real_escape_string($_POST['email'] ?? '');
    $telepon = $koneksi->real_escape_string($_POST['telepon'] ?? ''); 
    $subjek = $koneksi->real_escape_string($_POST['subjek'] ?? '');
    $pesan = $koneksi->real_escape_string($_POST['pesan'] ?? '');

    
    if (!empty($nama) && !empty($email) && !empty($subjek) && !empty($pesan)) {
        
        
        $query_insert = "INSERT INTO pesan_kontak (nama, email, telepon, subjek, pesan) 
                         VALUES ('$nama', '$email', '$telepon', '$subjek', '$pesan')";

        if ($koneksi->query($query_insert) === TRUE) {
            $status_pesan = 'success';
        } else {
            $status_pesan = 'error';
           
        }
    } else {
        $status_pesan = 'warning';
    }
}
?>

<div class="container py-5">
    <h1 class="fw-bold text-center display-4 mb-3">Hubungi <span class="text-success">Kami</span></h1>
    <p class="lead text-muted text-center mb-5">
        Ada pertanyaan atau ingin bergabung? Tim kami siap membantu 24/7.
    </p>

    <div class="row g-5">
        
        <div class="col-md-4">
            <div class="info-card p-4 mb-4 rounded-4 shadow-sm">
                <p class="mb-1"><strong class="text-success"><i class="bi bi-telephone-fill me-2"></i> Telepon</strong></p>
                <h5 class="mb-0 fw-bold">+62 882-8908-2184</h5>
                <small class="text-muted">Senin-Sabtu, 07:00 - 20:00</small>
            </div>
            
            <div class="info-card p-4 mb-4 rounded-4 shadow-sm">
                <p class="mb-1"><strong class="text-success"><i class="bi bi-envelope-fill me-2"></i> Email</strong></p>
                <h5 class="mb-0 fw-bold">livora.system@gmail.com</h5>
                <small class="text-muted">Dibalas maks. 24 jam</small>
            </div>
            
            <div class="info-card p-4 mb-4 rounded-4 shadow-sm">
                <p class="mb-1"><strong class="text-success"><i class="bi bi-geo-alt-fill me-2"></i> Alamat</strong></p>
                <h5 class="mb-0 fw-bold">Jl. Lingkungan Hijau No. 11, Jakarta</h5>
                <small class="text-muted">Kami tidak menerima penukaran sampah langsung di kantor ini.</small>
            </div>

            <div class="info-card p-4 rounded-4 shadow-sm">
                <p class="mb-1"><strong class="text-success"><i class="bi bi-clock-fill me-2"></i> Jam Operasional</strong></p>
                <h5 class="mb-0 fw-bold">08:00 - 21:00 WIB</h5>
                <small class="text-muted">Untuk layanan penukaran sampah</small>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="p-4 bg-white rounded-4 shadow-sm contact-form-box">
                
                <?php if ($status_pesan == 'success'): ?>
                    <div class="alert alert-success mt-3 rounded-3 d-flex align-items-center"><i class="bi bi-check-circle-fill me-2"></i> Pesan Anda berhasil terkirim dan tersimpan. Kami akan segera menghubungi Anda.</div>
                <?php elseif ($status_pesan == 'error'): ?>
                    <div class="alert alert-danger mt-3 rounded-3 d-flex align-items-center"><i class="bi bi-exclamation-triangle-fill me-2"></i> Terjadi kesalahan saat menyimpan pesan ke database.</div>
                <?php elseif ($status_pesan == 'warning'): ?>
                    <div class="alert alert-warning mt-3 rounded-3 d-flex align-items-center"><i class="bi bi-exclamation-octagon-fill me-2"></i> Mohon lengkapi semua kolom wajib (Nama, Email, Subjek, Pesan).</div>
                <?php endif; ?>

                <form action="kontak.php" method="POST">
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="nama" class="form-label fw-semibold">Nama Lengkap</label>
                            <input type="text" class="form-control rounded-3" id="nama" name="nama" placeholder="Nama Anda" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control rounded-3" id="email" name="email" placeholder="nama@contoh.com" required>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="telepon" class="form-label fw-semibold">Nomor Telepon</label>
                            <div class="input-group">
                                <span class="input-group-text rounded-start-3">+62</span>
                                <input type="tel" class="form-control rounded-end-3" id="telepon" name="telepon" placeholder="Nomor Telepon">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="subjek" class="form-label fw-semibold">Subjek</label>
                            <input type="text" class="form-control rounded-3" id="subjek" name="subjek" placeholder="Judul pesan" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="pesan" class="form-label fw-semibold">Pesan</label>
                        <textarea class="form-control rounded-3" id="pesan" name="pesan" rows="5" placeholder="Tulis pesan..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-success btn-lg rounded-pill px-4">
                        <i class="bi bi-send-fill me-2"></i> Kirim Pesan
                    </button>
                    
                </form>
            </div>
        </div>
    </div>
</div>

<?php 

include 'footer.php'; 
?>