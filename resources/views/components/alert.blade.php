@props(['type' => 'success'])

@if(session($type))
    <div class="mx-auto max-w-6xl px-4 pt-4">
        <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg">
            {{ session($type) }}
        </div>
    </div>
@endif