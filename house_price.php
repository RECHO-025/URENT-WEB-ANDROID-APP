<?php include('db_connect.php'); 

if(isset($_GET['id'])){
    $qry = $conn->query("SELECT * FROM wallet WHERE id=".$_GET['id']);
    
}

?>

<div class="container-fluid">
	<div class="col-lg-12">
		<div class="row">
			<!-- FORM Panel -->
			<div class="col-md-4">
				<form action="" id="managehouseprice">
					<div class="card">
						<div class="card-header">
							House Price Form
						</div>
						<div class="card-body">
							<input type="hidden" name="id">
							
							<div class="row">
								<!-- House Dropdown -->
								<div class="form-group col-md-6">
									<label class="control-label">House</label>
									<select name="house_id" class="form-control">
										<option value=""></option>
										<?php 
											$houses = $conn->query("SELECT id, house_no FROM houses ORDER BY house_no ASC");
											while($row = $houses->fetch_assoc()):
										?>
											<option value="<?php echo $row['id'] ?>"><?php echo $row['house_no'] ?></option>
										<?php endwhile; ?>
									</select>
								</div>
								<!-- Price Input -->
								<div class="form-group col-md-6">
									<label class="control-label">Price</label>
									<input type="number" class="form-control" name="price">
								</div>
							</div>

							<div class="row">
								<!-- Month Dropdown -->
								<div class="form-group col-md-6">
									<label class="control-label">Month</label>
									 <div>
        <input type="checkbox" name="month[]" value="January"> January
    </div>
    <div>
        <input type="checkbox" name="month[]" value="February"> February
    </div>
    <div>
        <input type="checkbox" name="month[]" value="March"> March
    </div>
    <div>
        <input type="checkbox" name="month[]" value="April"> April
    </div>
    <div>
        <input type="checkbox" name="month[]" value="May"> May
    </div>
    <div>
        <input type="checkbox" name="month[]" value="June"> June
    </div>
    <div>
        <input type="checkbox" name="month[]" value="July"> July
    </div>
    <div>
        <input type="checkbox" name="month[]" value="August"> August
    </div>
    <div>
        <input type="checkbox" name="month[]" value="September"> September
    </div>
    <div>
        <input type="checkbox" name="month[]" value="October"> October
    </div>
    <div>
        <input type="checkbox" name="month[]" value="November"> November
    </div>
    <div>
        <input type="checkbox" name="month[]" value="December"> December
    </div>
								</div>
								<!-- Year Dropdown -->
								<div class="form-group col-md-6">
									<label class="control-label">Year</label>
									<select name="year" class="form-control">
										<option value="">Select Year</option>
										<?php
            							$currentYear = date("Y");
            							$endYear = 2034;  // Define the future year limit
            							for ($year = $currentYear; $year <= $endYear; $year++) {
               						 echo "<option value='$year'>$year</option>";
            							}
       								 ?>
									</select>
								</div>
							</div>
						</div>

						<div class="card-footer">
							<div class="row">
								<div class="col-md-12">
									<button class="btn btn-sm btn-primary col-sm" type="submit"> Save</button>
									<button class="btn btn-sm btn-default col-sm" type="reset"> Cancel</button> 
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
			<!-- FORM Panel -->

			<!-- Table Panel -->
			<div class="col-md-8">
				<div class="card">
					<div class="card-header">
						<b>House Prices</b>
					</div>
					<div class="card-body">
						<table class="table table-bordered table-hover">
							<thead>
								<tr>
									<th class="text-center">#</th>
									<th class="text-center">House</th>
									<th class="text-center">Price</th>
									<th class="text-center">Month</th>
									<th class="text-center">Year</th>
									<th class="text-center">Action</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$i = 1;
								$house_price = $conn->query("SELECT hd.*, h.house_no FROM house_data hd INNER JOIN houses h ON h.id = hd.house_id ORDER BY hd.id ASC");
								while($row = $house_price->fetch_assoc()):
								?>
								<tr>
									<td class="text-center"><?php echo $i++ ?></td>
									<td class=""><?php echo $row['house_no'] ?></td>
									<td class=""><?php echo number_format($row['price'],2) ?></td>
									<td class=""><?php echo $row['month'] ?></td>
									<td class=""><?php echo $row['year'] ?></td>
									<td class="text-center">
										<button class="btn btn-sm btn-primary edit_houseprice" type="button"data-price="<?php echo $row['price'] ?>">Edit</button>
										<button class="btn btn-sm btn-danger delete_houseprice" type="button">Delete</button>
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
	td {
		vertical-align: middle !important;
	}
</style>

<script>
	$('#managehouseprice').submit(function(e){
		e.preventDefault()
		start_load()
		$.ajax({
			url:'ajax.php?action=save_houseprice',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast("Data successfully added",'success')
					setTimeout(function(){
						location.reload()
					},1500)
				}
				else if(resp == 2){
					alert_toast("Data successfully updated",'success')
					setTimeout(function(){
						location.reload()
					},1500)
				}
			}
		})
	})

	$('.edit_houseprice').click(function(){
		start_load()
		var form = $('#manage-houseprice')
		form.get(0).reset()
		form.find("[name='price']").val($(this).attr('data-price'))
		end_load()
	})

	$('.delete_houseprice').click(function(){
		_conf("Are you sure to delete this record?","delete_houseprice",[$(this).attr('data-id')])
	})

	function delete_houseprice(id){
		start_load()
		$.ajax({
			url:'ajax.php?action=delete_houseprice',
			method:'POST',
			data:{id:id},
			success:function(resp){
				if(resp == 1){
					alert_toast("Data successfully deleted",'success')
					setTimeout(function(){
						location.reload()
					},1500)
				}
			}
		})
	}

	$('table').dataTable()
</script>
