<?php
// Include necessary files for database connection and common functions
require_once('../inc/dbConn.php');
require_once('../inc/common.php');

// Define variables and initialize with empty values
$userid = $title = $contents = "";
$userid_err = $title_err = $contents_err = "";

// If form is submitted, process the data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate user ID
    if (empty(trim($_POST["userid"]))) {
        $userid_err = "Please enter your user ID.";
    } else {
        $userid = trim($_POST["userid"]);
    }

    // Validate title
    if (empty(trim($_POST["title"]))) {
        $title_err = "Please enter a title.";
    } else {
        $title = trim($_POST["title"]);
    }

    // Validate contents
    if (empty(trim($_POST["contents"]))) {
        $contents_err = "Please enter the contents.";
    } else {
        $contents = trim($_POST["contents"]);
    }

    // Check input errors before inserting into database
    if (empty($userid_err) && empty($title_err) && empty($contents_err)) {
        // Prepare an insert statement
        $sql = "INSERT INTO board (userid, title, contents, regdate, moddate, hit) 
                VALUES (?, ?, ?, NOW(), NOW(), 0)";

        if ($stmt = mysqli_prepare($conn, $sql)) {
            // Bind variables to the prepared statement as parameters
            mysqli_stmt_bind_param($stmt, "sss", $param_userid, $param_title, $param_contents);

            // Set parameters
            $param_userid = $userid;
            $param_title = $title;
            $param_contents = $contents;

            // Attempt to execute the prepared statement
            if (mysqli_stmt_execute($stmt)) {
                // Redirect to board_list.php after successful submission
                header("location: board_list.php");
                exit();
            } else {
                echo "Something went wrong. Please try again later.";
            }

            // Close statement
            mysqli_stmt_close($stmt);
        }
    }

    // Close connection
    mysqli_close($conn);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Post</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h2>Create New Post</h2>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="mb-3">
                <label for="userid" class="form-label">User ID:</label>
                <input type="text" class="form-control <?php echo (!empty($userid_err)) ? 'is-invalid' : ''; ?>" id="userid" name="userid" value="<?php echo $userid; ?>">
                <span class="invalid-feedback"><?php echo $userid_err; ?></span>
            </div>
            <div class="mb-3">
                <label for="title" class="form-label">Title:</label>
                <input type="text" class="form-control <?php echo (!empty($title_err)) ? 'is-invalid' : ''; ?>" id="title" name="title" value="<?php echo $title; ?>">
                <span class="invalid-feedback"><?php echo $title_err; ?></span>
            </div>
            <div class="mb-3">
                <label for="contents" class="form-label">Contents:</label>
                <textarea class="form-control <?php echo (!empty($contents_err)) ? 'is-invalid' : ''; ?>" id="contents" name="contents" rows="5"><?php echo $contents; ?></textarea>
                <span class="invalid-feedback"><?php echo $contents_err; ?></span>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
            <a href="board_list.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>