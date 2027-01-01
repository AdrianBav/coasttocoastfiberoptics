<header>
    <div class="container">

        <div class="row h-top">
            <div class="grid_12">
                <h1 class="logo">
                    <a href="/">Coast to Coast Communications Inc.</a>
                </h1>
                <div class="fright">
                    <div>Call Us 24/7:</div>
                    <div class="text-2"><i class="fa fa-phone"></i> (214) 497-6136</div>
                </div>
            </div>
        </div>

        <div class="row">
            <nav class="grid_12">
                <ul class="sf-menu">
                    <li class="{{ request()->routeIs('home', 'home.fallback') ? 'current' : '' }}"><a href="/">Home</a><div class="li-bord"></div></li>
                    <li class="{{ request()->routeIs('about') ? 'current' : '' }}"><a href="/about-us">About Us</a><div class="li-bord"></div></li>
                    <li class="{{ request()->routeIs('contact') ? 'current' : '' }}"><a href="/contact-us">Contact Us</a><div class="li-bord"></div></li>
                </ul>
            </nav>
        </div>

        <div class="row">
            <div class="block-1">
                <div class="grid_12">

                    <div class="box-1">
                        <img src="/assets/images/home-1.jpg" alt="Underground Fiber Optic Installation Specialist" class="wrapper">
                        <div class="inside">
                            <h2>Underground Fiber Optic Installation Specialist</h2>
                            <div>Our knowledge of installation has helped us grow to installing millions of feet of fiber each year</div>
                            <a href="/about-us" class="btn">Read more <i class="fa fa-arrow-circle-o-right"></i></a>
                        </div>
                    </div>

                    <div class="box-1">
                        <img src="/assets/images/home-2.jpg" alt="Night or Day, Rain or Shine, We'll be Working" class="wrapper">
                        <div class="inside">
                            <h2>Night or Day, Rain or Shine, We'll be Working</h2>
                            <div>We work in all weather conditions, day and night, to make sure your project gets done on time</div>
                        </div>
                    </div>

                    <div class="box-1">
                        <img src="/assets/images/home-3.jpg" alt="Knowledge, Experience, Man Power" class="wrapper">
                        <div class="inside">
                            <h2>Knowledge, Experience, Man Power</h2>
                            <div>Combined experience of <span class="total-years">46</span> years of installing fiber optic cable</div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</header>