@props(['success'])



@if ($success->any())

    <div {{ $attributes }}>

        <div class="font-medium text-green-600">

            {{ __('Whoops! Something went wrong.') }}

        </div>



        <ul class="mt-3 list-disc list-inside text-sm text-green-600">

            @foreach ($success->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif


