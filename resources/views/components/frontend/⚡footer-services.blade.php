<?php

use App\Models\Service;
use Livewire\Component;

new class extends Component {
    public function with(): array
    {
        return [
            'services' => Service::query()->where('is_active', true)->orderBy('sort_order')->get(),
        ];
    }
};
?>

<div class="footer-column">
    <h3>Services</h3>

    <ul>
        @forelse ($services as $service)
            <li>
                <a href="{{ url('/services') }}" wire:navigate>
                    {{ $service->title }}
                </a>
            </li>
        @empty
            <li>
                <span>Aucun service disponible.</span>
            </li>
        @endforelse
    </ul>
</div>
