<?php

require 'ChromePhp.php';

class USER
{
    private $db;
 
    function __construct($DB_con)
    {
        $this->db = $DB_con;
    }
 
    //register function
	public function register($uname,$umail,$upass)
    {
        try
        {
            $new_password = password_hash($upass, PASSWORD_DEFAULT);
   
            $stmt = $this->db->prepare("INSERT INTO users(name,email,password) VALUES(:uname, :umail, :upass)");
              
            $stmt->bindparam(":uname", $uname);
            $stmt->bindparam(":umail", $umail);
            $stmt->bindparam(":upass", $new_password);            
            $stmt->execute(); 
   
            return $stmt; 
        }
        catch(PDOException $e)
        {
            echo $e->getMessage();
        }    
    }
 
    //login function
    public function login($umail,$upass)
    {
        try
        {
			$stmt = $this->db->prepare("SELECT * FROM users WHERE email=:umail LIMIT 1");
			$stmt->execute(array(':umail'=>$umail));
			$userRow=$stmt->fetch(PDO::FETCH_ASSOC);
			if($stmt->rowCount() > 0)
            {
				if(password_verify($upass, $userRow['password']))
				{
					$_SESSION['email'] = $userRow['email'];
					return true;
				}
				else
				{
					return false;
				}
          }
       }
       catch(PDOException $e)
        {
            echo $e->getMessage();
        }
   }
   
