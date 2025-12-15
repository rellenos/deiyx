// js/functions.js
async function inject(selector, url) {
  const el = document.querySelector(selector);
  if (!el) return;
  const res = await fetch(url, { cache: "no-store" });
  el.outerHTML = await res.text();
}

function setActiveNavLink() {
  const current = location.pathname === "/" ? "index.html" : location.pathname.split("/").pop();
  document.querySelectorAll("#mainNav a[data-page]").forEach(a => {
    a.classList.toggle("active", a.getAttribute("data-page") === current);
  });
}

function bindNavToggle() {
  const btn = document.getElementById("navToggle");
  const nav = document.getElementById("mainNav");

  // Si aún no está el header inyectado, no hacemos nada
  if (!btn || !nav) return;

  btn.addEventListener("click", () => {
    const open = nav.classList.toggle("open");
    btn.classList.toggle("active", open);
    btn.setAttribute("aria-expanded", open ? "true" : "false");
    document.body.classList.toggle("no-scroll", open);
  });
}

// Orquestador: inyecta y luego inicializa comportamiento
async function initLayout() {
  await inject("#site-header", "/includes/header.html");
  await inject("#site-footer", "/includes/footer.html");
  setActiveNavLink();
  bindNavToggle();
}
