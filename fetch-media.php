<?php 
include 'connect_fl.php';

// Get filters
$selectedCategories = $_GET['categories'] ?? [];
$selectedSubcategories = $_GET['subcategories'] ?? [];

$mediaQuery = "SELECT media.*, 
                      categories.name AS category_name, 
                      designers.profile_picture, 
                      designers.name AS designer_name, 
                      designers.email AS designer_email, 
                      designers.years_of_experience 
               FROM media 
               LEFT JOIN categories ON media.category_id = categories.id
               LEFT JOIN designers ON media.designer_id = designers.id";

$conditions = [];
$params = [];

// Apply category filter if selected
if (!empty($selectedCategories)) {
    $placeholders = implode(',', array_fill(0, count($selectedCategories), '?'));
    $conditions[] = "media.category_id IN ($placeholders)";
    $params = array_merge($params, $selectedCategories);
}

// Apply subcategory filter if selected
if (!empty($selectedSubcategories)) {
    $placeholders = implode(',', array_fill(0, count($selectedSubcategories), '?'));
    $conditions[] = "media.subcategory_id IN ($placeholders)";
    $params = array_merge($params, $selectedSubcategories);
}

// Combine filters
if (!empty($conditions)) {
    $mediaQuery .= " WHERE " . implode(" AND ", $conditions);
}

$mediaQuery .= " ORDER BY media.uploaded_at DESC";
$stmt = $conn->prepare($mediaQuery);
$stmt->execute($params);
$mediaItems = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch like counts
$likesQuery = "SELECT media_id, COUNT(*) as like_count FROM likes GROUP BY media_id";
$likesStmt = $conn->prepare($likesQuery);
$likesStmt->execute();
$likesResults = $likesStmt->fetchAll(PDO::FETCH_ASSOC);
$likeCounts = [];
foreach ($likesResults as $like) {
    $likeCounts[$like["media_id"]] = $like["like_count"];
}

// Fetch view counts
$viewQuery = "SELECT media_id, COUNT(*) as view_count FROM viewers GROUP BY media_id";
$viewStmt = $conn->prepare($viewQuery);
$viewStmt->execute();
$viewResults = $viewStmt->fetchAll(PDO::FETCH_ASSOC);
$viewCounts = [];
foreach ($viewResults as $view) {
    $viewCounts[$view["media_id"]] = $view["view_count"];
}

// Display media items
if (count($mediaItems) > 0) {
    echo '<div class="row">';
    foreach ($mediaItems as $item) {
        $profilePicture = !empty($item['profile_picture']) ? htmlspecialchars($item['profile_picture']) : 'images/author/default.jpg';

        echo '<div class="col-lg-4 col-md-6 col-sm-6 col-xs-12 d-item">
            <div class="nft__item">
                <div class="author_list_pp">
                    <img class="lazy" src="' . $profilePicture . '" alt="Designer Profile Picture">
                </div>
                <div class="nft__item_wrap">
                    <a href="item-details.php?id=' . $item['id'] . '&designer_id=' . $item['designer_id'] . '">
                        <img src="' . htmlspecialchars($item['file_path']) . '" class="lazy nft__item_preview" alt="">
                    </a>
                </div>
                <div class="nft__item_info">
                    <a href="item-details.php?id=' . $item['id'] . '">
                        <h4>' . htmlspecialchars($item['title']) . '</h4>
                    </a>
                    <div class="nft__item_action">
                        <a href="mailto:" onclick="recordClick(' . $item['designer_id'] . ')">
                            <i class="fa fa-envelope"></i> Email
                        </a>
                    </div>
                    <div class="nft__item_views" style="color: #ddd; font-size: 14px;">
                        <i class="fa fa-eye"></i>
                        <span>' . ($viewCounts[$item['id']] ?? 0) . '</span>
                    </div>
                    <div class="nft__item_like">
                        <i class="fa fa-heart" style="cursor:pointer;" onclick="likeMedia(' . $item['id'] . ', ' . $item['designer_id'] . ')"></i>
                        <span id="like-count-' . $item['id'] . '">' . ($likeCounts[$item['id']] ?? 0) . '</span>
                    </div>
                </div>
            </div>
        </div>';
    }
    echo '</div>';
} else {
    echo '<div class="row"><p class="col-12 text-center">No media items found for the selected filters.</p></div>';
}