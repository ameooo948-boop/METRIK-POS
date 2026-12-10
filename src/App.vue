<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import portrait from './assets/amr-portrait.png'

const locale = ref('en')
const menuOpen = ref(false)
const activeSection = ref('home')
const projectFilter = ref('all')
const year = new Date().getFullYear()
const isArabic = computed(() => locale.value === 'ar')
const dir = computed(() => isArabic.value ? 'rtl' : 'ltr')

const copy = {
  en: {
    nav: { about: 'About', skills: 'Skills', projects: 'Projects', education: 'Background', contact: 'Contact' },
    language: 'العربية', resume: 'Download CV',
    hero: {
      status: 'OPEN TO JUNIOR BACKEND OPPORTUNITIES', eyebrow: "HELLO, I'M AMR WAEL",
      titleA: 'Building the', highlight: 'logic', titleB: 'behind useful digital products.',
      intro: 'Junior Backend Developer focused on PHP, Laravel, and MySQL. I build maintainable backend systems with clear architecture, practical testing, and thoughtful performance.',
      primary: 'Explore projects', secondary: 'View résumé', location: 'Mansoura, Egypt', focus: 'CURRENT FOCUS', focusTitle: 'Backend engineering', focusSub: 'Learning · Building · Improving', badgeOne: 'Clean architecture', badgeOneSub: 'Clear boundaries', badgeTwo: 'Reliable workflows', badgeTwoSub: 'Built with care', scroll: 'SCROLL TO EXPLORE',
      metricProjects: 'Practical projects', metricStack: 'Core stack', metricApproach: 'Approach'
    },
    about: {
      overline: '01 / ABOUT ME', titleA: 'Curious mind.', titleB: 'Structured thinking.',
      lead: 'I turn product requirements into', leadHighlight: 'clear, dependable backend logic.',
      body: 'I’m an Information Systems student building hands-on experience through Laravel applications. I care about readable code, sound data relationships, validation, testing, and choosing solutions that make an application easier to maintain.',
      link: 'Let’s build something useful', cards: [
        { title: 'Maintainable by design', text: 'Services, repositories, DTOs, and clear responsibilities help keep application logic testable.' },
        { title: 'Performance aware', text: 'Eager loading, query review, withCount, and caching applied where they make sense.' },
        { title: 'Learn by shipping', text: 'Building real project flows, debugging edge cases, and improving from test results.' }
      ]
    },
    skills: {
      overline: '02 / TOOLKIT', titleA: 'A practical', titleB: 'backend toolkit.', subtitle: 'Tools and patterns I use to build, test, and maintain web applications.', groups: [
        { title: 'Backend development', items: ['PHP', 'Laravel', 'RESTful APIs', 'Authentication & authorization', 'Form Requests'] },
        { title: 'Architecture & design', items: ['SOLID principles', 'Service layer', 'Repository pattern', 'DTOs', 'Dependency injection'] },
        { title: 'Data & performance', items: ['MySQL', 'Eloquent ORM', 'Database relationships', 'Eager loading', 'N+1 optimization', 'Caching'] },
        { title: 'Delivery & tooling', items: ['Feature testing', 'Queues & jobs', 'Events & listeners', 'Git / GitHub', 'Vue 3', 'Inertia.js'] }
      ], stack: 'CORE STACK'
    },
    projects: {
      overline: '03 / SELECTED WORK', titleA: 'Projects with', titleB: 'purpose behind them.', subtitle: 'Real implementation work, from commerce and client delivery to an offline-capable POS platform.', filters: { all: 'All projects', saas: 'SaaS / POS', ecommerce: 'E-commerce', client: 'Client work', web: 'Websites' },
      site: 'Live website', github: 'GitHub repository', client: 'Client page', sourcePrivate: 'Source not public', featured: 'FEATURED PROJECT',
      detailsLabel: 'PROJECT HIGHLIGHTS', note: 'Public repositories are linked where available. Client source code is not presented as a public repository.'
    },
    education: {
      overline: '04 / BACKGROUND', titleA: 'Learning today.', titleB: 'Building for tomorrow.', label: 'EDUCATION', school: 'Higher Institute for Marketing, Commerce & Information Systems (MCI)', degree: 'Information Systems · Second-year student', location: 'Cairo, Egypt', current: 'CURRENTLY STUDYING', languages: 'LANGUAGES', arabic: 'Arabic', native: 'Native', english: 'English', intermediate: 'Intermediate'
    },
    contact: {
      overline: 'LET’S CONNECT', titleA: 'Have an opportunity', titleB: 'or a useful problem to solve?', body: 'I’m interested in junior PHP/Laravel roles where I can contribute, learn with a team, and build reliable software.', button: 'Get in touch', statusLabel: 'CURRENT STATUS', status: 'Open to opportunities', specLabel: 'SPECIALIZATION', spec: 'Backend development', locationLabel: 'LOCATION', location: 'Mansoura, Egypt', email: 'Email', github: 'GitHub profile', instagram: 'Instagram'
    },
    footer: 'Designed with care. Built to keep improving.', toast: 'Language updated'
  },
  ar: {
    nav: { about: 'نبذة عني', skills: 'المهارات', projects: 'المشاريع', education: 'التعليم', contact: 'تواصل' },
    language: 'English', resume: 'تحميل السيرة الذاتية',
    hero: {
      status: 'متاح لفرص Junior Backend Developer', eyebrow: 'أهلًا، أنا عمرو وائل',
      titleA: 'أبني', highlight: 'المنطق', titleB: 'اللي ورا المنتجات الرقمية المفيدة.',
      intro: 'مطور Backend مبتدئ أركز على PHP وLaravel وMySQL. أبني أنظمة خلفية قابلة للصيانة بهندسة واضحة واختبارات عملية واهتمام بالأداء.',
      primary: 'استكشف المشاريع', secondary: 'عرض السيرة الذاتية', location: 'المنصورة، مصر', focus: 'مجال التركيز الحالي', focusTitle: 'تطوير الأنظمة الخلفية', focusSub: 'تعلّم · بناء · تحسين', badgeOne: 'هندسة واضحة', badgeOneSub: 'مسؤوليات منظمة', badgeTwo: 'تدفقات موثوقة', badgeTwoSub: 'تنفيذ باهتمام', scroll: 'مرّر لاستكشاف الموقع',
      metricProjects: 'مشاريع عملية', metricStack: 'التقنيات الأساسية', metricApproach: 'منهجيتي'
    },
    about: {
      overline: '01 / نبذة عني', titleA: 'فضول للتعلّم.', titleB: 'وتفكير منظم.',
      lead: 'أحوّل متطلبات المنتجات إلى', leadHighlight: 'منطق خلفي واضح يمكن الاعتماد عليه.',
      body: 'أنا طالب نظم معلومات أكتسب خبرة عملية من خلال تطبيقات Laravel. أهتم بالكود الواضح، وتصميم العلاقات بين البيانات، والتحقق من المدخلات، والاختبارات، واختيار حلول تجعل صيانة التطبيق أسهل.',
      link: 'لنبنِ شيئًا مفيدًا', cards: [
        { title: 'قابلية الصيانة من البداية', text: 'استخدام Services وRepositories وDTOs وتوزيع المسؤوليات يساعد على اختبار منطق التطبيق وصيانته.' },
        { title: 'الاهتمام بالأداء', text: 'استخدام Eager Loading ومراجعة الاستعلامات وwithCount وCaching عند الحاجة.' },
        { title: 'التعلّم بالتنفيذ', text: 'بناء تدفقات حقيقية، ومعالجة الحالات الطرفية، والتحسين بناءً على نتائج الاختبارات.' }
      ]
    },
    skills: {
      overline: '02 / الأدوات والتقنيات', titleA: 'مجموعة أدوات', titleB: 'عملية للـ Backend.', subtitle: 'تقنيات وأنماط أستخدمها لبناء تطبيقات الويب واختبارها وصيانتها.', groups: [
        { title: 'تطوير Backend', items: ['PHP', 'Laravel', 'RESTful APIs', 'المصادقة والصلاحيات', 'Form Requests'] },
        { title: 'الهندسة والتصميم', items: ['مبادئ SOLID', 'Service Layer', 'Repository Pattern', 'DTOs', 'Dependency Injection'] },
        { title: 'البيانات والأداء', items: ['MySQL', 'Eloquent ORM', 'علاقات قاعدة البيانات', 'Eager Loading', 'تحسين N+1', 'Caching'] },
        { title: 'التسليم والأدوات', items: ['Feature Testing', 'Queues & Jobs', 'Events & Listeners', 'Git / GitHub', 'Vue 3', 'Inertia.js'] }
      ], stack: 'التقنيات الأساسية'
    },
    projects: {
      overline: '03 / أعمال مختارة', titleA: 'مشاريع لها', titleB: 'هدف واضح.', subtitle: 'تطبيقات عملية تشمل التجارة الإلكترونية ومشاريع العملاء ومنصة نقاط بيع تدعم العمل دون اتصال.', filters: { all: 'كل المشاريع', saas: 'SaaS / نقاط بيع', ecommerce: 'تجارة إلكترونية', client: 'مشروع عميل', web: 'مواقع ويب' },
      site: 'الموقع المباشر', github: 'مستودع GitHub', client: 'صفحة العميل', sourcePrivate: 'المصدر غير متاح للعامة', featured: 'المشروع الأبرز',
      detailsLabel: 'أبرز ما يتضمنه المشروع', note: 'أضفت روابط المستودعات العامة المتاحة. كود مشروع العميل غير معروض كمستودع عام.'
    },
    education: {
      overline: '04 / الخلفية التعليمية', titleA: 'أتعلّم اليوم.', titleB: 'وأبني للمستقبل.', label: 'التعليم', school: 'المعهد العالي للتسويق والتجارة ونظم المعلومات (MCI)', degree: 'نظم معلومات · طالب بالفرقة الثانية', location: 'القاهرة، مصر', current: 'أدرس حاليًا', languages: 'اللغات', arabic: 'العربية', native: 'اللغة الأم', english: 'الإنجليزية', intermediate: 'متوسط'
    },
    contact: {
      overline: 'لنتواصل', titleA: 'عندك فرصة مناسبة', titleB: 'أو مشكلة تستحق الحل؟', body: 'أبحث عن فرص Junior PHP/Laravel أقدر أضيف فيها قيمة، وأتعلّم ضمن فريق، وأساهم في بناء برمجيات موثوقة.', button: 'تواصل معي', statusLabel: 'الحالة الحالية', status: 'متاح للفرص', specLabel: 'التخصص', spec: 'تطوير Backend', locationLabel: 'الموقع', location: 'المنصورة، مصر', email: 'البريد الإلكتروني', github: 'حساب GitHub', instagram: 'إنستجرام'
    },
    footer: 'تصميم باهتمام، وتطوير مستمر.', toast: 'تم تغيير اللغة'
  }
}

