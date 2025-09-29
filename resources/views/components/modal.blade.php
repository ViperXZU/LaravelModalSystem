@props([
    'modalName' => 'modalSinNombre',
    'nextModal' => null,
    'title' => 'Titulo',
])

<div class="modal fade" style="background-color: rgba(0,0,0,0.5)" id="exampleModal" tabindex="-1" role="dialog"
     aria-labelledby="exampleModalLabel" x-show="{{ $modalName }}"
     x-bind:class="{ 'show d-block': {{ $modalName}} }"
     @click.self="{{ $modalName }} = false"  x-cloak>
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">{{ $title }}</h5>
                <button type="button" class="close" aria-label="Close" @click="popModal()">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                {{ $slot }}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" @click="popModal()">Cerrar</button>
                @if( $nextModal )
                <button type="button" class="btn btn-primary" @click="openModal('{{ $nextModal }}')">Siguiente Modal</button>
                @endif
            </div>
        </div>
    </div>
</div>
