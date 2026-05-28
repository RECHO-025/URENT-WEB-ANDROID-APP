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
						<b>List of Tenant</b>
						<span class="float:right"><a class="btn btn-primary btn-block btn-sm col-sm-2 float-right" href="javascript:void(0)" id="new_tenant">
					<i class="fa fa-plus"></i> New Tenant
				</a></span>
					</div>
					<div class="card-body">
						<table class="table table-condensed table-bordered table-hover">
							<thead>
								<tr>
									<th class="text-center">#</th>
									<th class="">Name</th>
									<th class="">House Rented</th>
									
									<th class="text-center">Action</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$i = 1;
								$tenant = $conn->query("SELECT hr.ID AS rent_id,hr.tenant_id,hr.house_id,hr.date_in,CONCAT(t.firstname, ' ', 
								t.middlename, ' ', t.lastname) AS name,t.email,t.contact FROM house_renting hr JOIN 
								tenants t ON hr.tenant_id = t.id");
								while($row=$tenant->fetch_assoc()):
									
									/*$months = abs(strtotime(date('Y-m-d')." 23:59:59") - s									
									
									$paid = $conn->query("SELECT SUM(amount) as paid FROM payments where tenant_id =".$row['id']);
trtotime($row['date_in']." 23:59:59"));
									$months = floor(($months) / (30*60*60*24));
									$payable = $row['price'] * $months;
									$last_payment = $conn->query("SELECT * FROM payments where tenant_id =".$row['id']." order by unix_timestamp(date_created) desc limit 1");
									$paid = $paid->num_rows > 0 ? $paid->fetch_array()['paid'] : 0;
									$last_payment = $last_payment->num_rows > 0 ? date("M d, Y",strtotime($last_payment->fetch_array()['date_created'])) : 'N/A';
									$outstanding = $payable - $paid;*/
								?>
								<tr>
									<td class="text-center"><?php echo $i++ ?></td>
									<td>
										<?php echo ucwords($row['name']) ?>
									</td>
									<td class="">
										 <p> <b> Price: <?php
										 $year = date('Y');
										$month = date('F');
										$houseid = $row['house_id']; 

										$IDD = $conn->query("SELECT price FROM house_data WHERE house_id = '$houseid' AND month = '$month' AND year = '$year'");

											if ($IDD && $IDD->num_rows > 0) {
    											$row1 = $IDD->fetch_assoc();
    													$price = $row1['price'];
														echo number_format($price);
												} else {
    											echo "Price not found.";
													}
										 ?> </b><br>
										 <br><b>House Description: 
										 <?php
										   $IDD = $conn->query("SELECT *FROM houses WHERE id = '$houseid'");

											if ($IDD && $IDD->num_rows > 0) {
    											$row1 = $IDD->fetch_assoc();
    													$housenumber = $row1['house_no'];
														$category = $row1['category_id'];
														$description = $row1['description'];
														$status = $row1['status'];
   														 echo $housenumber;
														 ?>
														  <br/> 
														  <?php 
														  
														  //echo $category;
														  
														     ?>
															 <br /> 
															 <?php 
														  
														  echo $description;
														  
														     ?>
															<br/> 
															
															 <?php 
														  
														 // echo $status;
														  
														     ?>
															<br/> 
															 
														 <?php
												} else {
    											echo "House Data not found.";
													}
										 
										 
										 ?>
										 </b></p>
									</td>
									<td class="text-center">
										<button class="btn btn-sm btn-outline-primary view_payment" type="button" data-id="<?php echo $row['rent_id']; ?>" >View</button>
										<button class="btn btn-sm btn-outline-primary edit_tenant" type="button" data-id="<?php echo $row['rent_id'];?>" >Edit</button>
										<button class="btn btn-sm btn-outline-danger delete_tenant" type="button" data-rent_id="<?php echo $row['rent_id']; ?>">Delete</button>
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
		_conf("Are you sure to delete this Tenant?","delete_tenant",[$(this).attr('data-rent_id')])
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