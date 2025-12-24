<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\User;
use App\Models\Ad_service;
use App\Models\Ad_category;
use App\Models\Main_categories;
use App\Models\Business_profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use App\Models\Country;
use App\Models\User_services;
use App\Models\User_categories;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Mail;

class PartnerRegisterOrEdit extends Component
{
    public $categories;
    public $main_categories;
    public $services;
    public $countries;
    public $current_route_name;
    public $form_location;
    public $partner_id;
    public $partner_info;

    public function __construct()
    {
		$this->categories = Ad_category::orderBy('order_no', 'asc')->get();
		$this->main_categories = Main_categories::orderBy('order_no', 'asc')->get();
        $this->services = Ad_service::orderBy('created_at', 'asc')->get();
		$this->countries = Country::get();
        $this->current_route_name = $this->getCurrentRouteName();
        $this->form_location = '';
        $this->partner_id = '';

        if($this->current_route_name === 'partner.register.partner_register_or_edit'){ // for blank register page
            $this->form_location = 'partner_register_only';
        }

        if($this->current_route_name === 'admin.addsp'){ // for blank register page in admin panel
            $this->form_location = 'partner_register_only_in_admin';
        }

        if($this->current_route_name === 'admin.partner_edit'){ // for partner edit page in the admin dashboard
            $this->form_location = 'partner_update_in_admin';
            $this->partner_id = request()->segment(3);
        }

        
        if($this->current_route_name === 'partner.updateprofile' || $this->current_route_name === 'partner.updateprofile__clone'){ // for partner update page in the partner dashboard
            $this->form_location = 'partner_update';
            $this->partner_id = Auth::user()->id;
        }

        if($this->partner_id != '' && $this->partner_id != null){
            $partner_id = $this->partner_id;
            $this->load_partner_data($partner_id);
        }
    }


    private function getCurrentRouteName()
    {
        return Route::currentRouteName();
    }


    private function load_partner_data($partner_id)
    {
        $this->partner_info = User::where('id', $partner_id)->first();
        if (!$this->partner_info) {
            $this->partner_info = [];
        }
    }


    public function render()
    {
        return view('components.partner-register-or-edit-form', [
            'categories' => $this->categories,
            'main_categories' => $this->main_categories,
            'services' => $this->services,
            'countries' => $this->countries,
            'current_route_name' => $this->current_route_name,
            'form_location' => $this->form_location,
            'partner_info' => $this->partner_info
        ]);
    }
}
