<?php
include("../Assets/Connection/Connection.php");
include("Head.php");
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Untitled Document</title>
 <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
    integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />
</head>

<body>
<a href="MyCart.php">MyCart</a>
<form id="form1" name="form1" method="post" action="">
  <table border="1">
    <tr>
      <td>Sl.No</td>
      <td>Name</td>
      <td>Details</td>
      <td>Category</td>
      <td>Photo</td>
      <td>Rating</td>
      <td>Price</td>
      <td>Action</td>
    </tr>
     <?php
  $i=0;
 $Query="select * from  tbl_product p inner join tbl_category c on p.category_id=c.category_id";
$res=$Con->query($Query);
while($row1=$res->fetch_assoc())
{
$i++;	
 ?>
    <tr>
      <td><?php echo $i;?></td>
      <td><?php echo $row1["product_name"];?></td>
      <td><?php echo $row1["product_details"];?></td>
      <td><?php echo $row1["category_name"];?></td>
     <td> <img src="../Assets/Files/Product/Photo/<?php echo $row1['product_photo'];?>" width="100" height="100" /></td>
        <td>
              <?php
              $average_rating = 0;
              $total_review = 0;
              $five_star_review = 0;
              $four_star_review = 0;
              $three_star_review = 0;
              $two_star_review = 0;
              $one_star_review = 0;
              $total_user_rating = 0;
               $query = "SELECT * FROM tbl_rating where product_id = '".$row1["product_id"]."' ORDER BY rating_id DESC";
              $result = $Con->query($query);
              while($row = $result->fetch_assoc()) {
                if($row["rating_data"] == '5') { $five_star_review++; }
                if($row["rating_data"] == '4') { $four_star_review++; }
                if($row["rating_data"] == '3') { $three_star_review++; }
                if($row["rating_data"] == '2') { $two_star_review++; }
                if($row["rating_data"] == '1') { $one_star_review++; }
                $total_review++;
                $total_user_rating = $total_user_rating + $row["rating_data"];
              }
              if($total_review == 0 || $total_user_rating == 0) {
                $average_rating = 0;
              } else {
                $average_rating = $total_user_rating / $total_review;
              }
              ?>
              <p align="center" style="color:#F96;font-size:20px">
                <?php
                if($average_rating == 5 || $average_rating == 4.5) {
                ?>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                <?php
                } elseif($average_rating == 4 || $average_rating == 3.5) {
                ?>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                <?php
                } elseif($average_rating == 3 || $average_rating == 2.5) {
                ?>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                <?php
                } elseif($average_rating == 2 || $average_rating == 1.5) {
                ?>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                <?php
                } elseif($average_rating == 1) {
                ?>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#FC3"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                <?php
                } else {
                ?>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                  <i class="fas fa-star star-light mr-1 main_star" style="color:#999"></i>
                <?php
                }
                ?>
              </p>
            </td>
      <td><?php echo $row1["product_price"];?></td>
      <td>
      <?php
          $stock = "select sum(stock_quantity) as stock from tbl_stock where product_id = '" . $row1["product_id"] . "'";
											$result2 = $Con->query($stock);
                            				$row2=$result2->fetch_assoc();
											
											$stocka = "select sum(cart_qty) as stock from tbl_cart where product_id = '" . $row1["product_id"] . "'";
											$result2a = $Con->query($stocka);
                            				$row2a=$result2a->fetch_assoc();
											
											$stock = $row2["stock"] - $row2a["stock"];
											?>
                                            <p align="center" style="color:#F96;font-size:20px">Qty <?php echo $stock; ?>-Left</p>
                                            <?php
											
                                                if ($stock > 0) {
                                        ?>
                                        

                                          <a href="#" onclick="addCart('<?php echo $row1['product_id']; ?>')">Book Now</a>

                                        <?php
                                        } else {
                                        ?>
                                        <a href="javascript:void(0)" class="btn btn-danger btn-block">Out of Stock</a>
                                        <?php
                                            }
                                         
                                        ?>
						</td>
    </tr>
       
  
    <?php
}
?>
  </table>
 
</form>
</body>
</html>
<script src="../Assets/JQ/jQuery.js"></script>

<script>
        function addCart(pid)
        {
            $.ajax({
              url:"../Assets/AjaxPages/AjaxAddCart.php?pid="+pid,
              success:function(response){
                alert(response)
              }
            })
        }
</script>
<?php
include("Foot.php");
?>
