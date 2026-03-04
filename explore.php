<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Explore</title>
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
.category-menu {
    position: relative;
}

.category-item {
    position: relative;
}

.subcategory-menu {
    position: absolute;
    left: 100%;
    top: 0;
    white-space: nowrap;
    background: #f9f9f9;
    border: 1px solid #ccc;
    padding: 10px;
    display: none;
    z-index: 1000;
    min-width: 150px;
}

.category-item:hover .subcategory-menu {
    display: block;
}

/* Optional styling */
.subcategory-menu .de_checkbox {
    margin-bottom: 5px;
}

.category-item .de_checkbox label {
    cursor: pointer;
}
@media (max-width: 768px) {
    .subcategory-menu {
        position: static;
        display: none;
        background: none;
        border: none;
        padding: 5px 10px;
        margin-left: 20px;
    }

    .category-item.open .subcategory-menu {
        display: block;
    }
}

</style>

</head>

<body class="dark-scheme">
    <div id="wrapper">

            <!-- header begin -->
<?php include("header.php"); ?>
            <!-- header close -->
        <!-- content begin -->
        <div class="no-bottom" id="content" style="background-color: #232749">
            <div id="top" style="background-color: #232749"></div>
            <!-- section begin -->
            <section id="subheader" class="text-light" data-bgimage="url(images/background/subheader.jpg) top">
                    <div class="center-y relative text-center">
                        <div class="container">
                            <div class="row">
                                
                                <div class="col-md-12 text-center">
									<h1>Explore</h1>
									<p>Find The Right Designer For You.</p>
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
        <div class="row wow fadeIn"> 
            <aside class="col-md-3">
                <div class="item_filter_group">
                    <h4>Select Categories</h4>
                    <div class="de_form category-menu" id="category-filters">
                        <?php
                        $sql = "SELECT * FROM categories ORDER BY name ASC";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute();
                        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

                        foreach ($categories as $category) {
                            $cat_id = $category['id'];
                            $checked = (in_array($cat_id, $_GET['categories'] ?? [])) ? 'checked' : '';

                            // Fetch subcategories for this category
                            $stmtSub = $conn->prepare("SELECT * FROM subcategories WHERE category_id = ?");
                            $stmtSub->execute([$cat_id]);
                            $subcategories = $stmtSub->fetchAll(PDO::FETCH_ASSOC);

                            $hasSub = !empty($subcategories);

                            echo '<div class="category-item">';
                            echo '<div class="de_checkbox parent-category">
                                    <input id="cat_' . $cat_id . '" name="categories[]" type="checkbox" value="' . $cat_id . '" ' . $checked . '>
                                    <label for="cat_' . $cat_id . '">' . htmlspecialchars($category['name']) . ($hasSub ? ' →' : '') . '</label>
                                  </div>';

                            if ($hasSub) {
                                foreach ($subcategories as $sub) {
                                    $sub_id = $sub['id'];
                                    $sub_checked = (in_array($sub_id, $_GET['subcategories'] ?? [])) ? 'checked' : '';

                                    echo '<div class="de_checkbox subcategory" style="margin-left: 20px;">
                                            <input id="sub_' . $sub_id . '" name="subcategories[]" type="checkbox" value="' . $sub_id . '" ' . $sub_checked . '>
                                            <label for="sub_' . $sub_id . '">' . htmlspecialchars($sub['name']) . '</label>
                                          </div>';
                                }
                            }

                            echo '</div>'; // .category-item
                        }
                        ?>
                    </div>
                </div>
            </aside>

            <div class="col-md-9" id="media-grid">
                <!-- Media grid will be loaded here via AJAX -->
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
	
	
	// Define loadMedia globally
function loadMedia() {
    let selectedCategories = [];
    let selectedSubcategories = [];

    $('#category-filters input[name="categories[]"]:checked').each(function () {
        selectedCategories.push($(this).val());
    });

    $('#category-filters input[name="subcategories[]"]:checked').each(function () {
        selectedSubcategories.push($(this).val());
    });

    $.ajax({
        url: 'fetch-media.php',
        method: 'GET',
        data: {
            categories: selectedCategories,
            subcategories: selectedSubcategories
        },
        success: function (response) {
            console.log("Server response:", response);
            $('#media-grid').html(response);
			$(".d-item").show();
			$(".nft__item_wrap img").show();
        },
        error: function () {
            $('#media-grid').html('<div class="col-12 text-danger text-center">Error loading content.</div>');
        }
    });
}
$(document).ready(function () {
    // 1. Get the category ID from the URL (e.g., ?id=2)
    const urlParams = new URLSearchParams(window.location.search);
    const categoryId = urlParams.get('id');

    if (categoryId) {
        // 2. Check the checkbox with that value
        $('#category-filters input[name="categories[]"][value="' + categoryId + '"]').prop('checked', true);
    }

    // 3. Load media based on selected checkboxes
    loadMedia();
});

$(document).ready(function () {


    // Initial load
    loadMedia();

    // Reload on checkbox change
    $('#category-filters input[type="checkbox"]').on('change', function () {
        loadMedia();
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
});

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
			console.error('Like error:', data.message);
        }
    })
    .catch(error => {
        console.error('Like error:', error);
        //alert('Error liking media.');
    });
}

document.addEventListener('DOMContentLoaded', function () {
    const categoryItems = document.querySelectorAll('.category-item');

    categoryItems.forEach(item => {
        const parentCheckbox = item.querySelector('.parent-category');

        if (parentCheckbox && window.innerWidth <= 768) {
            parentCheckbox.addEventListener('click', function (e) {
                const subMenu = item.querySelector('.subcategory-menu');
                if (subMenu) {
                    e.preventDefault();
                    subMenu.style.display = (subMenu.style.display === 'block') ? 'none' : 'block';
                }
            });
        }
    });
});
</script>


</body>

</html>