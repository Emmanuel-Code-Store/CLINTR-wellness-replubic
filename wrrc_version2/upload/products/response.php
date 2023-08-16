
<?php 

class allnewClass{
	  
	  function _response_div(){
    ?> 
    <div class="success-div animated bounceInDown animated " id="success-div">
    <div><i class="fa fa-check"></i></div> 
    Email Sent<br /> 
    <span>Your message has been delivered</span>
    </div>
    
    
    <div class="success-div animated bounceInDown animated " id="not-success-div">
    <div><i class="fa fa-close"></i></div> 
    Connection Error!<br /> 
    <span>Please check your connection and Try Again.</span>
    </div>
    
    
    <div class="success-div animated bounceInDown animated " id="warning-div">
    <div><i class="fa fa-warning (alias)"></i></div> 
    Fill The Fields To Continue<br /> 
    <span>Fields cannot be empty.</span>
    </div>

  <?php }
}
	$allnewClass= new allnewClass();

?>