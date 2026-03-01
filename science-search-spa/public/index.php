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
      --panel: #f8f9fb;
      --border: #d7dde3;
    }

    body {
      font-family:'Source Sans 3',sans-serif;
      background:#f4f6f9;
      color:#1f2933;
    }

    .top-header {
      background: linear-gradient(90deg, var(--science-blue), var(--science-blue-soft));
      color:#fff;
      box-shadow: 0 3px 12px rgba(10, 24, 42, .25);
    }

    .brand-wrap {
      display:flex;
      align-items:center;
      gap:.75rem;
    }

    .brand-logo {
      width:52px;
      height:52px;
      border-radius:12px;
      border:2px solid #ffffff26;
      background:#002e63;
      display:flex;
      align-items:center;
      justify-content:center;
      overflow:hidden;
      box-shadow: inset 0 0 0 1px #ffffff1a;
    }

    .brand-mark { font-size:1.6rem; font-weight:700; line-height:1; }
    .brand-sub { font-size:.78rem; opacity:.85; letter-spacing:.35px; text-transform:uppercase; }

    .science-btn, .btn-danger {
      background: var(--science-red);
      border-color: var(--science-red);
      color:#fff;
      font-weight:600;
    }

    .science-btn:hover, .btn-danger:hover {
      background: var(--science-red-dark);
      border-color: var(--science-red-dark);
      color:#fff;
    }

    .main-menu-wrap { background:#fff; border-bottom:1px solid var(--border); }
    .main-menu { display:flex; flex-wrap:wrap; gap:.5rem; }
    .main-menu .btn { border-radius:0; font-weight:600; border-color:#ced4da; }
    .main-menu .btn.active, .main-menu .btn:hover { color:#fff; background:var(--science-red); border-color:var(--science-red); }

    .hero { background:#fff; border-bottom:1px solid #dde2e8; }
    .hero h1 { color:#10253f; }

    .search-box { width:100%; border:1px solid var(--border); background:#fff; }
    .search-row-1 { padding:.2rem .2rem 0 .2rem; }
    .search-input {
      width:100%; border:none; resize:none; font-size:1.03rem; line-height:1.45;
      padding:.75rem .85rem; min-height:52px; outline:none;
    }
    .search-divider { border-top:1px solid #e8ecf1; }
    .search-row-2 { padding:.45rem .6rem; gap:.35rem; }

    .control-btn {
      border:1px solid #dee2e6; background:#fff; color:#374151; font-size:.86rem; font-weight:600;
      padding:.22rem .55rem; border-radius:.25rem;
    }
    .control-btn:hover { border-color:#b9c1ca; }

    .chip-row { display:flex; align-items:center; gap:.4rem; flex-wrap:wrap; margin-top:.7rem; }
    .novice-chip {
      border:1px solid #d2d9e2; background:#fff; border-radius:999px; padding:.2rem .55rem;
      font-size:.84rem; color:#364152; display:inline-flex; align-items:center;
    }

    .result-item { background:#fff; border:1px solid var(--border); margin-bottom:.8rem; padding:1rem; }
    .result-title { color:#0b63c9; font-size:1.12rem; }
    .result-meta { font-size:.92rem; color:#6f7881; }
    .metric-chip { background:#eef2f6; color:#2f3b46; font-size:.84rem; padding:.2rem .5rem; margin-right:.35rem; display:inline-block; margin-bottom:.2rem; }
    .nav-tabs .nav-link.active { color:var(--science-red); border-color:transparent transparent var(--science-red); font-weight:700; }
    .social-card { border-left:4px solid var(--science-red); background:#fff; border:1px solid var(--border); padding:.8rem; margin-bottom:.7rem; }
  </style>
</head>
<body>
<div id="app">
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
      <h1 class="h2 mb-3">Научная поисковая система + социальная сеть</h1>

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
          <button class="btn btn-danger btn-sm ml-2" @click="runSearch(1)" :disabled="isLoading">{{ isLoading ? 'Ищем…' : 'Искать' }}</button>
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

      <div class="chip-row mb-3">
        <div class="novice-chip">Year ▼
          <select class="ml-2 border-0 bg-transparent" v-model="filters.from_year">
            <option value="">Any</option>
            <option value="2026">2026</option>
            <option value="2025">2025</option>
            <option value="2024">2024</option>
            <option value="2023">2023</option>
            <option value="2022">2022</option>
            <option value="2021">2021</option>
          </select>
        </div>
        <div class="novice-chip">Type ▼
          <select class="ml-2 border-0 bg-transparent" v-model="filters.type">
            <option value="">Any</option>
            <option value="article">article</option>
            <option value="preprint">preprint</option>
            <option value="book-chapter">book-chapter</option>
          </select>
        </div>
        <div class="novice-chip">Open Access
          <input class="ml-2" type="checkbox" v-model="oaChecked">
        </div>
        <div class="novice-chip">Field ▼
          <select class="ml-2 border-0 bg-transparent" v-model="filters.search_field">
            <option value="default.search">default.search</option>
            <option value="title.search">title.search</option>
            <option value="abstract.search">abstract.search</option>
            <option value="fulltext.search">fulltext.search</option>
          </select>
        </div>
        <div class="novice-chip">Author ▼
          <input class="ml-2 border-0" style="max-width:88px;" placeholder="name">
        </div>
        <div class="novice-chip">Institution ▼
          <input class="ml-2 border-0" style="max-width:70px;" placeholder="RU">
        </div>
        <button class="btn btn-sm btn-outline-secondary ml-1" @click="runSearch(1)">more</button>
      </div>

      <div class="d-flex align-items-center mb-2">
        <label class="small mb-0 mr-2">Sort:</label>
        <select class="form-control form-control-sm" style="max-width:260px;" v-model="filters.sort">
          <option value="relevance_score:desc">relevance_score:desc</option>
          <option value="cited_by_count:desc">cited_by_count:desc</option>
          <option value="cited_by_count:asc">cited_by_count:asc</option>
          <option value="publication_date:desc">publication_date:desc</option>
          <option value="publication_date:asc">publication_date:asc</option>
          <option value="publication_year:desc">publication_year:desc</option>
          <option value="publication_year:asc">publication_year:asc</option>
        </select>
        <button class="btn science-btn btn-sm ml-2" @click="runSearch(1)">Применить фильтры</button>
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
    feed:[], profile:{}
  },
  watch:{
    oaChecked(val){ this.filters.open_access = val ? 'true' : ''; }
  },
  created(){ this.runSearch(1); this.loadFeed(); this.loadProfile(); },
  methods:{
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
