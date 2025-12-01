<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <link rel="icon" href="images/fevicon.png" type="image/gif" />
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />

  <title>Edgecut</title>


  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="assets/css/bootstrap.css" />

  <!-- font awesome style -->
  <link href="assets/css/font-awesome.min.css" rel="stylesheet" />
  <!-- Custom styles for this template -->
  <link href="assets/css/style.css" rel="stylesheet" />
  <link href="assets/css/custom.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="assets/css/responsive.css" rel="stylesheet" />

</head>


<body>

   <div class="hero_area">
    <!-- header section strats -->
    <header class="header_section long_section px-0">
      <nav class="navbar navbar-expand-lg custom_nav-container ">
        <a class="navbar-brand" href="index.html">
          <span>
            Edgecut
          </span>
        </a>
        </a>
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
          <span class=""> </span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <div class="d-flex mx-auto flex-column flex-lg-row align-items-center">
            <ul class="navbar-nav  ">
              <li class="nav-item ">
                <a class="nav-link" href="index.html">Home <span class="sr-only">(current)</span></a>
              </li>
              <li class="nav-item active">
                <a class="nav-link" href="about.html"> About</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="furniture.html">Furnitures</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="blog.html">Blog</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="contact.html">Contact Us</a>
              </li>
              <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="menuDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                  Menu
                </a>
                <div class="dropdown-menu submenu" aria-labelledby="menuDropdown">
                  <ul>
                    <li class="nav-item active submenu-btn">
                      <a class="nav-link" href="about.html"> About</a>
                    </li>
                    <li class="nav-item submenu-btn">
                      <a class="nav-link" href="furniture.html">Furnitures</a>
                    </li>
                    <li class="nav-item submenu-btn">
                      <a class="nav-link" href="blog.html">Blog</a>
                    </li>
                    <li class="nav-item submenu-btn">
                      <a class="nav-link" href="contact.html">Contact Us</a>
                    </li>
                    <li class="nav-item submenu-btn">
                      <a class="nav-link" href="about.html"> About</a>
                    </li>
                    <li class="nav-item submenu-btn" >
                      <a class="nav-link" href="furniture.html">Furnitures</a>
                    </li>
                    <li class="nav-item submenu-btn">
                      <a class="nav-link" href="blog.html">Blog</a>
                    </li>
                    <li class="nav-item submenu-btn">
                      <a class="nav-link" href="contact.html">Contact Us</a>
                    </li>
                    <li class="nav-item submenu-btn">
                      <a class="nav-link" href="about.html"> About</a>
                    </li>
                    <li class="nav-item submenu-btn">
                      <a class="nav-link" href="furniture.html">Furnitures</a>
                    </li>
                    <li class="nav-item submenu-btn">
                      <a class="nav-link" href="blog.html">Blog</a>
                    </li>
                    <li class="nav-item submenu-btn">
                      <a class="nav-link" href="contact.html">Contact Us</a>
                    </li>
                    <li class="nav-item submenu-btn">
                      <a class="nav-link" href="about.html"> About</a>
                    </li>
                    <li class="nav-item submenu-btn">
                      <a class="nav-link" href="furniture.html">Furnitures</a>
                    </li>
                    <li class="nav-item submenu-btn">
                      <a class="nav-link" href="blog.html">Blog</a>
                    </li>
                    <li class="nav-item submenu-btn">
                      <a class="nav-link" href="contact.html">Contact Us</a>
                    </li>
                  </ul>
                </div>
              </li>
            </ul>
          </div>
          <div class="quote_btn-container">
            <a href="" id="userProfile" class="user-profile-btn">
              <!-- <span>
                Login
              </span> -->
              <i class="fa fa-user" aria-hidden="true"></i>
            </a>
             <div id="profileSection" class="profile-btns">
                <h4>User Name</h4>
                <ul>
                    <li><h5>Edit Profile</h5></li>
                    <li><h5>Portfolio</h5></li>
                    <li><h5>Setting</h5></li>
                    <li><h5>Logout</h5></li>
                </ul>

            </div>
          </div>
        </div>
      </nav>
    </header>
    <!-- end header section -->
  </div>
  <div class="head-buttom"></div>
    <!-- slider section -->

  <!-- about section -->

  <section class="furniture_section layout_padding">
    <div class="container">
      <div class="heading_container">

        @if ($errors->any())
            <div class="floating-alert alert-danger">
                {{ $errors->first('profile_image') }}
            </div>
        @endif

        @if (session('success'))
            <div class="floating-alert alert-success">
                {{ session('success') }}
            </div>
        @endif


        <!-- <p>
          which don't look even slightly believable. If you are going to use a passage of Lorem Ipsum, you need to be sure there isn't an
        </p> -->
      </div>
      <div class="row">
        <div class="col-md-12">
          <div class="info-box info-user-details-box">
            <div class="info-details-top">
              <div class="info-user-img-box">
                <div id="userProfilePhoto">
                    <img src="images/users/demo.png" alt="">
                </div>
                <!-- Modal Overlay -->
                    <div class="modal-overlay" id="profileModal" >
                        <div class="fiexd-manage-form">
                            <form action="{{ route('profile.upload') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <div class="profile-image-container">
                                    <label for="profile_image" class="upload-label">
                                        <i class="fa fa-camera"></i> Upload Profile Image
                                    </label>
                                    <input type="file" name="profile_image" id="profile_image" accept="image/*">
                                </div>

                                <div class="modal-actions">
                                    <button type="submit" class="btn-save">Save</button>
                                    <button type="button" class="btn-close m-2" onclick="closeModal()">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>

              </div>

              <div class="details-setting">
                <button class="details-setting-btn" id="detailsBtn">
                  <span></span>
                  <span></span>
                  <span></span>
                </button>
                <div id="detailsOptions" class="details-share-options">
                   <ul>
                    <li><h6 class="details-option"><i class="fa fa-bookmark" aria-hidden="true"></i>Save</h6></li>
                    <li><h6 class="details-option"><i class="fa fa-link" aria-hidden="true"></i>Copy to the link post</h6></li>
                </ul>
                </div>
              </div>
            </div>
            <div class="info-detail-body">
                <div claass="edit-details"><button id="editDetails" class="edit-btn">Edit</button></div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-details">
                            <h4 class="user-name">Akash Chakraborty</h4>
                            <h6 class="user-ocapation">Electrician</h6>
                            <p class="user-address">Amtali, Agartala, Tripura</p>
                            <p class="user-total-services">500+ Services</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                       <div class="qualification-details">
                        <h5 class="working-at">Freeluncer</h5>
                        <p class="height-qualification-at">TIT Indranagar</p>
                       </div>
                    </div>
                </div>
                <div class="contact-user">
                    <button  type="button" class="contact-btn" data-toggle="modal" data-target="#exampleModal" id="contactBtn">Contact</button>
                    <button class="contact-btn" id="bookBtn">Book</button>
                </div>
            </div>
                <!-- Information update Modal Overlay -->
                    <div class="modal-overlay" id="DetailsModal" >
                        <div class="fiexd-info-manage-form">
                            <form action="{{ route('user.information') }}" method="POST">
                                @csrf

                                <div class="group-form">
                                    <label for="userName" class="form-label">
                                       Name
                                    </label>
                                    <input type="text" name="username" id="userName" class="form-input">
                                </div>
                                <div class="group-form">
                                    <label for="address" class="form-label">
                                       Address
                                    </label>
                                    <input type="text" name="address" id="address" class="form-input">
                                </div>


                                <div class="modal-actions">
                                    <button type="submit" class="btn-save">Save</button>
                                    <button type="button" class="btn-close btn-close-details" onclick="closeModal()">Cancel</button>
                                </div>
                            </form>
                        </div>
                    </div>


          </div>
          <div class="info-box info-user-details-box info-about">
             <div claass="edit-info"><button id="editInfo" class="edit-btn">Edit</button></div>
              <div class="info-details">
                <h4>About</h4>
              </div>
              <div class="user-about-body">
                <p>Singer Sidhu Moosewala’s death in 2022 shocked the country after he was shot in broad daylight in his hometown. The incident took place almost three years ago, but people connected with the family are still asking questions as to why he was murdered. Lawrence Bishnoi and Goldy Brar’s gang had taken responsibility for the crime but the reason as to why this happened has been explored in a</p>
             </div>
          </div>
          <div class="info-box info-user-details-box">
            <div claass="edit-info"><button id="editInfo" class="edit-btn">Edit</button></div>
            <div class="row g-2 photo-grid-container" id="photoGrid"></div>

              <!-- Modal -->
             <div class="image-modal" id="imageModal">
                <span class="close-modal" onclick="closeModal()">×</span>

                <div class="modal-content-wrapper">
                  <button class="nav-btn prev-btn" onclick="prevImage()">‹</button>
                  <img id="modalImage" class="modal-image" src="" alt="Full View" />
                  <button class="nav-btn next-btn" onclick="nextImage()">›</button>
                </div>
              </div>
            </div>

          <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
          <div class="modal-dialog" role="document">
            <div class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Contact Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
              <div class="modal-body contact-model-body">
                <p> <i class="fa fa-phone" aria-hidden="true"></i><span class="contact-value">7005318817</spam></p>
                <p> <i class="fa fa-whatsapp" aria-hidden="true"></i><span class="contact-value">7005318817</spam></p>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              </div>
            </div>
          </div>
        </div>
          <!-- Hidden images for modal -->
        </div>


      </div>
    </div>
  </section>

  <!-- end furniture section -->

  <!-- end about section -->



  <!-- end blog section -->
  <div id="whatsApp">
    <img src="images/whatsapp1.png" alt="">
   </div>

  <!-- info section -->
  <section class="info_section long_section">

    <div class="container">
      <div class="contact_nav">
        <a href="">
          <i class="fa fa-phone" aria-hidden="true"></i>
          <span>
            Call : +01 123455678990
          </span>
        </a>
        <a href="">
          <i class="fa fa-envelope" aria-hidden="true"></i>
          <span>
            Email : demo@gmail.com
          </span>
        </a>
        <a href="">
          <i class="fa fa-map-marker" aria-hidden="true"></i>
          <span>
            Location
          </span>
        </a>
      </div>

      <div class="info_top ">
        <div class="row ">
          <div class="col-sm-6 col-md-4 col-lg-3">
            <div class="info_links">
              <h4>
                QUICK LINKS
              </h4>
              <div class="info_links_menu">
                <a class="" href="index.html">Home <span class="sr-only">(current)</span></a>
                <a class="" href="about.html"> About</a>
                <a class="" href="furniture.html">Furniture</a>
                <a class="" href="blog.html">Blog</a>
                <a class="" href="contact.html">Contact Us</a>
              </div>
            </div>
          </div>
          <div class="col-sm-6 col-md-4 col-lg-3 mx-auto">
            <div class="info_post">
              <h5>
                ONLINE FEEDS
              </h5>
              <div class="post_box">
                <div class="img-box">
                  <img src="images/f1.png" alt="">
                </div>
                <div class="img-box">
                  <img src="images/f2.png" alt="">
                </div>
                <div class="img-box">
                  <img src="images/f3.png" alt="">
                </div>
                <div class="img-box">
                  <img src="images/f4.png" alt="">
                </div>
                <div class="img-box">
                  <img src="images/f5.png" alt="">
                </div>
                <div class="img-box">
                  <img src="images/f6.png" alt="">
                </div>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="info_form">
              <h4>
                SIGN UP TO OUR NEWSLETTER
              </h4>
              <form action="">
                <input type="text" placeholder="Enter Your Email" />
                <button type="submit">
                  Subscribe
                </button>
              </form>
              <div class="social_box">
                <a href="">
                  <i class="fa fa-facebook" aria-hidden="true"></i>
                </a>
                <a href="">
                  <i class="fa fa-twitter" aria-hidden="true"></i>
                </a>
                <a href="">
                  <i class="fa fa-linkedin" aria-hidden="true"></i>
                </a>
                <a href="">
                  <i class="fa fa-instagram" aria-hidden="true"></i>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- end info_section -->

