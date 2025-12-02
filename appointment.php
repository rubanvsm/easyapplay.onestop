<!DOCTYPE html>
<html lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>OneStopBeautyQueens - Laser & Beauty Salon in Western Sydney, AU</title>
    <meta name="description"
        content="OneStopBeautyQueens is Western Sydney’s go-to salon for expert laser hair removal, skin care, and beauty treatments. Safe, effective, and affordable — book your appointment today!">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/favicon.png">
    <link rel="shortcut icon" sizes="180x180" href="assets/images/favicon.png">

    <!-- CSS FILES HERE -->
    <!-- inject:css -->
    <link rel="stylesheet" href="assets/css/vendors/plugins.min.css">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Swiper JS -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">


    <!-- Init Script -->
    <script>
        new Swiper(".card-carousel", {
            slidesPerView: 3,
            spaceBetween: 30,
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            speed: 800,
            breakpoints: {
                0: { slidesPerView: 1 },
                768: { slidesPerView: 2 },
                1200: { slidesPerView: 3 }
            }
        });
    </script>

    <link rel="stylesheet" href="assets/css/style.css">
    <!-- endinject -->
</head>

<style>
    .tm-appointment-box h3 {
        margin-top: 80px;
    }


    .star-rating {
        color: #ffc107;
        font-size: 2rem;
    }


.spinner-border {
    width: 3rem;
    height: 3rem;
}


</style>

<body>

    <!-- Header -->
    <div id="tm-home-area" class="tm-header tm-header-sticky">

        <!-- <div class="tm-header-toparea">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <ul class="tm-header-info">
                                <li><i class="ti ti-mobile"></i><b>Contact:</b> <a href="tel:18009156270">1-800-915-6270
                                    </a></li>
                                <li><i class="ti ti-time"></i><b>Work time:</b> 9:00-18:00</li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <ul class="tm-header-icons">
                                <li><a href="#appointment-area" class="hash-scroll-link">Book Appointment</a></li>
                                <li><a href="cart.php"><i class="ti ti-shopping-cart"></i></a></li>
                                <li><a href="login-register.php"><i class="ti ti-user"></i></a></li>
                                <li><button class="tm-header-searchtrigger"><i class="ti ti-search"></i></button></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div> -->

        <div class="tm-header-bottomarea">
            <div class="container">
                <div class="tm-header-bottominside">
                    <div class="tm-header-searcharea">
                        <form action="#">
                            <input type="text" placeholder="Enter search keyword..">
                            <button type="submit"><i class="ti ti-search"></i></button>
                        </form>
                        <button class="tm-header-searchclose"><i class="ti ti-close"></i></button>
                    </div>
                    <div class="tm-header-inner">
                        <a href="index.php" class="tm-header-logo">
                            <img src="assets/images/logo.png" alt="onestop">
                        </a>
                        <nav class="tm-header-nav">
                            <ul>
                                <!-- <li><a href="#tm-home-area">Home</a> -->

                                </li>
                                <!-- <li><a href="">Meet our Team</a></li> -->
                                <li><a href="./index.php#tm-service-area">Why Us</a></li>
                            </ul>
                        </nav>
                        <div class="tm-header-button">
                            <a href="#appointment-area" class="tm-button hash-scroll-link">Book Appointment</a>
                        </div>
                        <div class="tm-mobilenav"></div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!--// Header -->




    <!-- Appointment Area -->
    <div class="tm-section tm-appointment-area tm-padding-section bg-white"
        data-bgimage="assets/images/appointment-bg.png">
        <div class="container">
            <div class="row gy-5 align-items-start">

                <!-- Image Column -->
                <div class="col-lg-3 col-md-6 order-3 order-lg-1">
                    <div class="tm-appointment-image tm-scrollanim text-center">
                        <img src="assets/laser1.png" alt="appointment image" class="img-fluid" fetchpriority="high">
                    </div>
                </div>

                <!-- Form Column -->
                <div class="col-lg-6 col-md-6 order-1 order-lg-2">
                    <div class="tm-appointment-box p-4 shadow rounded-3 bg-light">
                        <h3 style="color:#FFC107"><strong>Book Your Appointment Today!</strong></h3>
                        <p style="color:black"><strong>Your Essential Laser Hair Removal For Silky Smooth Skin. No More Waxing / Shaving!</strong></p>

                        <form action="booking-form.php" id="tm-appointment-form"
                            class="tm-appointment-form tm-form tm-form-whitebox" method="post"
                            enctype="multipart/form-data">
                            <div class="tm-form-inner row">
                                <div class="tm-form-field col-12">
                                    <label for="appointment-name">Name (required)</label>
                                    <input type="text" id="appointment-name" name="name" required class="form-control">
                                </div>
                                <div class="tm-form-field col-12">
                                    <label for="appointment-phone">Phone (required)</label>
                                    <input type="text" id="appointment-phone" name="phone" required
                                        class="form-control">
                                </div>
                                <div class="tm-form-field col-12">
                                    <label for="appointment-email">Email (required)</label>
                                    <input type="email" id="appointment-email" name="email" required
                                        class="form-control">
                                </div>
                                <div class="tm-form-field col-12">
                                    <label for="appointment-service">Select Service</label>
                                    <select id="appointment-service" name="service" class="form-select">
                                        <option value="0">&nbsp;</option>
                                        <option value="Underarms">Underarms</option>
                                        <option value="Arms">Arms</option>
                                        <option value="Legs">Legs</option>
                                        <option value="Brazilian">Brazilian</option>
                                        <option value="Facial Laser">Facial Laser</option>
                                        <option value="Trial Session">Trial Session ($99)</option>
                                        <option value="10-Session Package">10-Session Package ($1,200)</option>
                                    </select>
                                </div>
                                <div class="tm-form-field col-12">
                                    <label for="appointment-message">Message</label>
                                    <textarea id="appointment-message" name="message" rows="4"
                                        class="form-control"></textarea>
                                </div>
                                <div class="tm-form-field col-12 mt-3">
                                    <!-- <button type="button" class="tm-button btn btn-primary w-100" name="submit" type="submit"
                                        onclick="validateAndShowPopup()">Continue</button> -->
                                    <button type="button" class="tm-button btn btn-primary w-100"
                                        onclick="showPopupBeforeSubmit()">Book Now</button>

                                </div>
                            </div>
                        </form>

                        <!-- Confirmation Popup -->
                         <!-- Thank You Popup (Initially hidden) -->
