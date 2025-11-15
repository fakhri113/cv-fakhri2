// Animate skill bars
document.addEventListener('DOMContentLoaded', () => {
  const fills = document.querySelectorAll('.skill .fill');

  const animateSkills = () => {
    const windowBottom = window.scrollY + window.innerHeight;

    fills.forEach(fill => {
      const rect = fill.getBoundingClientRect();
      const top = rect.top + window.scrollY;

      if (windowBottom > top + 20) {
        fill.style.width = fill.getAttribute('data-level') + "%";
      }
    });
  };

  animateSkills();
  window.addEventListener('scroll', animateSkills);

  // Dark Mode Toggle
  const btn = document.getElementById("darkToggle");

  if (btn) {
    btn.addEventListener("click", () => {
      document.body.classList.toggle("dark");

      // Simpan preferensi mode
      localStorage.setItem("darkMode",
        document.body.classList.contains("dark") ? "1" : "0"
      );
    });
  }

  // Load preferensi dark mode
  if (localStorage.getItem("darkMode") === "1") {
    document.body.classList.add("dark");
  }
});
