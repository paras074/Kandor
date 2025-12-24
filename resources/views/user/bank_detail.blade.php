<x-app-layout>

    <div class="cstm-service_book">
        @if(session()->get('message'))
        <div class="alert alert-success" role="alert">
            <strong>Success: </strong>{{session()->get('message')}}
        </div>
        @endif
        @if(session()->get('success'))
        <div class="alert alert-success" role="alert">
            <strong>Success: </strong>{{session()->get('success')}}
        </div>
        @endif
        @if(session()->get('error'))
            <div class="alert alert-danger" role="alert">
                <strong>{{session()->get('error')}}</strong>
            </div>
        @endif

        <div class="paymnt_stripe border-gray-200">
            <div class="row">
                <div class="col-lg-12 col-md-12">
                    <div class="div2_strip border card-bordered text-center p-4">    
                        <h2 class="stripe_head">Bank Details</h2>     
                        <p class="stripe_para">Please manage your bank details</p>
                        <?php if(isset($get_detail['acc_no'])) : ?>
                            <div class="flex-col py-3">
                                <span>
                                    <b>Account Number: </b> 
                                    <?php 
                                    if (isset($get_detail['acc_no'])) {
                                        echo '************' . substr($get_detail['acc_no'], -4); 
                                    }
                                    ?>
                                </span><br> 
                                <span>
                                    <b>Sort Code: </b> 
                                    <?php 
                                    if (isset($get_detail['sort_code'])) {
                                        echo '************' . substr($get_detail['sort_code'], -4); 
                                    }
                                    ?>
                                </span>
                            </div>
                            <div class="flex-col py-3">
                                <a href="{{route('add_bank_detail')}}" class="btn btn-cstm-blue">Edit Your Bank Details</a>
                            </div>
                        <?php else : ?>
                            <div class="flex-col py-3">
                                <a href="{{route('add_bank_detail')}}" class="btn btn-cstm-blue">Add Your Bank Details</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>    
        
    </div>
    
</x-app-layout>

