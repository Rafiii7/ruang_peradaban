
<?php
/**
 * Images API Endpoint for Image Picker & Quick Upload
 * RUANG PERADABAN
 */

require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');
$pdo = get_db_connection();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $category = trim($_GET['category'] ?? '');
    $search = trim($_GET['q'] ?? '');

    $where = [];
    $params = [];
    if (!empty($category) && $category !== 'all') {
        $where[] = "category = ?";
        $params[] = $category;
    }
    if (!empty($search)) {
        $where[] = "(name LIKE ? OR file_path LIKE ?)";
        $params[] = '%' . $search . '%';
        $params[] = '%' . $search . '%';
    }
    $whereSql = !empty($where) ? "WHERE " . implode(" AND ", $where) : "";

    $stmt = $pdo->prepare("SELECT id, name, file_path, category, created_at FROM images $whereSql ORDER BY name ASC LIMIT 500");
    $stmt->execute($params);
    $images = $stmt->fetchAll();

    foreach ($images as &$img) {
        $img['url'] = resolve_image_url($img['file_path']);
    }

    json_response(['success' => true, 'images' => $images]);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Quick Upload from Modal
    if (empty($_FILES['image_file']['name'])) {
        json_response(['success' => false, 'message' => 'Pilih file gambar untuk diunggah.'], 400);
    }

    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? 'general');

    if (empty($name)) {
        $name = pathinfo($_FILES['image_file']['name'], PATHINFO_FILENAME);
        $name = ucwords(str_replace(['_', '-'], ' ', $name));
    }

    $targetDir = IMAGES_UPLOAD_DIR;
    if ($category === 'questions') $targetDir = QUESTIONS_UPLOAD_DIR;
    if ($category === 'choices') $targetDir = CHOICES_UPLOAD_DIR;

    try {
        $relPath = handle_image_upload($_FILES['image_file'], $targetDir, 'modal_');
        $id = record_image_to_catalog($relPath, $name, $category);
        
        json_response([
            'success' => true,
            'image' => [
                'id' => $id,
                'name' => $name,
                'file_path' => $relPath,
                'category' => $category,
                'url' => resolve_image_url($relPath)
            ]
        ]);
    } catch (Exception $e) {
        json_response(['success' => false, 'message' => $e->getMessage()], 400);
    }
}
