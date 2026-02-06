<div class="container-fluid">
    <div class="container news-container">
        <div class="row">
            <div class="col-md-4 col-xs-12 col-sm-6 news-section">
                <div class="row contents_box">
                    <div class="header">
						<i class="secicon mdi mdi-script-text"></i>
                        <span>{{ trans('main.latest_articles') }}</span>
                    </div>
                    <div class="body">
                        <ul>
                            @foreach($article_post as $article)
                                <li>
                                    <a href="{{ url('/') }}/article/item/{{ $article->id }}/{!! \Illuminate\Support\Str::slug($article->title) ?? '' !!}">
                                        <img src="{{ url('/') }}/{{ $article->image }}" alt="{{ $article->title ?? '' }}"><span>{{ $article->title }}</span><label for="">{{ date('l d F Y',$article->created_at) }}</label>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="more-link">
						<i class="secicon mdi mdi-dots-horizontal"></i>
                        <a href="{{ url('/') }}/article/list">{{ trans('main.more') }}</a>
                    </div>
                </div>
                <div class="h-10"></div>
                <div class="row contents_box">
                    <div class="header header-news">
						<i class="secicon mdi mdi-clipboard-text"></i>
                        <span>{{ trans('main.latest_news') }}</span>
                    </div>
                    <div class="body">
                        <ul>
                            @foreach($blog_post as $post)
                                <li><a href="{{ url('/') }}/blog/post/{{ $post->id }}/{!! \Illuminate\Support\Str::slug($post->title) ?? '' !!}"><img src="{{ url('/') }}{{ $post->image }}" alt=""><span>{{ $post->title }}</span><label for="">{{ date('l d F Y',$post->created_at) }}</label></a></li>
                            @endforeach
                        </ul>
                    </div>
                    <div class="more-link">
						<i class="secicon mdi mdi-dots-horizontal"></i>
                        <a href="{{ url('/') }}/blog">{{ trans('main.more') }}</a>
                    </div>
                </div>
            </div>
            <div class="col-md-8 col-xs-12 col-sm-6">
                <div class="row-xs">
                    <div class="two-ads-container">
                        <div class="h-10 visible-xs"></div>
                        @if(isset($ads))
                            <div class="row">
                                @foreach($ads as $ad)
                                    @if($ad->position == 'main-article-side')
										<!-- {{ $ad->url }} -->
                                        <a href="{{ url('/') }}"><img src="{{ url('/') }}/{{ $ad->image }}" class="{{ $ad->size }}"></a>
                                    @endif
                                @endforeach
                                <div class="h-15"></div>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="row-xs contents_box">
                    <div class="top-user-container">
                        <div class="header">
							<i class="secicon mdi mdi-teach"></i>
                            <span class="best-users">{{ trans('main.top_vendors') }}</span>
                        </div>
                        <div class="user-tabs">
                            <ul class="nav nav-tabs nav-justified" role="tablist">
                                <li class="active"><a href="#tab1" role="tab" data-toggle="tab">{{ trans('main.courses_feedback') }}</a></li>
                                <li><a href="#tab2" role="tab" data-toggle="tab">{{ trans('main.courses_count') }}</a></li>
                                <li><a href="#tab3" role="tab" data-toggle="tab">{{ trans('main.sales') }}</a></li>
                            </ul>
                            <!-- TAB CONTENT -->
                            <div class="tab-content">
                                <div class="active tab-pane fade in" id="tab1">
                                    @if(isset($user_rate))
                                        @foreach($user_rate as $ur)
                                            <?php $meta = arrayToList($ur->usermetas,'option','value'); ?>
                                            <div class="col-md-3 tab-con">
                                        <a href="{{ url('/') }}/profile/{{ $ur->id }}">
                                            <img alt="{{ $ur->username ?? '' }}" src="{{ url('/') }}{{ !empty($meta['avatar']) ? $meta['avatar'] : '/assets/default/images/user.png' }}">
                                            <span>{{ !empty($ur->name) ? $ur->name : '' }}</span>
                                        </a>
                                    </div>
                                        @endforeach
                                    @endif
                                </div>
                                <div class="tab-pane fade" id="tab2">
                                    @if(isset($user_content)) 
                                        @foreach($user_content as $uc)
                                            <?php $meta = arrayToList($uc->usermetas,'option','value'); ?>
                                            <div class="col-md-3 tab-con">
                                                <a href="{{ url('/') }}/profile/{{ $uc->id }}">
                                                    <img  alt="{{ $uc->username ?? '' }}"  src="{{ url('/') }}{{ !empty($meta['avatar']) ? $meta['avatar'] : '/assets/default/images/user.png' }}">
                                                    <span>{{ !empty($ur->name) ? $ur->name : '' }}</span>
                                                </a>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                                <div class="tab-pane fade" id="tab3">
                                    @if(isset($user_popular))
                                        @foreach($user_popular as $up)
                                            <?php $meta = arrayToList($up->usermetas,'option','value'); ?>
                                            <div class="col-md-3 tab-con">
                                                <a href="{{ url('/') }}/profile/{{ $up->id }}">
                                                    <img alt="{{ $up->username ?? '' }}" src="{{ url('/') }}{{ !empty($meta['avatar']) ? $meta['avatar'] : '/assets/default/images/user.png' }}">
                                                    <span>{{ !empty($ur->name) ? $ur->name : '' }}</span>
                                                </a>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="h-10"></div>
                <div class="row-xs contents_box">
                    <div class="top-user-container">
                        <div class="header">
							<i class="secicon mdi mdi-bullhorn"></i>
                            <span class="best-chanels">{{ trans('main.top_channels') }}</span>
                        </div>
                        <div class="user-tabs">
                            <ul class="nav nav-tabs nav-justified" role="tablist">
                                <li class="active"><a href="#tab4" role="tab" data-toggle="tab">{{ trans('main.newest') }}</a></li>
                                <li><a href="#tab5" role="tab" data-toggle="tab">{{ trans('main.most_viewed') }}</a></li>
                                <li><a href="#tab6" role="tab" data-toggle="tab">{{ trans('main.best_rated') }}</a></li>
                            </ul>
                            <!-- TAB CONTENT -->
                            <div class="tab-content">
                                <div class="active tab-pane fade in" id="tab4">
                                    @if(isset($channels))
                                        @foreach($channels['new'] as $ur)
                                            <div class="col-md-3 tab-con">
                                                <a href="{{ url('/') }}/chanel/{{ $ur->username }}">
                                                    <img alt="{{ $ur->title ?? '' }}" src="{{ url('/') }}{{ !empty($ur->avatar) ? $ur->avatar : '/assets/default/images/user.png' }}">
                                                    <span>{{ !empty($ur->title) ? $ur->title : '' }}</span>
                                                </a>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                                <div class="tab-pane fade" id="tab5">
                                    @if(isset($channels))
                                        @foreach($channels['view'] as $ur)
                                            <div class="col-md-3 tab-con">
                                                <a href="{{ url('/') }}/chanel/{{ $ur->username }}">
                                                    <img alt="{{ $ur->title ?? '' }}" src="{{ url('/') }}/{{ !empty($ur->avatar) ? $ur->avatar : '/assets/default/images/user.png' }}">
                                                    <span>{{ !empty($ur->title) ? $ur->title : '' }}</span>
                                                </a>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                                <div class="tab-pane fade" id="tab6">
                                    @if(isset($channels))
                                        @foreach($channels['popular'] as $ur)
                                            <div class="col-md-3 tab-con">
                                                <a href="{{ url('/') }}/chanel/{{ $ur->username }}">
                                                    <img alt="{{ $ur->title ?? '' }}" src="{{ url('/') }}{{ !empty($ur->avatar) ? $ur->avatar : '/assets/default/images/user.png' }}">
                                                    <span>{{ !empty($ur->title) ? $ur->title : '' }}</span>
                                                </a>
                                            </div>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<!-- learn-category-start -->
