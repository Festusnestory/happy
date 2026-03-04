        <footer >
            <div class="container">
                <div class="row">
					<?php

					// Query the categories table
					try {
						$stmt = $conn->query("SELECT * FROM categories ORDER BY name ASC");
						$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
					} catch(PDOException $e) {
						die("Query failed: " . $e->getMessage());
					}
					?>

					<div class="col-md-3 col-sm-6 col-xs-1">
						<div class="widget">
							<h5>Categories</h5>
							<ul>
								<?php foreach ($categories as $category): ?>
									<li><a href="explore.php?id=<?php echo htmlspecialchars($category['id']); ?>"><?php echo htmlspecialchars($category['name']); ?></a></li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>



					<?php

					try {
						$stmt = $conn->query("SELECT * FROM events WHERE event_date >= CURDATE() ORDER BY event_date ASC LIMIT 5");
						$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
					} catch (PDOException $e) {
						$events = [];
					}
					?>

					<div class="col-md-3 col-sm-6 col-xs-1"> 
						<div class="widget">
							<h5>Upcoming Events</h5>
							<ul>
								<?php if (!empty($events)): ?>
									<?php foreach ($events as $event): ?>
										<li>
											<a href="events.php"><?php echo htmlspecialchars($event['name']); ?></a>
											<small><?php echo date("M d, Y", strtotime($event['event_date'])); ?></small>
										</li>
									<?php endforeach; ?>
								<?php else: ?>
									<li><em>No upcoming events.</em></li>
								<?php endif; ?>
							</ul>
						</div>
					</div>

                    <div class="col-md-3 col-sm-6 col-xs-1">
                        <div class="widget">
                            <h5>Community</h5>
                            <ul>
                                <li><a href="#">Community</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6 col-xs-1">
                        <div class="widget">
                            <h5>Subscribe</h5>
                            <p>Signup for our newsletter to get the latest events in your inbox.</p>
                            <form action="subscribe.php" class="row form-dark" id="form_subscribe" method="post" name="form_subscribe">
                                <div class="col text-center">
                                    <input class="form-control" id="txt_subscribe" name="txt_subscribe" placeholder="enter your email" type="text" /> <a href="#" id="btn-subscribe"><i class="arrow_right bg-color-secondary"></i></a>
                                    <div class="clearfix"></div>
                                </div>
                            </form>
                            <div class="spacer-10"></div>
                            <small>Your email is safe with us. We don't spam.</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="subfooter">
                <div class="container">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="de-flex">
								<div class="de-flex-col">
									<a href="index.php">
										<img src="images/logo.png" alt="Logo" class="f-logo" style="height: 70px" />
									</a>
									<span class="copy">
										&copy; <?php echo date("Y"); ?> Happy Media. Designed by <a href="https://www.kodecamp.org" target="_blank" rel="noopener noreferrer" style="color:blue">Kodecamp Technologies</a>.
									</span>
								</div>

                                <div class="de-flex-col">
                                    <div class="social-icons">
                                        <a href="#"><i class="fa fa-facebook fa-lg"></i></a>
                                        <a href="#"><i class="fa fa-twitter fa-lg"></i></a>
                                        <a href="#"><i class="fa fa-linkedin fa-lg"></i></a>
                                        <a href="#"><i class="fa fa-pinterest fa-lg"></i></a>
                                        <a href="#"><i class="fa fa-rss fa-lg"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
		<script>
document.getElementById('btn-subscribe').addEventListener('click', function(e) {
    e.preventDefault(); // prevent the default anchor behavior
    document.getElementById('form_subscribe').submit(); // submit the form
});
</script>
