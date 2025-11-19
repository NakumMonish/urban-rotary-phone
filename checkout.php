<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <link
    href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css"
    rel="stylesheet"
/>
<style>
    .dropdown:hover>.dropdown-menu {
        display: block;
        




    }

    .dropdown>.dropdown-toggle:active {
        /*Without this, clicking will make it sticky*/
        pointer-events: none;
        

    }

    @media only screen and (max-width: 1342px) {
        #demo4 {

            display: none;
        }
    }

    @media only screen and (max-width: 375px) {

        #demo5 {

            position: absolute;
            top: 90px;
            text-align: center;
            left: 0.3rem;

        }
    }

    @media only screen and (max-width: 414px) {

        #demo7 {

            position: absolute;
            top: 10px;
            left: -0.1rem;

        }
    }

    @media only screen and (max-width: 583px) {

        #demo6 {


            display: none;

        }
    }

    @media only screen and (max-width: 1320px) {

        #demo9 {


            display: none;

        }
    }

    @media only screen and (min-width: 530px) {

        #demo10 {

            display: none;
            /* float: right!important; */

        }
    }
     @media only screen and (min-width: 1000px) {

        #demo11 {

            display: none;
            /* float: right!important; */
        }
    }
    .demo8:hover {

        border: 1px solid rgb(54, 141, 54);
        color: #20c997 !important;
    }

    .demo8:focus {
        border: 1px solid #20c997;
        color: #20c997 !important;

    }

    .demo9:focus {
        color: #20c997 !important;
    }

    #link-115 {
        /* color: #b90f0f; */
        /* font-size: 20px; */
        text-decoration: none;
        /* padding: 10px 20px; */
        /* margin: 0 5px; */
        position: relative;
        


    }


    #link-115::before {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2px;
        background: linear-gradient(90deg, #20c997, #20c997);
        /* Tweak the color if needed */
        border-radius: 0;
        transition: all 0.5s ease-in-out;
        top: 135%;
    }

    #link-115:hover::before {
        width: 100%;
        border-radius: 50%;
    }
    #wrapper {
        padding-left: 0;
        -webkit-transition: all 0.5s ease;
        -moz-transition: all 0.5s ease;
        -o-transition: all 0.5s ease;
        transition: all 0.5s ease;
    }

    #wrapper.toggled {
        padding-left: 220px;
    }

    #sidebar-wrapper {
        z-index: 1000;
        left: 220px;
        width: 0;
        height: 100%;
        margin-left: -220px;
        overflow-y: auto;
        overflow-x: hidden;
        /* background-color: #fdfcfcb9; */
        -webkit-transition: all 0.5s ease;
        -moz-transition: all 0.5s ease;
        -o-transition: all 0.5s ease;
        transition: all 0.5s ease;
    }

    #sidebar-wrapper::-webkit-scrollbar {
        display: none;
    }

    #wrapper.toggled #sidebar-wrapper {
        width: 220px;
    }

    #page-content-wrapper {
        width: 100%;
        /* padding-top: 70px; */
    }

    .navbar {
        padding: 0;
    }

    .sidebar-nav {
        position: absolute;
        /* top: 0; */
        width: 220px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .sidebar-nav li {
        position: relative;
        /* line-height: 20px; */
        display: inline-block;
        width: 100%;
    }


    .sidebar-nav li:hover:before,
    .sidebar-nav li.open:hover:before {
        width: 100%;
        -webkit-transition: width .2s ease-in;
        -moz-transition: width .2s ease-in;
        -ms-transition: width .2s ease-in;
        transition: width .2s ease-in;

    }

    .sidebar-nav li a {
        display: block;
        color: #030000;
        text-decoration: none;
        padding: 10px 15px 10px 30px;
    }

    .sidebar-brand a {
        color: #180c0c;
    }

    .sidebar-brand a:hover {
        color: #20c997;
        text-decoration: none;
    }

    .sidebar-nav .dropdown-menu {
        position: relative;
        width: 100%;
        padding: 0;
        margin: 0;
        border-radius: 0;
        border: none;
        /* background-color: #f8f4f4; */
        box-shadow: none;
    }

    .dropdown-menu.show {
        /* top: 0; */
    }

    .hamburger {
        /* position: fixed; */
        top: 20px;
        /* z-index: 999; */
        display: block;
        width: 32px;
        height: 32px;
        margin-left: 15px;
        background: transparent;
        border: none;
    }

    .hamburger:hover,
    .hamburger:focus,
    .hamburger:active {
        outline: none;
    }

    .hamburger.is-closed:before {
        content: '';
        display: block;
        width: 100px;
        font-size: 14px;
        color: #e00e0e;
        line-height: 32px;
        text-align: center;
        opacity: 0;
        -webkit-transform: translate3d(0, 0, 0);
        -webkit-transition: all .35s ease-in-out;
    }

    .hamburger.is-closed:hover:before {
        opacity: 1;
        display: block;
        -webkit-transform: translate3d(-100px, 0, 0);
        -webkit-transition: all .35s ease-in-out;
    }

    .hamburger.is-closed .hamb-top,
    .hamburger.is-closed .hamb-middle,
    .hamburger.is-closed .hamb-bottom,
    .hamburger.is-open .hamb-top,
    .hamburger.is-open .hamb-middle,
    .hamburger.is-open .hamb-bottom {
        position: absolute;
        left: 0;
        height: 4px;
        width: 100%;
    }

    .hamburger.is-closed .hamb-top,
    .hamburger.is-closed .hamb-middle,
    .hamburger.is-closed .hamb-bottom {
        background-color: #1a1a1a;
    }

    .hamburger.is-closed .hamb-top {
        top: 5px;
        -webkit-transition: all .35s ease-in-out;
    }

    .hamburger.is-closed .hamb-middle {
        top: 50%;
        margin-top: -2px;
    }

    .hamburger.is-closed .hamb-bottom {
        bottom: 5px;
        -webkit-transition: all .35s ease-in-out;
    }

    .hamburger.is-closed:hover .hamb-top {
        top: 0;
        -webkit-transition: all .35s ease-in-out;
    }

    .hamburger.is-closed:hover .hamb-bottom {
        bottom: 0;
        -webkit-transition: all .35s ease-in-out;
    }

    .hamburger.is-open .hamb-top,
    .hamburger.is-open .hamb-middle,
    .hamburger.is-open .hamb-bottom {
        background-color: #1a1a1a;
    }

    .hamburger.is-open .hamb-top,
    .hamburger.is-open .hamb-bottom {
        top: 50%;
        margin-top: -2px;
    }

    .hamburger.is-open .hamb-top {
        -webkit-transform: rotate(45deg);
        -webkit-transition: -webkit-transform .2s cubic-bezier(.73, 1, .28, .08);
    }

    .hamburger.is-open .hamb-middle {
        display: none;
    }

    .hamburger.is-open .hamb-bottom {
        -webkit-transform: rotate(-45deg);
        -webkit-transition: -webkit-transform .2s cubic-bezier(.73, 1, .28, .08);
    }

    .hamburger.is-open:before {
        content: '';
        display: block;
        width: 100px;
        font-size: 14px;
        color: #fff;
        line-height: 32px;
        text-align: center;
        opacity: 0;
        -webkit-transform: translate3d(0, 0, 0);
        -webkit-transition: all .35s ease-in-out;
    }

    .hamburger.is-open:hover:before {
        opacity: 1;
        display: block;
        -webkit-transform: translate3d(-100px, 0, 0);
        -webkit-transition: all .35s ease-in-out;
    }

    #carousel .carousel-item {
        height: 70vh;
        /* Adjusts the height of the slides */
        width: 100%;
        min-height: px;
        background: no-repeat;
        background-size: cover;
        /* Ensures image covers the full slide */
    }

    /* Control Button Styles */
    .carousel-control-prev-icon,
    .carousel-control-next-icon {
        /* background-color: rgba(0, 0, 0, 0.5); Darken the arrows */
        border-radius: 50%;
        padding: 10px;
    }
   /* Responsive Styles */
