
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
         <?php include("header.php"); 

			$is_edit = isset($_GET['edit']) && $_GET['edit'] === 'true' && isset($_GET['id']);
			$category_id = $is_edit ? intval($_GET['id']) : 0;

			$category = null;
			$subcategories = [];

			if ($is_edit && $category_id > 0) {
				// Fetch main category
				$stmt = $conn->prepare("SELECT * FROM categories WHERE id = ?");
				$stmt->execute([$category_id]);
				$category = $stmt->fetch(PDO::FETCH_ASSOC);

				// Fetch subcategories
				$stmt = $conn->prepare("SELECT * FROM subcategories WHERE category_id = ?");
				$stmt->execute([$category_id]);
				$subcategories = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
									<h1>Add Categories</h1>
									<p>And Sub Categories</p>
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
							<h3>Register Categories</h3>
                            <p>You can also add the sub category.</p>
							
							<div class="spacer-10"></div>
							
							<form name="categoryForm" id='category_form' class="form-border" method="post" action='<?php echo $is_edit ? "update_category.php" : "add_category.php"; ?>'>
							<?php if ($is_edit): ?>
								<input type="hidden" name="category_id" value="<?php echo $category_id; ?>">
							<?php endif; ?>


							<div class="row">
								<!-- Category Name -->
								<div class="col-md-6">
									<div class="field-set">
										<label for="name">Category Name:</label>
										<input type="text" name="name" id="name" class="form-control" required value="<?php echo $is_edit ? htmlspecialchars($category['name']) : ''; ?>">

									</div>
								</div>

								<!-- Category Description -->
								<div class="col-md-6">
									<div class="field-set">
										<label for="description">Description:</label>
										<textarea name="description" id="description" class="form-control" rows="4"><?php echo $is_edit ? htmlspecialchars($category['description']) : ''; ?></textarea>

									</div>
								</div>

								<!-- Subcategories Section -->
								<div class="col-md-12">
									<div class="field-set">
										<label for="subcategories">Subcategories:</label>
										<div id="subcategories-wrapper">
										<?php if ($is_edit && count($subcategories) > 0): ?>
											<?php foreach ($subcategories as $sub): ?>
												<div class="subcategory-input mb-2">
													<input type="hidden" name="sub_ids[]" value="<?php echo $sub['id']; ?>">
													<input type="text" name="subcategories[]" class="form-control mb-1" value="<?php echo htmlspecialchars($sub['name']); ?>" placeholder="Subcategory Name">
													<textarea name="sub_descriptions[]" class="form-control" rows="2" placeholder="Subcategory Description (optional)"><?php echo htmlspecialchars($sub['description']); ?></textarea>
												</div>
											<?php endforeach; ?>
										<?php else: ?>
											<div class="subcategory-input mb-2">
												<input type="text" name="subcategories[]" class="form-control mb-1" placeholder="Subcategory Name">
												<textarea name="sub_descriptions[]" class="form-control" rows="2" placeholder="Subcategory Description (optional)"></textarea>
											</div>
										<?php endif; ?>
									</div>

										<button type="button" id="add-subcategory" class="btn btn-sm btn-secondary mt-2">Add Another Subcategory</button>
										
									</div>
								</div>


								<!-- Submit Button -->
								<div class="col-md-12">
									<div id="submit" class="pull-left">
										<input type="submit" id="send_message" value="<?php echo $is_edit ? 'Update Category' : 'Add Category'; ?>" class="btn btn-main color-2" style="margin-left: 560px;">

									</div>

									<!-- Success and Failure messages -->
									<div id="mail_success" class="success">Category has been added successfully.</div>
									<div id="mail_fail" class="error">Sorry, an error occurred while adding the category.</div>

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

<script>
    document.getElementById('add-subcategory').addEventListener('click', function() {
        const wrapper = document.getElementById('subcategories-wrapper');
        const subInput = document.createElement('div');
        subInput.className = 'subcategory-input mb-2';
        subInput.innerHTML = `
            <input type="text" name="subcategories[]" class="form-control mb-1" placeholder="Subcategory Name">
            <textarea name="sub_descriptions[]" class="form-control" rows="2" placeholder="Subcategory Description (optional)"></textarea>
        `;
        wrapper.appendChild(subInput);
    });
</script>

</body>

</html>