<?php

	// Include config file
	
	require_once 'dbconf.php';

	if($user->is_loggedin()!="") {
		$user->redirect('index.php');
	}

	// Define variables
	
    $name_err = $email_err = $password_err = $confirm_password_err = $captcha_err = "";
 	$name = "";
	$email = "";
	$password = "";
	$confirm_password = "";
	
	
	// Processing form data when form is submitted
	if(isset($_POST['btn-signup'])) {
		
		if(isset($_POST['g-recaptcha-response']) && !empty($_POST['g-recaptcha-response']))
		{
			//site secret key
			$secret = '6LfUG3gUAAAAAP0BVyvWNpEBXbY2jJWuX1XrFmOj';
			//get verify response data
			$verifyResponse = file_get_contents('https://www.google.com/recaptcha/api/siteverify?secret='.$secret.'&response='.$_POST['g-recaptcha-response']);
			$captchaResponseData = json_decode($verifyResponse);
			//ChromePhp::log($captchaResponseData);
			
		if($captchaResponseData->success)
		{
		
		
			$name = trim($_POST['name']);
			$email = trim($_POST['email']);
			$password = trim($_POST['password']);
			$confirm_password = trim($_POST['confirm_password']);
	
	

		// Validate submitted details
		if($name == "") {
			$name_err = "Please enter your name.";     
		}	elseif(strlen($name) < 3) {
				$name_err = "Name can not be less than 3 characters.";     
		}   elseif(!preg_match("/^[a-zA-Z ]*$/",$name)) {
				$name_err = "Name can only contain alphabets.";     
		}   elseif($email == "") {
				$email_err = "Please enter your email.";     
		}   elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
				$email_err = "Please enter a valid email"; 
		}   elseif($password == ""){
				$password_err = "Please enter a password.";     
		}   elseif(strlen($password) < 6){
				$password_err = "Password must have atleast 6 characters.";
		}   elseif($confirm_password == ""){
				$confirm_password_err = 'Please confirm password.';     
		}   elseif($password != $confirm_password){
				$confirm_password_err = 'Password did not match.';
		}   else {
				try {
					$stmt = $DB_con->prepare("SELECT name, email, password FROM users WHERE email=:email");
					$stmt->execute(array(':email'=>$email));
					$row=$stmt->fetch(PDO::FETCH_ASSOC);
				
					if($row['email'] == $email) {
						$email_err = "Sorry email id is already in use !";
					}	else {
						
							//Hash the password as we do NOT want to store our passwords in plain text.
							$passwordHash = password_hash($password, PASSWORD_DEFAULT);
							
							//Prepare our INSERT statement.
							//Remember: We are inserting a new row into our users table.
							$sql = "INSERT INTO users (name, email, password) VALUES (:name, :email, :password)";
							$stmt = $DB_con->prepare($sql);
							
							//Bind our variables.
							$stmt->bindValue(':name', $name);
							$stmt->bindValue(':email', $email);
							$stmt->bindValue(':password', $passwordHash);
						 
							//Execute the statement and insert the new account.
							$result = $stmt->execute();
							
							//If the signup process is successful.
							if($result == 1){
								//What you do here is up to you!
								header("location: login.php");
							} else {
								echo "some error occured";
							}								
						}
				}
				catch(PDOException $e) {
					echo $e->getMessage();
				}
			}
    	 }else{
			 $captcha_err = 'Please verify the captcha';
			 
		 }
	 
		 
		}else{
			$captcha_err = 'Please verify the captcha';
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
   <script src='https://www.google.com/recaptcha/api.js'></script>

    <script type="text/javascript">
        var iBaseUrl = 'index.php';
    </script>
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
                            <a class="nav-link" href="login.php">Login</a>
                        </li>
                        <li class="nav-item">
                                                        <a class="nav-link" href="register.php">Register</a>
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
             
                    <div>
                        <div class="bg-blue h-70 p-4">
						<div class="col-10">
								<p style="color:navy;text-align:left;font-size:18px;border-bottom:2px solid #7CF2E6;border-radius:1px;width:88%;margin-left:-15px;padding:5px;"><b>Register To Access Ethereum Wallet :</b><p>
								
							</div>
						  <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
						   <div class="form-group row">
						   
						   <div class="col-12">
								<label class="col-form-label text-md-right">Full Name</label>
								<input type="text" name="name" size="10" class="form-control" size="10" value="<?php echo $name; ?>" >
								<span class="help-block" style="color:red"><?php echo $name_err; ?></span>
							</div>	
							</div>
							<div class="form-group <?php echo (!empty($email_err)) ? 'has-error' : ''; ?>">
								<label class="col-form-label text-md-right">EMail ID</label>
								<input type="text" name="email"class="form-control" value="<?php echo $email; ?>">
								<span class="help-block" style="color:red"><?php echo $email_err; ?></span>
							</div>    
							<div class="form-group <?php echo (!empty($password_err)) ? 'has-error' : ''; ?>">
								<label class="col-form-label text-md-right">Password</label>
								<input type="password" name="password" class="form-control" value="<?php echo $password; ?>">
								<span class="help-block" style="color:red"><?php echo $password_err; ?></span>
							</div>
							<div class="form-group <?php echo (!empty($confirm_password_err)) ? 'has-error' : ''; ?>">
								<label class="col-form-label text-md-right">Confirm Password</label>
								<input type="password" name="confirm_password" class="form-control" value="<?php echo $confirm_password; ?>">
								<span class="help-block" style="color:red"><?php echo $confirm_password_err; ?></span>
							</div>
							</br>
							<div class="g-recaptcha" data-sitekey="6LfUG3gUAAAAAOdpmBeaqloLZtC9asqdelXWIbHo"></div>
							<span class="help-block" style="color:red"><?php echo $captcha_err; ?></span>
							</br>
							<div class="form-group">
								<input type="submit" class="btn btn-primary" name="btn-signup" value="Submit">
								<input type="reset" class="btn btn-default" value="Reset">
							</div>
							<p>Already have an account? <a href="login.php">Login here</a>.</p>
						</form>
                        </div>
                    </div>
               
            </div>
        </div>
    </div>
</section>
    </main>
</div>


<div class="container">
	<p style="color:blue;text-align:right"><b><I>Made with love from Ethereum Wallet Team, 2018</I><b></p>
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

