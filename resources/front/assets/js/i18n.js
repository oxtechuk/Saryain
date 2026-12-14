/* =========================================================
   i18n — English / Arabic dictionary + language switching
   ========================================================= */
(function () {
  const DICT = {
    en: {
      "brand.name": "Syrian Solution",
      "brand.sub": "A2Z ELECTRICAL",
      "nav.services": "Services",
      "nav.projects": "Projects",
      "nav.about": "About",
      "nav.contact": "Contact",
      "nav.contactUs": "Contact Us",
      "nav.home": "Home",

      "svc.solar": "Solar Solutions",
      "svc.electrical": "Electrical Works",
      "svc.maintenance": "Maintenance",
      "svc.solar.desc": "Design, supply and installation of high-performance solar systems for residential, commercial and industrial needs.",
      "svc.electrical.desc": "Complete electrical solutions including installation, distribution, upgrade and integration to the highest standards.",
      "svc.maintenance.desc": "Proactive and reliable maintenance services to ensure optimal performance, safety and long-term efficiency.",
      "svc.explore": "Explore service",

      "hero.title": "Solar & Electrical Solutions",
      "hero.tagline": "Integrated solar and electrical solutions for a more sustainable UAE.",
      "hero.services": "Our Services",
      "hero.projects": "View Projects",

      "stats.solar": "Solar installations",
      "stats.electrical": "Electrical projects",
      "stats.uae": "UAE-Wide",
      "stats.uae.sub": "Project delivery",
      "stats.a2z.sub": "End-to-end solutions",

      "home.svc.eyebrow": "Our Services",
      "home.svc.title": "Complete Energy & Electrical Solutions",
      "home.svc.text": "From solar power to full-scale electrical works and ongoing maintenance, we deliver reliable, efficient and future-ready solutions across the UAE.",

      "home.map.eyebrow": "Project Map",
      "home.map.title": "Our Projects Across the UAE",
      "home.map.hint": "Hover a pin to preview · Click to open",
      "home.map.hintTouch": "Tap a pin to preview · Tap again to open",

      "home.latest.eyebrow": "Featured Projects",
      "home.latest.title": "Our Latest Projects",
      "home.latest.all": "View all projects",
      "home.faq.eyebrow": "Common Questions",
      "home.faq.title": "Frequently Asked Questions About Solar & Electrical in the UAE",

      "cta.title": "Let's Build a Sustainable Future Together",
      "cta.text": "Discuss your solar or electrical project with our expert team.",
      "cta.btn": "Contact us today",

      "footer.ourCompany": "Our Company",
      "footer.approach": "Our Approach",
      "footer.featured": "Featured Projects",
      "footer.all": "All Projects",
      "footer.rights": "All rights reserved.",

      "status.completed": "Project complete",
      "status.ongoing": "In progress",
      "project.view": "View project",
      "project.type": "Project type",
      "project.location": "Location",
      "project.capacity": "Capacity",
      "project.scope": "Scope",
      "project.addCapacity": "Add project capacity",
      "project.addScope": "Add project scope",
      "project.gallery": "Project Gallery",
      "project.viewAll": "View all photos",
      "project.details": "Project Details",
      "project.system": "System",
      "project.solution": "Solution",
      "project.standards": "Standards",
      "project.locationTitle": "Project location",
      "project.openMaps": "Open in maps",
      "project.related": "More Projects",
      "project.notFound": "Project not found",
      "project.notFoundText": "The project you are looking for may have been moved or removed.",
      "project.back": "Back to projects",
      "project.pinLabel": "Project location",

      "projects.title": "Our Projects",
      "projects.lead": "Explore the solar and electrical projects we have delivered across the United Arab Emirates.",
      "projects.all": "All",
      "projects.empty": "No projects in this category yet.",

      "contact.title": "Contact our team",
      "contact.lead": "Get in touch with our team to discuss your solar or electrical project, request a quote, or get expert support.",
      "contact.getInTouch": "Get in touch",
      "contact.phone": "Phone",
      "contact.email": "Email",
      "contact.location": "Location",
      "contact.uae": "United Arab Emirates",
      "contact.enquiry": "Send an enquiry",
      "form.name": "Full name",
      "form.name.ph": "Enter your full name",
      "form.email": "Work email",
      "form.email.ph": "Enter your work email",
      "form.phone": "Phone",
      "form.phone.ph": "Enter your phone number",
      "form.service": "Service required",
      "form.service.ph": "Select a service",
      "form.service.other": "Other",
      "form.details": "Project details",
      "form.details.ph": "Tell us about your project, requirements, or any specific questions...",
      "form.send": "Send enquiry",
      "form.sending": "Sending...",
      "form.required": "This field is required.",
      "form.invalidEmail": "Please enter a valid email address.",
      "form.invalidPhone": "Please enter a valid phone number.",
      "form.success.title": "Thank you!",
      "form.success.text": "Your enquiry has been sent. Our team will get back to you shortly.",
      "form.success.again": "Send another enquiry",
      "form.error": "Something went wrong. Please try again.",

      "about.title": "About Syrian Solution",
      "about.lead": "Integrated solar and electrical solutions for homes and businesses across the UAE.",
      "about.overview.title": "Company overview",
      "about.overview.p1": "Syrian Solution A2Z Electrical is a UAE-based company providing integrated solar and electrical solutions for homes and businesses across the Emirates.",
      "about.overview.p2": "We design, supply, and implement practical, efficient, and reliable solar and electrical systems tailored to each project's needs, with a focus on safety, quality, and long-term performance.",
      "about.mission": "Our Mission",
      "about.mission.d": "To deliver safe, high-quality, and efficient solar and electrical solutions that meet the real needs of our customers in the UAE.",
      "about.vision": "Our Vision",
      "about.vision.d": "To be a trusted partner for solar and electrical solutions in the UAE, known for quality, reliability, and customer-focused service.",
      "about.values.title": "Our Values",
      "about.v1": "Reliability", "about.v1.d": "Dependable solutions and professional execution you can count on.",
      "about.v2": "Quality", "about.v2.d": "High standards in design, materials, and installation for lasting performance.",
      "about.v3": "Long-term Support", "about.v3.d": "Ongoing assistance and maintenance to keep your systems running smoothly.",
      "about.approach.title": "How We Work",
      "about.s1": "Understand", "about.s1.d": "We listen to your needs, assess the site, and define the right solution.",
      "about.s2": "Plan", "about.s2.d": "We design a practical, efficient, and safe system tailored to your project.",
      "about.s3": "Deliver", "about.s3.d": "We supply and install with professional execution and quality control.",
      "about.s4": "Support", "about.s4.d": "We provide ongoing assistance and maintenance for lasting performance.",
      "about.cta.title": "Get in touch about your project",
      "about.cta.text": "Discuss your solar or electrical needs with our team, and we'll get back to you as soon as possible.",
      "about.cta.btn": "Contact Us"
    },
    ar: {
      "brand.name": "Syrian Solution",
      "brand.sub": "A2Z ELECTRICAL",
      "nav.services": "خدماتنا",
      "nav.projects": "المشاريع",
      "nav.about": "من نحن",
      "nav.contact": "تواصل",
      "nav.contactUs": "تواصل معنا",
      "nav.home": "الرئيسية",

      "svc.solar": "حلول الطاقة الشمسية",
      "svc.electrical": "الأعمال الكهربائية",
      "svc.maintenance": "الصيانة",
      "svc.solar.desc": "تصميم وتوريد وتركيب أنظمة طاقة شمسية عالية الأداء للاحتياجات السكنية والتجارية والصناعية.",
      "svc.electrical.desc": "حلول كهربائية متكاملة تشمل التركيب والتوزيع والتحديث والدمج وفق أعلى المعايير.",
      "svc.maintenance.desc": "خدمات صيانة استباقية وموثوقة لضمان الأداء الأمثل والسلامة والكفاءة على المدى الطويل.",
      "svc.explore": "استكشف الخدمة",

      "hero.title": "حلول الطاقة الشمسية والكهرباء",
      "hero.tagline": "حلول متكاملة للطاقة الشمسية والكهرباء من أجل إمارات أكثر استدامة.",
      "hero.services": "خدماتنا",
      "hero.projects": "شاهد المشاريع",

      "stats.solar": "تركيب طاقة شمسية",
      "stats.electrical": "مشروع كهربائي",
      "stats.uae": "جميع الإمارات",
      "stats.uae.sub": "تنفيذ المشاريع",
      "stats.a2z.sub": "حلول متكاملة",

      "home.svc.eyebrow": "خدماتنا",
      "home.svc.title": "حلول متكاملة للطاقة والكهرباء",
      "home.svc.text": "من الطاقة الشمسية إلى الأعمال الكهربائية الشاملة والصيانة المستمرة، نقدم حلولاً موثوقة وفعالة وجاهزة للمستقبل في جميع أنحاء الإمارات.",

      "home.map.eyebrow": "خريطة المشاريع",
      "home.map.title": "مشاريعنا في أنحاء الإمارات",
      "home.map.hint": "مرّر على الدبوس للمعاينة · اضغط للفتح",
      "home.map.hintTouch": "اضغط على الدبوس للمعاينة · اضغط مرة أخرى للفتح",

      "home.latest.eyebrow": "مشاريع مميزة",
      "home.latest.title": "أحدث مشاريعنا",
      "home.latest.all": "كل المشاريع",
      "home.faq.eyebrow": "أسئلة شائعة",
      "home.faq.title": "الأسئلة الشائعة حول الطاقة الشمسية والأعمال الكهربائية في الإمارات",

      "cta.title": "لنبنِ معاً مستقبلاً مستداماً",
      "cta.text": "ناقش مشروع الطاقة الشمسية أو الكهرباء مع فريق خبرائنا.",
      "cta.btn": "تواصل معنا اليوم",

      "footer.ourCompany": "شركتنا",
      "footer.approach": "منهجنا",
      "footer.featured": "مشاريع مميزة",
      "footer.all": "كل المشاريع",
      "footer.rights": "جميع الحقوق محفوظة.",

      "status.completed": "مشروع مكتمل",
      "status.ongoing": "قيد التنفيذ",
      "project.view": "عرض المشروع",
      "project.type": "نوع المشروع",
      "project.location": "الموقع",
      "project.capacity": "القدرة",
      "project.scope": "نطاق العمل",
      "project.addCapacity": "أضف قدرة المشروع",
      "project.addScope": "أضف نطاق المشروع",
      "project.gallery": "معرض المشروع",
      "project.viewAll": "عرض كل الصور",
      "project.details": "تفاصيل المشروع",
      "project.system": "النظام",
      "project.solution": "الحل",
      "project.standards": "المعايير",
      "project.locationTitle": "موقع المشروع",
      "project.openMaps": "افتح في الخرائط",
      "project.related": "مشاريع أخرى",
      "project.notFound": "المشروع غير موجود",
      "project.notFoundText": "ربما تم نقل المشروع الذي تبحث عنه أو حذفه.",
      "project.back": "العودة للمشاريع",
      "project.pinLabel": "موقع المشروع",

      "projects.title": "مشاريعنا",
      "projects.lead": "استكشف مشاريع الطاقة الشمسية والكهرباء التي نفذناها في دولة الإمارات العربية المتحدة.",
      "projects.all": "الكل",
      "projects.empty": "لا توجد مشاريع في هذا التصنيف بعد.",

      "contact.title": "تواصل مع فريقنا",
      "contact.lead": "تواصل مع فريقنا لمناقشة مشروع الطاقة الشمسية أو الكهرباء، أو طلب عرض سعر، أو الحصول على دعم متخصص.",
      "contact.getInTouch": "ابقَ على تواصل",
      "contact.phone": "الهاتف",
      "contact.email": "البريد الإلكتروني",
      "contact.location": "الموقع",
      "contact.uae": "الإمارات العربية المتحدة",
      "contact.enquiry": "أرسل استفسارك",
      "form.name": "الاسم الكامل",
      "form.name.ph": "أدخل اسمك الكامل",
      "form.email": "البريد الإلكتروني للعمل",
      "form.email.ph": "أدخل بريدك الإلكتروني",
      "form.phone": "الهاتف",
      "form.phone.ph": "أدخل رقم هاتفك",
      "form.service": "الخدمة المطلوبة",
      "form.service.ph": "اختر خدمة",
      "form.service.other": "أخرى",
      "form.details": "تفاصيل المشروع",
      "form.details.ph": "أخبرنا عن مشروعك أو متطلباتك أو أي أسئلة محددة...",
      "form.send": "إرسال الاستفسار",
      "form.sending": "جارٍ الإرسال...",
      "form.required": "هذا الحقل مطلوب.",
      "form.invalidEmail": "يرجى إدخال بريد إلكتروني صحيح.",
      "form.invalidPhone": "يرجى إدخال رقم هاتف صحيح.",
      "form.success.title": "شكراً لك!",
      "form.success.text": "تم إرسال استفسارك. سيتواصل معك فريقنا قريباً.",
      "form.success.again": "إرسال استفسار آخر",
      "form.error": "حدث خطأ ما. يرجى المحاولة مرة أخرى.",

      "about.title": "عن Syrian Solution",
      "about.lead": "حلول متكاملة للطاقة الشمسية والكهرباء للمنازل والشركات في جميع أنحاء الإمارات.",
      "about.overview.title": "نبذة عن الشركة",
      "about.overview.p1": "Syrian Solution A2Z Electrical شركة مقرها الإمارات تقدم حلولاً متكاملة للطاقة الشمسية والكهرباء للمنازل والشركات في جميع أنحاء الدولة.",
      "about.overview.p2": "نصمم ونورد وننفذ أنظمة طاقة شمسية وكهرباء عملية وفعالة وموثوقة مصممة حسب احتياجات كل مشروع، مع التركيز على السلامة والجودة والأداء طويل الأمد.",
      "about.mission": "رسالتنا",
      "about.mission.d": "تقديم حلول طاقة شمسية وكهرباء آمنة وعالية الجودة وفعالة تلبي الاحتياجات الحقيقية لعملائنا في الإمارات.",
      "about.vision": "رؤيتنا",
      "about.vision.d": "أن نكون شريكاً موثوقاً لحلول الطاقة الشمسية والكهرباء في الإمارات، معروفين بالجودة والموثوقية والخدمة التي تضع العميل أولاً.",
      "about.values.title": "قيمنا",
      "about.v1": "الموثوقية", "about.v1.d": "حلول يُعتمد عليها وتنفيذ احترافي يمكنك الوثوق به.",
      "about.v2": "الجودة", "about.v2.d": "معايير عالية في التصميم والمواد والتركيب لأداء يدوم.",
      "about.v3": "دعم طويل الأمد", "about.v3.d": "مساندة وصيانة مستمرة لتبقى أنظمتك تعمل بسلاسة.",
      "about.approach.title": "كيف نعمل",
      "about.s1": "نفهم", "about.s1.d": "نستمع لاحتياجاتك ونعاين الموقع ونحدد الحل المناسب.",
      "about.s2": "نخطط", "about.s2.d": "نصمم نظاماً عملياً وفعالاً وآمناً مخصصاً لمشروعك.",
      "about.s3": "ننفذ", "about.s3.d": "نورد ونركب بتنفيذ احترافي ورقابة على الجودة.",
      "about.s4": "ندعم", "about.s4.d": "نقدم المساندة والصيانة المستمرة لأداء يدوم.",
      "about.cta.title": "تواصل معنا بخصوص مشروعك",
      "about.cta.text": "ناقش احتياجاتك في الطاقة الشمسية أو الكهرباء مع فريقنا، وسنعود إليك في أقرب وقت ممكن.",
      "about.cta.btn": "تواصل معنا"
    }
  };

  const STORAGE_KEY = "ss_lang";

  function readLang() {
    try {
      const q = new URLSearchParams(location.search).get("lang");
      if (q === "en" || q === "ar") return q;
      const s = localStorage.getItem(STORAGE_KEY);
      if (s === "en" || s === "ar") return s;
    } catch (e) {}
    return "en";
  }

  const I18N = {
    lang: readLang(),
    dict: DICT,
    /** Translate a UI key */
    t(key) { return (DICT[I18N.lang] && DICT[I18N.lang][key]) || DICT.en[key] || key; },
    /** Pick the right language from a {en, ar} object coming from the API */
    pick(v) {
      if (v == null) return "";
      if (typeof v === "string" || typeof v === "number") return String(v);
      return v[I18N.lang] || v.en || v.ar || "";
    },
    apply(root) {
      root = root || document;
      root.querySelectorAll("[data-i18n]").forEach(el => { el.textContent = I18N.t(el.dataset.i18n); });
      root.querySelectorAll("[data-i18n-ph]").forEach(el => { el.setAttribute("placeholder", I18N.t(el.dataset.i18nPh)); });
      root.querySelectorAll("[data-i18n-aria]").forEach(el => { el.setAttribute("aria-label", I18N.t(el.dataset.i18nAria)); });
    },
    setLang(lang) {
      if (lang === I18N.lang) return;
      try { localStorage.setItem(STORAGE_KEY, lang); } catch (e) {}
      const u = new URL(location.href);
      u.searchParams.set("lang", lang);   // also works if storage is blocked
      location.href = u.toString();
    }
  };

  document.documentElement.lang = I18N.lang;
  document.documentElement.dir = I18N.lang === "ar" ? "rtl" : "ltr";

  window.I18N = I18N;
  window.t = I18N.t;
})();
