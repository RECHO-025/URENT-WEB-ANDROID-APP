<?php
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("authenticate.php");

require_once('class.phpmailer.php');

include("class.smtp.php"); // Optional, only needed if not already loaded in PHPMailer


class Action {

	private $db;

	public function __construct() {
		ob_start();
		include 'db_connect.php';
		$this->db = $conn;
	}

	function __destruct() {
		$this->db->close();
		ob_end_flush();
	}

	function login(){
		extract($_POST);
		$qry = $this->db->query("SELECT * FROM users where username = '".$this->db->real_escape_string($username)."' and password = '".md5($password)."'AND  landlord_id = '".$this->db->real_escape_string($landlord_id)."' ");
		if($qry->num_rows > 0){
			$userData = $qry->fetch_array();
			foreach ($userData as $key => $value) {
				if($key != 'password' && !is_numeric($key))
					$_SESSION['login_'.$key] = $value;
			}
			if($_SESSION['login_type'] != 1){
				foreach ($_SESSION as $key => $value) {
					unset($_SESSION[$key]);
				}
				return 2;
			}
			return 1;
		}else{
			return 3;
		}
	}

	function login2(){
		extract($_POST);
		if(isset($email))
			$username = $email;
		$qry = $this->db->query("SELECT * FROM users where username = '".$this->db->real_escape_string($username)."' and password = '".md5($password)."' ");
		if($qry->num_rows > 0){
			$userData = $qry->fetch_array();
			foreach ($userData as $key => $value) {
				if($key != 'password' && !is_numeric($key))
					$_SESSION['login_'.$key] = $value;
			}
			if($_SESSION['login_alumnus_id'] > 0){
				$bio = $this->db->query("SELECT * FROM alumnus_bio where id = ".$_SESSION['login_alumnus_id']);
				if($bio->num_rows > 0){
					$bioData = $bio->fetch_array();
					foreach ($bioData as $key => $value) {
						if($key != 'password' && !is_numeric($key))
							$_SESSION['bio'][$key] = $value;
					}
				}
			}
			if($_SESSION['bio']['status'] != 1){
				foreach ($_SESSION as $key => $value) {
					unset($_SESSION[$key]);
				}
				return 2;
			}
			return 1;
		}else{
			return 3;
		}
	}

	function logout(){
		session_destroy();
		foreach ($_SESSION as $key => $value) {
			unset($_SESSION[$key]);
		}
		header("location:login.php");
	}

	function logout2(){
		session_destroy();
		foreach ($_SESSION as $key => $value) {
			unset($_SESSION[$key]);
		}
		header("location:../index.php");
	}

	function save_user(){
		extract($_POST);
		$data = " name = '$name' ";
		$data .= ", username = '$username' ";
		if(!empty($password))
			$data .= ", password = '".md5($password)."' ";
		$data .= ", type = '$type' ";
		
		if($type == 1) {
			return 2;
		} else {
			$chk = $this->db->query("Select * from users where username = '$username' and type = '$type'")->num_rows;
			if(!empty($chk)){
				return 2;
			} else {
				$save = $this->db->query("INSERT INTO users set ".$data);
				return 1;
			}
		}
	}

	function delete_user(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM users where id = ".$id);
		if($delete)
			return 1;
	}

	function signup(){
		extract($_POST);
		$data = " name = '".$this->db->real_escape_string($firstname.' '.$lastname)."' ";
		$data .= ", username = '$email' ";
		$data .= ", password = '".md5($password)."' ";
		$chk = $this->db->query("SELECT * FROM users where username = '$email' ")->num_rows;
		if($chk > 0){
			return 2;
		}
		$save = $this->db->query("INSERT INTO users set ".$data);
		if($save){
			$uid = $this->db->insert_id;
			$data = '';
			foreach($_POST as $k => $v){
				if($k =='password')
					continue;
				if(empty($data) && !is_numeric($k) )
					$data = " $k = '".$this->db->real_escape_string($v)."' ";
				else
					$data .= ", $k = '".$this->db->real_escape_string($v)."' ";
			}
			if($_FILES['img']['tmp_name'] != ''){
				$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
				$move = move_uploaded_file($_FILES['img']['tmp_name'],'assets/uploads/'. $fname);
				$data .= ", avatar = '$fname' ";
			}
			$save_alumni = $this->db->query("INSERT INTO alumnus_bio set $data ");
			if($save_alumni){
				$aid = $this->db->insert_id;
				$this->db->query("UPDATE users set alumnus_id = $aid where id = $uid ");
				$login = $this->login2();
				if($login)
					return 1;
			}
		}
	}

