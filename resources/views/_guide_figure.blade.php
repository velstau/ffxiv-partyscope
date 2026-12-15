{{-- 使い方のページの画面の画像 1 枚。台紙に載せ、注釈（枠と番号）と凡例・キャプションを付ける。
     $f = ['key' => 画像名（public/images/guide/guide-<key>-{full,700}.{webp,jpg}）, 'w', 'h', 'alt', 'caption',
           'marks' => [[x, y, 幅, 高さ（画像の px）, 説明], ...]（任意）] --}}
@php
    $src = fn (string $size, string $ext) => asset("images/guide/guide-{$f['key']}-{$size}.{$ext}");
    $pct = fn (float $v, float $base) => round($v / $base * 100, 2) . '%';
    $marks = $f['marks'] ?? [];
@endphp
<figure class="gd-fig">
    <a class="gd-shot" href="{{ $src('full', 'jpg') }}" style="max-width: {{ $f['w'] }}px">
        <picture>
            <source type="image/webp" srcset="{{ $src('700', 'webp') }} {{ min(700, $f['w']) }}w, {{ $src('full', 'webp') }} {{ $f['w'] }}w" sizes="(min-width: 1120px) {{ $f['w'] }}px, 94vw">
            <img src="{{ $src('full', 'jpg') }}" width="{{ $f['w'] }}" height="{{ $f['h'] }}" alt="{{ $f['alt'] }}" loading="lazy" decoding="async">
        </picture>
        @foreach ($marks as $i => [$x, $y, $w, $h])
            <span class="gd-mark" style="left: {{ $pct($x, $f['w']) }}; top: {{ $pct($y, $f['h']) }}; width: {{ $pct($w, $f['w']) }}; height: {{ $pct($h, $f['h']) }}" aria-hidden="true"><span class="gd-num">{{ $i + 1 }}</span></span>
        @endforeach
    </a>
    <div style="max-width: {{ $f['w'] }}px; margin: 0 auto">
        @if ($marks)
            <ol class="gd-legend">
                @foreach ($marks as $i => $m)
                    <li><span class="gd-num" aria-hidden="true">{{ $i + 1 }}</span><span><span class="visually-hidden">{{ $i + 1 }}. </span>{{ $m[4] }}</span></li>
                @endforeach
            </ol>
        @endif
        <figcaption>{{ $f['caption'] }} <a class="gd-zoom" href="{{ $src('full', 'jpg') }}">画像を原寸で開く</a></figcaption>
    </div>
</figure>