<div class="container-fluid">
    <div class="container news-container">
        <div class="row">
            <div class="learn-heading">
                <h2 style="color: #000">We have everything you need to learn anything</h2>
                <p>Choose your topic from our vast library to get started</p>
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 col-sm-6 col-xs-12 col-lg-3">
                <div class="learn-main-title">
                    <div class="learn-icon">
                        <i class="fa fa-rocket" aria-hidden="true"></i>
                    </div>
                    <div class="learn-text">
                        <p>Courses</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 col-xs-12 col-lg-3">
                <div class="learn-main-title">
                    <div class="learn-icon">
                        <i class="fa fa-briefcase" aria-hidden="true"></i>
                    </div>
                    <div class="learn-text">
                        <p>Job Prepration</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 col-xs-12 col-lg-3">
                <div class="learn-main-title">
                    <div class="learn-icon">
                        <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                    </div>
                    <div class="learn-text">
                        <p>Adminssoin</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6 col-xs-12 col-lg-3">
                <div class="learn-main-title leractive">
                    <div class="learn-icon">
                        <i class="fa fa-book" aria-hidden="true"></i>
                    </div>
                    <div class="learn-text">
                        <p>Class 1-12</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12 col-sm-6 col-md-4">
                <div class="learn-categories">
                    <div class="learn-img">
                        <img src="https://softfix.in/tesolshop/bin/admin/images/LIve Class.svg">
                    </div>
                    <div class="learn-text">
                        <h3>Attend live classes</h3>
                        <p>Daily live classes help you maintain your routine</p>
                    </div>
                </div>
            </div>
            <div class="col-xs-12 col-sm-6 col-md-4">
                <div class="learn-categories">
                    <div class="learn-img">
                        <img src="https://softfix.in/tesolshop/bin/admin/images/Exercise.svg">
                    </div>
                    <div class="learn-text">
                        <h3>Practice anytime</h3>
                        <p>Instant scores, explanations and leaderboards!</p>
                    </div>
                </div>
            </div>
            <div class="col-xs-12 col-sm-6 col-md-4">
                <div class="learn-categories">
                    <div class="learn-img">
                        <img src="https://softfix.in/tesolshop/bin/admin/images/Video lecture.svg">
                    </div>
                    <div class="learn-text">
                        <h3>Watch video lectures</h3>
                        <p>Learn at your own pace from our 20,000+ videos</p>
                    </div>
                </div>
            </div>
             <div class="col-xs-12 col-sm-6 col-md-4">
                <div class="learn-categories">
                    <div class="learn-img">
                        <img src="https://softfix.in/tesolshop/bin/admin/images/ask question.svg">
                    </div>
                    <div class="learn-text">
                        <h3>Ask your teacher</h3>
                        <p>Get your doubts solved within our platform</p>
                    </div>
                </div>
            </div>
            <div class="col-xs-12 col-sm-6 col-md-4">
                <div class="learn-categories">
                    <div class="learn-img">
                        <img src="https://softfix.in/tesolshop/bin/admin/images/Daily result and leaderboard.svg">
                    </div>
                    <div class="learn-text">
                        <h3>Daily results and leaderboards</h3>
                        <p>See where you stand among your friends</p>
                    </div>
                </div>
            </div>
            <div class="col-xs-12 col-sm-6 col-md-4">
                <div class="learn-categories">
                    <div class="learn-img">
                        <img src="https://softfix.in/tesolshop/bin/admin/images/Lecture sheet.svg">
                    </div>
                    <div class="learn-text">
                        <h3>Every note you will ever need</h3>
                        <p>Access our lecture sheets and interactive books</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- learn-category-end -->


