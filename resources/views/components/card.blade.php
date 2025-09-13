{{-- slots(dynamic inner content) --}}
{{-- <div class="card" style="border:1px solid #ccc; padding:15px; border-radius:5px;">
    <h3>{{ $title }}</h3>
    <div>
        {{ $slot }}
    </div>
</div> --}}


{{-- named slots --}}

{{-- <div class="card" style="border:1px solid #ccc; padding:15px; border-radius:5px;">
    <div class="card-header">
        {{ $header }}
    </div>
    <div class="card-body">
        {{ $slot }}
    </div>
    <div class="card-footer">
        {{ $footer }}
    </div>
</div> --}}


{{-- dynamic attributes --}}

<button
    {{ $attributes->merge(['class' => 'btn btn-primary', 'style' => 'padding : 10px; background-color : pink; ']) }}>
    {{ $slot }}
</button>
