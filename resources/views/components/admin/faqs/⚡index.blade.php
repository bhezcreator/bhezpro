<?php

use App\Models\Faq;
use App\Models\FaqCategory;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

new #[Layout('components.layouts.app', ['header' => 'FAQs'])] class extends Component {
    use WithPagination;

    public string $tab = 'questions'; // questions | categories
    public string $search = '';
    public string $filterCategory = '';

    // null, 'question' ou 'category'
    #[Locked]
    public ?string $modal = null;

    #[Locked]
    public ?int $editingId = null;

    // Question
    public string $faq_category_id = '';
    public string $question = '';
    public string $answer = '';

    // Catégorie
    public string $name = '';
    public string $slug = '';

    // Communs
    public int $sort_order = 0;
    public bool $is_active = true;

    private function authorizePermission(string $permission): void
    {
        abort_unless(auth()->user()?->can($permission), 403);
    }

    public function mount(): void
    {
        $this->authorizePermission('voir_faqs');
    }

    public function setTab(string $tab): void
    {
        $this->tab = $tab === 'categories' ? 'categories' : 'questions';
        $this->reset('search', 'filterCategory');
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedFilterCategory(): void
    {
        $this->resetPage();
    }

    public function createQuestion(): void
    {
        $this->authorizePermission('creer_faqs');
        $this->resetForm();
        $this->faq_category_id = $this->filterCategory;
        $this->modal = 'question';
    }

    public function createCategory(): void
    {
        $this->authorizePermission('creer_faqs');
        $this->resetForm();
        $this->modal = 'category';
    }

    public function editQuestion(int $id): void
    {
        $this->authorizePermission('modifier_faqs');
        $faq = Faq::findOrFail($id);

        $this->resetForm();
        $this->editingId = $faq->id;
        $this->faq_category_id = (string) $faq->faq_category_id;
        $this->question = $faq->question;
        $this->answer = $faq->answer;
        $this->sort_order = (int) $faq->sort_order;
        $this->is_active = (bool) $faq->is_active;
        $this->modal = 'question';
    }

    public function editCategory(int $id): void
    {
        $this->authorizePermission('modifier_faqs');
        $category = FaqCategory::findOrFail($id);

        $this->resetForm();
        $this->editingId = $category->id;
        $this->name = $category->name;
        $this->slug = $category->slug;
        $this->sort_order = (int) $category->sort_order;
        $this->is_active = (bool) $category->is_active;
        $this->modal = 'category';
    }

    public function save(): void
    {
        abort_unless(in_array($this->modal, ['question', 'category'], true), 404);
        $this->authorizePermission($this->editingId ? 'modifier_faqs' : 'creer_faqs');

        $this->modal === 'question' ? $this->saveQuestion() : $this->saveCategory();

        $this->closeModal();
    }

    private function saveQuestion(): void
    {
        $data = $this->validate([
            'faq_category_id' => ['required', 'integer', 'exists:faq_categories,id'],
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:5000'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $this->editingId ? Faq::findOrFail($this->editingId)->update($data) : Faq::create($data);

        session()->flash('status', 'Question enregistrée avec succès.');
    }

    private function saveCategory(): void
    {
        $this->slug = Str::slug($this->slug ?: $this->name);

        $data = $this->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', Rule::unique('faq_categories', 'slug')->ignore($this->editingId)],
            'sort_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ]);

        $this->editingId ? FaqCategory::findOrFail($this->editingId)->update($data) : FaqCategory::create($data);

        session()->flash('status', 'Catégorie enregistrée avec succès.');
    }

    public function toggleQuestion(int $id): void
    {
        $this->authorizePermission('modifier_faqs');
        $faq = Faq::findOrFail($id);
        $faq->update(['is_active' => !$faq->is_active]);
    }

    public function toggleCategory(int $id): void
    {
        $this->authorizePermission('modifier_faqs');
        $category = FaqCategory::findOrFail($id);
        $category->update(['is_active' => !$category->is_active]);
    }

    public function deleteQuestion(int $id): void
    {
        $this->authorizePermission('supprimer_faqs');
        Faq::findOrFail($id)->delete();
        session()->flash('status', 'Question supprimée.');
        $this->resetPage();
    }

    public function deleteCategory(int $id): void
    {
        $this->authorizePermission('supprimer_faqs');
        $category = FaqCategory::findOrFail($id);

        // Évite de perdre des questions par suppression en cascade.
        if ($category->faqs()->exists()) {
            session()->flash('error', 'Impossible : cette catégorie contient encore des questions.');

            return;
        }

        $category->delete();
        session()->flash('status', 'Catégorie supprimée.');
        $this->resetPage();
    }

    public function closeModal(): void
    {
        $this->resetForm();
    }

    private function resetForm(): void
    {
        $this->reset('modal', 'editingId', 'faq_category_id', 'question', 'answer', 'name', 'slug', 'sort_order', 'is_active');
        $this->resetValidation();
    }

    #[Computed]
    public function categoryOptions()
    {
        return FaqCategory::orderBy('sort_order')
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    #[Computed]
    public function items()
    {
        $this->authorizePermission('voir_faqs');
        $search = trim($this->search);

        if ($this->tab === 'categories') {
            return FaqCategory::query()
                ->withCount('faqs')
                ->when($search !== '', fn($q) => $q->where('name', 'like', "%{$search}%"))
                ->orderBy('sort_order')
                ->orderBy('name')
                ->paginate(10);
        }

        return Faq::query()
            ->with('category')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('question', 'like', "%{$search}%")->orWhere('answer', 'like', "%{$search}%");
                });
            })
            ->when($this->filterCategory !== '', fn($q) => $q->where('faq_category_id', $this->filterCategory))
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(10);
    }
};
?>

