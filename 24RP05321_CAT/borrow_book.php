<?php
include 'config.php';
redirectIfNotLoggedIn();

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_id'])) {
    $book_id = $_POST['book_id'];
    $student_id = $_SESSION['user_id'];
    
    $database = new Database();
    $db = $database->getConnection();
    
    try {
        $db->beginTransaction();
        
        // Check if book is available
        $check_query = "SELECT availability_status FROM books WHERE book_id = :book_id FOR UPDATE";
        $check_stmt = $db->prepare($check_query);
        $check_stmt->bindParam(':book_id', $book_id);
        $check_stmt->execute();
        
        if ($check_stmt->rowCount() == 0) {
            throw new Exception("Book not found.");
        }
        
        $book = $check_stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($book['availability_status'] != 'available') {
            throw new Exception("Book is not available for borrowing.");
        }
        
        // Update book status
        $update_book = "UPDATE books SET availability_status = 'borrowed' WHERE book_id = :book_id";
        $update_stmt = $db->prepare($update_book);
        $update_stmt->bindParam(':book_id', $book_id);
        $update_stmt->execute();
        
        // Create borrow record
        $borrow_date = date('Y-m-d');
        $insert_borrow = "INSERT INTO borrowed_books (student_id, book_id, borrow_date) 
                         VALUES (:student_id, :book_id, :borrow_date)";
        $borrow_stmt = $db->prepare($insert_borrow);
        $borrow_stmt->bindParam(':student_id', $student_id);
        $borrow_stmt->bindParam(':book_id', $book_id);
        $borrow_stmt->bindParam(':borrow_date', $borrow_date);
        $borrow_stmt->execute();
        
        $db->commit();
        
        $_SESSION['success'] = "Book borrowed successfully!";
        header("Location: dashboard.php");
        exit();
        
    } catch (Exception $e) {
        $db->rollBack();
        $_SESSION['error'] = $e->getMessage();
        header("Location: books.php");
        exit();
    }
} else {
    header("Location: books.php");
    exit();
}
?>