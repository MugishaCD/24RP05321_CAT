<?php
include 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Get user's borrowed books
$borrowed_books = [];
try {
    $query = "SELECT b.title, b.author, bb.borrow_date, bb.return_date, bb.status 
              FROM borrowed_books bb 
              JOIN books b ON bb.book_id = b.book_id 
              WHERE bb.student_id = :student_id 
              ORDER BY bb.borrow_date DESC";
    $stmt = $db->prepare($query);
    $stmt->bindParam(':student_id', $_SESSION['user_id']);
    $stmt->execute();
    $borrowed_books = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $error = "Error loading borrowed books: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - RP Karongi Library</title>
    <link href="bootstrap-5.3.8-dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <style>
        .dashboard-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 3rem 0;
            margin-bottom: 2rem;
        }
        .stats-card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }
        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        .book-cover {
            width: 60px;
            height: 80px;
            background: linear-gradient(45deg, #667eea, #764ba2);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.8rem;
            text-align: center;
            padding: 5px;
        }
        .welcome-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 15px;
        }
        .quick-actions .btn {
            border-radius: 25px;
            padding: 10px 25px;
            margin: 5px;
            transition: all 0.3s ease;
        }
        .quick-actions .btn:hover {
            transform: translateY(-2px);
        }
        .table-hover tbody tr {
            transition: all 0.3s ease;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.1);
            transform: translateX(5px);
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>

    <!-- Dashboard Header -->
    <section class="dashboard-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1 class="display-4 fw-bold">Welcome Back, <?php echo htmlspecialchars($_SESSION['username']); ?>! 👋</h1>
                    <p class="lead mb-0">Student ID: <?php echo htmlspecialchars($_SESSION['student_id']); ?></p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="book-cover mx-auto">
                        <div><?php echo substr(htmlspecialchars($_SESSION['username']), 0, 10); ?></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="container">
        <!-- Quick Stats -->
        <div class="row mb-5">
            <div class="col-md-3 mb-4">
                <div class="card stats-card h-100">
                    <div class="card-body text-center p-4">
                        <div class="stats-icon mx-auto" style="background: linear-gradient(135deg, #667eea, #764ba2);">
                            <span>📚</span>
                        </div>
                        <h3 class="fw-bold text-primary"><?php echo count($borrowed_books); ?></h3>
                        <p class="text-muted mb-0">Books Borrowed</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card stats-card h-100">
                    <div class="card-body text-center p-4">
                        <div class="stats-icon mx-auto" style="background: linear-gradient(135deg, #4CAF50, #45a049);">
                            <span>✅</span>
                        </div>
                        <h3 class="fw-bold text-success"><?php 
                            $returned = array_filter($borrowed_books, function($book) {
                                return $book['status'] === 'returned';
                            });
                            echo count($returned);
                        ?></h3>
                        <p class="text-muted mb-0">Books Returned</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card stats-card h-100">
                    <div class="card-body text-center p-4">
                        <div class="stats-icon mx-auto" style="background: linear-gradient(135deg, #ff6b6b, #ee5a52);">
                            <span>⏳</span>
                        </div>
                        <h3 class="fw-bold text-danger"><?php 
                            $borrowed = array_filter($borrowed_books, function($book) {
                                return $book['status'] === 'borrowed';
                            });
                            echo count($borrowed);
                        ?></h3>
                        <p class="text-muted mb-0">Currently Reading</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card stats-card h-100">
                    <div class="card-body text-center p-4">
                        <div class="stats-icon mx-auto" style="background: linear-gradient(135deg, #FFA500, #ff8c00);">
                            <span>⭐</span>
                        </div>
                        <h3 class="fw-bold text-warning">0</h3>
                        <p class="text-muted mb-0">Favorites</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <div class="row mb-5">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">📊 Admin Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="quick-actions text-center">
                            <a href="admin_books.php" class="btn btn-primary">Manage Books</a>
                            <a href="books.php" class="btn btn-success">Add New Book</a>
                            <a href="#" class="btn btn-info">View Reports</a>
                            <a href="#" class="btn btn-warning">Manage Users</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- Borrowed Books Section -->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">📖 My Borrowed Books</h5>
                        <a href="books.php" class="btn btn-primary btn-sm">Browse More Books</a>
                    </div>
                    <div class="card-body">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>

                        <?php if (empty($borrowed_books)): ?>
                            <div class="text-center py-5">
                                <div style="font-size: 4rem;">📚</div>
                                <h4 class="text-muted mt-3">No Books Borrowed Yet</h4>
                                <p class="text-muted">Start exploring our library collection and borrow your first book!</p>
                                <a href="books.php" class="btn btn-primary btn-lg mt-3">
                                    <span>Browse Books</span>
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Book</th>
                                            <th>Title</th>
                                            <th>Author</th>
                                            <th>Borrow Date</th>
                                            <th>Return Date</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($borrowed_books as $book): ?>
                                            <tr>
                                                <td>
                                                    <div class="book-cover">
                                                        <div><?php echo substr(htmlspecialchars($book['title']), 0, 10); ?>...</div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <strong><?php echo htmlspecialchars($book['title']); ?></strong>
                                                </td>
                                                <td><?php echo htmlspecialchars($book['author']); ?></td>
                                                <td>
                                                    <span class="badge bg-light text-dark">
                                                        <?php echo htmlspecialchars($book['borrow_date']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if ($book['return_date']): ?>
                                                        <span class="badge bg-success">
                                                            <?php echo htmlspecialchars($book['return_date']); ?>
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-warning text-dark">Not Returned</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <span class="badge <?php echo $book['status'] == 'borrowed' ? 'bg-danger' : 'bg-success'; ?>">
                                                        <?php echo ucfirst($book['status']); ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="row mt-5">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">📈 Recent Activity</h5>
                    </div>
                    <div class="card-body">
                        <div class="list-group list-group-flush">
                            <?php if (!empty($borrowed_books)): ?>
                                <?php 
                                $recent_activities = array_slice($borrowed_books, 0, 3);
                                foreach ($recent_activities as $activity): 
                                ?>
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="fw-bold"><?php echo htmlspecialchars($activity['title']); ?></span>
                                            <small class="text-muted d-block">
                                                <?php echo $activity['status'] === 'borrowed' ? 'Borrowed on' : 'Returned on'; ?>
                                                <?php echo $activity['status'] === 'borrowed' ? $activity['borrow_date'] : $activity['return_date']; ?>
                                            </small>
                                        </div>
                                        <span class="badge <?php echo $activity['status'] === 'borrowed' ? 'bg-primary' : 'bg-success'; ?>">
                                            <?php echo ucfirst($activity['status']); ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center py-3 text-muted">
                                    No recent activity
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'footer.php'; ?>
    <script src="bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>