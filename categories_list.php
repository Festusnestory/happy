
<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Categories || Happy Medias</title>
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
								
								<?php if (isset($_GET['deleted']) && $_GET['deleted'] === 'true'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Category and its subcategories have been deleted successfully.
    </div>
<?php endif; ?>

<?php if (isset($_GET['updated']) && $_GET['updated'] === 'true'): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        Category and its subcategories have been updated successfully.
    </div>
<?php endif; ?>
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
								<?php if (isset($_SESSION['username'])) { ?>
								<a href="categories.php" class="btn btn-info">Add Category</a>
								<?php } ?>
                            </div>

							<?php
						//include("connect_fl.php");
							// SQL query to select all categories
							$sql = "SELECT * FROM categories";
							$result = $conn->query($sql);
							?>

							<table class="table de-table table-rank">
								<thead>
									<tr>
										<th scope="col">Category name</th>
										<th scope="col">Description</th>
										<th scope="col">Created on</th>
										<th scope="col">Updated on</th>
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
											$category_name = $row['name'];
											$description = $row['description'];
											$created_at = $row['created_at'];
											$updated_at = $row['updated_at'];
											$category_id = $row['id'];
											echo '<tr>';
											echo '<td>' . $category_name . '</td>';
											echo '<td>' . (empty($row['description']) 
													? 'No description available' 
													: htmlspecialchars(strlen($row['description']) > 10 
														? substr($row['description'], 0, 10) . '...' 
														: $row['description'])) . '</td>';

											echo '<td>' . $created_at . '</td>';
											echo '<td>' . $updated_at . '</td>';
											echo '<td>';
											echo '<a href="categories.php?id=' . $category_id . '&edit=true" class="btn btn-primary btn-sm">Edit</a>';
											echo ' ';
											echo '<a href="delete_category.php?id=' . $category_id . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure you want to delete this category and all its subcategories?\')">Delete</a>';
											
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
<script>
    // Auto-dismiss alerts after 4 seconds
    setTimeout(function() {
        let alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            alert.classList.remove('show');
            alert.classList.add('fade');
            setTimeout(() => alert.remove(), 300); // remove after fade transition
        });
    }, 4000);
</script>

</body>

</html>