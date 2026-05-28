<?php include 'db_connect.php' ?>
<style>
   span.float-right.summary_icon {
    font-size: 3rem;
    position: absolute;
    right: 1rem;
    top: 0;
}
.imgs{
		margin: .5em;
		max-width: calc(100%);
		max-height: calc(100%);
	}
	.imgs img{
		max-width: calc(100%);
		max-height: calc(100%);
		cursor: pointer;
	}
	#imagesCarousel,#imagesCarousel .carousel-inner,#imagesCarousel .carousel-item{
		height: 60vh !important;background: black;
	}
	#imagesCarousel .carousel-item.active{
		display: flex !important;
	}
	#imagesCarousel .carousel-item-next{
		display: flex !important;
	}
	#imagesCarousel .carousel-item img{
		margin: auto;
	}
	#imagesCarousel img{
		width: auto!important;
		height: auto!important;
		max-height: calc(100%)!important;
		max-width: calc(100%)!important;
	}
</style>

<p> Houses Graphical Over View </p> 

<table class="table table-condensed table-bordered table-hover">

<?php 
$i = 1;
$tenant = $conn->query("SELECT 
    CONCAT(tenants.firstname, ' ', tenants.middlename, ' ', tenants.lastname) AS name,
    tenants.email,
    tenants.contact,
    house_renting.date_in,
    houses.house_no,
    houses.category_id,
    houses.Description,
    houses.status
FROM 
    tenants
JOIN 
    house_renting ON tenants.id = house_renting.tenant_id
JOIN 
    houses ON house_renting.ID = houses.id
");

if ($tenant) {
    $tenantData = [];
    
    // Collect tenant data
    while ($row = $tenant->fetch_assoc()) {
        $tenantData[] = $row;
    }
    
    // Group tenants by category and create rows of 5 tenants each
    $groupedData = [];
    foreach ($tenantData as $data) {
        $categoryId = $data['category_id'];
        if (!isset($groupedData[$categoryId])) {
            $groupedData[$categoryId] = [];
        }
        $groupedData[$categoryId][] = $data;
    }
    
    foreach ($groupedData as $categoryId => $tenants) {
        $rows = array_chunk($tenants, 5);
        foreach ($rows as $row) {
            echo '<tr>';
            foreach ($row as $tenant) {
                $color = $tenant['status'] == 1 ? '#00FF00' : '#FF0000'; // Green if status is 1, else Red
                echo '<td bgcolor="' . $color . '">';
                echo $tenant['house_no'] . ' - ' . $tenant['name'];
                echo '</td>';
            }
            echo '</tr>';
        }
    }
}
?>
</table>




