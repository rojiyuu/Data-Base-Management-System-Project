<?php
session_start();

//Check if the uploads directory exists, if not create it.
if (!is_dir('uploads')) {
    mkdir('uploads', 0755, true);
}

//Handle file upload
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["file"])) {
    $targetDir = "uploads/";
    $targetFile = $targetDir . basename($_FILES["file"]["name"]);
    $uploadOk = 1;
    $fileType = strtolower(pathinfo($targetFile,PATHINFO_EXTENSION));

    // Check if file already exists
    if (file_exists($targetFile)) {
        echo "Sorry, file already exists.";
        $uploadOk = 0;
    }

    // Check file size (adjust as needed)
    if ($_FILES["file"]["size"] > 5000000) { // 5MB limit
        echo "Sorry, your file is too large.";
        $uploadOk = 0;
    }

    // Allow certain file formats (adjust as needed)
    $allowedTypes = array("pdf", "doc", "docx", "txt", "zip", "jpg", "jpeg", "png");
    if (!in_array($fileType, $allowedTypes)) {
        echo "Sorry, only PDF, DOC, DOCX, TXT, ZIP, JPG, JPEG & PNG files are allowed.";
        $uploadOk = 0;
    }

    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.";
    // if everything is ok, try to upload file
    } else {
        if (move_uploaded_file($_FILES["file"]["tmp_name"], $targetFile)) {
            echo "The file ". htmlspecialchars( basename( $_FILES["file"]["name"])). " has been uploaded.";
        } else {
            echo "Sorry, there was an error uploading your file.";
        }
    }
}


//Handle file download
if (isset($_GET['download'])) {
    $file = $_GET['download'];
    $filePath = "uploads/" . $file;

    //Sanitize filename to prevent directory traversal attacks
    $sanitizedFileName = basename($file);
    $sanitizedFilePath = "uploads/" . $sanitizedFileName;

    if (file_exists($sanitizedFilePath)) {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename='.basename($sanitizedFilePath));
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($sanitizedFilePath));
        readfile($sanitizedFilePath);
        exit;
    } else {
        echo "File not found.";
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resources</title>
    <style>
        /*Your existing CSS*/
        .upload-area input[type="file"] {
            display: none; /*Hide the default file input*/
        }
    </style>
</head>
<body>

<div class="navbar">
    <span>LOGO</span>
    <div>
        <a id="home" href="home.php">Home</a>
        <a href="courses.php">Course</a>
        <a href="profile.php">Profile</a>
    </div>
</div>

<div class="container">
    <h2><span class="bordered-word">Discrete Mathematics</span></h2>

    <h3>Files:</h3>
    <div class="file-list" id="file-list">
        <?php
        $files = scandir('uploads/');
        foreach ($files as $file) {
            if ($file != "." && $file != "..") {
                echo "<div class='file'>";
                echo "<img src='https://via.placeholder.com/50' alt='File Icon'>";
                echo "<p><a href='?download=" . urlencode($file) . "'>" . $file . "</a></p>"; //Encode for safety
                echo "</div>";
            }
        }
        ?>
    </div>

    <form method="post" enctype="multipart/form-data">
        <input type="file" name="file" id="file-input">
        <input type="submit" value="Upload File">
    </form>

</div>

<script>
    const fileList = document.getElementById('file-list');

   
    function handleFileUpload(event) {
        const files = event.target.files;

        for (const file of files) {
            // Display uploaded files dynamically
            const fileDiv = document.createElement('div');
            fileDiv.className = 'file';
            fileDiv.innerHTML = `
                <img src="https://via.placeholder.com/50" alt="File Icon">
                <p>${file.name}</p>
            `;
            fileList.appendChild(fileDiv);
        }
    }

   
    function uploadFile() {
        document.getElementById('file-input').click();
    }
</script>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
        background-color: #f8f9fa;
    }
    .navbar {
        background-color: #04c149;
        color: rgb(243, 239, 239);
        padding: 6px 20px;
        margin-top: 0px;
        display:flex;
        justify-content: space-between;
        align-items: center;
        
    }
    .navbar h1 {
        margin: 0;
        font-size: 1.5em;
    }
    .navbar button {
        background-color: rgb(207, 218, 210);
        color: #369c24;
        border: none;
        padding: 10px 15px;
        border-radius: 15px;
        cursor: pointer;
    }
    .navbar a{
        margin: 30px;
        text-decoration: none;
    }


    .container {
        padding: 20px;
    }
    .file-list {
        display: flex;
        flex-wrap: wrap;
        gap: 20px;
    }
    .file {
        width: 150px;
        height: 150px;
        border: 1px solid #ddd;
        border-radius: 8px;
        background-color: #fff;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 10px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }
    .file img {
        width: 50px;
        height: 50px;
        margin-bottom: 10px;
    }
    .upload-area {
        
        padding: 20px;
        border: 2px dashed #369c24;
        border-radius: 8px;
        text-align: center;
        color: #007bff;
        position: relative;
        top: 17cm;
    }


    .bordered-word {
     display: inline-block; /* Ensures the border hugs the word */
    border: 2px solid #369c24; /* Thickness and color of the border */
     padding: 5px; /* Space between the word and the border */
     border-radius: 5px; /* Rounds the corners of the border (optional) */
     font-size: larger;
}
  
</style>

</body>
</html>
