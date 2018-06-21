<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Title</title>
    <link href="./bs3/css/jquery.owl.carousel.css" rel="stylesheet" type="text/css" media="all">
    <link href="./bs3/css/font-awesome.min.css" rel="stylesheet" type="text/css" media="all">
    <link href="./css/animate.min.css" rel="stylesheet" type="text/css" media="all">
    <style>
        :root {
            --primary-color: #92cabf;
            --secondary-color: #d690a0;
            --secondary-color-light: lightgreen;
            --neutral-color: grey;
            --text-color: #666;
            --text-color-light: #ececec;
            --link-color:steelblue;
            --dark-background-color: darkslategray;
            --font-family: Arial, Helvetica, sans-serif;
        }

        body{
            font-family: var(--font-family);
            color: var(--text-color);
            font-size: 1em;
            margin: 0;
            padding: 0;
        }

        body, h1, h2, h3, h4, h5, h6{
            margin: 0;
            color: var(--text-color);
        }

        ul{
            margin: 0;
        }
        img{
            max-width: 100%;
        }

        h3{
            font-size: 20px;
            margin: 0;
        }

        a{
            color: var(--link-color);
            text-decoration: none;
        }

        .primary-color-text{
            color: var(--primary-color);
        }

        .border-bottom-light{
            border-bottom: 1px solid #f6f6f6;
        }

        /**ADDITIONAL**/
        .card-image-circular .image-container > img{
            max-height: 100%;
        }
        .header{
            height: 4em;
        }
        .header.scrolled {
            height: 3em;
        }

        /**NavBar*/
        .fixed-top{
            position: fixed;
            top:0;
        }

        .header{
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 100000;
            width: 100%;
            transition:all .25s ease-in-out;
            height:4em;
        }

        .header.scrolled{
            height:3em;
            background-color: white;
            opacity: .9;
            box-shadow: 0 1px 3px rgba(0,0,0,.3);
        }

        .site-logo{
            max-height: 4em;
        }

        .header.scrolled .site-logo{
            max-height: 2em;
        }

        .header-left{
            flex: 1;
        }

        .main-menu{
            display: flex;
            height: 100%;
            align-items: center;
        }

        .mobile-menu-icon{
            margin-right: 1em;
        }
        .desktop-menu{
            display: none;
            color: white;
        }

        .desktop-menu ul{
            list-style: none;
            display: flex;
        }

        .header .desktop-menu li{
            margin-right: 1em;
        }

        .header.scrolled .desktop-menu li a{
            color: var(--primary-color);
        }

        @media screen and (min-width: 992px){
            .mobile-menu-icon{
                display: none;
            }
            .desktop-menu{
                display: flex;
            }
        }

        /**HERO*/
        .hero{
            height: 15em;
            overflow: hidden;
        }

        @media screen and (min-width: 992px){
            .hero{
                height: 100vh;
            }
        }


        /**HOMEPAGE SECTIONS*/

        .section{
            padding: 3em 0;
        }
        .section-heading{
            margin: 0 0 2em 0;
        }

        .section-heading h1 {
            display: block;
            font-size: 45px;
            font-weight: 300;
            text-align: center;
        }

        .section-heading h1:after {
            content: "";
            position: relative;
            height: 4px;
            width: 60px;
            display: block;
            text-align: center;
            margin: 13px auto;
            border-radius: 5em;
            background-color: var(--primary-color);
        }

        /**ANIMATION**/
        .section-heading{
            transition: all 1.2s ease-in-out;
        }

        /**CARD list slider*/
        .card-list-slider .card-display{
            margin: .3em!important;
        }

        .card-list .card-display{
            margin-bottom: 1%;
        }

        @media screen and (min-width: 992px){
            .card-list{
                display: flex;
                flex-flow: row wrap;
            }

            .card-list-2-columns .card-display{
                flex-basis:49%;
                margin: .5%;
            }

            .card-list-3-columns .card-display{
                flex-basis:32.3%;
                margin: .5%;
            }

            .card-list-4-columns .card-display{
                flex-basis:24%;
                margin: .5%;
            }

        }

        .card-list{
            animation: 1s;
        }

        .alternating-card-list .card-style-column:nth-child(2n) {
            flex-direction: column-reverse;
        }

        .alternating-card-list .card-style-column-reverse:nth-child(2n) {
            flex-direction: column;
        }

        .alternating-card-list .card-style-row:nth-child(2n) {
            flex-direction: row-reverse;
        }

        .alternating-card-list .card-style-row-reverse:nth-child(2n) {
            flex-direction: row;
        }


        /**CARD preview/
         */
        .card-display{
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .card-evenly-spaced{
            justify-content: space-between;
        }

        .card-display > div{
            padding: 10px;
        }

        .card-display > .content-container{
            flex: 1;
        }

        .content-container h3{
            color: var(--secondary-color);
        }

        .content-container h5{
            font-weight: 400;
            color: var(--neutral-color);
        }

        .card-image-circular .image-container > img{
            border: 2px solid var(--primary-color);
            border-radius: 50%;
        }

        /** CONTENT ARRAGEMENT */
        .card-style-row{
            flex-direction: row;
        }

        .card-style-row-reverse{
            flex-direction: row-reverse;
        }
        .card-style-column{
            flex-direction: column;
        }
        .card-style-column .content-container, .card-style-column-reverse .content-container{
            text-align: center;
        }

        .card-style-column-reverse{
            flex-direction: column-reverse;
        }

        /**BACKGROUND STYLES**/
        .card-background-dark{
            border-radius: 4px;
            background-color: var(--dark-background-color);
        }

        .card-shadow{
            box-shadow: 0 1px 3px rgba(0,0,0,.3);
        }

        .card-background-dark .content-container h3{
            color: var(--secondary-color-light);
        }

        .card-background-dark .content-container{
            color: var(--text-color-light);
        }

        /**ANIMATION*/
        .card-display{
            transition:all 1s;
        }

        /**BACKGROUND GRADIENTS*/
        .background-gradient-1{
            background: linear-gradient(45deg, rgba(126, 204, 187, 0.6) 0%, rgba(204, 126, 145, 0.6) 50%, rgba(204, 183, 126, 0.6) 100%)
        }

        .background-gradient-2{
            background: linear-gradient(-45deg,#feab62 0,#c6fce0 100%);
        }

        .background-dark-grey-1{
            background-color: #4d4d57;
        }

        .background-dark-grey-1 .text-light{
            color:#fdfdf5;
        }

        .fixed-background{
            background-attachment: fixed;
            background-repeat: no-repeat;
            background-size: cover;
        }
    </style>

</head>
<body>
<!--Start header-->
<div class="header fixed-top">
    <div class="header-left">
        <a id="site-title" href="/" title="Jewelry - HTML Template theme">
            <img class="img-responsive site-logo" src="./static/logo.png">
        </a>
    </div>

    <div class="main-menu">
        <div class="mobile-menu-icon">
            <i class="fa fa-bars"></i>
        </div>
        <div class="desktop-menu">
            <ul>
                <li><a href="#">Home</a></li>
                <li><a href="#">About Us</a></li>
                <li><a href="#">Contact Us</a></li>
            </ul>
        </div>

    </div>
</div>
<!--End header-->
<section class="hero fixed-background" style="background-image: url('./bs3/images/demo_1920x1280.png')">
</section>
<section class="section border-bottom-light">
    <select class="card-list-columns" onchange="changeCardListColumns(this)">
        <option value="card-list-2-columns">2</option>
        <option value="card-list-3-columns">3</option>
        <option value="card-list-4-columns">4</option>
    </select>

    <select class="card-style" onchange="changeCardStyle(this)">
        <option value="card-style-row">card-style-row</option>
        <option value="card-style-row-reverse">card-style-row-reverse</option>
        <option value="card-style-column">card-style-column</option>
        <option value="card-style-column-reverse">card-style-column-reverse</option>
    </select>
    Alternating: <input type="checkbox" onchange="toggleAlternating(this)">
    <div class="card-list-slider card-list card-list-2-columns">
        <?php foreach(array(1,2,3,4,5, 6, 7) as $row):?>
            <div class="card-display card-style-row card-image-circular card-shadow">
                <div class="image-container"><img src="./images/No_image_available.png"></div>
                <div class="content-container">
                    <h3>Heading</h3>
                    <h5>Sub-heading</h5>
                    <p>Some description here</p>
                    <a href="#">More...</a>
                </div>
            </div>
        <?php endforeach ?>
    </div>
</section>

<section class="section background-dark-grey-1">
    <div data-animate="fadeInDown">
        <h1 class="primary-color-text">Why Us?</h1>
    </div>
    <div class="card-display card-style-row">
        <div class="card-image"><img src="./static/300x300.jpg"></div>
        <div class="text-light">
            Bacon ipsum dolor amet doner hamburger turducken pancetta ribeye drumstick. Swine biltong brisket bacon porchetta. Kevin cow short ribs, turkey pancetta alcatra meatball beef spare ribs hamburger leberkas. Chicken cupim ham kevin, alcatra t-bone short ribs tongue drumstick. Bacon shankle burgdoggen corned beef, brisket chuck doner kevin tail alcatra. Flank sausage ball tip beef ribs brisket strip steak.
        </div>
    </div>

</section>
<section class="section border-bottom-light">
    <div class="section-heading" data-animate="fadeInDown">
        <h1>Features</h1>
    </div>

    <div class="card-list card-list-2-columns">
        <?php foreach(array(1,2) as $row):?>
            <div class="card-display card-style-row card-image-circular card-background-dark">
                <div class="image-container"><img src="./images/No_image_available.png"></div>
                <div class="content-container">
                    <h3>Heading</h3>
                    <h5>Sub-heading</h5>
                    <p>Some description here</p>
                    <a href="#">More...</a>
                </div>
            </div>
        <?php endforeach ?>
    </div>
</section>

<section class="section border-bottom-light">
    <div class="card-list card-evenly-spaced">
        <?php foreach(array(1,2,3,4,5) as $row):?>
            <div class="card-display card-style-column card-image-circular">
                <div class="image-container" style="height: 100px"><img src="./images/No_image_available.png"></div>
                <div class="content-container">
                    <h3>Heading</h3>
                    <h5>Sub-heading</h5>
                    <p>Some description here</p>
                    <a href="#">More...</a>
                </div>
            </div>
        <?php endforeach ?>
    </div>
</section>

<script src="./bs3/js/jquery-1.9.1.min.js"></script>
<script src="./js/jquery.waypoints.min.js" type="text/javascript"></script>
<script src="./bs3/js/jquery.owl.carousel.min.js" type="text/javascript"></script>

<script>
    $(function () {
        function applyOwlCarousel(ele) {
            $(ele).owlCarousel({
                navigation : true,
                pagination: false,
                autoPlay: true,
                stopOnHover: true,
                items: 4,
                itemsDesktop : [1199,4],
                itemsDesktopSmall : [979,3],
                itemsTablet: [768,3],
                itemsTabletSmall: [540,2],
                itemsMobile : [360,1],
                scrollPerPage: true,
                navigationText: ['<span class="btooltip" title="Previous"></span>', '<span class="btooltip" title="Next"></span>'],

            });
        }

        applyOwlCarousel('.card-list-slider');

        var waypoint = new Waypoint({
            element: $('*[data-animate]'),
            handler: function() {
                $(this.element).toggleClass($(this.element).attr('data-animate'));
            },
            offset: '100%'
        })


    })

    function scrollMenu() {
        var t = 50, header = $(".header");
        $(window).scrollTop() > t ? header.addClass("scrolled"): '';
        $(window).on("scroll", function() {
            $(window).scrollTop() > t ? header.addClass("scrolled") : header.removeClass("scrolled")
        })
    }
    scrollMenu();


    function changeCardListColumns(ele) {
        $('.card-list').removeClass(function (index, className) {
            return (className.match (/(^|\s)card-list-\S+/g) || []).join(' ');
        });
        $('.card-list').addClass($(ele).val())
    }

    function changeCardStyle(ele) {
        $('.card-display').removeClass(function (index, className) {
            return (className.match (/(^|\s)card-style-\S+/g) || []).join(' ');
        });
        $('.card-display').addClass($(ele).val())
    }

    function toggleAlternating(ele) {
        if($(ele).is(":checked")){
            $('.card-list').addClass('alternating-card-list');
        }else{
            $('.card-list').removeClass('alternating-card-list');
        }
    }
</script>
</body>
</html>