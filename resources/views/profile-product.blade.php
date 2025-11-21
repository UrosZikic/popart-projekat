<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Vaši Oglasi') }}
        </h2>
    </x-slot>
    <div class="margin-b">
  <a href="{{ route('product.form') }}" class="submission-btn">Postavi novi oglas</a>
      </div>    
    <section class="grid-template margin-b-full">
  @foreach($products as $product) 
    <div class="product-bubble">
      <a href="{{ route('product.single', ['id' => $product->id])  }}">
    <img src="{{ asset($product->image) }}" alt="{{ $product->description }}">
    <div>
        <p>{{ $product->title }}</p>
        <p>{{ $product->location }}</p>
        <p>{{ number_format($product->price, 0, ',', '.') }}</p>
    </div>
    </a>
    <div class="flex-template">
       <form action="{{ route('product.delete', $product->id) }}" method="POST">
        @csrf
        <button type="submit" class="delete-btn">Obriši</button>
        </form>
        <form action="{{ route('product.edit', $product->id) }}" method="POST">
        @csrf
        <button type="submit" class="submission-btn">Promeni</button>
        </form>
    </div>
    </div>
  @endforeach
  </section>

</x-app-layout>

