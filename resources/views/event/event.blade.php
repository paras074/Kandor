<x-app-layout>
     <div class="nk-block-between g-3">
		<div class="nk-block-head-content">
			<h3 class="nk-block-title page-title">{{ __('Events') }}</h3>
		</div>
		<div class="nk-block-head-content">
			<div class="toggle-wrap nk-block-tools-toggle">
				<a href="javascript:" class="btn btn-icon btn-trigger toggle-expand me-n1" data-target="pageMenu"><em class="icon ni ni-menu-alt-r"></em></a>
				<div class="toggle-expand-content" data-content="pageMenu">
					<ul class="nk-block-tools justify-center g-3">
						<li><a href="{{route('addevent')}}" class="btn text-white bg-primary"><em class="icon ni ni-plus"></em><span>Add Event</span></a></li>
					</ul>
				</div>
			</div>
		</div>
	</div>
    <div class="py-12">
        <div class="max-w-12xl">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-1 bg-white border-b border-gray-200">
				<table class="min-w-full border-collapse block md:table">
        <thead class="block md:table-header-group">
            <tr class="border border-grey-500 md:border-none block md:table-row absolute -top-full md:top-auto -left-full md:left-auto  md:relative ">
                <th class="text-center bg-gray-600 p-2 text-white font-bold md:border md:border-grey-500 text-left block md:table-cell">Image</th> 
				<th class="text-center bg-gray-600 p-2 text-white font-bold md:border md:border-grey-500 text-left block md:table-cell">Event Name</th>
				<th class="text-center bg-gray-600 p-2 text-white font-bold md:border md:border-grey-500 text-left block md:table-cell">Category</th>
                <th class="text-center bg-gray-600 p-2 text-white font-bold md:border md:border-grey-500 text-left block md:table-cell">Location</th>
                <th class="text-center bg-gray-600 p-2 text-white font-bold md:border md:border-grey-500 text-left block md:table-cell">Start DateTime</th>
                <th class="text-center bg-gray-600 p-2 text-white font-bold md:border md:border-grey-500 text-left block md:table-cell">End DateTime</th>
                <th class="text-center bg-gray-600 p-2 text-white font-bold md:border md:border-grey-500 text-left block md:table-cell">Promotion Status</th>
				 <th class="text-center bg-gray-600 p-2 text-white font-bold md:border md:border-grey-500 text-left block md:table-cell">Actions</th>
            </tr>
        </thead>
        <tbody class="block md:table-row-group">
		
  @forelse($events as $event)
	<tr class="bg-gray-300 border border-grey-500 md:border-none block md:table-row">
                 <td class="text-center p-2 md:border md:border-grey-500 text-left block md:table-cell">
                   <img class="imgmrgn_auto" height="100px" width="100px" src="{{ url('/') }}/image/{{ $event->event_feature_img }}" /></td>
                <td class="text-center p-2 md:border md:border-grey-500 text-left block md:table-cell">{{ $event->event_name }}</td>
                <td class="text-center p-2 md:border md:border-grey-500 text-left block md:table-cell">{{ $event->event_category_id }}</td>
                <td class="text-center p-2 md:border md:border-grey-500 text-left block md:table-cell">{{ $event->event_location }}</td>
                <td class="text-center p-2 md:border md:border-grey-500 text-left block md:table-cell">{{ $event->event_start_date }} {{ $event->event_start_time }} </td>
                <td class="text-center p-2 md:border md:border-grey-500 text-left block md:table-cell">{{ $event->event_end_date }} {{ $event->event_end_time }} </td>
         <td class="text-center p-2 md:border md:border-grey-500 text-left block md:table-cell">{{ $event->status }}</td>
      <td class="text-center p-1 md:border md:border-grey-500 text-left block md:table-cell">
                    <span class="inline-block w-1/3 md:hidden font-bold">Actions</span>
                     <a href="<?php echo url("/eventedit/{$event->id}");  ?>" class="text-green font-bold rounded"><span class="nk-menu-icon"><em class="icon ni ni-edit"></em></span></a> <a href="<?php echo url("/eventdel/{$event->id}");  ?>" class="text-red font-bold rounded"><span class="nk-menu-icon"><em class="icon ni ni-trash"></em></span></a>
                </td>

                
            </tr>    		
@empty
	<tr class="bg-gray-300 border border-grey-500 md:border-none block md:table-row"><td colspan="7"><div class="noResult">No Result Found</div></td> </tr> 

	 @endforelse    
			</tbody>
			</table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
