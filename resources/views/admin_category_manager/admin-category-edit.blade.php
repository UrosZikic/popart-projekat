<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Upravljajte sajtom') }}
        </h2>
    </x-slot>
       <a href="{{ route('admin.page') }}"
      class="inline-block px-5 py-1.5 dark:text-[#0a0a0a] text-[#0a0a0a] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal submission-btn"
      >
      <- nazad</a> 
    
    <main>
        <div>
        
            @foreach($categories as $category)
            <div class="category-edit-page">
          @if(session('error') && session('id') == $category->id)
         <p>{{session('error')}}</p>
        @endif
            @if(isset($success))
             <p>{{ $success }}</p>
          @endif
              <p value="{{ $category->id }}">{{ $category->category }}</p>
              <div class="margin-b">
          <a href="{{ route('admin.category.edit.rename', ['category' => $category]) }}" class="edit-btn">preimenuj</a>
          
          <a href="{{ route('admin.category.edit.delete', ['category' => $category]) }}" class="delete-btn">obriši kategoriju</a>
          </div>
            </div>
            @endforeach
          </select>
          <br>
    
        </div>
    </main>
</x-app-layout>