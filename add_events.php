<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Event Reg || Happy Medias</title>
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
									<h1>Register the Event</h1>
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
							<h3>Add An Event</h3>
                           
							<div class="spacer-10"></div>
						
							<form name="eventRegistrationForm" id="event_form" class="form-border" method="post" action="register_event.php">
								<div class="row">

									<!-- Event Name -->
									<div class="col-md-6">
										<div class="field-set">
											<label for="name">Event Name:</label>
											<input type="text" name="name" id="name" class="form-control" required>
										</div>
									</div>

									<!-- Event Date -->
									<div class="col-md-6">
										<div class="field-set">
											<label for="event_date">Event Date:</label>
											<input type="date" name="event_date" id="event_date" class="form-control" required>
										</div>
									</div>

									<!-- Event Time -->
									<div class="col-md-6">
										<div class="field-set">
											<label for="event_time">Event Time:</label>
											<input type="time" name="event_time" id="event_time" class="form-control">
										</div>
									</div>

									<!-- Location -->
									<div class="col-md-6">
										<div class="field-set">
											<label for="location">Location:</label>
											<input type="text" name="location" id="location" class="form-control">
										</div>
									</div>

									<!-- Organizer -->
									<div class="col-md-6">
										<div class="field-set">
											<label for="organizer">Organizer:</label>
											<input type="text" name="organizer" id="organizer" class="form-control">
										</div>
									</div>

									<!-- Description -->
									<div class="col-md-12">
										<div class="field-set">
											<label for="description">Description:</label>
											<textarea name="description" id="description" class="form-control" rows="4"></textarea>
										</div>
									</div>

									<!-- Submit Button -->
									<div class="col-md-12">
										<div id="submit" class="pull-left">
											<input type="submit" id="send_message" value="Add Event" class="btn btn-main color-2">
										</div>

										<div id="mail_success" class="success">Your event has been successfully saved!</div>
										<div id="mail_fail" class="error">Sorry, an error occurred while saving the event. Please try again.</div>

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