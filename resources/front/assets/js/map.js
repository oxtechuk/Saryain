/* =========================================================
   Project map (Leaflet)
   - Hover a pin  -> preview card + onSelect(project)
   - Click a pin  -> open project details
   - Touch devices: first tap previews, second tap opens
   ========================================================= */
(function () {
  const UAE_CENTER = [24.6, 54.9];
  const UAE_BOUNDS = L.latLngBounds([22.4, 51.0], [26.6, 56.9]);
  const canHover = window.matchMedia("(hover: hover) and (pointer: fine)").matches;

  const PIN_SVG = `
    <svg viewBox="0 0 38 50" aria-hidden="true">
      <path d="M19 1.5C9.3 1.5 1.5 9.3 1.5 19c0 12.6 17.5 29.5 17.5 29.5S36.5 31.6 36.5 19C36.5 9.3 28.7 1.5 19 1.5z" fill="#7CD11B" stroke="#2DA01E" stroke-width="2"/>
      <circle cx="19" cy="19" r="7" fill="#fff"/>
    </svg>`;

  const pinIcon = () => L.divIcon({
    className: "pin-wrap",
    html: `<div class="pin">${PIN_SVG}</div>`,
    iconSize: [38, 50],
    iconAnchor: [19, 50],
    tooltipAnchor: [0, -50],
  });

  function baseMap(el, opts = {}) {
    const map = L.map(el, {
      center: UAE_CENTER,
      zoom: 7,
      minZoom: 6,
      maxBounds: UAE_BOUNDS.pad(0.4),
      scrollWheelZoom: false,          // don't hijack page scroll
      attributionControl: true,
      ...opts,
    });
    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
      maxZoom: 19,
      attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
    }).addTo(map);
    // enable wheel zoom only after the user clicks into the map
    map.on("click", () => map.scrollWheelZoom.enable());
    el.addEventListener("mouseleave", () => map.scrollWheelZoom.disable());
    return map;
  }

  function tipHtml(p) {
    const { esc, img, icon } = UI;
    return `
      <div class="tip-card">
        ${img(p.cover, I18N.pick(p.title))}
        <div class="tip-body">
          <strong>${esc(I18N.pick(p.title))}</strong>
          <span class="tip-loc">${icon("pin")} ${esc(I18N.pick(p.city))}</span>
          <span class="tip-cta">${esc(t("project.view"))} →</span>
        </div>
      </div>`;
  }

  /**
   * Interactive explorer with many project pins.
   * @returns {{map, select(id), setProjects(list)}}
   */
  function explorer(el, projects, { onSelect } = {}) {
    const map = baseMap(el);
    const layer = L.layerGroup().addTo(map);
    const markers = new Map();
    let activeId = null;

    function setActive(id) {
      markers.forEach((m, mid) => {
        const node = m.getElement();
        if (node) node.classList.toggle("active", mid === id);
        if (mid !== id) m.closeTooltip();
      });
      activeId = id;
    }

    function select(p, { openTip = true } = {}) {
      setActive(p.id);
      const m = markers.get(p.id);
      if (m && openTip) m.openTooltip();
      onSelect && onSelect(p);
    }

    function setProjects(list) {
      layer.clearLayers();
      markers.clear();
      list.filter(p => isFinite(p.lat) && isFinite(p.lng)).forEach(p => {
        const m = L.marker([p.lat, p.lng], { icon: pinIcon(), riseOnHover: true, title: I18N.pick(p.title), keyboard: true })
          .bindTooltip(tipHtml(p), { direction: "top", className: "pin-tip", opacity: 1, offset: [0, -4] })
          .addTo(layer);

        m.on("mouseover", () => { if (canHover) select(p); });
        m.on("click", () => {
          if (!canHover && activeId !== p.id) { select(p); return; }   // touch: preview first
          location.href = UI.projectUrl(p);
        });
        m.on("keypress", e => { if (e.originalEvent.key === "Enter") location.href = UI.projectUrl(p); });
        markers.set(p.id, m);
      });

      if (markers.size) {
        const b = L.latLngBounds([...markers.values()].map(m => m.getLatLng()));
        map.fitBounds(b, { padding: [60, 60], maxZoom: 10 });
      }
    }

    setProjects(projects);
    setTimeout(() => map.invalidateSize(), 200);

    return {
      map,
      setProjects,
      selectQuiet(p) { select(p, { openTip: false }); },
    };
  }

  /** Single-location map (project detail / contact) */
  function single(el, lat, lng, label, zoom = 11) {
    const map = baseMap(el, { center: [lat, lng], zoom });
    const m = L.marker([lat, lng], { icon: pinIcon() }).addTo(map);
    m.getElement() && m.getElement().classList.add("active");
    if (label) m.bindTooltip(UI.esc(label), { permanent: true, direction: "right", offset: [18, -26], className: "map-label" }).openTooltip();
    setTimeout(() => map.invalidateSize(), 200);
    return map;
  }

  window.ProjectMap = { explorer, single, canHover };
})();
