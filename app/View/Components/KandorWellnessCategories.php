<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Ad_category;
use App\Models\Business_profile;

class KandorWellnessCategories extends Component
{
    public $categories;

    public function __construct()
    {
        $all_categories_id_selected_by_partners = [];
        $all_active_profiles = Business_profile::select('business_profiles.*')
            ->join('users', 'users.id', '=', 'business_profiles.user_id')
            ->where('business_profiles.profile_status', 'completed')
            ->where('users.roles', '=', 'sprovider')
            ->where('users.acount_status', 'true')
            ->get();

        // Get all the categories id selected by partner when they create their profile, services, products
        if ($all_active_profiles) {
            foreach ($all_active_profiles as $profile) {
                if ($profile->service_categories) {
                    $service_categories = unserialize($profile->service_categories);
                    if ($service_categories) {
                        foreach ($service_categories as $category) {
                            // $all_categories_id_selected_by_partners[] = $category['service__cat'];
                            $category_ids = explode(',', $category['service__cat']);
                            $all_categories_id_selected_by_partners = array_merge($all_categories_id_selected_by_partners, $category_ids);
                        }
                    }
                }
            }
        }
        if (count($all_categories_id_selected_by_partners) > 0) {
            $all_categories_id_selected_by_partners = array_unique($all_categories_id_selected_by_partners);
            $all_categories_id_selected_by_partners = array_filter($all_categories_id_selected_by_partners);
        } else {
            $all_categories_id_selected_by_partners = [];
        }

        // dd($all_categories_id_selected_by_partners);

        $this->categories = [];
        if (count($all_categories_id_selected_by_partners) > 0) {
            $this->categories = Ad_category::select('ad_categories.*')->whereIn('id', $all_categories_id_selected_by_partners)->get();
        } else {
            $this->categories = Ad_category::select('ad_categories.*')
                ->orderBy('ad_categories.order_no', 'asc')
                ->join('user_categories', 'ad_categories.id', '=', 'user_categories.category_id')
                ->join('business_profiles', 'business_profiles.user_id', '=', 'user_categories.user_id')
                ->join('users', 'users.id', '=', 'user_categories.user_id')
                ->where('business_profiles.profile_status', 'completed')
                ->where('users.acount_status', '=', 'true')
                ->where('users.roles', '=', 'sprovider')
                ->groupBy('user_categories.category_id')
                ->get();
        }

    }

    public function render()
    {
        return view('components.kandor-wellness-categories', ['categories' => $this->categories]);
    }
}