<!-- footer section -->
  <footer class="footer_section">
    <div class="container">
      <p>
        &copy; <span id="displayYear"></span> All Rights Reserved By
        <a href="https://html.design/">Free Html Templates</a>
      </p>
    </div>
  </footer>
  <!-- footer section -->

  <script src="assets/js/custom2.js"></script>
  <!-- jQery -->
  <script src="assets/js/jquery-3.4.1.min.js"></script>
  <!-- bootstrap js -->
  <script src="assets/js/bootstrap.js"></script>
  <script src="assets/js/script.js"></script>
  <!-- custom js -->
  <script src="js/custom.js"></script>
  <!-- Google Map -->
  <!-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCh39n5U-4IoWpsVGUHWdqB6puEkhRLdmI&callback=myMap"></script> -->
  <!-- End Google Map -->
 <script src="assets/js/rating.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Hide modal on load (just to be sure)
        const modal = document.getElementById('profileModal');
        modal.style.display = 'none';

        // Open modal on image click
        document.getElementById('userProfilePhoto').addEventListener('click', function() {
            modal.style.display = 'flex';
        });

        // Close modal on cancel button click
        document.querySelector('.btn-close').addEventListener('click', function() {
            modal.style.display = 'none';
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Hide modal on load (just to be sure)
        const modal = document.getElementById('DetailsModal');
        modal.style.display = 'none';

        // Open modal on image click
        document.getElementById('editDetails').addEventListener('click', function() {
            modal.style.display = 'flex';
        });

        // Close modal on cancel button click
        document.querySelector('.btn-close-details').addEventListener('click', function() {
            modal.style.display = 'none';
        });
    });
</script>


</body>

</html>
