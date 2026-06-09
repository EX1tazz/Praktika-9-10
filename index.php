<?php 
require_once 'inc/connect.php';
include 'inc/header.php'; 

$sections = ['banner', 'why-us', 'catalog', 'reviews', 'map', 'contact'];
foreach ($sections as $section_name) {
    $query = "SELECT * FROM `page_content` WHERE `page` = 'index' AND `section` = '$section_name'";
    $result = mysqli_query($connect, $query);
    if ($row = mysqli_fetch_assoc($result)) {
        echo $row['content'];
    }
}
?>

<?php include 'inc/footer.php'; ?>