<!-- testimonial-section-start -->
<section style="background: #343871;">
    <div class="container-fluid">
        <div class="container news-container">
            <div class="row">
                <div class="learn-heading">
                    <h2>Our students and their parents love us!</h2>
                </div>
            </div>
            <div class="row">
                <div class="body body-s-r">
                    <span class="nav-right"></span>
                    <div class="owl-carousel">
                        <div class="owl-car-s testimon-sru">
                            <div class="student-review">
                                <img src="https://softfix.in/tesolshop/bin/admin/profile%20pic/22654-6-man.png">
                            </div>
                            <div class="student-name">
                                <h2>Gore Dohre</h2>
                                <h3>(Kanpur University)</h3>
                            </div>
                            <p>
                                I had a great time doing this course and everyone involved in the ICI has made it a great experience. I look forward to doing more courses with you guys in the future and have been recommending you to everyone I know. Thank you for all the assistance and feedback, it has been delightful and very gratifying.
                            </p>
                        </div>
                        <div class="owl-car-s testimon-sru">
                            <div class="student-review">
                                <img src="https://softfix.in/tesolshop/bin/admin/profile%20pic/22654-6-man.png">
                            </div>
                            <div class="student-name">
                                <h2>Gore Dohre</h2>
                                <h3>(Kanpur University)</h3>
                            </div>
                            <p>
                                I had a great time doing this course and everyone involved in the ICI has made it a great experience. I look forward to doing more courses with you guys in the future and have been recommending you to everyone I know. Thank you for all the assistance and feedback, it has been delightful and very gratifying.
                            </p>
                        </div>
                        <div class="owl-car-s testimon-sru">
                            <div class="student-review">
                                <img src="https://softfix.in/tesolshop/bin/admin/profile%20pic/22654-6-man.png">
                            </div>
                            <div class="student-name">
                                <h2>Gore Dohre</h2>
                                <h3>(Kanpur University)</h3>
                            </div>
                            <p>
                                I had a great time doing this course and everyone involved in the ICI has made it a great experience. I look forward to doing more courses with you guys in the future and have been recommending you to everyone I know. Thank you for all the assistance and feedback, it has been delightful and very gratifying.
                            </p>
                        </div>
                        <div class="owl-car-s testimon-sru">
                            <div class="student-review">
                                <img src="https://softfix.in/tesolshop/bin/admin/profile%20pic/22654-6-man.png">
                            </div>
                            <div class="student-name">
                                <h2>Gore Dohre</h2>
                                <h3>(Kanpur University)</h3>
                            </div>
                            <p>
                                I had a great time doing this course and everyone involved in the ICI has made it a great experience. I look forward to doing more courses with you guys in the future and have been recommending you to everyone I know. Thank you for all the assistance and feedback, it has been delightful and very gratifying.
                            </p>
                        </div>
                        <div class="owl-car-s testimon-sru">
                            <div class="student-review">
                                <img src="https://softfix.in/tesolshop/bin/admin/profile%20pic/22654-6-man.png">
                            </div>
                            <div class="student-name">
                                <h2>Gore Dohre</h2>
                                <h3>(Kanpur University)</h3>
                            </div>
                            <p>
                                I had a great time doing this course and everyone involved in the ICI has made it a great experience. I look forward to doing more courses with you guys in the future and have been recommending you to everyone I know. Thank you for all the assistance and feedback, it has been delightful and very gratifying.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- testimonial-section-end -->


