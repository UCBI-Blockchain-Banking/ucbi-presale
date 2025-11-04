<?php 
	//include auth.php file on all secure pages
	
	require_once 'dbconf.php';
	include 'header.html';
	
    error_reporting(E_ERROR & ~E_NOTICE);
	
	$password = "";
	$password_err = "";
	$responseData = "";
	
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
    <script type="text/javascript">
        var iBaseUrl = 'index.php';
    </script>
	<style>
table {
    border-collapse: collapse;
    width: 100%;
}

th, td {
    padding: 8px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

tr:hover {background-color:#9EDAD2;}
</style>
</head>

<body class="io-zinnia" oncontextmenu="return false;">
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
						   <div class="col-12">
								<p style="color:navy;text-align:left;font-size:18px;border-bottom:2px solid #7CF2E6;border-radius:1px;width:80%;margin-left:-12px;padding: 5px;"><b> Create New Asset:</b><p>
								
							</div>
</br>							
						<div style="font-size:14px">
							<b><?php
							
							if($user->is_loggedin()!="") { ?>
							<table style="width:60%">
				            <caption style="color:blue">Create a new one or import privatekey created in other wallets.</caption>

							<tr>                 
								<td><p><?php echo "<a href='createAccount.php' class='btn btn-primary' style='font-size:16px'>Create Ethereum Account</a>"; ?></p></td>
								<td><p><?php echo "<a href='importKey.php' class='btn btn-primary' style='font-size:16px'>Import Existing Private Key</a> ";  ?></p></td>
								
							</tr>
							</table>
	
								
								<p style="color:navy;text-align:left;font-size:20px"><?php echo "<br>"; echo '<p style="color:navy;text-align:left;font-size:18px;border-bottom:2px solid #7CF2E6;border-radius:1px;width:80%;margin-left:0px;padding: 5px;"><b> Existing Accounts:</b><br><p>';
								    // echo '<br>';
                                     $rows = array();						
								     $rows = $user->getAccounts($_SESSION['email']);
									 //ChromePhp::log($rows);
									 $rowsCount = count($rows);
									 if($rowsCount == 0)
									 {
										 echo 'No account present. Create a new one or import existing private key in this wallet.';
									 }
									 
									 //ChromePhp::log($rowsCount);
									 ?>
									 <table style="width:50%">
									 
									 <?php
									 for($x = 0; $x < $rowsCount; $x++) {
										 
										$tempAddress = $rows[$x]['address'];
										if($tempAddress == 'N')
										{
											echo "<p style='color:blue;text-align:left;font-size:14px'>No account present. Create a new one or import existing private key in this wallet.</p>";
											break;
										}
										
										if($x%2 == 0)
										 $addressURLlog = "<a href='accountDetails.php?address=$tempAddress' class='btn btn-primary' style='font-size:16px'>$tempAddress</a>";
										else
										  $addressURLlog = "<a href='accountDetails.php?address=$tempAddress' class='btn btn-info' style='font-size:16px'>$tempAddress</a>";

										//ChromePhp::log($addressURLlog);
										
										
										echo "<tr><td>$addressURLlog</td>";
										echo "<td><a href='https://rinkeby.etherscan.io/address/$tempAddress'  target='_blank' class='btn btn-info' style='font-size:16px;margin:5px'>view on explorer</a></td></tr>";
										//change the above url to mainnet for actual wallet
										
									}
									if($tempAddress == 'N' || $rowsCount == 0 )
									{
										// do nothing
									}
									else{
										echo '<caption style="color:blue">Click on address to perform actions like sending ether/token, backup privatekey etc.</caption>';

									}

									
									
								?>
							
								</table>
								
								
								
								</p>
								<p>
								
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
