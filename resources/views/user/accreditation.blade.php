<x-app-layout>
    <style>
        button.btn.addimage_btn {
            background: #FF284B;
            padding: 10px 20px;
            font-size: 16px;
            font-weight: 400;
            border-radius: 3px;
            text-align: center;
            justify-content: center;
            min-height: 50px;
            text-transform: capitalize;
            letter-spacing: 0;
            color: #fff;
        }
    </style>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                <li>
                    {{$error}}
                </li>
                @endforeach
            </ul>
        </div>
    @endif
    @if(session()->get('message'))
        <div class="alert alert-success" role="alert">
            <strong>Success: </strong>{{session()->get('message')}}
        </div>
    @endif
	<div class="cstm-image-addpanel service_booking_Sct">
        <div class="addpabel-image">
            <x-slot name="header">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Accreditation
                </h2>
            </x-slot>
            <div class="custm_boxshadow border-gray-200 cstm-img_Add">

                <div class="card-bordered custm_radius_spr mb-4">

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="form-group p-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="{{$accreditation_text->show_accreditation}}" id="show_accreditation" name="show_accreditation" onchange="change_status({{Auth::user()->id}} ,'{{ $accreditation_text->show_accreditation == 1 ? 'make_disable' : 'make_enable' }}')" @if($accreditation_text->show_accreditation == 1) checked @endif >
                                    <label class="form-check-label" for="show_accreditation">
                                        Show/Enable Accreditation
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-bordered custm_radius_spr p-3 mb-4 img_validation">
                    <a href="<?php echo url("/add_accreditation/"); ?>" class="btn addimage_btn"><span>Add More Accreditation</span><em class="icon ni ni-arrow-right"></em></a>
                </div>

                <div class="card-bordered custm_radius_spr">	
                    <div class="cstmtable_img mx-auto">
                        <div class="cstm_boxcstm">
                            <div class="table-responsive">
                                <table class="businestable_cstm min-w-full border-collapse block md:table" id="datatable">
                                    <thead class="block md:table-header-group">
                                        <tr class="tb-tnx-item">
                                            <th class="bg-blue-600 tb-tnx-info p-2 border border-grey-500 text-white font-bold">Image</th>
                                            <th class="bg-blue-600 tb-tnx-info p-2 border border-grey-500 text-white font-bold text-center">Text</th>
                                            <!-- <th class="bg-blue-600 tb-tnx-action p-2 text-white font-bold">Actions</th> -->
                                        </tr>
                                    </thead>
                                    <tbody class="block md:table-row-group">
                                    @if(count($accreditation) == 0)
                                        <tr class="tb-tnx-item">
                                            <td colspan="2" class="tb-tnx-id">
                                                No Record Found!
                                            </td>
                                        </tr>
                                    @else
                                        @foreach($accreditation as $g)
                                            <tr class="border-grey-500 tb-tnx-item">
                                                <td class="p-1 tb-tnx-info">
                                                    @if($g->img_name != '')
                                                        <b><img style="width:80px; height: 80px; object-fit: contain; background: #fafafa; padding: 5px;" src="{{ url('/') }}/image/accreditation/{{ $g->img_name }}" /></b>
                                                    @endif
                                                </td>
                                                <td class="p-1 tb-tnx-info text-center">
                                                    {{$g->accreditation_text}}
                                                </td>
                                                <!-- <td class="p-1 tb-tnx-action">
                                                    <a href="<?php // echo url("/delete_accreditation?id=".$g->id); ?>" onclick="return confirm('Are you sure you want to delete accreditation image?');" class="menu-icon-delete-new"><em class="icon ni ni-trash"></em></a>
                                                    <a href="<?php // echo url("/edit_accreditation/".$g->id); ?>" class="menu-icon-edit-new"><em class="icon ni ni-edit"></em></a>
                                                </td> -->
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
    });

    function change_status(partner_id, status){
        var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
        var show_accreditation;
        if(status == 'make_disable'){
            show_accreditation = 0;
        }else{
            show_accreditation = 1;
        }
        $.ajax({
			url: "{{ url('show_accreditation') }}",
			type: 'POST',
			data: {
                _token: CSRF_TOKEN, 
                show_accreditation: show_accreditation,
                partner_id: partner_id,
            },
            success: function (data) {
                location.reload();
            },
            error: function (error) {

            }
        });
    }
 </script>