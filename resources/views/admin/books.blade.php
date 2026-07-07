@extends('layouts.app')

@section('content')
@php
    $booksQuery = \App\Kitob::query();

    switch($category) {
        case 'Maktab darsliklari':
            $booksQuery->where('turi', 'darslik');
            break;
        case 'Badiy kitoblar':
            $booksQuery->where('turi', 'badiiy');
            break;
        case 'Elektron kitoblar':
            $booksQuery->where('turi', 'elektron');
            break;
        case 'Sotilishi bo\'lgan kitoblar':
            $booksQuery->where('sotuvda', true);
            break;
        case 'Arindagi kitoblar':
            $booksQuery->where('sotuvda', false);
            break;
    }

    $books = $booksQuery->latest()->paginate(10);
@endphp
<div class="container py-4">
    <div class="card bg-dark text-white border-0 shadow" style="border-radius: 18px; background-color: #111827 !important;">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h3 class="mb-1"><i class="fas fa-book text-primary mr-2"></i> {{ $category }}</h3>
                    <p class="text-muted mb-0">Bu bo'limda tanlangan turkumdagi kitoblar ko'rsatiladi.</p>
                </div>
                <a href="{{ route('admin.books.create') }}" class="btn btn-primary rounded-pill px-4">
                    <i class="fas fa-plus mr-2"></i> Yangi Kitob Qo'shish
                </a>
            </div>

            @if($books->isEmpty())
                <div class="alert border-0" style="background: #1e293b; color: #cbd5e1;">
                    <i class="fas fa-info-circle mr-2"></i> Hozircha bu bo'limda kitoblar mavjud emas.
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-dark table-hover mb-0">
                        <thead style="background-color: #1f2937;">
                            <tr class="text-muted">
                                <th>ID</th>
                                <th>Kitob nomi</th>
                                <th>Muallif</th>
                                <th>Tur</th>
                                <th>Nusxalar</th>
                                <th>Holat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($books as $book)
                                <tr>
                                    <td>#{{ $book->id }}</td>
                                    <td>{{ $book->nomi }}</td>
                                    <td>{{ $book->muallif }}</td>
                                    <td>{{ ucfirst($book->turi) }}</td>
                                    <td>{{ $book->bosh_nusxa }}/{{ $book->umumiy_nusxa }}</td>
                                    <td>
                                        <span class="badge {{ $book->sotuvda ? 'badge-danger' : 'badge-primary' }}">
                                            {{ $book->sotuvda ? 'Sotuvda' : 'Arinda' }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

            <div class="mt-4">
                {{ $books->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
