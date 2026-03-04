<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Add Designer || Happy Medias</title>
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
									<h1>Register the Design</h1>
                                </div>
                                <div class="clearfix"></div>
                            </div>
                        </div>
                    </div>
            </section>
            <!-- section close -->
            

						   <?php

				$isEdit = isset($_GET['edit']) && $_GET['edit'] === 'true' && isset($_GET['media_id']);
				$mediaData = [];

				if ($isEdit) {
					$media_id = $_GET['media_id'];
					$stmt = $conn->prepare("SELECT * FROM media WHERE id = ?");
					$stmt->execute([$media_id]);
					$mediaData = $stmt->fetch(PDO::FETCH_ASSOC);
				}

				// Fetch designers and categories
				$stmt = $conn->prepare("SELECT id, name FROM designers");
				$stmt->execute();
				$designers = $stmt->fetchAll(PDO::FETCH_ASSOC);

				$stmt = $conn->prepare("SELECT id, name FROM categories");
				$stmt->execute();
				$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
				?>

				<section aria-label="section">
					<div class="container">
						<div class="row">
							<div class="col-md-8 offset-md-2">
								<h3><?= $isEdit ? 'Edit Design' : 'Add a Design' ?></h3>

								<div class="spacer-10"></div>

								<form name="mediaRegistrationForm" id="media_form" class="form-border"
      method="post" action="register_media.php<?= $isEdit ? '?edit=true' : '' ?>"
      enctype="multipart/form-data">

    <?php if ($isEdit): ?>
        <input type="hidden" name="media_id" value="<?= $mediaData['id']; ?>">
    <?php endif; ?>

    <div class="row">

        <!-- Designer -->
        <div class="col-md-6">
            <div class="field-set">
                <label for="designer_id">Designer:</label>
                <select name="designer_id" id="designer_id" class="form-control" required>
                    <option value="">Select Designer</option>
                    <?php foreach ($designers as $designer): ?>
                        <option value="<?= $designer['id']; ?>"
                            <?= $isEdit && $designer['id'] == $mediaData['designer_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($designer['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Category -->
        <div class="col-md-6">
            <div class="field-set">
                <label for="category_id">Category:</label>
                <select name="category_id" id="category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    <?php foreach ($categories as $category): ?>
                        <option style="color: black" value="<?= $category['id']; ?>"
                            <?= $isEdit && $category['id'] == $mediaData['category_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Subcategory Dropdown -->
        <div class="col-md-6">
            <div class="field-set">
                <label for="subcategory_id">Subcategory (optional):</label>
                <select name="subcategory_id" id="subcategory_id" class="form-control">
                    <option value="">Select Subcategory</option>
                    <!-- Options will be populated dynamically via JS -->
                </select>
            </div>
        </div>

        <!-- Add New Subcategory -->
        <div class="col-md-6">
            <div class="field-set">
                <label for="new_subcategory">New Subcategory (if not listed):</label>
                <input type="text" name="new_subcategory" id="new_subcategory" class="form-control"
                       placeholder="Type new subcategory name if needed">
            </div>
        </div>

        <!-- Media File -->
        <div class="col-md-6">
            <div class="field-set">
                <label for="file">Media File (Image/Video):</label>
                <?php if ($isEdit && !empty($mediaData['file_path'])): ?>
                    <p>Current File:
                        <a href="<?= htmlspecialchars($mediaData['file_path']); ?>" target="_blank">
                            <?= basename($mediaData['file_path']); ?>
                        </a>
                    </p>
                <?php endif; ?>
                <input type="file" name="file" id="file" class="form-control" accept="image/*,video/*"
                       <?= $isEdit ? '' : 'required'; ?>>
            </div>
        </div>

        <!-- Title -->
        <div class="col-md-6">
            <div class="field-set">
                <label for="title">Title:</label>
                <input type="text" name="title" id="title" class="form-control" required
                       value="<?= $isEdit ? htmlspecialchars($mediaData['title']) : ''; ?>">
            </div>
        </div>

        <!-- Description -->
        <div class="col-md-6">
            <div class="field-set">
                <label for="description">Description:</label>
                <textarea name="description" id="description" class="form-control" rows="3"><?= $isEdit ? htmlspecialchars($mediaData['description']) : ''; ?></textarea>
            </div>
        </div>

        <!-- Submit -->
        <div class="col-md-12">
            <div id="submit" class="pull-left">
                <input type="submit" id="send_message"
                       value="<?= $isEdit ? 'Update Media' : 'Add Media'; ?>"
                       class="btn btn-main color-2">
            </div>

            <div id="mail_success" class="success">Your media has been successfully uploaded!</div>
            <div id="mail_fail" class="error">Sorry, an error occurred while uploading the media. Please try again.</div>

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
document.addEventListener('DOMContentLoaded', function () {
    const categorySelect = document.getElementById('category_id');
    const subcategorySelect = document.getElementById('subcategory_id');

    function loadSubcategories(categoryId) {
        subcategorySelect.innerHTML = '<option value="">Loading...</option>';
        fetch('fetch_subcategories.php?category_id=' + categoryId)
            .then(response => response.json())
            .then(data => {
                subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
                data.forEach(sub => {
                    const option = document.createElement('option');
                    option.value = sub.id;
                    option.textContent = sub.name;
					option.setAttribute('style', 'color:black');
                    subcategorySelect.appendChild(option);
                });
            })
            .catch(() => {
                subcategorySelect.innerHTML = '<option value="">Failed to load</option>';
            });
    }

    categorySelect.addEventListener('change', function () {
        if (this.value) {
            loadSubcategories(this.value);
        } else {
            subcategorySelect.innerHTML = '<option value="">Select Subcategory</option>';
        }
    });

    // If editing, load subcategories for the current category
    const selectedCat = categorySelect.value;
    const selectedSub = "<?= $isEdit ? $mediaData['subcategory_id'] ?? '' : '' ?>";
    if (selectedCat) {
        loadSubcategories(selectedCat);
        setTimeout(() => {
            if (selectedSub) {
                subcategorySelect.value = selectedSub;
            }
        }, 500);
    }
});
</script>


</body>

</html>