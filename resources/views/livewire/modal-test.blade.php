<div x-data="{
        // 1. Estados de visibilidad de los modales
    open: false,
    open2: false,
    open3: false,

    // 2. Pila para controlar el orden de apertura/cierre
    modalStack: [],

    // 3. Función para abrir un modal
    openModal(modalName) {

        // Si la pila no está vacía (length > 0), cerramos el modal actual en la cima
        if (this.modalStack.length > 0) {
            const lastModalName = this.modalStack[this.modalStack.length - 1]; // Obtiene el último nombre
            this[lastModalName] = false; // Cierra el modal anterior
        }

        // Agrega el nuevo modal a la pila (push es el correcto en JS)
        this.modalStack.push(modalName);

        // Abre el nuevo modal
        this[modalName] = true;
    },

    // 4. Función para cerrar el modal actual
    popModal() {
        // Verifica si la pila no está vacía
        if (this.modalStack.length > 0) {
            console.log('Cerrando modal...');

            // Cierra el modal que está en la cima de la pila (o el pasado por argumento)
            const modalToClose = this.modalStack[this.modalStack.length - 1];

            this[modalToClose] = false; // Establece el estado a false

            // Elimina el modal de la pila
            const index = this.modalStack.indexOf(modalToClose);
            if (index > -1) {
                this.modalStack.splice(index, 1); // Quita el modal de la pila
            }

            const modalToOpen = this.modalStack[this.modalStack.length - 1];

            this[modalToOpen] = true
            // Opcional: Si quedan modales, re-abre el anterior (para manejo de anidados)
            // Aquí puedes agregar lógica para reabrir el anterior, si fuera necesario
        }
    }
 }"
     x-on:open-modal.window="openModal($event.detail.modalName || {})"
>
    <button type="button" class="btn btn-primary" wire:click="openModal()">
        Abrir Modal con Alpine
    </button>

    <x-modal :modal-name="'open'" :next-modal="'open2'">
        <p>1</p>
    </x-modal>
    <x-modal :modal-name="'open2'" :next-modal="'open3'">
        <p>2</p>
    </x-modal>
    <x-modal :modal-name="'open3'">
        <p>3</p>
    </x-modal>

{{--    <div class="modal fade" style="background-color: rgba(0,0,0,0.5)" id="exampleModal" tabindex="-1" role="dialog"--}}
{{--         aria-labelledby="exampleModalLabel" x-show="open3"--}}
{{--         x-bind:class="{ 'show d-block': open3 }"--}}
{{--         @click.self="open3 = false"  x-cloak>--}}
{{--        <div class="modal-dialog" role="document">--}}
{{--            <div class="modal-content">--}}
{{--                <div class="modal-header">--}}
{{--                    <h5 class="modal-title" id="exampleModalLabel">Título Modal</h5>--}}
{{--                    <button type="button" class="close" aria-label="Close" @click="popModal()">--}}
{{--                        <span aria-hidden="true">&times;</span>--}}
{{--                    </button>--}}
{{--                </div>--}}
{{--                <div class="modal-body">--}}
{{--                    ...--}}
{{--                </div>--}}
{{--                <div class="modal-footer">--}}
{{--                    <button type="button" class="btn btn-secondary" @click="closeModal()">Cerrar</button>--}}

{{--                </div>--}}
{{--            </div>--}}
{{--        </div>--}}
{{--    </div>--}}

</div>