const t = computed(() => copy[locale.value])
const navItems = computed(() => [
  { id: 'about', key: 'about' }, { id: 'skills', key: 'skills' }, { id: 'projects', key: 'projects' },
  { id: 'education', key: 'education' }, { id: 'contact', key: 'contact' }
])
const filters = computed(() => [
  { id: 'all', label: t.value.projects.filters.all },
  { id: 'saas', label: t.value.projects.filters.saas },
  { id: 'ecommerce', label: t.value.projects.filters.ecommerce },
  { id: 'web', label: t.value.projects.filters.web },
  { id: 'client', label: t.value.projects.filters.client }
])

const projects = [
  {
    id: 'metrik', number: '01', name: 'Metrik POS', category: { en: 'SaaS · Supermarket management', ar: 'SaaS · إدارة السوبر ماركت' }, categoryKey: 'saas',
    description: {
      en: 'A multi-tenant point-of-sale and supermarket management platform built with Laravel, designed around branches, inventory, daily operations, and offline-ready checkout.',
      ar: 'منصة متعددة المؤسسات لإدارة السوبر ماركت ونقاط البيع، مبنية بـ Laravel وتركّز على الفروع والمخزون والعمليات اليومية والبيع عند انقطاع الإنترنت.'
    },
    stack: ['Laravel 12', 'Vue 3', 'Inertia.js', 'Tailwind CSS', 'MySQL', 'PWA'], accent: 'blue', mark: 'MP', featured: true,
    url: 'https://metrik-pos.gt.tc/', githubUrl: 'https://github.com/ameooo948-boop/METRIK-POS',
    details: {
      en: ['Multi-tenant organizations and multi-branch workflows.', 'Offline-first POS architecture with IndexedDB and queued sync.', 'Inventory, purchasing, sales, returns, supplier settlements, and reports.'],
      ar: ['مؤسسات متعددة وفروع متعددة ضمن تدفقات عمل منظمة.', 'بنية POS تعمل دون اتصال باستخدام IndexedDB ومزامنة مؤجلة.', 'مخزون ومشتريات ومبيعات ومرتجعات وتسويات موردين وتقارير.']
    }
  },
  {
    id: 'mora-store', number: '02', name: 'Mora Store', category: { en: 'E-commerce platform', ar: 'منصة تجارة إلكترونية' }, categoryKey: 'ecommerce',
    description: {
      en: 'A Laravel e-commerce application focused on maintainable business logic, structured layers, and dependable product and order workflows.',
      ar: 'تطبيق تجارة إلكترونية بـ Laravel يركز على منطق أعمال قابل للصيانة، وطبقات منظمة، وتدفقات موثوقة للمنتجات والطلبات.'
    },
    stack: ['Laravel', 'PHP', 'MySQL', 'Services', 'Testing'], accent: 'violet', mark: 'MS', url: 'https://mora-store.great-site.net/', githubUrl: 'https://github.com/ameooo948-boop/mora-store',
    details: {
      en: ['Services, repositories, DTOs, and Form Requests.', 'Eloquent relationships, eager loading, withCount, and caching.', 'Feature tests for important commerce flows.'],
      ar: ['Services وRepositories وDTOs وForm Requests.', 'علاقات Eloquent وEager Loading وwithCount وCaching.', 'اختبارات Feature للتدفقات الأساسية في المتجر.']
    }
  },
  {
    id: 'ruqi', number: '03', name: 'رُقي | Ruqi Store', category: { en: 'Client project · E-commerce', ar: 'مشروع عميل · تجارة إلكترونية' }, categoryKey: 'client',
    description: {
      en: 'An Arabic-first online store built for a real accessories client, with product discovery and customer shopping flows.',
      ar: 'متجر إلكتروني باللغة العربية لصالح عميل حقيقي في مجال الإكسسوارات، مع تصفح المنتجات وتدفقات التسوق للعملاء.'
    },
    stack: ['Laravel', 'PHP', 'E-commerce', 'RTL UI'], accent: 'cyan', mark: 'رُقي', url: 'https://roqistore.is-great.net/', clientUrl: 'https://www.instagram.com/roq.iaccessories/', isClient: true,
    details: {
      en: ['Built for the Ruqi accessories brand.', 'Arabic-first storefront and customer shopping experience.', 'Client work; source code is not listed as a public repository.'],
      ar: ['تم تطويره لصالح علامة رُقي للإكسسوارات.', 'واجهة عربية وتجربة تسوق للعملاء.', 'مشروع عميل؛ لذلك لا أضع كود المصدر كرابط مستودع عام.']
    }
  },
  {
    id: 'mora-gm', number: '04', name: 'Mora GM', category: { en: 'Gym website & management', ar: 'موقع وإدارة جيم' }, categoryKey: 'web',
    description: {
      en: 'An Arabic-language gym website with reusable backend logic for gym information, trainers, sessions, and membership plans.',
      ar: 'موقع عربي للجيم بمنطق خلفي قابل لإعادة الاستخدام لإدارة معلومات الجيم والمدربين والحصص وخطط العضوية.'
    },
    stack: ['Laravel', 'PHP', 'MySQL', 'Services'], accent: 'mint', mark: 'GM', url: 'https://moragm.is-great.net/', githubUrl: 'https://github.com/ameooo948-boop/mora-gm',
    details: {
      en: ['Service and repository patterns with Form Requests.', 'Input validation and maintainable database relationships.', 'Reusable backend flows for gym content and membership plans.'],
      ar: ['أنماط Services وRepositories مع Form Requests.', 'التحقق من المدخلات وعلاقات قاعدة بيانات قابلة للصيانة.', 'تدفقات خلفية قابلة لإعادة الاستخدام لبيانات الجيم وخطط العضوية.']
    }
  }
]

