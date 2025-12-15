/* =========================
   Utilidad: inject HTML
========================= */
async function inject(selector, url) {
  const el = document.querySelector(selector);
  if (!el) return;

  const res = await fetch(url, { cache: "no-store" });
  el.outerHTML = await res.text();
}

/* =========================
   Marcar enlace activo
========================= */
function setActiveNavLink() {
  const current =
    location.pathname === "/" ? "index.html" : location.pathname.split("/").pop();

  document.querySelectorAll("#mainNav a[data-page]").forEach(a => {
    a.classList.toggle("active", a.getAttribute("data-page") === current);
  });
}

/* =========================
   Navegación móvil
========================= */
function bindNavToggle() {
  const btn = document.getElementById("navToggle");
  const nav = document.getElementById("mainNav");

  if (!btn || !nav) return;

  const isMobile = () =>
    window.matchMedia("(max-width: 768px)").matches;

  function openNav() {
    nav.classList.add("open");
    btn.classList.add("active");
    btn.setAttribute("aria-expanded", "true");
    document.body.classList.add("nav-open");
  }

  function closeNav() {
    nav.classList.remove("open");
    btn.classList.remove("active");
    btn.setAttribute("aria-expanded", "false");
    document.body.classList.remove("nav-open");
  }

  function toggleNav() {
    nav.classList.contains("open") ? closeNav() : openNav();
  }

  /* Botón hamburguesa */
  btn.addEventListener("click", e => {
    e.stopPropagation();
    toggleNav();
  });

  /* Click fuera */
  document.addEventListener("click", e => {
    if (!isMobile()) return;
    if (!nav.classList.contains("open")) return;

    const inside =
      nav.contains(e.target) || btn.contains(e.target);

    if (!inside) closeNav();
  });

  /* ESC */
  document.addEventListener("keydown", e => {
    if (e.key === "Escape" && nav.classList.contains("open")) {
      closeNav();
    }
  });

  /* Cerrar al navegar */
  nav.querySelectorAll("a").forEach(a => {
    a.addEventListener("click", () => {
      if (isMobile()) closeNav();
    });
  });

  /* Reset al pasar a escritorio */
  window.addEventListener("resize", () => {
    if (!isMobile()) closeNav();
  });
}

/* =========================
   Init general
========================= */
async function initLayout() {
  await inject("#site-header", "/includes/header.html");
  await inject("#site-footer", "/includes/footer.html");

  setActiveNavLink();
  bindNavToggle();
}

document.addEventListener("DOMContentLoaded", initLayout);
