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
              title: "Transaction Submitted Successfully",
              text: res,
              icon: "success" 
        });
      }
	  
	  function errorAlert(res){
        swal({ 
              title: "Transactional Information",
              text: res,
              icon: "error" 
        });
      }</script>';
	  
	  echo '</script>
	<link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" rel="stylesheet" />
	<script src="node_modules/sweetalert/dist/sweetalert.min.js"></script>';
	
	
	
	/*$password = "";
	$password_err = "";
	$responseData = "";
	$senderAddress = "";
	$GasPrice = "";
	$ETHadress = "";
	$ETHbalance = "";*/
	$TokenVNJAaddress = "0xbafa95b359e1691ca068059e4d6c046308fb54ac";
	
	if($user->is_loggedin()!="")
	{
	  // do nothing
	   if($GasPrice == "")
	   {   
		$GasPrice = $user->getGasPrice();
		
        $safeLow = (double)$GasPrice->average;
		$fast = (double)$GasPrice->fast;
		$fastest = (double)$GasPrice->fastest;
		
		
		$safeLow = $safeLow/10.0;
		$fast = $fast/10.0;
		$fastest = $fastest/10.0;
	   }
		
		ChromePhp::log($safeLow);
								
					
	  
	}
	else{
		$user->redirect('login.php');
	}
	
	if(isset($_POST['btn-sendToken']) && ($_POST['randcheck']==$_SESSION['rand']))
	{
		
		$senderAddress = $_POST['senderAddress'];
		$receiverAddress = $_POST['receiverAddress'];
		$amount = $_POST['amount'];
		$gasPrice = $_POST['gasPrice'];
		$tokenName = $_POST['tokenName'];
		$password = $_POST['password'];
	
	 if($password == "" || $receiverAddress == "" || $amount == "" || $gasPrice == "" )	
	 {	 
	    if($password == ""){
				$password_err = "Please enter the password used during creation/import of this eth address";     
		}
		if($receiverAddress == "")
		{
			  $receiverAddress_err = "Please enter the ETH address to send";
		}
		if($amount == "")
		{
			  $amount_err = "Please enter the amount in number of tokens";
		}
		if($gasPrice == "")
		{
			  $gasPrice_err = "Please enter the gas price in GWEI (see eth gas station link)";
		}
	 } else{    
	         
			 $responseData = $user->sendToken($senderAddress,$receiverAddress,$amount,$gasPrice,$tokenName,$password);
			 
			 if (strpos($responseData, 'etherscan') !== false) {
				
				echo "<script type='text/javascript'>successAlert('$responseData');</script>";
				$responseData = '<span style="color:blue;font-size:16px">Transactional Information: <a href='.$responseData.' target="_blank">'.$responseData.'</a></span>';
				
			 }
			 else if(strpos($responseData, 'Returned error:') !== false){
				echo "<script type='text/javascript'>errorAlert('$responseData');</script>";
				//echo "<script >alert('$responseData')</script>";
				 $responseData = '<span style="color:red;font-size:16px">'.$responseData.'</span>';
				
			 }else{
				echo "<script type='text/javascript'>errorAlert('$responseData');</script>";
				$responseData = '<span style="color:red;font-size:16px">Information: '.$responseData.'</span>';
				
			 }
			 
			 ChromePhp::log($responseData);
		}
		
	
	}
	//include("header.html");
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
	<link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" rel="stylesheet" />
	<script src="node_modules/sweetalert/dist/sweetalert.min.js"></script>
	<script>
	

