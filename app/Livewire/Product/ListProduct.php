<?php

namespace App\Livewire\Product;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Livewire\Attributes\Validate;
use Livewire\Component;
use Livewire\WithPagination;

class ListProduct extends Component
{
    use WithPagination;

    public $search;
    public $searchCategory = '%%';
    public $orderByField = 'name';
    public $orderByFormat = 'desc';
    #[Validate('required')]
    public $name;


    public $active = true;

    public function save(Product $product, $name)
    {
        $this->name = $name;

        $this->validate();

        Log::info($name);
        $product->update(['name' => $name]);
        $this->reset();
        $this->resetPage();
    }

    public function isActive()
    {
       $this->active = !$this->active;
    }

    public function updateSearch()
    {
        $this->resetPage();
    }

    public function updateSort($field)
    {
        $this->orderByField = $field;
        $this->orderByFormat = $this->orderByFormat === 'asc' ? 'desc' : 'asc';
    }

    public function render()
    {
        $products = Product::query()
        ->where('name','like','%'.$this->search.'%')
        ->where('category_id','like',$this->searchCategory)
        ->orderBy($this->orderByField,$this->orderByFormat)
        ->paginate(10);
        $categories = Category::all();
        return view('livewire.product.list-product', compact('products','categories'));
    }
}
