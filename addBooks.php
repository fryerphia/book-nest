<?php 

require_once("db_connect.php");

  if(isset($_POST['addBooks'])) 
  {
    $bookId = $_POST['book_id'];
    $book_name = $_POST['book_name'];
    $genre = $_POST['genre'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $date = $_POST['date'];
   

    if(!empty($bookId) && !empty($book_name) && !empty($genre) && !empty($quantity) && !empty($price && !empty($date))){

      $stmt = $conn->prepare("INSERT INTO books (Book_ID, Book_Name, Genre, Books_Quantity, Books_Price, Date_of_Transaction) VALUES (?, ?, ?, ?, ?, ?)");
      $stmt->bind_param("sssiis", $bookId, $book_name, $genre, $quantity, $price, $date);

      if ($stmt->execute()) {
          header("Location: bookNest.php");
          exit();
      } else {
          echo "<script>alert('Failed to add the book. Please try again.')</script>";
      }

  }
    
}
?>