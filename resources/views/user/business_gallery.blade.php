<x-app-layout>
	<div class="cstm-image-addpanel service_booking_Sct">
					<div class="addpabel-image">
						<x-slot name="header">
							<h2 class="font-semibold text-xl text-gray-800 leading-tight">
							  Gallery
							</h2>
						</x-slot>
							<div class="custm_boxshadow border-gray-200 cstm-img_Add">
							<div class="card-bordered custm_radius_spr p-3 mb-4 img_validation">
								<a href="<?php echo url("/add_gallery/"); ?>" class="btn addimage_btn"><span>Add More image</span><em class="icon ni ni-arrow-right"></em></a>
								<p class="err_msg">
								<em class="icon ni ni-upload"></em>
								<span>Maximum upload file size is 5MB</span>
								</p>
							</div>
		<div class="card-bordered custm_radius_spr">	
								<div class="cstmtable_img mx-auto">
									<div class="cstm_boxcstm">
										<div class="table-responsive">
											<table class="businestable_cstm min-w-full border-collapse block md:table" id="datatable">
												<thead class="block md:table-header-group">
													<tr class="tb-tnx-item">
														<th colspan="4" class="bg-blue-600 tb-tnx-info p-2 border border-grey-500 text-white font-bold">Image</th>
													</tr>
												</thead>
												<tbody class="block md:table-row-group">
													@if(count($gallery) == 0)
														<tr class="tb-tnx-item">
															<td colspan="4" class="tb-tnx-id">
																No Record Found!
															</td>
														</tr>
													@else
														<!-- @foreach($gallery as $g)
															<tr class="border-grey-500 tb-tnx-item">
																<td class="p-1 tb-tnx-info" colspan="4">
																	<b><img style="width:80px; height: 80px; object-fit: contain; background: #fafafa; padding: 5px;" src="{{ url('/') }}/image/user_profile/{{ $g->img_name }}" /></b>
																</td> -->


																<!-- <td class="p-1 tb-tnx-action">
																	<a href="<?php // echo url("/delete_gallery?id=".$g->id); ?>" onclick="return confirm('Are you sure you want to delete gallery image?');" class="menu-icon-delete"><em class="icon ni ni-trash"></em></a>
																</td> -->

															<!-- </tr> -->
														<!-- @endforeach -->

														@foreach($gallery->chunk(4) as $chunk)
															<tr class="border-grey-500 tb-tnx-item">
																@foreach($chunk as $g)
																	<td class="p-1 tb-tnx-info w-25">
																		<img style="width:80px; height:80px; object-fit:contain; background:#fafafa; padding:5px;" src="{{ url('/') }}/image/user_profile/{{ $g->img_name }}" />
																	</td>
																@endforeach
																@for ($i = $chunk->count(); $i < 4; $i++)
																	<td></td> {{-- Fill empty cells if needed --}}
																@endfor
															</tr>
														@endforeach

													@endif
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
							</div>
						</div>
	</div>
</x-app-layout>
<script>
  $(document).ready(function() {
    $('#datatable').DataTable();
} );
 </script>