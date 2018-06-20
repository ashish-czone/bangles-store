<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Title</title>
    <style>
        :root {
            --primary-color: coral;
            --secondary-color: seagreen;
            --secondary-color-light: lightgreen;
            --neutral-color: grey;
            --text-color: #333333;
            --text-color-light: #ececec;
            --link-color:steelblue;
            --dark-background-color: darkslategray;
            --font-family: Arial, Helvetica, sans-serif;
        }

        body{
            font-family: var(--font-family);
            color: var(--text-color);
            font-size: 16px;
            margin: 0;
            padding: 0;
        }

        h1, ul{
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

        /**ADDITIONAL**/
        .card-image-circular .image-container > img{
            max-height: 200px;
        }
        .header{
            height: 5em;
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
            transition:all .5s;
            height:5em;
        }

        .header.scrolled{
            height:3em;
            background-color: white;
            opacity: .9;
        }

        .site-logo{
            max-height: 80px;
        }

        .header.scrolled .site-logo{
            max-height: 33px;
        }

        .header-left{
            flex: 1;
        }

        .main-menu{
            display: flex;
            height: 100%;
            align-items: center;
        }

        .desktop-menu{
            display: none;
            color: white;
        }

        .desktop-menu ul{
            list-style: none;
            display: flex;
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
        }

        @media screen and (min-width: 992px){
            .hero{
                height: 100vh;
            }
        }



        /**CARD list*/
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
    </style>

</head>
<body>
<!--Start header-->
<div class="header fixed-top">
    <div class="header-left">
        <a id="site-title" href="/" title="Jewelry - HTML Template theme">
            <img class="img-responsive site-logo" src="./bs3/images/demo_77x77.png">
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
<section class="hero">
    <img src="./bs3/images/demo_1920x1280.png">
</section>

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
<div class="owl-carousel card-list card-list-2-columns">
    <?php foreach(array(1,2,3,4,5, 6, 7) as $row):?>
    <div class="card-display card-style-row card-image-circular card-background-dark">
        <div class="image-container"><img src="./images/No_image_available.png"></div>
        <div class="content-container">
            <h3>Heading</h3>
            <h5>Sub-heading</h5>
            <p>Some description here</p>
            <a href="#">More...</a>
        </div>
    </div>
    <?php endforeach?>

</div>

<div class="card-list card-list-2-columns">
    <?php foreach(array(1,2,3,4,5, 6, 7) as $row):?>
        <div class="card-display card-style-row card-image-circular card-background-dark">
            <div class="image-container"><img src="./images/No_image_available.png"></div>
            <div class="content-container">
                <h3>Heading</h3>
                <h5>Sub-heading</h5>
                <p>Some description here</p>
                <a href="#">More...</a>
            </div>
        </div>
    <?php endforeach?>



</div>

<script src="./bs3/js/jquery-1.9.1.min.js"></script>
<script src="./bs3/js/jquery.owl.carousel.min.js" type="text/javascript"></script>
<link href="./bs3/css/jquery.owl.carousel.css" rel="stylesheet" type="text/css" media="all">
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

        applyOwlCarousel('.owl-carousel');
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