@props(['status'])
<span class="chip chip-{{ is_object($status) ? $status->tone() : 'muted' }}">{{ is_object($status) ? $status->label() : (string) $status }}</span>
