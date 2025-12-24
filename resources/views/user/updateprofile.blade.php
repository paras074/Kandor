<x-app-layout>
    <div class="updateprofile_main">
        <div class="profile_update_sect">
            <div class="container">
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
                @if(session()->get('error'))
                <div class="alert alert-danger" role="alert">
                    <strong>Error: </strong>{{session()->get('error')}}
                </div>
                @endif



                <div class="py-4">
                    <div class="cstm_BG_boxs">
                        <div class="row justify-content-center">
                            <div class="col-md-12">
                                <div class="cstm_cards mb-2 p-0">
                                    <div class="card-header header_card border_bottom pb-4 mb-3">
                                        <h3 class="dasbord_titles">{{Auth::user()->name}}'s Profile</h3>
                                    </div>

                                    <div class="card_body_cstm">
                                        @if (session('status'))
                                        <div class="alert alert-success" role="alert">
                                            {{ session('status') }}
                                        </div>
                                        @endif
                                        @if($message = Session::get('success'))
                                        <div class="alert alert-success">
                                            <p>{{$message}}</p>
                                        </div>
                                        @endif

                                        <!-- form component -->

                                        <x-partner-register-or-edit />

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>




<link rel="stylesheet" type="text/css" href="https://cdn.rawgit.com/wenzhixin/multiple-select/e14b36de/multiple-select.css">
<script src="https://cdn.rawgit.com/wenzhixin/multiple-select/e14b36de/multiple-select.js"></script>

<script>
    $("#business_company_category").multipleSelect({
        placeholder: "Select Business Category",  
        filter:true,
    });                        

    $("#business_category").multipleSelect({
        placeholder: "Select Category",  
        filter:true,
    });

    $("#business_service").multipleSelect({
        placeholder: "Select Service",
        filter: true,
    });

    $(function(){
        $('select#business_category').change(function(){ 
            var categorySelect = $(this).val();
            var user_id = $('#partner_id').val();
            if(categorySelect.length > 0){
                $("#business_service").multipleSelect({
                    placeholder: "Select Service",   
                    filter:true,
                });
                $("#business_service").multipleSelect('enable');
            }else{
                $("#business_service").multipleSelect('uncheckAll');
                $("#business_service").multipleSelect('disable');
            }
            var form_data = new FormData();
            form_data.append("category",categorySelect );
            form_data.append("user_id",user_id );
            form_data.append("_token", '{{ csrf_token() }}');
            $.ajax({        
                url:"{{ url('get_categories') }}",
                type: "POST",
                data: form_data,    
                contentType: false,
                cache: false,
                processData: false,   
                success:function(data)
                {   
                    $('#business_service').html(data)
                    $("#business_service").multipleSelect('refresh');
                }
            });
            
        });
    })
</script>