{{-- <div style="padding: 10px; background-color: {{ $color }}; border 1px solid blue;">
    {{ $message }}
</div> --}}

<div @class([
    'alert',
    'alert-success' => $type === 'success',
    'alert-danger' => $type === 'danger',
])>
    {{ $slot }}
</div>
