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
            <section id="profile_banner" aria-label="section" class="text-light" data-bgimage="url(images/author_single/author_banner.jpg) top">
                    
            </section>
            <!-- section close -->
            <?php
			// Connect to your database
			//include 'config.php'; // This is your PDO connection

			if (isset($_GET['id'])) {
				$authorId = intval($_GET['id']); // Sanitize input

				// 1. Fetch author info
				$stmt = $conn->prepare("SELECT * FROM designers WHERE id = ?");
				$stmt->execute([$authorId]);
				$author = $stmt->fetch(PDO::FETCH_ASSOC);

				if (!$author) {
					echo "Author not found.";
					exit;
				}

				// 2. Fetch all items by this author
				$stmtItems = $conn->prepare("SELECT * FROM media WHERE designer_id = ?");
				$stmtItems->execute([$authorId]);
				$items = $stmtItems->fetchAll(PDO::FETCH_ASSOC);

			} else {
				echo "No author ID provided.";
				exit;
			}
			?>


            <section aria-label="section">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="d_profile de-flex">
                    <div class="de-flex-col">
                        <div class="profile_avatar">
                            <img src="<?php echo htmlspecialchars($author['profile_picture']); ?>" alt="">
                            <i class="fa fa-check"></i>
                            <div class="profile_name">
                                <h4>
                                    <?php echo htmlspecialchars($author['name']); ?>
                                    <span class="profile_username">@<?php echo htmlspecialchars($author['name']); ?></span>
                                </h4>
                            </div>
                        </div>
                    </div>
                    <div class="profile_follow de-flex">
                        <div class="de-flex-col">
                            <div class="profile_follower"><?php //echo intval($author['followers']); ?> </div>
                        </div>
                        <div class="de-flex-col">
                            <a href="#"></a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- NFT ITEMS -->
            <div class="col-md-12">
                <div class="de_tab tab_simple">
                    <div class="de_tab_content">
                        <div class="tab-1">
                            <div class="row">
                                <?php foreach ($items as $item): ?>
                                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-12">
                                    <div class="nft__item">
                                        <!----<div class="de_countdown" data-year="2024" data-month="12" data-day="16" data-hour="8"></div>---->
                                        <div class="author_list_pp">
                                            <a href="author.php?id=<?php echo $authorId; ?>">                                    
                                                <img class="lazy" src="<?php echo htmlspecialchars($author['profile_picture']); ?>" alt="">
                                                <i class="fa fa-check"></i>
                                            </a>
                                        </div>
                                        <div class="nft__item_wrap">
                                       											<?php if (isset($_SESSION['username'])) { ?>
											<div class="nft__item_extra">
												<div class="nft__item_buttons">
													<button onclick="location.href='edit-item.php?id=<?php echo $item['id']; ?>'">Edit</button>
													<button onclick="if(confirm('Are you sure you want to delete this item?')) { location.href='delete-item.php?id=<?php echo $item['id']; ?>'; }">Delete</button>
												</div>
											</div>
											<?php } ?>
                                            <a href="item-details.php?id=<?php echo $item['id']; ?>">
                                                <img src="<?php echo htmlspecialchars($item['file_path']); ?>" class="lazy nft__item_preview" alt="">
                                            </a>
                                        </div>
                                        <div class="nft__item_info">
                                            <a href="item-details.php?id=<?php echo $item['id']; ?>">
                                                <h4><?php echo htmlspecialchars($item['title']); ?></h4>
                                            </a>
                                            <div class="nft__item_click">
                                                <span></span>
                                            </div>
                                            <div class="nft__item_price">
                                                <?php echo htmlspecialchars($item['description']); ?> 
                                            </div>
                                            <div class="nft__item_action">
													<a href="mailto:someone@example.com">
														<i class="fa fa-envelope"></i> Email
													</a>
											</div>

                                            <div class="nft__item_like">
                                                <i class="fa fa-heart"></i><span>50<?php //echo intval($item['likes']); ?></span>
                                            </div>                            
                                        </div> 
                                    </div>
                                </div>  
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- END NFT ITEMS -->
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