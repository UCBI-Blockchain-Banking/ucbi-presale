<?php 
	//include auth.php file on all secure pages
	require_once 'dbconf.php';
	include 'header.html';
	

	require_once 'dbconf.php';
	
	// Report all errors except E_NOTICE
	// This is the default value set in php.ini
	error_reporting(E_ERROR & ~E_NOTICE);
	
	echo '<script type="text/javascript">function successAlert(res){
		
        swal({ 
              title: "Private Key exported successfully",
              text: "Private Key : "+res,
              icon: "success" 
        });
      }
	  
	  function errorAlert(res){
        swal({ 
              title: "Export private Key Information",
              text: res,
              icon: "error" 
        });
      }</script>';
	  
	  echo '</script>
	<link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" rel="stylesheet" />
	<script src="node_modules/sweetalert/dist/sweetalert.min.js"></script>';
	
	
	$password = "";
	$password_err = "";
	$responseData = "";
	$senderAddress = "";
	$captcha_err = "";
	
	if($user->is_loggedin()!="")
	{
	  // do nothing
	  
	}
	else{
		$user->redirect('login.php');
	}
	
	if(isset($_POST['btn-exportKey']) && ($_POST['randcheck']==$_SESSION['rand']))
	{
		
		if(isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response']))
		{
			//site secret key
			$secret = '6LfUG3gUAAAAAP0BVyvWNpEBXbY2jJWuX1XrFmOj';
			//get verify response data
			$verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secret.'&response='.$_POST['g-recaptcha-response']);
			$captchaResponseData = json_decode($verifyResponse);
			
		if($captchaResponseData->success)
		{
		$password = $_POST['password'];
		$senderAddress = $_POST['senderAddress'];
		
	    if($password == ""){
				$password_err = "Please enter a password.";     
		}else{    
	         
			 $responseData = $user->exportKey($senderAddress,$password);
			 if(strpos($responseData, 'Returned error:') !== false){
				 echo "<script type='text/javascript'>errorAlert('$responseData');</script>";
				 
			 }else if((strpos($responseData, 'error') !== false) || (strpos($responseData, 'address already present') !== false) || (strpos($responseData, 'invalid') !== false) || (strpos($responseData, 'Incorrect') !== false))
			 {
				 echo "<script type='text/javascript'>errorAlert('$responseData');</script>";
			 }else{
				 echo "<script type='text/javascript'>successAlert('$responseData');</script>";
				$responseData = 'Private key: '.$responseData;
			 }
			 //ChromePhp::log($responseData);
		}
		
		}else{
			 $captcha_err = 'Please verify the captcha';
			 
		 }
		}else{
			 $captcha_err = 'Please verify the captcha';
			 
		 }
		
	
	}
	
?>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ethereum Wallet</title>
    <link rel="dns-prefetch" href="https://fonts.gstatic.com/">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Ubuntu:300,300i,400,400i,500,500i,700,700i" rel="stylesheet">
    <link href="css/app.css" rel="stylesheet">

    <script type="text/javascript">
        var iBaseUrl = 'index.php';
    </script>
	<script src='https://www.google.com/recaptcha/api.js'></script>
	<style>
table {
   
    width: 100%;
}

th,td {
    padding: 8px;
    text-align: left;
    border-bottom: 1px solid #ddd;
	font-color: blue;
}

