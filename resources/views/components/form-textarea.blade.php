@props(['name', 'label', 'value' => ''])
<div class="form-group"><label for="{{ $name }}" class="field-label">{{ $label }}</label><textarea class="field-input" id="{{ $name }}" name="{{ $name }}" {{ $attributes }}>{{ old($name, $value) }}</textarea>@error($name)<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror</div>