<!-- Popup (Initial State: Please wait...) -->
<div id="booking-popup" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%;
background-color:rgba(0,0,0,0.6); z-index:9999; backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px);
align-items:center; justify-content:center; padding:20px; box-sizing:border-box;">
    <div id="popup-content" style="width:100%; max-width:400px; background:white;
    padding:30px; border-radius:10px; text-align:center; position:relative;">
        <span onclick="document.getElementById('booking-popup').style.display='none'"
            style="position:absolute; top:10px; right:15px; font-size:24px; font-weight:bold; cursor:pointer;">&times;</span>
        <div id="popup-loading">
            <div class="spinner-border text-warning" role="status"></div>
            <h4 class="mt-3">Submitting...</h4>
            <p>Please wait while we process your request.</p>
        </div>
    </div>
</div>


                        
                    </div>
                </div>

                <!-- Testimonials Column -->
                <div class="col-lg-3 col-md-12 order-2">
                    <div class="d-flex flex-column gap-4">
                        <!-- Testimonial Card 1 -->
                        <div class="card border-0 shadow-sm p-3">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="d-flex align-items-center">
                                    <img src="assets/images/author-image-1.png" alt="R San" class="rounded-circle me-3"
                                        width="48" height="48">
                                    <div>
                                        <h6 class="mb-0">R San</h6>
                                        <small class="text-muted">Client</small>
                                    </div>
                                </div>
                                <small class="text-muted">2 years ago</small>
                            </div>
                            <div class="star-rating mb-2">★★★★★</div>
                            <p class="mb-0">They accommodated my laser appointment on my day off. Very friendly and
                                lovely staff with excellent service. The laser machine is top of the range. I’m very
                                happy!</p>
                        </div>

                        <!-- Testimonial Card 2 -->
                        <div class="card border-0 shadow-sm p-3">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <div class="d-flex align-items-center">
                                    <img src="assets/images/author-image-2.png" alt="Aishwarya Anand"
                                        class="rounded-circle me-3" width="48" height="48">
                                    <div>
                                        <h6 class="mb-0">Aishwarya Anand</h6>
                                        <small class="text-muted">Client</small>
                                    </div>
                                </div>
                                <small class="text-muted">6 months ago</small>
                            </div>
                            <div class="star-rating mb-2">★★★★★</div>
                            <p class="mb-0">This is my first visit, really loved the clean, welcoming atmosphere. Staff
                                were kind and helpful. Highly recommend this place. 👍</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>








    <!-- popup -->
