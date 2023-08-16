<?php include 'connection/connection.php'?>
<?php include 'controlPage.php'?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" s"http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
<head>
<?php require_once ("reference_page.php")?>
<title><?php echo $companyName ?> - Session Expired Page</title>
</head>
<body>
    <div class="registration-succesful-div animated zoomIn">
            <div class="image-div">
                <img src="<?php echo $logo_pics ?>"/>
            </div> 
        <h1>SESSION EXPIRED!</h1>
        <a href="../"><button type="button" class="button-class">OK</button></a>
    </div>           
</body>
</html>