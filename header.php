 <?php
include("connect_fl.php");
?>

 <style>
 
 .btn-whatsapp {
    display: inline-flex;
    justify-content: center;
    background-color: #25D366;
    color: white;
    text-decoration: none;
    border-radius: 10px;
    transition: background-color 0.3s;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
}

.btn-whatsapp:hover {
    background-color: #1ebe5d;
}
.btn-whatsapp i {
    font-size: 1 em;
    margin-right: 2px;
}
</style>
<style>
.search-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    max-width: 300px;
    width: 100%;
}

#search-icon {
    font-size: 20px;
    color: white;
    background-color: #4a90e2;
    padding: 10px;
    border-radius: 50%;
    cursor: pointer;
    transition: all 0.3s ease;
}

.search-input {
    width: 0;
    opacity: 0;
    padding: 10px 15px;
    margin-left: 10px;
    font-size: 14px;
    border: 1px solid #ccc;
    border-radius: 25px;
    background: white;
    transition: all 0.4s ease;
    box-sizing: border-box;
    pointer-events: none;
}

/* When active */
.search-wrapper.active .search-input {
    width: 100%;
    opacity: 1;
    pointer-events: auto;
}

/* Suggestion Box */
.suggestion-box {
    position: absolute;
    top: 45px;
    left: 40px;
    right: 0;
    background: #fff;
    border: 1px solid #ccc;
    max-height: 200px;
    overflow-y: auto;
    z-index: 1000;
    border-radius: 5px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    display: none;
}

.suggestion-item {
    padding: 10px;
    cursor: pointer;
    border-bottom: 1px solid #eee;
}

.suggestion-item:hover {
    background-color: #f0f0f0;
}







</style>



 <header class="transparent">
            <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="de-flex sm-pt10">
                        <div class="de-flex-col">
                            <div class="de-flex-col">
                                <!-- logo begin -->
                                <div id="logo">
                                    <a href="index.php">
                                        <img alt="" class="logo" src="images/logo.png" style="height: 70px" />
                                        <img alt="" class="logo-2" src="images/logo.png" style="height: 70px" />
                                    </a>
                                </div>
                                <!-- logo close -->
                            </div>
							<div class="search-wrapper">
    <i id="search-icon" class="fa fa-search"></i>
    <input id="txt_subscribe" type="text" placeholder="Search designers..." class="search-input" autocomplete="off" />
    <div id="suggestion-box" class="suggestion-box"></div>
</div>


                          

                        </div>
                        <div class="de-flex-col header-col-mid">
                            <!-- mainmenu begin -->
                            <ul id="mainmenu">
                                    <li>
                                        <a href="index.php">Home<span></span></a>
                                        
                                    </li>
									
  

									
									
									
									
									
									
									
									
									
<li>
    <a href="#">Services <span></span></a>
    <?php
    // Fetch all categories
    try {
        $stmt = $conn->query("SELECT * FROM categories ORDER BY name ASC");
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die("Category Query failed: " . $e->getMessage());
    }
    ?>

    <ul>
        <?php foreach ($categories as $category): ?>
            <li>
                <a href="explore.php?id=<?php echo htmlspecialchars($category['id']); ?>">
                    <?php echo htmlspecialchars($category['name']); ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</li>


									<?php if (isset($_SESSION['username'])) { ?>
                                    <li>
                                        <a href="#">Utilities<span></span></a>
                                        <ul>
                                        <li><a href="categories_list.php">Categories</a></li>
										<li><a href="designer_list.php">Designers</a></li>
										<li><a href="add_design.php">Add Design</a></li>
										<li><a href="add_events.php">Add Events</a></li>
                                        </ul>
                                    </li> 
									<?php } ?>									
                                    <li>
										<a href="favorite.php">My Favorite <span></span></a>
                                    </li> 
									<li>
										<a href="events.php">Events <span></span></a>
                                    </li>
                                    <li>
										<a href="contact.php">Contact Us<span></span></a>
                                        
                                    </li> 
									
										<?php if (isset($_SESSION['username'])) { ?>

										<li>
										<!-- Logout Button -->
										<a href="logout.php" title = "Logout" class="btn-main btn-wallet" style="background-color: #ff5c5c; color: white; margin-left: 10px;">
											<i class="fa fa-sign-out-alt"></i><span>Logout</span>
										</a>
										
										
										 </li>
							<?php } ?>
                                        
                                   
                                </ul>
                            <div class="menu_side_area" style="margin-left:50px">
                                <a href="https://chat.whatsapp.com/your-invite-link"  target="_blank" class="btn-whatsapp">
									<i class="fa fa-whatsapp" ></i>
									<span>Join us</span>
								</a>
								
								<span id="menu-btn"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </header>
		
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    // Toggle input on icon click
    $('#search-icon').on('click', function() {
        $('.search-wrapper').toggleClass('active');
        $('#txt_subscribe').focus();
    });

    // Live search
    $("#txt_subscribe").on("keyup", function(){
        var keyword = $(this).val();
        if (keyword.length >= 2) {
            $.ajax({
                url: "search_designers.php",
                type: "POST",
                data: { keyword: keyword },
                success: function(data){
                    $("#suggestion-box").html(data).show();
                }
            });
        } else {
            $("#suggestion-box").hide();
        }
    });

    // Click suggestion
    $(document).on("click", ".suggestion-item", function(){
        const text = $(this).text();
        const designerId = $(this).data("id");
        $("#txt_subscribe").val(text);
        $("#suggestion-box").hide();
        if (designerId) {
            window.location.href = "collection.php?designer_id=" + designerId;
        }
    });

    // Hide input when clicking outside
    $(document).on("click", function(event) {
        if (!$(event.target).closest('.search-wrapper').length) {
            $('.search-wrapper').removeClass('active');
            $("#suggestion-box").hide();
        }
    });
});
</script>
<script>
$(document).ready(function(){
    $("#txt_subscribe").on("keyup", function(){
        var keyword = $(this).val();
        if (keyword.length >= 2) {
            $.ajax({
                url: "search_designers.php",
                type: "POST",
                data: { keyword: keyword },
                success: function(data){
                    $("#suggestion-box").html(data).show();
                }
            });
        } else {
            $("#suggestion-box").hide();
        }
    });

    // When suggestion is clicked
	$(document).on("click", ".suggestion-item", function(){
		var designerName = $(this).text();
		var designerId = $(this).data("id");

		$("#txt_subscribe").val(designerName);
		$("#suggestion-box").hide();

		// Redirect to designer's collection page
		window.location.href = 'collection.php?designer_id=' + designerId;
	});

});
</script>
