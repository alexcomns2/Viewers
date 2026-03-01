<?php
declare(strict_types=1);

final class SearchAggregator
{
    private string $openAlexBase = 'https://api.openalex.org/works';

    /**
     * @param array<string, string> $params
     */
    public function search(array $params): array
    {
        $query = trim((string)($params['q'] ?? ''));
        $searchField = (string)($params['search_field'] ?? 'default.search');
        $perPage = max(1, min(25, (int)($params['per_page'] ?? '10')));
        $page = max(1, (int)($params['page'] ?? '1'));

        if ($query === '') {
            return ['total' => 0, 'items' => [], 'meta' => ['page' => $page, 'per_page' => $perPage]];
        }

        $openAlexParams = [
            'per-page' => $perPage,
            'page' => $page,
            'sort' => $this->normalizeSort((string)($params['sort'] ?? 'relevance_score:desc')),
        ];

        $supportedSearchFields = ['default.search', 'title.search', 'abstract.search', 'fulltext.search'];
        if (in_array($searchField, $supportedSearchFields, true) && $searchField !== 'default.search') {
            $filterParts = [$searchField . ':' . $query];
        } else {
            $openAlexParams['search'] = $query;
            $filterParts = [];
        }

        $fromYear = trim((string)($params['from_year'] ?? ''));
        $toYear = trim((string)($params['to_year'] ?? ''));
        if ($fromYear !== '') {
            $filterParts[] = sprintf('from_publication_date:%s-01-01', $fromYear);
        }
        if ($toYear !== '') {
            $filterParts[] = sprintf('to_publication_date:%s-12-31', $toYear);
        }

        $type = trim((string)($params['type'] ?? ''));
        if ($type !== '') {
            $filterParts[] = 'type:' . $type;
        }

        $openAccess = trim((string)($params['open_access'] ?? ''));
        if ($openAccess !== '') {
            $filterParts[] = 'is_oa:' . ($openAccess === 'true' ? 'true' : 'false');
        }

        $country = strtoupper(trim((string)($params['country'] ?? '')));
        if ($country !== '') {
            $filterParts[] = 'authorships.institutions.country_code:' . $country;
        }

        $hasAbstract = trim((string)($params['has_abstract'] ?? ''));
        if ($hasAbstract !== '') {
            $filterParts[] = 'has_abstract:' . ($hasAbstract === 'true' ? 'true' : 'false');
        }

        if ($filterParts !== []) {
            $openAlexParams['filter'] = implode(',', $filterParts);
        }

        $apiResponse = $this->fetch($this->openAlexBase . '?' . http_build_query($openAlexParams));
        if ($apiResponse === null || !isset($apiResponse['results'])) {
            return $this->fallbackResults($query, $page, $perPage);
        }

        $items = array_map(static function (array $item): array {
            $authors = array_map(
                static fn(array $author): string => $author['author']['display_name'] ?? 'Unknown author',
                $item['authorships'] ?? []
            );

            return [
                'id' => $item['id'] ?? uniqid('fallback_', true),
                'title' => $item['display_name'] ?? 'Untitled work',
                'authors' => $authors !== [] ? array_slice($authors, 0, 8) : ['Unknown author'],
                'year' => $item['publication_year'] ?? '—',
                'source' => $item['primary_location']['source']['display_name'] ?? 'OpenAlex',
                'abstract' => self::abstractFromInvertedIndex($item['abstract_inverted_index'] ?? []),
                'cited_by_count' => $item['cited_by_count'] ?? 0,
                'relevance' => number_format((float)($item['relevance_score'] ?? 0), 2),
                'doi' => $item['doi'] ?? '',
                'is_oa' => (bool)($item['open_access']['is_oa'] ?? false),
                'type' => (string)($item['type'] ?? 'unknown'),
            ];
        }, $apiResponse['results']);

        return [
            'total' => (int)($apiResponse['meta']['count'] ?? count($items)),
            'items' => $items,
            'meta' => [
                'page' => (int)($apiResponse['meta']['page'] ?? $page),
                'per_page' => (int)($apiResponse['meta']['per_page'] ?? $perPage),
            ],
        ];
    }

    private function normalizeSort(string $sort): string
    {
        $allowed = [
            'relevance_score:desc',
            'cited_by_count:desc',
            'cited_by_count:asc',
            'publication_date:desc',
            'publication_date:asc',
            'publication_year:desc',
            'publication_year:asc',
        ];

        return in_array($sort, $allowed, true) ? $sort : 'relevance_score:desc';
    }

    private function fetch(string $url): ?array
    {
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: SciSphere/1.0 (mailto:demo@example.com)\r\nAccept: application/json\r\n",
                'timeout' => 10,
            ],
        ]);

        $response = @file_get_contents($url, false, $context);
        if ($response === false) {
            return null;
        }

        $decoded = json_decode($response, true);
        return is_array($decoded) ? $decoded : null;
    }

    private static function abstractFromInvertedIndex(array $invertedIndex): string
    {
        if ($invertedIndex === []) {
            return 'Аннотация недоступна в выбранном источнике.';
        }

        $words = [];
        foreach ($invertedIndex as $word => $positions) {
            foreach ($positions as $position) {
                $words[(int)$position] = $word;
            }
        }

        ksort($words);
        $text = implode(' ', $words);

        return mb_strlen($text) > 300 ? mb_substr($text, 0, 300) . '…' : $text;
    }

    private function fallbackResults(string $query, int $page, int $perPage): array
    {
        return [
            'total' => 2,
            'items' => [
                [
                    'id' => 'demo-1',
                    'title' => 'Knowledge Graph Retrieval for Scientific Search Pipelines',
                    'authors' => ['Alex Kim', 'M. Voronina'],
                    'year' => 2025,
                    'source' => 'Demo Journal of AI Systems',
                    'abstract' => sprintf('Резервный результат для запроса "%s". Подключите OpenAlex API для боевого режима.', $query),
                    'cited_by_count' => 34,
                    'relevance' => '0.82',
                    'doi' => '10.1234/demo.2025.11',
                    'is_oa' => true,
                    'type' => 'article',
                ],
                [
                    'id' => 'demo-2',
                    'title' => 'Federated Research Networking in Open Science Platforms',
                    'authors' => ['I. Smirnov', 'Elena Sidorova'],
                    'year' => 2024,
                    'source' => 'Open Science Review',
                    'abstract' => 'Второй резервный результат для демонстрации интерфейса в офлайн-среде.',
                    'cited_by_count' => 19,
                    'relevance' => '0.71',
                    'doi' => '10.1234/demo.2024.07',
                    'is_oa' => false,
                    'type' => 'preprint',
                ],
            ],
            'meta' => ['page' => $page, 'per_page' => $perPage],
        ];
    }
}
