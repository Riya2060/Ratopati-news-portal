<?php
include __DIR__ . '/includes/header.php';
include __DIR__ . '/config/config.php'; // contains $pdo PDO connection

// Get ID from URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
  echo "Invalid post ID.";
  exit;
}

// Fetch post with author
$sql = "
  SELECT p.*, a.name AS author_name
  FROM posts p
  LEFT JOIN authors a ON p.author_id = a.id
  WHERE p.id = :id
";
$stmt = $pdo->prepare($sql);
$stmt->execute(['id' => $id]);
$post = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$post) {
  echo "Post not found.";
  exit;
}

// Fetch recent posts excluding current
$recentSql = "
  SELECT id, title, image
  FROM posts
  WHERE id != :id
  ORDER BY created_at DESC
  LIMIT 5
";
$recentStmt = $pdo->prepare($recentSql);
$recentStmt->execute(['id' => $id]);
$recent_results = $recentStmt->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="../assets/css/style.css" />

<div class="news-container">
  <div class="news-content">
    <h1><?php echo htmlspecialchars($post['title']); ?></h1>

    <div class="meta-info">
      <img src="../assests/images/logo.png" alt="Site Logo" />
      <span><?php echo htmlspecialchars($post['author_name'] ?? 'Unknown'); ?></span> •
      <span><?php echo date("F j, Y", strtotime($post['created_at'])); ?></span>
      <div class="share-buttons">
        <button>📘</button>
        <button>🐦</button>
        <button>📩</button>
      </div>
    </div>

    <img class="main-article-img" src="../assests/images/<?php echo htmlspecialchars($post['image']); ?>" alt="Main Image" />

    <?php
    // Assuming content paragraphs separated by double newlines
    $paragraphs = explode("\n\n", $post['content']);
    foreach ($paragraphs as $para) {
      echo "<p>" . nl2br(htmlspecialchars(trim($para))) . "</p>";
    }
    ?>
  </div>

  <aside class="sidebar">
    <h3>Recent Update</h3>
    <div class="recent-news">
      <?php foreach ($recent_results as $recent) { ?>
        <div class="recent-item" onclick="window.location='post.php?id=<?php echo $recent['id']; ?>'">
          <img src="../assests/images/<?php echo htmlspecialchars($recent['image']); ?>" alt="">
          <p><?php echo htmlspecialchars($recent['title']); ?></p>
        </div>
      <?php } ?>
    </div>
  </aside>
</div>

<?php include 'includes/footer.php'; ?>