const filteredProjects = computed(() => projectFilter.value === 'all'
  ? projects
  : projects.filter((project) => project.categoryKey === projectFilter.value))

let revealObserver
let sectionObserver
function applyLocale() {
  document.documentElement.lang = locale.value
  document.documentElement.dir = dir.value
  document.title = locale.value === 'ar' ? 'عمرو وائل — مطور Backend' : 'Amr Wael — Backend Developer'
  menuOpen.value = false
}
function toggleLocale() {
  locale.value = locale.value === 'en' ? 'ar' : 'en'
  projectFilter.value = 'all'
}
function closeMenu() { menuOpen.value = false }

onMounted(() => {
  applyLocale()
  if ('IntersectionObserver' in window) {
    revealObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('revealed')
          revealObserver?.unobserve(entry.target)
        }
      })
    }, { threshold: 0.08 })
    document.querySelectorAll('[data-reveal]').forEach((el) => revealObserver.observe(el))

    sectionObserver = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) activeSection.value = entry.target.id
      })
    }, { rootMargin: '-30% 0px -58% 0px' })
    document.querySelectorAll('main section[id]').forEach((section) => sectionObserver.observe(section))
  } else {
    document.querySelectorAll('[data-reveal]').forEach((el) => el.classList.add('revealed'))
  }
})