function amountCheckKeyPress()
    {
		var amountObj = document.getElementById("amount");
		var amount = amountObj.value;
        var amountFloat = parseFloat(amount);
		
		var tokenValueObj = document.getElementById("tokenValue");
		var tokenValue = tokenValueObj.value;
        var tokenValueFloat = parseFloat(tokenValue);
		lblValue.innerText = "Insufficient funds.";
		
		var re = new RegExp("[0-9]$");
		if(amount === "" || amount === null)
		{
			document.getElementById("btn-sendToken").disabled = false;
			document.getElementById("lblValue").style.display = 'none';
			
		}
		else if (re.test(amount) == false) 
		{
			document.getElementById("btn-sendToken").disabled = true;
			lblValue.innerText = "Please enter a number";
			document.getElementById("lblValue").style.display = 'inline';
			
		}else if(amountFloat > tokenValueFloat)
		{
			document.getElementById("btn-sendToken").disabled = true;
			lblValue.innerText = "Insufficient funds.";
			document.getElementById("lblValue").style.display = 'inline';
			
		}
		else{
			document.getElementById("btn-sendToken").disabled = false;
			document.getElementById("lblValue").style.display = 'none';
		}
		 
    }
	
	function gasCheckKeyPress()
    {
        var gasPriceObj = document.getElementById("gasPrice");
		var gasPrice = gasPriceObj.value;
        var gasPriceFloat = parseFloat(gasPrice);
		
		var safeLowObj = document.getElementById("safeLow");
		var safeLow = safeLowObj.value;
        var safeLowFloat = parseFloat(safeLow);
		gasValue.innerText = "Very low gas price | Transaction will fail.";
		
		
	    if(safeLowFloat > gasPriceFloat)
		{
			document.getElementById("btn-sendToken").disabled = true;
			gasValue.innerText = "Very low gas price | Transaction will fail.";
			document.getElementById("gasValue").style.display = 'inline';
			
		}
		else{
			document.getElementById("btn-sendToken").disabled = false;
			document.getElementById("gasValue").style.display = 'none';
		}
		 
    }
	
	function ethAddressValidator()
    {
		var re = new RegExp("^0x([a-fA-F0-9]){40}$");
		var receiverAddressObj = document.getElementById("receiverAddress");
		var receiverAddress = receiverAddressObj.value;	
        addCheck.innerText = "invalid address.";
        if(receiverAddress === "" || receiverAddress === null)
		{
			document.getElementById("btn-sendToken").disabled = false;
			document.getElementById("addCheck").style.display = 'none';
		}			
		else if (re.test(receiverAddress)) {
			document.getElementById("btn-sendToken").disabled = false;
			document.getElementById("addCheck").style.display = 'none';
		} else {
			
			document.getElementById("btn-sendToken").disabled = true;
			addCheck.innerText = "invalid address.";
			document.getElementById("addCheck").style.display = 'inline';
		}
	}
