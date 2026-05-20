<?php
   /**
   * Template Name: Upcoming
   */
   get_header('upcoming'); ?>
   <section class="home-section">
        <div class="container-fluid">
			   <video class="background-video" autoplay muted loop>
                <source class="m-hide" src="https://keystone.work/wp-content/uploads/2024/09/banner-vedio.mp4" type="video/mp4">
                <source class="m-show" src="https://keystone.work/wp-content/uploads/2024/09/mobile-vedio.mp4" type="video/mp4">
              </video>
			<div class="home-slider">
				<div class="banner-text">
                    <h1>We listened closer, we <br> looked deeper, so you <br> could <i>live happier</i></h1>
                    <p>GURUGRAM, HARYANA <span>|</span> 3&4 BHK APARTMENTS <span>|</span> UNDER CONSTRUCTION</p>
                    <div class="btn_banner">
                        <a class="c_btn dark_btn" href="#Book-a-site-visit">BOOK A SITE VISIT <img
                                src="<?php echo get_stylesheet_directory_uri(); ?>/images/arrow.svg" alt="arrow"></a>
                    </div>
                </div> 
			</div>
			
         <!--   <div class="swiper home-slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <img class="m-hide" src="<?php echo get_stylesheet_directory_uri(); ?>/images/banner.webp" alt="banner">
                        <img class="m-show" src="<?php echo get_stylesheet_directory_uri(); ?>/images/mobile-banner.webp" alt="banner">

                    </div>
                     <div class="swiper-slide"><img src="images/banner2.webp" alt="banner"></div> 
                </div>
                <div class="banner-text">
                    <h1>We listened closer, we looked deeper, so you could <i>live happier</i></h1>
                    <p>GURUGRAM, HARYANA <span>|</span> 3&4 BHK APARTMENTS <span>|</span> UNDER CONSTRUCTION</p>
                    <div class="btn_banner">
                        <a class="c_btn dark_btn" href="#Book-a-site-visit">BOOK A SITE VISIT <img
                                src="<?php echo get_stylesheet_directory_uri(); ?>/images/arrow.svg" alt="arrow"></a>
                    </div>
                </div>
                <div class="arrow-slider bottom_slider white-arrow">
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
			--> 
        </div>
    </section>

<!--     <section class="vedio-sec sec-padd-t">
        <div class="container-fluid">
            <div class="video-container">
                <video id="myVideo">
                    <source src="<?php echo get_stylesheet_directory_uri(); ?>/images/keystone_vedio.mp4" type="video/mp4">
                </video>
                <div class="play-button" id="playButton"><img src="<?php echo get_stylesheet_directory_uri(); ?>/images/play-icon.svg" alt=""></div>
            </div>
            </div>
    </section> -->
