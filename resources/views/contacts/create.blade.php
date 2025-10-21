@extends('layouts.myapp')

@section('content')

<!--Body Content-->
<div id="page-content">

    <!--Page Title-->
    <div class="page section-header text-center">
        <div class="page-title">
            <div class="wrapper">
                <h1 class="page-width">Contact Us</h1>
            </div>
        </div>
    </div>
    <!--End Page Title-->

    <!--Map Section-->
    <div class="map-section map">
        <iframe src="https://www.google.com/maps/embed?pb=" height="350" allowfullscreen></iframe>
        <div class="container">
            <div class="row">
                <div class="map-section__overlay-wrapper">
                    <div class="map-section__overlay">
                        <h3 class="h4">Our store</h3>
                        <div class="rte-setting">
                            <p>123 Fake St.<br>Toronto, Canada</p>
                            <p>
                                Mon - Fri, 10am - 9pm<br>
                                Saturday, 11am - 9pm<br>
                                Sunday, 11am - 5pm
                            </p>
                        </div>
                        <p>
                            <a href="https://maps.google.com/?daddr=80%20Spadina%20Ave,%20Toronto" 
                               class="btn btn--secondary btn--small" target="_blank">
                               Get directions
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bredcrumbWrap"></div>

    <!--Contact Form Section-->
    <div class="container">
        <div class="row">

            <!--Form Column-->
            <div class="col-12 col-sm-12 col-md-8 col-lg-8 mb-4">
                <h2>Drop Us A Line</h2>
                <div class="formFeilds contact-form form-vertical">
                    <form method="POST" action="{{ route('contacts.store') }}" id="contact_form" class="contact-form">    
                        @csrf
                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <input type="text" id="ContactFormName" name="name" placeholder="Name" value="{{ Auth::user()->name }}" readonly>
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <input type="email" id="ContactFormEmail" name="email" placeholder="Email" value="{{ Auth::user()->email }}" readonly>                            
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <input required type="tel" id="ContactFormPhone" name="phone" pattern="[0-9\-]*" placeholder="Phone Number" value="">
                                </div>
                            </div>
                            <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                                <div class="form-group">
                                    <input required type="text" id="ContactSubject" name="subject" placeholder="Subject" value="">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                <div class="form-group">
                                    <textarea required rows="10" id="ContactFormMessage" name="message" placeholder="Your Message"></textarea>
                                </div>
                            </div>  
                        </div>

                        <div class="row">
                            <div class="col-12 col-sm-12 col-md-12 col-lg-12">
                                <input type="submit" class="btn" value="Send Message">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!--Sidebar Column-->
            <div class="col-12 col-sm-12 col-md-4 col-lg-4">
                <div class="open-hours">
                    <strong>Opening Hours</strong><br>
                    Mon - Sat : 9am - 11pm<br>
                    Sunday: 11am - 5pm
                </div>
                <hr />
                <ul class="addressFooter">
                    <li><i class="icon anm anm-map-marker-al"></i><p>55 Gallaxy Enque, 2568 steet, 23568 NY</p></li>
                    <li class="phone"><i class="icon anm anm-phone-s"></i><p>+212 677 082656</p></li>
                    <li class="email"><i class="icon anm anm-envelope-l"></i><p>khaoularefaat@gmail.com</p></li>
                </ul>
                <hr />
                <ul class="list--inline site-footer__social-icons social-icons">
                    <li><a class="social-icons__link" href="#" target="_blank" title="Facebook"><i class="icon icon-facebook"></i></a></li>
                    <li><a class="social-icons__link" href="#" target="_blank" title="Twitter"><i class="icon icon-twitter"></i></a></li>
                    <li><a class="social-icons__link" href="#" target="_blank" title="Pinterest"><i class="icon icon-pinterest"></i></a></li>
                    <li><a class="social-icons__link" href="#" target="_blank" title="Instagram"><i class="icon icon-instagram"></i></a></li>
                    <li><a class="social-icons__link" href="#" target="_blank" title="Tumblr"><i class="icon icon-tumblr-alt"></i></a></li>
                    <li><a class="social-icons__link" href="#" target="_blank" title="YouTube"><i class="icon icon-youtube"></i></a></li>
                    <li><a class="social-icons__link" href="#" target="_blank" title="Vimeo"><i class="icon icon-vimeo-alt"></i></a></li>
                </ul>
            </div>

        </div>
    </div>

</div>
<!--End Body Content-->

@endsection
