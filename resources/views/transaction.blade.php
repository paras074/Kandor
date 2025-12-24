
<x-guest-layout> 
<x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('paypalpaymentuser') }}
        </h2>
    </x-slot>
      <main>
    <div class="row">
        <aside class="col-sm-6 offset-3">
            <article class="card">
                <div class="card-body p-5">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="nav-tab-card">
                              <a href="{{ route('processTransaction') }}" class="btn btn-success">Pay Through Paypal</a>
                        </div>
                    </div>
                </div>
            </article>
        </aside>
    </div>
</main>
</x-guest-layout>
	 
	
	

	