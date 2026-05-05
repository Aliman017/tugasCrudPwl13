<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('List Book') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                
                <div class="flex justify-end m-4">
                    <x-primary-button tag="a" href="{{ route('book.create') }}">
                        Add Book
                    </x-primary-button>
                </div>

                <x-table>
                    <x-slot name="head">
                        <th>Title</th>
                        <th>Author</th>
                        <th>Year</th>
                        <th>Publisher</th>
                        <th>City</th>
                        <th>Cover</th>
                        <th>Bookshelf</th>
                        <th>Actions</th>
                    </x-slot>

                    <x-slot name="body">
                        @foreach ($books as $book)
                            <tr>
                                <td>{{ $book->title }}</td>
                                <td>{{ $book->author }}</td>
                                <td>{{ $book->year }}</td>
                                <td>{{ $book->publisher }}</td>
                                <td>{{ $book->city }}</td>

                                <!-- COVER -->
                                <td>
                                    @if($book->cover)
                                        <img src="{{ asset('storage/' . $book->cover) }}" width="100">
                                    @else
                                        <span>No Image</span>
                                    @endif
                                </td>

                                <!-- BOOKSHELF -->
                                <td>{{ $book->bookshelf->name }}</td>

                                <!-- ACTION -->
                                <td class="flex gap-2">
                                    
                                    <!-- EDIT -->
                                    <x-primary-button tag="a" href="{{ route('book.edit', $book->id) }}">
                                        Edit
                                    </x-primary-button>

                                    <!-- DELETE -->
                                    <form action="{{ route('book.destroy', $book->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <x-danger-button type="submit" onclick="return confirm('Yakin hapus data ini?')">
                                            Delete
                                        </x-danger-button>
                                    </form>

                                </td>
                            </tr>
                        @endforeach
                    </x-slot>
                </x-table>

            </div>
        </div>
    </div>
</x-app-layout>