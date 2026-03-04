
<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>item details</title>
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
	<style>
	.img-fluid {
    max-width: 70%;
    height: 50%;
}
	</style>
</head>


<body class="dark-scheme">
    <div id="wrapper">

            <!-- header begin -->
            <?php include("header.php"); ?>
            <!-- header close -->
			<?php
		// Include database connection
		 //include("connect_fl.php");
		// Get the item id from URL
		$mediaId = isset($_GET['id']) ? intval($_GET['id']) : 0;
		$ip = $_SERVER['REMOTE_ADDR'];
		$designerId = isset($_GET['designer_id']) ?? null;

		// Check if this IP has already viewed this media
		$checkView = $conn->prepare("SELECT id FROM viewers WHERE media_id = ? AND ip_address = ?");
		$checkView->execute([$mediaId, $ip]);

		if ($checkView->rowCount() === 0) {
			// Insert new view
			$insertView = $conn->prepare("INSERT INTO viewers (media_id, designer_id, ip_address) VALUES (?, ?, ?)");
			$insertView->execute([$mediaId, $designerId, $ip]);
		}
		if (isset($_GET['id'])) {
			$itemId = intval($_GET['id']); // Sanitize input

			// Fetch item using PDO
			$stmt = $conn->prepare("SELECT * FROM media WHERE id = ?");
			$stmt->execute([$itemId]);
			$item = $stmt->fetch(PDO::FETCH_ASSOC);

			if ($item) {
				// Fetch designer info
				$designerId = $item['designer_id'];
				$stmtDesigner = $conn->prepare("SELECT * FROM designers WHERE id = ?");
				$stmtDesigner->execute([$designerId]);
				$designer = $stmtDesigner->fetch(PDO::FETCH_ASSOC);
			} else {
				echo "Item not found.";
				exit;
			}
		} else {
			echo "No item ID provided.";
			exit;
		}
		?>
        <!-- content begin -->
        <div class="no-bottom no-top" id="content">
            <div id="top"></div>
            

            <section id="nft-item-details" aria-label="section" class="sm-mt-0">
				<div class="container">
					<div class="row g-5">
						<div class="col-md-6 text-center" id="image-wrappers">
							<div class="nft-image-wrapper">
								<img src="<?php echo htmlspecialchars($item['file_path']); ?>" class="img-fluid img-rounded mb-sm-30" alt="">
							</div>
						</div>

						<div class="col-md-6">
							<div class="item_info">
								
								<!----<div class="de_countdown" data-year="2024" data-month="12" data-day="16" data-hour="8"></div>------>

								<h2><?php echo htmlspecialchars($item['title']); ?></h2>

								<div class="item_info_counts">
									<div class="item_info_views">
									<?php
									
									// Fetch like counts per media
									$likesQuery = "SELECT media_id, COUNT(*) as like_count FROM likes GROUP BY media_id";
									$likesStmt = $conn->prepare($likesQuery);
									$likesStmt->execute();
									$likeCounts = [];
									foreach ($likesStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
										$likeCounts[$row['media_id']] = $row['like_count'];
									}

									// Fetch view counts per media
									$viewsQuery = "SELECT media_id, COUNT(*) as view_count FROM viewers GROUP BY media_id";
									$viewsStmt = $conn->prepare($viewsQuery);
									$viewsStmt->execute();
									$viewCounts = [];
									foreach ($viewsStmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
										$viewCounts[$row['media_id']] = $row['view_count'];
									}

									
									?>
										<i class="fa fa-eye"></i>
										<?php echo $viewCounts[$item['id']] ?? 0; ?>
									</div>
									<div class="item_info_like">
										<i class="fa fa-heart"></i>
										<?php echo $likeCounts[$item['id']] ?? 0; ?>
									</div>

								</div>

								<p><?php echo nl2br(htmlspecialchars($item['description'])); ?></p>

								<div class="d-flex flex-row">
									<div class="mr40">
										<h6>Creator</h6>
										<div class="item_author">                                    
											<div class="author_list_pp">
												<a href="author.php?id=<?php echo $designer['id']; ?>">
													<img class="lazy" src="<?php echo htmlspecialchars($designer['profile_picture']); ?>" alt="">
													<i class="fa fa-check"></i>
												</a>
											</div>                                    
											<div class="author_list_info">
												<a href="author.php?id=<?php echo $designer['id']; ?>">
													<?php echo htmlspecialchars($designer['name']); ?>
												</a>
											</div>
										</div>
									</div>
									<div>
									</div>
								</div>
								<!-- back_button.php -->
								<?php
									// Get previous URL from server
									$prevPage = $_SERVER['HTTP_REFERER'] ?? 'index.php'; // fallback to index.php
								?>

								<!-- HTML Button -->
								<form action="<?php echo htmlspecialchars($prevPage); ?>" method="get">
									<button type="submit" style="margin-top:90px">← Back to Previous page</button>
								</form>


							</div>    
						</div>
					</div>
				</div>
			</section>
			<?php
				$mediaId = intval($_GET['id']);

				// Get the category_id of this media item
				$query = "SELECT category_id FROM media WHERE id = ?";
				$stmt = $conn->prepare($query);
				$stmt->execute([$mediaId]);
				$media = $stmt->fetch(PDO::FETCH_ASSOC);

				$categoryId = $media['category_id'] ?? null;

				if ($categoryId !== null) {
					// Fetch other media from the same category
					$query = "
						SELECT m.*, d.name AS designer_name, d.profile_picture
						FROM media m
						JOIN designers d ON m.designer_id = d.id
						WHERE m.category_id = ? AND m.id != ?
						ORDER BY m.uploaded_at DESC
					";
					$stmt = $conn->prepare($query);
					$stmt->execute([$categoryId, $mediaId]);
					$relatedMedia = $stmt->fetchAll(PDO::FETCH_ASSOC);
				}

			?>
			<section id="section-collections" class="no-bottom">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="text-center">
                                <h2>Other Designs </h2>
                                <div class="small-border bg-color-2"></div>
                            </div>
                        </div>
                       <div id="collection-carousel" class="owl-carousel wow fadeIn">

						<?php if (!empty($relatedMedia)): ?>
							<?php foreach ($relatedMedia as $row): ?>
								<div class="nft_coll">
									<div class="nft_wrap">
										<a href="media-details.php?id=<?php echo $row['id']; ?>">
											<img src="<?php echo htmlspecialchars($row['file_path']); ?>" class="lazy img-fluid" alt="">
										</a>
									</div>
									<div class="nft_coll_pp">
										<a href="designer.php?id=<?php echo $row['designer_id']; ?>">
											<img class="lazy pp-coll" src="<?php echo htmlspecialchars($row['profile_picture']); ?>" alt="">
										</a>
										<i class="fa fa-check"></i>
									</div>
									<div class="nft_coll_info">
										<a href="media-details.php?id=<?php echo $row['id']; ?>">
											<h4><?php echo htmlspecialchars($row['title']); ?></h4>
										</a>
										<span><?php echo htmlspecialchars($row['designer_name']); ?></span>
									</div>
								</div>
							<?php endforeach; ?>
						<?php endif; ?>


                               
                                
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
	<script src="jquery.min.js"></script>
<script src="owl.carousel.min.js"></script>

<script>
$(document).ready(function(){
  $("#collection-carousel").owlCarousel({
    items: 3,
    loop: true,
    margin: 20,
    nav: true,
    autoplay: true,
    autoplayTimeout: 3000,
    responsive:{
        0:{items:1},
        600:{items:2},
        1000:{items:3}
    }
  });
});
</script>

</body>

</html>