<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">
<title>ICEI | Courses</title>
<x-headers/>
</head>

<body>
<x-header/>

<!--Page Header-->
<section class="page_header padding-top">
  <div class="container">
    <div class="row">
      <div class="col-md-12 page-content">
        <h1>Student Courses</h1>
        <p>We offer the most complete house renovating services in the country</p>
        <div class="page_nav">
      <span>You are here:</span> <a href="index.html">Home</a> <span><i class="fa fa-angle-double-right"></i>Courses</span>
      </div>
      </div>
    </div>
  </div>
</section>
<!--Page Header-->

<!-- Courses -->
<section id="course_all" class="padding-bottom">
  <div class="container">
    <div class="row">
      @foreach($courses as $thumb => $course)
      <div class="col-xs-6 col-sm-6 col-md-3 col-lg-3">
        <div class="course margin_top wow fadeIn" data-wow-delay="100ms">
          <div class="image bottom25">
            <img src="{{ asset('images/0_All_Images/' . $thumb) }}" alt="{{ $course['title'] }}" class="border_radius">
          </div>
          <h3 class="bottom10"><a href="/">{{ $course['title'] }}</a></h3>
          <p class="bottom20">{{ $course['short_description'] }}</p>
          <a class="btn_common yellow border_radius" href="{{ route('course_detail') }}">view details</a>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
<!-- Courses ends -->

<x-footer/>
<x-footers/>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
$(document).ready(function(){
    var maxHeight = 0;
    $('.course').each(function(){
        if ($(this).height() > maxHeight) {
            maxHeight = $(this).height();
        }
    });
    $('.course').height(maxHeight);
});
</script>
</body>
</html>