</script>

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
								<p style="color:navy;text-align:left;font-size:18px;border-bottom:2px solid #7CF2E6;border-radius:1px;width:88%;margin-left:-20px;padding: 5px;"><b> Crypto Asset Details:</b><p>
								
							</div>
						   <b>
							<table style="width:100%">
							<caption style="color:blue">1. Please check your account and token address.</br>2. Please make sure you have enough ether balance to carry out the transaction;</br>&nbsp;&nbsp;&nbsp;&nbsp;each transaction on ethereum network requires some ethereum balance to spend.</caption>
							<caption style="color:blue"> </caption>
							
							<tr>                 
								<th><p>Asset Name</p></th>
								<th><p>Asset Balance</p></th>
								<th><p>Unit</p></th>
								<th><p>Address</p></th>
							</tr>
							<tr>                 
								<td><p>Ethereum</p></td>
								<td><p><?php  $ETHadress = $_SESSION['address'];
						
											if($ETHbalance == "")
											{	
											$ETHbalance = $user->getETHbalance($ETHadress);
											}
										echo "$ETHbalance" ?></p></td>
								<td><p>ETH</p></td>
								<td><p><?php echo "$ETHadress" ?></p></td>
							</tr>
							
							<!-- for VNJA -->
							<tr>                 
								<td><p><?php echo $_SESSION['tokenName']; ?> </p></td>
								<td><p>
								<?php
								$senderAddress = $_SESSION['address'];
								$tokenName = $_SESSION['tokenName'];
							    $TOKENbalance = $user->getTOKENbalance($senderAddress,$tokenName);
								echo $TOKENbalance;
								?>
								</p></td>
								<td><p>
								<?php
								
								// token listing here
								if($tokenName === 'Vancoin')
								{
									echo "VNJA";
								}
								else{
									$user->redirect('index.php');
								}
								?>
								
								</p></td>
								<td><p><?php 
								
								//token listing
								if($tokenName === 'Vancoin')
								{
									echo $TokenVNJAaddress;
								}
								else{
									$user->redirect('index.php');
								}
								
								
								?></p></td>
							</tr>
							</table>
							</b>
							</br>
							</br>
						<div class="col-10">
								<p style="color:navy;text-align:left;font-size:18px;border-bottom:2px solid #7CF2E6;border-radius:1px;width:88%;margin-left:-15px;padding: 5px;"><b> Send Token:</b><p>
								
							</div>
							</br>
						 <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" action="about:blank">	
						
						    <input style="display:none">
                            <input type="password" style="display:none">
							  <?php
							   $rand=rand();
							   $_SESSION['rand']=$rand;
							  ?>
							 <input type="hidden" value="<?php echo $rand; ?>" name="randcheck" />
							 
							<div class="form-group row"> 
							<div class="col-12">
							    <label class="col-form-label text-md-right">Address</label>
								<input type="text" id="receiverAddress" name="receiverAddress" placeholder="to" onKeyPress="ethAddressValidator()" onKeyUp="ethAddressValidator()" class="form-control">
								<span id="addCheck" style="color:red"></span>
								<span class="help-block" style="color:red"><?php echo $receiverAddress_err; ?></span>
							</div>
							</div>
							<div class="form-group row"> 
							<div class="col-12">
							    <label class="col-form-label text-md-right">Amount (in Tokens)</label>
								<input type="text" width="20px" id="amount" name="amount" autocomplete="off" placeholder="amount" onKeyPress="amountCheckKeyPress()" onKeyUp="amountCheckKeyPress()" class="form-control">
								<span id="lblValue" style="color:red"></span>
								<span class="help-block" style="color:red"><?php echo $amount_err; ?></span>
							</div>
							</div>
							<div class="form-group row"> 
							<div class="col-12">
							    <label class="col-form-label text-md-right">Gas Price (in Gwei)</label>
								<input type="text" id="gasPrice" name="gasPrice" autocomplete="off" placeholder="gas price" value ="<?php echo $safeLow; ?>" onKeyPress="gasCheckKeyPress()" onKeyUp="gasCheckKeyPress()" class="form-control">
								<b><span style="color:blue;font-size: 14px">SafeLow: <?php echo $safeLow; ?> Gwei  |  Fast: <?php echo $fast; ?> Gwei  |  Fastest: <?php echo $fastest; ?> Gwei</span>
								<span style="font-size: 14px"> | Denoted by <a href="https://ethgasstation.info/" target="_blank">EtherGasStaion.</a></b>
								<div>
								<span id="gasValue" style="color:red"></span>
								<span class="help-block" style="color:red"><?php echo $gasPrice_err; ?></span>
								</div>
							</div>
							</div>
                             
							
							<input style="display:none">
                            <input type="password" style="display:none">
							<div class="form-group row">  
							<div class="col-12">
							    <label class="col-form-label text-md-right">Password</label>
								<input type="password" name="password" autocomplete="off" placeholder="Password used during creation of this eth address" class="form-control">
								<input type="hidden" name="senderAddress" placeholder="senderAddress" value="<?php echo $_SESSION['address'];?>" class="form-control">
								<input type="hidden" name="tokenName" placeholder="tokenName" value="<?php echo $_SESSION['tokenName'];?>" class="form-control">
								<input type="hidden" id="tokenValue" name="tokenValue" placeholder="tokenBalance" value="<?php echo $TOKENbalance;?>" class="form-control">
								<input type="hidden" id="safeLow" name="safeLow" placeholder="safeLowGas" value="<?php echo $safeLow;?>" class="form-control">
								<span class="help-block" style="color:red"><?php echo $password_err; ?></span>
							</div>
							</div>
							<div class="form-group row"> 
							<div class="col-12">
								<input type="submit" class="btn btn-primary" value="Send Token" id="btn-sendToken" name="btn-sendToken" style="font-size:16px;margin:0px">
								<input type="reset" class="btn btn-default" value="Reset" style="font-size:16px;margin:5px">
							</div>
							</div>
						</form>
                        </div>
                    </div>
					
			    <div class="col-md-12 col-sm-12 text-center">
				<span class="help-block" size="16px" ><?php echo $responseData ?></span>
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


