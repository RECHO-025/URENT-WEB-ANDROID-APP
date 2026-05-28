<?php

    // Initialize an array to store the selected items and their amounts
    $selectedItems = [];
    
    // Initialize a variable to store the total amount
    $totalAmount = 0;

    // Check if any items were selected
    if (isset($_POST['selected_items']) && is_array($_POST['selected_items'])) {
        
        // Loop through each selected item
        foreach ($_POST['selected_items'] as $itemName) {
            // Ensure that the item has an associated amount in the 'amounts' array
            if (isset($_POST['amounts'][$itemName])) {
                // Sanitize the item name and amount
                $safeItemName = htmlspecialchars($itemName, ENT_QUOTES, 'UTF-8');
                $safeAmount = htmlspecialchars($_POST['amounts'][$itemName], ENT_QUOTES, 'UTF-8');
                
                // Convert the sanitized amount to a float for summation
                $safeAmountFloat = floatval($safeAmount);

                // Add the item and amount to the selectedItems array
                $selectedItems[] = [
                    'name' => $safeItemName,
                    'amount' => $safeAmountFloat
                ];

                // Add the amount to the total amount
                $totalAmount += $safeAmountFloat;
            }
        }
    }
   $totalAmount_utilitybills = number_format($totalAmount, 2); 
    
    foreach ($selectedItems as $item) {
        $name2 = $item['name'];
        $amount2 = $item['amount'];
        
        // Example of inserting into the database
        // Assuming you have a $conn variable as your database connection
   
		$insert_query1 = $this->db->query("INSERT INTO wallet (tenant_id, transaction_id, amount, paid_by, Mode_pay) 
                VALUES ('$safe_tenant_id', '$name2', '-$amount2', '$safe_month $safe_year', 'Wallet')");
		
		$insert_query = $this->db->query("INSERT INTO payments (tenant_id, amount, InvoiceType, Year, Month, date_created, pay_status) 
                VALUES ('$safe_tenant_id', '$amount2', '$name2', '$safe_year', '$safe_month', '$date_created', '1')");
    }

?>