<div class="space-y-6">

    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-[#071A35]">Foire aux questions</h2>
            <p class="mt-1 text-sm text-slate-500">Gérez les questions et leurs catégories.</p>
        </div>

        @can('creer_faqs')
            <button type="button" wire:click="{{ $tab === 'questions' ? 'createQuestion' : 'createCategory' }}"
                class="cursor-pointer bg-[#009FFF] px-4 py-3 text-sm font-semibold text-white hover:bg-[#0756B5]">
                <i class="fa-solid fa-plus"></i>
                {{ $tab === 'questions' ? 'Ajouter une question' : 'Ajouter une catégorie' }}
            </button>
        @endcan
    </div>

    {{-- ONGLETS --}}
    <div class="flex gap-6 border-b border-slate-200 text-sm font-semibold">
        @foreach (['questions' => 'Questions', 'categories' => 'Catégories'] as $key => $label)
            <button type="button" wire:key="tab-{{ $key }}" wire:click="setTab('{{ $key }}')"
                class="-mb-px border-b-2 cursor-pointer py-3 {{ $tab === $key ? 'border-[#009FFF] text-[#009FFF]' : 'border-transparent text-slate-500' }}">
                {{ $label }}
            </button>
        @endforeach
    </div>

    <div class="flex flex-col gap-3 border border-[#071A35]/5 bg-white p-4 shadow-sm sm:flex-row">
        <input type="search" wire:model.live.debounce.300ms="search" placeholder="Rechercher..."
            aria-label="Rechercher" class="w-full border border-slate-200 px-4 py-3 text-sm sm:max-w-sm">

        @if ($tab === 'questions')
            <select wire:model.live="filterCategory" aria-label="Filtrer par catégorie"
                class="border border-slate-200 px-4 py-3 text-sm">
                <option value="">Toutes les catégories</option>
                @foreach ($this->categoryOptions as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        @endif
    </div>

    @if (session('status'))
        <div role="status" class="border border-[#009FFF]/20 bg-[#009FFF]/5 px-4 py-3 text-sm text-[#0756B5]">
            {{ session('status') }}
        </div>
    @endif
    @if (session('error'))
        <div role="alert" class="border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="overflow-hidden border border-[#071A35]/5 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#F3F6FA] text-[#071A35]">
                    <tr>
                        <th class="px-6 py-4">Ordre</th>
                        <th class="px-6 py-4">{{ $tab === 'questions' ? 'Question' : 'Catégorie' }}</th>
                        <th class="px-6 py-4">{{ $tab === 'questions' ? 'Catégorie' : 'Questions' }}</th>
                        <th class="px-6 py-4">Statut</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($this->items as $item)
                        @php($type = $tab === 'questions' ? 'Question' : 'Category')
                        <tr wire:key="{{ $type }}-{{ $item->id }}">
                            <td class="px-6 py-4">{{ $item->sort_order }}</td>
                            <td class="px-6 py-4">
                                <p class="font-semibold text-[#071A35]">
                                    {{ $tab === 'questions' ? $item->question : $item->name }}</p>
                                <p class="text-xs text-slate-400">
                                    {{ $tab === 'questions' ? Str::limit($item->answer, 70) : $item->slug }}</p>
                            </td>
                            <td class="px-6 py-4 text-slate-500">
                                {{ $tab === 'questions' ? $item->category?->name ?? 'Sans catégorie' : $item->faqs_count }}
                            </td>
                            <td class="px-6 py-4">
                                @can('modifier_faqs')
                                    <button type="button" wire:click="toggle{{ $type }}({{ $item->id }})"
                                        class="rounded-full px-3 py-1 text-xs font-semibold {{ $item->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                        {{ $item->is_active ? 'Active' : 'Inactive' }}
                                    </button>
                                @else
                                    {{ $item->is_active ? 'Active' : 'Inactive' }}
                                @endcan
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right text-xs font-semibold">
                                @can('modifier_faqs')
                                    <button type="button" wire:click="edit{{ $type }}({{ $item->id }})"
                                        class="px-2 py-2 text-[#0756B5]"><i class="fa-solid fa-save"></i></button>
                                @endcan
                                @can('supprimer_faqs')
                                    <button type="button" wire:click="delete{{ $type }}({{ $item->id }})"
                                        wire:confirm="Voulez-vous vraiment supprimer cet élément ?"
                                        class="px-2 py-2 text-red-600"><i class="fa-solid fa-trash"></i></button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-slate-400">Aucun élément trouvé.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="border-t border-slate-100 px-6 py-4">{{ $this->items->links() }}</div>
    </div>

    @if ($modal)
        <div class="fixed inset-0 z-[5000] flex items-center justify-center p-4"
            wire:key="faq-modal-{{ $modal }}">
            <div class="absolute inset-0 bg-[#071A35]/60" wire:click="closeModal">
                <i class="fa-solid fa-times"></i>
            </div>
            <form wire:submit="save" role="dialog" aria-modal="true"
                class="relative max-h-[90vh] w-full max-w-xl space-y-4 overflow-y-auto bg-white p-6 shadow-2xl">

                <h3 class="text-lg font-bold">
                    {{ $editingId ? 'Modifier' : 'Ajouter' }}
                    {{ $modal === 'question' ? 'une question' : 'une catégorie' }}
                </h3>

                @if ($modal === 'question')
                    <div wire:key="f-category">
                        <label for="faq-category" class="mb-1 block text-sm font-semibold">Catégorie <span
                                class="text-red-500">*</span></label>
                        <select id="faq-category" wire:model="faq_category_id"
                            class="w-full border border-slate-200 px-4 py-2 text-sm">
                            <option value="">Choisir...</option>
                            @foreach ($this->categoryOptions as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                        @error('faq_category_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div wire:key="f-question">
                        <label for="faq-question" class="mb-1 block text-sm font-semibold">Question <span
                                class="text-red-500">*</span></label>
                        <input id="faq-question" type="text" wire:model="question"
                            class="w-full border border-slate-200 px-4 py-2 text-sm">
                        @error('question')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div wire:key="f-answer">
                        <label for="faq-answer" class="mb-1 block text-sm font-semibold">Réponse <span
                                class="text-red-500">*</span></label>
                        <textarea id="faq-answer" rows="5" wire:model="answer" class="w-full border border-slate-200 px-4 py-2 text-sm"></textarea>
                        @error('answer')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @else
                    <div wire:key="f-name">
                        <label for="faq-name" class="mb-1 block text-sm font-semibold">Nom <span
                                class="text-red-500">*</span></label>
                        <input id="faq-name" type="text" wire:model="name"
                            class="w-full border border-slate-200 px-4 py-2 text-sm">
                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <div wire:key="f-slug">
                        <label for="faq-slug" class="mb-1 block text-sm font-semibold">Slug (automatique si
                            vide)</label>
                        <input id="faq-slug" type="text" wire:model="slug"
                            class="w-full border border-slate-200 px-4 py-2 text-sm">
                        @error('slug')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

                <div>
                    <label for="faq-order" class="mb-1 block text-sm font-semibold">Ordre</label>
                    <input id="faq-order" type="number" min="0" wire:model="sort_order"
                        class="w-32 border border-slate-200 px-4 py-2 text-sm">
                    @error('sort_order')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-sm"><input type="checkbox" wire:model="is_active">
                    Active</label>

                <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
                    <button type="button" wire:click="closeModal"
                        class="border border-slate-200 cursor-pointer px-5 py-2 text-sm font-semibold">Annuler</button>
                    <button type="submit" wire:loading.attr="disabled" wire:target="save"
                        class="bg-[#009FFF] px-6 py-2 cursor-pointer text-sm font-semibold text-white disabled:opacity-50">Enregistrer</button>
                </div>
            </form>
        </div>
    @endif

</div>
