<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Designer Reg || Happy Medias</title>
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
         <?php include("header.php"); 
		 

		$designer = [
			'name' => '',
			'email' => '',
			'phone_number' => '',
			'profile_picture' => '',
			'years_of_experience' => ''
		];

		$edit_mode = false;
		if (isset($_GET['edit']) && $_GET['edit'] == 'true' && isset($_GET['id'])) {
			$edit_mode = true;
			$id = intval($_GET['id']);
			$stmt = $conn->prepare("SELECT * FROM designers WHERE id = ?");
			$stmt->execute([$id]);
			$designer = $stmt->fetch(PDO::FETCH_ASSOC);
		}
		?>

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
									<h1>Register the Designer</h1>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
            </section>
            <!-- section close -->
            

            <section aria-label="section">
                <div class="container">
					<div class="row">
						<div class="col-md-8 offset-md-2">
							<h3>Register The Designer Below.</h3>
                           
							<div class="spacer-10"></div>
							
							<form name="designerRegistrationForm" id="designer_form" class="form-border" method="post" action="register_designer.php" enctype="multipart/form-data">
								<input type="hidden" name="designer_id" value="<?php echo $edit_mode ? $designer['id'] : ''; ?>">

								<div class="row">
									<!-- Name -->
									<div class="col-md-6">
										<div class="field-set">
											<label for="name">Full Name:</label>
											<input type="text" name="name" id="name" class="form-control" required value="<?php echo htmlspecialchars($designer['name']); ?>">
										</div>
									</div>

									<!-- Email -->
									<div class="col-md-6">
										<div class="field-set">
											<label for="email">Email Address:</label>
											<input type="email" name="email" id="email" class="form-control" required value="<?php echo htmlspecialchars($designer['email']); ?>">
										</div>
									</div>

									<!-- Phone -->
									<div class="col-md-6">
										<div class="field-set">
											<label for="phone">Phone Number:</label>
											<input type="tel" name="phone" id="phone" class="form-control" required pattern="[0-9]{10}" placeholder="123-456-7890" value="<?php echo htmlspecialchars($designer['phone_number']); ?>">
										</div>
									</div>

									<!-- Profile Picture -->
									<div class="col-md-6">
										<div class="field-set">
											<label for="profile_picture">Profile Picture:</label>
											<input type="file" name="profile_picture" id="profile_picture" class="form-control" accept="image/*">
											<?php if (!empty($designer['profile_picture'])): ?>
												<img src="uploads/<?php echo $designer['profile_picture']; ?>" alt="Current Picture" width="100">
											<?php endif; ?>
										</div>
									</div>

									<!-- Years of Experience -->
									<div class="col-md-6">
										<div class="field-set">
											<label for="years_of_experience">Years of Experience:</label>
											<input type="number" name="years_of_experience" id="years_of_experience" class="form-control" required min="0" max="50" value="<?php echo htmlspecialchars($designer['years_of_experience']); ?>">
										</div>
									</div>

									<!-- Submit Button -->
									<div class="col-md-12">
										<div id="submit" class="pull-left">
											<input type="submit" id="send_message" value="<?php echo $edit_mode ? 'Update Designer' : 'Register Now'; ?>" class="btn btn-main color-2">

										</div>

										<div id="mail_success" class="success">Your registration has been successfully submitted!</div>
										<div id="mail_fail" class="error">Sorry, an error occurred during registration. Please try again.</div>

										<div class="clearfix"></div>
									</div>
								</div>
							</form>

							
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