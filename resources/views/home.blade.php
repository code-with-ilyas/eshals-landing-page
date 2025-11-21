<x-layout></x-layout>

<style>
    
    body {
        overflow: auto;
      
        scrollbar-width: none;
   
        -ms-overflow-style: none;
      
    }

    html::-webkit-scrollbar,
    body::-webkit-scrollbar {
        width: 0;
    
        background: transparent;
        
    }

   
    body {
        overflow-y: scroll;
    
        scrollbar-width: none;
       
        -ms-overflow-style: none;
       
    }

    body::-webkit-scrollbar {
        width: 0;
      
    }

   
    .fade-in {
        opacity: 0;
        transform: translateY(30px);
        transition: opacity 1s ease-out, transform 1s ease-out;
    }

    .fade-in.visible {
        opacity: 1;
        transform: translateY(0);
    }


    .section {
        padding: 60px 0;
    }

    .inner-content h2 {
        font-weight: 700;
        font-size: 32px;
    }

    .inner-content span {
        font-size: 16px;
        color: #555;
    }
</style>

<div class="main-banner fade-in" id="top">
    <div class="container-fluid">
        <div class="row">

            <div class="col-lg-6">
                <div class="left-content">
                    <div class="thumb">
                        <img src="{{ asset('assets/images/23.jpg') }}" alt="">
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="right-content">
                    <div class="row">

                        <div class="col-lg-6">
                            <div class="right-first-image">
                                <div class="thumb">
                                    <img src="{{ asset('assets/images/31.jpg') }}" alt="">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="right-first-image">
                                <div class="thumb">
                                    <img src="{{ asset('assets/images/32.jpg') }}" alt="">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="right-first-image">
                                <div class="thumb">
                                    <img src="{{ asset('assets/images/33.jpg') }}" alt="">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="right-first-image">
                                <div class="thumb">
                                    <video controls width="100%">
                                        <source src="{{ asset('assets/images/50.mp4') }}" type="video/mp4">
                                        Your browser does not support HTML5 video.
                                    </video>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<div class="fade-in">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content text-center">
                    <div class="page-heading about-page-heading" id="top">
                        <h2>ABOUT ESHAL'S COLLECTION</h2>
                        <span>A Trusted Brand For Beautiful Dresses For Little Girls, Womens, Gents</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="about-us fade-in">
    <div class="container">
        <div class="row">

            <div class="col-lg-6">
                <div class="left-image">
                    <img src="{{ asset('assets/images/29.jpg') }}" alt="">
                </div>
            </div>

            <div class="col-lg-6">
                <div class="right-content">
                    <h4>ABOUT ESHAL'S COLLECTION</h4>
                    <span>
                        Eshal Collection is a trusted brand offering beautiful and high-quality dresses for little girls, women, and gents. We focus on style, comfort, and unique designs that make every outfit memorable.
                    </span>

                    <div class="quote">
                        <i class="fa fa-quote-left"></i>
                        <p>
                            Our goal is to ensure every girl and woman can enjoy fashionable, comfortable, and premium-quality clothing that suits her personality.
                        </p>
                    </div>

                    <p>
                        Each dress at Eshal Collection is made with love, care, and attention to detail. We use the finest materials and creative designs to provide outfits that are stylish, comfortable, and perfect for every occasion. Your satisfaction is our priority.
                    </p>

                    <ul>
                        <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                        <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                        <li><a href="#"><i class="fa fa-linkedin"></i></a></li>
                        <li><a href="#"><i class="fa fa-behance"></i></a></li>
                    </ul>

                </div>
            </div>

        </div>
    </div>
</div>

<section class="our-services fade-in">
    <div class="container">
        <div class="row">

            <div class="col-lg-12">
                <div class="section-heading">
                    <h2>Our Services</h2>
                    <span>Providing quality and stylish clothing for every occasion</span>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="service-item">
                    <h4>Girls Dresses</h4>
                    <p>Beautiful and stylish dresses for little girls, perfect for parties and daily wear.</p>
                    <img src="{{ asset('assets/images/20.jpg') }}" alt="Girls Dresses">
                </div>
            </div>

            <div class="col-lg-4">
                <div class="service-item">
                    <h4>Women’s Wear</h4>
                    <p>Elegant and fashionable outfits for women, crafted with premium quality fabrics.</p>
                    <img src="{{ asset('assets/images/7.jpg') }}" alt="Women Wear">
                </div>
            </div>

            <div class="col-lg-4">
                <div class="service-item">
                    <h4>Mens Wear</h4>
                    <p>Modern and classy menswear for casual and formal occasions.</p>
                    <img src="{{ asset('assets/images/18.jpg') }}" alt="Mens Wear">
                </div>
            </div>

            <div class="col-lg-4">
                <div class="service-item">
                    <h4>Women’s Clothes</h4>
                    <p>Elegant and stylish 3-piece outfits for women, perfect for all occasions.</p>
                    <img src="{{ asset('assets/images/1.jpg') }}" alt="Women Clothes">
                </div>
            </div>

            <div class="col-lg-4">
                <div class="service-item">
                    <h4>Mens Wear</h4>
                    <p>Modern and classy menswear for casual and formal occasions.</p>
                    <img src="{{ asset('assets/images/19.jpg') }}" alt="Mens Wear">
                </div>
            </div>

            <div class="col-lg-4">
                <div class="service-item">
                    <h4>Purses</h4>
                    <p>Trendy and high-quality purses to complement any outfit.</p>
                    <img src="{{ asset('assets/images/28.jpg') }}" alt="Purses">
                </div>
            </div>

        </div>
    </div>
</section>

<section class="section fade-in" id="social">
    <div class="container">
        <div class="row">
            <div class="col-lg-12 text-center">
                <div class="section-heading">
                    <h2>OUR CATEGORIES</h2>
                    <span>Stay updated with the latest collections and offers from Eshal Collection</span>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row images justify-content-center">

            <div class="col-2 text-center">
                <img src="{{ asset('assets/images/22.jpg') }}" alt="Girls Collection" class="img-fluid rounded">
            </div>

            <div class="col-2 text-center">
                <img src="{{ asset('assets/images/23.jpg') }}" alt="Women Collection" class="img-fluid rounded">
            </div>

            <div class="col-2 text-center">
                <img src="{{ asset('assets/images/18.jpg') }}" alt="Men Collection" class="img-fluid rounded">
            </div>

            <div class="col-2 text-center">
                <img src="{{ asset('assets/images/6.jpg') }}" alt="Kids Collection" class="img-fluid rounded">
            </div>

            <div class="col-2 text-center">
                <img src="{{ asset('assets/images/17.jpg') }}" alt="Accessories" class="img-fluid rounded">
            </div>

            <div class="col-2 text-center">
                <img src="{{ asset('assets/images/25.jpg') }}" alt="Bags Collection" class="img-fluid rounded">
            </div>

        </div>
    </div>
</section>

<x-footer></x-footer>

<script>
 
    const faders = document.querySelectorAll('.fade-in');
    const appearOptions = {
        threshold: 0,
        rootMargin: "0px 0px -50px 0px"
    };

    const appearOnScroll = new IntersectionObserver(function(entries, appearOnScroll) {
        entries.forEach(entry => {
            if (!entry.isIntersecting) {
                return;
            } else {
                entry.target.classList.add('visible');
                appearOnScroll.unobserve(entry.target);
            }
        });
    }, appearOptions);

    faders.forEach(fader => {
        appearOnScroll.observe(fader);
    });
</script>