    public function getETHbalance($address)
    {
       try
        {
            @$myObj->address = $address;
			$myJSON = json_encode($myObj);
			
			//ChromePhp::log($myJSON);
			
			
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, "http://149.28.126.102/getEthBalance");
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json; charset=utf-8"));
			curl_setopt($ch, CURLOPT_POSTFIELDS, $myJSON);
			
			
			$data = curl_exec($ch);
			curl_close($ch);

			//Send the response back to the Javascript code
			//ChromePhp::log($data);
			
			$myJSON = json_decode($data);
			
			//ChromePhp::log($myJSON);
			
			$status = (string)$myJSON->status;
			//ChromePhp::log($status);
			$balance = "";
			
			if($status ==='success')
			{
				if(isset($myJSON->balance))
				{
					$balance = $myJSON->balance;
					//ChromePhp::log($balance);
				}
				else{
					$message = 'some error occured, try again later';
					//ChromePhp::log('err1');
					return $message;
					
				}
				
            }
            else{
				
				if(isset($myJSON->message))
				{
					$message = '';
					$message = $myJSON->message;
					return $message;
				}
				else{
					$message = 'some error occured, try again later';
					return $message;
				}
				
			}				
			
   
            return $balance; 
			
			
        }
        catch(PDOException $e)
        {
            echo $e->getMessage();
        }
   }
   
   
   public function getTOKENbalance($senderAddress,$tokenName)
    {
       try
        {
            @$myObj->senderAddress = $senderAddress;
			 $myObj->tokenName = $tokenName;
			$myJSON = json_encode($myObj);
			
			//ChromePhp::log($myJSON);
			
			
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, "http://149.28.126.102/checkTokenBalance");
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json; charset=utf-8"));
			curl_setopt($ch, CURLOPT_POSTFIELDS, $myJSON);
			
			
			$data = curl_exec($ch);
			curl_close($ch);

			//Send the response back to the Javascript code
			//ChromePhp::log($data);
			
			$myJSON = json_decode($data);
			
			//ChromePhp::log($myJSON);
			
			$status = (string)$myJSON->status;
			//ChromePhp::log($status);
			$currentBalance = "";
			
			if($status ==='success')
			{
				if(isset($myJSON->currentBalance))
				{
					$currentBalance = $myJSON->currentBalance;
					//ChromePhp::log($currentBalance);
				}
				else{
					$message = 'some error occured, try again later';
					//ChromePhp::log('err1');
					return $message;
					
				}
				
            }
            else{
				
				if(isset($myJSON->message))
				{
					$message = '';
					$message = $myJSON->message;
					return $message;
				}
				else{
					$message = 'some error occured, try again later';
					return $message;
				}
				
			}				
			
   
            return $currentBalance; 
			
			
        }
        catch(PDOException $e)
        {
            echo $e->getMessage();
        }
   }
   
   // get latest transaction list of 10
   
   public function getTransactionList($address)
    {
       try
        {
            @$myObj->address = $address;
			$myObj->pageNumber = "1";
			$myJSON = json_encode($myObj);
			
			//ChromePhp::log($myJSON);
			
			
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, "http://149.28.126.102/getTransactionList");
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json; charset=utf-8"));
			curl_setopt($ch, CURLOPT_POSTFIELDS, $myJSON);
			
			
			$data = curl_exec($ch);
			curl_close($ch);

			//Send the response back to the Javascript code
			//ChromePhp::log($data);
			
			$myJSON = json_decode($data);
			
			//ChromePhp::log($myJSON);
			
			$status = (string)$myJSON->status;
			//ChromePhp::log($status);
			
			$rows = array();
			
			if($status ==='success')
			{
				if(isset($myJSON->txHashList))
				{
					$rows = $myJSON->txHashList;
					//ChromePhp::log($rows);
				}
				else{
					$message = 'some error occured, try again later';
					//ChromePhp::log('err1');
					return $message;
					
				}
				
            }
            else{
				
				if(isset($myJSON->message))
				{
					$message = '';
					$message = $myJSON->message;
					return $message;
				}
				else{
					$message = 'some error occured, try again later';
					return $message;
				}
				
			}				
			
   
            return $rows; 
			
			
        }
        catch(PDOException $e)
        {
            echo $e->getMessage();
        }
   }
   
   public function getAccounts()
    {
        try
        {
			$umail = $_SESSION['email'];
			//ChromePhp::log($umail);
			$stmt = $this->db->prepare("SELECT * FROM emailethmap WHERE email=:umail");
			$stmt->execute(array(':umail'=>$umail));
			$userRow=$stmt->fetchAll(PDO::FETCH_ASSOC);
			//ChromePhp::log($userRow);
			$rows = array();

			if($stmt->rowCount() > 0)
            {
				$rows = $userRow;
				//ChromePhp::log($rows);
				return $rows;
            }
			else{
				$rows[0] = "No Address present in the wallet"; 
				return $rows;
			}
       }
       catch(PDOException $e)
        {
            echo $e->getMessage();
        }
   }
 
 
    //check loggedin function
    public function is_loggedin()
    {
        if(isset($_SESSION['email']))
        {
         return true;
        }
    }
 
   public function redirect($url)
    {
        header("Location: $url");
    }
 
    //logout function
    public function logout()
    {
        session_destroy();
        unset($_SESSION['email']);
        return true;
    }
	
	//create account
	public function createAccount($upass)
    {
        try
        {
            @$myObj->password = $upass;
			$myJSON = json_encode($myObj);
			
			//ChromePhp::log($myJSON);
			
			
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, "http://149.28.126.102/createAccount");
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json; charset=utf-8"));
			curl_setopt($ch, CURLOPT_POSTFIELDS, $myJSON);
			
			
			$data = curl_exec($ch);
			curl_close($ch);

			//Send the response back to the Javascript code
			//ChromePhp::log($data);
			
			$myJSON = json_decode($data);
			
			//ChromePhp::log($myJSON);
			
			$status = (string)$myJSON->status;
			//ChromePhp::log($status);
			$address = "";
			
			if($status ==='success')
			{
				if(isset($myJSON->address))
				{
					$address = $myJSON->address;
					//ChromePhp::log($address);
				}
				else{
					$message = 'some error occured, try again later';
					//ChromePhp::log('err1');
					return $message;
					
				}
				
            }
            else{
				
				if(isset($myJSON->$message))
				{
					$message = $myJSON->$message;
					return $message;
				}
				else{
					$message = 'some error occured, try again later';
					return $message;
				}
				
			}				
			
			
         
    		$email = $_SESSION['email'];
            $stmt = $this->db->prepare("INSERT INTO emailethmap(email,address) VALUES(:email, :address)");
              
            $stmt->bindparam(":email", $email);
            $stmt->bindparam(":address", $address);           
            $stmt->execute(); 
   
            return $address; 
			
			
        }
        catch(PDOException $e)
        {
            echo $e->getMessage();
        }    
    }
	
	//import private key
	public function importKey($privateKey,$password)
    {
        try
        {
            @$myObj->privateKey = $privateKey;
			$myObj->password = $password;
			$myJSON = json_encode($myObj);
			
			//ChromePhp::log($myJSON);
			
			
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, "http://149.28.126.102/importPrivateKey");
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json; charset=utf-8"));
			curl_setopt($ch, CURLOPT_POSTFIELDS, $myJSON);
			
			
			$data = curl_exec($ch);
			curl_close($ch);

			//Send the response back to the Javascript code
			//ChromePhp::log($data);
			
			$myJSON = json_decode($data);
			
			//ChromePhp::log($myJSON);
			
			$status = (string)$myJSON->status;
			//ChromePhp::log($status);
			$address = "";
			
			if($status ==='success')
			{
				if(isset($myJSON->address))
				{
					$address = $myJSON->address;
					//ChromePhp::log($address);
				}
				else{
					$message = 'some error occured, try again later';
					//ChromePhp::log('err1');
					return $message;
					
				}
				
            }
            else{
				
				if(isset($myJSON->message))
				{
					$message = $myJSON->message;
					return $message;
				}
				else{
					$message = 'some error occured, try again later';
					return $message;
				}
				
			}				
			
			
         
    		$email = $_SESSION['email'];
            $stmt = $this->db->prepare("INSERT INTO emailethmap(email,address) VALUES(:email, :address)");
              
            $stmt->bindparam(":email", $email);
            $stmt->bindparam(":address", $address);           
            $stmt->execute(); 
   
            return $address; 
			
			
        }
        catch(PDOException $e)
        {
            echo $e->getMessage();
        }    
    }
	
	
	// export Private key
	public function exportKey($senderAddress,$password)
    {
       try
        {
            @$myObj->senderAddress = $senderAddress;
			 $myObj->password = $password;
			$myJSON = json_encode($myObj);
			
			//ChromePhp::log($myJSON);
			
			
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, "http://149.28.126.102/exportPrivateKey");
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json; charset=utf-8"));
			curl_setopt($ch, CURLOPT_POSTFIELDS, $myJSON);
			
			
			$data = curl_exec($ch);
			curl_close($ch);

			//Send the response back to the Javascript code
			//ChromePhp::log($data);
			
			$myJSON = json_decode($data);
			
			//ChromePhp::log($myJSON);
			
			$status = (string)$myJSON->status;
			//ChromePhp::log($status);
			$currentBalance = "";
			
			if($status ==='success')
			{
				if(isset($myJSON->privateKey))
				{
					$privateKey = $myJSON->privateKey;
					//ChromePhp::log($privateKey);
				}
				else{
					$message = 'some error occured, try again later';
					//ChromePhp::log('err1');
					return $message;
					
				}
				
            }
            else{
				
				if(isset($myJSON->message))
				{
					$message = '';
					$message = $myJSON->message;
					return $message;
				}
				else{
					$message = 'some error occured, try again later';
					return $message;
				}
				
			}				
			
   
            return $privateKey; 
			
			
        }
        catch(PDOException $e)
        {
            echo $e->getMessage();
        }
   }
   
   
   // send ether
  
	public function sendEther($senderAddress,$receiverAddress,$amount,$gasPrice,$password)
    {
       try
        {
            @$myObj->senderAddress = $senderAddress;
			$myObj->receiverAddress = $receiverAddress;
			$myObj->amount = $amount;
			$myObj->gasPrice = $gasPrice;
			$myObj->password = $password;
			$myJSON = json_encode($myObj);
			
			//ChromePhp::log($myJSON);
			
			
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, "http://149.28.126.102/sendEther");
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json; charset=utf-8"));
			curl_setopt($ch, CURLOPT_POSTFIELDS, $myJSON);
			
			
			$data = curl_exec($ch);
			curl_close($ch);

			//Send the response back to the Javascript code
			//ChromePhp::log($data);
			
			$myJSON = json_decode($data);
			
			//ChromePhp::log($myJSON);
			
			$status = (string)$myJSON->status;
			//ChromePhp::log($status);
			$currentBalance = "";
			
			if($status ==='success')
			{
				if(isset($myJSON->TxInfo))
				{
					$TxInfo = $myJSON->TxInfo;
					//ChromePhp::log($TxInfo);
				}
				else{
					$message = 'some error occured, try again later';
					//ChromePhp::log('err1');
					return $message;
					
				}
				
            }
            else{
				
				if(isset($myJSON->message))
				{
					$message = '';
					$message = $myJSON->message;
					return $message;
				}
				else{
					$message = 'some error occured, try again later';
					return $message;
				}
				
			}				
			
   
            return $TxInfo; 
			
			
        }
        catch(PDOException $e)
        {
            echo $e->getMessage();
        }
   }
	

	