@media (max-width: 768px) {
        #carousel .carousel-item {
            height: 50vh;
        }

        #carousel .caption h3 {
            font-size: 1.8rem;
        }

        #carousel .caption p {
            font-size: 1rem;
        }
    }

    @media (max-width: 576px) {
        #carousel .carousel-item {
            height: 40vh;
        }

        #carousel .caption {
            padding: 10px;
        }

        #carousel .caption h3 {
            font-size: 1.5rem;
        }

        #carousel .caption p {
            font-size: 0.9rem;
        }
    }

    @media only screen and (max-width: 375px) {

        #demo12 {

            font-size: 10px;
            position: absolute;
            top: -20px;
        }
        #demo12 h1 {

            color: #070606;
            position: top;
            top: 2rem;
            width: 7rem;
            left: -2rem;
            font-size: 15px;
        }

        #demo12 h4 {
            position: absolute;
            top: -4rem;
            font-size: 1rem;
            width: 11rem;
            left: -2rem;

        }

        #demo12 button {

            position: absolute;
            top: 12rem;
            width: 8rem;
            left: -2rem;
        }
        
        
        #demo12 h6 {

            position: absolute;
            top: 6rem;
            left: -2rem;
            width: 7rem;

        }
     }
     @media only screen and (max-width: 375px) {

        #demo13 {
            font-size: 10px;
            position: absolute;
            top: 5rem;

        }
         #demo13 h6 {

            color: #070606;
            position: top;
            top: -5rem;
            width: 7rem;
            left: -3rem;
            font-size: 10px;
        }

        #demo13 h4 {
            position: absolute;
            top: -10rem;
            font-size: 1rem;
            width: 11rem;
            left: -3rem;

        }

        #demo13 button {

            position: absolute;
            top: 4.0;
            width: 8rem;
            left: -3rem;
        }

        #demo13 p {

            position: absolute;

            left: -3rem;
            width: 7rem;
            top: -4rem;
        }
    }
    #demo15 {
        text-align: center;
    }
    @media only screen and (max-width: 375px) {

        #demo20 {

            position: absolute;
            bottom: 5rem;

            left: -3rem;
        }
    }
    @media only screen and (max-width: 375px) {

      
    }
    #demo41:hover {
        background-color: #0f0505 !important;

    }

    @media only screen and (max-width:375px) {
        .FRUITS {

            display: none;
        }
    }
    #news-slider .post-slide {
        /* background: #e7ebf8; */
        border-radius: 5px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
        /* text-align: center; */

    }
    #news-slider .post-content {
        padding: 15px;
    }

    #news-slider .post-title {
        font-size: 10px;
        margin: 10px 0;
        font-weight: bold;
    }

    #news-slider .post-description {
        font-size: 14px;
        /* color: #555; */
    }

    #news-slider .post-date {
        font-size: 12px;
        /* color: #999; */
    }

    #news-slider .read-more {
        display: inline-block;
        margin-top: 10px;
        padding: 10px 20px;
        font-size: 14px;
        /* color: #fff; */
        background: #007bff;
        text-decoration: none;
        border-radius: 5px;
        transition: 0.3s;
    }
    @media only screen and (max-width: 1342px) {
        #demo26 {

            position: absolute;
            top: -4rem;
            left: -1rem !important;
        }
    }

    #demo27 {
        background-color: rgba(255, 255, 255, 0.22);
        backdrop-filter: blur(10%);

    }

    @media only screen and (max-width: 375px) {
        #demo45 {

            height: 25rem !important;
        }
    }
    @media only screen and (max-width: 375px) {
        .caption h1  {

            font-size: 20px!important;
            
        }
    }

    @media only screen and (min-width: 2136px) {
        
        #Company1{

            display: none;
        }
        #category1{

display: none;
} 
    }


    @media only screen and (max-width: 375px) {
       #g1{

        height: 20rem!important;
        }
        .g2 h2{


            position: absolute;
            top: 10px;
            right: -1rem;

        }

        .h3 h2{

            position: absolute;
            top: 2px;
            right: 6rem!important;
        }
    }


    .user-card{
        position: absolute;
top: -20%;
right: 10rem;
background:rgb(187, 185, 185)!important;
border-radius: 70%;

padding: 10px;
        
    }
    
    #seeprofile{

        position: absolute;
    }
    
    @media only screen and (max-width: 375px) {
        #see {

             position: absolute;
             top: 6rem !important;;
            
        }

        
    .user-card{
        position: absolute;
top: -20%;
right: 3rem;
background:rgb(187, 185, 185)!important;
border-radius: 70%;

padding: 10px;
        
    }
    
    #Company{

        display: none;
    }

    #category{
        display: none;
    }
        
    #hero{
        margin-top: 10px!important;
    }
    }

    

.hover-zoom {
position: relative; /* Enables positioning of child elements */
overflow: hidden; /* Keeps the image inside the container */
width: 100%;
height: auto;
}

/* Image styling */
.zoom-img {
transition: transform 0.5s ease, opacity 0.3s ease;
}

/* Hover effect */
.hover-zoom:hover .zoom-img {
transform: scale(1.2);
opacity: 0.9;
}
.image-hover {
position: relative;
display: inline-block;
}
.overlay-icon {
position: absolute;
top: 50%;
left: 50%;
transform: translate(-50%, -50%);
font-size: 2rem;
color: white;
opacity: 0;
transition: opacity 0.3s ease-in-out;
}
.image-hover:hover .overlay-icon {
opacity: 1;
}
.image-hover img {
transition: filter 0.3s ease-in-out;
}
.image-hover:hover img {
filter: brightness(0.5);
}
.text-red:hover{
background-color: white !important;
color: red;

}