<!--     <section class="vedio-sec sec-padd">
        <div class="container-fluid">
              <div class="vedio_container">
            <iframe class="responsive-iframe" src="https://www.youtube.com/embed/gR_Ip7--E-4?si=sA61-01-Djvq0QWG" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
            </iframe>
        </div>
             <div class="video-container">
                <video id="myVideo">
                    <source src="images/vedio.mp4" type="video/mp4">
                </video>
                <div class="play-button" id="playButton"><img src="images/play-icon.svg" alt=""></div>
            </div>  
        </div>

    </section> -->

    <section class="sec-padd-t bg-gray season_sec">
        <div class="container-fluid">
            <p class="sub-title m-show">SEASONS BY NUMBERS</p>

            <div class="row justify-content-between">
                <div class="col-md-5">
                    <p class="sub-title m-hide">SEASONS BY NUMBERS</p>
                    <div class="countable-section">
                        <ul>
                            <li><span class="count" data-target="4">0</span> Acres <sub>(approximately)</sub></li>
                            <li><span class="count" data-target="3">0</span><span>&</span><span class="count"
                                    data-target="4">0</span> BHKs</li>
                            <li><span class="count" data-target="2">0</span> Exclusive Towers</li>
                            <li><span class="count" data-target="175">0</span> Apartments</li>
                            <li><span class="count" data-target="100">0</span>% Open Areas <sub>(at DIFFERENT
                                    LEVELS)</sub></li>
                            <li><span class="count" data-target="90">0</span>% Vehicle Free Zones </li>
                        </ul>
                    </div>

                </div>
                <div class="col-md-7">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/season-img.webp" alt="">

                </div>
            </div>
        </div>
        <section class="animation-section m-hide" data-animation-path="<?php echo get_stylesheet_directory_uri(); ?>/js/Theres-a-voice-calling-out-to-you.json">
            <div class="circle-animation"></div>
        </section>
		 <section class="animation-section m-show pb-5" data-animation-path="<?php echo get_stylesheet_directory_uri(); ?>/js/Voice-of-Wellness-mobile.json">
            <div class="circle-animation"></div>
        </section>
    </section>

    <section id="Apartments" class="sec-padd bg-gray2 apartment-sec">
        <div class="border-heading">
            <h2><span>Apartments</span></h2>
        </div>
        <div class="container-fluid">
            <div class="row g-4 justify-content-between">
                <div class="col-md-4">
                    <div class="flex-main">
                        <div class="flex-top">
                            <p class="sub-title">ENTRANCE</p>
                            <h2 class="heading2">A drop off that <i>raises expectations</i></h2>
                        </div>
                        <div class="flex-bottom m-hide">
                            <h4>Unmissable grand entrance Discreet service entrance</h4>
                            <h5>Savour the first kiss of luxury, as a grand gateway welcomes both residents and guests,
                                leading
                                them into the heart of the property.</h5>
                        </div>
                    </div>

                </div>
                <div class="col-md-7">
                    <div class="swiper half-slider slider_bottom">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/apartment/apartment1.webp" alt="banner">
                                <p>a grand gateway</p>
                            </div>
                            <div class="swiper-slide">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/apartment/apartment2.webp" alt="banner">
                                <p>DROP-OFF PLAZA</p>
                            </div>
                        </div>
                        <div class="arrow-slider outer-arrow dark-arrow">
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-pagination"></div>
                        </div>
                    </div>
                    <div class="flex-bottom m-show">
                        <h4>Unmissable grand entrance <br> Discreet service entrance</h4>
                        <h5>Savour the first kiss of luxury, as a grand gateway welcomes both residents and guests,
                            leading
                            them into the heart of the property.</h5>
                    </div>
                </div>
            </div>
        </div>


    </section>

    <section id="elegent_sec1" class="sec-padd bg-gray elegent_sec">
        <div class="container-fluid">
            <p class="sub-title text-center mb-0">AN ELEGANT FOYER</p>
            <h2 class="heading2 text-center">Arrival experience leading to the <i>two towers</i></h2>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="img-effect">
                        <div class="img-div">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/elegent/elegent1.webp" alt="">
                        </div>
                        <p>THE FOYER</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="img-effect">
                        <div class="img-div">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/elegent/elegent2.webp" alt="">
                        </div>
                        <p>An Uplifting Elevator Lobby</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="sec-padd bg-gray2 elegent_sec">
        <div class="container-fluid">
            <p class="sub-title mb-0">INTERIORS</p>
            <h2 class="heading2">Where life’s best <br> moments flourish</h2>

            <div class="swiper two-slider slider_top slider_p">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/interiors/INTERIORS1.webp" alt="banner">
                        <p>MASTER BEDROOM 1 </p>
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/interiors/INTERIORS2.webp" alt="banner">
                        <p>MASTER BEDROOM 2 / Parents Bedroom</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/interiors/INTERIORS3.webp" alt="banner">
                        <p>Kids Bedroom</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/interiors/INTERIORS4.webp" alt="banner">
                        <p>Living area</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/interiors/INTERIORS5.webp" alt="banner">
                        <p>Entrance corridor</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/interiors/INTERIORS6.webp" alt="banner">
                        <p>Balcony</p>
                    </div>
                </div>
                <div class="arrow-slider top-arrow dark-arrow">
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>
    </section>

    <section class="sec-padd-b bg-gray2 collapse_sec">
        <div class="container-fluid">
            <h2 class="m-heading">Personalise your apartment with unique <br>
                interior themes inspired by the four seasons</h2>
            <p class="sub-heading">Look on the inside, never only outside</p>

        </div>
        <div class="accordion space-top" id="accordionWeb">
            <div class="accordion-item">
                <h2 class="accordion-header" id="SUMMER">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                        SUMMER
                    </button>
                </h2>
                <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="SUMMER"
                    data-bs-parent="#accordionWeb">
                    <div class="accordion-body">
                        <div class="flex-main-group">
                            <div class="left-flex">
                                <p>Sun-kissed grass. Varying shades to enhancethe clear blue skies.</p>
                                <p>A season of calmand harmony, this palette capturesunbridled joy.</p>
                            </div>
                            <div class="right-flex">
                                <div class="group-img">
                                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/summer-img.webp" alt="summer">
                                </div>
                                <ul class="color_group">
                                    <li><span style="background: #688F6C;"></span></li>
                                    <li><span style="background: #6994B6;"></span></li>
                                    <li><span style="background: #C9B8A4;"></span></li>
                                    <li><span style="background: #FEE0C7;"></span></li>
                                    <li><span style="background: #DFC1AA;"></span></li>
                                    <li><span style="background: #A2C5E7;"></span></li>
                                    <li><span style="background: #CDC1A7;"></span></li>


                                </ul>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingTwo">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                        SPRING
                    </button>
                </h2>
                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                    data-bs-parent="#accordionWeb">
                    <div class="accordion-body">
                        <div class="flex-main-group">
                            <div class="left-flex">
                                <p>The soft pastel hues of flowers blooming.
                                    Vibrant, fresh green foliage. Hints of cherry blossoms.</p>
                                <p>A time for renewal and growth, this palette evokes a sense of peace.</p>
                            </div>
                            <div class="right-flex">
                                <div class="group-img">
                                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/summer-img.webp" alt="summer">
                                </div>
                                <ul class="color_group">
                                    <li><span style="background: #688F6C;"></span></li>
                                    <li><span style="background: #6994B6;"></span></li>
                                    <li><span style="background: #C9B8A4;"></span></li>
                                    <li><span style="background: #FEE0C7;"></span></li>
                                    <li><span style="background: #DFC1AA;"></span></li>
                                    <li><span style="background: #A2C5E7;"></span></li>
                                    <li><span style="background: #CDC1A7;"></span></li>


                                </ul>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingThree">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                        AUTUMN
                    </button>
                </h2>
                <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                    data-bs-parent="#accordionWeb">
                    <div class="accordion-body">
                        <div class="flex-main-group">
                            <div class="left-flex">
                                <p>The aesthetic fall of vividly coloured leaves.
                                    Deep reds. Warm oranges. Golden yellows. Rich browns.</p>
                                <p>A period of letting go,
                                    this palette creates the perfect canvas for introspection.</p>
                            </div>
                            <div class="right-flex">
                                <div class="group-img">
                                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/summer-img.webp" alt="summer">
                                </div>
                                <ul class="color_group">
                                    <li><span style="background: #688F6C;"></span></li>
                                    <li><span style="background: #6994B6;"></span></li>
                                    <li><span style="background: #C9B8A4;"></span></li>
                                    <li><span style="background: #FEE0C7;"></span></li>
                                    <li><span style="background: #DFC1AA;"></span></li>
                                    <li><span style="background: #A2C5E7;"></span></li>
                                    <li><span style="background: #CDC1A7;"></span></li>


                                </ul>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="accordion-item">
                <h2 class="accordion-header" id="headingFour">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                        WINTER
                    </button>
                </h2>
                <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                    data-bs-parent="#accordionWeb">
                    <div class="accordion-body">
                        <div class="flex-main-group">
                            <div class="left-flex">
                                <p>Magical winter landscapes.
                                    Greys kissed by earthy neutral earthy hues. Juxtaposed with wood.</p>
                                <p>A postcard of a dreamy life,
                                    This palette cleverly unites cool and warm
                                    tones.</p>
                            </div>
                            <div class="right-flex">
                                <div class="group-img">
                                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/summer-img.webp" alt="summer">
                                </div>
                                <ul class="color_group">
                                    <li><span style="background: #688F6C;"></span></li>
                                    <li><span style="background: #6994B6;"></span></li>
                                    <li><span style="background: #C9B8A4;"></span></li>
                                    <li><span style="background: #FEE0C7;"></span></li>
                                    <li><span style="background: #DFC1AA;"></span></li>
                                    <li><span style="background: #A2C5E7;"></span></li>
                                    <li><span style="background: #CDC1A7;"></span></li>
                                </ul>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="sec-padd-b bg-gray2 well_sec">
        <div class="container-fluid">
            <p class="sub-title text-center mb-0">IN PURSUIT OF WELLNESS</p>
            <h2 class="heading2 text-center mb_6">Begin your journey of living well</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="c_card">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/well1.webp" alt="">
                        <div class="card_content">
                            <div class="card-icon">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/well-icon1.svg" alt="">
                            </div>
                            <div class="card_text">
                                <h3>More sunlight to help you sleep better</h3>
                                <p>Paradoxical as it may sound, sunlight does help a person sleep better.
                                    That’s why we designed our homes uniquely, to invite more sunlight.

                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="c_card">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/well2.webp" alt="">
                        <div class="card_content">
                            <div class="card-icon">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/well-icon2.svg" alt="">
                            </div>
                            <div class="card_text">
                                <h3>Take a breath of fresh air</h3>
                                <p>Air purification systems at home let you enjoy better air quality that’s within WHO
                                    safe limits.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="c_card">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/well3.webp" alt="">
                        <div class="card_content">
                            <div class="card-icon">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/well-icon3.svg" alt="">
                            </div>
                            <div class="card_text">
                                <h3>EV Charging point</h3>
                                <p>100% basement parking (approximately 400). Access to 1 EV charging point per
                                    apartment.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="sec-padd bg-gray apartment-sec terrance_Sec">

        <div class="container-fluid">
            <div class="row g-4 justify-content-between">
                <div class="col-md-4">
                    <div class="flex-main">
                        <div class="flex-top">
                            <p class="sub-title">TERRACE</p>
                            <h2 class="heading2">Recharge on top <br>
                                of the world</h2>
                        </div>
                        <div class="flex-bottom m-hide">

                            <h5>Crowning the top of the towers, this exquisitely landscaped terrace, set against the
                                backdrop of the Aravalli Hills, transforms an otherwise neglected space into a vibrant
                                hub for relaxation and social gatherings.</h5>
                        </div>
                    </div>

                </div>
                <div class="col-md-7">
                    <div class="swiper half-slider slider_bottom">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Terrace/Terrace1.webp" alt="banner">
                                <p>landscaped terrace</p>
                            </div>
                            <div class="swiper-slide">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Terrace/Terrace2.webp" alt="banner">
                                <p>TERRACE LOUNGE</p>
                            </div>
                            <div class="swiper-slide">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Terrace/Terrace3.webp" alt="banner">
                                <p>landscaped terrace</p>
                            </div>
                        </div>
                        <div class="arrow-slider outer-arrow dark-arrow">
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                            <div class="swiper-pagination"></div>
                        </div>
                    </div>
                    <div class="flex-bottom m-show">

                        <h5>Crowning the top of the towers, this exquisitely landscaped terrace, set against the
                            backdrop of the Aravalli Hills, transforms an otherwise neglected space into a vibrant
                            hub for relaxation and social gatherings.</h5>
                    </div>
                </div>
            </div>
        </div>
        <section class="animation-section m-hide" data-animation-path="<?php echo get_stylesheet_directory_uri(); ?>/js/Ripples-of-Well-being.json">
            <div class="circle-animation"></div>
        </section>
		 <section class="animation-section m-show" data-animation-path="<?php echo get_stylesheet_directory_uri(); ?>/js/Ripples-of-Well-being-mobile.json">
            <div class="circle-animation ripple_svg"></div>
        </section>

    </section>

    <section id="Clubhouse" class="sec-padd-t bg-gray2 apartment-sec club_house">
        <div class="border-heading">
            <h2>CLUBHOUSE</h2>
        </div>
        <div class="container-fluid">
            <div class="row g-4 justify-content-between">

                <div class="col-md-7">
                    <h2 class="heading2 m-show">Soak in lush, never <br> just the luxe</h2>

                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Club-Landscape.webp" alt="">
                </div>
                <div class="col-md-4">
                    <div class="flex-main">
                        <div class="flex-top">

                            <h2 class="heading2 m-hide">Soak in lush, never just the luxe</h2>
                        </div>
                        <div class="flex-bottom">
                            <h4>Triple Level Clubhouse</h4>
                            <h5>Designed to be the hub of activity, the clubhouse cleverly balances power-packed moments
                                with serenity through its innovative design.

                            </h5>
                            <h5>Inspired by Zen minimalism, the whole space centres on simplicity and the profound
                                beauty of empty spaces. Brought to life through landscape ramps that harmoniously
                                integrate the building with its surroundings. </h5>
                            <h5>What you get is a tranquil sanctuary that houses the potential for powerful connections.
                            </h5>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <section class="sec-padd bg-gray2 amenities-sec">
        <h2 class="s-heading">Amenities</h2>
        <div class="container-fluid">
            <div class="swiper slider_p two-half-slider slider_bottom">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Amenities/amenities4.webp" alt="banner">
                        <p>The parametric reception counter</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Amenities/amenities2.webp" alt="banner">
                        <p>Double-height banquet hall</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Amenities/amenities6.webp" alt="banner">
                        <p>Pre function Area</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Amenities/amenities1.webp" alt="banner">
                        <p>Gym</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Amenities/amenities3.webp" alt="banner">
                        <p>Salon</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Amenities/amenities5.webp" alt="banner">
                        <p>Banquet</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Amenities/amenities7.webp" alt="banner">
                        <p>Activity hall</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Amenities/amenities8.webp" alt="banner">
                        <p>Mini theatre</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Amenities/amenities9.webp" alt="banner">
                        <p>SPA</p>
                    </div>
                </div>
                <div class="arrow-slider outer-arrow dark-arrow">
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>

        </div>
    </section>

    <section class="sec-padd bg-gray season_sec temple_Sec">
        <div class="container-fluid">
            <div class="row justify-content-between">
                <div class="col-md-5"> 
                    <div class="flex-main">
                        <div class="flex-top">
                            <p class="sub-title ">VEDIC TEMPLE</p>
                            <h2 class="heading2 ">Modern spirituality <br> rooted in ancient <br> <i>vedic traditions</i>
                            </h2>
                        </div>
                        <div class="flex-bottom m-hide">
                            <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/circle-mix.svg" alt="">
                            <h5>Connect with yourself in this spiritual sanctuary that offers residents a place of
                                solace and peace.</h5>
                        </div>
                    </div>


                </div>
                <div class="col-md-7">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/temple.webp" alt="">
                    <div class="flex-bottom m-show">
                        <img src="<?php echo get_template_directory_uri(); ?>/images/circle-mix.svg" alt="">
                        <h5>Connect with yourself in this spiritual sanctuary that offers residents a place of
                            solace and peace.</h5>
                    </div>

                </div>
            </div>
        </div>

    </section>

    <section class="bg-gray2 star_sec">
        <div class="container-fluid">
            <section class="animation-section m-hide" data-animation-path="<?php echo get_stylesheet_directory_uri(); ?>/js/Well-Being-Starts-Here.json">
                <div class="circle-animation"></div>
            </section>
			<section class="animation-section m-show" data-animation-path="<?php echo get_stylesheet_directory_uri(); ?>/js/In-pursuit-of-wellness-mobile.json">
                <div class="circle-animation"></div>
            </section>
        </div>
    </section>

    <section id="Gallery" class="sec-padd bg-gray2 gallery_sec">
        <div class="border-heading">
            <h2>GALLERY</h2>
        </div>
        <div class="container-fluid">
            <h2 class="heading2">Not just premium, <br>
                but also practical</h2>

            <div class="swiper two_slider slider_top slider_p">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Gallery/gallery1.webp" alt="banner">
                        <p>Lush lawns</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Gallery/gallery3.webp" alt="banner">
                        <p>Refreshingly natural outdoor seating</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Gallery/gallery5.webp" alt="banner">
                        <p>Amphitheatre</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Gallery/gallery2.webp" alt="banner">
                        <p>Pool with 6 Whirpools</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Gallery/gallery6.webp" alt="banner">
                        <p>HALF BASKETBALL COURT</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Gallery/gallery4.webp" alt="banner">
                        <p>LAWN TENNIS COURT</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Gallery/gallery1.webp" alt="banner">
                        <p>Lush lawns</p>
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/Gallery/gallery3.webp" alt="banner">
                        <p>Refreshingly natural outdoor seating</p>
                    </div>



                </div>
                <div class="arrow-slider top-arrow dark-arrow">
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <!-- <div class="swiper-pagination"></div> -->
                </div>
            </div>
        </div>
    </section>


    <section class="bg-gray2 star_animation">
        <div class="container-fluid">
            <section class="animation-section m-hide" data-animation-path="<?php echo get_stylesheet_directory_uri(); ?>/js/Sustainability-Certification.json">
                <div class="circle-animation"></div>
            </section>
			 <section class="animation-section m-show pt-5" data-animation-path="<?php echo get_stylesheet_directory_uri(); ?>/js/Sustainability-mobile.json">
                <div class="circle-animation"></div>
            </section>
        </div>
    </section>


    <section id="Plan" class="sec-padd bg-gray floor_sec">
        <div class="border-heading">
            <h2>PLANS</h2>
        </div>
        <div class="container-fluid">
            <div class="row g-4">
                <div class="col-md-12 col-7">
                    <p class="sub-title mb-0">MASTER PLAN</p>
                </div>
                <div class="col-md-5 col-9">
                    <h2 class="heading2">Revolutionary design to <br> help you <i>evolve</i></h2>
                </div>
                <div class="col-md-7 col-3">
                    <div class="circle-n">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/n-circle.svg">
                    </div>
                </div>
                <div class="col-md-12 mt-5">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/floor-img.webp" alt="">
                </div>
            </div>

        </div>
    </section>

    <section class="sec-padd-b bg-gray unit_sec wrapper-space">
        <div class="container-fluid">
            <p class="sub-title mb-0">UNIT PLANS</p>
            <h2 class="heading2">Planned to floor you</h2>
            <div class="swiper one-half slider_top">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/unit/3bhk1.webp" alt="banner">
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/unit/3bhk2.webp" alt="banner">
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/unit/3bhk3.webp" alt="banner">
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/unit/3bhk4.webp" alt="banner">
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/unit/3bhk5.webp" alt="banner">
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/unit/4bhk1.webp" alt="banner">
                    </div>
                    <div class="swiper-slide">
                        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/unit/4bhk2.webp" alt="banner">
                    </div>
                </div>
                <div class="arrow-slider top-arrow dark-arrow ">
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>

        </div>
    </section>

    <section id="Location" class="sec-padd bg-gray2 map_sec flex-h5 height_100">
        <div class="container-fluid">
            <div class="row g-4 justify-content-between">
                <div class="col-md-4">
                    <div class="flex-main">
                        <div class="flex-top">
                            <p class="sub-title">LOCATION</p>
                            <h2 class="heading2">Not just an address, a testament to comfort, convenience and well-being
                            </h2>
                        </div>
                        <div class="flex-bottom">
                            <div class="m-show">
                                <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/map.webp" alt="">
                            </div>
                            <h5>Nestled in the tranquil yet dynamic Sector 77 near Hyatt Regency in Gurugram, Keystone
                                Seasons stands as a beacon of luxurious and sustainable living amidst the urban sprawl.
                            </h5>
                            <h5>With reduced commute times, a boost to mental and physical well-being and access to
                                everything your life needs, this haven of wellness epitomizes the pinnacle of modern
                                urban living.</h5>
                        </div>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="m-hide">
                    <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/map.webp" alt="">
                </div>
                </div>
            </div>
        </div>
    </section>

  <section class="vedio-sec sec-padd-b">
        <div class="container-fluid">
              <div class="vedio_container">
            <iframe class="responsive-iframe" src="https://www.youtube.com/embed/gR_Ip7--E-4?si=sA61-01-Djvq0QWG" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
            </iframe>
        </div>
            <!-- <div class="video-container">
                <video id="myVideo">
                    <source src="images/vedio.mp4" type="video/mp4">
                </video>
                <div class="play-button" id="playButton"><img src="images/play-icon.svg" alt=""></div>
            </div> -->
        </div>

    </section>

