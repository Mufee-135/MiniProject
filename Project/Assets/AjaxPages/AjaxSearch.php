<?php
include("../Connection/Connection.php");
$sel = "select * from tbl_product where product_name like '".$_GET['did']."%'";
$row = $Con->query($sel);
if($row->num_rows > 0)
{
while($data = $row->fetch_assoc()){
    ?>
    <a href="#" class="nav-link category-item swiper-slide">
        <img src="Assets/Files/Product/Photo/<?php echo $data['product_photo']; ?>" height="250" width="150" alt="Category Thumbnail">
        <h3 class="category-title"><?php echo $data["product_name"];?></h3>
    </a>
    <?php
}
}
else
{
?>
<h1>No Product</h1>
<?php
}
?>