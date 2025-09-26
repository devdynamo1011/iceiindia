<a href="#" class="scrollToTop"><i class="fa fa-angle-up"></i></a>
<!--Loader-->
<div class="loader">
  <div class="bouncybox">
      <div class="bouncy"></div>
    </div>
</div>

<div class="topbar">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="pull-left">
        <span class="info"><a href="#."> Have any question?</a></span>
        <span class="info"><i class="icon-phone2 fa-solid fa-mobile-screen-button"></i>+91 85115 88332</span>
        <span class="info"><i class="icon-mail fa-solid fa-envelope"></i>admission@iceiindia.com</span>
        </div>
        <ul class="social_top pull-right">
          <li><a href="/"><i class="fa fa-facebook fa-brands fa-facebook-f"></i></a></li>
          <li><a href="/"><i class="icon-twitter4 fa-brands fa-instagram"></i></a></li>
          <li><a href="/"><i class="icon-google fa-brands fa-youtube"></i></a></li>
        </ul>
      </div>
    </div>
  </div>
</div>

<!--Header-->
<header>
  <nav class="navbar navbar-default navbar-fixed white no-background bootsnav">
    <div class="container"> 
       <div class="search_btn btn_common"><i class="icon-icons185 fa-solid fa-magnifying-glass"></i></div>
      <div class="navbar-header">
        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#navbar-menu">
          <i class="fa fa-bars"></i>
        </button>
        <a class="navbar-brand" href="{{ route('home') }}">
          <img src="images/logo-white.png" alt="logo" class="logo logo-display">
          <img src="images/logo.png" class="logo logo-scrolled" alt="">
        </a>
      </div>
      <div class="collapse navbar-collapse" id="navbar-menu">
        <ul class="nav navbar-nav navbar-right" data-in="fadeInDown" data-out="fadeOut">
          <li><a href="{{ route('home') }}">Home</a></li>
          <li><a href="{{ route('about') }}">About</a></li>

          <li class="dropdown megamenu-fw">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">courses</a>
            <ul class="dropdown-menu megamenu-content" role="menu">
              <li>
                <div class="row">
                  <div class="col-menu col-md-3">
                      <a href="{{ route('courses') }}" class="btn_common blue border_radius">All Courses</a>
                  </div>
                  <div class="col-menu col-md-3">
                    <h6 class="title">IT courses</h6>
                    <div class="content">
                      <ul class="menu-col">
                        <li><a href="/">Web development</a></li>
                        <li><a href="/">App Development</a></li>
                        <li><a href="/">Machine Learning</a></li>
                        <li><a href="/">Artificial Intelligence</a></li>
                      </ul>
                    </div> 
                  </div>
                  <div class="col-menu col-md-3">
                    <h6 class="title">Accounting Courses</h6>
                    <div class="content">
                      <ul class="menu-col">
                        <li><a href="/">Tally Prime</a></li>
                        <li><a href="/">GST</a></li>
                        <li><a href="/">Income Tax</a></li>
                      </ul>
                    </div>
                  </div>
                  <div class="col-menu col-md-3">
                    <h6 class="title">Graphics Design</h6>
                    <div class="content">
                      <ul class="menu-col">
                        <li><a href="/">Photoshop</a></li>
                        <li><a href="/">Illustrator</a></li>
                        <li><a href="/">CorelDraw</a></li>
                        <li><a href="/">Figma</a></li>
                      </ul>
                    </div>
                  </div>
                </div>
              </li>
            </ul>
          </li>

          <!-- 
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" >courses</a>
            <ul class="dropdown-menu">
              <li><a href="courses.html">Courses</a></li>
              <li><a href="course_detail.html">Courses Detail</a></li>
            </ul>
          </li>
          <li class="dropdown">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown" >events</a>
            <ul class="dropdown-menu">
              <li><a href="event.html">events</a></li>
              <li><a href="event_detail.html">Events Detail</a></li>
            </ul>
          </li>
          -->

          <li><a href="{{ route('blog') }}">Blog</a></li>
          <li><a href="{{ route('contact') }}">Contact Us</a></li>
        </ul>
      </div>
    </div>   
  </nav>
</header>


<!--Search-->
<div id="search">
  <button type="button" class="close">×</button>
  <form>
    <input type="search" value="" placeholder="Search here...."  required/>
    <button type="submit" class="btn btn_common blue">Search</button>
  </form>
</div>