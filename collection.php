<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Outhor Collections || Happy Medias</title>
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
            <section id="profile_banner" aria-label="section" class="text-light" data-bgimage="url(images/background/4.jpg) top">
                    
            </section>
            <!-- section close -->
            <?php

				// Get designer ID from URL
				if (isset($_GET['designer_id'])) {
					$designer_id = (int)$_GET['designer_id'];

					// Fetch designer info from the database
					$stmt = $conn->prepare("SELECT * FROM designers WHERE id = :id");
					$stmt->bindParam(':id', $designer_id, PDO::PARAM_INT);
					$stmt->execute();
					$designer = $stmt->fetch(PDO::FETCH_ASSOC);

					if (!$designer) {
						die("Designer not found.");
					}
				} else {
					die("Designer ID is not set.");
				}
				?>


            <section aria-label="section" class="d_coll no-top">
                <div class="container">
					<div class="row">
					    <div class="col-md-12">
						<div class="d_profile">
							<div class="profile_avatar">
								<div class="d_profile_img">
									<img src="<?php echo !empty($designer['profile_picture']) ? $designer['profile_picture'] : 'images/author/default.jpg'; ?>" alt="">
									<i class="fa fa-check"></i>
								</div>
								
								<div class="profile_name">
									<h4>
										<?php echo htmlspecialchars($designer['name']); ?>
										<div class="clearfix"></div>
										<span class="profile_wallet"><?php echo htmlspecialchars($designer['email']); ?></span><br>
										<span class="profile_wallet"><?php echo htmlspecialchars($designer['phone_number']); ?></span><br>
										<span class="profile_wallet">Experience: <?php echo (int)$designer['years_of_experience']; ?> years</span>
										
									</h4>
								</div>
							</div>
						</div>
					</div>
					
					<?php
					
					// Get designer_id from URL
					$designer_id = isset($_GET['designer_id']) ? (int)$_GET['designer_id'] : 0;

					// Fetch unique categories the designer has media in
					$stmt = $conn->prepare("
						SELECT c.id, c.name 
						FROM categories c
						INNER JOIN media m ON c.id = m.category_id
						WHERE m.designer_id = :designer_id
						GROUP BY c.id
					");
					$stmt->execute(['designer_id' => $designer_id]);
					$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

					$mediaByCategory = [];

					foreach ($categories as $category) {
						$stmt = $conn->prepare("SELECT * FROM media WHERE designer_id = :designer_id AND category_id = :category_id");
						$stmt->execute([
							'designer_id' => $designer_id,
							'category_id' => $category['id']
						]);
						$mediaByCategory[$category['id']] = $stmt->fetchAll(PDO::FETCH_ASSOC);
					}
?>

                        <div class="col-md-12">
							<div class="de_tab tab_simple">
								
								<!-- Tabs -->
								<ul class="de_nav">
									<?php foreach ($categories as $index => $category): ?>
										<li class="<?= $index === 0 ? 'active' : '' ?>">
											<span><?= htmlspecialchars($category['name']) ?></span>
										</li>
									<?php endforeach; ?>
								</ul>

								<!-- Tab Content -->
								<div class="de_tab_content">
									<?php foreach ($categories as $index => $category): ?>
										<div class="tab-<?= $index + 1 ?> <?= $index === 0 ? '' : 'hide' ?>">
											<div class="row">
												<?php foreach ($mediaByCategory[$category['id']] as $media): ?>
													<div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
														<div class="nft__item">
															<div class="author_list_pp">
																<a href="#">                                    
																	<img class="lazy" src="images/author/default.jpg" alt="">
																	<i class="fa fa-check"></i>
																</a>
															</div>
															<div class="nft__item_wrap">
																<a href="item-details.php?id=<?= $media['id'] ?>&designer_id=<?= $designer_id ?>">
																	<?php if ($media['file_type'] === 'image'): ?>
																		<img src="<?= htmlspecialchars($media['file_path']) ?>" class="lazy nft__item_preview" alt="">
																	<?php else: ?>
																		<video src="<?= htmlspecialchars($media['file_path']) ?>" class="lazy nft__item_preview" controls></video>
																	<?php endif; ?>
																</a>
															</div>
															<div class="nft__item_info">
																<a href="item-details.php?id=<?= $media['id'] ?>&designer_id=<?= $designer_id ?>">
																	<h4><?= htmlspecialchars($media['title']) ?></h4>
																</a>
																<div class="nft__item_price">
																	<?= substr($media['description'], 0, 30) ?>...
																</div>
																<div class="nft__item_action">
																	<a href="#">View Details</a>
																</div>
															</div>
														</div>
													</div>
												<?php endforeach; ?>
											</div>
										</div>
									<?php endforeach; ?>
								</div>

							</div>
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

</body>

</html>