.coll-com-btn{
width: 20rem;
}

.hover-zoom-img {
    transition: transform 0.3s ease-in-out;
}

.hover-zoom-img:hover {
    transform: scale(1.2);
}
.text-h2:hover{
    background-color: #da5050!important;
}
.custom-btn {
    background-color: #14e09f !important;
    color: white !important;
    font-weight: bold;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease-in-out;
}

/* Hover effect - Only applies when hovering over the button */
.custom-btn:hover {
    background-color:black !important; /* Darker green */
}

#Account:hover{

    background-color: #140808!important;
}

#home:focus{

    color: red;
}

.dropdown-menu {
display: none;
opacity: 0;
transform: translateY(10px);
transition: all 0.3s ease-in-out;
}

.dropdown:hover .dropdown-menu {
display: block;
opacity: 1;
transform: translateY(0);
}
.nav-item.dropdown:hover .dropdown-menu {
display: block;
margin-top: 0;
animation: fadeIn 0.3s ease-in-out;
}

@keyframes fadeIn {
from {
    opacity: 0;
    transform: translateY(10px);
}
to {
    opacity: 1;
    transform: translateY(0);
}
}

.action:hover{

color: red;
background-color: white;
}

.blue {
    display: inline-block;
    width: 1.1rem;
    height: 1.1rem;
    background-color: rgb(108, 158, 255);
    ;
    border-radius:4px;
    /* margin-left: px; */
}

.yellow {
    display: inline-block;
    width: 1.1rem;
    height: 1.1rem;
    background-color: rgb(228, 225, 17);
    ;
    border-radius: 4px;
    /* margin-left: px; */
}

.red{
    display: inline-block;
    width: 1.1rem;
    height: 1.1rem;
    background-color: rgb(233, 16, 16);
    ;
    border-radius: 4px;
    /* margin-left: px; */
}

.green {
    display: inline-block;
    width: 1.1rem;
    height: 1.1rem;
    background-color:green;
    ;
    border-radius: 4px;
    /* margin-left: px; */
}
.menu-box {
  background-color: var(--menu-bg);
  border: 1px solid var(--menu-border);
  border-radius: var(--menu-radius);
  padding: var(--menu-padding);
  margin-top: 15px;
}

.menu-title {
  font-size: 20px;
  color: var(--menu-title-color);
  font-weight: bold;
  text-align: center;
  margin-bottom: 15px;
}

.menu-list {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(100px, 1fr)); /* Responsive grid */
  gap: var(--menu-gap);
  list-style: none;
  padding: 0;
  margin: 0;
}

.menu-list li {
  margin: 0;
}

.menu-list a {
  display: block;
  text-align: center;
  padding: 10px;
  /* background-color: varg; */
  color: var(--menu-text);
  text-decoration: none;
  border: 1px solid rgb(181, 178, 178);
  border-radius:10%;
  transition: all 0.3s ease-in-out;
  font-size: 14px;
  font-weight: 500;
}

.menu-list a:hover {
  background-color: blue;
  color: white;
  transform: translateY(-3px);
  box-shadow: 0 4px 6px rgba(0, 123, 255, 0.2);
}


:root {
  /* --default-color: #f1f4f7; Default hover color */
  --hover-scale: 1.2; /* Scale size on hover */
  --hover-shadow: 0 8px 15px rgba(179, 62, 62, 0.2); /* Shadow effect */
}

#size:focus{
    background-color: #64b496;
    font-weight: 900;
    color: white;
}
.weight:hover{

    background-color: #100e0e;
    color: white;
}

.weight2:hover{
    background-color: #0b0202!important;
}

.cr-qty-main {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .quantity {
            width: 50px;
            text-align: center;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 5px;
        }

        .plus, .minus {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 5px 10px;
            font-size: 18px;
            cursor: pointer;
            border-radius: 5px;
        }

        .plus:hover, .minus:hover {
            background-color: #0056b3;
        }

        
        @media only screen and (max-width: 375px) {
            #cold{

                flex-direction: row-reverse;
                flex-wrap: nowrap;
            }

            #product{

                margin-top: 10px!important;
                width: 113%;
            }
        }



        #account:hover{
            color: #20c997;
        }
