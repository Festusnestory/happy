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
    <!-- section begin -->
    <section id="subheader" class="text-light" data-bgimage="url(images/background/subheader.jpg) top">
        <div class="center-y relative text-center">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <h1>Favorite</h1>
                    </div>
                    <div class="clearfix"></div>
                </div>
            </div>
        </div>
    </section>
    <!-- section close -->
			
      

           <?php
function getUserIP() {
    $headers = [
        'HTTP_CF_CONNECTING_IP',   // Cloudflare
        'HTTP_X_FORWARDED_FOR',
        'HTTP_CLIENT_IP',
        'REMOTE_ADDR'
    ];

    foreach ($headers as $key) {
        if (!empty($_SERVER[$key])) {
            $ipList = explode(',', $_SERVER[$key]);
            foreach ($ipList as $ip) {
                $ip = trim($ip);
                if (filter_var($ip, FILTER_VALIDATE_IP)) {
                    return ($ip === '::1') ? '127.0.0.1' : $ip;
                }
            }
        }
    }

    return 'UNKNOWN';
}


$userIP = getUserIP();



// Get liked media by this user
$sql = "
    SELECT 
    m.id AS media_id,
    m.title,
    m.description,
    m.file_path,
    m.file_type,
    m.uploaded_at,
    d.id AS designer_id, -- ✅ Add this line
    d.name AS designer_name,
    d.profile_picture,
    l.liked_at
FROM likes l
JOIN media m ON l.media_id = m.id
LEFT JOIN designers d ON m.designer_id = d.id
WHERE l.ip_address = ?
ORDER BY l.liked_at DESC

";

$stmt = $conn->prepare($sql);
$stmt->execute([$userIP]);
$likedMedia = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<section id="section-collections" class="no-bottom" style="margin-top:-100px">
    <div class="container">
        <div class="row">

            <!-- Title -->
            <div class="col-lg-12">
                <div class="text-center">
                    <h2>Liked Content</h2>
                    <div class="small-border bg-color-2"></div>
                </div>
            </div>

		<?php if (!empty($likedMedia)): ?>
			<div id="items-carousel" class="owl-carousel wow fadeIn">
				<?php foreach ($likedMedia as $media): ?>
					<div class="nft_coll">
						<div class="nft__item_wrap">
							<a href="item-details.php?id=<?= $media['media_id']; ?>&designer_id=<?= $media['designer_id']; ?>">
								<?php if ($media['file_type'] === 'image'): ?>
									<img src="<?= htmlspecialchars($media['file_path']); ?>" class="lazy nft__item_preview" alt="">
								<?php elseif ($media['file_type'] === 'video'): ?>
									<video width="100%" controls>
										<source src="<?= htmlspecialchars($media['file_path']); ?>" type="video/mp4">
										Your browser does not support the video tag.
									</video>
								<?php endif; ?>
							</a>
						</div>
						<div class="nft_coll_pp">
							<a href="collection.php?designer_id=<?= $media['designer_id']; ?>">
								<img class="lazy pp-coll" src="<?= $media['profile_picture'] ?: 'images/default-avatar.jpg'; ?>" alt="">
							</a>
							<i class="fa fa-check"></i>
						</div>
						<div class="nft_coll_info">
							<a href="media.php?media_id=<?= $media['media_id']; ?>">
								<h4><?= htmlspecialchars($media['title']); ?></h4>
							</a>
							<span>by <?= htmlspecialchars($media['designer_name']); ?></span>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php else: ?>
			<div class="col-lg-12 text-center">
				<p>You haven't liked any media yet.</p>
			</div>
		<?php endif; ?>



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