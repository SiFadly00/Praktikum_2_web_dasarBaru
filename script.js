
const kampus = "UMMI"; 
let isActive = true;    
let tahun = 2024;       


const greeting = document.querySelector("#greeting");
const tabelMatkul = document.getElementById("tabel-matkul");
const formPendaftaran = document.querySelector("#form-pendaftaran");
const btnMode = document.querySelector("#btn-mode");

function updateStatus(pesan) {
    document.getElementById("info-status").textContent = "Status: " + pesan;
}

const sapaUser = () => {
    const nama = document.getElementById("nama-mhs").textContent;
    console.log("Sistem dijalankan untuk mahasiswa: " + nama);
};
sapaUser();

const daftarMatkul = ["Pemrograman Web", "Sistem Operasi", "Basis Data"];
for (let i = 0; i < daftarMatkul.length; i++) {
    let row = `<tr>
                <td>${i + 1}</td>
                <td>${daftarMatkul[i]}</td>
                <td>Aktif</td>
               </tr>`;
    tabelMatkul.innerHTML += row; 
}


btnMode.addEventListener("click", () => {
    const body = document.body;
    
    if (body.style.backgroundColor === "rgb(51, 51, 51)") {
        body.style.backgroundColor = "#f4f4f4";
        body.style.color = "#333";
        updateStatus("Mode Terang");
    } else {
        body.style.backgroundColor = "#333";
        body.style.color = "#fff";
        updateStatus("Mode Gelap");
    }
});

formPendaftaran.addEventListener("submit", function(event) {
    event.preventDefault(); 
    
    const nama = document.getElementById("input-nama").value;
    const nilai = document.getElementById("input-nilai").value;
    const pesanValidasi = document.getElementById("pesan-validasi");

    if (nilai >= 75) {
        pesanValidasi.textContent = `Selamat ${nama}, Anda Lulus Seleksi!`;
        pesanValidasi.style.color = "green";
    } else if (nilai < 75 && nilai !== "") {
        pesanValidasi.textContent = `Maaf ${nama}, Nilai Anda belum mencukupi.`;
        pesanValidasi.style.color = "red";
    } else {
        alert("Harap masukkan nilai tes!");
    }
});