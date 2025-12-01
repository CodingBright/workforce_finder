@extends('layouts.app')

@section('title', 'User details')

@section('content')

{{-- ===== User details section ===== --}}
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
        @elseif(session('error'))
            <div class="floating-alert alert-success">
            {{ session('error') }}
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

                                <div class="info-group-form">
                                    <label for="userName" class="info-form-label">
                                       Name
                                    </label>
                                    <input type="text" name="username" id="userName" class="info-form-input">
                                </div>
                                <div class="info-group-form">
                                    <label for="address" class="info-form-label">
                                       Address
                                    </label>
                                    <input type="text" name="address" id="address" class="info-form-input">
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
  <script src="assets/js/custom2.js"></script>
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

  <!-- end furniture section -->
@endsection
