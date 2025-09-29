document.addEventListener("DOMContentLoaded", () => {
  const form = document.querySelector(".search-form");
  form.addEventListener("submit", (e) => {
    e.preventDefault();
    const lokasi = document.getElementById("lokasi").value;
    const checkin = document.getElementById("checkin").value;
    const checkout = document.getElementById("checkout").value;
    const tamu = document.getElementById("tamu").value;

    alert(`🔎 Mencari hotel di ${lokasi}
Check-in: ${checkin} | Check-out: ${checkout} | Tamu: ${tamu}`);
  });

  const kategoriBtns = document.querySelectorAll(".btn-category");
  kategoriBtns.forEach((btn) => {
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      alert(`Menampilkan daftar: ${btn.textContent}`);
    });
  });
});