</style>
</head>
<body>
    
    
    <div class="container-fluid">
        <div class="row p-3">
            <div class="col-sm-4">
                <img src="logo.png" alt="">
            </div>

            <div class="col-sm-4" id="demo5">
                <div class="input-group" id="demo7">
                    <div class="input-group-prepend">

                        <input type="email" class="form-control border border-success" id="email"
                            placeholder="Search For items..." name="emai" style="width: 20rem; height: 3rem;">

                        <button type="button" class="btn dropdown-toggle border border-success" data-toggle="dropdown"
                            id="demo6">
                            <span class="font-weight-bold">All categories</span>
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="#">Menu</a>
                            <a class="dropdown-item" href="#">Womens</a>
                            <a class="dropdown-item" href="#">Electronics</a>
                        </div>
                        <span class="input-group-text bg-success text-white rounded"><i
                                class="ri-search-line"></i></span>


                    </div>


                </div>
            </div>

            <div class="col-sm-4">

                <div class="row mr-5 pt-3" id="demo4">
                    <div class="row ml-auto"  id="account">
                        <i class="ri-user-3-line font-weight-bold"></i>
                        <div class="dropdown">
                            <h5 class="pl-2 font-weight-bold">Account</h5>
                            <ul class="dropdown-menu p-3 action mr-2" aria-labelledby="navbarDropdown">
                                <li>
                                    <a class="dropdown-item action font-weight-bold" href="Product-left.html">
                                       Register</a>
                                </li>
                                <li>
                                    <a class="dropdown-item  action font-weight-bold" href="checkout.html" style="color: #1f77d6;">
                                        Checkout</a>
                                </li>
                                <li>
                                    <a class="dropdown-item  action font-weight-bold" href="product-full-width.html">
                                      Login
                                    </a>
                                </li>
                  
                            </ul>
                        </div>


                    </div>
                    <div class="row pl-5" id="Account">

                        <i class="ri-heart-3-line font-weight-bold"></i>
                        <h5 class="pl-2 font-weight-bold">Wishlist</h5>


                    </div>
                    <div class="row pl-5" id="Account">
                        <i class="ri-shopping-cart-line font-weight-bold"></i>
                        <h5 class="pl-2 font-weight-bold">Cart</h5>


                    </div>
                </div>

            </div>

        </div>

        <div class="border border-top-0 border-bottom-1 border-left-0 border-right-0" id="demo11"></div>



    </div>

    <div class="border border-top-0 border-right-0 border-left-0 border-bottom-1"></div>
    <!-- step-2 navbar menu -->
    <div class="container">

        <div class="row">

            <div class="col-sm-3">

                <!-- <div class="row"> -->
                <div class="dropdown">

                    <h2 class="pt-2"><i class="ri-menu-2-line dropdownMenuButton"
                            id="demo9"></i></h2>


                    <div class="dropdown-menu border-0 " aria-labelledby="dropdownMenuButton">

                        <div class="container">

                            <div class="card shadow p-3 mb-5 bg-white rounded" style="width: 40rem;" id="demo9">
                                <div class="row">
                                    <!-- <div class="col-sm-12"> -->
                                    <!-- <div class="column"> -->



                                    <div class="col-sm-6">

                                        <ul class="nav flex-column" role="tablist">
                                            <li class="nav-item border" style="border-radius: 5px;">
                                                <a class="nav-link active demo8 font-weight-bold" data-toggle="tab"
                                                    href="#home" id="" style="color: #6c757d;">Dairy & Bakery</a>
                                            </li>
                                            <br>
                                            <li class="nav-item border" style="border-radius: 5px;">
                                                <a class="nav-link demo8 font-weight-bold" data-toggle="tab"
                                                    href="#menu1" id="" style="color: #6c757d;">Fruits & Vegetable</a>
                                            </li>
                                            <br>
                                            <li class="nav-item border" style="border-radius: 5px;">
                                                <a class="nav-link demo8 font-weight-bold" data-toggle="tab"
                                                    href="#menu2" id="" style="color: #6c757d;">Snack & Spice</a>
                                            </li>
                                            <br>
                                            <li class="nav-item border" style="border-radius: 5px;">
                                                <a class="nav-link demo8 font-weight-bold" data-toggle="tab"
                                                    href="#menu3" id="" style="color: #6c757d;">Juice & Drinks </a>
                                            </li>
                                            <br>
                                            <li class="nav-item border" style="border-radius: 5px;">
                                                <a class="nav-link demo8 font-weight-bold" data-toggle="tab"
                                                    href="#menu4" id="" style="color: #6c757d;">View All</a>
                                            </li>

                                        </ul>

                                    </div>
                                    <!-- </div> -->
                                    <div class="col-sm-6">
                                        <!-- Tab panes -->
                                        <div class="tab-content">
                                            <div id="home" class="container tab-pane active"><br>
                                                <div class="row">
                                                    <div class="col-sm-6">

                                                        <h6 class="font-weight-bold" style="color: #20c997;">Dairy</h6>

                                                        <div class="border border-top-0 border-left-0
                                                        border-right-0 border-bottom-1 pt-2"></div>
                                                        <br>
                                                        <h6>Milk</h6>
                                                        <br>
                                                        <h6>Ice cream</h6>
                                                        <br>
                                                        <h6>Cheese</h6>
                                                        <br>
                                                        <h6>Frozen custard</h6>
                                                        <br>
                                                        <h6>Frozen yogurt</h6>

                                                    </div>
                                                    <div class="col-sm-6">

                                                        <h6 class=" font-weight-bold" style="color: #20c997;">Bakery
                                                        </h6>

                                                        <div class="border border-top-0 border-left-0
                                                        border-right-0 border-bottom-1 pt-2 "></div>
                                                        <br>
                                                        <h6>Cake and Pastry</h6>
                                                        <br>

                                                        <h6>Rusk Toast</h6>
                                                        <br>
                                                        <h6>Bread &
                                                            Buns</h6>
                                                        <br>
                                                        <h6>Chocolate
                                                            Brownie</h6>
                                                        <br>
                                                        <h6>Cream Roll</h6>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="menu1" class="container tab-pane fade"><br>
                                                <div class="row">
                                                    <div class="col-sm-6">

                                                        <h6 class="font-weight-bold" style="color: #20c997;">Fruits</h6>

                                                        <div class="border border-top-0 border-left-0
                                                        border-right-0 border-bottom-1 pt-2"></div>
                                                        <br>
                                                        <h6>Cauliflower</h6>
                                                        <br>
                                                        <h6>Bell
                                                            Peppers</h6>
                                                        <br>
                                                        <h6>Broccoli</h6>
                                                        <br>
                                                        <h6>Cabbage</h6>
                                                        <br>
                                                        <h6>Tomato</h6>

                                                    </div>
                                                    <div class="col-sm-6">

                                                        <h6 class=" font-weight-bold" style="color: #20c997;">Vegetable
                                                        </h6>

                                                        <div class="border border-top-0 border-left-0
                                                        border-right-0 border-bottom-1 pt-2 "></div>
                                                        <br>
                                                        <h6>Cauliflower</h6>
                                                        <br>

                                                        <h6>Bell Peppers</h6>
                                                        <br>
                                                        <h6>Broccoli</h6>
                                                        <br>
                                                        <h6>Cabbage</h6>
                                                        <br>
                                                        <h6>Tomato</h6>
                                                    </div>
                                                </div>

                                            </div>
                                            <div id="menu2" class="container tab-pane fade"><br>
                                                <div class="row">
                                                    <div class="col-sm-6">

                                                        <h6 class="font-weight-bold" style="color: #20c997;">Snacks</h6>

                                                        <div class="border border-top-0 border-left-0
                                                        border-right-0 border-bottom-1 pt-2"></div>
                                                        <br>
                                                        <h6>French fries</h6>
                                                        <br>
                                                        <h6>potato chips</h6>
                                                        <br>
                                                        <h6>Biscuits & Cookies</h6>
                                                        <br>
                                                        <h6>Popcorn</h6>
                                                        <br>
                                                        <h6>Rice Cakes</h6>

                                                    </div>
                                                    <div class="col-sm-6">

                                                        <h6 class=" font-weight-bold" style="color: #20c997;">Spice</h6>

                                                        <div class="border border-top-0 border-left-0
                                                        border-right-0 border-bottom-1 pt-2 "></div>
                                                        <br>
                                                        <h6>Cinnamon Powder</h6>
                                                        <br>

                                                        <h6>Cumin Powder</h6>
                                                        <br>
                                                        <h6>Fenugreek Powder</h6>
                                                        <br>
                                                        <h6>Pepper Powder</h6>
                                                        <br>
                                                        <h6>Long Pepper</h6>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="menu3" class="container tab-pane fade"><br>
                                                <div class="row">
                                                    <div class="col-sm-6">

                                                        <h6 class="font-weight-bold" style="color: #20c997;">Juice</h6>

                                                        <div class="border border-top-0 border-left-0
                                                        border-right-0 border-bottom-1 pt-2"></div>
                                                        <br>
                                                        <h6>Mango Juice</h6>
                                                        <br>
                                                        <h6>Coconut Water</h6>
                                                        <br>
                                                        <h6>Tetra Pack</h6>
                                                        <br>
                                                        <h6>Apple Juices</h6>
                                                        <br>
                                                        <h6>Lychee Juice</h6>

                                                    </div>
                                                    <div class="col-sm-6">

                                                        <h6 class=" font-weight-bold" style="color: #20c997;">soft drink
                                                        </h6>

                                                        <div class="border border-top-0 border-left-0
                                                        border-right-0 border-bottom-1 pt-2 "></div>
                                                        <br>
                                                        <h6>Breizh Cola</h6>
                                                        <br>

                                                        <h6>Green Cola</h6>
                                                        <br>
                                                        <h6>Jolt Cola</h6>
                                                        <br>
                                                        <h6>Mecca Cola</h6>
                                                        <br>
                                                        <h6>Topsia Cola</h6>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="menu4" class="container tab-pane fade"><br>

                                            </div>
                                        </div>
                                    </div>



                                </div>
                                <!-- </div> -->
                            </div>
                        </div>
                    </div>


                </div>
            </div>

            <div class="col-sm-6 p-2" id="demo9">
                <ul class="nav font-weight-bold"  style="font-size: 13px;">
                    <li class="nav-item">
                        <a class="nav-link text-dark" href="index.html" id="link-115">Home</a>
                    </li>
                    <nav class="navbar navbar-expand-lg navbar-light">
                        <div class="container-fluid">
                          <div class="collapse navbar-collapse" id="navbarNav">
                            <ul class="navbar-nav">
                              <li class="nav-item dropdown" id="link-115">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" aria-expanded="false">
                                  Dropdown
                                </a>
                                <ul class="dropdown-menu p-3 action" aria-labelledby="navbarDropdown">
                                    <li>
                                        <a class="dropdown-item action" href="shop-left-sidebar.html">Shop Left
                                            sidebar</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item action" href="shop-right-sidebar.html">Shop
                                            Right
                                            sidebar</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item action" href="shop-full-width.html">Full
                                            Width</a>
                                    </li>
                                </ul>
                              </li>
                            </ul>
                          </div>
                        </div>
                      </nav>
                      
                      <li class="nav-item dropdown" id="link-115">
                        <a class="nav-link dropdown-toggle text-dark" href="#" id="navbarDropdown" role="button" aria-expanded="false">
                            Product
                        </a>
                        <ul class="dropdown-menu p-3 action" aria-labelledby="navbarDropdown">
                            <li>
                                <a class="dropdown-item action" href="product-left.html">product
                                    Left
                                    sidebar </a>
                            </li>
                            <li>
                                <a class="dropdown-item  action" href="product-right-sidebar.html">product
                                    Right
                                    sidebar </a>
                            </li>
                            <li>
                                <a class="dropdown-item  action" href="product-full-width.html">Product
                                    Full
                                    Width
                                </a>
                            </li>
              
                        </ul>
                      </li>
                    
                      
                      <li class="nav-item dropdown" id="link-115" style="color: #0056b3;">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" aria-expanded="false">
                          Pages
                        </a>
                        <ul class="dropdown-menu p-3 action" aria-labelledby="navbarDropdown">
                            <li>
                                <a class="dropdown-item action font-weight-bold" href="about.html">About Us</a>
                            </li>
                            <li>
                                <a class="dropdown-item action font-weight-bold" href="contant.html">Contact Us</a>
                            </li>
                            <li>
                                <a class="dropdown-item action font-weight-bold" href="cart.html">Cart</a>
                            </li>
                            <li>
                                <a class="dropdown-item action font-weight-bold" href="checkout.html" style="color: #0056b3;">Checkout</a>
                            </li>
                            <li>
                                <a class="dropdown-item action font-weight-bold" href="track-order.html">Track Order</a>
                            </li>
                            <li>
                                <a class="dropdown-item action font-weight-bold" href="wishlist.html">Wishlist</a>
                            </li>
                            <li>
                                <a class="dropdown-item action font-weight-bold" href="faq.html">Faq</a>
                            </li>
                            <li>
                                <a class="dropdown-item action font-weight-bold" href="login.html">Login</a>
                            </li>
                            <li>
                                <a class="dropdown-item action font-weight-bold" href="register.html">Register</a>
                            </li>
                            <li>
                                <a class="dropdown-item action font-weight-bold" href="policy.html">Policy</a>
                            </li>

                        </ul>
                      </li>
                      <li class="nav-item dropdown" id="link-115">
                        <a class="nav-link dropdown-toggle text-dark" href="#" id="navbarDropdown" role="button" aria-expanded="false">
                        Blog
                        </a>
                        <ul class="dropdown-menu p-3 action" aria-labelledby="navbarDropdown">
                            <li>
                                <a class="dropdown-item action" href="blog-left-sidebar.html">Left
                                    Sidebar</a>
                            </li>
                            <li>
                                <a class="dropdown-item  action" href="blog-right-sidebar.html">Right
                                    Sidebar</a>
                            </li>
                            <li>
                                <a class="dropdown-item  action" href="blog-full-width.html">Full
                                    Width</a>
                            </li>
                            <li>
                                <a class="dropdown-item  action" href="blog-detail-left-sidebar.html">Detail
                                    Left
                                    Sidebar</a>
                            </li>
                            <li>
                                <a class="dropdown-item  action" href="blog-detail-right-sidebar.html">Detail
                                    Right
                                    Sidebar</a>
                            </li>
                            <li>
                                <a class="dropdown-item  action" href="blog-detail-full-width.html">Detail
                                    Full
                                    Width</a>
                            </li>
                        </ul>
                      </li>
                      <li class="nav-item dropdown" id="link-115">
                        <a class="nav-link dropdown-toggle text-dark" href="#" id="navbarDropdown" role="button" aria-expanded="false">
                          Element
                        </a>
                        <ul class="dropdown-menu p-3 action" aria-labelledby="navbarDropdown">
                            <li>
                                <a class="dropdown-item action" href="elements-products.html">Products</a>
                            </li>
                            <li>
                                <a class="dropdown-item action" href="elements-typography.html">Typography</a>
                            </li>
                            <li>
                                <a class="dropdown-item action" href="elements-buttons.html">Buttons</a>
                            </li>
                        </ul>
                      </li>

                </ul>
            </div>

            <div class="col-sm-3 p-3 pl-5" id="demo9">

                <h6 class="float-right"><i class="ri-phone-line"></i>
                    +123 ( 456 ) ( 7890 )</h6>
            </div>


            <!-- </div> -->


        </div>
        <!-- <div class="col-sm-4">

            </div>
            <div class="col-sm-4">

            </div> -->
    </div>
    <!-- step-3 respinsive navbar -->
    <div class="container">
        <div class="row mt-5">


            <div class="col-sm-6" id="demo11">


                <div id="wrapper">
                    <div class="overlay"></div>

                    <nav class="navbar navbar-inverse fixed-top" id="sidebar-wrapper" role="navigation">
                        <ul class="nav sidebar-nav">
                            <div class="sidebar-header">
                                <div class="sidebar-brand">



                                    <h4>
                                        <li class="pt-5"><a href="#home" style="color: #20c997;">My Menu</a></li>
                                        <div
                                            class="border border-left-0 border-top-0 border-right-0 border-bottom-1 pt-2">
                                        </div>

                                        <li><a href="#home">Home</a></li>

                                        <div
                                            class="border border-left-0 border-top-0 border-right-0 border-bottom-1 pt-2">
                                        </div>
                                        <br>
                                        <li class="dropdown">
                                            <a href="#about" class="dropdown-toggle" data-toggle="dropdown">Category
                                                <span class="caret"></span></a>


                                            <ul class="dropdown-menu animated fadeInLeft" role="menu">

                                                <a class="dropdown-item" href="#">Shop Left sidebar</a>
                                                <a class="dropdown-item" href="#">Shop Right sidebar</a>
                                                <a class="dropdown-item" href="#">Full Width</a>

                                            </ul>
                                        </li>
                                        <div
                                            class="border border-left-0 border-top-0 border-right-0 border-bottom-1 pt-2">
                                        </div>
                                        <br>
                                        <li class="dropdown">
                                            <a href="#about" class="dropdown-toggle" data-toggle="dropdown">Product
                                                <span class="caret"></span></a>


                                            <ul class="dropdown-menu animated fadeInLeft" role="menu">

                                                <a class="dropdown-item" href="#">product Left sidebar </a>
                                                <a class="dropdown-item" href="#">product Right sidebar </a>
                                                <a class="dropdown-item" href="#">Product Full Width
                                                </a>

                                            </ul>
                                        </li>
                                        <div
                                            class="border border-left-0 border-top-0 border-right-0 border-bottom-1 pt-2">
                                        </div>


                                        <br>
                                        <li class="dropdown">
                                            <a href="#about" class="dropdown-toggle" data-toggle="dropdown">Pages <span
                                                    class="caret"></span></a>


                                            <ul class="dropdown-menu animated fadeInLeft" role="menu">

                                                <a class="dropdown-item" href="#">About Us</a>
                                                <a class="dropdown-item" href="#">Contact Us</a>
                                                <a class="dropdown-item" href="#">Cart</a>
                                                <a class="dropdown-item" href="#">Checkout</a>
                                                <a class="dropdown-item" href="#">Track Order</a>
                                                <a class="dropdown-item" href="#">Wishlist</a>
                                                <a class="dropdown-item" href="#">Faq</a>
                                                <a class="dropdown-item" href="#">Login</a>
                                                <a class="dropdown-item" href="#">Register</a>
                                                <a class="dropdown-item" href="#">Policy</a>

                                            </ul>
                                        </li>

                                        <div
                                            class="border border-left-0 border-top-0 border-right-0 border-bottom-1 pt-2">
                                        </div>
                                        <br>
                                        <li class="dropdown">
                                            <a href="#works" class="dropdown-toggle" data-toggle="dropdown">Blog<span
                                                    class="caret"></span></a>
                                            <ul class="dropdown-menu animated fadeInLeft" role="menu">
                                                <a class="dropdown-item" href="#">Left Sidebar</a>
                                                <a class="dropdown-item" href="#">Right Sidebar</a>
                                                <a class="dropdown-item" href="#">Full Width</a>
                                                <a class="dropdown-item" href="#">Detail Left Sidebar</a>
                                                <a class="dropdown-item" href="#">Detail Right Sidebar</a>
                                                <a class="dropdown-item" href="#">Detail Full Width</a>

                                        </li>
                        </ul>

                        <div class="border border-left-0 border-top-0 border-right-0 border-bottom-1 pt-2"></div>
                        <br>
                        <li class="dropdown">
                            <a href="#works" class="dropdown-toggle" data-toggle="dropdown">Element<span
                                    class="caret"></span></a>
                            <ul class="dropdown-menu animated fadeInLeft" role="menu">
                                <a class="dropdown-item" href="#">Products</a>
                                <a class="dropdown-item" href="#">Typography</a>
                                <a class="dropdown-item" href="#">Buttons</a>


                        </li>

                        </h4>

                        </ul>
                    </nav>
                    <div id="page-content-wrapper">
                        <button type="button" class="hamburger animated fadeInLeft is-closed pt-3"
                            data-toggle="offcanvas">
                            <h1><i class="ri-menu-2-line"></i></h1>
                        </button>

                    </div>

                </div>


                <script>
                    $(document).ready(function () {
                        var trigger = $('.hamburger'),
                            overlay = $('.overlay'),
                            isClosed = false;

                        trigger.click(function () {
                            hamburger_cross();
                        });

                        function hamburger_cross() {

                            if (isClosed == true) {
                                overlay.hide();
                                trigger.removeClass('is-open');
                                trigger.addClass('is-closed');
                                isClosed = false;
                            } else {
                                overlay.show();
                                trigger.removeClass('is-closed');
                                trigger.addClass('is-open');
                                isClosed = true;
                            }
                        }

                        $('[data-toggle="offcanvas"]').click(function () {
                            $('#wrapper').toggleClass('toggled');
                        });
                    });
                </script>

            </div>


            <div class="col-sm-6" id="demo10">


                <h3 class="mr-1 float-right"><i class="ri-user-3-line font-weight-bold"></i>

                    <i class="ri-heart-3-line font-weight-bold pl-3"></i>


                    <i class="ri-shopping-cart-line font-weight-bold pl-3"></i>
                </h3>
            </div>
        </div>
    </div>

    <div class="container-fluid h-25">
        <div class="row" style="margin-top: -3%;" id="product">
            <div class="col-sm-12" style="background-color: #e4f2ed;">
                <h5 class="p-3 pl-5">Checkout
                <span class="float-right mr-5"><a href="index.html" style="color: #2ad8bb;text-decoration: none;">Home- <span style="color: #070606;"><a href="cart.html" class="text-decoration-none text-dark">Cart</span></a></span></span></h5>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-sm-6 mt-5">
                <div class="card p-3">
                    <h4>Summary</h4>
                    <h6 class="mt-2"><span style="color: #7a7a7a;">Sub-Total</span> <span class="float-right">$80.00</span></h6>
                    
                    <h6><span style="color: #7a7a7a;">Delivery Charges</span> <span class="float-right"> $80.00</span></h6>

                    <hr>

                    <h6>Total Amount  <span class="float-right">$80.00</span></h6>



                    <div class="d-flex mt-4">
                        <div class="comment-img mt-1">
                          <img  src="10 (1).jpg" alt="Commenter Image" style="height: 5rem; width: 5rem;">
                       
                        </div>
                        <div class="pl-4">
                          <h5>Dates Value Pack Pouch</h5>
                          
                          <h5><i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i></h5>

                            
                          <h5><span style="color: #20c997;" class="font-weight-bold">$120.25</span><span style="text-decoration: line-through;">$123.25</span></h5>
                      


                      
                          </p>
                        </div>
                    </div>
                    

                    <div class="d-flex mt-4">
                        <div class="comment-img mt-1">
                          <img  src="10 (1).jpg" alt="Commenter Image" style="height: 5rem; width: 5rem;">
                       
                        </div>
                        <div class="pl-4">
                          <h5>Dates Value Pack Pouch</h5>
                          
                          <h5><i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i>
                            <i class="ri-star-fill"></i></h5>

                            
                          <h5><span style="color: #20c997;" class="font-weight-bold">$120.25</span><span style="text-decoration: line-through;">$123.25</span></h5>
                      


                      
                          </p>
                        </div>
                    </div>
                </div>
                <div class="card mt-4 p-3">
                    <h5>Delivery Method</h5>
                    <p>Please select the preferred shipping method to use on this order.</p>
                    <h6>Free Shipping <span class="float-right mr-5">Flat Rate</span></h6>
                    <form action="">
                        <label class="form-check-label pl-4" for="radio1">
                            <input type="radio" class="form-check-input" id="radio1" name="optradio" value="option1" checked>Rate - $0 .00
                          </label>
                          <label class="form-check-label  float-right mr-5" for="radio1">
                            <input type="radio" class="form-check-input" id="radio1" name="optradio" value="option1" checked>Rate - $5.00
                          </label>
                    </form>

                    <h6 class="mt-3">Add Comments About Your Order</h6>

                        <textarea name="address" id="address" placeholder="Comment" class="p-4" style="border-color:#e9e9e9;"></textarea>
                   
                </div>

                <div class="card mt-4 p-3">
                    <h5>Payment Method</h5>
                    <p>Please select the preferred payment method to use on this order.</p>
                    <label class="form-check-label pl-4" for="radio1">
                        <input type="radio" class="form-check-input" id="radio1" name="optradio" value="option1" checked>Cash On Delivery
                      </label>
                      <label class="form-check-label  float-right mr-5 pl-4 mt-2" for="radio1">
                        <input type="radio" class="form-check-input " id="radio1" name="optradio" value="option1" checked>UPI
                      </label>
                      <label class="form-check-label  float-right mr-5 pl-4 mt-2" for="radio1">
                        <input type="radio" class="form-check-input " id="radio1" name="optradio" value="option1" checked>Bank Transfer
                      </label>
                </div>

                <div class="card mt-4 p-3">
                    <h5>Payment Method</h5>

                    <img src="payment.png" alt="" class="img-fluid w-50 mt-3">
                </div>
            </div>
            <div class="col-sm-6">

                <div class="card p-3 mt-5">
                    <h5 >New Customer</h5>
                    <h6>Checkout Options</h6>

                    <form action="" class="pt-2">
                        <label class="form-check-label pl-4" for="radio1">
                            <input type="radio" class="form-check-input" id="radio1" name="optradio" value="option1" checked>Register Account
                          </label>
                          <label class="form-check-label  float-right mr-5" for="radio1">
                            <input type="radio" class="form-check-input" id="radio1" name="optradio" value="option1" checked>Guest Account
                          </label>
                    </form>
                    <p class="pt-3 text-justify">By creating an account you will be able to shop faster, be up to date on an order's status, and keep track of the orders you have previously made.
                    </p>

                    <button class="font-weight-bold border-0 weight2 mt-4 w-25" style="background-color:#64b496;color: white;height: 2.5rem;border-radius: 4px;">Continue</button>

                    <h5 class="mt-3">Returning Customer</h5>

                        <label for="Email Address" class="mt-2">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="email" class="p-3" style="border-color:#e9e9e9; height: 2.5rem;">
                            
                        
                        <label for="Email Address" class="mt-2">Password</label>
                        <input type="password" id="password" name="password" placeholder="password" class="p-3" style="border-color:#e9e9e9; height: 2.5rem;">

                        <button class="font-weight-bold border-0 weight2 mt-4 w-25" style="background-color:#64b496;color: white;height: 2.5rem;border-radius: 4px;">lOGIN</button>


                </div>

                <div class="card mt-4 p-3">
                    <form action="">
                        <h5>Billing Details</h5>
                        <h6 class="pt-2">Checkout Options</h6>

                        <label class="form-check-label pl-4 mt-2" for="radio1">
                            <input type="radio" class="form-check-input" id="radio1" name="optradio" value="option1" checked>I want to use an existing address
                          </label>
                          <label class="form-check-label  pl-5 mt-2" for="radio1">
                            <input type="radio" class="form-check-input" id="radio1" name="optradio" value="option1" checked>I want to use new address
                          </label>

                          <div class="row">
                            <div class="col-sm-6">

                                <label for="Email Address" class="mt-2">First Name*</label>
                                <input type="text" id="First Name*" name="First Name*" placeholder="Enter your First Name*" class="p-3" style="border-color:#e9e9e9; height: 2.5rem;">
                            </div>
                            
                            <div class="col-sm-6">

                                <label for="Email Address" class="mt-2">Last Name*</label>
                                <input type="text" id="Last Name*" name="Last Name*" placeholder="Enter your Last Name*" class="p-3" style="border-color:#e9e9e9; height: 2.5rem;">
                            </div>
                          </div>
                                
                      

                        
                    </form>

                    <label for="Email Address" class="mt-2">Address</label>
                    <input type="Address" id="Address" name="Address" placeholder="Address line 1" class="p-3" style="border-color:#e9e9e9; height: 2.5rem;">
                  
                    
                    <div class="row">
                        <div class="col-sm-6">

                            <label for="sell" class="mt-2">City</label>
                            <select class="form-control" id="sel1">
                                <option>City 1</option>
                                <option>City 2</option>
                                <option>City 3</option>
                                <option>City 4</option>
                                
                                <option>City 5</option>
                              </select>
                        </div>
                        
                        <div class="col-sm-6">

                            <label for="Email Address" class="mt-2">Last Name*</label>
                            <input type="text" id="Last Name*" name="Last Name*" placeholder="Enter your Last Name*" class="p-3" style="border-color:#e9e9e9; height: 2.5rem;">
                        </div>
                      </div>
                     
                    <div class="row">
                        <div class="col-sm-6">

                            <label for="sell" class="mt-2">Country</label>
                            <select class="form-control" id="sel1">
                                <option>Country 1</option>
                                <option>Country 2</option>
                                <option>Country 3</option>
                                <option>Country 4</option>
                                
                                <option>Country 5</option>
                              </select>
                        </div>
                        
                        <div class="col-sm-6">

                            <label for="sell" class="mt-2">Region State</label>
                            <select class="form-control" id="sel1">
                                <option>Region/State 1</option>
                                <option>Region/State 2</option>
                                <option>Region/State 3</option>
                                <option>Region/State 4</option>
                                
                                <option>Region/State 5</option>
                              </select>
                        </div>
                      </div>
                      
                    
                </div>

                <button class="font-weight-bold border-0 weight2 mt-4 w-25 float-right" style="background-color:#64b496;color: white;height: 2.5rem;border-radius: 4px;">Place order</button>

            </div>
        </div>
    </div>