<section class="sec-padd-b bg-gray21 amenities-sec" id="Construction">
        <h2 class="s-heading">Construction Update</h2>
        <div class="container-fluid">
            <div class="swiper slider_p two-half-slider slider_bottom">
                <div class="swiper-wrapper">
					<div class="swiper-slide">
							  <div class="vedio-sec big_vedio"> 
							    <div class="vedio_container">
<iframe class="responsive-iframe" src="https://www.youtube.com/embed/ReU7bHhFNwM?si=ZCKV_PUEnipNkSH3" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
            </iframe>
							  </div>
								   </div>
							  <p>Construction update - February 2026</p>
    </div>
					
					<div class="swiper-slide">
							  <div class="vedio-sec big_vedio"> 
							    <div class="vedio_container">
<iframe class="responsive-iframe" src="https://www.youtube.com/embed/Sh6zIyFEMr8?si=jglOnJRkqhnu6a8e" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
            </iframe>
							  </div>
								   </div>
							  <p>Construction update - January 2026</p>
    </div>
					
					<div class="swiper-slide">
							  <div class="vedio-sec big_vedio"> 
							    <div class="vedio_container">
<iframe class="responsive-iframe" src="https://www.youtube.com/embed/HDx4kE-RD2o?si=o2DU0VcW4PgtF3-H" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
            </iframe>
							  </div>
								   </div>
							  <p>Construction update - December 2025</p>
    </div>
					
								<div class="swiper-slide">
							  <div class="vedio-sec big_vedio"> 
							    <div class="vedio_container">