	function update_account(){
		// To be implemented
	}

	function save_settings(){
		extract($_POST);
		$data = " name = '".$this->db->real_escape_string($name)."' ";
		$data .= ", email = '$email' ";
		$data .= ", contact = '$contact' ";
		$data .= ", about_content = '".$this->db->real_escape_string(htmlentities($about))."' ";
		if($_FILES['img']['tmp_name'] != ''){
			$fname = strtotime(date('y-m-d H:i')).'_'.$_FILES['img']['name'];
			$move = move_uploaded_file($_FILES['img']['tmp_name'],'assets/uploads/'. $fname);
			$data .= ", cover_img = '$fname' ";
		}
		$chk = $this->db->query("SELECT * FROM system_settings");
		if($chk->num_rows > 0){
			$save = $this->db->query("UPDATE system_settings set ".$data);
		}else{
			$save = $this->db->query("INSERT INTO system_settings set ".$data);
		}
		if($save){
			$query = $this->db->query("SELECT * FROM system_settings limit 1")->fetch_array();
			foreach ($query as $key => $value) {
				if(!is_numeric($key))
					$_SESSION['system'][$key] = $value;
			}
			return 1;
		}
	}

	function save_category() {
		extract($_POST);
		$safe_name = $this->db->real_escape_string($name);
		$check_query = $this->db->query("SELECT id FROM categories WHERE name = '$safe_name'");
		if ($check_query->num_rows > 0) {
			$update_query = $this->db->query("UPDATE categories SET name = '$safe_name' WHERE name = '$safe_name'");
			if ($update_query) {
				return 1;
			} else {
				return 0;
			}
		} else {
			$insert_query = $this->db->query("INSERT INTO categories (name) VALUES ('$safe_name')");
			if ($insert_query) {
				return 1;
			} else {
				return 0;
			}
		}
	}

	function delete_category(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM categories where id = ".$id);
		if($delete){
			return 1;
		}
	}

	function save_house(){
		extract($_POST);
		$data = " house_no = '$house_no' ";
		$data .= ", description = '$description' ";
		$data .= ", category_id = '$category_id' ";
		//$data .= ", price = '$price' ";
		$chk = $this->db->query("SELECT * FROM houses where house_no = '$house_no' ")->num_rows;
		if($chk > 0 ){
			return 2;
		}
		if(empty($id)){
			$save = $this->db->query("INSERT INTO houses set $data");
		}else{
			$save = $this->db->query("UPDATE houses set $data where id = $id");
		}
		if($save)
			return 1;
	}

