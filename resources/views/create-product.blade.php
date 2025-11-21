<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Vaši Oglasi') }}
        </h2>
    </x-slot>
    <main>
  <a href="{{ route('product.form') }}" class="submission-btn">Postavi novi oglas</a>

  <main class="d-flex justify-content-center align-items-center min-vh-100">
@if($errors->any())
    @foreach($errors->all() as $error)
     {{ $error }}
     <br />
    @endforeach
@endif  

<form class="p-4 border rounded bg-light" style="width: 400px;" 
action="{{ $form_action }}" method="POST" enctype="multipart/form-data">
    @csrf
  <div class="form-group">
    <label for="title" class="form-label">Naslov:</label>
    <input type="text" class="form-control" id="title" name="title" value="{{ $product->title ?? '' }}">
  </div>
{{--  --}}
<div class="form-group">
    <label for="description">Opis:</label>
    {{-- <input type="text" class="form-control" id="description" name="description"> --}}
    <textarea name="description" id="description" >{{ $product->description ?? '' }}</textarea>
</div>

  <div class="form-group">
    <label for="price">Cena:</label>
    <input type="number" class="form-control" id="price" name="price" value="{{ $product->price ?? '' }}">
  </div>

  <div class="form-group">
    <label for="product_condition">Stanje:</label>
    <select name="product_condition" id="product_condition">
        <option value="{{ $product->product_condition ?? '' }}" hidden>
          {{ $product->product_condition ?? '' }}
        </option>
        <option value="novo">novo</option>
        <option value="polovno">polovno</option>
    </select>
</div>

<div class="form-group">
    <label for="image">Slika:</label>
    <input type="file" class="form-control" id="image" name="image">
  </div>

  <div class="form-group">
    <label for="contact_number">Kontakt broj:</label>
    <input type="text" class="form-control" id="contact_number" name="contact_number" value="{{ $product->contact_number ?? '' }}">
  </div>
  
  <div class="form-group">
    <label for="location">Lokacija:</label>
    <input list="" name="location" placeholder="Izaberi grad"
    oninput="this.setAttribute('list', this.value.length > 1 ? 'location' : '')"
   value="{{ $product->location ?? '' }}"
    >
   <datalist id="location" name="location">
 <option value="Beograd">
<option value="Novi Sad">
<option value="Niš">
<option value="Kragujevac">
<option value="Subotica">
<option value="Zrenjanin">
<option value="Pančevo">
<option value="Čačak">
<option value="Kraljevo">
<option value="Novi Pazar">
<option value="Smederevo">
<option value="Leskovac">
<option value="Užice">
<option value="Vranje">
<option value="Valjevo">
<option value="Šabac">
<option value="Sombor">
<option value="Požarevac">
<option value="Pirot">
<option value="Kikinda">
<option value="Zaječar">
<option value="Jagodina">
<option value="Vršac">
<option value="Prokuplje">
<option value="Loznica">
<option value="Sremska Mitrovica">
<option value="Krupanj">
<option value="Bor">
<option value="Ćuprija">
<option value="Knjaževac">
</datalist>
  </div>

  <div class="form-group">
    <label for="category">Kategorija:</label>
    <select name="category" class="form-control" id="category">
      <option value="{{ $product->category ?? '' }}" hidden>{{ $product->category ?? '' }}</option>
   @foreach($categories as $c)
    <option value="{{ $c->category }}">{{ $c->category }}</option>
    @endforeach
    </select>
 </div>
{{--  --}}
  <button type="submit" 
  class="submission-btn inline-block px-5 py-1.5 dark:text-[#0a0a0a] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A]
   dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
   Potvrdi
</button>
</form>
  </main>
</x-app-layout>



