<?php

require('databasea.php');
//File Upload Section
if (isset($_POST['upload'])) {
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf', 'docx'];
    $uploadedFileName = $_FILES['file']['name'];
    $fileExtension = strtolower(pathinfo($uploadedFileName, PATHINFO_EXTENSION));
    if (in_array($fileExtension, $allowedExtensions)) {
        $targetDirectory = "upload/";
        $targetFilePath = $targetDirectory . $uploadedFileName;

        if (move_uploaded_file($_FILES['file']['tmp_name'], $targetFilePath)) {
            $userInput = $_POST['title'];
            $category = $_POST['category'];
            $date = $_POST['date'];
            $insertQuery = "INSERT INTO files (filename, title, category, date_received) VALUES ('$uploadedFileName', '$userInput', '$category', '$date')";
            mysqli_query($con, $insertQuery) or die(mysqli_error($con));
            $status = "File uploaded successfully.";
        } else {
            $status = "File upload failed.";
        }
    } else {
        $status = "Invalid file type. Allowed file types: jpg, jpeg, png, pdf, docx";
    }
}

//File Update Section
if (isset($_POST['update'])) {
    $fileId = $_POST['file_id'];
    $userInput = $_POST['title'];
    $category = $_POST['category'];
    $date = $_POST['date'];

    $allowedExtensions = ['jpg', 'jpeg', 'png', 'pdf', 'docx'];

    if ($_FILES['new_file']['size'] > 0) {
        $newUploadedFileName = $_FILES['new_file']['name'];
        $newFileExtension = strtolower(pathinfo($newUploadedFileName, PATHINFO_EXTENSION));

        if (in_array($newFileExtension, $allowedExtensions)) {
            $targetDirectory = "upload/";
            $targetFilePath = $targetDirectory . $newUploadedFileName;

            if (move_uploaded_file($_FILES['new_file']['tmp_name'], $targetFilePath)) {

                $updateQuery = "UPDATE files 
                                SET filename='$newUploadedFileName',
                                    title='$userInput',
                                    category='$category',
                                    date_received='$date'
                                WHERE achievement_id=$fileId";

                mysqli_query($con, $updateQuery);
                $status = "Updated successfully with new file.";
            }
        }
    } else {
        $updateQuery = "UPDATE files 
                        SET title='$userInput',
                            category='$category',
                            date_received='$date'
                        WHERE achievement_id=$fileId";

        mysqli_query($con, $updateQuery);
        $status = "Updated successfully.";
    }
}

//File Delete Section
if (isset($_GET['delete'])) {
    $fileId = $_GET['delete'];
    $selectQuery = "SELECT filename FROM files WHERE achievement_id = $fileId";
    $result = mysqli_query($con, $selectQuery);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $filename = $row['filename'];
        $filePath = "upload/" . $filename;
        if (file_exists($filePath) && !is_dir($filePath)) {
            unlink($filePath);
        }
        $deleteQuery = "DELETE FROM files WHERE achievement_id = $fileId";
        mysqli_query($con, $deleteQuery);
        $status = "File deleted successfully.";
    } else {
        $status = "Error: File not found.";
    }

}

?>

<?php
if (isset($status)) {
echo "<p>Status: $status</p>";
}
?>
<!DOCTYPE html>
<head>
<meta charset="utf-8">
<title>Achievement Tracker</title>

<style>
body {
  font-family: Arial;
  background: #f5f7fa;
  margin: 0;
}

/* Navbar */
.navbar {
  background: #2c3e50;
  color: white;
  padding: 15px;
  display: flex;
  justify-content: space-between;
}

/* Card */
.card {
  background: white;
  padding: 20px;
  margin: 20px;
  border-radius: 10px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

/* Inputs */
input {
  display: block;
  width: 100%;
  margin: 10px 0;
  padding: 8px;
}

/* Button */
button, input[type=submit] {
  background: #3498db;
  color: white;
  border: none;
  padding: 10px;
  border-radius: 5px;
  cursor: pointer;
}

/* Table */
table {
  width: 95%;
  margin: 20px;
  border-collapse: collapse;
  background: white;
}

th, td {
  padding: 10px;
  border-bottom: 1px solid #ddd;
}

th {
  background: #3498db;
  color: white;
}

/* Buttons */
.btn {
  padding: 5px 10px;
  border-radius: 5px;
  text-decoration: none;
}

.delete {
  background: red;
  color: white;
}
</style>
</head>
<body>
<div class="navbar">
  <h2>Achievement Tracker</h2>
  <div>
    <a href="dashboard.php" style="color:white;">Dashboard</a>
    <a href="logout.php" style="color:white; margin-left:15px;">Logout</a>
  </div>
</div>
<!-- Form for File Upload section -->
<div class="card">
  <h3>Upload Achievement</h3>
  <form enctype="multipart/form-data" method="post">
    <input type="text" name="title" placeholder="Title" required>
    <input type="text" name="category" placeholder="Category" required>
    <input type="date" name="date" required>
    <input type="file" name="file" required>
    <input type="submit" name="upload" value="Upload File">
  </form>
</div>

<?php
$filesQuery = "SELECT * FROM files";
$filesResult = mysqli_query($con, $filesQuery);
if ($filesResult) {
echo "<table>";
echo "<tr>
        <th>Title</th>
        <th>Category</th>
        <th>Date</th>
        <th>File</th>
        <th>Action</th>
      </tr>";

while ($fileRow = mysqli_fetch_assoc($filesResult)) {
    echo "<tr>";
    echo "<td>{$fileRow['title']}</td>";
    echo "<td>{$fileRow['category']}</td>";
    echo "<td>{$fileRow['date_received']}</td>";
    echo "<td><a href='upload/{$fileRow['filename']}' target='_blank'>View</a></td>";
echo "<td>
        <a class='btn' style='background:orange; color:white; padding:5px;'
           href='?edit={$fileRow['achievement_id']}'>Edit</a>

        <a class='btn delete' 
           href='AchieTrack.php?delete={$fileRow['achievement_id']}'
           onclick=\"return confirm('Are you sure?')\">Delete</a>
      </td>";
    echo "</tr>";
}

echo "</table>";

if (isset($_GET['edit'])) {
    $editId = $_GET['edit'];
    $editQuery = "SELECT * FROM files WHERE achievement_id = $editId";
    $editResult = mysqli_query($con, $editQuery);
    $editRow = mysqli_fetch_assoc($editResult);
?>
<div class="card">
  <h3>Edit Achievement</h3>
  <form method="post" enctype="multipart/form-data">
    <input type="hidden" name="file_id" value="<?php echo $editRow['achievement_id']; ?>">

    <input type="text" name="title" value="<?php echo $editRow['title']; ?>" required>
    <input type="text" name="category" value="<?php echo $editRow['category']; ?>" required>
    <input type="date" name="date" value="<?php echo $editRow['date_received']; ?>" required>

    <label>Upload New File (optional)</label>
    <input type="file" name="new_file">

    <input type="submit" name="update" value="Update">
  </form>
</div>
<?php } 
}
?>

</body>
</html>