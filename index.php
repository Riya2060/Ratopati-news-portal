<?php
include 'includes/header.php'; 
include 'config/config.php';  // your DB connection
echo '<div style="background-color:#fff3f3; color:#cc0000; padding:10px; text-align:center; font-weight:bold; border-bottom:1px solid #ccc;">';
echo '🗓️ ' . date("l, F j, Y"); // Example: Thursday, July 25, 2025
echo '</div>';


// Get one big news post (latest)
$stmtBig = $pdo->prepare("
    SELECT p.*, a.name AS author_name
    FROM posts p
    LEFT JOIN authors a ON p.author_id = a.id
    ORDER BY p.created_at DESC
    LIMIT 1
");
$stmtBig->execute();
$bigNews = $stmtBig->fetch(PDO::FETCH_ASSOC);

// Get next 3 small news posts (excluding big)
$stmtSmall = $pdo->prepare("
    SELECT p.*, a.name AS author_name
    FROM posts p
    LEFT JOIN authors a ON p.author_id = a.id
    WHERE p.id != :bigId
    ORDER BY p.created_at DESC
    LIMIT 3
");
$bigId = $bigNews['id'] ?? 0;
$stmtSmall->execute(['bigId' => $bigId]);
$smallNews = $stmtSmall->fetchAll(PDO::FETCH_ASSOC);
?>

<link rel="stylesheet" href="assests/css/style.css">

<section class="latest-news-section">
  <h2 class="section-title">Latest News</h2>
  <div class="news-grid">
    <!-- Left big news -->
    <div class="main-news-card">
      <?php if ($bigNews): ?>
        <a href="post.php?id=<?= $bigNews['id'] ?>">
          <img src="assests/images/<?= htmlspecialchars($bigNews['image']) ?>" alt="<?= htmlspecialchars($bigNews['title']) ?>" />
        </a>
        <div class="news-text">
          <h3><?= htmlspecialchars($bigNews['title']) ?></h3>
        </div>
      <?php else: ?>
        <p>No big news found.</p>
      <?php endif; ?>
    </div>

    <!-- Right list of small news -->
    <div class="side-news">
      <?php if (count($smallNews) > 0): ?>
        <?php foreach ($smallNews as $news): ?>
          <div class="small-news">
            <a href="post.php?id=<?= $news['id'] ?>">
              <img src="assests/images/<?= htmlspecialchars($news['image']) ?>" alt="<?= htmlspecialchars($news['title']) ?>" />
            </a>
            <p><?= htmlspecialchars($news['title']) ?></p>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p>No small news found.</p>
      <?php endif; ?>
    </div>
  </div>
</section>
<!-- More News Section (Static Design) -->
<section class="more-news-section" style="padding: 40px 20px; background-color: #f9f9f9;">
  <h2 class="section-title" style="text-align:center; color:#cc0000; margin-bottom: 30px;">More News</h2>
  <div class="more-news-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; max-width: 1000px; margin: auto;">
    
    <!-- News Card 1 -->
    <div class="news-card" style="background: white; border: 1px solid #ddd; border-radius: 5px; overflow: hidden;">
      <img src="assests/images/image3.png" alt="Sample News 1" style="width: 100%; height: 140px; object-fit: cover;">
      <div style="padding: 10px;">
        <p style="font-weight: bold;">Sample News Headline One</p>
      </div>
    </div>

    <!-- News Card 2 -->
    <div class="news-card" style="background: white; border: 1px solid #ddd; border-radius: 5px; overflow: hidden;">
      <img src="assests/images/image5.png" alt="Sample News 2" style="width: 100%; height: 140px; object-fit: cover;">
      <div style="padding: 10px;">
        <p style="font-weight: bold;">Sample News Headline Two</p>
      </div>
    </div>

    <!-- News Card 3 -->
    <div class="news-card" style="background: white; border: 1px solid #ddd; border-radius: 5px; overflow: hidden;">
      <img src="assests/images/image4.png" alt="Sample News 3" style="width: 100%; height: 140px; object-fit: cover;">
      <div style="padding: 10px;">
        <p style="font-weight: bold;">Sample News Headline Three</p>
      </div>
    </div>

    <!-- News Card 4 -->
    <div class="news-card" style="background: white; border: 1px solid #ddd; border-radius: 5px; overflow: hidden;">
      <img src="assests/images/image6.png" alt="Sample News 4" style="width: 100%; height: 140px; object-fit: cover;">
      <div style="padding: 10px;">
        <p style="font-weight: bold;">Sample News Headline Four</p>
      </div>
    </div>

  </div>
</section>

<!-- About Section -->
<section id="about" class="footer-section grey-bg" onclick="window.location.href='about.php';" style="cursor: pointer;">
  <div class="container">
    <h2>About Us</h2>
    <p>Ratopati News is your trusted source for the latest updates from Nepal and around the world. We are dedicated to delivering unbiased, fast, and accurate news covering politics, economy, technology, entertainment, and more.</p>
  </div>
</section>

<!-- Contact Section -->
<section id="contact" class="footer-section grey-bg" onclick="window.location.href='contact.php';" style="cursor: pointer;">
  <div class="container">
    <h2>Contact Us</h2>
    <p>Email: contact@ratopatinews.com</p>
    <p>Phone: +977-1-1234567</p>
    <p>Address: Ratopati Media Pvt. Ltd., Pokhara, Nepal</p>
  </div>
</section>


<?php
include 'includes/footer.php';
?>
