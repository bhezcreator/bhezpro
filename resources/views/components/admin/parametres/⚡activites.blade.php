<?php

use App\Models\User;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Activitylog\Models\Activity;

new class extends Component {
    use WithPagination;

    // Champs qui ne doivent jamais être affichés.
    private const HIDDEN = ['password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes'];

    public const EVENTS = [
        'created' => 'Création',
        'updated' => 'Modification',
        'deleted' => 'Suppression',
    ];

    public string $search = '';
    public string $event = '';
    public string $causer = '';
    public string $from = '';
    public string $to = '';

    #[Locked]
    public ?int $viewingId = null;

    public function mount(): void
    {
        $this->authorizeView();
    }

    private function authorizeView(): void
    {
        abort_unless(auth()->user()?->can('voir_activites'), 403);
    }

    public function updated(string $property): void
    {
        if (in_array($property, ['search', 'event', 'causer', 'from', 'to'], true)) {
            $this->resetPage();
        }
    }

    public function resetFilters(): void
    {
        $this->reset('search', 'event', 'causer', 'from', 'to');
        $this->resetPage();
    }

    public function show(int $id): void
    {
        $this->authorizeView();
        $this->viewingId = $id;
    }

    public function closeView(): void
    {
        $this->viewingId = null;
    }

    #[Computed]
    public function activities()
    {
        $this->authorizeView();
        $search = trim($this->search);

        return Activity::query()
            ->with('causer')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('description', 'like', "%{$search}%")
                        ->orWhere('log_name', 'like', "%{$search}%")
                        ->orWhere('subject_type', 'like', "%{$search}%");
                });
            })
            ->when($this->event !== '', fn($q) => $q->where('event', $this->event))
            ->when($this->causer !== '', fn($q) => $q->where('causer_type', app(User::class)->getMorphClass())->where('causer_id', $this->causer))
            ->when($this->from !== '', fn($q) => $q->whereDate('created_at', '>=', $this->from))
            ->when($this->to !== '', fn($q) => $q->whereDate('created_at', '<=', $this->to))
            ->latest('id')
            ->paginate(15);
    }

    #[Computed]
    public function users()
    {
        return User::orderBy('name')->get(['id', 'name']);
    }

    #[Computed]
    public function viewing()
    {
        if (!$this->viewingId) {
            return null;
        }

        $this->authorizeView();

        return Activity::with('causer')->find($this->viewingId);
    }

    /**
     * Liste des champs avec leurs valeurs avant et après.
     */
    #[Computed]
    public function changes(): array
    {
        $properties = $this->viewing?->properties;
        $old = (array) ($properties['old'] ?? []);
        $new = (array) ($properties['attributes'] ?? []);
        $rows = [];

        foreach (array_unique(array_merge(array_keys($old), array_keys($new))) as $field) {
            if (in_array($field, self::HIDDEN, true)) {
                continue;
            }

            $rows[$field] = [$this->format($old[$field] ?? null), $this->format($new[$field] ?? null)];
        }

        return $rows;
    }

    private function format(mixed $value): string
    {
        return match (true) {
            $value === null || $value === '' => '—',
            is_bool($value) => $value ? 'Oui' : 'Non',
            is_array($value) => json_encode($value, JSON_UNESCAPED_UNICODE),
            default => (string) $value,
        };
    }
};
?>

