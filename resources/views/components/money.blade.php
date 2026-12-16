@props(['amount'])

<span {{ $attributes->merge(['class' => 'mono']) }}>Rp {{ \App\Support\Money::number((int) $amount) }}</span>
