<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Events Add') }}
        </h2>
		
		
    </x-slot>
     
    <div class="py-12">
        <div class="max-w-12xl mx-auto">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

			 <form enctype="multipart/form-data" method="POST" action="{{ route('event_add')}}">
                        @csrf
                        @method('PATCH')
                        <div class="flex-col flex py-3">
                            <label class="pb-2 text-gray-700 font-semibold">Event Name</label>
                            <input type="text" class="p-2 rounded-lg bg-gray-100 outline-none focus:bg-gray-200" name="event_name" value="">
                        </div>
                        <div class="flex-col flex py-3">
                            <label class="pb-2 text-gray-700 font-semibold">Description</label>
                            <textarea type="text" class="p-2 rounded-lg bg-gray-100 outline-none focus:bg-gray-200" rows="5"  name="event_des"></textarea>
                        </div>
                        <div class="flex-col flex py-3">
                            <label class="pb-2 text-gray-700 font-semibold">Event Banner</label>
                            <input type="file" class="p-2 rounded-lg bg-gray-100 outline-none focus:bg-gray-200"  name="event_banner" value="">
                        </div>
						<div class="flex-col flex py-3">
                            <label class="pb-2 text-gray-700 font-semibold">Feature Image</label>
                            <input type="file" class="p-2 rounded-lg bg-gray-100 outline-none focus:bg-gray-200"  name="event_feature_img" value="">
                        </div>
						<div class="flex-col flex py-3">
                            <label class="pb-2 text-gray-700 font-semibold">Category</label>
                            <select class="p-2 rounded-lg bg-gray-100 outline-none focus:bg-gray-200" name="event_category" >
							<option value="Art">Art</option>
							<option value="Business">Business</option>
							<option value="Education">Education</option>
							<option value="Festival">Festival</option>
							<option value="Food">Food</option>
							<option value="Nightlife">Nightlife</option>
							<option value="Sports">Sports</option>
							<option value="Technology">Technology</option>
							<option value="Travel">Travel</option>
							</select>
                        </div>
						<div class="flex-col flex py-3">
                            <label class="pb-2 text-gray-700 font-semibold">Event Location</label>
                            <textarea type="text" class="p-2 rounded-lg bg-gray-100 outline-none focus:bg-gray-200" rows="3"  name="event_location"></textarea>
                        </div>
						<div class="flex-col flex py-3">
                            <label class="pb-2 text-gray-700 font-semibold">Start Date</label>
                            <input type="text" id="start_date_pic" class="p-2 rounded-lg bg-gray-100 outline-none focus:bg-gray-200"  name="event_start_date" value="">
                        </div>
						<div class="flex-col flex py-3">
                            <label class="pb-2 text-gray-700 font-semibold">End Date</label>
                            <input type="text" id="end_date_pic" class="p-2 rounded-lg bg-gray-100 outline-none focus:bg-gray-200"  name="event_end_date" value="">
                        </div>
						<div class="flex-col flex py-3">
                            <label class="pb-2 text-gray-700 font-semibold">Start Time</label>
                            <input type="text" id="start_time_pic" class="p-2 rounded-lg bg-gray-100 outline-none focus:bg-gray-200"  name="event_start_time" value="">
                        </div>
						<div class="flex-col flex py-3">
                            <label class="pb-2 text-gray-700 font-semibold">End Time</label>
                            <input type="text" id="end_time_pic" class="p-2 rounded-lg bg-gray-100 outline-none focus:bg-gray-200"  name="event_end_time" value="">
                        </div>
                        <button class="px-4 py-2 rounded text-white inline-block shadow-lg bg-blue-500 hover:bg-blue-600 focus:bg-blue-700" type="submit">Save</button>
                        
                    </form>

				
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
