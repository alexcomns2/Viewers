# Natmedlib OSci (Vue + Bootstrap 4 + PHP + MariaDB)

Одностраничное поисковое приложение с интерфейсом в стилистике scientific-портала (красная тема) и выдачей, похожей на OpenAlex.

## Стек
- Frontend: Vue.js 2 + Bootstrap 4.6
- Backend: PHP 8+
- DB: MariaDB 10.6+
- Search API: OpenAlex Works API

## Что улучшено по OpenAlex docs
Интерфейс и backend теперь учитывают специфику OpenAlex:
- **Searching**: `search`, `title.search`, `abstract.search`, `fulltext.search`.
- **Filtering**: `from_publication_date`, `to_publication_date`, `type`, `is_oa`, `has_abstract`, `authorships.institutions.country_code`.
- **Sort**: `relevance_score`, `cited_by_count`, `publication_date`, `publication_year`.

## Запуск
```bash
cd science-search-spa/public
php -S 0.0.0.0:8080
```
Откройте `http://localhost:8080`.

## Файлы
- `public/index.php` — SPA интерфейс с OpenAlex-поиском, фильтрами и сортировками.
- `public/api.php` — JSON endpoint (search/feed/profile).
- `src/SearchAggregator.php` — сборка OpenAlex query params и маппинг результата.
- `database/schema.sql` — минимальная схема MariaDB.

## Примерный вид интерфейса
- Схема экрана: `MOCKUP.md`.
