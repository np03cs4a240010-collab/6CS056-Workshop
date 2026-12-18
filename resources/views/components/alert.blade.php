@props(['type' => 'success'])

@if(session($type))
    <div class="rounded-md border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-700">
        {{ session($type) }}
    </div>
@endif
