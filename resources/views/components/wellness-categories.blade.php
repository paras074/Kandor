<style>
    div#loadMoreBtn {
        background-color: #5f8670;
        display: inline-block;
        padding: 10px 15px;
        color: #fff;
        border-radius: 5px;
        font-weight: 600;
        width: auto;
    }
    .aon-ow-provider-wrap2 {
        position: relative;
        border-radius: 40px;
        margin-top: 70px;
        margin-bottom: 30px;
        margin-left: 15px;
        margin-right: 15px;
    }

    .aon-ow-provider2 {
        background-color: #FFE9DF;
        border-radius: 40px;
        padding: 20px 20px 20px;
        text-align: center;
        margin-bottom: -50px;
        position: relative;
        top: -50px;
        left: 0px;
        box-shadow: 0 0 20px rgba(52, 69, 113, 0.16);
    }

    .aon-ow-provider2:before {
        content: "";
        background-color: #9146FA;
        position: absolute;
        top: 0px;
        left: 0px;
        width: 100%;
        height: 20%;
        opacity: 0;
        border-radius: 40px 40px 60px 60px;
        -webkit-transition: all 0.5s ease;
        -moz-transition: all 0.5s ease;
        -ms-transition: all 0.5s ease;
        -o-transition: all 0.5s ease;
        transition: all 0.5s ease;
    }

    .aon-ow-provider-wrap2 .aon-ow-top {
        position: relative;
        padding-left: 20px;
        height: 60px;
        padding-right: 20px;
    }

    .sf-title a {
        font-size: 18px;
        font-weight: bold !important;
        color: #323232;
        margin: 0px;
    }


    .aon-ow-media.media-bg-animate {
        margin-bottom: 10px;
        z-index: 1;
        position: relative;
    }

    a.shine-box {
        display: block;
        overflow: hidden;
        border-radius: 30px;
        width: 100%;
        height: 150px;
    }

    .aon-ow-provider2 .aon-ow-mid .aon-ow-media img {
        border-radius: 30px;
        box-shadow: 0px 15px 20px #cdc9d7;
        width: 100%;
        height: 150px;
        object-fit: cover;
    }

    #slider_category .aon-ow-provider2 .aon-ow-mid .aon-ow-media img {
        object-fit: contain;
    }

    .aon-ow-provider-wrap2:hover .aon-ow-provider2:before {
        height: 55%;
        opacity: 1;
    }

    .aon-ow-provider-wrap2:hover .aon-ow-info .sf-title,
    .aon-ow-provider-wrap2:hover .aon-ow-info .sf-title a,
    .aon-ow-provider-wrap2:hover .aon-ow-info span,
    .aon-ow-provider-wrap2:hover .aon-pro-favorite a i {
        color: #fff !important;
    }

    .media-bg-animate.mba-bdr-15:hover::before,
    .media-bg-animate.mba-bdr-15:hover::after {
        border-radius: 15px;
    }

    .media-bg-animate:hover:before {
        background-color: #FF284B;
        animation: 2s clockwise infinite;
    }

    .media-bg-animate:hover::before,
    .media-bg-animate:hover::after {
        display: block;
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        border-radius: 30px;
        z-index: -1;
    }

    .media-bg-animate:hover:after {
        background-color: #FAD200;
        animation: 3s counterclockwise infinite;
    }

    @keyframes counterclockwise {
        0% {
            top: -6px;
            left: 0;
        }

        12% {
            top: -3px;
            left: 3px;
        }

        25% {
            top: 0;
            left: 6px;
        }

        37% {
            top: 3px;
            left: 3px;
        }

        50% {
            top: 6px;
            left: 0;
        }

        62% {
            top: 3px;
            left: -3px;
        }

        75% {
            top: 0;
            left: -6px;
        }

        87% {
            top: -3px;
            left: -3px;
        }

        100% {
            top: -6px;
            left: 0;
        }
    }

    @keyframes clockwise {
        0% {
            top: -6px;
            left: 0;
        }

        12% {
            top: -3px;
            left: 3px;
        }

        25% {
            top: 0;
            left: 6px;
        }

        37% {
            top: 3px;
            left: 3px;
        }

        50% {
            top: 6px;
            left: 0;
        }

        62% {
            top: 3px;
            left: -3px;
        }

        75% {
            top: 0;
            left: -6px;
        }

        87% {
            top: -3px;
            left: -3px;
        }

        100% {
            top: -6px;
            left: 0;
        }
    }


    .bocoflex_new .aon-ow-provider-wrap3 {
        position: relative;
        border-radius: 40px;
        margin-top: 70px;
        margin-bottom: 30px;
        margin-left: 15px;
        margin-right: 15px;
    }

    .bocoflex_new .aon-ow-provider3 {
        background-color: #fff;
        border-radius: 40px;
        padding: 20px 20px 20px;
        text-align: center;
        margin-bottom: -50px;
        position: relative;
        top: -50px;
        left: 0px;
        box-shadow: 0 0 20px rgba(52, 69, 113, 0.16);
    }

    .bg-overaly {
        content: "";
        position: absolute;
        top: 0px;
        left: 0px;
        width: 100%;
        height: 55%;
        opacity: 1;
        border-radius: 40px 40px 60px 60px;
        -webkit-transition: all 0.5s ease;
        -moz-transition: all 0.5s ease;
        -ms-transition: all 0.5s ease;
        -o-transition: all 0.5s ease;
        transition: all 0.5s ease;
    }

    .bocoflex_new .aon-ow-provider-wrap3 .aon-ow-top3 {
        position: relative;
        padding-left: 20px;
        height: 60px;
        padding-right: 20px;
    }

    .bocoflex_new .sf-title3 a {
        font-size: 18px;
        font-weight: bold !important;
        color: #fff;
        margin: 0px;
    }

    .bocoflex_new .aon-ow-media3.media-bg-animate3 {
        margin-bottom: 10px;
        z-index: 1;
        position: relative;
    }

    .bocoflex_new a.shine-box {
        display: block;
        overflow: hidden;
        border-radius: 30px;
        width: 100%;
        height: 150px;
        background: #fff;
    }

    .bocoflex_new .aon-ow-provider3 .aon-ow-mid3 .aon-ow-media3 img {
        border-radius: 30px;
        box-shadow: 0px 15px 20px #cdc9d7;
        width: 100%;
        height: 150px;
        object-fit: cover;
        background: #fff;
    }

    .bocoflex_new .media-bg-animate3.mba-bdr-153:hover::before,
    .bocoflex_new .media-bg-animate3.mba-bdr-153:hover::after {
        border-radius: 15px;
    }

    .bocoflex_new .media-bg-animate3:hover:before {
        background-color: #5F8670;
        animation: 2s clockwise infinite;
    }

    .aon-ow-provider-wrap3:hover .aon-ow-info3 .sf-title3 a {
        color: #fff !important;
    }

    .bocoflex_new .media-bg-animate3:hover::before,
    .bocoflex_new .media-bg-animate3:hover::after {
        display: block;
        content: '';
        position: absolute;
        width: 100%;
        height: 100%;
        border-radius: 30px;
        z-index: -1;
    }

    .bocoflex_new .media-bg-animate3:hover:after {
        background-color: #ECBD46;
        animation: 3s counterclockwise infinite;
    }

    .aon-ow-bottom3 {
        position: relative;
        padding: 20px 0px 10px 0px;
    }
	@media only screen and (max-width: 991px) {
	.aon-ow-provider-wrap2 {
		margin-left: 0;
		margin-right: 0;
		margin-bottom: 5px;
	}
	}
