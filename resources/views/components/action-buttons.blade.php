@props([
    'editRoute' => null,
    'deleteRoute' => null,
    'editTitle' => 'Edit',
    'deleteTitle' => 'Delete',
    'deleteMessage' => 'Are you sure you want to delete this item?',
    'model' => null
])

<div class="d-flex gap-2 justify-content-end">
    @if($editRoute && $model)
        <a href="{{ route($editRoute, $model) }}" 
           class="btn btn-outline-primary btn-sm" 
           title="{{ $editTitle }}">
            <i class="fas fa-edit"></i>
            <span class="d-none d-sm-inline ms-1">Edit</span>
        </a>
    @endif
    
    @if($deleteRoute && $model)
        <form action="{{ route($deleteRoute, $model) }}" 
              method="POST" 
              onsubmit="return confirm('{{ $deleteMessage }}');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm" 
                    title="{{ $deleteTitle }}">
                <i class="fas fa-trash"></i>
                <span class="d-none d-sm-inline ms-1">Delete</span>
            </button>
        </form>
    @endif
</div>
