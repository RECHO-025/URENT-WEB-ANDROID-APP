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
						<b>Invoice Payment</b>
						<span class="float:right"><a class="btn btn-primary btn-block btn-sm col-sm-2 float-right" href="javascript:void(0)" id="generateInvoice">
					<i class="fa fa-plus"></i> Generate Invoice(s)
				</a></span>
					</div>
					<div class="card-body">
						<table class="table table-condensed table-bordered table-hover">
							<thead>
								<tr>
									<th class="text-center">#</th>
									<th class="">Invoice</th>
									<th class="">Amount</th>
                                    <th class="">Month</th>
									<th class="">Year</th>
									<th class="">Date of creation</th>
									<th class="">Status</th>				
									<th class="text-center">Action</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$i = 1;
								$tenant = $conn->query("SELECT p.id AS 				 
												payment_id,p.tenant_id,p.amount,p.InvoiceType,p.Year,p.Month,p.date_created,p.pay_status, 
												hr.house_id
												FROM 
    											payments p
												JOIN 
												house_renting hr ON p.tenant_id = hr.tenant_id");
								
								while($row=$tenant->fetch_assoc()):
									$amount = $row['amount'];
									$invoice = $row['InvoiceType'];
									$months = $row['Month'];
									$year = $row['Year'];
									$created_date = $row['date_created'];
									$status = $row['pay_status'];
									$houseid = $row['house_id'];
								?>
								<tr>
									<td class="text-center"><?php echo $i++ ?></td>
									<td class="">
									<?php  echo $invoice ;  
									echo "\n";
									
									$IDD = $conn->query("SELECT *FROM houses WHERE id = '$houseid'");

											if ($IDD && $IDD->num_rows > 0) {
    											$row1 = $IDD->fetch_assoc();
    													$housenumber = $row1['house_no'];
														$category = $row1['category_id'];
														$description = $row1['description'];
														$status1 = $row1['status'];
   														 echo $housenumber;
														 ?>
														  <br /> 
														  <?php 
														  
														  echo $category;
														  
														     ?>
															 <br /> 
															 <?php 
														  
														  echo $description;
														  
														     ?>
															<br/> 
															
															 <?php 
														  
														  echo $status1;
														  
														     ?>
															 
															 <?php
												} else {
    											echo "House Data not found.";
													}
										 
										 
										 ?>
															<br/> 
									</td>
									<td class="">
									<?php echo $amount;   ?>
									</td>
                                    <td class="">
									
									<?php echo $months;   ?>
									
									</td>
                                    <td class="">
									<?php echo $year;   ?>
									
									</td>
                                    <td class="">
									<?php echo $created_date;   ?>
									
									</td>
                                    <td class="">
									<?php
									if($status == 1)
									   {
									   echo "Paid";
									    }
										else {
										
										 echo "Not paid";
										} 
									   ?>
									</td>
                                   
									<td class="text-center">
										<button class="btn btn-sm btn-outline-primary view_payment" type="button">Pay</button>
										<button class="btn btn-sm btn-outline-primary edit_tenant" type="button">Edit</button>
										<button class="btn btn-sm btn-outline-danger delete_tenant" type="button">Delete</button>
									</td>
								</tr>
								
								<?php endwhile; ?>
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
		max-height: 150px;
	}
</style> 
<script>
	$(document).ready(function(){
		$('table').dataTable()
	})
	
	$('#new_invoice').click(function(){
		uni_modal("New Tenant","manage_invoice.php","mid-large")
		
	})
	
	$('#generateInvoice').click(function(){
		uni_modal("Invoice Generation Process","Generate_invoice.php","mid-large")
		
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
</script>