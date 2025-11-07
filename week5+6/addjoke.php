<?php
if (isset($_POST['joketext'])) {
    try {
        include 'includes/DatabaseConnection.php';
        include 'includes/DataBaseFunctions.php';
        // Handle image upload (optional)
        // $imageFilename = null;
        // if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
        //     if ($_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        //         throw new Exception('File upload error.');
        //     }
        //     // Basic MIME check
        //     $finfo = finfo_open(FILEINFO_MIME_TYPE);
        //     $mime = finfo_file($finfo, $_FILES['image']['tmp_name']);
        //     finfo_close($finfo);

        //     $allowed = ['image/jpeg', 'image/png', 'image/gif'];
        //     if (!in_array($mime, $allowed, true)) {
        //         throw new Exception('Only JPG, PNG and GIF images are allowed.');
        //     }

        //     // Create a safe unique filename
        //     $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        //     $basename = bin2hex(random_bytes(8));
        //     $imageFilename = $basename . '.' . $ext;

        //     $target = __DIR__ . '/images/' . $imageFilename;
        //     if (!move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
        //         throw new Exception('Failed to move uploaded file.');
        //     }
        // }

        // // Insert into database (use bound category id, not hard-coded 3)
        // $sql = 'INSERT INTO joke (joketext, jokedate, image, authorid, categoryid) VALUES (:joketext, CURDATE(), :image, :authorid, :categoryid)';
        // $stmt = $pdo->prepare($sql);
        // $stmt->bindValue(':joketext', $_POST['joketext']);
        // $stmt->bindValue(':authorid', $_POST['authors']);
        // // allow NULL if no image uploaded
        // if ($imageFilename === null) {
        //     $stmt->bindValue(':image', null, PDO::PARAM_NULL);
        // } else {
        //     $stmt->bindValue(':image', $imageFilename);
        // }
        // // bind category id (allow NULL if nothing selected)
        // if (isset($_POST['categories']) && $_POST['categories'] !== '') {
        //     $stmt->bindValue(':categoryid', (int)$_POST['categories'], PDO::PARAM_INT);
        // } else {
        //     $stmt->bindValue(':categoryid', null, PDO::PARAM_NULL);
        // }

        // $stmt->execute();

        insertJoke($pdo, $_POST['joketext'], $_POST['authors'], $_POST['categories']);
        header('location: jokes.php');
        
    } catch (Exception $e) {
        $title = 'An error has occurred';
        $output = 'Error: ' . $e->getMessage();
    }
} else {
    include 'includes/DatabaseConnection.php';
    include 'includes/DataBaseFunctions.php';
    $title = 'Add a new joke';
    $authors = allAuthors($pdo);
    $categories = allCategories($pdo);
    ob_start();
    include 'templates/addjoke.html.php';
    $output = ob_get_clean();
}
include 'templates/layout.html.php';