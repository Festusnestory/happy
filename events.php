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

<body class="dark-scheme">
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
									<h1>Events</h1>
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
								<?php if (isset($_SESSION['username'])) { ?>
								<a href="add_events.php" class="btn btn-info">Add Event</a>
								<?php } ?>
                            </div>

							<?php
						//include("connect_fl.php");
							?>

							<table class="table de-table table-rank">
								<thead>
									<tr>
										<th scope="col">Event Name</th>
										<th scope="col">Description</th>
										<th scope="col">Event Date</th>
										<th scope="col">Event Time</th>
										<th scope="col">Location</th>
										<th scope="col">Organizer</th>
										<?php if (isset($_SESSION['username'])) { ?>
										<th scope="col">Created on</th>
										<th scope="col">Updated on</th>
										<th scope="col">Actions</th>
										<?php } ?>
									</tr>
								</thead>
								<tbody>
									<?php

									$sql = "
											SELECT * FROM events 
											WHERE event_date > CURDATE()
											   OR (event_date = CURDATE() AND (event_time IS NULL OR event_time >= CURTIME()))
											ORDER BY event_date ASC, event_time ASC
											";

									$result = $conn->query($sql);

									if ($result->rowCount() > 0) {
										while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
											echo '<tr>';
											echo '<td>' . htmlspecialchars($row['name']) . '</td>';
											echo '<td>' . (empty($row['description']) ? 'No description available' : htmlspecialchars($row['description'])) . '</td>';
											echo '<td>' . $row['event_date'] . '</td>';
											echo '<td>' . ($row['event_time'] ?? 'N/A') . '</td>';
											echo '<td>' . ($row['location'] ?? 'N/A') . '</td>';
											echo '<td>' . ($row['organizer'] ?? 'N/A') . '</td>';
											if (isset($_SESSION['username']))
											{
											echo '<td>' . $row['created_at'] . '</td>';
											echo '<td>' . ($row['updated_at'] ?? '-') . '</td>';
											
											echo '<td>';
											echo '<a href="edit_event.php?id=' . $row['id'] . '" class="btn btn-primary btn-sm">Edit</a> ';
											echo '<a href="delete_event.php?id=' . $row['id'] . '" class="btn btn-danger btn-sm" onclick="return confirm(\'Are you sure you want to delete this event?\')">Delete</a>';
											echo '</td>';
											}
											echo '</tr>';
										}
									} else {
										echo '<tr><td colspan="9">No events found</td></tr>';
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