<iframe class="responsive-iframe" src="https://www.youtube.com/embed/xR0a19FNprk?si=pwFCfk-x-trg9iqL" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
            </iframe>
							  </div>
								   </div>
							  <p>Construction update - November 2025</p>
    </div>
					
								<div class="swiper-slide">
							  <div class="vedio-sec big_vedio"> 
							    <div class="vedio_container">
<iframe class="responsive-iframe" src="https://www.youtube.com/embed/hBXpjgzKt90?si=yqq_Pr3_zq8_RsQq" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
            </iframe>
							  </div>
								   </div>
							  <p>Construction update - October 2025</p>
    </div>
							<div class="swiper-slide">
							  <div class="vedio-sec big_vedio"> 
							    <div class="vedio_container">
<iframe class="responsive-iframe" src="https://www.youtube.com/embed/_tLrJ4l5Xp4?si=-4btFURfYURB61J0" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
            </iframe>
							  </div>
								   </div>
							  <p>Construction update - September 2025</p>
    </div>
					
					<div class="swiper-slide">
							  <div class="vedio-sec big_vedio"> 
							    <div class="vedio_container">
<iframe class="responsive-iframe" src="https://www.youtube.com/embed/t1STaPX1rck?si=Fe828NMQCCsuNGVn" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
            </iframe>
							  </div>
								   </div>
							  <p>Construction update - August 2025</p>
    </div>
					
						 
							 <div class="swiper-slide">
							  <div class="vedio-sec big_vedio"> 
							    <div class="vedio_container">
