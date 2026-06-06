<?php
    require_once("db_connect.php");

    $sql = "SELECT * FROM `genres`";
    $all_genre = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Selling Management System</title>
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.8/css/line.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="./css/main.css">
</head>
<body>
    <header><i class="uil uil-book-open"></i>BookNest<i class="uill uil-ellipsis-h"></i></header>

    <section>
    <div class="container-fluid px-10 row g-3">
    <div class="card mt-4 shadow-sm col-sm-3">
        <div class="card-header">
            <h4 class="mb-0">Add Book</h4>
        </div>
    <div class="card-body">  
        <form action="addBooks.php" method ="POST" enctype="multipart/form-data">
        <div class="col-md-15 mb-3">
            <label for="book_id">Book ID</label>
            <input type="number" name="book_id" required class="form-control">
        </div>
        <div class="col-md-15 mb-3>
            <label for="bookname">Book Name</label>
            <input type="text" name="book_name" required class="form-control">
        </div>
        <div class="col-md-15 mb-3>">
            <label for="genre">Genre</label>
                <select name="genre" class="form-select">
                <?php 
              
                while ($genre = mysqli_fetch_array(
                        $all_genre,MYSQLI_ASSOC)):; 
                ?>
                <option value="<?php echo $genre["genre"];
                ?>">
                <?php
                    echo $genre["genre"];
                ?>
                </option>
                <?php 
                    endwhile; 
                ?>
                </select>
                </div>
        <div class="col-md-15 mb-3">
            <label for="quantity">Quantity</label>
            <input type="number" name="quantity" required class="form-control">
        </div>
        <div class="col-md-15 mb-3">
            <label for="price">Price</label>
            <input type="number" name="price" required class="form-control">
        </div>
        <div class="col-md-15 mb-3">
            <label for="date">Date</label>
            <input type="date" name="date" required class="form-control">
        </div>
        <div class="container" style="margin: 20px">  
        </div>
        <div class="col-md-15 mb-20 d-grid gap-2 text-center">
            <br>
            <button type="submit" name="addBooks" class="btn btn-success">Add</button>
        </div>
        </?div> 
    </div>
</div>
        </form>
        <div class="container-fluid px-10 col">
    <div class="card mt-2 shadow-sm col-sm-20">
        <div class="card-header">
            <h4 class="mb-0">
                Books
            </h4>
        </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-stripped table-bordered">
                <thead>
                    <tr>
                    <th>Book ID</th>
                    <th>Book Name</th>
                    <th>Genre</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Date of Transaction</th>
                    <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $sql = "SELECT * FROM books";
                    $query = $conn->query($sql);
                        while($row = $query->fetch_assoc()){
                            $bookId = $row["Book_ID"];
                            $bookname = $row["Book_Name"];
                            $genre = $row['Genre'];
                            $quantity = $row["Books_Quantity"];
                            $price = $row["Books_Price"];
                            $date = $row["Date_of_Transaction"];
                ?>
                    <tr>

                    <td><?php echo $bookId ?></td>
                    <td><?php echo $bookname ?></td>
                    <td><?php echo $genre ?></td>
                    <td><?php echo $quantity ?></td>
                    <td><?php echo $price ?></td>
                    <td><?php echo $date ?></td>
                   
                    <td>
                        <button type="button" 
                                        class="btn btn-warning" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#editBooksModal"
                                        onclick='navigateEditbook(<?php echo $row["Book_ID"]; ?>, "<?php echo $row["Books_Quantity"]; ?>", "<?php echo $row["Books_Price"]; ?>");'>
                                        <i class="uil uil-pen"></i>
                                    </button>

                                    <button type="button" 
                                        class="btn btn-danger" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteConfirmationModal"
                                        onclick='navigateDeleteConfirmation(<?php echo $bookId; ?>);'>
                                        <i class="uil uil-trash-alt"></i>
                                    </button>
                    <?php
                     }
        
                    ?>
                    </tr>
                </tbody>         
            </table>
        </div>         
    </div>
</div>

<!--Edit Books Modal-->
<div class="modal fade" id="editBooksModal" tabindex="-1" aria-labelledby="editBooksModalLabel" aria-hidden="true" data-bs-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editBooksModalLabel">Edit Books</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <!-- Edit Books Form -->
                <form>
                    <div class="col-md-15 mb-3">
                        <label for="quantity">New/Updated Quantity</label>
                        <input type="number" name="quantity" id="booksQuantity" required class="form-control">
                    </div>
                    <div class="col-md-15 mb-3">
                        <label for="price">New/Upadated Price</label>
                        <input type="number" name="price" id="booksPrice" required class="form-control">
                    </div>
                    <br />
                    <button type="button" class="btn btn-primary" onclick='saveBooksChanges();'>Save</button>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteConfirmationModal" tabindex="-1" role="dialog" aria-labelledby="deleteConfirmationModalLabel" aria-hidden="true" data-bs-backdrop="static" data-keyboard="false">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteConfirmationModalLabel">Delete Confirmation</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
            </div>
            <div class="modal-body">
                <p>Are you sure you want to delete this book?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success" onclick="deleteBooks()">Yes</button>
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">No</button>
            </div>
        </div>
    </div>
</div>


<script type="text/javascript">
    function navigateEditbook(bookId, booksQuantity, booksPrice)
    {
        var editbooksModal = document.getElementById('editbooksModal');
        editbooksModal.setAttribute('Book_ID', bookId);

        var booksQuantity = document.getElementById('booksQuantity');
        var booksPrice = document.getElementById('booksPrice');
        
        
        booksQuantity.value = booksQuantity;
        booksPrice.value = booksPrice;

    }

    function navigateDeleteConfirmation(bookId)
    {
        var deleteConfirmationModal = document.getElementById('deleteConfirmationModal');
        deleteConfirmationModal.setAttribute('bookId', bookId);
    }

    function saveBooksChanges()
    {
        var editbooksModal = document.getElementById('editbooksModal');
        var bookId = editbooksModal.getAttribute('bookId');
        var booksQuantity = document.getElementById('booksQuantity');
        var booksPrice = document.getElementById('booksPrice');

        var params = {
            bookId: bookId,
            booksQuantity: booksQuantity.value,
            booksPrice: booksPrice.value,
            form: "Edit Category"
        };

    fetch('../includes/book-edit-delete-services.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(params)
        })
            .then(response => response.json())
            .then(data => {
                // Handle the response data
                //location.reload();
                if (data == 1)
                {
                    location.reload();
                }
                console.log(data);
            })
            .catch(error => {
                // Handle errors
                console.log(JSON.stringify(params));
                console.error('Error:', error);
            });
    }
</script>
</section>
</body>
</html>