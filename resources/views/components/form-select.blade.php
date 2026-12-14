
@props([
    'name',
    'label',
    'options' => [],
    'value' => ''
])

<div class="mb-4">

    <label for="{{ $name }}"
           class="block text-sm font-medium text-gray-700 mb-2">
        {{ $label }}
    </label>

    <select
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->merge([
            'class' => 'block w-full border border-gray-300 rounded-md bg-white px-3 py-2 text-sm text-gray-800 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none'
        ]) }}
    >

        @foreach($options as $option)
            <option value="{{ $option }}"
                @selected(old($name, $value) === $option)>
                {{ $option }}
            </option>
        @endforeach

    </select>

    @error($name)
        <p class="mt-1 text-sm text-red-600">
            {{ $message }}
        </p>
    @enderror

</div>
