/* =========================================================
   Dynamic Config + API layer (100% connected to Dashboard)
   ========================================================= */

window.APP_CONFIG = {
  apiBase: window.API_BASE_URL || (location.protocol.startsWith("http") ? location.origin + "/api" : "http://localhost:8000/api"),
  branding: {
    name: "",
    name_ar: "",
    sub: "",
    logo_url: "assets/img/logo.svg",
    logo_full_width: false,
    hero_bg: "",
    cta_bg: "",
    about_image: "",
  },
  texts: {},
  home: null,
  company: {
    phone: "",
    whatsapp: "",
    email: "",
    location: { en: "", ar: "" },
    lat: 25.2048,
    lng: 55.2708,
  }
};

(function () {
  window.SAMPLE_IMG = {
    solar1: "assets/img/placeholder.svg",
    solar2: "assets/img/placeholder.svg",
    solar3: "assets/img/placeholder.svg",
    dubai: "assets/img/placeholder.svg",
  };

  window.SERVICES = [];

  /* ---------- API ---------- */
  const base = () => (window.APP_CONFIG.apiBase || "").replace(/\/$/, "");

  async function http(path, opts = {}) {
    const res = await fetch(base() + path, {
      headers: { "Accept": "application/json", ...(opts.body ? { "Content-Type": "application/json" } : {}) },
      ...opts,
    });
    if (!res.ok) throw new Error("HTTP " + res.status);
    const json = await res.json();
    return json && json.data !== undefined ? json.data : json;
  }

  window.API = {
    async getProjects(params = {}) {
      if (Array.isArray(window.__INITIAL_PROJECTS__) && !params.status && !params.emirate && !params.search) {
        let list = window.__INITIAL_PROJECTS__;
        if (params.category) list = list.filter(p => p.category === params.category);
        if (params.featured) list = list.filter(p => p.featured);
        return list;
      }
      if (!base()) return [];
      const q = new URLSearchParams();
      if (params.category) q.set("category", params.category);
      if (params.featured) q.set("featured", "1");
      return http("/projects" + (q.toString() ? "?" + q : ""));
    },

    async getProject(idOrSlug) {
      if (!base()) return null;
      return http("/projects/" + encodeURIComponent(idOrSlug));
    },

    async sendEnquiry(payload) {
      if (!base()) throw new Error("API base not configured");
      return http("/enquiries", { method: "POST", body: JSON.stringify(payload) });
    },

    async getConfig() {
      if (window.__INITIAL_CONFIG__) return window.__INITIAL_CONFIG__;
      if (!base()) return null;
      return http("/config");
    },

    async trackEvent(payload, useBeacon = false) {
      if (!base()) return null;
      const url = base() + "/analytics/track";
      const body = JSON.stringify(payload);
      if (useBeacon) {
        try {
          if (navigator.sendBeacon) {
            const blob = new Blob([body], { type: "application/json" });
            if (navigator.sendBeacon(url, blob)) return true;
          }
          fetch(url, {
            method: "POST",
            headers: { "Accept": "application/json", "Content-Type": "application/json" },
            body,
            keepalive: true,
          }).catch(() => {});
          return true;
        } catch (e) {
          return null;
        }
      }
      try {
        return await http("/analytics/track", { method: "POST", body });
      } catch (e) {
        return null;
      }
    },

    getSessionContext() {
      let sid = "";
      let ref = document.referrer || null;
      let utm_source = null, utm_medium = null, utm_campaign = null;
      const sp = new URLSearchParams(location.search);
      try {
        sid = sessionStorage.getItem("sk_sid") || "";
        if (!sid) {
          sid = (crypto.randomUUID ? crypto.randomUUID() : Math.random().toString(36).slice(2)) + "-" + Date.now();
          sessionStorage.setItem("sk_sid", sid);
        }
        if (sp.get("utm_source")) sessionStorage.setItem("sk_utm_source", sp.get("utm_source"));
        if (sp.get("utm_medium")) sessionStorage.setItem("sk_utm_medium", sp.get("utm_medium"));
        if (sp.get("utm_campaign")) sessionStorage.setItem("sk_utm_campaign", sp.get("utm_campaign"));
        if (ref && !ref.includes(location.host) && !sessionStorage.getItem("sk_init_ref")) {
          sessionStorage.setItem("sk_init_ref", ref);
        }
        utm_source = sp.get("utm_source") || sessionStorage.getItem("sk_utm_source") || null;
        utm_medium = sp.get("utm_medium") || sessionStorage.getItem("sk_utm_medium") || null;
        utm_campaign = sp.get("utm_campaign") || sessionStorage.getItem("sk_utm_campaign") || null;
        ref = (ref && !ref.includes(location.host)) ? ref : (sessionStorage.getItem("sk_init_ref") || ref || null);
      } catch (e) {}
      const pathMatch = location.pathname.match(/\/projects\/([^/]+)\/?$/);
      const slug = sp.get("id") || (pathMatch ? decodeURIComponent(pathMatch[1]) : null);
      return {
        sid,
        slug,
        referrer: ref,
        utm_source,
        utm_medium,
        utm_campaign,
        lang: (window.I18N && I18N.lang) || "en",
      };
    },

    trackWhatsAppClick(extraPath) {
      const ctx = API.getSessionContext();
      return API.trackEvent({
        event_type: "whatsapp_click",
        path: extraPath || (location.pathname + location.search),
        project_slug: ctx.slug,
        session_id: ctx.sid,
        referrer: ctx.referrer,
        utm_source: ctx.utm_source,
        utm_medium: ctx.utm_medium,
        utm_campaign: ctx.utm_campaign,
        lang: ctx.lang,
      }, true);
    },

    async syncConfig() {
      if (!base()) return null;
      try {
        const cfg = await API.getConfig();
        if (!cfg) return null;

        if (cfg.site) {
          const s = cfg.site;
          window.APP_CONFIG.branding = {
            name: s.name || "",
            name_ar: s.name_ar || s.name || "",
            sub: s.brand_sub || "",
            logo_url: s.logo_url || "assets/img/logo.svg",
            logo_full_width: Boolean(s.logo_full_width && s.logo_url),
            hero_bg: s.hero_bg || "",
            cta_bg: s.cta_bg || "",
            about_image: s.about_image || "",
          };
          window.APP_CONFIG.texts = s.texts || {};
          if (s.contact_phone) window.APP_CONFIG.company.phone = s.contact_phone;
          if (s.whatsapp) window.APP_CONFIG.company.whatsapp = s.whatsapp;
          if (s.contact_email) window.APP_CONFIG.company.email = s.contact_email;
          if (s.location) window.APP_CONFIG.company.location = s.location;
          if (s.lat != null) window.APP_CONFIG.company.lat = s.lat;
          if (s.lng != null) window.APP_CONFIG.company.lng = s.lng;
        }

        if (cfg.home) {
          window.APP_CONFIG.home = cfg.home;
          if (window.I18N && I18N.dict) {
            const ht = cfg.home.texts || {};
            const map = {
              "hero.title": ht.hero_title,
              "hero.tagline": ht.hero_tagline,
              "hero.services": ht.hero_btn1,
              "hero.projects": ht.hero_btn2,
              "home.svc.eyebrow": ht.svc_eyebrow,
              "home.svc.title": ht.svc_title,
              "home.svc.text": ht.svc_text,
              "home.map.eyebrow": ht.map_eyebrow,
              "home.map.title": ht.map_title,
              "home.latest.eyebrow": ht.latest_eyebrow,
              "home.latest.title": ht.latest_title,
              "home.latest.all": ht.latest_all,
              "home.faq.eyebrow": ht.faq_eyebrow,
              "home.faq.title": ht.faq_title,
              "cta.title": ht.cta_title,
              "cta.text": ht.cta_text,
              "cta.btn": ht.cta_btn,
            };
            Object.entries(map).forEach(([k, pair]) => {
              if (!pair) return;
              if (pair.en) I18N.dict.en[k] = pair.en;
              if (pair.ar) I18N.dict.ar[k] = pair.ar;
            });
            const st = cfg.home.stats || [];
            const stKeys = ["stats.solar", "stats.electrical", "stats.uae.sub", "stats.a2z.sub"];
            stKeys.forEach((k, idx) => {
              if (st[idx]) {
                if (st[idx].label_en) I18N.dict.en[k] = st[idx].label_en;
                if (st[idx].label_ar) I18N.dict.ar[k] = st[idx].label_ar;
              }
            });
            if (st[2]) {
              if (st[2].value_en) I18N.dict.en["stats.uae"] = st[2].value_en;
              if (st[2].value_ar) I18N.dict.ar["stats.uae"] = st[2].value_ar;
            }
          }
        }

        if (Array.isArray(cfg.services)) {
          window.SERVICES = cfg.services.map(svc => ({
            id: svc.id || svc.slug,
            icon: svc.icon || "sun",
            title: svc.title,
            description: svc.description,
            image: svc.image || "assets/img/placeholder.svg",
          }));
        }

        // Inject Google & Meta integrations
        const g = cfg.integrations && cfg.integrations.google;
        if (g && g.search_console_meta && !document.querySelector('meta[name="google-site-verification"]')) {
          const meta = document.createElement("meta");
          meta.name = "google-site-verification";
          meta.content = g.search_console_meta;
          document.head.appendChild(meta);
        }
        if (g && g.ga4_measurement_id && !window.gtag) {
          const s = document.createElement("script");
          s.async = true;
          s.src = `https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(g.ga4_measurement_id)}`;
          document.head.appendChild(s);
          window.dataLayer = window.dataLayer || [];
          window.gtag = function () { window.dataLayer.push(arguments); };
          window.gtag("js", new Date());
          window.gtag("config", g.ga4_measurement_id);
        }
        if (g && g.gtm_container_id && !window._gtmLoaded) {
          window._gtmLoaded = true;
          (function (w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({ "gtm.start": new Date().getTime(), event: "gtm.js" });
            const f = d.getElementsByTagName(s)[0], j = d.createElement(s);
            j.async = true;
            j.src = "https://www.googletagmanager.com/gtm.js?id=" + i;
            f.parentNode.insertBefore(j, f);
          })(window, document, "script", "dataLayer", g.gtm_container_id);
        }
        const m = cfg.integrations && cfg.integrations.meta;
        if (m && m.pixel_id && !window.fbq) {
          !function (f, b, e, v, n, t, s) {
            if (f.fbq) return;
            n = f.fbq = function () { n.callMethod ? n.callMethod.apply(n, arguments) : n.queue.push(arguments); };
            if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = "2.0";
            n.queue = []; t = b.createElement(e); t.async = !0; t.src = v;
            s = b.getElementsByTagName(e)[0]; s.parentNode.insertBefore(t, s);
          }(window, document, "script", "https://connect.facebook.net/en_US/fbevents.js");
          window.fbq("init", m.pixel_id);
          window.fbq("track", "PageView");
        }
        return cfg;
      } catch (e) {
        console.warn("Config sync skipped:", e);
        return null;
      }
    },

    async bootstrapTracking() {
      if (!base()) return;
      const ctx = API.getSessionContext();
      API.trackEvent({
        event_type: ctx.slug ? "project_view" : "pageview",
        path: location.pathname + location.search,
        project_slug: ctx.slug,
        session_id: ctx.sid,
        referrer: ctx.referrer,
        utm_source: ctx.utm_source,
        utm_medium: ctx.utm_medium,
        utm_campaign: ctx.utm_campaign,
        lang: ctx.lang,
      });
    },
  };
})();
