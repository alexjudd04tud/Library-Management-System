<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "web_dev";


$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$books = [];
$reservedBooks = [];
$loggedIn = isset($_SESSION['username']); 
$booksPerPage = 5; 
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1; 


if ($_SERVER["REQUEST_METHOD"] == "POST" && !$loggedIn) {
    $inputUsername = $_POST['username'];
    $inputPassword = $_POST['password'];

   
    $stmt = $conn->prepare("SELECT Password, FirstName, SurName FROM users WHERE UserName = ?");
    
    if ($stmt === false) {
        
        echo "Error preparing statement: " . $conn->error;
        exit;
    }

    $stmt->bind_param("s", $inputUsername);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($dbPassword, $firstName, $surname);
        $stmt->fetch();

        
        if ($inputPassword == $dbPassword) {
            $_SESSION['username'] = $inputUsername;
            $_SESSION['firstName'] = $firstName;
            $_SESSION['surname'] = $surname;
            $loggedIn = true;
        } else {
            echo '<span style="color: red;">Invalid password.</span>';
        }
    } else {
        echo '<span style="color: red;">No user found with that username.</span>';
    }

    $stmt->close();
}


$totalBooksResult = $conn->query("SELECT COUNT(*) AS total FROM books");
$totalBooks = $totalBooksResult->fetch_assoc()['total'];
$totalPages = ceil($totalBooks / $booksPerPage);

$offset = ($page - 1) * $booksPerPage;
$query = "SELECT b.BookTitle, b.ISBN, b.Author, b.Year, b.Edition, c.CategoryDescription 
          FROM books b 
          JOIN categories c ON b.Category = c.CategoryID 
          LIMIT ?, ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $offset, $booksPerPage);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $books[] = $row;
    }
}
$stmt->close();


$reservedBooks = [];
if ($loggedIn) {
    $stmt = $conn->prepare("SELECT b.BookTitle, b.Author, b.Year, b.ISBN 
                            FROM reservations r 
                            JOIN books b ON r.ISBN = b.ISBN 
                            JOIN users u ON r.UserName = u.UserName 
                            WHERE u.UserName = ?");
    $stmt->bind_param("s", $_SESSION['username']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $reservedBooks[] = $row;
        }
    }
    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library System</title>
    <style>

        .pagination {
            position: fixed;
            bottom: 10px;
            left: 10px;
            color: white;
            font-weight: bold;
        }

        .pagination a {
            color: white;
            text-decoration: none;
            padding: 5px 10px;
        }

        .pagination a:hover {
            background-color: rgba(255, 255, 255, 0.2);
        }
    </style>
</head>
<body>

<header>
    <?php include 'header.php'; ?>
</header>

<?php if ($loggedIn): ?>
    
    <div class="logout-container">
        <div class="welcome-message">
            <p>Welcome back, <strong><?php echo htmlspecialchars($_SESSION['firstName'] . ' ' . $_SESSION['surname']); ?></strong>!</p>
            <p>You are currently logged in as: <em><?php echo htmlspecialchars($_SESSION['username']); ?></em></p>
        </div>
        <form action="logout.php" method="POST" class="logout-form">
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </div>

    
    <?php if (!empty($reservedBooks)): ?>
        <div class="reserved-books">
            <h2>Your Reserved Books</h2>
            <div class="table-container">
                <table border="1" cellpadding="10" cellspacing="0">
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Year</th>
                        <th>ISBN</th>
                    </tr>
                    <tbody>
                        <?php foreach ($reservedBooks as $book): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($book['BookTitle']); ?></td>
                                <td><?php echo htmlspecialchars($book['Author']); ?></td>
                                <td><?php echo htmlspecialchars($book['Year']); ?></td>
                                <td><?php echo htmlspecialchars($book['ISBN']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <p style="color: white;">No books reserved yet.</p>
    <?php endif; ?>

    
    <?php if (!empty($books)): ?>
        <div class="available-books">
            <h2>Available Books</h2>
            <div class="table-container">
                <table border="1" cellpadding="10" cellspacing="0">
                    <tr>
                        <th>Title</th>
                        <th>Author</th>
                        <th>Year</th>
                        <th>ISBN</th>
                        <th>Category</th>
                        <th>Edition</th>
                        <th>Action</th>
                    </tr>
                    <tbody>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($book['BookTitle']); ?></td>
                            <td><?php echo htmlspecialchars($book['Author']); ?></td>
                            <td><?php echo htmlspecialchars($book['Year']); ?></td>
                            <td><?php echo htmlspecialchars($book['ISBN']); ?></td>
                            <td><?php echo htmlspecialchars($book['CategoryDescription']); ?></td>
                            <td><?php echo htmlspecialchars($book['Edition']); ?></td>
                            <td>
                                <?php
                                // Checks if the book is already reserved by the user
                                $isReserved = in_array($book['ISBN'], array_column($reservedBooks, 'ISBN'));

                                if ($isReserved) {
                                    echo "<form action='reserve.php' method='POST'>
                                            <input type='hidden' name='bookID' value='" . $book['ISBN'] . "'>
                                            <button type='submit'>Unreserve</button>
                                        </form>";
                                } else {
                                    echo "<form action='reserve.php' method='POST'>
                                            <input type='hidden' name='bookID' value='" . $book['ISBN'] . "'>
                                            <button type='submit'>Reserve</button>
                                        </form>";
                                }
                                ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php else: ?>
        <p>No books available.</p>
    <?php endif; ?>

  
    <div class="pagination">
        <?php if ($page > 1): ?>
            <a href="?page=<?php echo $page - 1; ?>">&laquo; Previous</a>
        <?php endif; ?>
        <span>Page <?php echo $page; ?> of <?php echo $totalPages; ?></span>
        <?php if ($page < $totalPages): ?>
            <a href="?page=<?php echo $page + 1; ?>">Next &raquo;</a>
        <?php endif; ?>
    </div>

<?php else: ?>
    
    <form action="login.php" method="POST">
        <h2>Login Page</h2>
        <label for="username">Username:</label>
        <input type="text" id="username" placeholder="Enter Username:" name="username" required><br><br>
        <label for="password">Password:</label>
        <input type="password" id="password" placeholder="Enter Password" name="password" required><br><br>
        <p>New to the library? <a href="register.php">Create an account</a></p>
        <button type="submit">Login</button>
    </form>
<?php endif; ?>

</body>
</html>
