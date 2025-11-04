<?php 
	//include auth.php file on all secure pages
	require_once 'dbconf.php';
	include 'header.html';
	
    error_reporting(E_ERROR & ~E_NOTICE);
	require_once 'dbconf.php';
	
	// Report all errors except E_NOTICE
	// This is the default value set in php.ini
	
	
	
	$password = "";
	$password_err = "";
	$responseData = "";
	$TokenVNJAaddress = "0xbafa95b359e1691ca068059e4d6c046308fb54ac";
	$ETHbalance = "";
	$senderAddress = "";
	// token listing
	$TOKEN_VNJA_balance = "";
	
	if($user->is_loggedin()!="")
	{
	  // do nothing
	}
	else{
		$user->redirect('login.php');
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
	</script>
	<link href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css" rel="stylesheet" />
	<script src="node_modules/sweetalert/dist/sweetalert.min.js"></script>

    <script type="text/javascript">
        var iBaseUrl = 'index.php';
		
    </script>
	<script>
	
				function copyAddress() {

				  // Create an auxiliary hidden input
				  var aux = document.createElement("input");
				  var copyText= document.getElementById("Address").innerHTML;

				  // Get the text from the element passed into the input
				  aux.setAttribute("value", copyText);

				  // Append the aux input to the body
				  document.body.appendChild(aux);

				  // Highlight the content
				  aux.select();

				  // Execute the copy command
				  document.execCommand("copy");

				  // Remove the input from the body
				  document.body.removeChild(aux);
				  
				  /* Alert the copied text */
						  swal({ 
							  title: "Address copied to clipboard",
							  text: copyText,
							  icon: "success" 
						});

			}
		
	</script>
	
	<script src="node_modules/qrcode/build/qrcode.min.js"></script>
	


<script>
	//var QRCode = require('qrcode');
	QRCode.toCanvas(document.getElementById('qrcodec'), "<?php echo $_SESSION['address']; ?>", function (error) {
		if (error) console.log(error)
		console.log('qrcode successfully created');
	  });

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
						<div class="bg-blue h-70 p-4">
						   
</br>							
						<div style="font-size:15px">
							<b><?php
							
							if($user->is_loggedin()!="") { 
							
							 $_SESSION['address'] = $_GET['address'];
						     $address = $_SESSION['address'];
						     $ETHbalance = $user->getETHbalance($address);
							 
							 //Token Specific details
							 $senderAddress = $_SESSION['address'];
							 
							 //Token Specific details
							 $TOKEN_VNJA_balance = $user->getTOKENbalance($senderAddress,'Vancoin');
							
							
							?>
							
							<div class="col-12">
								<p style="color:navy;text-align:left;font-size:18px;border-bottom:2px solid #7CF2E6;border-radius:1px;width:80%;margin-left:-20px;padding: 5px;"><b> Basic Information:</b><p>
								
							</div>
							<table style="width:100%">
							<caption style="color:red">Important: Backup your privatekey in a secure place. If you forgot to backup, we cannot recover it</caption>
							<tr>                 
								<th><p>Address</p></th>
								<th><p>Copy Address</p></th>
								<th><p>Backup Privatekey</p></th>
							</tr>
							<tr>                 
								<td><p id="Address"><?php  echo "$address" ?></p></td>
								<th><p><?php echo "<button onclick = 'copyAddress()' class='btn btn-primary' ><font style='font-size:12px'>Copy Address</font></button>";?></p></th>
								<td><p><?php  $exportKey = "<a href='exportKey.php'>Private Key</a>"; echo $exportKey;  ?></p></td>
								
							</tr>
							</table>
							
							</br>
							</br>
							
							<div class="col-12">
								<p style="color:navy;text-align:left;font-size:18px;border-bottom:2px solid #7CF2E6;border-radius:1px;width:80%;margin-left:-20px;padding: 5px;"><b> Address QR code:</b><p>
								
							</div>
							</br>
							<div class="col-12">
							
								<table style="width:40%">
								<caption><p style="color:blue;text-align:left;font-size:15px"><b>Scan the qr code to get the address<b></p></caption>
								<tr>
								<td>
								<canvas id="qrcodec"></canvas>
								</td>
								</tr>
								</table>
								</br>
							
							</div>
							
							
							</br>
							
							<div class="col-12">
								<p style="color:navy;text-align:left;font-size:18px;border-bottom:2px solid #7CF2E6;border-radius:1px;width:80%;margin-left:-20px;padding: 5px;"><b> Crypto Asset Details:</b><p>
								
							</div>
						
							<table style="width:100%">
							<caption style="color:blue">Click on view to see your asset on etherscan explorer</caption>
							<tr>                 
								<th><p>Asset Name</p></th>
								<th><p>Asset Balance</p></th>
								<th><p>Unit</p></th>
								<th><p>Explorer</p></th>
								<th><p>Action</p></th>
								
							</tr>
							<tr>                 
								<td><p>Ethereum</p></td>
								<td><p><?php  echo "$ETHbalance" ?></p></td>
								<td><p>ETH</p></td>
								<td><p><?php echo "<a href='https://rinkeby.etherscan.io/address/$senderAddress' target='_blank'>view</a>"?></p></td>
								<td><p><?php echo "<a href='sendEther.php'>send ether</a>"?></p></td>
							</tr>
							
							<!-- for VNJA -->
							<tr>                 
								<td><p>Vancoin</p></td>
								<td><p><?php echo "$TOKEN_VNJA_balance" ?></p></td>
								<td><p>VNJA</p></td>
								<td><p><?php echo "<a href='https://rinkeby.etherscan.io/token/$TokenVNJAaddress?a=$senderAddress' target='_blank''>view</a>" ?></p></td>
							    <td><p><?php $_SESSION['tokenName'] = 'Vancoin'; echo "<a href='sendToken.php'>send token</a>"?></p></td>
							</tr>
							</table>
	
								
								<?php echo "<br>"; echo "<br>"; echo '<p style="color:navy;text-align:left;font-size:18px;border-bottom:2px solid #7CF2E6;border-radius:1px;width:80%;margin-left:-2px;padding: 5px;"><b> Latest Transactions:</b><br></p>';
								    // echo '<br>';
                                     $rows = array();						
								     $rows = $user->getTransactionList($address);
									 //ChromePhp::log($rows);
									 $rowsCount = count($rows);
									 if($rowsCount == 0)
									 {
										 echo 'No transaction present. (List is applicable for ETH Mainnet tx only)';
									 }
									 
									 //ChromePhp::log($rowsCount);
									 ?>
									 <table style="width:60%">
									 <caption style="color:blue">See the full list of transactions <?php echo "<a href='https://rinkeby.etherscan.io/address/$address' target='_blank' style='font-size:16px'>here</a>" ?></caption>
						            	
									 <?php
									 for($x = 0; $x < $rowsCount; $x++) {
										 
										$tempTX = $rows[$x];
										if($tempTX == 's')
										{
											echo "<p style='color:blue;text-align:left;font-size:15px'>No Transaction present. List is applicable for ETH Mainnet tx only</p>";
											break;
										}
										if($x%2 == 0)
										 $TxURLlog = "<a href='https://etherscan.io/tx/$tempTX' target='_blank' class='btn btn-primary' style='font-size:16px'>$tempTX</a>";
										else
										  $TxURLlog = "<a href='https://etherscan.io/tx/$tempTX' target='_blank' class='btn btn-info' style='font-size:16px'>$tempTX</a>";

										//ChromePhp::log($TxURLlog);
										
										
										echo "<tr><td>$TxURLlog</td>";
										echo "<td><a href='https://etherscan.io/tx/$tempTX'  target='_blank' class='btn btn-info' style='font-size:16px;margin:5px'>view on explorer</a></td></tr>";
										//change the above url to mainnet for actual wallet
										
									}
								?>
							
								</table>
								
								
								
							<?php
							} else {
								echo "<a href='login.php'>Login</a>";
							}
							
						?>	</b>
							</div> 
							
						</div> <!-- bg blue -->	
					</div> <!-- col10 -->	
					</div> <!-- row justi -->	
				
		</div><!-- container -->	
		
		
		</section>
		</main>
		
		</div> <!-- app -->	
		
		
<div class="container">
	<p style="color:blue;text-align:right;font-size:14px"><b><I>Made with love from Ethereum Wallet Team, 2018</I><b></p>
</div>
<script>
	//var QRCode = require('qrcode');
	QRCode.toCanvas(document.getElementById('qrcodec'), "<?php echo $_SESSION['address']; ?>", function (error) {
		if (error) console.log(error)
		console.log('qrcode successfully created');
	  });

</script>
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
