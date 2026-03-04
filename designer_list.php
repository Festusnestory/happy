<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Gigaland - NFT Marketplace Website Template</title>
    <link rel="icon" href="images/icon.png" type="image/gif" sizes="16x16">
    <meta content="text/html;charset=utf-8" http-equiv="Content-Type">
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <meta content="Gigaland - NFT Marketplace Website Template" name="description" />
    <meta content="" name="keywords" />
    <meta content="" name="author" />
    <!-- CSS Files
    ================================================== -->
    <link id="bootstrap" href="css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="css/plugins.css" rel="stylesheet" type="text/css" />    
    <link href="css/style.css" rel="stylesheet" type="text/css" />
    <!-- color scheme -->
    <link id="colors" href="css/colors/scheme-01.css" rel="stylesheet" type="text/css" />
    <link href="css/coloring.css" rel="stylesheet" type="text/css" />
</head>

<body>
    <div id="wrapper">

        <!-- header begin -->
        <?php include("header.php"); ?>
        <!-- header close -->
        <!-- content begin -->
        <div class="no-bottom no-top" id="content">
            <div id="top"></div>
            
            <!-- section begin -->
            <section id="subheader" class="text-light" data-bgimage="url(images/background/subheader.jpg) top">
                    <div class="center-y relative text-center">
                        <div class="container">
                            <div class="row">
                                
                                <div class="col-md-12 text-center">
									<h1>Categories</h1>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
            </section>
            <!-- section close -->
            

            <!-- section begin -->
            <section aria-label="section">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="items_filter text-center">

                                <!----<div id="filter_by_duration" class="">
                                    
                                    <ul>
                                        <li><span>Last 24 hours</span></li>
                                        <li class="active"><span>Last 7 days</span></li>
                                        <li><span>Last 30 days</span></li>
                                        <li><span>All time</span></li>
                                    </ul>
                                </div>----->

                                <!-----<div id="filter_by_category" class="dropdown">
                                    <a href="#" class="btn-selector">All categories</a>
                                    <ul>
                                        <li class="active"><span>All categories</span></li>
                                        <li><span>Art</span></li>
                                        <li><span>Music</span></li>
                                        <li><span>Domain Names</span></li>
                                        <li><span>Virtual World</span></li>
                                        <li><span>Trading Cards</span></li>
                                        <li><span>Collectibles</span></li>
                                        <li><span>Sports</span></li>
                                        <li><span>Utility</span></li>
                                    </ul>
                                </div>------>
								<a href="add_designers.php" class="btn btn-info">Add Designer</a>
                            </div>

							<?php
						//include("connect_fl.php");
							// SQL query to select all categories
							$sql = "SELECT * FROM designers";
							$result = $conn->query($sql);
							?>

							<table class="table de-table table-rank">
								<thead>
									<tr>
										<th scope="col">Designer name</th>
										<th scope="col">Contact no.</th>
										<th scope="col">Email</th>
										<th scope="col">Experince</th>
										<th scope="col">Created on</th>
										<th scope="col">Actions</th>
									</tr>
								</thead>
								<tbody>
									<?php
									// Check if there are any categories in the database
									if ($result->rowCount() > 0) {
										// Output data for each row
										while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
											// Fetch the category details
											$designer_name = $row['name'];
											$years_of_experience = $row['years_of_experience'];
											$created_at = $row['created_at'];
											$email = $row['email'];
											$phone_number = $row['phone_number'];
											$category_id = $row['id'];

											echo '<tr>';
											echo '<td>' . $designer_name . '</td>';
											echo '<td>' . $phone_number . '</td>';
											echo '<td>' . $email . '</td>';
											echo '<td>' . (empty($years_of_experience) ? 'No experince available' : $years_of_experience) . '</td>';
											echo '<td>' . $created_at . '</td>';
											echo '<td>';
											echo '<a href="add_designers.php?id=' . $category_id . '&edit=true" class="btn btn-primary btn-sm">Edit</a>';
											echo ' ';
											echo '<a href="delete_category.php?id=' . $category_id . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure you want to delete this designer?\')">Delete</a>';
											echo '</td>';
											echo '</tr>';
										}
									} else {
										echo '<tr><td colspan="5">No categories found</td></tr>';
									}
									?>
								</tbody>
							</table>





                            <div class="spacer-double"></div>
                                  
                        </div>
                    </div>
                </div>
            </section>

        </div>
        <!-- content close -->

        <a href="#" id="back-to-top"></a>
        
        <!-- footer begin -->
        <?php include("footer.php"); ?>
        <!-- footer close -->
        
    </div>
    
    <!-- Javascript Files
    ================================================== -->
    <script src="js/plugins.js"></script>
    <script src="js/designesia.js"></script>
<script>
$(document).ready(function() {
    $('#categoriesTable').DataTable({
        "paging": true,
        "searching": true,
        "ordering": true,
        "info": true,
        "autoWidth": false
    });
});
</script>

</body>

</html>