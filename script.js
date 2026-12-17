// ==========================================
// 1. LOGIKA HALAMAN LOGIN
// ==========================================
const btnDaftar = document.getElementById("btnDaftar");
const btnMasuk = document.getElementById("btnMasuk");
const btnBatal = document.getElementById("btnBatal");
const btnTutupForm = document.getElementById("btnTutupForm");

const tampilanAwal = document.getElementById("tampilanAwal");
const tampilanForm = document.getElementById("tampilanForm");
const judulForm = document.getElementById("judulForm");
const formIsian = document.getElementById("formIsian");
const btnSubmitForm = document.getElementById("btnSubmitForm");
const groupPeran = document.getElementById("groupPeran");
const inputPeran = document.getElementById("peran");
const groupNama = document.getElementById("groupNama");
const inputNama = document.getElementById("nama_lengkap");

function bukaForm(mode) {
    if (tampilanAwal) tampilanAwal.style.display = "none"; 
    if (tampilanForm) tampilanForm.style.display = "block"; 

    if (mode === "daftar") {
        if(judulForm) judulForm.textContent = "Daftar Akun Baru";
        if(btnSubmitForm) btnSubmitForm.textContent = "Daftar Sekarang";
        if(groupPeran) groupPeran.style.display = "block"; 
        if(inputPeran) inputPeran.required = true; 
        if (groupNama) groupNama.style.display = "block";
        if (inputNama) inputNama.required = true;
        if (formIsian) formIsian.action = "proses_daftar.php";
    } else {
        if(judulForm) judulForm.textContent = "Masuk ke Akun";
        if(btnSubmitForm) btnSubmitForm.textContent = "Masuk";
        if(groupPeran) groupPeran.style.display = "none"; 
        if(inputPeran) inputPeran.required = false; 
        if (groupNama) groupNama.style.display = "none";
        if (inputNama) inputNama.required = false;
        if (formIsian) formIsian.action = "proses_login.php";
    }
}

function kembaliKeAwal() {
    if (tampilanForm) tampilanForm.style.display = "none";
    if (tampilanAwal) tampilanAwal.style.display = "block";
    if (formIsian) formIsian.reset(); 
}

if (btnDaftar) btnDaftar.addEventListener("click", () => bukaForm("daftar"));
if (btnMasuk) btnMasuk.addEventListener("click", () => bukaForm("masuk"));
if (btnBatal) btnBatal.addEventListener("click", kembaliKeAwal);
if (btnTutupForm) btnTutupForm.addEventListener("click", kembaliKeAwal);

if (formIsian) {
    // Biarkan form mengirim data secara natural ke PHP
    // Kita tidak perlu event.preventDefault() agar form benar-benar dikirim ke action="proses_..."
}


// ==========================================
// 2. LOGIKA DROPDOWN PROFIL (Dashboard)
// ==========================================
const btnProfil = document.getElementById("btnProfil");
const menuProfil = document.getElementById("menuProfil");

if (formIsian) {
    // Saat form disubmit, cek dulu ini mode Daftar atau Masuk
    formIsian.addEventListener("submit", function(event) {
        // JANGAN pakai event.preventDefault() agar form benar-benar terkirim ke PHP
        
        const modeSekarang = judulForm.textContent; 
        
        if (modeSekarang.includes("Daftar")) {
            formIsian.action = "proses_daftar.php"; // Arahkan ke file daftar
        } else {
            formIsian.action = "proses_login.php"; // Arahkan ke file login
        }
    });
}

// ==========================================
// 3. LOGIKA FORM VERIFIKASI ADMIN
// ==========================================
const radioTerima = document.getElementById("radioTerima");
const radioTolak = document.getElementById("radioTolak");
const boxTerima = document.getElementById("boxTerima");
const boxTolak = document.getElementById("boxTolak");
const formVerifikasi = document.getElementById("formVerifikasi");

if (radioTerima && radioTolak) {
    // Fungsi untuk mengatur tampilan box
    function aturTampilan() {
        if (radioTerima.checked) {
            boxTerima.style.display = "block";
            boxTolak.style.display = "none";
            // Wajibkan pilih teknisi, hapus wajib alasan
            document.getElementById("pilihTeknisi").required = true;
            document.getElementById("alasanTolak").required = false;
        } else {
            boxTerima.style.display = "none";
            boxTolak.style.display = "block";
            // Wajibkan alasan, hapus wajib teknisi
            document.getElementById("pilihTeknisi").required = false;
            document.getElementById("alasanTolak").required = true;
        }
    }

    // Jalankan saat radio diklik
    radioTerima.addEventListener("change", aturTampilan);
    radioTolak.addEventListener("change", aturTampilan);

    // Saat form disubmit
    if (formVerifikasi) {
        
    }
}

