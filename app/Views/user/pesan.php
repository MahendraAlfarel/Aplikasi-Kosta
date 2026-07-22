<?= $this->extend('layout/user/pesan') ?>

<?= $this->section('content'); ?>
<div class="form-wrapper-pesan">
    <?= csrf_field(); ?>
    <form class="form-container-pesan" action="transaksi/save" method="POST" enctype="multipart/form-data">
        <h4 class="mb-4" style="text-align: center">FORM PESAN KAMAR KOST</h4>

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="mb-1">Nama</label>
                    <input type="hidden" name="user" id="user" value="<?= $profil['id']; ?>">
                    <input type="text" class="form-control <?= (validation_show_error('nama')) ? 'is-invalid' : '' ?>" name="nama" value="<?= $profil['nama']; ?>" readonly>
                </div>

                <div class="mb-3">
                    <label class="mb-1">Pilih Type Kamar:</label>
                    <select name="kamar" id="kamar" class="form-control <?= (validation_show_error('kamar')) ? 'is-invalid' : '' ?>" onchange="updateHarga(); totalHarga();">
                        <option value="">Pilih Tipe Kamar</option>
                        <?php foreach ($kamar as $k) : ?>
                            <option value="<?= $k['id']; ?>" data-harga="
                                <?= $k['harga']; ?>">Kamar Tipe <?= $k['tipe']; ?> (Tersisa <?= $k['sisa']; ?>)</small>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="mb-1">Durasi Sewa:</label>
                    <select name="durasi" id="durasi" class="form-control <?= (validation_show_error('durasi')) ? 'is-invalid' : '' ?>" onchange="totalHarga(); hitungTglKeluar();">
                        <option value="">Pilih Durasi Sewa</option>
                        <?php for ($i = 1; $i <= 12; $i++): ?>
                            <option value="<?= $i; ?>"><?= $i; ?> Bulan</option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="mb-1">Tanggal Masuk</label>
                    <input type="date" name="tgl_msk" id="tgl_msk" class="form-control <?= (validation_show_error('tgl_msk')) ? 'is-invalid' : '' ?>" onchange="hitungTglKeluar();">
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label class="mb-1">Nomor Handphone</label>
                    <input type="text" class="form-control <?= (validation_show_error('no_hp')) ? 'is-invalid' : '' ?>" name="no_hp" value="<?= $profil['no_hp']; ?>" readonly>
                </div>

                <div class="mb-3">
                    <label class="mb-1">Harga Sewa Bulanan:</label>
                    <input type="text" name="harga" id="harga" class="form-control <?= (validation_show_error('harga')) ? 'is-invalid' : '' ?>" placeholder="Harga Sewa Perbulan" readonly>
                </div>

                <div class="mb-3">
                    <label class="mb-1">Total Harga Sewa:</label>
                    <input type="text" name="total" id="total" class="form-control <?= (validation_show_error('total')) ? 'is-invalid' : '' ?>" placeholder="Total Harga Sewa" readonly>
                </div>

                <div class="mb-3">
                    <label class="mb-1">Tanggal Keluar</label>
                    <input type="date" name="tgl_klr" id="tgl_klr" class="form-control <?= (validation_show_error('tgl_klr')) ? 'is-invalid' : '' ?>" readonly>
                </div>
            </div>
        </div>

        <hr>
        <div class="mb-4">
            <label class="mb-1">Metode Pembayaran :</label>
            <select name="metode" id="metode" class="form-control <?= (validation_show_error('metode')) ? 'is-invalid' : '' ?>">
                <option value="">Pilih Metode Pembayaran</option>
                <option value="Tunai">Tunai</option>
                <option value="Transfer">Transfer</option>
            </select>
        </div>

        <div class="mt-2">
            <button type="submit" class="btn btn-outline-primary w-100 mb-2" name="tambah" onclick="return confirm('Yakin Dengan Pesanan Anda?')">Pesanan</button>
            <a href="<?= base_url('/'); ?>" class="btn btn-outline-danger w-100">Kembali</a>
        </div>
    </form>
</div>


<!-- Option 1: Bootstrap Bundle with Popper -->

<script>
    function updateHarga() {
        // 1. Ambil elemen select dan input harga
        var select = document.getElementById("kamar");
        var inputHarga = document.getElementById("harga");

        // 2. Ambil option yang sedang dipilih
        var selectedOption = select.options[select.selectedIndex];

        // 3. Ambil nilai harga murni dari atribut data-harga
        var hargaMurni = selectedOption.getAttribute("data-harga");

        if (hargaMurni) {
            // 4. Proses format angka ke Rupiah (id-ID)
            var formatted = new Intl.NumberFormat('id-ID', {
                style: 'decimal',
                minimumFractionDigits: 0
            }).format(hargaMurni);

            // 5. Masukkan hasil format ke dalam input
            inputHarga.value = "Rp " + formatted;
        } else {
            inputHarga.value = "";
        }
    }
</script>

<script>
    function hitungTglKeluar() {
        var tglMasuk = document.getElementById("tgl_msk").value;
        var durasi = document.getElementById("durasi").value;
        var targetKeluar = document.getElementById("tgl_klr");

        if (tglMasuk && durasi) {
            var date = new Date(tglMasuk);

            // Menambahkan bulan sesuai durasi
            date.setMonth(date.getMonth() + parseInt(durasi));

            // Format kembali ke YYYY-MM-DD
            var yyyy = date.getFullYear();
            var mm = String(date.getMonth() + 1).padStart(2, '0'); // Bulan dimulai dari 0
            var dd = String(date.getDate()).padStart(2, '0');

            var tglKeluarFormatted = yyyy + '-' + mm + '-' + dd;

            targetKeluar.value = tglKeluarFormatted;
        }
    }
</script>

<script>
    function totalHarga() {
        // Ambil elemen select kamar dan durasi
        var selectKamar = document.getElementById("kamar");
        var selectDurasi = document.getElementById("durasi");
        var inputTotal = document.getElementById("total");

        // Ambil data-harga dari option yang dipilih
        var selectedOption = selectKamar.options[selectKamar.selectedIndex];
        var hargaSewa = selectedOption.getAttribute("data-harga");

        // Ambil angka durasi
        var durasi = selectDurasi.value;

        // Jika keduanya sudah terpilih, lakukan perkalian
        if (hargaSewa && durasi) {
            var total = parseInt(hargaSewa) * parseInt(durasi);

            // Format ke Rupiah agar rapi di input
            var formatted = new Intl.NumberFormat('id-ID', {
                style: 'decimal',
                minimumFractionDigits: 0
            }).format(total);

            inputTotal.value = "Rp " + formatted;
        } else {
            inputTotal.value = "";
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<?= $this->endSection(''); ?>