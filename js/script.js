const slides = document.querySelector('.slides');
const slideImages = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dot');
let currentIndex = 0;
const totalSlides = slideImages.length;

function showSlide(index) {
    if (index < 0) index = totalSlides - 1;
    if (index >= totalSlides) index = 0;
    slides.style.transform = 'translateX(-${index * 100}%)';
    dots.forEach(dot => dot.classList.remove('active'));
    dots[index].classList.add('active');
    currentIndex = index;
}

// Panah klik
document.querySelector('.prev').addEventListener('click', () => showSlide(currentIndex - 1));
document.querySelector('.next').addEventListener('click', () => showSlide(currentIndex + 1));

// Dot klik
dots.forEach((dot, i) => dot.addEventListener('click', () => showSlide(i)));

// Auto ganti tiap 10 detik
setInterval(() => showSlide(currentIndex + 1), 10000);

// Awal tampil slide pertama
showSlide(0);

//////////////////////////////////////////////////////////////////////////////

// Tombol kembali ke pengaduan.html
function goBack() {
  window.location.href = "pengaduan.html";
}

// Preview foto upload
function previewImage(event) {
  const reader = new FileReader();
  reader.onload = function() {
    const preview = document.getElementById("preview");
    preview.src = reader.result;
    preview.style.display = "block";
  }
  reader.readAsDataURL(event.target.files[0]);
}

// Konfirmasi batal
function confirmCancel() {
  if (confirm("Apakah Anda yakin membatalkan pengaduan?")) {
    window.location.href = "pengaduan.html";
  }
}

// Validasi form dan aktifkan tombol simpan
const form = document.getElementById("pengaduanForm");
const inputs = form.querySelectorAll("input, textarea");
const btnSimpan = document.getElementById("btnSimpan");

function cekFormLengkap() {
  let lengkap = true;
  inputs.forEach(i => {
    if (i.type !== "file" && i.value.trim() === "") lengkap = false;
  });
  const fileInput = document.getElementById("foto");
  if (fileInput.files.length === 0) lengkap = false;

  btnSimpan.disabled = !lengkap;
}

inputs.forEach(input => {
  input.addEventListener("input", cekFormLengkap);
});
document.getElementById("foto").addEventListener("change", cekFormLengkap);

// Konfirmasi saat simpan
form.addEventListener("submit", function(e) {
  if (!confirm("Apakah Anda yakin data pengaduan sudah benar?")) {
    e.preventDefault();
  }
});