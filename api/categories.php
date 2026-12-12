<?php 

require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/jwt.php';

$userId = require_auth($conn);

switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET': getCategories($conn, $userId); break;
    case 'POST': createCategory($conn, $userId); break;
    case 'PUT': updateCategory($conn, $userId); break;
    case 'DELETE': deleteCategory($conn, $userId); break;
    default:
        header('Allow: GET, POST, PUT, DELETE');
        json_response(405, ['error' => 'Method tidak diizinkan']);
}

function getCategories(mysqli $conn, int $userId): void
{
    $stmt = db_run($conn, 'SELECT id, category, type FROM category WHERE user_id = ?', 'i', [$userId]);

    $result = $stmt->get_result();
    $categories = [];

    while ($row = $result->fetch_assoc()) {
        $categories[] = [
            'id' => (int) $row['id'],
            'category' => $row['category'],
            'type' => $row['type']
        ];
    }

    $stmt->close();
    json_response(200, ['categories' => $categories]);
}

function createCategory(mysqli $conn, int $userId): void
{
    $in = get_json_body();
    $category = trim(field($in, 'category') ?? '');
    $type = trim(field($in, 'type') ?? '');

    if ($category === '' || $type === '') {
        json_response(422, ['error' => 'Nama kategori dan tipe wajib diisi']);
    }

    db_run($conn,
        'INSERT INTO category (user_id, category, type) VALUES (?, ?, ?)',
        'iss',
        [$userId, $category, $type]
    )->close();

    json_response(201, ['message' => 'Kategori berhasil dibuat']);
}   

function updateCategory(mysqli $conn, int $userId): void
{
    $in = get_json_body();
    $categoryId = filter_var($in['id'] ?? null, FILTER_VALIDATE_INT);
    $category = trim(field($in, 'category') ?? '');
    $type = trim(field($in, 'type') ?? '');

    if ($categoryId === false || $categoryId === null || $category === '' || $type === '') {
        json_response(422, ['error' => 'ID kategori, nama kategori, dan tipe wajib diisi']);
    }

    db_run($conn,
        'UPDATE category SET category = ?, type = ? WHERE id = ? AND user_id = ?',
        'ssii',
        [$category, $type, $categoryId, $userId]
    )->close();

    json_response(200, ['message' => 'Kategori berhasil diperbarui']);
}

function deleteCategory(mysqli $conn, int $userId): void
{
    $in = get_json_body();
    $categoryId = filter_var($in['id'] ?? null, FILTER_VALIDATE_INT);

    if ($categoryId === false || $categoryId === null) {
        json_response(422, ['error' => 'ID kategori wajib diisi']);
    }

    db_run($conn,
        'DELETE FROM category WHERE id = ? AND user_id = ?',
        'ii',
        [$categoryId, $userId]
    )->close();

    json_response(200, ['message' => 'Kategori berhasil dihapus']);
}