<!-- learn-category-start -->
<div class="container-fluid">
    <div class="container news-container">
        <div class="row">
            <div class="learn-heading-achie">
                <h2>Our Achievements</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-6">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="learn-categories achievements">
                            <div class="learn-img">
                                <img src="https://softfix.in/tesolshop/bin/admin/images/user.webp">
                            </div>
                            <div class="learn-text">
                                <h3>1.2M+</h3>
                                <p>App Users</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="learn-categories achievements">
                            <div class="learn-img">
                                <img src="https://softfix.in/tesolshop/bin/admin/images/teacher.webp">
                            </div>
                            <div class="learn-text">
                                <h3>200+</h3>
                                <p>Teachers</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="learn-categories achievements">
                            <div class="learn-img">
                                <img src="https://softfix.in/tesolshop/bin/admin/images/content.webp">
                            </div>
                            <div class="learn-text">
                                <h3>10K+</h3>
                                <p>Videos</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="learn-categories achievements">
                            <div class="learn-img">
                                <img src="https://softfix.in/tesolshop/bin/admin/images/student.webp">
                            </div>
                            <div class="learn-text">
                                <h3>4.5M+</h3>
                                <p>Students</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xs-12 col-sm-6 col-md-4 col-lg-6">
                <div class="sutdent-left-side">
                    <div class="learn-img">
                        <img src="https://softfix.in/tesolshop/bin/admin/images/achie-student.png">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- learn-category-end -->




