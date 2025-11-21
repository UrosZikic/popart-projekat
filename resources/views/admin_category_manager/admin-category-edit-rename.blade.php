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
    
    <main class="grid-template">
     <form action="{{ route('admin.category.edit.rename.execute', ['category' => $category->id]) }}" method="POST" class="form-rename">
      @csrf
      <div>
        <label for="category_name">novo ime</label>
        <input type="text" name="category_name" id="category_name">
      </div>
      <button type="submit">preimenuj</button>
     </form>
    </main>
</x-app-layout>