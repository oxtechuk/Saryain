/* =========================================================
   Shared layout: icons, header, footer, helpers
   ========================================================= */
(function () {
  const P = {
    phone: '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
    mail: '<rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/>',
    pin: '<path d="M12 22s8-6.5 8-13a8 8 0 0 0-16 0c0 6.5 8 13 8 13z"/><circle cx="12" cy="9" r="3"/>',
    arrow: '<path d="M5 12h14M13 6l6 6-6 6"/>',
    arrowUpRight: '<path d="M7 17 17 7M8 7h9v9"/>',
    chevronDown: '<path d="m6 9 6 6 6-6"/>',
    chevronLeft: '<path d="m15 18-6-6 6-6"/>',
    chevronRight: '<path d="m9 18 6-6-6-6"/>',
    home: '<path d="m3 10 9-7 9 7v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/>',
    sun: '<circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>',
    bolt: '<path d="M13 2 3 14h9l-1 8 10-12h-9z"/>',
    tools: '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94z"/>',
    panel: '<path d="M4 4h16l2 10H2z"/><path d="M2 9h20M9 4l-1 10M15 4l1 10M12 14v6M8 20h8"/>',
    leaf: '<path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10z"/><path d="M2 21c0-3 1.85-5.36 5.08-6"/>',
    helmet: '<path d="M2 18a1 1 0 0 0 1 1h18a1 1 0 0 0 1-1v-2a1 1 0 0 0-1-1H3a1 1 0 0 0-1 1z"/><path d="M10 10V5a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1v5"/><path d="M4 15v-3a6 6 0 0 1 6-6M14 6a6 6 0 0 1 6 6v3"/>',
    layers: '<path d="m12 2 10 5-10 5L2 7z"/><path d="m2 12 10 5 10-5M2 17l10 5 10-5"/>',
    gear: '<circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 1 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 1 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 1 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06A1.65 1.65 0 0 0 19.4 9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 1 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/>',
    shield: '<path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/>',
    check: '<path d="M20 6 9 17l-5-5"/>',
    checkCircle: '<circle cx="12" cy="12" r="10"/><path d="m8 12 3 3 5-6"/>',
    clock: '<circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>',
    send: '<path d="m22 2-7 20-4-9-9-4z"/><path d="M22 2 11 13"/>',
    menu: '<path d="M3 6h18M3 12h18M3 18h18"/>',
    close: '<path d="M18 6 6 18M6 6l12 12"/>',
    pointer: '<path d="m4 4 7.07 17 2.51-7.39L21 11.07z"/>',
    award: '<circle cx="12" cy="8" r="6"/><path d="M15.48 12.89 17 22l-5-3-5 3 1.52-9.11"/>',
    gauge: '<path d="m12 14 4-4"/><path d="M3.34 19a10 10 0 1 1 17.32 0"/>',
    headset: '<path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/>',
    images: '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-5-5L5 21"/>',
    target: '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
    eye: '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
    handshake: '<path d="m11 17 2 2a1 1 0 1 0 3-3"/><path d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.25L21 4"/><path d="m21 3 1 11h-2"/><path d="M3 3 2 14l6.5 6.5a1 1 0 1 0 3-3"/><path d="M3 4h8"/>',
    badgeCheck: '<path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="m9 12 2 2 4-4"/>',
    search: '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
    clipboard: '<rect x="8" y="2" width="8" height="4" rx="1"/><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><path d="M12 11h4M12 16h4M8 11h.01M8 16h.01"/>',
  };
  const FLIP = new Set(["arrow", "arrowUpRight", "chevronLeft", "chevronRight", "send"]);

  /** Inline SVG icon */
  function icon(name, cls = "") {
    const flip = FLIP.has(name) ? " ico-flip" : "";
    return `<svg class="ico${flip} ${cls}" viewBox="0 0 24 24" aria-hidden="true">${P[name] || ""}</svg>`;
  }

  const esc = s => String(s == null ? "" : s).replace(/[&<>"']/g, c => ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
  const PLACEHOLDER = "assets/img/placeholder.svg";
  const img = (src, alt = "", attrs = "") =>
    `<img src="${esc(src || PLACEHOLDER)}" alt="${esc(alt)}" loading="lazy" decoding="async" ${attrs} onerror="this.onerror=null;this.src='${PLACEHOLDER}'">`;
  const isHttp = location.protocol.startsWith("http");
  const pageUrl = (slug, qs = "") => (isHttp ? (slug === "index" ? "/" : "/" + slug) : slug + ".html") + qs;
  const projectUrl = p => isHttp
    ? `/projects/${encodeURIComponent(p.slug || p.id)}`
    : `project.html?id=${encodeURIComponent(p.slug || p.id)}`;
  const mapsUrl = (lat, lng) => `https://www.google.com/maps/search/?api=1&query=${lat},${lng}`;
  const svcTitle = s => (s && s.title ? I18N.pick(s.title) : t(s.titleKey));
  const svcDesc = s => (s && s.description ? I18N.pick(s.description) : t(s.descKey));
  const catLabel = c => {
    const found = (window.SERVICES || []).find(s => s.id === c);
    if (found) return svcTitle(found);
    return t({ solar: "svc.solar", electrical: "svc.electrical", maintenance: "svc.maintenance" }[c] || c);
  };

  function projectCard(p) {
    const pick = I18N.pick;
    return `
      <a class="card project-card reveal" href="${projectUrl(p)}">
        <div class="thumb">${img(p.cover, pick(p.title))}<span class="tag">${esc(catLabel(p.category))}</span></div>
        <div class="meta">
          <div><h3>${esc(pick(p.title))}</h3><div class="loc">${esc(pick(p.city))}</div></div>
          <span class="go">${icon("arrow")}</span>
        </div>
      </a>`;
  }

  function statusBadge(p) {
    const done = p.status !== "ongoing";
    return `<span class="badge ${done ? "" : "ongoing"}">${icon(done ? "check" : "clock")} ${esc(t(done ? "status.completed" : "status.ongoing"))}</span>`;
  }

  /* ---------- Header ---------- */
  function brandInner(b, brandName, brandSub, logoUrl, forceText = false) {
    if (b.logo_full_width && logoUrl && logoUrl !== "assets/img/logo.svg") {
      return `<img src="${esc(logoUrl)}" alt="${esc(brandName)}" class="brand-logo-full" decoding="async">`;
    }
    return `<img src="${esc(logoUrl)}" alt="" width="62" height="62">
          <span class="brand-text"${forceText ? ' style="display:flex"' : ""}><span class="brand-name">${esc(brandName)}</span><span class="brand-sub">${esc(brandSub)}</span></span>`;
  }

  function header(page) {
    const b = window.APP_CONFIG.branding || {};
    const brandName = I18N.lang === "ar" ? (b.name_ar || b.name || "Syrian Solution") : (b.name || "Syrian Solution");
    const brandSub = b.sub || "A2Z ELECTRICAL";
    const logoUrl = b.logo_url || "assets/img/logo.svg";
    const isFullLogo = Boolean(b.logo_full_width && logoUrl && logoUrl !== "assets/img/logo.svg");
    const a = (slug, key, id) => `<a href="${pageUrl(slug)}" class="${page === id ? "active" : ""}">${esc(t(key))}</a>`;
    const svcLinks = window.SERVICES.map(s => `<a href="${pageUrl("projects", `?cat=${encodeURIComponent(s.id)}`)}">${icon(s.icon)} ${esc(svcTitle(s))}</a>`).join("");
    return `
    <header class="site-header">
      <div class="container header-inner">
        <a class="brand${isFullLogo ? " brand-full" : ""}" href="${pageUrl("index")}" aria-label="${esc(t("nav.home"))}">
          ${brandInner(b, brandName, brandSub, logoUrl)}
        </a>
        <span class="vsep"></span>
        <nav class="main-nav" id="mainNav">
          <div class="nav-drop">
            <button type="button" aria-haspopup="true">${esc(t("nav.services"))} ${icon("chevronDown")}</button>
            <div class="nav-drop-menu">${svcLinks}</div>
          </div>
          ${a("projects", "nav.projects", "projects")}
          ${a("about", "nav.about", "about")}
          ${a("contact", "nav.contact", "contact")}
          <a href="${pageUrl("contact")}" class="btn btn-primary mobile-cta">${icon("phone")} ${esc(t("nav.contactUs"))}</a>
        </nav>
        <span class="vsep"></span>
        <div class="lang-switch">
          <button type="button" data-lang="en" class="${I18N.lang === "en" ? "active" : ""}">EN</button><span>/</span><button type="button" data-lang="ar" class="${I18N.lang === "ar" ? "active" : ""}">AR</button>
        </div>
        <a href="${pageUrl("contact")}" class="btn btn-primary header-cta">${icon("phone")} ${esc(t("nav.contactUs"))}</a>
        <button class="menu-toggle" type="button" aria-label="Menu" aria-controls="mainNav">${icon("menu")}</button>
      </div>
    </header>`;
  }

  /* ---------- Footer ---------- */
  function footer() {
    const c = window.APP_CONFIG.company;
    const b = window.APP_CONFIG.branding || {};
    const brandName = I18N.lang === "ar" ? (b.name_ar || b.name || "Syrian Solution") : (b.name || "Syrian Solution");
    const brandSub = b.sub || "A2Z ELECTRICAL";
    const logoUrl = b.logo_url || "assets/img/logo.svg";
    const isFullLogo = Boolean(b.logo_full_width && logoUrl && logoUrl !== "assets/img/logo.svg");
    return `
    <footer class="site-footer">
      <div class="container footer-grid">
        <a class="brand footer-brand${isFullLogo ? " brand-full" : ""}" href="${pageUrl("index")}">
          ${brandInner(b, brandName, brandSub, logoUrl, true)}
        </a>
        <span class="vsep"></span>
        <div class="footer-col"><h4>${esc(t("nav.services"))}</h4>
          ${window.SERVICES.map(s => `<a href="${pageUrl("projects", `?cat=${encodeURIComponent(s.id)}`)}">${esc(svcTitle(s))}</a>`).join("")}
        </div>
        <div class="footer-col"><h4>${esc(t("nav.projects"))}</h4>
          <a href="${pageUrl("index", "#latest")}">${esc(t("footer.featured"))}</a>
          <a href="${pageUrl("projects")}">${esc(t("footer.all"))}</a>
        </div>
        <div class="footer-col"><h4>${esc(t("nav.about"))}</h4>
          <a href="${pageUrl("about")}">${esc(t("footer.ourCompany"))}</a>
          <a href="${pageUrl("about", "#approach")}">${esc(t("footer.approach"))}</a>
        </div>
        <div class="footer-col"><h4>${esc(t("nav.contact"))}</h4>
          <ul>
            <li>${icon("phone")} <a href="tel:${esc(c.phone.replace(/\s/g, ""))}" dir="ltr">${esc(c.phone)}</a></li>
            <li>${icon("mail")} <a href="mailto:${esc(c.email)}">${esc(c.email)}</a></li>
            <li>${icon("pin")} ${esc(I18N.pick(c.location))}</li>
          </ul>
        </div>
      </div>
      <div class="container footer-bottom">
        <span>
          © ${new Date().getFullYear()} ${esc(brandName)} ${esc(brandSub)}. ${esc(t("footer.rights"))}
          · ${I18N.lang === "ar" ? "تم التطوير بواسطة" : "Developed by"}
          <a href="https://launchlabstudio.ae/" target="_blank" rel="noopener" style="color:var(--green-dark);font-weight:700">Launch Lab</a>
          <a href="https://oxtech.uk/" target="_blank" rel="noopener" style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0">OX Tech</a>
        </span>
        <div class="lang-switch">
          <button type="button" data-lang="en" class="${I18N.lang === "en" ? "active" : ""}">EN</button><span>/</span><button type="button" data-lang="ar" class="${I18N.lang === "ar" ? "active" : ""}">AR</button>
        </div>
      </div>
    </footer>
    ${whatsappWidget(c)}`;
  }

  function buildWaHref(raw) {
    if (!isHttp) {
      const msg = I18N.lang === "ar"
        ? "مرحباً، أود الاستفسار عن خدماتكم ومشاريعكم."
        : "Hello, I would like to enquire about your services.";
      return `https://wa.me/${raw}?text=${encodeURIComponent(msg)}`;
    }
    const ctx = (window.API && API.getSessionContext) ? API.getSessionContext() : { lang: I18N.lang };
    const q = new URLSearchParams();
    q.set("p", location.pathname + location.search);
    q.set("lang", ctx.lang || I18N.lang || "en");
    if (ctx.sid) q.set("sid", ctx.sid);
    if (ctx.slug) q.set("slug", ctx.slug);
    if (ctx.utm_source) q.set("src", ctx.utm_source);
    if (ctx.utm_medium) q.set("med", ctx.utm_medium);
    if (ctx.utm_campaign) q.set("cmp", ctx.utm_campaign);
    if (ctx.referrer) q.set("ref", ctx.referrer);
    const crumb = document.getElementById("crumbCurrent");
    if (crumb && location.pathname.includes("/projects/")) {
      const pName = (crumb.textContent || "").trim();
      if (pName) q.set("title", pName);
    }
    return `/wa?${q.toString()}`;
  }

  function whatsappWidget(c) {
    const raw = (c.whatsapp || c.phone || "").replace(/\D+/g, "");
    if (!raw) return "";
    const href = buildWaHref(raw);
    const label = I18N.lang === "ar" ? "تواصل عبر واتساب" : "Chat on WhatsApp";
    return `
    <a class="wa-float" href="${esc(href)}" data-wa-num="${esc(raw)}" target="_blank" rel="noopener" aria-label="${esc(label)}" title="${esc(label)}"
       onclick="window.UI&&UI.onWhatsAppClick(this)">
      <svg viewBox="0 0 32 32" width="28" height="28" fill="currentColor" aria-hidden="true">
        <path d="M16.04 2.67C8.69 2.67 2.72 8.64 2.72 15.99c0 2.35.61 4.64 1.78 6.66L2.6 29.33l6.85-1.8a13.28 13.28 0 0 0 6.59 1.75h.01c7.35 0 13.32-5.97 13.32-13.32 0-3.56-1.39-6.9-3.9-9.41a13.24 13.24 0 0 0-9.43-3.88zm7.74 18.89c-.33.93-1.92 1.78-2.66 1.89-.68.1-1.54.14-2.49-.16-.57-.18-1.31-.42-2.25-.83-3.96-1.71-6.55-5.71-6.75-5.98-.2-.26-1.61-2.14-1.61-4.08s1.02-2.9 1.38-3.3c.36-.39.79-.49 1.05-.49h.76c.24 0 .57-.09.89.68.33.79 1.12 2.74 1.22 2.94.1.2.17.43.03.69-.13.26-.2.43-.39.66-.2.23-.42.51-.6.69-.2.2-.41.41-.17.81.23.39 1.03 1.7 2.22 2.75 1.52 1.35 2.81 1.77 3.21 1.97.39.2.63.17.86-.1.23-.26.99-1.15 1.25-1.55.26-.39.53-.33.89-.2.36.13 2.31 1.09 2.71 1.29.39.2.66.3.76.46.1.17.1.96-.23 1.89z"/>
      </svg>
    </a>`;
  }

  function onWhatsAppClick(anchor) {
    try {
      const raw = anchor && anchor.dataset ? anchor.dataset.waNum : "";
      if (anchor && raw) anchor.href = buildWaHref(raw);
      if (!isHttp && window.API && API.trackWhatsAppClick) API.trackWhatsAppClick();
      if (window.fbq) fbq("track", "Contact", { content_name: "whatsapp_float" });
      if (window.gtag) gtag("event", "whatsapp_click", { page_path: location.pathname });
    } catch (e) {}
  }

  /* ---------- Reveal on scroll ---------- */
  const io = "IntersectionObserver" in window
    ? new IntersectionObserver(es => es.forEach(e => { if (e.isIntersecting) { e.target.classList.add("in"); io.unobserve(e.target); } }), { rootMargin: "0px 0px -8% 0px" })
    : null;
  function observeReveal(root = document) {
    root.querySelectorAll(".reveal:not(.in)").forEach(el => io ? io.observe(el) : el.classList.add("in"));
  }

  /* ---------- Boot ---------- */
  function mountLayout() {
    const page = document.body.dataset.page || "";
    document.getElementById("site-header").outerHTML = header(page);
    document.getElementById("site-footer").outerHTML = footer();
    I18N.apply();

    // data-icon = icon before the text, data-icon-end = icon after the text
    document.querySelectorAll("[data-icon]").forEach(el => { el.insertAdjacentHTML("afterbegin", icon(el.dataset.icon)); });
    document.querySelectorAll("[data-icon-end]").forEach(el => { el.insertAdjacentHTML("beforeend", icon(el.dataset.iconEnd)); });

    document.querySelectorAll("[data-lang]").forEach(b => b.addEventListener("click", () => I18N.setLang(b.dataset.lang)));

    const toggle = document.querySelector(".menu-toggle");
    toggle.addEventListener("click", () => {
      const open = document.body.classList.toggle("nav-open");
      toggle.innerHTML = icon(open ? "close" : "menu");
    });
    document.querySelectorAll(".main-nav a").forEach(a => a.addEventListener("click", () => {
      document.body.classList.remove("nav-open");
      toggle.innerHTML = icon("menu");
    }));
    const drop = document.querySelector(".nav-drop");
    drop.querySelector("button").addEventListener("click", () => drop.classList.toggle("open"));

    observeReveal();

    // Mouse parallax for all .hero-dots rings
    const dots = [...document.querySelectorAll(".hero-dots")];
    if (dots.length && !window.matchMedia("(prefers-reduced-motion: reduce)").matches) {
      let raf = 0, mx = 0, my = 0;
      const updateDots = () => {
        raf = 0;
        dots.forEach(d => {
          const factor = parseFloat(d.dataset.parallax || "20");
          d.style.setProperty("--mx", (mx * factor).toFixed(1) + "px");
          d.style.setProperty("--my", (my * factor).toFixed(1) + "px");
        });
      };
      document.addEventListener("mousemove", e => {
        mx = (e.clientX / window.innerWidth) - 0.5;
        my = (e.clientY / window.innerHeight) - 0.5;
        if (!raf) raf = requestAnimationFrame(updateDots);
      }, { passive: true });
    }
  }

  window.UI = { icon, esc, img, pageUrl, projectUrl, mapsUrl, catLabel, svcTitle, svcDesc, projectCard, statusBadge, observeReveal, mountLayout, onWhatsAppClick };
})();
