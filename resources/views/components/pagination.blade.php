@props(['paginator'])

@if ($paginator->hasPages())
    <div class="mt-16 mb-12 flex justify-center">
        {{ $paginator->links() }}
    </div>
@endif
