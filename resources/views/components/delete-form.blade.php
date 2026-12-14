@props(['action'])

<form
    action="{{ $action }}"
    method="POST"
    class="inline"
    onsubmit="return confirm('Are you sure you want to delete this record?')"
>
    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="bg-red-600 text-white px-3 py-1 rounded-lg text-sm hover:bg-red-700 transition"
    >
        Delete
    </button>
</form>
