/* =========================================================
   Page controllers (selected by <body data-page="...">)
   ========================================================= */
(function () {
  const { icon, esc, img, pageUrl, projectUrl, mapsUrl, catLabel, svcTitle, svcDesc, projectCard, statusBadge, observeReveal } = UI;
  const pick = I18N.pick;
  const $ = (s, r = document) => r.querySelector(s);
  const qs = k => new URLSearchParams(location.search).get(k);

  /* ---------------- Map side panel ---------------- */
  function panelHtml(p) {
    const row = (ic, v) => v ? `<div>${icon(ic)} <span>${esc(v)}</span></div>` : "";
    return `
      ${statusBadge(p)}
      <a class="panel-img" href="${projectUrl(p)}">${img(p.cover, pick(p.title))}</a>
      <h3 class="underline">${esc(pick(p.title))}</h3>
      <p>${esc(pick(p.summary))}</p>
      <div class="panel-meta">
        ${row("pin", pick(p.city))}
        ${row("panel", pick(p.type))}
        ${row("bolt", p.capacity)}
        ${row("layers", catLabel(p.category))}
      </div>
      <div><a class="btn btn-primary" href="${projectUrl(p)}">${esc(t("project.view"))} ${icon("arrow")}</a></div>`;
  }

  function renderPanel(el, p) {
    el.classList.remove("swap");
    el.innerHTML = panelHtml(p);
    void el.offsetWidth;
    el.classList.add("swap");
  }

  function mapHint() {
    return `<div class="map-hint">${icon("pointer")} ${esc(t(ProjectMap.canHover ? "home.map.hint" : "home.map.hintTouch"))}</div>`;
  }

  /* ---------------- HOME ---------------- */
  function mountHeroMedia(heroEl, heroBgEl, h, b, tx) {
    const mode = (h && h.hero_mode) || "image";
    const fallbackImg = (h && h.hero_bg) || b.hero_bg || SAMPLE_IMG.dubai;
    const baseTitle = (h && h.texts && pick(h.texts.hero_title)) || (tx.hero_title && pick(tx.hero_title)) || t("hero.title");
    const baseTagline = (h && h.texts && pick(h.texts.hero_tagline)) || (tx.hero_subtitle && pick(tx.hero_subtitle)) || t("hero.tagline");
    const h1El = $(".hero h1");
    const tagEl = $(".hero .tagline");
    if (h1El && baseTitle) h1El.textContent = baseTitle;
    if (tagEl && baseTagline) tagEl.textContent = baseTagline;

    if (mode === "video" && h && h.hero_video) {
      heroBgEl.classList.add("has-media");
      heroBgEl.style.backgroundImage = "";
      heroBgEl.innerHTML = `<video class="hero-video-bg" autoplay muted loop playsinline poster="${esc(fallbackImg)}"><source src="${esc(h.hero_video)}"></video>`;
      return;
    }

    const slides = (mode === "slider" && h && Array.isArray(h.hero_slides) && h.hero_slides.length) ? h.hero_slides : null;
    if (slides) {
      heroBgEl.classList.add("has-media");
      heroBgEl.style.backgroundImage = "";
      heroBgEl.innerHTML = slides.map((s, idx) =>
        `<div class="hero-slide${idx === 0 ? " active" : ""}" style="background-image:url('${esc(s.image)}')"></div>`
      ).join("");

      const slideEls = [...heroBgEl.querySelectorAll(".hero-slide")];
      let cur = 0;
      let timer = 0;
      const intervalMs = Math.max(2, Number(h.hero_slider_interval) || 5) * 1000;

      function applySlideCopy(idx) {
        const s = slides[idx] || {};
        const sTitle = s.title ? pick(s.title) : "";
        const sTag = s.tagline ? pick(s.tagline) : "";
        if (h1El) h1El.textContent = sTitle || baseTitle;
        if (tagEl) tagEl.textContent = sTag || baseTagline;
      }

      let dots = [];
      if (slides.length > 1) {
        heroEl.insertAdjacentHTML("beforeend", `
          <div class="hero-slider-nav">
            <button type="button" class="hero-arrow hero-prev" aria-label="Previous">${icon("chevronLeft")}</button>
            <div class="hero-slider-dots">
              ${slides.map((_, i) => `<button type="button" class="hero-dot${i === 0 ? " active" : ""}" data-slide="${i}" aria-label="Slide ${i + 1}"></button>`).join("")}
            </div>
            <button type="button" class="hero-arrow hero-next" aria-label="Next">${icon("chevronRight")}</button>
          </div>`);
        dots = [...heroEl.querySelectorAll(".hero-dot")];
      }

      function goTo(next) {
        cur = (next + slides.length) % slides.length;
        slideEls.forEach((el, i) => el.classList.toggle("active", i === cur));
        dots.forEach((d, i) => d.classList.toggle("active", i === cur));
        applySlideCopy(cur);
      }

      function start() {
        if (slides.length <= 1) return;
        stop();
        timer = setInterval(() => goTo(cur + 1), intervalMs);
      }
      function stop() { if (timer) { clearInterval(timer); timer = 0; } }

      applySlideCopy(0);
      if (slides.length > 1) {
        heroEl.querySelector(".hero-prev")?.addEventListener("click", () => { goTo(cur - 1); start(); });
        heroEl.querySelector(".hero-next")?.addEventListener("click", () => { goTo(cur + 1); start(); });
        dots.forEach(d => d.addEventListener("click", () => { goTo(+d.dataset.slide); start(); }));
        heroEl.addEventListener("mouseenter", stop);
        heroEl.addEventListener("mouseleave", start);
        let touchX = 0;
        heroEl.addEventListener("touchstart", e => { touchX = e.changedTouches[0].clientX; }, { passive: true });
        heroEl.addEventListener("touchend", e => {
          const dx = e.changedTouches[0].clientX - touchX;
          if (Math.abs(dx) > 45) {
            const rtl = document.dir === "rtl";
            goTo(cur + ((dx < 0) !== rtl ? 1 : -1));
            start();
          }
        }, { passive: true });
        start();
      }
      return;
    }

    heroBgEl.classList.remove("has-media");
    heroBgEl.innerHTML = "";
    heroBgEl.style.backgroundImage = `url('${fallbackImg}')`;
  }

  async function home() {
    const b = APP_CONFIG.branding || {};
    const tx = APP_CONFIG.texts || {};
    const h = APP_CONFIG.home || null;

    mountHeroMedia($(".hero"), $(".hero-bg"), h, b, tx);

    const ctaBgUrl = (h && h.cta_bg) || b.cta_bg || SAMPLE_IMG.solar1;
    if ($(".cta-band .bg")) $(".cta-band .bg").style.backgroundImage = `url('${ctaBgUrl}')`;

    if (h) {
      if (h.hero_btn1_link && $("#heroBtn1")) $("#heroBtn1").setAttribute("href", h.hero_btn1_link);
      if (h.hero_btn2_link && $("#heroBtn2")) $("#heroBtn2").setAttribute("href", h.hero_btn2_link);
      if (h.cta_btn_link && $("#homeCtaBtn")) $("#homeCtaBtn").setAttribute("href", h.cta_btn_link);
      if (Array.isArray(h.stats)) {
        h.stats.forEach((st, idx) => {
          const el = $(`[data-stat-val="${idx}"]`);
          const val = I18N.lang === "ar" ? (st.value_ar || st.value_en) : (st.value_en || st.value_ar);
          if (el && val) el.textContent = val;
        });
      }
      const faqWrap = $("#homeFaqList");
      const faqSec = $("#faq");
      if (faqWrap && Array.isArray(h.faqs)) {
        const items = h.faqs.filter(f => f && (f.q_en || f.q_ar));
        if (!items.length && faqSec) {
          faqSec.style.display = "none";
        } else if (items.length) {
          faqWrap.innerHTML = items.map((f, idx) => {
            const q = I18N.lang === "ar" ? (f.q_ar || f.q_en) : (f.q_en || f.q_ar);
            const a = I18N.lang === "ar" ? (f.a_ar || f.a_en) : (f.a_en || f.a_ar);
            return `<details class="card faq-item"${idx === 0 ? " open" : ""}><summary><span>${esc(q)}</span><span class="faq-plus">+</span></summary><div class="faq-ans"><p>${esc(a)}</p></div></details>`;
          }).join("");
        }
      }
    }

    $("#servicesCards").innerHTML = SERVICES.map(s => `
      <article class="card service-card reveal">
        <div class="thumb">${img(s.image, svcTitle(s))}</div>
        <div class="body">
          <h3>${icon(s.icon)} ${esc(svcTitle(s))}</h3>
          <p>${esc(svcDesc(s))}</p>
          <a class="link-arrow" href="${pageUrl("projects", `?cat=${encodeURIComponent(s.id)}`)}">${esc(t("svc.explore"))} ${icon("arrow")}</a>
        </div>
      </article>`).join("");

    const all = await API.getProjects();

    // Map explorer
    const panel = $("#mapPanel");
    $("#homeMap").insertAdjacentHTML("afterend", mapHint());
    const ex = ProjectMap.explorer($("#homeMap"), all, { onSelect: p => renderPanel(panel, p) });
    const first = all.find(p => p.featured) || all[0];
    if (first) ex.selectQuiet(first);

    // Latest projects
    const featured = all.filter(p => p.featured).slice(0, 6);
    $("#latestGrid").innerHTML = (featured.length ? featured : all.slice(0, 6)).map(projectCard).join("");
    observeReveal();
  }

  /* ---------------- PROJECTS LIST ---------------- */
  async function projects() {
    const all = await API.getProjects();
    const svcCats = (window.SERVICES || []).map(s => s.id);
    const projCats = [...new Set(all.map(p => p.category).filter(Boolean))];
    const cats = [...new Set([...svcCats, ...projCats])].filter(c => all.some(p => p.category === c));
    let current = cats.includes(qs("cat")) ? qs("cat") : "";

    const filters = $("#filters");
    const panel = $("#mapPanel");
    $("#projectsMap").insertAdjacentHTML("afterend", mapHint());
    const ex = ProjectMap.explorer($("#projectsMap"), [], { onSelect: p => renderPanel(panel, p) });

    function render() {
      const list = current ? all.filter(p => p.category === current) : all;
      filters.innerHTML = [["", t("projects.all"), all.length], ...cats.map(c => [c, catLabel(c), all.filter(p => p.category === c).length])]
        .map(([id, label, n]) => `<button type="button" class="chip ${id === current ? "active" : ""}" data-cat="${id}">${esc(label)}<span class="count">${n}</span></button>`).join("");
      $("#projectsGrid").innerHTML = list.length ? list.map(projectCard).join("") : `<p class="empty-state">${esc(t("projects.empty"))}</p>`;
      ex.setProjects(list);
      if (list[0]) ex.selectQuiet(list[0]);
      observeReveal();
    }

    filters.addEventListener("click", e => {
      const b = e.target.closest("[data-cat]");
      if (!b) return;
      current = b.dataset.cat;
      const u = new URL(location.href);
      current ? u.searchParams.set("cat", current) : u.searchParams.delete("cat");
      history.replaceState(null, "", u);
      render();
    });
    render();
  }

  /* ---------------- PROJECT DETAIL ---------------- */
  async function project() {
    const root = $("#projectRoot");
    const pathMatch = location.pathname.match(/\/projects\/([^/]+)\/?$/);
    const id = qs("id") || (pathMatch ? decodeURIComponent(pathMatch[1]) : null);
    let p = null;
    try { p = id ? await API.getProject(id) : null; } catch (e) { console.error(e); }

    if (!p) {
      root.innerHTML = `<div class="empty-state"><h2>${esc(t("project.notFound"))}</h2><p>${esc(t("project.notFoundText"))}</p><br><a class="btn btn-primary" href="${pageUrl("projects")}">${esc(t("project.back"))}</a></div>`;
      return;
    }

    const title = pick(p.title);
    document.title = `${title} — Syrian Solution A2Z Electrical`;
    $("#crumbCurrent").textContent = title;

    const gallery = (p.gallery && p.gallery.length ? p.gallery : [p.cover]).filter(Boolean);
    const shown = gallery.slice(0, 5);
    const extra = gallery.length - shown.length;

    const spec = (ic, label, val, emptyKey) => `
      <div class="spec">${icon(ic)}<div><small>${esc(t(label))}</small>
        ${val ? `<span>${esc(val)}</span>` : `<span class="empty">${esc(t(emptyKey))}</span>`}</div></div>`;
    const feat = (ic, label, val) => val ? `<div class="feature">${icon(ic)}<div><small>${esc(t(label))}</small><span>${esc(val)}</span></div></div>` : "";

    root.innerHTML = `
      <section class="pd-top">
        <div class="map-box reveal"><div id="pdMap"></div></div>
        <div class="pd-info reveal">
          ${statusBadge(p)}
          <h1 class="underline">${esc(title)}</h1>
          <p>${esc(pick(p.summary))}</p>
        </div>
      </section>

      <div class="card spec-bar reveal">
        ${spec("panel", "project.type", pick(p.type), "project.type")}
        ${spec("pin", "project.location", pick(p.city), "project.location")}
        ${spec("bolt", "project.capacity", p.capacity, "project.addCapacity")}
        ${spec("layers", "project.scope", pick(p.scope), "project.addScope")}
      </div>

      <section style="padding-top:56px">
        <div class="section-head">
          <h2 class="section-title" style="display:flex;align-items:center;gap:20px">${esc(t("project.gallery"))} <span style="width:80px;height:3px;background:var(--green-dark);border-radius:3px"></span></h2>
          <button type="button" class="btn btn-outline" id="viewAll">${esc(t("project.viewAll"))} ${icon("arrow")}</button>
        </div>
        <div class="gallery reveal">
          ${shown.map((src, i) => `<button type="button" data-i="${i}" aria-label="${esc(title)} ${i + 1}">${img(src, `${title} ${i + 1}`)}${i === shown.length - 1 && extra > 0 ? `<span class="more">+${extra}</span>` : ""}</button>`).join("")}
        </div>
      </section>

      ${(p.videos && p.videos.length) ? `
      <section class="pd-videos" style="padding-top:44px">
        <div class="section-head">
          <h2 class="section-title" style="display:flex;align-items:center;gap:20px">${I18N.lang === "ar" ? "فيديوهات المشروع" : "Project Videos"} <span style="width:80px;height:3px;background:var(--green-dark);border-radius:3px"></span></h2>
        </div>
        <div class="project-videos reveal">
          ${p.videos.map(v => {
            const url = typeof v === "string" ? v : v.url;
            const vTitle = (typeof v === "object" && v.title) ? v.title : title;
            const isUpload = (typeof v === "string") || v.type === "upload";
            if (isUpload) {
              return `<div class="card video-card"><div class="video-frame"><video controls preload="metadata" playsinline><source src="${esc(url)}"></video></div>${vTitle ? `<div class="video-caption">${esc(vTitle)}</div>` : ""}</div>`;
            }
            const ytMatch = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/)([^&?/]+)/);
            const embedUrl = ytMatch ? `https://www.youtube.com/embed/${ytMatch[1]}` : url;
            return `<div class="card video-card"><div class="video-frame video-embed"><iframe loading="lazy" src="${esc(embedUrl)}" allowfullscreen></iframe></div>${vTitle ? `<div class="video-caption">${esc(vTitle)}</div>` : ""}</div>`;
          }).join("")}
        </div>
      </section>` : ""}

      <section class="pd-details">
        <div class="reveal">
          <h2 class="underline">${esc(t("project.details"))}</h2>
          <p>${esc(pick(p.description))}</p>
        </div>
        <span class="vline"></span>
        <div class="features reveal">
          ${feat("panel", "project.system", pick(p.system))}
          ${feat("bolt", "project.solution", pick(p.solution))}
          ${feat("gear", "project.scope", pick(p.scope))}
          ${feat("shield", "project.standards", pick(p.standards))}
        </div>
      </section>

      <div class="card location-bar reveal">
        <h3>${esc(t("project.locationTitle"))}</h3>
        <span class="vsep"></span>
        <span class="addr">${esc(pick(p.city))}</span>
        <a class="btn btn-primary" href="${mapsUrl(p.lat, p.lng)}" target="_blank" rel="noopener">${esc(t("project.openMaps"))} ${icon("arrowUpRight")}</a>
      </div>

      <section id="related" style="padding-bottom:80px"></section>`;

    ProjectMap.single($("#pdMap"), p.lat, p.lng, t("project.pinLabel"), 10);
    Lightbox.bind(gallery, title);
    root.querySelectorAll(".gallery [data-i]").forEach(b => b.addEventListener("click", () => Lightbox.open(+b.dataset.i)));
    $("#viewAll").addEventListener("click", () => Lightbox.open(0));

    // related
    const all = await API.getProjects();
    const others = all.filter(x => x.id !== p.id);
    const related = [...others.filter(x => x.category === p.category), ...others.filter(x => x.category !== p.category)].slice(0, 3);
    if (related.length) {
      $("#related").innerHTML = `
        <div class="section-head"><h2 class="section-title">${esc(t("project.related"))}</h2>
        <a class="link-arrow" href="projects.html">${esc(t("home.latest.all"))} ${icon("arrow")}</a></div>
        <div class="projects-grid">${related.map(projectCard).join("")}</div>`;
    }
    observeReveal();
  }

  /* ---------------- Lightbox ---------------- */
  const Lightbox = (() => {
    let imgs = [], idx = 0, el;
    function build() {
      el = document.createElement("div");
      el.className = "lightbox";
      el.innerHTML = `
        <button class="lb-btn lb-close" aria-label="Close">${icon("close")}</button>
        <button class="lb-btn lb-prev" aria-label="Previous">${icon("chevronLeft")}</button>
        <img alt="">
        <button class="lb-btn lb-next" aria-label="Next">${icon("chevronRight")}</button>
        <div class="lb-count"></div>`;
      document.body.appendChild(el);
      el.querySelector(".lb-close").onclick = close;
      el.querySelector(".lb-prev").onclick = () => go(-1);
      el.querySelector(".lb-next").onclick = () => go(1);
      el.addEventListener("click", e => { if (e.target === el) close(); });
      document.addEventListener("keydown", e => {
        if (!el.classList.contains("open")) return;
        const rtl = document.dir === "rtl";
        if (e.key === "Escape") close();
        if (e.key === "ArrowRight") go(rtl ? -1 : 1);
        if (e.key === "ArrowLeft") go(rtl ? 1 : -1);
      });
    }
    function show() {
      const im = el.querySelector("img");
      im.onerror = () => { im.onerror = null; im.src = "assets/img/placeholder.svg"; };
      im.src = imgs[idx];
      el.querySelector(".lb-count").textContent = `${idx + 1} / ${imgs.length}`;
    }
    function go(d) { idx = (idx + d + imgs.length) % imgs.length; show(); }
    function open(i) { idx = i; el.classList.add("open"); document.body.style.overflow = "hidden"; show(); }
    function close() { el.classList.remove("open"); document.body.style.overflow = ""; }
    return { bind(list, alt) { imgs = list; if (!el) build(); el.querySelector("img").alt = alt; }, open };
  })();

  /* ---------------- CONTACT ---------------- */
  function contact() {
    const c = APP_CONFIG.company || {};
    const phone = c.phone || "";
    const email = c.email || "";
    if ($("#infoPhone")) $("#infoPhone").innerHTML = phone ? `<a href="tel:${esc(phone.replace(/\s/g, ""))}" dir="ltr">${esc(phone)}</a>` : "";
    if ($("#infoEmail")) $("#infoEmail").innerHTML = email ? `<a href="mailto:${esc(email)}">${esc(email)}</a>` : "";
    if ($("#infoLocation")) $("#infoLocation").textContent = pick(c.location);
    if ($("#openMaps")) $("#openMaps").href = mapsUrl(c.lat, c.lng);

    const form = $("#enquiryForm");
    const card = $("#formCard");
    if (form && card) {
      const pre = qs("service");
      const sel = $("#f-service");
      if (sel) {
        sel.insertAdjacentHTML("beforeend",
          SERVICES.map(s => `<option value="${esc(s.id)}">${esc(svcTitle(s))}</option>`).join("") +
          `<option value="other">${esc(t("form.service.other"))}</option>`);
        if (pre) sel.value = pre;
      }

      const btn = form.querySelector("button[type=submit]");
      const rules = {
        name: v => v.trim().length >= 2 || "form.required",
        phone: v => !v.trim() ? "form.required" : (/^\+?[\d\s\-()]{7,20}$/.test(v.trim()) || "form.invalidPhone"),
      };

      function check(field) {
        const input = form.elements[field];
        if (!input) return true;
        const res = rules[field](input.value);
        const wrap = input.closest(".field");
        if (wrap) {
          wrap.classList.toggle("invalid", res !== true);
          const errEl = wrap.querySelector(".err");
          if (res !== true && errEl) errEl.textContent = t(res);
        }
        return res === true;
      }
      Object.keys(rules).forEach(f => {
        const input = form.elements[f];
        if (!input) return;
        input.addEventListener("blur", () => check(f));
        input.addEventListener("input", () => { if (input.closest(".field")?.classList.contains("invalid")) check(f); });
      });

      form.addEventListener("submit", async e => {
        e.preventDefault();
        const ok = Object.keys(rules).map(check).every(Boolean);
        if (!ok) { form.querySelector(".invalid input, .invalid select, .invalid textarea")?.focus(); return; }
        const payload = Object.fromEntries(new FormData(form).entries());
        payload.lang = I18N.lang;
        if (pre && !payload.service) payload.service = pre;
        const label = btn.innerHTML;
        btn.disabled = true;
        btn.innerHTML = esc(t("form.sending"));
        try {
          await API.sendEnquiry(payload);
          if (window.fbq) window.fbq("track", "Lead", { content_name: payload.service || "callback" });
          if (window.gtag) window.gtag("event", "generate_lead", { event_category: payload.service || "callback" });
          card.classList.add("sent");
          form.reset();
        } catch (err) {
          console.error(err);
          alert(t("form.error"));
        } finally {
          btn.disabled = false;
          btn.innerHTML = label;
        }
      });
      $("#sendAnother")?.addEventListener("click", () => card.classList.remove("sent"));
    }

    try {
      if ($("#contactMap") && window.ProjectMap) {
        ProjectMap.single($("#contactMap"), c.lat, c.lng, pick(c.location), 8);
      }
    } catch (err) {
      console.warn("Contact map init skipped:", err);
    }
  }

  /* ---------------- ABOUT ---------------- */
  function about() {
    const b = APP_CONFIG.branding || {};
    $("#aboutImg").innerHTML = img(b.about_image || SAMPLE_IMG.elec3, "");
    $("#aboutBanner").style.backgroundImage = `url('${b.about_banner || b.hero_bg || SAMPLE_IMG.dubai}')`;
    $("#aboutCtaBg").style.backgroundImage = `url('${b.cta_bg || SAMPLE_IMG.solar1}')`;
  }

  /* ---------------- Boot ---------------- */
  const PAGES = { home, projects, project, contact, about };
  document.addEventListener("DOMContentLoaded", async () => {
    await API.syncConfig();
    UI.mountLayout();
    API.bootstrapTracking();
    const fn = PAGES[document.body.dataset.page];
    if (fn) Promise.resolve(fn()).catch(err => console.error(err)).finally(observeReveal);
  });
})();
