<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Home || Happy Medias</title>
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
        <div class="no-bottom no-top" id="content" style="background-color: #232749">
            <div id="top"></div>
            <section style="background-color: #232749" id="section-hero" aria-label="section" class="no-top no-bottom vh-100" data-bgimage="url(images/background/bg-shape-1.jpg) bottom">
                <div class="v-center" style="background-color: #232749">
                    <div class="container" style="background-color: #232749">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="spacer-single"></div>
                                <h6 class="wow fadeInUp" data-wow-delay=".5s"><span class="text-uppercase id-color-2">Happy Medias</span></h6>
                                <div class="spacer-10"></div>
                                <h1 class="wow fadeInUp" data-wow-delay=".75s">Explore your way to the perfect idea.</h1>
                                <p class="wow fadeInUp lead" data-wow-delay="1s">
                                Unit of data stored on a digital ledger, called a blockchain, that certifies a digital asset to be unique and therefore not interchangeable</p>
                                <div class="spacer-10"></div>
                                <a href="explore.php" class="btn-main wow fadeInUp lead" data-wow-delay="1.25s">Explore Our Services</a>
                                <div class="mb-sm-30"></div>
                            </div>
                            <div class="col-md-6 xs-hide">
                                <img src="images/misc/nft.png" class="lazy img-fluid wow fadeIn" data-wow-delay="1.25s" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </section>
			<section id="section-category" class="no-top">
				<div class="container">
					<div class="row">
						<div class="col-lg-12">
							<div class="text-center">
								<h2>Browse by category</h2>
								<div class="small-border bg-color-2"></div>
							</div>
						</div>

						<?php
						$iconMap = [
							'Graphic Design' => 'fa-paint-brush',           // FA5+
							'Photography' => 'fa-camera-retro',             // FA4
							'Videography' => 'fa-film',                     // Alternative to fa-video
							'Printing' => 'fa-print',                       // FA4
							'Web Design' => 'fa-desktop',                   // Alternative to fa-laptop-code
							'Social Media Management' => 'fa-share-alt'     // FA4
						];


						try {
							$stmt = $conn->prepare("SELECT name, id FROM categories ORDER BY name ASC");
							$stmt->execute();
							$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

							$delay = 0.1;
							foreach ($categories as $category) {
								$name = $category['name'];
								$id = $category['id'];
								$icon = isset($iconMap[$name]) ? $iconMap[$name] : 'fa-folder'; // fallback icon

								echo "
								<div class='col-md-2 col-sm-4 col-6 mb-sm-30 wow fadeInRight' data-wow-delay='{$delay}s'>
									<a href='explore.php?id=$id' class='icon-box style-2 rounded'>
										<i class='fa $icon'></i>
										<span>$name</span>
									</a>
								</div>";

								$delay += 0.1;
							}

							if (empty($categories)) {
								echo "<div class='col-12 text-center'><p>No categories found.</p></div>";
							}

						} catch (PDOException $e) {
							echo "<div class='col-12 text-danger'>Error fetching categories: " . $e->getMessage() . "</div>";
						}
						?>
					</div>
				</div>
			</section>



            <!--The 3 block 
            <section id="section-intro" class="no-top no-bottom">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-4 col-md-6 mb-sm-30">
                            <div class="feature-box f-boxed style-3">
                                <i class="wow fadeInUp bg-color-2 i-boxed icon_wallet"></i>
                                <div class="text">
                                    <h4 class="wow fadeInUp">Set up your wallet</h4>
                                    <p class="wow fadeInUp" data-wow-delay=".25s">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem.</p>
                                </div>
                                <i class="wm icon_wallet"></i>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-sm-30">
                            <div class="feature-box f-boxed style-3">
                                <i class="wow fadeInUp bg-color-2 i-boxed icon_cloud-upload_alt"></i>
                                <div class="text">
                                    <h4 class="wow fadeInUp">Add your NFT's</h4>
                                    <p class="wow fadeInUp" data-wow-delay=".25s">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem.</p>
                                </div>
                                <i class="wm icon_cloud-upload_alt"></i>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6 mb-sm-30">
                            <div class="feature-box f-boxed style-3">
                                <i class="wow fadeInUp bg-color-2 i-boxed icon_tags_alt"></i>
                                <div class="text">
                                    <h4 class="wow fadeInUp">Sell your NFT's</h4>
                                    <p class="wow fadeInUp" data-wow-delay=".25s">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem.</p>
                                </div>
                                <i class="wm icon_tags_alt"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </section>  
            The 3 block -->          

            <section id="section-collections" class="no-bottom" style = "margin-top:-100px">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="text-center">
                                <h2>Hot Designers</h2>
                                <div class="small-border bg-color-2"></div>
                            </div>
                        </div>
						<?php
						
						$sql = "
								SELECT d.id, d.name, d.profile_picture, COUNT(ec.id) AS click_count
								FROM designers d
								LEFT JOIN email_clicks ec ON d.id = ec.designer_id
								GROUP BY d.id, d.name, d.profile_picture
								ORDER BY click_count DESC
								LIMIT 6
							";

							$stmt = $conn->prepare($sql);
							$stmt->execute();
							$topDesigners = $stmt->fetchAll(PDO::FETCH_ASSOC);

						
						?>
                       <div id="collection-carousel" class="owl-carousel wow fadeIn">
						<?php foreach ($topDesigners as $designer): ?>
							<div class="nft_coll">
								<div class="nft__item_wrap">
									<a href="collection.php?designer_id=<?php echo $designer['id']; ?>">
										<img src="<?php echo $designer['profile_picture'] ?: 'images/default-designer.jpg'; ?>" class="lazy nft__item_preview lazy portrait" alt="">
									</a>
								</div>
								<div class="nft_coll_pp">
									<a href="collection.php?designer_id=<?php echo $designer['id']; ?>">
										<img class="lazy pp-coll" class="lazy nft__item_preview" src="<?php echo $designer['profile_picture'] ?: 'images/default-avatar.jpg'; ?>" alt="">
									</a>
									<i class="fa fa-check"></i>
								</div>
								<div class="nft_coll_info">
									<a href="collection.php?designer_id=<?php echo $designer['id']; ?>">
										<h4><?php echo htmlspecialchars($designer['name']); ?></h4>
									</a>
									<span><?php echo $designer['click_count']; ?> Engagement</span>
								</div>
							</div>
						<?php endforeach; ?>

                               
                                
                        </div>
                    </div>


                    
                    </div>
                </section>

                <section id="section-items" class="no-bottom">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="text-center">
                                    <h2>New Items</h2>
                                    <div class="small-border bg-color-2"></div>
                                </div>
                            </div>
                            <?php
							// Include database connection
							// include('connect_fl.php');

							// Fetch media and designer info with JOIN
							$query = "SELECT 
										media.*, 
										designers.name AS designer_name, 
										designers.profile_picture AS designer_picture
									  FROM media
									  INNER JOIN designers ON media.designer_id = designers.id
									  ORDER BY media.uploaded_at DESC";

							$stmt = $conn->prepare($query);
							$stmt->execute();
							$mediaItems = $stmt->fetchAll(PDO::FETCH_ASSOC);
							
							
							?>
							
							<div id="items-carousel" class="owl-carousel wow fadeIn">

								<?php foreach ($mediaItems as $item): ?>
									<div class="d-item">
										<div class="nft__item">
											
											

											<!-- Designer Profile Picture -->
											<div class="author_list_pp">
												<a href="author.php?id=<?php echo $item['designer_id']; ?>" data-bs-toggle="tooltip" data-bs-placement="top" title="Creator: <?php echo htmlspecialchars($item['designer_name']); ?>">
													<img class="lazy" src="<?php echo htmlspecialchars($item['designer_picture']); ?>" alt="<?php echo htmlspecialchars($item['designer_name']); ?>">
													<i class="fa fa-check"></i>
												</a>
											</div>

											<!-- Media Item Image/Video -->
											
											<div class="nft__item_wrap">
											<?php if (isset($_SESSION['username'])) { ?>
											<div class="nft__item_extra">
												<div class="nft__item_buttons">
													<button onclick="location.href='add_design.php?media_id=<?php echo $item['id']; ?>&edit=true'">Edit</button>
													<form action="delete-item.php" method="post" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this item?');">
														<input type="hidden" name="id" value="<?php echo $item['id']; ?>">
														<button type="submit" class="btn btn-danger btn-sm">Delete</button>
													</form>

												</div>
											</div>
											<?php } ?>

												<a href="item-details.php?id=<?= $item['id'] ?>&designer_id=<?= $item['designer_id'] ?>">
													<div class="d-placeholder"></div>
													<?php if ($item['file_type'] == 'image'): ?>
														<img src="<?php echo htmlspecialchars($item['file_path']); ?>" class="lazy nft__item_preview" alt="<?php echo htmlspecialchars($item['title']); ?>">
													<?php elseif ($item['file_type'] == 'video'): ?>
														<video class="lazy nft__item_preview" controls>
															<source src="<?php echo htmlspecialchars($item['file_path']); ?>" type="video/mp4">
															Your browser does not support the video tag.
														</video>
													<?php endif; ?>
												</a>
											</div>

											<!-- Media Item Info -->
											<div class="nft__item_info">
												<a href="item-details.php?id=<?= $item['id']; ?>&designer_id=<?= $item['designer_id']; ?>">View Item</a>

													<h4><?php echo htmlspecialchars($item['title']); ?></h4>
												</a>
												<div class="nft__item_click">
													<span></span>
												</div>
												<div class="nft__item_price">
													<!-- Hardcoded price + editions example, you can customize -->
													<?php echo htmlspecialchars($item['description']); ?>
												</div>
												<div class="nft__item_action">
													<a href="mailto:"
													   onclick="recordClick(<?php echo $item['designer_id']; ?>)">
														<i class="fa fa-envelope"></i> Email
													</a>
												</div>

												<?php
												
												// Fetch likes per media item into an associative array
												$likesQuery = "SELECT media_id, COUNT(*) as like_count FROM likes GROUP BY media_id";
												$likesStmt = $conn->prepare($likesQuery);
												$likesStmt->execute();
												$likesResults = $likesStmt->fetchAll(PDO::FETCH_ASSOC);

												// Map likes to media_id
												$likeCounts = [];
												foreach ($likesResults as $like) {
													$likeCounts[$like['media_id']] = $like['like_count'];
												}
												// Fetch view counts
												$viewQuery = "SELECT media_id, COUNT(*) as view_count FROM viewers GROUP BY media_id";
												$viewStmt = $conn->prepare($viewQuery);
												$viewStmt->execute();
												$viewResults = $viewStmt->fetchAll(PDO::FETCH_ASSOC);
												$viewCounts = [];
												foreach ($viewResults as $view) {
													$viewCounts[$view['media_id']] = $view['view_count'];
												}
												
												?>
												
												<div class="nft__item_views" style="color: #ddd; font-size: 14px;">
													<i class="fa fa-eye" style="cursor:pointer;"></i>
													<span id="view-count-<?php echo $item['id']; ?>">
													<?php echo $viewCounts[$item['id']] ?? 0; ?></span>
												</div>
												<div class="nft__item_like">
													<!-- Pass media id to JS likeMedia function -->
													<i class="fa fa-heart" style="cursor:pointer;" onclick="likeMedia(<?php echo $item['id']; ?>, <?php echo $item['designer_id']; ?>)"></i>

													<span id="like-count-<?php echo $item['id']; ?>">
														<?php echo $likeCounts[$item['id']] ?? 0; ?>
													</span>
												</div>
												
                            
											</div> 
										</div>
									</div>
								<?php endforeach; ?>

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

    <!-- COOKIES NOTICE  -->
    <script src="js/cookit.js"></script>
	<!-- jQuery UI script -->

     <script>
      $(document).ready(function() {
        $.cookit({
          backgroundColor: '#EEEEEE',
          messageColor: '#333333',
          linkColor: '#403f83',
          buttonColor: '#403f83',
          messageText: "This website uses cookies to ensure you get the best experience on our website.",
          linkText: "Learn more",
          linkUrl: "index.php",
          buttonText: "I accept",
        });
      });
		function recordClick(designerId) {
			fetch('record_click.php', {
				method: 'POST',
				headers: {
					'Content-Type': 'application/x-www-form-urlencoded'
				},
				body: 'designer_id=' + encodeURIComponent(designerId)
			});
		}


    </script>
	<script>
function likeMedia(mediaId, designerId) {
    fetch('like_handler.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'media_id=' + encodeURIComponent(mediaId) + 
              '&designer_id=' + encodeURIComponent(designerId)
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            const likeCountElement = document.getElementById('like-count-' + mediaId);
            likeCountElement.textContent = data.like_count;
        } else {
            //alert(data.message || 'Could not register like.');
        }
    })
    .catch(error => {
        console.error('Like error:', error);
        //alert('Error liking media.');
    });
}

</script>




</body>

</html>