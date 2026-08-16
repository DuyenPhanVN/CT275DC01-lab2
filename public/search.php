<?php
/* Đoạn mã xử lý PHP. */

define('TITLE', 'Tìm kiếm Trích dẫn');

require_once __DIR__ . '/../partials/header.php';
require_once __DIR__ . '/../partials/footer.php';

$error_message = null;
$reason = null;

$sources = [];
$quotes_result = null;

// Lấy danh sách các nguồn/tác giả để đưa vào combobox
try {
    $pdo = get_database_connection();
    $source_query = 'SELECT DISTINCT source FROM quotes ORDER BY source ASC';
    $source_stmt = $pdo->prepare($source_query);
    $source_stmt->execute();
    $sources = $source_stmt->fetchAll(PDO::FETCH_COLUMN);
} catch (PDOException $e) {
    $error_message = 'Không thể lấy danh sách tác giả.';
    $reason = $e->getMessage();
}

// Xử lý tìm kiếm nếu có form submit qua GET
if (isset($_GET['keyword']) || isset($_GET['source'])) {
    $keyword = trim($_GET['keyword'] ?? '');
    $selected_source = trim($_GET['source'] ?? '');

    $query = 'SELECT id, quote, source, favorite FROM quotes WHERE 1=1';
    $params = [];

    if ($keyword !== '') {
        $query .= ' AND quote ILIKE ?'; // ILIKE cho PostgreSQL (không phân biệt chữ hoa thường)
        $params[] = '%' . $keyword . '%';
    }

    if ($selected_source !== '' && $selected_source !== 'all') {
        $query .= ' AND source = ?';
        $params[] = $selected_source;
    }

    $query .= ' ORDER BY date_entered DESC';

    try {
        $pdo = get_database_connection();
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $quotes_result = $stmt->fetchAll();
    } catch (PDOException $e) {
        $error_message = 'Lỗi truy vấn tìm kiếm.';
        $reason = $e->getMessage();
    }
}
?>

<!--
    Đoạn mã HTML trình bày nội dung trang web.
-->
<?php render_page_header(); ?>

<h2>Tìm kiếm Trích dẫn</h2>

<?php if (!empty($error_message)): ?>
    <?php include __DIR__ . '/../partials/show_error.php'; ?>
<?php endif; ?>

<form action="search.php" method="get">
    <p>
        <label>Từ khóa tìm kiếm:
            <input type="text" name="keyword" value="<?= html_escape($_GET['keyword'] ?? '') ?>">
        </label>
    </p>
    <p>
        <label>Nguồn/Tác giả:
            <select name="source">
                <option value="all">--- Tất cả ---</option>
                <?php foreach ($sources as $src): ?>
                    <option value="<?= html_escape($src) ?>" <?= (isset($_GET['source']) && $_GET['source'] === $src) ? 'selected' : '' ?>>
                        <?= html_escape($src) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
    </p>
    <p><input type="submit" value="Tìm kiếm"></p>
</form>

<hr>

<?php if ($quotes_result !== null): ?>
    <h3>Kết quả tìm kiếm (<?= count($quotes_result) ?> kết quả)</h3>
    <?php if (count($quotes_result) > 0): ?>
        <?php foreach ($quotes_result as $quote): ?>
            <div>
                <blockquote><?= html_escape($quote['quote']) ?></blockquote>
                <p>- <?= html_escape($quote['source']) ?>
                    <?php if (!empty($quote['favorite'])): ?>
                        <strong> | Yêu thích!</strong>
                    <?php endif; ?>
                </p>
                <?php if (is_administrator()): ?>
                    <p>
                        <strong>Quản trị Trích dẫn:</strong>
                        <a href="edit_quote.php?id=<?= urlencode($quote['id']) ?>">Sửa</a> <->
                        <a href="delete_quote.php?id=<?= urlencode($quote['id']) ?>">Xóa</a>
                    </p>
                <?php endif; ?>
            </div>
            <br>
        <?php endforeach; ?>
    <?php else: ?>
        <p>Không tìm thấy trích dẫn nào phù hợp.</p>
    <?php endif; ?>
<?php endif; ?>

<?php render_page_footer(); ?>
