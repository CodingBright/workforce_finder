@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

{{-- ===== User details section ===== --}}
<div class="head-buttom"></div>
    <!-- slider section -->
    <section class="service-filter">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                <div class="services-section">
                    <div class="search-section">
                        <form class="search-form">
                            <input type="text" name="search" placeholder="Search here" id="search" class="search-input">
                            <button type="submit" class="search-submit">Search</button>
                        </form>
                    </div>
                    <div class="service-category">
                    <input type="button" class="category-button" name="Technician" id="Technician" value="Technician">
                    <input type="button" class="category-button" name="Electrician" id="Electrician" value="Electrician">
                    <input type="button" class="category-button" name="Tutor" id="Tutor" value="Tutor">
                    </div>
                </div>
                </div>
            </div>
        </div>
    </section>

  <!-- about section -->
    <section class="furniture_section layout_padding">
        <div class="container">
        <div class="category-container">
        <h3 class="category-title" id="categoryTitle">
          Category You May Like
        </h3>
      </div>
        <div class="row">
            <div class="col-md-6 col-lg-4">
              <div class="box">
                <a href="#">
                  <div class="price_box">
                      <h6 class="price_heading">
                        <div class="stars-outer" data-rating="3.5">
                          <div class="stars-inner"></div>
                        </div>
                      </h6>
                      <h6 class="location">
                          <span class="location-symbol"><i class="fa fa-map-marker" aria-hidden="true"></i></span>
                          <span class="location-name">Agartala</span>
                      </h6>
                  </div>
                  <div class="img-box">
                    <img src="images/users/demo.png" alt="">
                  </div>
                  <div class="detail-box">
                      <h6>Rakesh Nath</h6>
                      <h5>
                          Technicians
                      </h5>
                  </div>
                </a>
              </div>
            </div>
            <div class="col-md-6 col-lg-4">
              <div class="box">
                <a href="#">
                  <div class="price_box">
                      <h6 class="price_heading">
                       <div class="stars-outer" data-rating="2">
                          <div class="stars-inner"></div>
                        </div>
                      </h6>
                      <h6 class="location">
                          <span class="location-symbol"><i class="fa fa-map-marker" aria-hidden="true"></i></span>
                          <span class="location-name">Agartala</span>
                      </h6>
                  </div>
                  <div class="img-box">
                    <img src="images/users/demo.png" alt="">
                  </div>
                  <div class="detail-box">
                    <h6>Rakesh Nath</h6>
                  <h5>
                      Electricians
                  </h5>
                  </div>
                </a>
              </div>
            </div>
            <div class="col-md-6 col-lg-4">
              <div class="box">
                <a href="#">
                  <div class="price_box">
                      <h6 class="price_heading">
                        <div class="stars-outer" data-rating="3">
                          <div class="stars-inner"></div>
                        </div>
                      </h6>
                      <h6 class="location">
                          <span class="location-symbol"><i class="fa fa-map-marker" aria-hidden="true"></i></span>
                          <span class="location-name">Agartala</span>
                      </h6>
                  </div>
                  <div class="img-box">
                  <img src="images/users/demo2.png" alt="">
                  </div>
                  <div class="detail-box">
                    <h6>Rakesh Nath</h6>
                  <h5>
                      Tutors
                  </h5>
                  </div>
                </a>
              </div>
            </div>
        </div>
      </div>
    </section>

@endsection
