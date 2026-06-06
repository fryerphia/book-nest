<?php
	function savebooksChanges($bookDetails)
{
    // Connect to the database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "bookmanagementsystem";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        if (isset($booksDetails))
        {
            $data = json_decode($bookDetails);
            $sqlQuery = "UPDATE `books` SET `Books_Quantity`='".$data->booksQuantity."', `Books_Price`='".$data->booksPrice."' WHERE Book_ID = $data->booksId";
            
            $stmt = $conn->prepare($sqlQuery);
            $stmt->execute();

            echo true;
        }
        else {
            echo false;
        }  
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
}

unction deleteBooks($bookId)
{
    // Connect to the database
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "bookmanagementsystem";

    try {
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        if (isset($bookId))
        {
            $sqlQuery = "DELETE FROM `books` WHERE Book_ID = $bookId";
            
            $stmt = $conn->prepare($sqlQuery);
            $stmt->execute();

            echo true;
        }
        else {
            echo false;
        }  
    } catch (PDOException $e) {
        echo "Connection failed: " . $e->getMessage();
    }
}
?>