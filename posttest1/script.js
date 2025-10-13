document.addEventListener("DOMContentLoaded", () => {
  const form = document.querySelector(".search-form");
  if (form) {
    form.addEventListener("submit", (e) => {
      const lokasi = document.getElementById("lokasi").value;
      if (!lokasi) {
        e.preventDefault();
        alert("Silakan isi lokasi terlebih dahulu!");
      }
    });
  }

  const kategoriBtns = document.querySelectorAll(".btn-category");
  kategoriBtns.forEach((btn) => {
    btn.addEventListener("click", (e) => {
      console.log(`Menampilkan daftar: ${btn.textContent}`);
    });
  });
});