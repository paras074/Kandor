<?php

namespace App\View\Components;

use Illuminate\View\Component;
use App\Models\Ad_category;
use App\Models\Business_profile;

class KandorWellnessPrice extends Component
{
    

    public function __construct()
    {
	}
	public function render()
	{
		return view('components.kandor-wellness-price');
	}
}