</style>
@if(count($categories) > 0)
    <div class="container">
        <div class="slider_wrapper second_par cstm_pad_top">
            <div class="heading_area">
                <h2>
                    All Wellness Categories
                </h2>
            </div>   
            <div class="row justify-content-center sf-home-categories catlist">
                @foreach($categories as $category)
                    <div class="col-xl-3 col-lg-4 col-md-4 col-sm-6 cat_div">
                        <div class="aon-ow-provider-wrap2">
                            <div class="aon-ow-provider2 shine-hover">
                                <div class="aon-ow-top">
                                    <div class="aon-ow-info">
                                    <h4 class="sf-title">
                                        <a href="{{ url('/listing?business_category='.$category->id) }}">{{$category->category_name}}</a></h4>
                                    </div>
                                </div>
                                <div class="aon-ow-mid">
                                    <div class="aon-ow-media media-bg-animate">
                                    <a class="shine-box"  href="{{ url('/listing?business_category='.$category->id) }}">
                                    <img src="{{ url('/') }}/image/categories/{{ $category->image }}"></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> 
                @endforeach
            </div>
            <!-- <div class="row justify-content-center sf-home-categories catlist">
                <div role="button" id="loadMoreBtn">Load More Categories</div>
            </div> -->
        </div> 
    </div>
    <!-- load more button script start -->
    <script>
        // var hiddenDivs = $('.col-lg-3.cat_div').slice(12);
        // hiddenDivs.hide();
        // var currentIndex = 0;

        // if (hiddenDivs.length === 0) {
        //     $('#loadMoreBtn').hide();
        // }

        // $('#loadMoreBtn').click(function() {
        //     hiddenDivs.slice(currentIndex, currentIndex + 4).slideDown();
        //     currentIndex += 4;

        //     if (currentIndex >= hiddenDivs.length) {
        //         $(this).hide();
        //     }
        // });
    
    </script>
    <!-- load more button script end -->
@endif