@props(['shipment', 'compact' => false])

@php
    $journey = \App\Enums\ShipmentStatus::journey();
    $currentStep = $shipment->status->step();
    $isCancelled = $shipment->status === \App\Enums\ShipmentStatus::Cancelled;
    $tracks = $shipment->tracks->sortByDesc('occurred_at')->values();
@endphp

<div class="progress-steps" aria-label="Tahapan pengiriman">
    @foreach ($journey as $index => $step)
        <div class="progress-step {{ ! $isCancelled && $currentStep >= $index + 1 ? 'is-done' : '' }}">
            <span class="bar"></span>
            <span>{{ $step->label() }}</span>
        </div>
    @endforeach
</div>

@if ($tracks->isEmpty())
    <div class="notice">Belum ada riwayat perjalanan untuk resi ini.</div>
@else
    <ol class="timeline" data-timeline>
        @foreach ($tracks as $track)
            <li class="timeline-item {{ $loop->first ? 'is-latest is-current' : '' }}">
                <div class="timeline-title">
                    <span>{{ $track->status->label() }}</span>
                    <time datetime="{{ $track->occurred_at->toIso8601String() }}">{{ $track->occurred_at->translatedFormat('j M Y, H:i') }}</time>
                </div>
                <p class="timeline-desc">{{ $track->description }}</p>
                <p class="timeline-place">{{ $track->location }}</p>
            </li>
        @endforeach
    </ol>
@endif