<iframe class="responsive-iframe" src="https://www.youtube.com/embed/FFON9Fd5c3w?si=uF1B0W_6qeSXXNq9" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
            </iframe>
							  </div>
								   </div>
							  <p>Construction update - july 2025</p>
    </div>
					
					 <div class="swiper-slide">
							  <div class="vedio-sec big_vedio"> 
							    <div class="vedio_container">
<iframe class="responsive-iframe" src="https://www.youtube.com/embed/91BgxFxnZ3Q?si=kX16bSY1oXJByzkU" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
            </iframe>
							  </div>
								   </div>
							  <p>Progress Update – June 2025</p>
    </div>
					 <div class="swiper-slide">
							  <div class="vedio-sec big_vedio"> 
							    <div class="vedio_container">
<iframe class="responsive-iframe" src="https://www.youtube.com/embed/2Jt8RCtUkt0?si=kMMQ0Mi0qAI1iROD" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
            </iframe>
							  </div>
								   </div>
							  <p>Construction Update: 10 Feb - 30 April’25</p>
    </div>
					
					
						  <div class="swiper-slide">
      <img src="https://keystone.work/wp-content/uploads/2025/07/5th-May.webp" alt="banner">
							  <p>Shuttering work Basement 2 - 5th May</p>
    </div>
						  <div class="swiper-slide">
      <img src="https://keystone.work/wp-content/uploads/2025/07/10-april.webp" alt="banner">
							  <p> Raft Work - 10th Apr</p>
    </div>
			<div class="swiper-slide">
      <img src="https://keystone.work/wp-content/uploads/2025/07/25-march.webp" alt="banner">
				 <p>Reinforcement Work - 25th Mar</p>
    </div>
			<div class="swiper-slide">
      <img src="https://keystone.work/wp-content/uploads/2025/07/10th-March.webp" alt="banner">
				 <p>EPDM work on PCC before Foundation Raft - 10th Mar</p>
    </div>		
    <div class="swiper-slide">
      <img src="https://keystone.work/wp-content/uploads/2025/07/28th-February.webp" alt="banner">
		 <p>PCC Raft work completed - 28th Feb</p>
    </div>
      
    <div class="swiper-slide">
      <img src="https://keystone.work/wp-content/uploads/2025/04/image08.webp" alt="banner">
        <p>
			Neev poojan
		</p>
    </div>
    <div class="swiper-slide">
      <img src="https://keystone.work/wp-content/uploads/2025/04/image6.webp" alt="banner"> 
		<p>
			Neev poojan
		</p>
    </div>

    <div class="swiper-slide">
      <img src="https://keystone.work/wp-content/uploads/2025/04/image4.webp" alt="banner"> 
		<p>
			Neev poojan
		</p>
    </div>

    <div class="swiper-slide">
      <img src="https://keystone.work/wp-content/uploads/2025/04/image2.webp" alt="banner"> 
		<p>
			Neev poojan
		</p>
    </div> 
  </div>
                <div class="arrow-slider outer-arrow dark-arrow">
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>

        </div>
    </section>
    <section class="sec-padd bg-gray client_sec">
        <div class="container-fluid">
            <p class="sub-title">TESTIMONIALS</p>
            <div class="row">
                <div class="col-md-9">
                    <div class="swiper slider_bottom  single-slider">
                        <div class="swiper-wrapper">
                            <div class="swiper-slide">
                                <div class="client_says">
                                    <p>I have known Vaibhav Tapdiya since 2013 while he was leading development of the nature resort at Damdama, Gurgaon on behalf of Dhoot Group. The hotel was built at flying speed with fabulous quality. We shared a wonderful working relationship during and even after completion. I appreciate his basic core values of transparency, commitment, and attitude of 'do whatever it takes' and 'customer first', which very few people possess. Given a chance, I would love to do more business in future and recommend to utilising abilities of system based aggressive implementation. His commitment and passion to complete the project was note worthy. </p>
                                    <div class="client-info">
                                        <p><span>DILPREET SINGH BINDRA</span> | Area Director of Operations, North India, Bhutan & Nepal Marriott Hotels India Pvt Ltd</p>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide">
                                <div class="client_says">
                                    <p>We opened offices in Time Tower Building in 2017. Since beginning our relationship has been professional with Vaibhav Tapdiya who led the negotiations. He finished interior work absolute on time with promised quality. Ever since we have enjoyed our experience as client, tenant. We appreciate transparency and response system that has helped this relationship lively till date. </p>
                                    <div class="client-info">
                                        <p><span>PRIYANKA VERMA</span> | Manager Administration | International Business | Alibaba Mobile Business Group</p>
                                    </div>
                                </div>
                            </div>

                            <div class="swiper-slide">
                                <div class="client_says">
                                    <p>It's been a delight working with you over the years and your eye for detail has been exceptional. The hands-on approach along with you providing audience to feedback and then incorporating in your project have attributed to success of your project in Gurgaon. Honestly, there isn't any shortcomings and in fact want to complement you on timely project delivery and forthright business dealings. </p>
                                    <div class="client-info">
                                        <p><span>Peush Jain</span> | Executive Director, CBRE | Head - North & East India, Advisory & Transaction Services</p>
                                    </div>
                                </div>
                            </div>
							  <div class="swiper-slide">
                                <div class="client_says">
                                   <p>I have known Mr. Vaibhav Tapdiya for over 20 years and have had the pleasure of being an investor in two of his earlier projects namely, TIME RESIDENCY &amp; TIME TOWER. Both these projects delivered exponential returns, much exceeding my expectations in terms of quality and value. <br> Given my positive experience, I am now a proud customer in his latest venture, KEYSTONE SEASONS. Over the years I’ve seen Mr. Tapdiya grow into an exceptional and inspiring figure in the real estate industry. His commitment to excellence is unwavering and I have no doubt that he will deliver more than what he has promised with Keystone Seasons. <br>I am confident that in years to come KEYSTONE will emerge as one of the top developers in Gurgaon, continuing to set new standards in quality and integrity in real estate. </p>
                                    <div class="client-info">
                                        <p><span>Pankaj Tyagi </span></p>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="arrow-slider outer-arrow dark-arrow">
                            <div class="swiper-button-next"></div>
                            <div class="swiper-button-prev"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="Book-a-site-visit" class="sec-padd bg-gray2 contact_sec">
        <div class="container-fluid">
            <p class="sub-title">ENQUIRY FORM</p>
			<?php echo do_shortcode(' [contact-form-7 id="3800b37" title="Upcoming Enquiry Form"]'); ?>
   
        </div>
    </section>


