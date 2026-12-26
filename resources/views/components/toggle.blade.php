@props(['disabled' => false, "checked" => false])

<input @disabled($disabled) type="checkbox" value="1" @checked($checked) {{ $attributes->merge(['class' => 'border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm']) }}>
