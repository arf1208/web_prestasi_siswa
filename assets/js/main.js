// Fungsi validasi form input kosong
function validasiForm() {
    let namaLomba = document.getElementById('nama_lomba').value;
    let jenis = document.getElementById('jenis_prestasi').value;
    let juara = document.getElementById('juara').value;
    let tahun = document.getElementById('tahun').value;

    if (namaLomba.trim() === "" || jenis.trim() === "" || juara.trim() === "" || tahun.trim() === "") {
        alert("Peringatan: Semua kolom bertanda bintang wajib diisi!");
        return false;
    }
    return true;
}

// Konfirmasi sebelum menghapus data
function konfirmasiHapus() {
    return confirm("Apakah Anda yakin ingin menghapus data prestasi ini?");
}