<?php
include __DIR__ . '/includes/header.php';
include __DIR__ . '/config/config.php';

$category_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($category_id <= 0) {
  echo "Invalid category.";
  exit;
}

// Get the category name
$catStmt = $pdo->prepare("SELECT name FROM categories WHERE id = :id");
$catStmt->execute(['id' => $category_id]);
$category = $catStmt->fetchColumn();

if (!$category) {
  echo "Category not found.";
  exit;
}

// Fetch posts in the selected category
$sql = "
  SELECT p.*
  FROM posts p
  WHERE p.category_id = :cat_id AND p.status = 'published'
  ORDER BY p.created_at DESC
";
$stmt = $pdo->prepare($sql);
$stmt->execute(['cat_id' => $category_id]);
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch recent posts
$recentSql = "SELECT id, title, image FROM posts WHERE status = 'published' ORDER BY created_at DESC LIMIT 5";
$recent_results = $pdo->query($recentSql)->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="../assets/css/style.css" />

<div class="news-container">
  <div class="news-content">
    <h1><?php echo htmlspecialchars($category); ?> News</h1>

    <?php if ($posts): ?>
      <?php foreach ($posts as $post): ?>
        <div class="category-post-preview" onclick="window.location='post.php?id=<?php echo $post['id']; ?>'">
          <img src="../assests/images/<?php echo htmlspecialchars($post['image']); ?>" alt="">
          <div class="category-post-info">
            <h2><?php echo htmlspecialchars($post['title']); ?></h2>
            <p><?php echo htmlspecialchars(substr($post['content'], 0, 150)); ?>...</p>
            <span><?php echo date("F j, Y", strtotime($post['created_at'])); ?></span>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <p>No published posts found in this category.</p>
    <?php endif; ?>
  </div>

  <aside class="sidebar">
    <h3>Recent Update</h3>
    <div class="recent-news">
      <?php foreach ($recent_results as $recent): ?>
        <div class="recent-item" onclick="window.location='post.php?id=<?php echo $recent['id']; ?>'">
          <img src="../assests/images/<?php echo htmlspecialchars($recent['image']); ?>" alt="">
          <p><?php echo htmlspecialchars($recent['title']); ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </aside>
</div>

<?php include 'includes/footer.php'; ?>
