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
      <a href="{{ route('admin.category.create') }}" class="submission-btn">napravi novu kategoriju</a>
      <a href="{{ route('admin.category.edit') }}" class="edit-btn">promeni postojeću kategoriju</a>
    </main>
</x-app-layout>