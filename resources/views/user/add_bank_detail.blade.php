<x-app-layout>
    <div class="cstm-service_book">
        <div class="innerboking_serv cstm_boxshadow border-gray-200">
            <div class="card-bordered custm_radius_spr p-3 mb-4">
                <div class="card_header mb-0 pb-0">  
                    <div class="row align-items-center">
                        <div class="col-lg-12 col-md-12 col-sm-12 top_div">
                            <div class="business_Div">
                                <h3 class="dasbord_titles">Add your bank details</h3>
                            </div>
                        </div>
                    </div>

                    <div class="row justify-content-center">
                        <div class="col-lg-12 py-4">
                            <div class="border-gray-200">
                                <form class="" action="{{route('save_bank_detail')}}" method ="POST">
                                    @csrf
                                    <input type="hidden" name="user_id" value="{{Auth::user()->id}}">
                                    <div class="row">
                                        <div class="col-lg-12 mb-3">
                                            <div class="form-group">    
                                                <label class="form-label">Account Name</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="acc_name" class="form-control form_control_addsp" id="acc_name" required value="<?php echo isset($get_detail['acc_name']) ? $get_detail['acc_name'] : ''; ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 mb-3">
                                            <div class="form-group">    
                                                <label class="form-label">Bank Name</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="bank_name" class="form-control form_control_addsp" id="bank_name" required value="<?php echo isset($get_detail['bank_name']) ? $get_detail['bank_name'] : ''; ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 mb-3">
                                            <div class="form-group">    
                                                <label class="form-label">Account Sort Code</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="sort_code" class="form-control form_control_addsp" id="sort_code" required value="<?php echo isset($get_detail['sort_code']) ? $get_detail['sort_code'] : ''; ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 mb-3">
                                            <div class="form-group">    
                                                <label class="form-label">Account Number</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="acc_no" class="form-control form_control_addsp" id="acc_no" required value="<?php echo isset($get_detail['acc_no']) ? $get_detail['acc_no'] : ''; ?>">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-12 my-3">
                                            <div class="form-group d-flex">    
                                                <div class="form-control-wrap">
                                                    <input type="checkbox" id="outside_uk_checkbox" <?php echo isset($get_detail['iban']) && $get_detail['iban'] != null && $get_detail['iban'] != '' ? 'checked' : ''; ?> >
                                                </div>
                                                <label class="form-label ml-2" for="outside_uk_checkbox">Outside of the UK?</label>
                                            </div>
                                        </div>

                                        <div class="col-lg-12 my-3">
                                            <div class="form-group d-flex">    
                                                <div class="form-control-wrap">
                                                    <input type="checkbox" id="vat_checkbox" <?php echo isset($get_detail['vat']) && $get_detail['vat'] != null && $get_detail['vat'] != '' ? 'checked' : ''; ?> >
                                                </div>
                                                <label class="form-label ml-2" for="vat_checkbox">Are you VAT Registered?</label>
                                            </div>
                                        </div>

                                        <div class="col-lg-12 mb-3 outside_uk" style="display: <?php echo isset($get_detail['iban']) && $get_detail['iban'] != null && $get_detail['iban'] != '' ? 'block' : 'none'; ?>;">
                                            <div class="form-group">    
                                                <label class="form-label">IBAN</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="iban" class="form-control form_control_addsp" id="iban" value="<?php echo isset($get_detail['iban']) ? $get_detail['iban'] : ''; ?>">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-12 mb-3 outside_uk" style="display: <?php echo isset($get_detail['swift']) && $get_detail['swift'] != null && $get_detail['swift'] != '' ? 'block' : 'none'; ?>;">
                                            <div class="form-group">    
                                                <label class="form-label">Swift</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="swift" class="form-control form_control_addsp" id="swift" value="<?php echo isset($get_detail['swift']) ? $get_detail['swift'] : ''; ?>">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="col-lg-12 mb-3 vat" style="display: <?php echo isset($get_detail['vat']) && $get_detail['vat'] != null && $get_detail['vat'] != '' ? 'block' : 'none'; ?>;">
                                            <div class="form-group">    
                                                <label class="form-label">Enter VAT Registration Number</label>
                                                <div class="form-control-wrap">
                                                    <input type="text" name="vat" class="form-control form_control_addsp" id="vat" value="<?php echo isset($get_detail['vat']) ? $get_detail['vat'] : ''; ?>">
                                                </div>
                                            </div>
                                        </div>

                                    </div>


                                    <div class="row">
                                        <div class="col-lg-12 mb-3">
                                            <div class="form-group mt-2">
                                                <button type="submit" name="submit"  class="btn bstm_stripe_btns">Save</button>
                                            </div>
                                        </div>
                                    </div> 

                                </form>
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
        $('#outside_uk_checkbox').change(function() {
            $('.outside_uk').toggle(this.checked);
            if (!this.checked) {
                $('.outside_uk input[type="text"]').val('');
            }
        });

        $('#vat_checkbox').change(function() {
            $('.vat').toggle(this.checked);
            if (!this.checked) {
                $('.vat input[type="text"]').val('');
            }
        });
    });
</script>