<section class="sec-padd bg-gray amenities-sec">
        <h2 class="heading2 text-center mb_6">Past Project</h2>
        <div class="container-fluid">
            <div class="swiper slider_p two-half-slider slider_bottom">
                <div class="swiper-wrapper">
					 <div class="swiper-slide">
						 <a href="https://keystone.work/portfolio/destination-for-corporate-headquarters/" target="_blank">
                        <img src="https://keystone.work/wp-content/uploads/2024/12/past2.webp" alt="banner">
							 </a>
                      <p>
						  Destination for Corporate Headquarters
						</p>
                    </div>
					<div class="swiper-slide">
						<a href="https://keystone.work/portfolio/destination-for-professionals/" target="_blank">
                        <img src="https://keystone.work/wp-content/uploads/2024/12/past3.webp" alt="banner">
						</a>
                        <p>
							Destination for Professionals
						</p>
                    </div>
                    <div class="swiper-slide">
						<a href="https://keystone.work/portfolio/homes-for-learned-power-people/" target="_blank">
                        <img src="https://keystone.work/wp-content/uploads/2024/12/past06.webp" alt="banner">
						</a>
                       <p>
						   Homes for learned Power People
						</p>
                    </div>
                    <div class="swiper-slide">
						<a href="https://keystone.work/portfolio/dream-homes-for-hnis/" target="_blank">
                        <img src="https://keystone.work/wp-content/uploads/2024/12/past4.webp" alt="banner">
						</a>
						<p>
							Dream Homes for HNIs
						</p> 
                    </div>
                    
					  <div class="swiper-slide">
						  <a href="https://keystone.work/portfolio/use-of-design-to-convey-thinking/" target="_blank">
                        <img src="https://keystone.work/wp-content/uploads/2024/12/past04.webp" alt="banner">
						  </a>
                        <p>
							Use of Design to Convey thinking
						</p>
                    </div>
                    
                    <div class="swiper-slide">
						<a href="https://keystone.work/portfolio/island-of-nature-in-ncr-is-like-a-mirage/" target="_blank">
                        <img src="https://keystone.work/wp-content/uploads/2024/12/img7.webp" alt="banner">
						</a>
                         <p>
							 Island of Nature in NCR is like a Mirage
						</p>
                    </div>
                    
                </div>
                <div class="arrow-slider outer-arrow dark-arrow">
                    <div class="swiper-button-next"></div>
                    <div class="swiper-button-prev"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>

        </div>
    </section>









