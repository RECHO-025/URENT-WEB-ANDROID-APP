<?php include('db_connect.php');?>
<div class="container-fluid">
	<div class="col-lg-12">
		<div class="row mb-4 mt-4">
			<div class="col-md-12">
			</div>
		</div>
		<div class="row">
			<!-- FORM Panel -->

			<!-- Table Panel -->
			<div class="col-md-12">
				<div class="card">
					<div class="card-header">
						<b>Tenant statement</b>
					</div>
					<div class="card-body">
						<table class="table table-condensed table-bordered table-hover">
							<thead>
								<tr>
									<th class="text-center">#</th>
									<th class="">Item</th>
									<th class="">Date</th>
									<th class="">Amount</th>
									<th class=""> Descrip </th>
									<th class="">Cummulative balance</th>
									<th class="text-center">Action</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$i = 1;
								$tenant = $conn->query("SELECT w.id,CONCAT(t.firstname, ' ', 
								t.middlename, ' ', t.lastname) AS name,w.amount,(SELECT SUM(w2.amount) 
								FROM wallet w2 WHERE w2.tenant_id = w.tenant_id AND w2.id <= w.id )
								 AS cumulative_amount,w.paid_by,w.Mode_pay FROM wallet w 
								 JOIN tenants t ON w.tenant_id = t.id 
								 ORDER BY w.tenant_id, w.id");
								
								if ($tenant) {
								   while ($row = $tenant->fetch_assoc()) {
								?>
								<tr>
									<td class="text-center"><?php #echo $i++ ?></td>
									<td>
										<?php echo ucwords($row['name']) ?>
									</td>
									<td class="">
										 <p> <b><?php echo $row['Mode_pay'] ?></b></p>
									</td>
									<td class="">
										 <p> <b><?php echo number_format($row['amount'],2) ?></b></p>
									</td>
									
									<td class="">
										 <p> <b><?php 
										   $amount = number_format($row['amount'],2);
										   if($amount < 0 )
										      {
											  echo "Debit";
											  
											  } else {
											  
											   echo "Credit";
											  } 
										 
										   ?></b></p>
									</td>
									<td class="text-right">
										 <p> <b><?php echo number_format($row['cumulative_amount'],2) ?></b></p>
									</td>
									
									<td class="text-center">
                                        <button class="btn btn-sm btn-outline-primary view_payment" type="button" data-id="<?php echo $row['id'] ?>">View</button>
                                        <a class="btn btn-sm btn-outline-secondary" href="javascript:void(0)" onclick="exportStatement('pdf', <?php echo $row['id']; ?>)">Export PDF</a>
                                        <a class="btn btn-sm btn-outline-success" href="javascript:void(0)" onclick="exportStatement('excel', <?php echo $row['id']; ?>)">Export Excel</a>
                                        <button class="btn btn-sm btn-outline-danger delete_tenant" type="button" data-id="<?php echo $row['id'] ?>">Delete</button>
                                    </td>

								</tr>
								<?php
								}
} else {
    // If the query fails, output the error
    echo "Error: " . $conn->error;
}
			
								?>
							</tbody>
						</table>
					</div>
				</div> 
			</div>
			<!-- Table Panel -->
		</div>
	</div>	

</div>
<style>
	
	td{
		vertical-align: middle !important;
	}
	td p{
		margin: unset
	}
	img{
		max-width:100px;
		max-height:150px;
	}
</style>
<script>
	$(document).ready(function(){
		$('table').dataTable()
	})
	
	$('#new_tenant').click(function(){
		uni_modal("New Tenant","manage_tenant.php","mid-large")
		
	})

	$('.view_payment').click(function(){
		uni_modal("Tenants Payments","view_payment.php?id="+$(this).attr('data-id'),"large")
		
	})
	$('.edit_tenant').click(function(){
		uni_modal("Manage Tenant Details","manage_tenant.php?id="+$(this).attr('data-id'),"mid-large")
		
	})
	$('.delete_tenant').click(function(){
		_conf("Are you sure to delete this Tenant?","delete_tenant",[$(this).attr('data-id')])
	})
	
	function delete_tenant($id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_tenant',
			method:'POST',
			data:{id:$id},
			success:function(resp){
				if(resp==1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					},1500)

				}
			}
		})
	}
  // Function to export statement (PDF or Excel) using AJAX
function exportStatement(format, tenant_id) {
    $.ajax({
        url: 'export_statement.php',
        type: 'POST',
        data: { format: format, tenant_id: tenant_id },
        success: function(response) {
            if (response.status == 'success') {
                if (format == 'pdf') {
                    // Open PDF in new tab
                    window.open(response.file_url);
                } else if (format == 'excel') {
                    // Redirect to Excel file download
                    window.location.href = response.file_url;
                }
            } else {
                alert('Failed to export statement.');
            }
        }
    });
}
</script>