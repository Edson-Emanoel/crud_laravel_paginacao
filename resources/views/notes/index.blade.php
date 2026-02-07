@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Page Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="text-dark-emphasis m-0 mb-1">Notes</h2>
                    <p class="text-muted m-0">Manage all your notes in one place</p>
                </div>
                <a href="{{ route('notes.create') }}" class="btn btn-info">
                    Create New Note
                </a>
            </div>

            {{-- success message --}}
            @include('partials.success-message')

            <!-- Table displaying notes -->
            <table class="table table-striped table-hover table-bordered border border-info subtle">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Title</th>
                        <th scope="col">Content</th>
                        <th scope="col">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($notes as $note)
                        <tr>
                            <th scope="row">{{ $note->id }}</th>
                            <td>{{ $note->title }}</td>
                            <td>{{ Str::limit($note->content,30) }}</td>
                            <td class="d-flex">
                                <a href="{{ route('notes.show', $note->id) }}" class="btn btn-primary me-2">Show</a>
                                <a href="{{ route('notes.edit', $note->id) }}" class="btn btn-warning me-2">Edit</a>
                                <form action="{{ route('notes.destroy', $note->id) }}" method="POST" class="m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger"
                                        onclick="return confirm('Are you sure u want to delete this note ?')"
                                    >Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <td colspan="5" class="text-dark-emtrhasis">You've got any Notes <a href="{{route('notes.create')}}">adicione uma</a></td>
                    @endforelse
                </tbody>
            </table>
            {{-- Paginação --}}
            <div class="d-flex justify-content-end mt-4">
                {{ $notes->links() }}
            </div>
        </div>
    </div>
</div>
@endsection