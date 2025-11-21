<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Upravljajte sajtom') }}
        </h2>
    </x-slot>
       <a href="{{ route('admin.page') }}"
      class="inline-block px-5 py-1.5 dark:text-[#0a0a0a] text-[#0a0a0a] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal"
      >
      <- nazad</a> 
      <form action="{{ route('admin.user.product.find') }}" method="POST">
        @csrf
        <label for="user">traži korisnika</label>
        <input type="text" name="user" id="user">
        <button type="submit">potvrdi</button>
      </form>
      <p>Korisnik: {{ $user_target->email }}</p>
      <p>aktivni oglasi:</p>
    <main class="grid-template">
      @foreach($products as $product)
      <div>
      <p>{{ $product->title }} - {{ $product->price }}</p>   
      <div> 
      <a href="{{ route('product.single', ['id' => $product->id]) }}" class="submission-btn">detaljno</a>
      <a href="{{ route('admin.user.product.delete', ['id' => $product->id]) }}" class="delete-btn">obriši oglas</a>
      </div>
     </div>
     @endforeach
     
    </main>
<div class="margin-b">
      {{ $products->links() }}
      </div>
</x-app-layout>