<script>
function showPopupBeforeSubmit() {
    const name = document.getElementById('appointment-name').value.trim();
    const phone = document.getElementById('appointment-phone').value.trim();
    const email = document.getElementById('appointment-email').value.trim();
    const service = document.getElementById('appointment-service').value;

    if (!name || !phone || !email || service === '0') {
        alert("Please fill in Name, Phone, Email, and select a Service.");
        return;
    }

    // Show the "submitting" popup
    const popup = document.getElementById('booking-popup');
    popup.style.display = 'flex';

    // Auto-submit form via AJAX
    submitFormAndShowThankYou();
}

function submitFormAndShowThankYou() {
    const form = document.getElementById('tm-appointment-form');
    const formData = new FormData(form);

    fetch(form.action, {
        method: form.method,
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        // Replace popup content with thank-you message
        document.getElementById('popup-content').innerHTML = `
            <span onclick="document.getElementById('booking-popup').style.display='none'"
                style="position:absolute; top:10px; right:15px; font-size:24px; font-weight:bold; cursor:pointer;">&times;</span>
            <h3 style="margin-top:10px;">Thank You for Booking!</h3>
            <p>We’ve received your appointment request. We’ll contact you soon to confirm the details.</p>
        `;
        form.reset(); // optional: clear the form
    })
    .catch(error => {
        alert("There was an error submitting the form. Please try again.");
        console.error(error);
        document.getElementById('booking-popup').style.display = 'none';
    });
}
</script>






    <!-- <script>
        function validateAndSubmitForm() {
            const name = document.getElementById('appointment-name').value.trim();
            const phone = document.getElementById('appointment-phone').value.trim();
            const email = document.getElementById('appointment-email').value.trim();
            const service = document.getElementById('appointment-service').value;

            if (name === '' || phone === '' || email === '' || service === '0') {
                alert('Please fill out all required fields.');
                return false; 
            }

            document.getElementById('booking-popup').style.display = 'flex';

            return true; 
        }
    </script> -->


    <!-- <script>
        function validateAndShowPopup() {
            // Get required form fields
            const name = document.getElementById('appointment-name').value.trim();
            const phone = document.getElementById('appointment-phone').value.trim();
            const email = document.getElementById('appointment-email').value.trim();
            const service = document.getElementById('appointment-service').value;

            // Simple validation
            if (name === '' || phone === '' || email === '' || service === '0') {
                alert('Please fill out all required fields.');
                return;
            }

            // Show popup if all fields are filled
            document.getElementById('booking-popup').style.display = 'flex';
        }
        
    function submitAppointmentForm() {
        document.getElementById('tm-appointment-form').submit();
    }

        function redirectToBooking() {
            window.location.href = "https://www.fresha.com/a/53-dunmore-street-wentworthville-nsw-2145-wentworthville-53-dunmore-street-vr861x1z/booking?menu=true&offerItems=sv%3A13453265&pId=484293&dppub=true&cartId=344da1d9-3729-4b04-a0c8-1bd6e205fb4e";
        }
    </script> -->
    <!-- JS FILES HERE -->
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBgwgIuDRkO7HlxvpWN-vPePnGVWss5r5g"></script>
    <script src="assets/js/google-map.js"></script>

    <!-- inject:js -->
    <script src="assets/js/vendors/plugins.min.js"></script>
    <script src="assets/js/google-map.js"></script>
    <script src="assets/js/main.js"></script>
    <!-- endinject -->

</body>