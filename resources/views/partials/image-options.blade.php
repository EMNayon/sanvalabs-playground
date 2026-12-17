{{-- Settings for this upload only; they set config('eloquent-image.*') for the request. --}}
<div class="field">
    <span class="legend">Format</span>
    <div class="options">
        @foreach (['webp' => 'WebP', 'jpg' => 'JPG', 'png' => 'PNG', 'original' => 'Keep original'] as $value => $label)
            <label class="option"><input type="radio" name="format" value="{{ $value }}" @checked(old('format', 'webp') === $value)><span>{{ $label }}</span></label>
        @endforeach
    </div>
</div>

<div class="field">
    <span class="legend">Quality <span class="hint">· WebP and JPG</span></span>
    <div class="options">
        @foreach ([60, 80, 90] as $value)
            <label class="option"><input type="radio" name="quality" value="{{ $value }}" @checked((int) old('quality', 80) === $value)><span>{{ $value }}{{ $value === 80 ? ' (default)' : '' }}</span></label>
        @endforeach
    </div>
</div>

<div class="field">
    <span class="legend">Largest side</span>
    <div class="options">
        @foreach ([800, 1600, 2400] as $value)
            <label class="option"><input type="radio" name="max_width" value="{{ $value }}" @checked((int) old('max_width', 1600) === $value)><span>{{ $value }}px{{ $value === 1600 ? ' (default)' : '' }}</span></label>
        @endforeach
    </div>
</div>
