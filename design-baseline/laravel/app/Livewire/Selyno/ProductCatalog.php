<?php
namespace App\Livewire\Selyno;
use Livewire\Component;
class ProductCatalog extends Component
{
    public string $search = '';
    public string $category = 'all';
    public string $locale = 'en';
    public function mount(): void { $this->locale = session('selyno_locale', 'en') === 'id' ? 'id' : 'en'; }
    #[\Livewire\Attributes\On('selyno-language')]
    public function setLanguage(string $locale): void {
        if (!in_array($locale, ['en','id'], true)) return;
        $this->locale = $locale;
        session(['selyno_locale' => $locale]);
    }
    public function render() {
        $all = json_decode(file_get_contents(resource_path('data/selyno-products.json')), true, 512, JSON_THROW_ON_ERROR);
        $query = mb_strtolower(trim($this->search));
        $products = array_filter($all, fn ($p) => ($this->category === 'all' || $p['category'] === $this->category) && str_contains(mb_strtolower(implode(' ', $p)), $query));
        return view('livewire.selyno.product-catalog', ['products' => $products, 'total' => count($all)]);
    }
}
