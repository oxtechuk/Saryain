# SiteKit Laravel Admin Dashboard & Portfolio API

A reusable **Laravel 13 Starter Kit (`SiteKit`)** for any **Portfolio / Project Showcase** website, built to connect seamlessly with a **React** frontend (or any SPA/HTML frontend).

## Features
- **Admin Dashboard (`/admin`)**: KPIs, 14-day traffic chart, device breakdown, top projects, enquiries inbox, and integration status.
- **Projects Portfolio CRUD (`/admin/projects`)**:
  - Bilingual (`en` / `ar`) fields matching `API.md` (`title`, `summary`, `description`, `type`, `city`, `scope`, `system`, `solution`, `standards`).
  - Interactive **Leaflet Map Picker** (click/drag to set `lat` / `lng`).
  - **Cover Image**, **Multi-Image Gallery**, and **Video Uploads** (MP4/WebM/MOV up to 100MB) + YouTube/Vimeo embeds.
- **Media & Video Library (`/admin/media`)**: Upload, preview images, play videos inline, copy public URLs for React.
- **Traffic Analytics (`/admin/analytics`)**: Built-in pageview/project-view/conversion tracker, unique visitors, referrers, UTM campaigns, devices & browsers.
- **Google & Meta Integrations (`/admin/integrations`)**:
  - Google Analytics 4 (`G-XXXXXXX`), Google Tag Manager (`GTM-XXXXXXX`), Google Search Console.
  - Meta (Facebook) Pixel ID + server-side **Meta Conversions API (CAPI)** (`Lead` event fired automatically on enquiry submission).
- **REST API (`/api/*`)** with CORS enabled:
  - `GET /api/projects` (filters: `category`, `status`, `featured=1`, `emirate`, `search`)
  - `GET /api/projects/{idOrSlug}`
  - `POST /api/enquiries`
  - `POST /api/analytics/track`
  - `GET /api/config` (returns public site info + GA4/GTM/Meta Pixel IDs for React)
  - `GET /api/media` (`?type=image|video`)

## Quick Start
```bash
cd dashboard
php artisan migrate --seed
php artisan storage:link
php artisan serve --port=8000
```
- **Admin URL**: `http://localhost:8000/admin`
- **Default Login**: `admin@sitekit.local` / `password`
- **API Base for React**: `http://localhost:8000/api`