<section id="bank_logo" class="sec-padd bg-gray2 contact_sec">
        <div class="container-fluid">
            <p class="sub-title">BANK APPROVALS</p>
			<h2 class="heading2">Home loans by </h2>
			<div class="row g-4 pt-md-3 mt-5 align-items-center">
				<div class="col-md-3 col-sm-6 col-3">
					 <img src="https://keystone.work/wp-content/uploads/2024/10/SBI-logo.webp">
				</div>
				<div class="col-md-3 col-sm-6 col-5">
					 <img src="https://keystone.work/wp-content/uploads/2024/10/HDFC-logo.webp">
				</div>
				<div class="col-md-3 col-sm-6 col-4 ">
					 <img src="https://keystone.work/wp-content/uploads/2024/10/ICICI-logo.webp">
				</div>
				<div class="col-md-3 col-sm-6 col-4 ">
					 <img src="https://keystone.work/wp-content/uploads/2026/03/axis-bank-logo.webp">
				</div>
				<div class="col-md-3 col-sm-6 col-4 ">
					 <img src="https://keystone.work/wp-content/uploads/2026/03/kotak.webp">
				</div>
				<div class="col-md-3 col-sm-6 col-4 ">
					 <img src="https://keystone.work/wp-content/uploads/2026/03/tata.webp">
				</div>
				<div class="col-md-3 col-sm-6 col-4">
					 <img src="https://keystone.work/wp-content/uploads/2026/03/aditya-bank.webp">
				</div>
				
				
			</div>
			
	</div>