<br><br><br>
    <footer class="bg-light py-5">
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-4 text-center text-md-start mb-4 animate__animated animate__fadeInLeft">
                    <img src="logo.png" alt="Logo" class="img-fluid mb-3">
                    <p class="text-muted">Carrot is the biggest market of grocery products. Get your daily needs from our store.</p>
                    <p class="text-muted"><i class="ri-map-pin-line text-success"></i> 51 Green St. Huntington, NY 11746, USA</p>
                    <p class="text-muted"><i class="ri-mail-send-fill text-success"></i> example@email.com</p>
                    <p class="text-muted"><i class="ri-phone-line text-success"></i> +91 123 4567890</p>
                </div>
                
                <div class="col-md-2 mb-4 text-center text-md-start animate__animated animate__fadeInUp" id="Company">
                    <h5>Company</h5>
                    <ul class="list-unstyled text-muted">
                        <li>About Us</li>
                        <li>Delivery Info</li>
                        <li>Privacy Policy</li>
                        <li>Terms & Conditions</li>
                        <li>Contact Us</li>
                        <li>Support Center</li>
                    </ul>
                </div>
        
                    <div class="col-md-2 mb-4 text-center text-md-start animate__animated animate__fadeInUp" id="category">
                        <h5>Category</h5>
                        <ul class="list-unstyled text-muted">
                            <li>Dairy & Bakery</li>
                            <li>Snack & Spice</li>
                            <li>Juice & Drinks</li>
                            <li>Chicken & Meat</li>
                            <li>Fast Food</li>
                        </ul>
                    </div>


                    <div class="accordion" id="footerAccordion">
                        <div class="col-md-2 mb-4 text-center text-md-start animate__animated animate__fadeInUp d-md-none" id="Company1">
                            <h5 class="d-md-block d-none text-dark fw-bold">Company</h5>
                            <div class="d-md-none">
                                <button class="btn btn-success coll-com-btn py-2 shadow-sm rounded d-flex justify-content-between align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#companyMenu1" aria-expanded="false" aria-controls="companyMenu1">
                                    Company <i class="ri-arrow-down-s-line"></i>
                                </button>
                                <div id="companyMenu1" class="collapse mt-2" data-bs-parent="#footerAccordion">
                                    <ul class="list-group shadow-sm rounded">
                                        <li class="list-group-item border-0 py-2"><a class="text-dark fw-medium text-decoration-none" href="#">About Us</a></li>
                                        <li class="list-group-item border-0 py-2"><a class="text-dark fw-medium text-decoration-none" href="#">Delivery Info</a></li>
                                        <li class="list-group-item border-0 py-2"><a class="text-dark fw-medium text-decoration-none" href="#">Privacy Policy</a></li>
                                        <li class="list-group-item border-0 py-2"><a class="text-dark fw-medium text-decoration-none" href="#">Terms & Conditions</a></li>
                                        <li class="list-group-item border-0 py-2"><a class="text-dark fw-medium text-decoration-none" href="#">Contact Us</a></li>
                                        <li class="list-group-item border-0 py-2"><a class="text-dark fw-medium text-decoration-none" href="#">Support Center</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    
                        <div class="col-md-2 mb-4 text-center text-md-start animate__animated animate__fadeInUp d-md-none" id="category1">
                            <h5 class="d-md-block d-none text-dark fw-bold">Category</h5>
                            <div class="d-md-none">
                                <button class="btn btn-success w-100 py-2 shadow-sm rounded d-flex justify-content-between align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#companyMenu2" aria-expanded="false" aria-controls="companyMenu2">
                                    Category <i class="ri-arrow-down-s-line"></i>
                                </button>
                                <div id="companyMenu2" class="collapse mt-2" data-bs-parent="#footerAccordion">
                                    <ul class="list-group shadow-sm rounded">
                                        <li class="list-group-item border-0 py-2"><a class="text-dark fw-medium text-decoration-none" href="#">About Us</a></li>
                                        <li class="list-group-item border-0 py-2"><a class="text-dark fw-medium text-decoration-none" href="#">Delivery Info</a></li>
                                        <li class="list-group-item border-0 py-2"><a class="text-dark fw-medium text-decoration-none" href="#">Privacy Policy</a></li>
                                        <li class="list-group-item border-0 py-2"><a class="text-dark fw-medium text-decoration-none" href="#">Terms & Conditions</a></li>
                                        <li class="list-group-item border-0 py-2"><a class="text-dark fw-medium text-decoration-none" href="#">Contact Us</a></li>
                                        <li class="list-group-item border-0 py-2"><a class="text-dark fw-medium text-decoration-none" href="#">Support Center</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    
                
                <!-- Bootstrap JS (required for collapse to work) -->
                <script src="ht&nbsp;&nbsp; &nbsp;  :&nbsp;//cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    
                <div class="col-md-4 text-center text-md-start animate__animated animate__fadeInRight">
                    <h5>Subscribe Our Newsletter</h5>
                    <div class="input-group mb-3">
                        <input type="text" class="form-control" placeholder="Search here">
                        <button class="btn btn-success"><i class="ri-send-plane-fill"></i></button>
                    </div>
                    <div class="social-icons d-flex justify-content-center justify-content-md-start">
                        <i class="ri-twitter-x-line mx-2 text-dark"></i>
                        <i class="ri-facebook-circle-fill mx-2 text-dark"></i>
                        <i class="ri-instagram-line mx-2 text-dark"></i>
                        <i class="ri-linkedin-box-fill mx-2 text-dark"></i>
                    </div>
                    <div class="mt-4 d-flex  justify-content-center justify-content-md-start animate__animated animate__zoomIn">
                        <div class="image-hover position-relative">
                            <img src="1.jpg" class="img-fluid m-1 rounded" style="width: 5rem; height: 5rem;">
                            <i class="ri-instagram-fill overlay-icon"></i>
                        </div>
                        <div class="image-hover position-relative">
                            <img src="2.jpg" class="img-fluid m-1 rounded" style="width: 5rem; height: 5rem;">
                            <i class="ri-instagram-fill overlay-icon"></i>
                        </div>
                        <div class="image-hover position-relative">
                            <img src="3.jpg" class="img-fluid m-1 rounded" style="width: 5rem; height: 5rem;">
                            <i class="ri-instagram-fill overlay-icon"></i>
                        </div>
                        <div class="image-hover position-relative">
                            <img src="4.jpg" class="img-fluid m-1 rounded" style="width: 5rem; height: 5rem;">
                            <i class="ri-instagram-fill overlay-icon"></i>
                        </div>
                    </div>
    
                </div>
            </div>
        </div>
    </footer>
    

</body>
</html>