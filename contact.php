<!DOCTYPE html>
<html lang="zxx">

<head>
    <title>Contact || Happy Medias</title>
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
                        <h1>Contact Us</h1>
                        <p>Send us your query below</p>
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

                <div class="col-lg-8 mb-sm-30">
                    <h3>Have a specific question? Send us your query below.</h3>

                    <form name="contactForm" id="contact_form" class="form-border" method="post" action="email.php">
                        <div class="field-set">
                            <input type="text" name="name" id="name" class="form-control" placeholder="Your Name" />
                        </div>

                        <div class="field-set">
                            <input type="text" name="email" id="email" class="form-control" placeholder="Your Email" />
                        </div>

                        <div class="field-set">
                            <input type="text" name="phone" id="phone" class="form-control" placeholder="Your Phone" />
                        </div>

                        <div class="field-set">
                            <textarea name="message" id="message" class="form-control" placeholder="Your Message"></textarea>
                        </div>

                        <div class="spacer-half"></div>

                        <div id="submit">
                            <input type="submit" id="send_message" value="Submit Form" class="btn btn-main" />
                        </div>
                        <div id="mail_success" class="success">Your message has been sent successfully.</div>
                        <div id="mail_fail" class="error">Sorry, error occurred this time sending your message.</div>
                    </form>
                </div>

                
                <div class="col-lg-4" >

                    <div class="padding40 box-rounded mb30" data-bgcolor="#F2F6FE">
                        <h3 style="color: black">Our Office</h3>
                        <address class="s1">
                            <span><i class="id-color fa fa-map-marker fa-lg"></i>Pionierspark, Windhoek, Namibia</span>
                            <span><i class="id-color fa fa-phone fa-lg"></i>+264 81 144 1071</span>
                            <span><i class="id-color fa fa-envelope-o fa-lg"></i><a href="mailto:info@happymedia.com.na">info@happymedia.com.na</a></span>
                            <span><i class="id-color fa fa-file-pdf-o fa-lg"></i><a href="#">Download Brochure</a></span>
                        </address>
                    </div>

                    <!------------<div class="padding40 bg-color text-light box-rounded">
                        <h3>AU Office</h3>
                        <address class="s1">
                            <span><i class="fa fa-map-marker fa-lg"></i>100 Mainstreet Center, Sydney</span>
                            <span><i class="fa fa-phone fa-lg"></i>+61 333 9296</span>
                            <span><i class="fa fa-envelope-o fa-lg"></i><a href="mailto:contact@example.com">contact@example.com</a></span>
                            <span><i class="fa fa-file-pdf-o fa-lg"></i><a href="#">Download Brochure</a></span>
                        </address>
                    </div>-------------->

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
  window.onload = function () {
    const targetDiv = document.querySelector('.col-lg-4');
    if (targetDiv) {
      targetDiv.style.marginTop = '114px';
    }
  };
</script>


</body>

</html>