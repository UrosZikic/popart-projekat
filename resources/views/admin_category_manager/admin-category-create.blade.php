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
    
    <main>
      <form action="{{ route('admin.category.create.category') }}" method="POST">
        @csrf
        <div>
          <label for="category">kategorija</label>
          <input type="text" name="category">
        </div>
        <div>
          <label for="parent_id">dete kategorije</label>
          <select name="parent_id" id="parent_id">
            <option value="null">nije dete</option>
            @foreach($categories as $category)
              <option value="{{ $category->id }}">{{ $category->category }}</option>
            @endforeach
          </select>
          <br>
          <button type="submit">kreiraj kategoriju</button>
        </div>
      </form>
    </main>
</x-app-layout>