tr:hover {background-color:#9EDAD2;}
th {
	color: blue;
}
</style>
	

</head>
<body class="io-zinnia">
    <div id="app">
         <nav class="navbar navbar-expand-md navbar-light navbar-laravel">
            <div class="container">
                <a class="navbar-brand" href="index.php">
                    <img src="images/logo.png">
                </a>
                <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav mr-auto"></ul>
                    <ul class="navbar-nav ml-auto">
					
					 <li class="nav-item">
                            
                      </li>
					  
                                               
                        <li class="nav-item">
						<label class="nav-link"><?php echo $_SESSION['email']; ?>
                                          <a class="nav-link" href="logout.php?logout=true">Logout</a> </label>
                         </li>
                     </ul>
            </div>
        </div>
    </nav>
    <main>
    <section>    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-10">
             
                    <div style="font-size:15px">
                        <div class="bg-blue h-70 p-4">
						
						<div class="col-12">
								<p style="color:navy;text-align:left;font-size:18px;border-bottom:2px solid #7CF2E6;border-radius:1px;width:80%;margin-left:-20px;padding: 5px;"><b> Basic Information:</b><p>
								
							</div>
							<table style="width:100%">
							<caption style="color:blue"><b>Account for which you are going to export the private key</b></caption>
							<tr>                 
								<th><p>Address</p></th>
								
							</tr>
							<tr>                 
								<td><p><b><?php  echo $_SESSION['address']; ?></b></p></td>
							
							</tr>
							</table>
							
							</br>
							</br>
						
						   
						<div class="col-12">
								<p style="color:navy;text-align:left;font-size:18px;border-bottom:2px solid #7CF2E6;border-radius:1px;width:80%;margin-left:-20px;padding: 5px;"><b> Export Private Key :</b><p>
								
							</div>
							</br>
							
							
							<form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">		

							 <?php
							   $rand=rand();
							   $_SESSION['rand']=$rand;
							  ?>	
                              <input type="hidden" value="<?php echo $rand; ?>" name="randcheck" />

							   
							<div class="form-group row"> 
							<div class="col-12">
							    <label>Password</label>
								<input type="password" name="password" placeholder="Password" class="form-control">
							    <input type="hidden" name="senderAddress" placeholder="senderAddress" value="<?php echo $_SESSION['address'];?>" class="form-control">

								<span class="help-block" style="color:red"><?php echo $password_err; ?></span>
							</div>
							</div>
							</br>
							<div class="g-recaptcha" data-sitekey="6LfUG3gUAAAAAOdpmBeaqloLZtC9asqdelXWIbHo"></div>
								<span class="help-block" style="color:red"><?php echo $captcha_err; ?></span>
							</br>
							<div class="form-group row"> 
							<div class="col-12">
								<input type="submit" class="btn btn-primary" value="Export Key" name="btn-exportKey" style="font-size:16px;margin:1px">
								<input type="reset" class="btn btn-default" value="Reset" style="font-size:16px;margin:1px">
							</div>
							</div>								
						</form>
                        </div>
                    </div>
					
				 <div class="col-md-12 col-sm-12 text-left">
				 <table width="100%">
				 <tr>
				 <th>
				  <span class="help-block" style="color:red;font-size:16px"><b>1. Do not share exported private key with any one. Please note it down in safe place.</b></span>
				  
				  </th>
				  </tr>
				  <tr>
				  <th>
				  <span class="help-block" style="color:red;font-size:16px"></b>2. Wallet is not storing your password and private key; If you loose, we can not recover it.</b></span>
				  
				  </th>
				  </tr>
				 </div>	
				 </table>
					
			    <div class="col-md-12 col-sm-12 text-center">
				<span class="help-block" style="color:blue;font-size:16px"><b><?php echo $responseData ?></b></span>
				</div>
               
            </div>
        </div>
    </div>
</section>
    </main>
</div>

<div class="container">
	<p style="color:blue;text-align:right;font-size:14px"><b><I>Made with love from Ethereum Wallet Team, 2018</I><b></p>
</div>


<script type="text/javascript">
    var TxtType = function(el, toRotate, period) {
        this.toRotate = toRotate;
        this.el = el;
        this.loopNum = 0;
        this.period = parseInt(period, 10) || 2000;
        this.txt = '';
        this.tick();
        this.isDeleting = false;
    };
    TxtType.prototype.tick = function() {
        var i = this.loopNum % this.toRotate.length;
        var fullTxt = this.toRotate[i];
        if (this.isDeleting) {
            this.txt = fullTxt.substring(0, this.txt.length - 1);
        } else {
            this.txt = fullTxt.substring(0, this.txt.length + 1);
        }
        this.el.innerHTML = '<span class="wrap">'+this.txt+'</span>';
        var that = this;
        var delta = 200 - Math.random() * 100;
        if (this.isDeleting) { delta /= 2; }

        if (!this.isDeleting && this.txt === fullTxt) {
            delta = this.period;
            this.isDeleting = true;
        } else if (this.isDeleting && this.txt === '') {
            this.isDeleting = false;
            this.loopNum++;
            delta = 500;
        }
        setTimeout(function() {
            that.tick();
        }, delta);
    };
    window.onload = function() {
        var elements = document.getElementsByClassName('typewrite');
        for (var i=0; i<elements.length; i++) {
            var toRotate = elements[i].getAttribute('data-type');
            var period = elements[i].getAttribute('data-period');
            if (toRotate) {
              new TxtType(elements[i], JSON.parse(toRotate), period);
          }
      }
        // INJECT CSS
        var css = document.createElement("style");
        css.type = "text/css";
        css.innerHTML = ".typewrite > .wrap { border-right: 0.08em solid #fff}";
        document.body.appendChild(css);
    };
</script>
</body>


