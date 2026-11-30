document.addEventListener("DOMContentLoaded", () => {
  const $ = (id) => document.getElementById(id);

  /* ---------- Loading screen ---------- */
  const loader = $("intro-loader");
  const bar = $("loader-bar");
  const percent = $("loader-percent");
  const statusText = $("loader-status");
  const dismissBtn = $("dismiss-loader");
  if (loader && bar) {
    const hide = () => {
      loader.classList.add("is-hidden");
      setTimeout(() => { loader.style.display = "none"; }, 750);
    };
    let progress = 0;
    let loaded = document.readyState === "complete";
    const startedAt = Date.now();
    window.addEventListener("load", () => { loaded = true; });
    const timer = setInterval(() => {
      if (progress < 90) progress = Math.min(progress + Math.random() * 3 + 0.7, 90);
      if (loaded && Date.now() - startedAt > 1500) progress = 100;
      bar.style.width = progress + "%";
      if (percent) percent.textContent = Math.floor(progress) + "%";
      if (progress >= 100) {
        clearInterval(timer);
        if (statusText) statusText.textContent = "Siap Menjelajah";
        if (percent) percent.textContent = "100% SELESAI";
        setTimeout(hide, 400);
      }
    }, 35);
    if (dismissBtn) dismissBtn.addEventListener("click", () => { clearInterval(timer); hide(); });
  }

  /* ---------- Tema gelap / terang ---------- */
  const root = document.documentElement;
  const themeToggle = $("theme-toggle");
  const themeIcon = $("theme-icon");
  const syncThemeIcon = () => {
    if (themeIcon) themeIcon.textContent = root.classList.contains("light") ? "dark_mode" : "light_mode";
  };
  syncThemeIcon();
  if (themeToggle) themeToggle.addEventListener("click", () => {
    const light = root.classList.toggle("light");
    try { localStorage.setItem("figo-theme", light ? "light" : "dark"); } catch (e) {}
    syncThemeIcon();
  });

  /* ---------- Foto profil (fallback inisial) ---------- */
  const photo = $("profile-photo");
  const placeholder = $("profile-placeholder");
  if (photo && placeholder) {
    const fallback = () => { photo.style.display = "none"; placeholder.style.display = "flex"; };
    photo.addEventListener("error", fallback);
    photo.addEventListener("load", () => { photo.style.display = "block"; placeholder.style.display = "none"; });
    if (photo.complete && photo.naturalWidth === 0) fallback();
  }

  /* ---------- Teks mengetik ---------- */
  const typing = $("typing-text");
  if (typing) {
    const phrases = ["Aspiring Web Developer", "Frontend Enthusiast", "Creative Problem Solver"];
    let phraseIndex = 0, charIndex = phrases[0].length, deleting = true;
    typing.textContent = phrases[0];
    const tick = () => {
      if (deleting) {
        charIndex--;
        typing.textContent = phrases[phraseIndex].substring(0, charIndex);
        if (charIndex <= 0) { deleting = false; phraseIndex = (phraseIndex + 1) % phrases.length; setTimeout(tick, 300); return; }
      } else {
        charIndex++;
        typing.textContent = phrases[phraseIndex].substring(0, charIndex);
        if (charIndex >= phrases[phraseIndex].length) { deleting = true; setTimeout(tick, 1400); return; }
      }
      setTimeout(tick, deleting ? 42 : 65);
    };
    setTimeout(tick, 1400);
  }

  /* ---------- Filter proyek ---------- */
  const filterBtns = document.querySelectorAll(".filter-btn");
  const projectItems = document.querySelectorAll(".project-item");
  const ON = ["bg-primary-container", "text-on-primary"];
  const OFF = ["bg-surface-container", "text-on-surface-variant"];
  filterBtns.forEach((btn) => btn.addEventListener("click", () => {
    filterBtns.forEach((b) => { b.classList.remove(...ON); b.classList.add(...OFF); b.setAttribute("aria-pressed", "false"); });
    btn.classList.remove(...OFF);
    btn.classList.add(...ON);
    btn.setAttribute("aria-pressed", "true");
    const cat = btn.dataset.category;
    projectItems.forEach((item) => {
      item.style.display = (cat === "all" || item.dataset.cat === cat) ? "flex" : "none";
    });
  }));

  /* ---------- Navigasi aktif sesuai section ---------- */
  const navLinks = document.querySelectorAll("[data-nav]");
  const sections = document.querySelectorAll("main section[id]");
  if ("IntersectionObserver" in window) {
    const sectionObserver = new IntersectionObserver((entries) => entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      navLinks.forEach((link) => {
        const on = link.dataset.nav === entry.target.id;
        link.classList.toggle("is-active", on);
        if (on) link.setAttribute("aria-current", "page"); else link.removeAttribute("aria-current");
      });
    }), { rootMargin: "-35% 0px -55% 0px" });
    sections.forEach((s) => sectionObserver.observe(s));
  }

  /* ---------- Kembali ke atas ---------- */
  const backToTop = $("back-to-top");
  const updateTop = () => { if (backToTop) backToTop.classList.toggle("show", window.scrollY > 500); };
  window.addEventListener("scroll", updateTop, { passive: true });
  updateTop();

  /* ---------- Form kontak: status kirim ---------- */
  const form = $("portfolio-contact-form");
  const submitBtn = $("form-submit-btn");
  if (form && submitBtn) form.addEventListener("submit", () => {
    submitBtn.setAttribute("aria-busy", "true");
    const label = submitBtn.querySelector("span");
    if (label) label.textContent = "Mengirim...";
  });

  /* Setelah kirim form, pastikan pesan status terlihat. */
  const feedback = $("form-feedback");
  if (feedback) feedback.scrollIntoView({ block: "center" });
});