</section>
 
    <section class="bg-gray2">
        <div class="container-fluid">
            <section class="animation-section m-hide" data-animation-path="<?php echo get_stylesheet_directory_uri(); ?>/js/Breathe-Balance.json">
                <div class="circle-animation"></div>
            </section>
			  <section class="animation-section m-show" data-animation-path="<?php echo get_stylesheet_directory_uri(); ?>/js/Breathe-Balance-mobile.json">
                <div class="circle-animation"></div>
            </section>
        </div>
    </section>
<section class="sec-padd follow_sec">
	<h2 class="heading2 text-center">Follow Us</h2>
	  <ul>
	<li><a href="https://www.youtube.com/@keystoneseasons" target="_blank"><img src="https://keystone.work/wp-content/uploads/2026/03/youtube.svg" alt="youtube" /></a> </li>
	<li><a href="https://www.facebook.com/Keystone.seasons" target="_blank"><img src="https://keystone.work/wp-content/uploads/2026/03/facebook.svg" alt="facebook" /></a> </li>
	<li><a href="https://www.instagram.com/keystone.seasons" target="_blank"><img src="https://keystone.work/wp-content/uploads/2026/03/instagram.svg" alt="instagram"/></a> </li>
<!-- 	<li><a href="https://youtu.be/gR_Ip7--E-4" target="_blank"><img src="" /></a> </li> -->
<!-- 	<li><a href="https://drive.google.com/file/d/1XhyXlLF-CboYMLXBPfXi97bTVRqObuD1/view?usp=sharing" target="_blank"><img src="https://keystone.work/wp-content/uploads/2026/03/pdf-brown.svg" alt="Brochure" /></a> </li> -->
		   
	</ul>
</section>
<?php get_footer('upcoming'); ?>