# Syrian Solution — Frontend ↔ Backend contract

الفرونت حالياً بيقرأ بيانات تجريبية من `assets/js/data.js`.
لما الباك إند يجهز، غيّر سطر واحد بس في `assets/js/data.js`:

```js
window.APP_CONFIG = {
  apiBase: "http://localhost/Saryian/api",   // أو رابط السيرفر
  ...
}
```

All responses are JSON. Either a raw value or a `{ "data": ... }` wrapper is accepted.
Enable CORS if the API runs on a different origin.

---

## 1. `GET /projects`

Optional query params: `category` (`solar` | `electrical` | `maintenance`), `featured=1`.

Returns an array of **Project** objects (shape below). Used by the home map, the latest projects grid and the projects page.

## 2. `GET /projects/{id-or-slug}`

Returns one **Project**. Return HTTP 404 if it doesn't exist (the page shows "Project not found").

## 3. `POST /enquiries`

Body sent by the contact form:

```json
{
  "name": "Ahmed Ali",
  "email": "ahmed@company.com",
  "phone": "+971 50 000 0000",
  "service": "solar",          // solar | electrical | maintenance | other
  "details": "We need a 200 kWp rooftop system...",
  "lang": "en"
}
```

Return any 2xx JSON (e.g. `{ "ok": true }`). A non-2xx status shows an error to the user.

---

## Project object

Every text field the visitor reads is bilingual: `{ "en": "...", "ar": "..." }`.

| Field | Type | Required | Notes |
|---|---|---|---|
| `id` | number | ✓ | |
| `slug` | string | | used in URLs: `project.html?id=<slug or id>` |
| `category` | `solar` \| `electrical` \| `maintenance` | ✓ | filters + tag on cards |
| `status` | `completed` \| `ongoing` | ✓ | badge |
| `featured` | boolean | | shown in "Our Latest Projects" on home (max 6) |
| `year` | number | | |
| `title` | i18n | ✓ | |
| `summary` | i18n | ✓ | short text (map panel, hero of details page) |
| `description` | i18n | ✓ | "Project Details" section |
| `type` | i18n | | e.g. Rooftop solar |
| `city` | i18n | ✓ | e.g. Business Bay, Dubai |
| `emirate` | string | | dubai, abu-dhabi, sharjah, ajman, uaq, rak, fujairah |
| `lat`, `lng` | number | ✓ | **pin on the map** — pick it in the dashboard |
| `capacity` | string | | e.g. `450 kWp` — empty shows "Add project capacity" |
| `scope` | i18n | | |
| `system` | i18n | | feature block |
| `solution` | i18n | | feature block |
| `standards` | i18n | | feature block |
| `cover` | URL | ✓ | card / map hover image |
| `gallery` | URL[] | | first 5 shown, all in the lightbox |

### Dashboard tips
- Use a map picker (Leaflet + click to set `lat/lng`) so pins are accurate.
- Store images as absolute URLs (or paths relative to the site root).
- Recommended image size: cover 1400×800, gallery 1600px wide, JPG/WebP.
