@props(['series'])

@php
    $values = $series->pluck('value');
    $peak = max(1, (int) $values->max());
    $step = 100000;
    $max = (int) (ceil($peak / $step) * $step);
    $max = max($max, $step);

    $width = 720;
    $height = 240;
    $padL = 46;
    $padR = 14;
    $padT = 14;
    $padB = 30;
    $innerW = $width - $padL - $padR;
    $innerH = $height - $padT - $padB;
    $count = max(1, $series->count());

    $points = $series->values()->map(function (array $row, int $index) use ($count, $padL, $innerW, $padT, $innerH, $max): array {
        $x = $padL + ($count === 1 ? $innerW / 2 : ($index / ($count - 1)) * $innerW);
        $y = $padT + (1 - ($row['value'] / $max)) * $innerH;

        return ['x' => round($x, 2), 'y' => round($y, 2), 'row' => $row];
    });

    $line = $points->map(fn (array $point): string => "{$point['x']},{$point['y']}")->implode(' ');
    $area = $points->isEmpty() ? '' : "{$padL},".($padT + $innerH).' '.$line.' '.($padL + $innerW).','.($padT + $innerH);
    $last = $points->last();

    $formatAxis = function (int $value): string {
        if ($value >= 1000000) {
            return rtrim(rtrim(number_format($value / 1000000, 1, ',', '.'), '0'), ',').' jt';
        }

        if ($value >= 1000) {
            return number_format($value / 1000, 0, ',', '.').' rb';
        }

        return (string) $value;
    };
@endphp

<div class="chart-wrap">
    <svg viewBox="0 0 {{ $width }} {{ $height }}" role="img" aria-label="Pendapatan 14 hari terakhir">
        @for ($i = 0; $i <= 3; $i++)
            @php
                $value = (int) ($max - ($max / 3) * $i);
                $y = $padT + ($innerH / 3) * $i;
            @endphp
            <line x1="{{ $padL }}" y1="{{ $y }}" x2="{{ $width - $padR }}" y2="{{ $y }}"
                  stroke="rgba(34,29,24,.08)" stroke-width="1" />
            <text x="{{ $padL - 8 }}" y="{{ $y + 3 }}" text-anchor="end"
                  font-family="IBM Plex Mono, monospace" font-size="9" fill="#857a6c">{{ $formatAxis($value) }}</text>
        @endfor

        @if ($points->isNotEmpty())
            <polygon points="{{ $area }}" fill="#a34a22" opacity="0.08" />
            <polyline points="{{ $line }}" fill="none" stroke="#a34a22" stroke-width="2"
                      stroke-linejoin="round" stroke-linecap="round" />

            @foreach ($points as $point)
                <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="2.5" fill="#fffcf6"
                        stroke="#a34a22" stroke-width="1.6">
                    <title>{{ $point['row']['label'] }} — Rp {{ number_format($point['row']['value'], 0, ',', '.') }}</title>
                </circle>
            @endforeach

            @if ($last)
                <line x1="{{ $last['x'] }}" y1="{{ $padT }}" x2="{{ $last['x'] }}" y2="{{ $padT + $innerH }}"
                      stroke="rgba(163,74,34,.28)" stroke-width="1" stroke-dasharray="3 3" />
                <circle cx="{{ $last['x'] }}" cy="{{ $last['y'] }}" r="4" fill="#a34a22" />
            @endif
        @endif

        @foreach ($points as $index => $point)
            @if ($index % 2 === 0 || $loop->last)
                <text x="{{ $point['x'] }}" y="{{ $height - 8 }}" text-anchor="middle"
                      font-family="IBM Plex Mono, monospace" font-size="9" fill="#857a6c">{{ $point['row']['label'] }}</text>
            @endif
        @endforeach
    </svg>
</div>
