<?php
include 'config.php';

$database = new Database();
$db = $database->getConnection();

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';

$query = "SELECT * FROM books WHERE availability_status = 'available'";
$params = [];

if (!empty($search)) {
    $query .= " AND (title LIKE :search OR author LIKE :search)";
    $params[':search'] = "%$search%";
}

if (!empty($category) && $category != 'all') {
    $query .= " AND category = :category";
    $params[':category'] = $category;
}

$query .= " ORDER BY title ASC";

$stmt = $db->prepare($query);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->execute();
$books = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get categories for filter
$category_stmt = $db->query("SELECT DISTINCT category FROM books ORDER BY category");
$categories = $category_stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Books - RP Karongi Library</title>
    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <style>
        .books-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
            border-radius: 0 0 20px 20px;
        }
        .book-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            overflow: hidden;
        }
        .book-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        .book-cover {
            height: 200px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2rem;
            position: relative;
            overflow: hidden;
        }
        .book-cover::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" fill="%23ffffff" opacity="0.1"><path d="M20,20 L80,20 L80,80 L20,80 Z"/></svg>');
        }
        .book-title {
            font-weight: 700;
            color: #2c3e50;
            line-height: 1.3;
            margin-bottom: 0.5rem;
        }
        .book-author {
            color: #6c757d;
            font-weight: 500;
            margin-bottom: 1rem;
        }
        .book-category {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .availability-badge {
            background: #28a745;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }
        .search-section {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        .results-count {
            color: #6c757d;
            font-weight: 500;
            margin-bottom: 1rem;
        }
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: #6c757d;
        }
        .empty-state-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <!-- Books Header -->
    <section class="books-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4 fw-bold">📚 Our Book Collection</h1>
                    <p class="lead mb-0">Discover thousands of books waiting for you to explore</p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="book-cover rounded-circle mx-auto" style="width: 100px; height: 100px;">
                        <span>📖</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <!-- Search Section -->
        <div class="search-section">
            <div class="row">
                <div class="col-lg-12">
                    <h4 class="fw-bold mb-4">🔍 Find Your Next Read</h4>
                    
                    <!-- Search and Filter Form -->
                    <form method="GET" class="row g-3">
                        <div class="col-md-6">
                            <div class="input-group">
                                <span class="input-group-text bg-primary text-white">
                                    <i>🔎</i>
                                </span>
                                <input type="text" class="form-control" name="search" 
                                       placeholder="Search by title or author..." 
                                       value="<?php echo htmlspecialchars($search); ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="input-group">
                                <span class="input-group-text bg-secondary text-white">
                                    <i>📂</i>
                                </span>
                                <select class="form-select" name="category">
                                    <option value="all">All Categories</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?php echo htmlspecialchars($cat); ?>" 
                                            <?php echo $category == $cat ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($cat); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100 fw-bold">
                                <span>Search</span>
                            </button>
                        </div>
                    </form>

                    <!-- Results Count -->
                    <?php if (!empty($search) || !empty($category) && $category != 'all'): ?>
                        <div class="results-count mt-3">
                            Found <?php echo count($books); ?> book(s) 
                            <?php if (!empty($search)): ?>
                                matching "<?php echo htmlspecialchars($search); ?>"
                            <?php endif; ?>
                            <?php if (!empty($category) && $category != 'all'): ?>
                                in <?php echo htmlspecialchars($category); ?> category
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Books Grid -->
        <div class="row">
            <?php if (empty($books)): ?>
                <div class="col-12">
                    <div class="empty-state">
                        <div class="empty-state-icon">📚</div>
                        <h4>No Books Found</h4>
                        <p class="mb-4">We couldn't find any books matching your criteria.</p>
                        <a href="books.php" class="btn btn-primary">View All Books</a>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($books as $book): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card book-card h-100">
                            <!-- Book Cover -->
                            <div class="book-cover">
                                <span><?php echo getBookEmoji($book['category']); ?></span>
                            </div>
                            
                            <div class="card-body d-flex flex-column">
                                <!-- Book Info -->
                                <h5 class="book-title"><?php echo htmlspecialchars($book['title']); ?></h5>
                                <p class="book-author">by <?php echo htmlspecialchars($book['author']); ?></p>
                                
                                <!-- Category and Availability -->
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <span class="book-category"><?php echo htmlspecialchars($book['category']); ?></span>
                                    <span class="availability-badge">Available</span>
                                </div>
                                
                                <!-- Borrow Button -->
                                <div class="mt-auto">
                                    <?php if (isset($_SESSION['user_id'])): ?>
                                        <form method="POST" action="borrow_book.php">
                                            <input type="hidden" name="book_id" value="<?php echo $book['book_id']; ?>">
                                            <button type="submit" class="btn btn-primary w-100 fw-bold">
                                                <span>📚 Borrow Book</span>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <a href="login.php" class="btn btn-outline-primary w-100 fw-bold">
                                            <span>🔐 Login to Borrow</span>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Load More Section (if needed) -->
        <?php if (!empty($books) && count($books) >= 6): ?>
            <div class="row mt-4">
                <div class="col-12 text-center">
                    <button class="btn btn-outline-primary btn-lg">
                        <span>Load More Books</span>
                    </button>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <?php include 'footer.php'; ?>
    <script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// Helper function to get emoji based on category
function getBookEmoji($category) {
    $emojis = [
        'Programming' => '💻',
        'Web Development' => '🌐',
        'Database' => '🗄️',
        'Science' => '🔬',
        'Mathematics' => '📐',
        'History' => '📜',
        'Literature' => '📖',
        'Art' => '🎨',
        'Music' => '🎵',
        'Business' => '💼',
        'Psychology' => '🧠',
        'Philosophy' => '💭'
    ];
    
    return $emojis[$category] ?? '📚';
}
?>