// send tokens	
	
public function sendToken($senderAddress,$receiverAddress,$amount,$gasPrice,$tokenName,$password)
    {
       try
        {
            @$myObj->senderAddress = $senderAddress;
			$myObj->receiverAddress = $receiverAddress;
			$myObj->amount = $amount;
			$myObj->gasPrice = $gasPrice;
			$myObj->tokenName = $tokenName;
			$myObj->password = $password;
			$myJSON = json_encode($myObj);
			
			//ChromePhp::log($myJSON);
			
			
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, "http://149.28.126.102/sendToken");
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: application/json; charset=utf-8"));
			curl_setopt($ch, CURLOPT_POSTFIELDS, $myJSON);
			
			
			$data = curl_exec($ch);
			curl_close($ch);

			//Send the response back to the Javascript code
			//ChromePhp::log($data);
			
			$myJSON = json_decode($data);
			
			//ChromePhp::log($myJSON);
			
			$status = (string)$myJSON->status;
			//ChromePhp::log($status);
			$currentBalance = "";
			
			if($status ==='success')
			{
				if(isset($myJSON->TxInfo))
				{
					$TxInfo = $myJSON->TxInfo;
					//ChromePhp::log($TxInfo);
				}
				else{
					$message = 'some error occured, try again later';
					//ChromePhp::log('err1');
					return $message;
					
				}
				
            }
            else{
				
				if(isset($myJSON->message))
				{
					$message = '';
					$message = $myJSON->message;
					return $message;
				}
				else{
					$message = 'some error occured, try again later';
					return $message;
				}
				
			}				
			
   
            return $TxInfo; 
			
			
        }
        catch(PDOException $e)
        {
            echo $e->getMessage();
        }
   }


public function getGasPrice()
    {
        try
        {
            $ch = curl_init();
			curl_setopt($ch, CURLOPT_URL, 'https://ethgasstation.info/json/ethgasAPI.json');
			//curl_setopt($ch, CURLOPT_HTTPHEADER, 0);
			curl_setopt($ch, CURLOPT_HEADER, 0);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			
			$data = curl_exec($ch);
			curl_close($ch);

			//Send the response back to the Javascript code
			//ChromePhp::log($data);
			
			$myJSON = json_decode($data);
			
			//ChromePhp::log($myJSON);
			
            return $myJSON; 
			
			
        }
        catch(PDOException $e)
        {
            echo $e->getMessage();
        }    
    }
	
}


?>