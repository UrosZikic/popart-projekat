<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Upravljajte sajtom') }}
        </h2>
    </x-slot>
    
    <main class="grid-template">
      <a href="{{ route('admin.user.manager') }}"
      class="inline-block px-5 py-1.5 dark:text-[#0a0a0a] text-[#0a0a0a] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal"
      >
      Upravljaj korisnicima</a>  
      {{--  --}}
     <a href="{{ route('admin.product.manager') }}"
      class="submission-btn inline-block px-5 py-1.5 dark:text-[#0a0a0a] text-[#0a0a0a] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal"
      >
      Upravljaj proizvodima</a>  
      {{--  --}}
       <a href="{{ route('admin.category.manager') }}"
      class="inline-block px-5 py-1.5 dark:text-[#0a0a0a] text-[#0a0a0a] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal"
      >
      Upravljaj kategorijama</a>  
    </main>

</x-app-layout>