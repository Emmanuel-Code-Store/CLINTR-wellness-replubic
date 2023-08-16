<?php 

class allClass{
		function _meta_tags(){ ?>
            <meta name="keywords" content="Chat with freinds, Meet new friends, Official Chatting Application, Video Meeting App">

    <meta name="description" content="<?php echo $thename ?>- Software Company, AfooTECH Chatting Application, SIWES Students Chatting Application | I.T Students Chattindg Application.">

    <meta property="og:site_name" content="<?php echo $thename?>">
    <meta property="og:title" content="Chat with freinds| Meet new friends| Official Chatting Application| Video Meeting App<?php echo $thename?>" />
    <meta property="og:image" content="<?php echo $website?>/plugin-pix/aft.png"/>
    <meta property="og:description" content="<?php echo $thename?>- Software Company, AfooTECH Chatting Application, SIWES Students Chatting Application | I.T Students Chattindg Application"/>
    <meta property="og:url" content="<?php echo $website?>/<?php echo $page?>" />

    <meta name="twitter:title" content="Chat with freinds| Meet new friends| Official Chatting Application| Video Meeting App<?php echo $thename?>"/> 
    <meta name="twitter:card" content="<?php echo $thename?>"/> 
    <meta name="twitter:image"  content="<?php echo $website?>/plugin-pix/aft.png"/> 
    <meta name="twitter:description" content="Valuehandlers- Software Company, AfooTECH Chatting Application, SIWES Students Chatting Application | I.T Students Chattindg Application.">
      <?php  }
	
}//end of class
$callclass=new allClass();

?>