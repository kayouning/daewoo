<?php// Check if ID is provided via GET parameterif (isset($_GET['id'])) {
    $id_to_find = $_GET['id'];

    // Read the login.php file
    $file = 'login.php';
    $content = file_get_contents($file);

    // Perform a simple search for the ID in the content
    $position = strpos($content, $id_to_find);

    if ($position !== false) {
        echo "ID '$id_to_find' found in login.php";
    } else {
        echo "ID '$id_to_find' not found in login.php";
    }
} else {
    echo "Please provide an ID parameter.";
}
?>