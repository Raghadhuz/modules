<?php
require_once 'DatabaseMySQL.php';

$db = Database::getInstance();

// Search
$search = isset($_GET['search']) ? trim($_GET['search']) : "";

// Pagination
$limit = 10;
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$page  = $page < 1 ? 1 : $page;
$offset = ($page - 1) * $limit;

// Count total records
$countSql = "SELECT COUNT(*) AS total FROM contracts WHERE name LIKE ?";
$countStmt = $db->query($countSql, ["%$search%"]);
$totalRows = $countStmt->fetch()['total'];
$totalPages = ceil($totalRows / $limit);

// Fetch contracts
$sql = "SELECT * FROM contracts WHERE name LIKE ? LIMIT $limit OFFSET $offset";
$stmt = $db->query($sql, ["%$search%"]);
$contracts = $stmt->fetchAll();
?>

<!-- 🔍 Search Bar -->
<form method="get">
    <input type="text" name="search" placeholder="Search by name"
           value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
</form>

<br>

<!-- 📋 Contracts Table -->
<table border="1" cellpadding="8">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Actions</th>
    </tr>

    <?php if ($contracts): ?>
        <?php foreach ($contracts as $contract): ?>
            <tr>
                <td><?php echo htmlspecialchars($contract['id']); ?></td>
                <td><?php echo htmlspecialchars($contract['name']); ?></td>
                <td>
                    <a href="delete.php?id=<?php echo htmlspecialchars($contract['id']); ?>"
                       onclick="return confirm('Are you sure you want to delete this contract?');">
                        Delete
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="3">No results found</td>
        </tr>
    <?php endif; ?>
</table>

<br>

<!-- 📄 Pagination -->
<?php for ($i = 1; $i <= $totalPages; $i++): ?>
    <a href="?page=<?php echo $i; ?>&search=<?php echo htmlspecialchars($search); ?>">
        <?php echo $i; ?>
    </a>
<?php endfor; ?>
