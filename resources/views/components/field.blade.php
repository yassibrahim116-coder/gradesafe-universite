@props(['name', 'label', 'type' => 'text', 'value' => null, 'options' => null, 'hint' => null, 'required' => false, 'empty' => null, 'rows' => 3, 'placeholder' => '', 'step' => null, 'min' => null, 'max' => null])
@php
  $val = old($name, $value);
  if ($val instanceof \DateTimeInterface) { $val = $val->format('Y-m-d'); }
  if ($type === 'time' && is_string($val)) { $val = substr($val, 0, 5); }
  $id = 'f-'.preg_replace('/[^a-z0-9]+/i', '-', $name);
  $opts = $options instanceof \Illuminate\Support\Collection ? $options->all() : $options;
  $cls = 'mt-1 w-full rounded-lg text-sm focus:border-primary focus:ring-primary '.($errors->has($name) ? 'border-red-400' : 'border-slate-300');
@endphp
<div class="{{ $attributes->get('class') }}">
  <label for="{{ $id }}" class="block text-xs font-semibold uppercase tracking-wide text-slate-500">{{ $label }}@if ($required)<span class="text-red-500"> *</span>@endif</label>
  @if (is_array($opts))
    <select id="{{ $id }}" name="{{ $name }}" class="{{ $cls }}" @required($required)>
      @if ($empty !== null)<option value="">{{ $empty }}</option>@endif
      @foreach ($opts as $k => $v)
        <option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $v }}</option>
      @endforeach
    </select>
  @elseif ($type === 'textarea')
    <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $rows }}" placeholder="{{ $placeholder }}" class="{{ $cls }}" @required($required)>{{ $val }}</textarea>
  @else
    <input id="{{ $id }}" type="{{ $type }}" name="{{ $name }}" value="{{ $type === 'password' ? '' : $val }}" placeholder="{{ $placeholder }}" class="{{ $cls }}"
      @if ($step) step="{{ $step }}" @endif @if ($min !== null) min="{{ $min }}" @endif @if ($max !== null) max="{{ $max }}" @endif @required($required)>
  @endif
  @error($name)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
  @if ($hint)<p class="mt-1 text-xs text-slate-400">{{ $hint }}</p>@endif
</div>
