
<?php
error_reporting(E_ALL ^ E_NOTICE ^ E_DEPRECATED ^ E_WARNING);
header("Access-Control-Allow-Origin"); // to call API   

    //database configuration
    $main_server= "localhost";
    $server_username = "root";
    $server_password="";


    //create connection
    $conn = mysqli_connect($main_server, $server_username, $server_password) or die("Connection Error");
    mysqli_select_db($conn, "privateEcommercedb");
?>
  

 <?php
 //variable declaration
$post_id=trim($_POST['post_id']);
$post_title=trim($_POST['post_title']);
$post_product_address=trim($_POST['post_product_address']);
$post_content=trim($_POST['post_content']);
$quantity=trim($_POST['quantity']);
$price=trim($_POST['price']);
$post_status_id=trim($_POST['post_status_id']);
$offer_category_id=trim($_POST['offer_category_id']);
$product_category_id=trim($_POST['product_category_id']);
$firstname=trim($_POST['firstname']);
$middlename=trim($_POST['middlename']);
$lastname=trim($_POST['lastname']);
$email=trim($_POST['email']);
$phone_number=trim($_POST['phone_number']);
$address=trim($_POST['address']);
$adm_role_id=trim($_POST['adm_role_id']);
$stf_role_id=trim($_POST['stf_role_id']);
$search_textbox=trim($_POST['search_textbox']);

?>

<?php include '../control_page.php';?>

