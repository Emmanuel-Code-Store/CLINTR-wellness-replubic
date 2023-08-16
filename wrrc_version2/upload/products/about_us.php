<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html lang="en" xmlns="http://www.w3.org/1999/xhtml">

<?php require_once ("control_page.php")?>         
<?php include 'reference_page.php'?>
        <?php require_once ("meta.php");?>
    
    
        <title id="title">	WRRC | Home Page</title>
    </head>
    <body>
    <?php include 'header.php' ?>
        
    <?php include 'config/connection.php'?>

    <div id="back2Top" title="Back to top"  onclick="_back_to_top();">&#10148;</div>
    <?php include 'class.php' ?>
    <?php include 'response.php' ?>

    <?php $allnewClass-> _response_div(); ?>

    <?php $contentClass -> _about_us_section(); ?>


    <?php include 'footer.php' ?>

<script type="text/javascript" src="js/aos.js"></script>
    <script>
      AOS.init({
        easing: 'ease-in-out-sine'
      });
    </script>
    </body>
</html>