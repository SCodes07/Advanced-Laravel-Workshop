
@props(['type' => 'success'])

@if(session($type))

    <div class="p-4 rounded-md border border-green-200 bg-green-50 text-green-800 mb-4">
        {{ session($type) }}
    </div>

@endif
