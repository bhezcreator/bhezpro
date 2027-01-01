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

<!-- SERVICES -->
<section class="services section-padding">
    <div class="container">

        <div class="section-heading reveal">
            <div>
                <span class="section-label">02 / NOS SERVICES</span>
                <h2>Des solutions pensées<br>pour <span>évoluer.</span></h2>
            </div>

            <a href="{{ url('/services') }}" wire:navigate class="text-link">
                Tous nos services
                <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
        </div>

        <div class="services-carousel">

            <button class="carousel-btn prev" type="button" aria-label="Service précédent"
                onclick="moveServices(this, -1)">
                <i class="fa-solid fa-arrow-left"></i>
            </button>

            <div class="services-grid">
                @forelse ($services as $index => $service)
                    <article wire:key="service-{{ $service->id }}"
                        class="service-card {{ $index === 1 ? 'featured' : '' }}">

                        <span class="service-number">
                            {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                        </span>

                        <div class="service-icon">
                            <i class="{{ $service->icon ?: 'fa-solid fa-code' }}"></i>
                        </div>

                        <h3>{{ $service->title }}</h3>

                        <p>{{ $service->excerpt }}</p>

                        <a href="{{ url('/services/' . $service->slug) }}" wire:navigate>
                            En savoir plus
                            <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        </a>
                    </article>
                @empty
                    <p>Aucun service disponible pour le moment.</p>
                @endforelse
            </div>

            <button class="carousel-btn next" type="button" aria-label="Service suivant"
                onclick="moveServices(this, 1)">
                <i class="fa-solid fa-arrow-right"></i>
            </button>
        </div>
    </div>
</section>
