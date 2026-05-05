<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($book) ? 'Edit Book' : 'Add Book' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 dark:bg-gray-900">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="w-full max-w-2xl bg-white dark:bg-gray-800 shadow-md rounded-lg p-6">

            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ isset($book) ? 'Edit Book' : 'Add Book' }}
            </h2>

            <form method="post" 
                  action="{{ isset($book) ? route('book.update', $book->id) : route('book.store') }}" 
                  enctype="multipart/form-data" 
                  class="mt-6 space-y-6">

                @csrf
                @if(isset($book))
                    @method('PUT')
                @endif

                <div>
                    <x-input-label for="title" value="Judul"/>
                    <x-text-input id="title" type="text" name="title" class="mt-1 block w-full"
                        value="{{ old('title', $book->title ?? '') }}" required/>
                </div>

                <div>
                    <x-input-label for="author" value="Penulis"/>
                    <x-text-input id="author" type="text" name="author" class="mt-1 block w-full"
                        value="{{ old('author', $book->author ?? '') }}" required/>
                </div>

                <div>
                    <x-input-label for="year" value="Tahun Terbit"/>
                    <x-text-input id="year" type="number" name="year" class="mt-1 block w-full"
                        value="{{ old('year', $book->year ?? '') }}" required/>
                </div>

                <div>
                    <x-input-label for="publisher" value="Penerbit"/>
                    <x-text-input id="publisher" type="text" name="publisher" class="mt-1 block w-full"
                        value="{{ old('publisher', $book->publisher ?? '') }}" required/>
                </div>

                <div>
                    <x-input-label for="city" value="Kota Terbit"/>
                    <x-text-input id="city" type="text" name="city" class="mt-1 block w-full"
                        value="{{ old('city', $book->city ?? '') }}" required/>
                </div>

                <div>
                    <x-input-label for="bookshelf" value="Kategori Rak Buku"/>
                    <x-select-input name="bookshelf_id" class="mt-1 block w-full" required>
                        <option value="">Pilih Rak</option>
                        @foreach($bookshelves as $key => $value)
                            <option value="{{ $key }}"
                                {{ old('bookshelf_id', $book->bookshelf_id ?? '') == $key ? 'selected' : '' }}>
                                {{ $value }}
                            </option>
                        @endforeach
                    </x-select-input>
                </div>

                <div>
                    <x-input-label for="cover" value="Cover"/>
                    <input type="file" name="cover" class="mt-1 block w-full">

                    {{-- tampilkan cover lama kalau edit --}}
                    @if(isset($book) && $book->cover)
                        <img src="{{ asset('storage/' . $book->cover) }}" width="100" class="mt-2">
                    @endif
                </div>

                <div class="flex gap-2">
                    <x-secondary-button tag="a" href="{{ route('book.index')}}">Cancel</x-secondary-button>
                    <x-primary-button>
                        {{ isset($book) ? 'Update' : 'Save' }}
                    </x-primary-button>
                </div>

            </form>
        </div>
    </div>
</body>
</html>