watch(locale, applyLocale)
onBeforeUnmount(() => {
  revealObserver?.disconnect()
  sectionObserver?.disconnect()
})
</script>

<template>
  <div class="site-shell" :dir="dir" :class="{ 'is-arabic': isArabic }">
    <div class="ambient ambient-one" aria-hidden="true"></div>
    <div class="ambient ambient-two" aria-hidden="true"></div>
    <header class="topbar">
      <a class="brand" href="#home" :aria-label="isArabic ? 'الصفحة الرئيسية' : 'Amr Wael home'" @click="closeMenu">
        <span class="brand-mark">A<span>.</span></span>
        <span class="brand-name">AMR WAEL <small>BACKEND DEVELOPER</small></span>
      </a>
      <div class="header-actions">
        <button class="language-toggle" type="button" @click="toggleLocale" :aria-label="isArabic ? 'Switch language to English' : 'تغيير اللغة إلى العربية'"><span class="language-icon">文A</span>{{ t.language }}</button>
        <button class="menu-toggle" type="button" :aria-expanded="menuOpen" aria-label="Toggle navigation" @click="menuOpen = !menuOpen">
          <span></span><span></span>
        </button>
      </div>
      <nav class="nav-links" :class="{ 'nav-open': menuOpen }" :aria-label="isArabic ? 'التنقل الرئيسي' : 'Main navigation'">
        <a v-for="item in navItems" :key="item.id" :href="`#${item.id}`" :class="{ active: activeSection === item.id }" @click="closeMenu">{{ t.nav[item.key] }}</a>
        <a class="nav-resume" href="./Amr-Wael-CV.pdf" target="_blank" rel="noreferrer">{{ t.resume }} <span>↗</span></a>
      </nav>
    </header>

    <main>
      <section id="home" class="hero section-wrap">
        <div class="hero-copy">
          <div class="availability"><span class="pulse-dot"></span>{{ t.hero.status }}</div>
          <p class="eyebrow">{{ t.hero.eyebrow }}</p>
          <h1>{{ t.hero.titleA }} <span class="gradient-text">{{ t.hero.highlight }}</span><br /><span class="hero-title-tail">{{ t.hero.titleB }}</span></h1>
          <p class="hero-intro">{{ t.hero.intro }}</p>
          <div class="hero-actions">
            <a class="button button-primary" href="#projects">{{ t.hero.primary }} <span>↙</span></a>
            <a class="button button-secondary" href="./Amr-Wael-CV.pdf" target="_blank" rel="noreferrer">{{ t.hero.secondary }} <span>↗</span></a>
          </div>
          <div class="hero-meta"><span><i class="meta-dot"></i>{{ t.hero.location }}</span><span><i class="meta-dot"></i>PHP · Laravel · MySQL</span></div>
          <div class="hero-stats">
            <div><strong>04</strong><span>{{ t.hero.metricProjects }}</span></div>
            <div><strong>PHP</strong><span>{{ t.hero.metricStack }}</span></div>
            <div><strong>Clean</strong><span>{{ t.hero.metricApproach }}</span></div>
          </div>
        </div>
        <div class="hero-visual" aria-label="Portfolio portrait and highlights">
          <div class="visual-halo halo-a"></div><div class="visual-halo halo-b"></div>
          <div class="portrait-frame"><img :src="portrait" alt="Portrait of Amr Wael" /><div class="portrait-shade"></div>
            <div class="portrait-caption"><span class="caption-label">{{ t.hero.focus }}</span><strong>{{ t.hero.focusTitle }}</strong><span class="caption-status"><span class="pulse-dot"></span>{{ t.hero.focusSub }}</span></div>
          </div>
          <div class="float-card float-card-top"><span class="float-icon">{ }</span><span><b>{{ t.hero.badgeOne }}</b><small>{{ t.hero.badgeOneSub }}</small></span></div>
          <div class="float-card float-card-bottom"><span class="float-icon float-icon-green">↗</span><span><b>{{ t.hero.badgeTwo }}</b><small>{{ t.hero.badgeTwoSub }}</small></span></div>
          <div class="hero-index">AMR <span>·</span> 2026</div>
        </div>
        <a class="scroll-cue" href="#about"><span class="scroll-wheel"></span>{{ t.hero.scroll }}</a>
      </section>

      <section id="about" class="section-wrap content-section">
        <div class="section-heading" data-reveal><p class="eyebrow"><span>{{ t.about.overline }}</span></p><h2>{{ t.about.titleA }}<br /><span class="muted-heading">{{ t.about.titleB }}</span></h2></div>
        <div class="about-grid">
          <div class="about-main" data-reveal><p class="large-copy">{{ t.about.lead }} <span class="text-bright">{{ t.about.leadHighlight }}</span></p><p class="body-copy">{{ t.about.body }}</p><a class="text-link" href="#contact">{{ t.about.link }} <span>↗</span></a></div>
          <div class="about-side" data-reveal><div v-for="(card, index) in t.about.cards" :key="card.title" class="info-tile"><span class="tile-number">0{{ index + 1 }}</span><div><h3>{{ card.title }}</h3><p>{{ card.text }}</p></div></div></div>
        </div>
      </section>

      <section id="skills" class="section-wrap content-section">
        <div class="section-heading" data-reveal><p class="eyebrow">{{ t.skills.overline }}</p><h2>{{ t.skills.titleA }}<br /><span class="muted-heading">{{ t.skills.titleB }}</span></h2><p class="section-subtitle">{{ t.skills.subtitle }}</p></div>
        <div class="skills-grid"><article v-for="(group, index) in t.skills.groups" :key="group.title" class="skill-card" :class="`skill-card-${index + 1}`" data-reveal><div class="skill-card-head"><span class="skill-symbol">{{ ['⌘', '⌬', '◫', '↗'][index] }}</span><span class="skill-index">0{{ index + 1 }}</span></div><h3>{{ group.title }}</h3><div class="skill-tags"><span v-for="item in group.items" :key="item">{{ item }}</span></div></article></div>
        <div class="stack-strip" data-reveal><span class="stack-label">{{ t.skills.stack }}</span><div class="stack-wordmark">PHP <b>·</b> LARAVEL <b>·</b> MYSQL <b>·</b> GIT <b>·</b> VUE 3</div></div>
      </section>

      <section id="projects" class="section-wrap content-section projects-section">
        <div class="section-heading projects-heading" data-reveal><div><p class="eyebrow">{{ t.projects.overline }}</p><h2>{{ t.projects.titleA }}<br /><span class="muted-heading">{{ t.projects.titleB }}</span></h2></div><p class="section-aside">{{ t.projects.subtitle }}</p></div>
        <div class="project-filters" data-reveal role="group" :aria-label="isArabic ? 'تصفية المشاريع' : 'Filter projects'"><button v-for="filter in filters" :key="filter.id" type="button" :class="{ selected: projectFilter === filter.id }" @click="projectFilter = filter.id">{{ filter.label }}<span v-if="projectFilter === filter.id">✓</span></button></div>
        <div class="projects-list">
          <article v-for="project in filteredProjects" :key="project.id" class="project-card" :class="[`accent-${project.accent}`, { 'featured-project': project.featured }]" data-reveal>
            <div class="project-art"><div class="art-grid"></div><div class="art-glow"></div><div class="project-monogram">{{ project.mark }}</div><span class="project-number">{{ project.number }} <i>—</i> 04</span><span v-if="project.featured" class="featured-badge">✦ {{ t.projects.featured }}</span><span v-else class="art-corner">✳</span></div>
            <div class="project-content"><div class="project-type">{{ project.category[locale] }}</div><h3>{{ project.name }}</h3><p class="project-description">{{ project.description[locale] }}</p><div class="detail-label">{{ t.projects.detailsLabel }}</div><ul class="project-details"><li v-for="detail in project.details[locale]" :key="detail">{{ detail }}</li></ul><div class="project-footer"><div class="project-stack"><span v-for="tag in project.stack" :key="tag">{{ tag }}</span></div><div class="project-actions"><a class="project-link project-link-main" :href="project.url" target="_blank" rel="noopener noreferrer">{{ t.projects.site }} <span>↗</span></a><a v-if="project.githubUrl" class="project-link" :href="project.githubUrl" target="_blank" rel="noopener noreferrer"><span class="github-mark">⌘</span>{{ t.projects.github }} <span>↗</span></a><span v-else class="project-link is-muted" :title="t.projects.sourcePrivate"><span class="github-mark">⌘</span>{{ t.projects.sourcePrivate }}</span><a v-if="project.clientUrl" class="project-link client-link" :href="project.clientUrl" target="_blank" rel="noopener noreferrer">{{ t.projects.client }} <span>↗</span></a></div></div></div>
          </article>
        </div>
        <p class="projects-note"><span>↗</span>{{ t.projects.note }}</p>
      </section>

      <section id="education" class="section-wrap content-section education-section">
        <div class="section-heading" data-reveal><p class="eyebrow">{{ t.education.overline }}</p><h2>{{ t.education.titleA }}<br /><span class="muted-heading">{{ t.education.titleB }}</span></h2></div>
        <div class="education-card" data-reveal><div class="education-icon">✳</div><div class="education-copy"><span class="education-label">{{ t.education.label }}</span><h3>{{ t.education.school }}</h3><p>{{ t.education.degree }}</p><span class="education-location">{{ t.education.location }}</span></div><div class="education-date">{{ t.education.current }}</div></div>
        <div class="language-row" data-reveal><span class="language-label">{{ t.education.languages }}</span><div><b>{{ t.education.arabic }}</b><span>{{ t.education.native }}</span></div><div><b>{{ t.education.english }}</b><span>{{ t.education.intermediate }}</span></div></div>
      </section>

      <section id="contact" class="section-wrap contact-section">
        <div class="contact-orb" aria-hidden="true"></div><div class="contact-content" data-reveal><p class="eyebrow"><span>{{ t.contact.overline }}</span> / {{ year }}</p><h2>{{ t.contact.titleA }}<br /><span class="contact-heading-soft">{{ t.contact.titleB }}</span></h2><p class="contact-intro">{{ t.contact.body }}</p><a class="button button-primary contact-button" href="mailto:amrwael105@gmail.com">{{ t.contact.button }} <span>↗</span></a><div class="contact-links"><a href="mailto:amrwael105@gmail.com">{{ t.contact.email }} <span>↗</span></a><span class="contact-divider"></span><a href="https://github.com/ameooo948-boop" target="_blank" rel="noopener noreferrer">{{ t.contact.github }} <span>↗</span></a><span class="contact-divider"></span><a href="https://www.instagram.com/__3mrwael/" target="_blank" rel="noopener noreferrer">{{ t.contact.instagram }} <span>↗</span></a></div></div>
        <div class="contact-side" data-reveal><div class="contact-card"><span class="contact-card-label">{{ t.contact.statusLabel }}</span><div class="status-line"><span class="pulse-dot"></span>{{ t.contact.status }}</div><div class="contact-card-rule"></div><span class="contact-card-label">{{ t.contact.specLabel }}</span><strong>{{ t.contact.spec }}</strong><span class="contact-card-muted">PHP · Laravel · MySQL</span><div class="contact-card-rule"></div><span class="contact-card-label">{{ t.contact.locationLabel }}</span><strong>{{ t.contact.location }}</strong></div></div>
      </section>
    </main>

    <footer class="footer"><a class="brand footer-brand" href="#home"><span class="brand-mark">A<span>.</span></span><span class="brand-name">AMR WAEL <small>BACKEND DEVELOPER</small></span></a><span>{{ t.footer }}</span><span>© {{ year }} Amr Wael</span></footer>
  </div>
</template>