<!-- ====show-courses-start====== -->
<section>
    <div class="container-fluid">
        <div class="container news-container">
            <div class="row">
                <div class="learn-heading-achie">
                    <h2>Our Courses</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="show-courses">
                        <div class="show-img">
                            <img src="https://softfix.in/tesolshop/bin/admin/Thumbnail/Kotlin%20Programming%20Language.png">
                        </div>
                        <div class="show-text">
                            <h3>Training of Teachers</h3>
                            <div class="progress">
                              <div class="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 60%;">
                                60%
                              </div>
                            </div>
                            <div>
                                 <h4><b><a href="#!">Continue</a></b></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="show-courses">
                        <div class="show-img">
                            <img src="https://softfix.in/tesolshop/bin/instructor@proacademy.eu/youtube_vimeo.png">
                        </div>
                        <div class="show-text">
                            <h3>Training of Teachers</h3>
                            <div class="progress">
                              <div class="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 60%;">
                                60%
                              </div>
                            </div>
                            <div>
                                 <h4><b><a href="#!">Continue</a></b></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="show-courses">
                        <div class="show-img">
                            <img src="https://softfix.in/tesolshop/bin/admin/Thumbnail/Kotlin%20Programming%20Language.png">
                        </div>
                        <div class="show-text">
                            <h3>Training of Teachers</h3>
                            <div class="progress">
                              <div class="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 60%;">
                                60%
                              </div>
                            </div>
                            <div>
                                 <h4><b><a href="#!">Continue</a></b></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="show-courses">
                        <div class="show-img">
                            <img src="https://softfix.in/tesolshop/bin/admin/Thumbnail/Project%20Management.png">
                        </div>
                        <div class="show-text">
                            <h3>Training of Teachers</h3>
                            <div class="progress">
                              <div class="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 60%;">
                                60%
                              </div>
                            </div>
                            <div>
                                 <h4><b><a href="#!">Continue</a></b></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="show-courses">
                        <div class="show-img">
                            <img src="https://softfix.in/tesolshop/bin/admin/Thumbnail/Kotlin%20Programming%20Language.png">
                        </div>
                        <div class="show-text">
                            <h3>Training of Teachers</h3>
                            <div class="progress">
                              <div class="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 60%;">
                                60%
                              </div>
                            </div>
                            <div>
                                 <h4><b><a href="#!">Continue</a></b></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="show-courses">
                        <div class="show-img">
                            <img src="https://softfix.in/tesolshop/bin/admin/Thumbnail/Staying%20Healthy%20While%20Traveling.png">
                        </div>
                        <div class="show-text">
                            <h3>Training of Teachers</h3>
                            <div class="progress">
                              <div class="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 60%;">
                                60%
                              </div>
                            </div>
                            <div>
                                 <h4><b><a href="#!">Continue</a></b></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="show-courses">
                        <div class="show-img">
                            <img src="https://softfix.in/tesolshop/bin/Lili%20Taylor/live_class.png">
                        </div>
                        <div class="show-text">
                            <h3>Training of Teachers</h3>
                            <div class="progress">
                              <div class="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 60%;">
                                60%
                              </div>
                            </div>
                            <div>
                                 <h4><b><a href="#!">Continue</a></b></h4>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="show-courses">
                        <div class="show-img">
                            <img src="https://softfix.in/tesolshop/bin/admin/Thumbnail/sql.png">
                        </div>
                        <div class="show-text">
                            <h3>Training of Teachers</h3>
                            <div class="progress">
                              <div class="progress-bar" role="progressbar" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100" style="width: 60%;">
                                60%
                              </div>
                            </div>
                            <div>
                                 <h4><b><a href="#!">Continue</a></b></h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ====show-courses-end====== -->

