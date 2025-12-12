<!doctype html>
<html lang="in">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta property="og:locale" content="id_ID" />
    <meta property="og:type" content="website" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:description" content="" />
    <meta name="twitter:title" content="" />
    <meta name="twitter:site" content="" />
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta itemprop="description" content="">
    <meta name="twitter:description" content="">
    <meta property="og:description" itemprop="description" content="">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,400;0,800;1,800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">

    <title> @yield('title') </title>

    <link rel="stylesheet" href="{{ asset('frontend/assets/css/style.css') }}">
    <link rel="icon" href="{{ asset('frontend/assets/public/favicon.ico') }}">
    <!-- owl -->
    <link rel="stylesheet"href="{{ asset('frontend/assets/css/owl.carousel.min.css') }}">
    <link rel="stylesheet"href="{{ asset('frontend/assets/css/owl.theme.default.css') }}">
    @livewireStyles

    <title>Homepage | Riils</title>
</head>
<body>

    @include('layouts.inc.frontend.navbarIndex')
    
    <main>
        @yield('content')
    </main>

    @include('layouts.inc.frontend.footer')

    <!-- javascript -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js" integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.6/umd/popper.min.js" integrity="sha384-wHAiFfRlMFy6i5SRaxvfOCifBUQy1xHdJ/yoi7FRNXMRBu5WHdZYu1hA6ZOblgut" crossorigin="anonymous"></script>
    <script src="https://sevenpion.co.id/assets/owl/owl.carousel.min.js"></script>
    <script>
        $(document).ready(function() {
        $('.clients').owlCarousel({
            loop: true,
            margin: 10,
            nav: false,
            dots: false,
            autoplay:false,
            responsive: {
            0: {
                items: 2
            },
            600: {
                items: 3
            },
            1000: {
                items: 5
            }
            }
        });
        });
        $(document).ready(function() {
        $('.makeItReal').owlCarousel({
            loop: true,
            margin: 10,
            nav: false,
            dots: false,
            autoplay:true,
            autoplayTimeout:4000,
            responsive: {
            0: {
                items: 2
            },
            600: {
                items: 3
            },
            1000: {
                items: 3
            },
            1700: {
                items: 6
            }
            }
        });
        });
        /*Interactivity to determine when an animated element in in view. In view elements trigger our animation*/
        $(document).ready(function() {
            //window and animation items
            var animation_elements = $.find('.animasi');
            var web_window = $(window);
            //check to see if any animation containers are currently in view
            function check_if_in_view() {
            //get current window information
            var window_height = web_window.height();
            var window_top_position = web_window.scrollTop();
            var window_bottom_position = (window_top_position + window_height);
            //iterate through elements to see if its in view
            $.each(animation_elements, function() {
                //get the element sinformation
                var element = $(this);
                var element_height = $(element).outerHeight();
                var element_top_position = $(element).offset().top;
                var element_bottom_position = (element_top_position + element_height);
                //check to see if this current container is visible (its viewable if it exists between the viewable space of the viewport)
                if ((element_bottom_position >= window_top_position) && (element_top_position <= window_bottom_position)) {
                    element.addClass('in-view');
                } else {
                    element.removeClass('in-view');
                }
            });
        }
            //on or scroll, detect elements in view
            $(window).on('scroll resize', function() {
                check_if_in_view()
            })
            //trigger our scroll event on initial load
            $(window).trigger('scroll');
        });
    </script>

    @livewireScripts
</body>
</html>