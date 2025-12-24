<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Event Edit') }}
        </h2>
		
		
    </x-slot>
     
    <div class="py-12">
        <div class="max-w-12xl mx-auto">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

			 <form enctype="multipart/form-data" method="POST" action="<?php echo url("/eventedit/{$event->id}");  ?>">
                        @csrf
                     
                        <div class="flex-col flex py-3">
                            <label class="pb-2 text-gray-700 font-semibold">Event Name</label>
                            <input type="text" class="p-2 rounded-lg bg-gray-100 outline-none focus:bg-gray-200" name="event_name" value="{{$event->event_name}}">
                        </div>
                        <div class="flex-col flex py-3">
                            <label class="pb-2 text-gray-700 font-semibold">Description</label>
                            <textarea type="text" class="p-2 rounded-lg bg-gray-100 outline-none focus:bg-gray-200" rows="5"  name="event_des">{{$event->event_des}}</textarea>
                        </div>
                        <div class="flex-col flex py-3">
                            <label class="pb-2 text-gray-700 font-semibold">Event Banner</label>
                            <input type="file" class="p-2 rounded-lg bg-gray-100 outline-none focus:bg-gray-200"  name="event_banner" value="">
							   <input type="hidden" name="event_banner_old" value="{{$event->event_banner}}"   />
                        </div>
						<div class="flex-col flex py-3">
                            <label class="pb-2 text-gray-700 font-semibold">Feature Image</label>
                            <input type="file" class="p-2 rounded-lg bg-gray-100 outline-none focus:bg-gray-200"  name="event_feature_img" value="">
							 <input type="hidden" name="event_feature_img_old" value="{{$event->event_feature_img}}"   />
                        </div>
						<div class="flex-col flex py-3">
                            <label class="pb-2 text-gray-700 font-semibold">Category</label>
							
							
                            <select class="bg-gray-100" name="event_category" >
							<option>---Select Category---</option>
							<option {{ 'Art' == $event->event_category_id ? 'selected' : '' }} value="Art">Art</option>
							<option {{ 'Business' == $event->event_category_id ? 'selected' : '' }} value="Business">Business</option>
							<option {{ 'Education' == $event->event_category_id ? 'selected' : '' }} value="Education">Education</option>
							<option {{ 'Festival' == $event->event_category_id ? 'selected' : '' }}   value="Festival">Festival</option>
							<option {{ 'Food' == $event->event_category_id ? 'selected' : '' }} value="Food">Food</option>
							<option {{ 'Nightlife' == $event->event_category_id ? 'selected' : '' }} value="Nightlife">Nightlife</option>
							<option {{ 'Sports' == $event->event_category_id ? 'selected' : '' }} value="Sports">Sports</option>
							<option {{ 'Technology' == $event->event_category_id ? 'selected' : '' }} value="Technology">Technology</option>
							<option {{ 'Travel' == $event->event_category_id ? 'selected' : '' }} value="Travel">Travel</option>
							</select>
                        </div>
						<div class="flex-col flex py-3">
                            <label class="pb-2 text-gray-700 font-semibold">Event Location</label>
                            <textarea type="text" class="p-2 rounded-lg bg-gray-100 outline-none focus:bg-gray-200" rows="3"  name="event_location">{{$event->event_location}}</textarea>
                        </div>
						<div class="flex-col flex py-3">
                            <label class="pb-2 text-gray-700 font-semibold">Start Date</label>
                            <input type="text" id="start_date_pic" class="p-2 rounded-lg bg-gray-100 outline-none focus:bg-gray-200"  name="event_start_date" value="{{$event->event_start_date}}">
                        </div>
						<div class="flex-col flex py-3">
                            <label class="pb-2 text-gray-700 font-semibold">End Date</label>
                            <input type="text" id="end_date_pic" class="p-2 rounded-lg bg-gray-100 outline-none focus:bg-gray-200"  name="event_end_date" value="{{$event->event_end_date}}">
                        </div>
						<div class="flex-col flex py-3">
                            <label class="pb-2 text-gray-700 font-semibold">Start Time</label>
                            <input type="text" id="start_time_pic" class="p-2 rounded-lg bg-gray-100 outline-none focus:bg-gray-200"  name="event_start_time" value="{{$event->event_start_time}}">
                        </div>
						<div class="flex-col flex py-3">
                            <label class="pb-2 text-gray-700 font-semibold">End Time</label>
                            <input type="text" id="end_time_pic" class="p-2 rounded-lg bg-gray-100 outline-none focus:bg-gray-200"  name="event_end_time" value="{{$event->event_end_time}}">
                        </div>
                        <button class="px-4 py-2 rounded text-white inline-block  bg-blue-500 hover:bg-blue-600 focus:bg-blue-700" type="submit">Update</button>
                        
                    </form>

				
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
