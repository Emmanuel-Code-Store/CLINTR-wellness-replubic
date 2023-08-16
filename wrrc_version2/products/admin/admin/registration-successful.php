<?php include 'connection/connection.php'?>
<?php include 'connection/session.php'?>
<?php include 'session-check.php'?>
<?php include 'controlPage.php'?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">
        <title><?php echo $companyName ?> - Registration Succesful</title>
    <?php include 'reference_page.php' ?>
</head>
<body>
    <div class="registration-succesful-div animated zoomIn">
        <div class="image-div">
            <img src="images/success.png"/>
        </div> 
        <h1>Registration Successful</h1>
        <a href="index"><button>OK</button></a>
    </div>
</body>
</html>