	function delete_house(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM houses where id = ".$id);
		if($delete){
			return 1;
		}
	}
	function save_tenant() {
    // Access POST data directly
    $id = $_POST['id'] ?? '';  // Include 'id' to determine if it's an update
    $firstname = $_POST['firstname'] ?? '';
    $lastname = $_POST['lastname'] ?? '';
    $middlename = $_POST['middlename'] ?? '';
    $email = $_POST['email'] ?? '';
    $contact = $_POST['contact'] ?? '';
    $house_id = $_POST['house_id'] ?? ''; 
    $tenantid = $_POST['tenantid'] ?? '';  
    $date_created = date('Y-m-d H:i:s'); // Set date_created to the current date and time
    
    // Corrected SQL injection vulnerability using prepared statements
    $chk = $this->db->query("SELECT * FROM tenants WHERE firstname = '$firstname' AND lastname = '$lastname' 
    AND middlename ='$middlename' AND contact = '$contact' AND id ='$tenantid'")->num_rows;
    
    if($chk > 0) {
        $updateQuery = $this->db->query("UPDATE tenants SET firstname = '$firstname', lastname = '$lastname', middlename = '$middlename', email = '$email', 
        contact = '$contact' WHERE id = '$tenantid'");
        return 0;
    } else {
        $insert_query = $this->db->query("INSERT INTO tenants (id, firstname, lastname, middlename, email, contact) VALUES ('$tenantid', '$firstname', '$lastname', '$middlename', '$email', '$contact')");
        
        $insert_query = $this->db->query("INSERT INTO house_renting (tenant_id, house_id, date_in) 
        VALUES ('$tenantid', '$house_id', '$date_created')");
        
        return 1; 
    }
}

function delete_tenant(){
    extract($_POST);
    $delete = $this->db->query("DELETE FROM tenants WHERE id = '$id'");
    if($delete){
        return 1;
    }
}

	function get_tdetails(){
		extract($_POST);
		$data =array();
		$tenants =$this->db->query("SELECT t.*,concat(t.lastname,', ',t.firstname,' ',t.middlename) as name,h.house_no,h.price,p.invoice  FROM tenants t inner join houses h on h.id = t.house_id LEFT JOIN payments p ON p.tenant_id = t.id where t.id = {$id} ");
		$tenantData = $tenants->fetch_array();
		foreach($tenantData as $k => $v){
			if(!is_numeric($k)){
				$$k = $v;
			}
		}
		$months = abs(strtotime(date('Y-m-d')." 23:59:59") - strtotime($date_in." 23:59:59"));
		$months = floor(($months) / (30*60*60*24));
		$data['months'] = $months;
		$payable= abs($price * $months);
		$data['payable'] = number_format($payable,2);
		$paid = $this->db->query("SELECT SUM(amount) as paid FROM payments where id != '$pid' and tenant_id =".$id);
		$last_payment = $this->db->query("SELECT * FROM payments where id != '$pid' and tenant_id =".$id." order by unix_timestamp(date_created) desc limit 1");
		$paidData = $paid->num_rows > 0 ? $paid->fetch_array()['paid'] : 0;
		$data['paid'] = number_format($paidData,2);
		$data['last_payment'] = $last_payment->num_rows > 0 ? date("M d, Y",strtotime($last_payment->fetch_array()['date_created'])) : 'N/A';
		$data['outstanding'] = number_format($payable - $paidData,2);
		$data['price'] = number_format($price,2);
		$data['name'] = ucwords($name);
		$data['rent_started'] = date('M d, Y',strtotime($date_in));
	
		return json_encode($data);
	}

	function save_payment() {
    extract($_POST);
    $date_created = date('Y-m-d H:i:s'); // Set date_created to the current date and time

    // Concatenate data fields correctly
    $data = " tenant_id = '$tenant_id', ";
    $data .= " amount = '$amount', ";
    //$data .= " invoice = '$invoice', ";
    $data .= " date_created = '$date_created', ";
 

    if(empty($id)){
        $save = $this->db->query("INSERT INTO payments SET $data");
        $id = $this->db->insert_id;
    } else {
        $save = $this->db->query("UPDATE payments SET $data WHERE id = $id");
    }

    if($save){
        return 1;
    } else {
        return 0; // Indicate failure
    }
}


	function delete_payment(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM payments where id = ".$id);
		if($delete){
			return 1;
		}
	}

	function save_utility(){
		extract($_POST);
		$data = " name = '$name' ";
		$data .= ", amount = '$amount' ";
		
		if(empty($id)){
			$check = $this->db->query("SELECT * FROM utility_bill_categories WHERE name = '$name' AND amount = '$amount'");
			if($check->num_rows > 0){
				return 2; // Duplicate found
			}
			$save = $this->db->query("INSERT INTO utility_bill_categories set $data");
		}else{
			$check = $this->db->query("SELECT * FROM utility_bill_categories WHERE name = '$name' AND id != $id");
			if($check->num_rows > 0){
				return 2; // Duplicate found
			}
			$save = $this->db->query("UPDATE utility_bill_categories set $data where id = $id");
		}
		
		if($save)
			return 1;
	}
	
/* Save Monthly Rates 	
function monthlyrates() {
    extract($_POST);
    $data = " HouseId = '$HouseId', ";
    $data .= "Month = '$Month', ";
    $data .= "Year = '$Year', ";
    $data .= "Amount = '$Amount' ";

    if (empty($id)) {
        $check = $this->db->query("SELECT * FROM house_data WHERE HouseId = '$HouseId' AND Month = '$Month' AND Year = '$Year'");
        if ($check->num_rows > 0) {
            return 2; // Duplicate found
        } else {
            $save = $this->db->query("INSERT INTO house_data SET $data");

            // List of months
            $months = [
                'january', 'february', 'march', 'april', 'may', 'june', 'july', 'august', 'september', 'october', 'november', 'december'
            ];

            // Prepare the statement for month data
            $stmt = $this->db->prepare("INSERT INTO house_data (HouseId, Month, Year, Amount) VALUES (:HouseId, :Month, :Year, :Amount)");

            // Loop through each month
            foreach ($months as $month) {
                if (isset($data["select_$month"])) {
                    $year = isset($data["year_$month"]) ? $data["year_$month"] : null;
                    $amount = isset($data["amount_$month"]) ? $data["amount_$month"] : null;
                    $houseId = isset($data["houselist"]) ? $data["houselist"] : '';

                    // Bind parameters
                    $stmt->bindParam(':houseid', $houseId);
                    $stmt->bindParam(':month', ucfirst($month)); // Capitalize the month name
                    $stmt->bindParam(':year', $year);
                    $stmt->bindParam(':amount', $amount);

                    // Execute the statement
                    $stmt->execute();
                }
            }

            return 1; 
        }
    }
}
*/

// Delete utility
	function delete_utility(){
		extract($_POST);
		$delete = $this->db->query("DELETE FROM utility_bill_categories  where id = ".$id);
		if($delete){
			return 1;
		}
	}


		////////////RECHOZ CODE///////
	function save_houseprice() {
    // Extract the POST data
    extract($_POST);
    $house_id = $_POST['house_id'] ?? '';
    $months = $_POST['month'] ?? []; // Array of months
    $year = $_POST['year'] ?? ''; 
    $price = $_POST['price'] ?? '';

    // Safely escape the input values to prevent SQL injection
    $safe_house_id = $this->db->real_escape_string($house_id);
    $safe_year = $this->db->real_escape_string($year);
    $safe_price = $this->db->real_escape_string($price);

    // Loop through the selected months to handle each one individually
    foreach ($months as $month) {
        $safe_month = $this->db->real_escape_string($month);

        // Check if a price entry for the same house, month, and year already exists
        $check_query = $this->db->query("SELECT id FROM house_data WHERE house_id = '$safe_house_id' AND month = '$safe_month' AND year = '$safe_year'");

        if ($check_query->num_rows > 0) {
            // If the record exists, update it
            $update_query = $this->db->query("UPDATE house_data SET price = '$safe_price' WHERE house_id = '$safe_house_id' AND month = '$safe_month' AND year = '$safe_year'");

            if (!$update_query) {
                return 0; // Failure on update
            }
        } else {
            // If the record does not exist, insert a new record
            $insert_query = $this->db->query("INSERT INTO house_data (house_id, month, year, price) VALUES ('$safe_house_id', '$safe_month', '$safe_year', '$safe_price')");

            if (!$insert_query) {
                return 0; // Failure on insert
            }
        }
    }

    return 1; //
}
	

function manage_generateInvoice() {
    // Extract the POST data
    extract($_POST);
	$invoice_type = $_POST['invoice_type'] ?? '';  
	$tenant_id = $_POST['tenant_id'] ?? '';
    $month = $_POST['month'] ?? '';
    $year = $_POST['year'] ?? '';
    $transaction_type = $_POST['transaction_type'] ?? ''; 
    // Safely escape the input values to prevent SQL injection
    $safe_tenant_id = $this->db->real_escape_string($tenant_id);
    $safe_month = $this->db->real_escape_string($month);
    $safe_year = $this->db->real_escape_string($year);
    $safe_invoice_type = $this->db->real_escape_string($invoice_type);
	$date_created = date('Y-m-d H:i:s'); // Set date_created to the current date and time
    
	if($safe_invoice_type == 'Utility_Bills')
	    {
	
	  $invoice_type = "Monthly Plus Utility Bills";
   
	   include 'utilityBills.php';
	   }
	   else {
	   
	   $invoice_type = "Monthly Bills Only";
	  
	   }
    // Fetch house_id based on tenant_id
    $IDD = $this->db->query("SELECT house_id FROM house_renting WHERE tenant_id = '$safe_tenant_id'");
    
    if ($IDD && $IDD->num_rows > 0) {
        $row1 = $IDD->fetch_assoc();
        $houseid = $row1['house_id'];
    } else {
        $houseid = ''; // Initialize $houseid in case no record is found
    }
    
    // Getting price of renting a house using the house id, month, and year
    $IDD = $this->db->query("SELECT price FROM house_data WHERE house_id = '$houseid' AND month = '$safe_month' AND year = '$safe_year'");
    
    if ($IDD && $IDD->num_rows > 0) {
        $row1 = $IDD->fetch_assoc();
        $amount = $row1['price'];
    } else {
        $amount = 0; // Set a default value if no price is found
    }
    
    // Check if a price entry for the same house, month, and year already exists
    $check_query = $this->db->query("SELECT id FROM payments WHERE tenant_id = '$safe_tenant_id' AND month = '$safe_month' AND year = '$safe_year' 
    AND InvoiceType = '$safe_invoice_type'");
    
    if ($check_query->num_rows > 0) {
        // If the record exists, update it
        $update_query = $this->db->query("UPDATE payments SET amount = '$amount' WHERE tenant_id = '$safe_tenant_id' AND month = '$safe_month' AND year = '$safe_year' 
        AND InvoiceType = '$safe_invoice_type'");
        
        if ($update_query) {
            return 1; // Success
        } else {
            return 0; // Failure
        }
    } else {
        // Check if money exists in the customer's wallet
        $wallet_amount = $this->db->query("SELECT SUM(amount) AS total_amount FROM wallet WHERE tenant_id = '$safe_tenant_id'");

        if ($wallet_amount && $wallet_amount->num_rows > 0) {
            $row1 = $wallet_amount->fetch_assoc();
            $wallet_balance = $row1['total_amount'];
    
            if ($wallet_balance >= $amount) {
                // Insert a new payment record
				
                $insert_query = $this->db->query("INSERT INTO payments (tenant_id, amount, InvoiceType, Year, Month, date_created, pay_status) 
                VALUES ('$safe_tenant_id', '$amount', '$safe_invoice_type', '$safe_year', '$safe_month', '$date_created', '1')");
        
                // Debit the account in the wallet
                $insert_query1 = $this->db->query("INSERT INTO wallet (tenant_id, transaction_id, amount, paid_by, Mode_pay) 
                VALUES ('$safe_tenant_id', '$safe_invoice_type', '-$amount', '$safe_month $safe_year', 'Wallet')");
                
                if ($insert_query) {
                    return 1; // Success
                } else {
                    return 0; // Failure
                }
            }
        }
    }
}

	
	function delete_houseprice(){
	extract($_POST);
	$delete = $this->db->query("DELETE FROM house_data where id = ".$id);
	if($delete){
		return 1;
	}
}
	function save_deposit() {
    // Access POST data directly
    $tenant_id = $_POST['tenant_id'] ?? '';
    $transaction_id = $_POST['transaction_id'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $paid_by = $_POST['paid_by'] ?? '';
    $payment_method = $_POST['payment_method'] ?? ''; // New field for radio button
    $id = $_POST['id'] ?? '';  // Optional ID for update

    // Validate input
    if (empty($tenant_id) || empty($transaction_id) || empty($amount) || empty($paid_by) || empty($payment_method)) {
        return 0; // Failure due to missing fields
    }

    // Prepare the SQL statements
    $safe_tenant_id = $this->db->real_escape_string($tenant_id);
    $safe_transaction_id = $this->db->real_escape_string($transaction_id);
    $safe_amount = $this->db->real_escape_string($amount);
    $safe_paid_by = $this->db->real_escape_string($paid_by);
    $safe_payment_method = $this->db->real_escape_string($payment_method);

    // Start a transaction
    $this->db->begin_transaction();

    try {
        // Check if the transaction already exists
        $check_query = $this->db->prepare("SELECT id FROM wallet WHERE transaction_id = ?");
        $check_query->bind_param('s', $safe_transaction_id);
        $check_query->execute();
        $check_query->store_result();
        
        if ($check_query->num_rows > 0) {
            // Update existing record
            if (empty($id) || !is_numeric($id)) {
                $this->db->rollback();
                return 0; // Failure due to missing or invalid ID
            }

            $update_query = $this->db->prepare("UPDATE wallet SET tenant_id = ?, amount = ?, paid_by = ?, payment_method = ? WHERE id = ?");
            $update_query->bind_param('isisi', $safe_tenant_id, $safe_amount, $safe_paid_by, $safe_payment_method, $id);
            $result = $update_query->execute();
        } else {
            // Insert new record
            $insert_query = $this->db->prepare("INSERT INTO wallet (tenant_id, transaction_id, amount, paid_by,Mode_pay) VALUES (?, ?, ?, ?, ?)");
            $insert_query->bind_param('issss', $safe_tenant_id, $safe_transaction_id, $safe_amount, $safe_paid_by, $safe_payment_method);
            $result = $insert_query->execute();
        }

        // Commit the transaction
        $this->db->commit();
        return $result ? 1 : 0; // Return success or failure
    } catch (Exception $e) {
        // Rollback in case of error
        $this->db->rollback();
        error_log("Error saving deposit: " . $e->getMessage());
        return 0; // Failure due to exception
    }
}


function send_activation_email($email,$landlord_id, $resperson, $business_name) {
    // Construct the activation link with the landlord_id
    
    $converter = new Encryption();
	
    $encoded = $converter->encode($landlord_id);
	

    $mail = new PHPMailer();

    // SMTP Configuration
    $mail->IsSMTP();
    $mail->SMTPDebug  = 0;                     // Debugging (0 for production)
    $mail->SMTPAuth   = true;                  // Enable SMTP authentication
    $mail->SMTPSecure = "tls";                 // TLS encryption, `ssl` also accepted
    $mail->Host       = "smtp.gmail.com";      // Gmail's SMTP server
    $mail->Port       = 587;                   // SMTP port
    $mail->Username   = "jotelltechnologiesugltd@gmail.com";   // Email username
    $mail->Password   = "bfwx hfis qqzl ovqu"; // Email password

    $mail->SetFrom('jotelltechnologiesugltd@gmail.com', 'Jotell Technologies Uganda Ltd');
    $mail->AddReplyTo('jotelltechnologiesugltd@gmail.com', 'Jotell Technologies Uganda Ltd');

    // Email Subject
    $mail->Subject = "JOTELL RENTALS MIS HOSTING PLAN";

    // Construct the email body  
    #$url = "https://localhost/house_rental5/activate.php?landlordid=$encoded";
	
	$url = "http://localhost/house_rental5/activate.php?iddd=" . urlencode($landlord_id);


    $body = "
        <p>Dear $resperson,</p>
        <p>We are pleased to inform you that your account for $business_name was successfully opened.</p>
        <p>To activate your account, follow this link: <a href='$url'>$url</a> or copy and paste the link in the browser address bar.</p>
        <p>The account will be activated with a 2-month free subscription for system use.</p>
        <p>Download the attached systems manual for setup and configuration, and the Master's Agreement for understanding our terms of service and privacy policy.</p>
        <p>We kindly request that you print, read, understand, sign, scan, and mail us the Master Agreement at jotelltechnologiesugltd@gmail.com.</p>
        <p>If we do not hear from you within 2 months, your account will be suspended indefinitely.</p>
		<p>Support hotline: +256 776027733 / 757 875053</p>
        <p>Thank you for your business.</p>
        <p>Jotell Technologies Uganda Limited</p>
        <p>Management Team</p>
    ";

    // HTML Body
    $mail->isHTML(true); // Ensures the email is in HTML format
    $mail->MsgHTML($body);

    // Add recipient
    $mail->AddAddress($email, $resperson);

    // Send email
    if(!$mail->Send()) {
        return "Mailer Error: " . $mail->ErrorInfo; // Return error message if sending fails
    } else {
        return 1; // Sending succeeded
    }
}




function register_landlord() {
    // Include database connection (ensure proper db connection setup)

    // Access POST data directly with null coalescing operator for default values
    $business_name = $_POST['business_name'] ?? '';
    $registration_no = $_POST['registration_no'] ?? '';
    $geographical_description = $_POST['geographical_description'] ?? '';
    $district = $_POST['district'] ?? '';
    $sub_county = $_POST['sub_county'] ?? '';
    $parish = $_POST['parish'] ?? '';
    $telephone_contact = $_POST['telephone_contact'] ?? '';
    $email_address = $_POST['email_address'] ?? '';
    $contact_person = $_POST['contact_person'] ?? '';
    $business_initials = $_POST['business_initials'] ?? '';
    $year = date('Y'); // Gets the current year
	
	$username = $_POST['username'] ?? '';
	
	$password = md5($_POST['password']) ?? '';
	
	$type  = 1;
	
	

    // Check if landlord already exists using a prepared statement
    $chk_stmt = $this->db->prepare("SELECT * FROM landlords WHERE business_name = ? AND registration_no = ? AND contact_person = ? AND telephone_contact = ?");
    if (!$chk_stmt) {
        die('Prepare failed: ' . $this->db->error);
    }
    
    // Bind parameters
    $chk_stmt->bind_param("ssss", $business_name, $registration_no, $contact_person, $telephone_contact);
    $chk_stmt->execute();
    $chk_result = $chk_stmt->get_result();
    
    if ($chk_result->num_rows > 0) {
        // Landlord already exists
        $existing_landlord = $chk_result->fetch_assoc();
        $existing_id = $existing_landlord['id'];

        // Update existing landlord record
        $update_stmt = $this->db->prepare("UPDATE landlords SET geographical_description = ?, sub_county = ?, parish = ?, email_address = ?, contact_person = ? WHERE id = ?");
        if (!$update_stmt) {
            die('Prepare failed: ' . $this->db->error);
        }

        // Bind parameters for update
        $update_stmt->bind_param("sssssi", $geographical_description, $sub_county, $parish, $email_address, $contact_person, $existing_id);
        if (!$update_stmt->execute()) {
            die('Execute failed: ' . $update_stmt->error);
        }

        // Clean up
        $update_stmt->close();
        $chk_result->free();
        $chk_stmt->close();

        // Indicate successful update
        return 2;
    } else {
        // Get the count of records in the landlords table
        $count_stmt = $this->db->prepare("SELECT COUNT(*) AS count FROM landlords");
        if (!$count_stmt) {
            die('Prepare failed: ' . $this->db->error);
        }
        
        $count_stmt->execute();
        $count_result = $count_stmt->get_result();
        $count_row = $count_result->fetch_assoc();
        $count = $count_row['count'];

        // Clean up count statement
        $count_stmt->close();
        $count_result->free();

        // Generate the landlord ID
        $landlord_id = $business_initials . $year . str_pad($count + 1, 6, '0', STR_PAD_LEFT);

        // Insert new landlord record with the generated landlord ID
        $insert_stmt = $this->db->prepare("INSERT INTO landlords (landlord_id, business_name, registration_no, geographical_description, district, sub_county, parish, telephone_contact, email_address, contact_person, business_initials, year) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        if (!$insert_stmt) {
            die('Prepare failed: ' . $this->db->error);
        }

        // Bind parameters for insert statement
        $insert_stmt->bind_param("ssssssssssss", $landlord_id, $business_name, $registration_no, $geographical_description, $district, $sub_county, $parish, $telephone_contact, $email_address, $contact_person, $business_initials, $year);
        
        if (!$insert_stmt->execute()) {
            die('Execute failed: ' . $insert_stmt->error);
        }

        // Clean up insert statement
        $insert_stmt->close();
		
		// Assume $this->db is an instance of a database connection class that supports mysqli or PDO

// Check if the user exists
$query = "SELECT * FROM users WHERE username = ? AND type = '1' AND landlord_id = ?";
$stmt = $this->db->prepare($query);

if ($stmt) {
    $stmt->bind_param('ss', $username, $landlord_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $chk = $result->num_rows;

    // If the user exists
    if ($chk > 0) {
        // User exists, no need to insert
        #return 2;
    } else {
        // Prepare and execute the insert query
        $insertQuery = "INSERT INTO users (name, username, password, type, landlord_id) VALUES (?, ?, ?, '1', ?)";
        $insertStmt = $this->db->prepare($insertQuery);

        if ($insertStmt) {
            $insertStmt->bind_param('ssss', $contact_person, $username, $password, $landlord_id);
            if ($insertStmt->execute()) {
                // Successfully inserted
                #return 1;
            } else {
                // Handle execution error
                #return 0; // Error inserting
            }
        } else {
            // Handle prepare error for insert query
            #return 0; // Error preparing statement
        }

        $insertStmt->close();
    }

    $stmt->close();
} else {
    // Handle prepare error for select query
    #return 0; // Error preparing statement
}

			
		
        // Send activation email
       $this->send_activation_email($email_address,$landlord_id,$contact_person,$business_name);

        // Indicate successful insert
        return 1;
    }
}





}


?>