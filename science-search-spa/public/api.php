<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../src/SearchAggregator.php';

$action = $_GET['action'] ?? 'search';
$aggregator = new SearchAggregator();

switch ($action) {
    case 'search':
        echo json_encode($aggregator->search($_GET), JSON_UNESCAPED_UNICODE);
        break;

    case 'feed':
        echo json_encode([
            'items' => [
                [
                    'id' => 1,
                    'author' => 'Dr. Elena Sidorova',
                    'affiliation' => 'Skoltech',
                    'when' => '2 часа назад',
                    'text' => 'Ищу co-author для статьи по explainable AI в клинических исследованиях.',
                    'comments' => 12,
                ],
                [
                    'id' => 2,
                    'author' => 'Prof. M. Ivanov',
                    'affiliation' => 'ИТМО',
                    'when' => 'Вчера',
                    'text' => 'Открыли датасет для retrieval-augmented biology assistants.',
                    'comments' => 7,
                ],
            ],
        ], JSON_UNESCAPED_UNICODE);
        break;

    case 'profile':
        echo json_encode([
            'name' => 'Dr. Alexey Petrov',
            'position' => 'Senior Research Scientist',
            'affiliation' => 'AI in Science Lab',
            'bio' => 'Фокус на машинном обучении для науки, scientometrics и knowledge graphs.',
            'hIndex' => 29,
            'works' => 87,
            'followers' => 1320,
        ], JSON_UNESCAPED_UNICODE);
        break;

    default:
        http_response_code(400);
        echo json_encode(['error' => 'Unknown action'], JSON_UNESCAPED_UNICODE);
}
