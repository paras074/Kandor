@if(count($categories) > 0)
   <div class="container">
      <div class="kandor-banner-heading-search">
         <p class="recommened-subheading">All Wellness Categories</p>
         <h1>Explore more <br><em>with Kandor</em></h1>
      </div>
      <div class="row">
         @foreach($categories as $category)
            <div class="col-xl-4 col-lg-4 col-md-4 col-sm-6 custom-col">
               <div class="aon-ow-provider-wrap2" onclick="save_his_cat('category', <?php echo $category->id ?>)">
                  <a href="{{ url('/listing?business_category='.$category->id) }}">
                     <div class="aon-ow-provider2 shine-hover">
                        <div class="aon-ow-mid">
                           <div class="aon-ow-media media-bg-animate">
                              <div class="shine-box" style="background-color: {{$category->cat_color}};">
                                 @if($category->icon != '')
                                    <img src="{{ url('/') }}/image/category_icon/{{ $category->icon }}">
                                 @else
                                    <img class="rounded" src="{{ url('/') }}/image/default-image.jpg">
                                 @endif
                              </div>
                           </div>
                        </div>
                        <div class="aon-ow-info">
                           <h4 class="sf-title">
                              <span class="cat_name">{{ $category->category_name }}</span>
                           </h4>
                        </div>
                     </div>
                  </a>
               </div>
            </div>
         @endforeach
      </div>
   </div> 
@endif