<div class="space-y-6">

    <div>
        <h2 class="text-2xl font-bold text-[#071A35]">Journal des activités</h2>
        <p class="mt-1 text-sm text-gray-500">Qui a fait quoi, et quand.</p>
    </div>

    <div class="grid gap-3 border border-gray-200 bg-white p-4 sm:grid-cols-2 lg:grid-cols-6">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Rechercher..." aria-label="Rechercher"
            class="border border-gray-200 px-3 py-2 text-sm lg:col-span-2">

        <select wire:model.live="event" aria-label="Action" class="border border-gray-200 bg-white px-3 py-2 text-sm">
            <option value="">Toutes les actions</option>
            @foreach ($this::EVENTS as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>

        <select wire:model.live="causer" aria-label="Utilisateur"
            class="border border-gray-200 bg-white px-3 py-2 text-sm">
            <option value="">Tous les utilisateurs</option>
            @foreach ($this->users as $user)
                <option value="{{ $user->id }}">{{ $user->name }}</option>
            @endforeach
        </select>

        <input type="date" wire:model.live="from" aria-label="Du" class="border border-gray-200 px-3 py-2 text-sm">
        <input type="date" wire:model.live="to" aria-label="Au" class="border border-gray-200 px-3 py-2 text-sm">

        <button type="button" wire:click="resetFilters" class="cursor-pointer text-left text-sm text-blue-600">
            Réinitialiser les filtres
        </button>
    </div>

    <div class="overflow-hidden border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                    <tr>
                        <th class="px-5 py-4">Date</th>
                        <th class="px-5 py-4">Utilisateur</th>
                        <th class="px-5 py-4">Action</th>
                        <th class="px-5 py-4">Élément</th>
                        <th class="px-5 py-4 text-right">Détails</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($this->activities as $activity)
                        <tr wire:key="activity-{{ $activity->id }}" class="hover:bg-gray-50">
                            <td class="whitespace-nowrap px-5 py-4 text-gray-500">
                                {{ $activity->created_at->format('d/m/Y H:i') }}</td>
                            <td class="px-5 py-4">{{ $activity->causer?->name ?? 'Système' }}</td>
                            <td class="px-5 py-4">
                                <p class="font-medium text-[#071A35]">
                                    {{ $this::EVENTS[$activity->event] ?? $activity->description }}</p>
                                <p class="text-xs text-gray-400">{{ $activity->log_name }}</p>
                            </td>
                            <td class="px-5 py-4 text-gray-600">
                                {{ $activity->subject_type ? class_basename($activity->subject_type) . ' #' . $activity->subject_id : '—' }}
                            </td>
                            <td class="px-5 py-4 text-right">
                                <button type="button" wire:click="show({{ $activity->id }})" title="Voir"
                                    aria-label="Voir" class="cursor-pointer p-2 text-blue-600 hover:bg-blue-50"><i
                                        class="fa-solid fa-eye text-lg"></i></button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-gray-500">Aucune activité trouvée.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-gray-100 px-5 py-4">{{ $this->activities->links() }}</div>
    </div>

    @if ($this->viewing)
        <div class="fixed inset-0 z-[5000] flex items-center justify-center bg-black/50 p-4" wire:key="activity-modal"
            wire:keydown.escape.window="closeView">
            <div role="dialog" aria-modal="true"
                class="max-h-[90vh] w-full max-w-2xl space-y-4 overflow-y-auto bg-white p-6 shadow-2xl">
                <h3 class="text-lg font-bold text-[#071A35]">{{ $this->viewing->description }}</h3>
                <p class="text-sm text-gray-500">
                    {{ $this->viewing->causer?->name ?? 'Système' }} ·
                    {{ $this->viewing->created_at->format('d/m/Y H:i:s') }}
                </p>

                @if ($this->changes)
                    <table class="w-full table-fixed text-left text-sm">
                        <thead class="bg-gray-50 text-xs uppercase text-gray-500">
                            <tr>
                                <th class="p-2">Champ</th>
                                <th class="p-2">Avant</th>
                                <th class="p-2">Après</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($this->changes as $field => [$before, $after])
                                <tr wire:key="change-{{ $field }}">
                                    <td class="break-words p-2 font-medium">{{ $field }}</td>
                                    <td class="break-words p-2 text-red-600">{{ $before }}</td>
                                    <td class="break-words p-2 text-green-700">{{ $after }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-sm text-gray-500">Aucun détail enregistré.</p>
                @endif

                <div class="flex justify-end">
                    <button type="button" wire:click="closeView"
                        class="cursor-pointer border border-gray-200 px-5 py-2 text-sm">Fermer</button>
                </div>
            </div>
        </div>
    @endif

</div>
