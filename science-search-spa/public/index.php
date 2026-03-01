<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="ru">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Natmedlib OSci — OpenAlex Search UI</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --science-blue: #002b5c;
      --science-blue-soft: #113f73;
      --science-red: #ba0c2f;
      --science-red-dark: #9f0a28;
      --border: #d7dde3;
    }
    body { font-family:'Source Sans 3',sans-serif; background:#f4f6f9; color:#1f2933; }
    .top-header { background: linear-gradient(90deg, var(--science-blue), var(--science-blue-soft)); color:#fff; box-shadow:0 3px 12px rgba(10,24,42,.25); }
    .brand-wrap { display:flex; align-items:center; gap:.75rem; }
    .brand-logo { width:52px; height:52px; border-radius:12px; border:2px solid #ffffff26; background:#002e63; display:flex; align-items:center; justify-content:center; overflow:hidden; }
    .brand-mark { font-size:1.6rem; font-weight:700; line-height:1; }
    .brand-sub { font-size:.78rem; opacity:.85; letter-spacing:.35px; text-transform:uppercase; }

    .science-btn, .btn-danger { background:var(--science-red); border-color:var(--science-red); color:#fff; font-weight:600; }
    .science-btn:hover, .btn-danger:hover { background:var(--science-red-dark); border-color:var(--science-red-dark); color:#fff; }

    .main-menu-wrap { background:#fff; border-bottom:1px solid var(--border); }
    .main-menu { display:flex; flex-wrap:wrap; gap:.5rem; }
    .main-menu .btn { border-radius:0; font-weight:600; border-color:#ced4da; }
    .main-menu .btn.active, .main-menu .btn:hover { color:#fff; background:var(--science-red); border-color:var(--science-red); }

    .hero { background:#fff; border-bottom:1px solid #dde2e8; }
    .hero h1 { color:#10253f; }

    .search-box { width:100%; border:1px solid var(--border); border-radius:14px; background:#fff; }
    .search-row-1 { padding:.3rem .3rem 0 .3rem; }
    .search-input { width:100%; border:none; resize:none; font-size:1.12rem; line-height:1.45; color:#4a5568; padding:.8rem .95rem; min-height:52px; outline:none; }
    .search-divider { border-top:1px solid #e8ecf1; }
    .search-row-2 { padding:.45rem .6rem; gap:.35rem; }

    .control-btn { border:1px solid #dee2e6; background:#fff; color:#374151; font-size:.86rem; font-weight:600; padding:.28rem .62rem; border-radius:.35rem; }
    .control-btn:hover { border-color:#b9c1ca; }
    .controls-wrap { position:relative; display:inline-block; }
    .dropdown-panel { position:absolute; top:calc(100% + .4rem); left:0; z-index:40; min-width:240px; max-height:260px; overflow:auto; background:#fff; border:1px solid #ccd5df; border-radius:.35rem; box-shadow:0 8px 24px rgba(23,42,65,.16); padding:.65rem; }
    .dropdown-panel label { display:flex; align-items:center; font-size:.9rem; margin-bottom:.35rem; }

    .chip-row { display:flex; align-items:center; gap:.55rem; flex-wrap:wrap; margin-top:.7rem; position:relative; }
    .chip-btn { border:1px solid #c7d0da; background:#fff; border-radius:.35rem; padding:.42rem .72rem; font-size:1.02rem; color:#253649; }
    .chip-btn:hover { border-color:#aeb9c7; text-decoration:none; }

    .more-modal-overlay { position:fixed; inset:0; background:rgba(13,27,43,.42); z-index:80; display:flex; align-items:center; justify-content:center; }
    .more-modal { width:30vw; height:50vh; min-width:320px; min-height:300px; background:#fff; border-radius:.5rem; border:1px solid #d7dde3; display:flex; overflow:hidden; }
    .more-left { width:40%; background:#f6f8fb; border-right:1px solid #dbe3eb; padding:.85rem; }
    .more-right { width:60%; padding:.85rem; }

    .result-item { background:#fff; border:1px solid var(--border); margin-bottom:.8rem; padding:1rem; }
    .result-title { color:#0b63c9; font-size:1.12rem; }
    .result-meta { font-size:.92rem; color:#6f7881; }
    .metric-chip { background:#eef2f6; color:#2f3b46; font-size:.84rem; padding:.2rem .5rem; margin-right:.35rem; display:inline-block; margin-bottom:.2rem; }
    .nav-tabs .nav-link.active { color:var(--science-red); border-color:transparent transparent var(--science-red); font-weight:700; }
    .social-card { border-left:4px solid var(--science-red); background:#fff; border:1px solid var(--border); padding:.8rem; margin-bottom:.7rem; }
  </style>
</head>
<body>
<div id="app" @click="closeAllDropdowns">
  <header class="top-header py-3">
    <div class="container d-flex justify-content-between align-items-center">
      <div class="brand-wrap">
        <div class="brand-logo" aria-hidden="true">
          <svg viewBox="0 0 96 96" width="44" height="44" role="img">
            <rect x="0" y="0" width="96" height="96" rx="18" fill="#002b5c"/>
            <circle cx="48" cy="20" r="10" fill="#f5f5f5"/>
            <path d="M20 56 L34 36 L48 40 L62 36 L76 56 Q79 61 74 61 L22 61 Q17 61 20 56 Z" fill="#f5f5f5"/>
            <path d="M40 44 L56 44 L56 52 L64 52 L64 68 L56 68 L56 76 L40 76 L40 68 L32 68 L32 52 L40 52 Z" fill="#ba0c2f"/>
            <rect x="20" y="83" width="56" height="4" rx="2" fill="#f5f5f5"/>
          </svg>
        </div>
        <div>
          <div class="brand-mark">Natmedlib OSci</div>
          <div class="brand-sub">Open Science Discovery Platform</div>
        </div>
      </div>
      <small>OpenAlex-compatible filtering/search/sort</small>
    </div>
  </header>

  <section class="main-menu-wrap py-2">
    <div class="container">
      <div class="main-menu">
        <button class="btn btn-sm active">Поиск публикаций</button>
        <button class="btn btn-sm btn-outline-secondary">Организации</button>
        <button class="btn btn-sm btn-outline-secondary">Учёные</button>
        <button class="btn btn-sm btn-outline-secondary">Журналы</button>
        <button class="btn btn-sm btn-outline-secondary">Лаборатории</button>
        <button class="btn btn-sm btn-outline-secondary">Конференции</button>
        <button class="btn btn-sm btn-outline-secondary">Источники</button>
      </div>
    </div>
  </section>

  <section class="hero py-4">
    <div class="container">
      <h1 class="h2 mb-3">Все мировые исследования доступные и открытые</h1>

      <div class="search-box mb-4">
        <div class="search-row-1 d-flex align-items-center">
          <textarea
            v-model="query"
            @keyup.enter.exact.prevent="runSearch(1)"
            class="search-input flex-grow-1"
            placeholder="Поиск учёных, организаций, журналов, DOI, ISSN,  среди 550 млн публикаций."
            rows="1"
            autocomplete="off"
          ></textarea>
        </div>
        <div class="search-divider"></div>
        <div class="search-row-2 d-flex align-items-center">
          <button type="button" class="control-btn">works ▼</button>
          <div class="ml-auto"></div>
          <button type="button" class="control-btn">⚙</button>
          <button type="button" class="control-btn">boolean ▼</button>
          <button type="button" class="control-btn">xpac</button>
        </div>
      </div>

      <div class="chip-row mb-3" @click.stop>
        <div class="controls-wrap">
          <button class="chip-btn" @click="toggleDropdown('year')">Год ▼</button>
          <div v-if="openDropdown==='year'" class="dropdown-panel">
            <button class="btn btn-link p-0 d-block mb-2" @click="setFromYear('2025')">С 2025 года</button>
            <button class="btn btn-link p-0 d-block mb-2" @click="setFromYear('2020')">С 2020 года</button>
            <button class="btn btn-link p-0 d-block" @click="setCustomYearRange">Выбрать диапазон</button>
          </div>
        </div>

        <div class="controls-wrap">
          <button class="chip-btn" @click="toggleDropdown('type')">Тип ▼</button>
          <div v-if="openDropdown==='type'" class="dropdown-panel">
            <label v-for="type in typeOptions" :key="type.value"><input class="mr-2" type="checkbox" v-model="selectedTypes" :value="type.value">{{ type.label }}</label>
          </div>
        </div>

        <button class="chip-btn" @click="toggleOpenAccess">Открытый доступ <span v-if="oaChecked">✓</span></button>

        <div class="controls-wrap">
          <button class="chip-btn" @click="toggleDropdown('field')">Поле ▼</button>
          <div v-if="openDropdown==='field'" class="dropdown-panel">
            <input class="form-control form-control-sm mb-2" v-model="fieldSearch" placeholder="Поиск полей">
            <label v-for="field in filteredFieldOptions" :key="field"><input class="mr-2" type="checkbox" v-model="selectedFields" :value="field">{{ field }}</label>
          </div>
        </div>

        <div class="controls-wrap">
          <button class="chip-btn" @click="toggleDropdown('author')">Автор ▼</button>
          <div v-if="openDropdown==='author'" class="dropdown-panel">
            <input class="form-control form-control-sm mb-2" v-model="authorSearch" placeholder="Поиск автора">
            <label v-for="author in filteredAuthorOptions" :key="author"><input class="mr-2" type="checkbox" v-model="selectedAuthors" :value="author">{{ author }}</label>
          </div>
        </div>

        <div class="controls-wrap">
          <button class="chip-btn" @click="toggleDropdown('institution')">Учреждение ▼</button>
          <div v-if="openDropdown==='institution'" class="dropdown-panel">
            <input class="form-control form-control-sm mb-2" v-model="institutionSearch" placeholder="Поиск учреждения">
            <label v-for="org in filteredInstitutionOptions" :key="org"><input class="mr-2" type="checkbox" v-model="selectedInstitutions" :value="org">{{ org }}</label>
          </div>
        </div>

        <button class="chip-btn" @click="showMoreModal=true">Еще</button>
        <button class="btn btn-danger btn-sm ml-1" @click="runSearch(1)" :disabled="isLoading">{{ isLoading ? 'Ищем…' : 'Искать' }}</button>
      </div>
    </div>
  </section>

  <main class="container py-4">
    <ul class="nav nav-tabs mb-3">
      <li class="nav-item"><a class="nav-link" :class="{active: activeTab==='search'}" href="#" @click.prevent="activeTab='search'">Поиск</a></li>
      <li class="nav-item"><a class="nav-link" :class="{active: activeTab==='community'}" href="#" @click.prevent="activeTab='community'">Сообщество</a></li>
      <li class="nav-item"><a class="nav-link" :class="{active: activeTab==='profile'}" href="#" @click.prevent="activeTab='profile'">Профиль</a></li>
    </ul>

    <div v-if="activeTab==='search'" class="row">
      <div class="col-12">
        <p class="text-muted" v-if="results.length">Найдено {{total}} · страница {{meta.page}} · сортировка: {{filters.sort}}</p>
        <article class="result-item" v-for="item in results" :key="item.id">
          <h5 class="result-title mb-1">{{item.title}}</h5>
          <div class="result-meta mb-2">{{item.authors.join(', ')}} · {{item.year}} · {{item.source}}</div>
          <p class="mb-2">{{item.abstract}}</p>
          <span class="metric-chip">Citations: {{item.cited_by_count}}</span>
          <span class="metric-chip">Relevance: {{item.relevance}}</span>
          <span class="metric-chip">Type: {{item.type}}</span>
          <span class="metric-chip">OA: {{item.is_oa ? 'yes':'no'}}</span>
          <span class="metric-chip">DOI: {{item.doi || 'N/A'}}</span>
        </article>

        <div class="d-flex justify-content-between" v-if="results.length">
          <button class="btn btn-outline-secondary" @click="runSearch(meta.page-1)" :disabled="meta.page<=1 || isLoading">Назад</button>
          <button class="btn btn-outline-secondary" @click="runSearch(meta.page+1)" :disabled="isLoading">Вперед</button>
        </div>
      </div>
    </div>

    <div v-else-if="activeTab==='community'" class="row">
      <div class="col-lg-8">
        <div class="social-card" v-for="post in feed" :key="post.id">
          <strong>{{post.author}}</strong>
          <div class="text-muted small mb-2">{{post.affiliation}} · {{post.when}}</div>
          <p class="mb-1">{{post.text}}</p>
        </div>
      </div>
    </div>

    <div v-else class="bg-white border p-3">
      <h4 class="mb-1">{{profile.name}}</h4>
      <p class="text-muted">{{profile.position}} · {{profile.affiliation}}</p>
      <p>{{profile.bio}}</p>
    </div>
  </main>

  <div class="more-modal-overlay" v-if="showMoreModal" @click.self="showMoreModal=false">
    <div class="more-modal">
      <div class="more-left">
        <h6>Доп. фильтры</h6>
        <ul class="pl-3 mb-0 small">
          <li>Источник данных</li>
          <li>Язык публикации</li>
          <li>Страна автора</li>
          <li>Индексируемость</li>
        </ul>
      </div>
      <div class="more-right">
        <h6>Панель параметров</h6>
        <p class="small text-muted">Настройте дополнительные критерии поиска и сохраните пресет фильтров.</p>
        <button class="btn btn-sm btn-danger" @click="showMoreModal=false">Готово</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/vue@2.7.16/dist/vue.js"></script>
<script>
new Vue({
  el:'#app',
  data:{
    activeTab:'search', query:'graph neural networks', results:[], total:0, isLoading:false,
    meta:{page:1, per_page:10},
    filters:{search_field:'default.search', sort:'relevance_score:desc', from_year:'', to_year:'', type:'', open_access:'', country:'', has_abstract:'', per_page:'10'},
    oaChecked:false,
    openDropdown:'',
    showMoreModal:false,
    selectedTypes:[],
    selectedFields:[],
    selectedAuthors:[],
    selectedInstitutions:[],
    fieldSearch:'', authorSearch:'', institutionSearch:'',
    typeOptions:[
      {label:'Статья', value:'article'}, {label:'Книга', value:'book'}, {label:'Глава книги', value:'book-chapter'},
      {label:'Набор данных', value:'dataset'}, {label:'Диссертация', value:'dissertation'}, {label:'Редакционная статья', value:'editorial'},
      {label:'Исправления', value:'erratum'}, {label:'Письмо', value:'letter'}, {label:'Монография', value:'monograph'},
      {label:'Паратекст', value:'paratext'}, {label:'Рецензирование', value:'peer-review'}, {label:'Препринт', value:'preprint'},
      {label:'Справочная запись', value:'reference-entry'}, {label:'Отчет', value:'report'}, {label:'Стандарт', value:'standard'},
      {label:'Дополнительные материалы', value:'supplementary-materials'}
    ],
    fieldOptions:['Медицина','Социальные науки','Информатика','Материаловедение'],
    authorOptions:['Автор 1','Автор 2','Автор 3','Автор 4','Автор 5','Автор 6','Автор 7'],
    institutionOptions:['Учреждение 1','Учреждение 2','Учреждение 3','Учреждение 4','Учреждение 5','Учреждение 6'],
    feed:[], profile:{}
  },
  computed:{
    filteredFieldOptions(){ return this.fieldOptions.filter(v=>v.toLowerCase().includes(this.fieldSearch.toLowerCase())); },
    filteredAuthorOptions(){ return this.authorOptions.filter(v=>v.toLowerCase().includes(this.authorSearch.toLowerCase())); },
    filteredInstitutionOptions(){ return this.institutionOptions.filter(v=>v.toLowerCase().includes(this.institutionSearch.toLowerCase())); }
  },
  watch:{
    oaChecked(val){ this.filters.open_access = val ? 'true' : ''; },
    selectedTypes(val){ this.filters.type = val[0] || ''; }
  },
  created(){ this.runSearch(1); this.loadFeed(); this.loadProfile(); },
  methods:{
    toggleDropdown(name){ this.openDropdown = this.openDropdown === name ? '' : name; },
    closeAllDropdowns(){ this.openDropdown=''; },
    setFromYear(y){ this.filters.from_year = y; this.openDropdown=''; },
    setCustomYearRange(){ this.filters.from_year='2020'; this.filters.to_year='2025'; this.openDropdown=''; },
    toggleOpenAccess(){ this.oaChecked=!this.oaChecked; },
    async runSearch(page){
      this.isLoading=true;
      const params = new URLSearchParams({action:'search', q:this.query, page:String(page), per_page:this.filters.per_page, ...this.filters});
      try {
        const response = await fetch(`api.php?${params.toString()}`);
        const data = await response.json();
        this.results = data.items || [];
        this.total = data.total || 0;
        this.meta = data.meta || {page:1, per_page:10};
      } finally { this.isLoading=false; }
    },
    async loadFeed(){ const r=await fetch('api.php?action=feed'); this.feed=(await r.json()).items||[]; },
    async loadProfile(){ const r=await fetch('api.php?action=profile'); this.profile=await r.json(); }
  }
});
</script>
</body>
</html>
