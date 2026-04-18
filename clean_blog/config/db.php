 <?php
  try{$conn = mysqli_connect("localhost", "root", "", "clean_blog");
  }

 catch(Exception $ex) {
    header("Location: ./views/maintainence.php");
    exit;
}
?> 