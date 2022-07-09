Vue.component('crystal-floating-modal', {
    props: ['confirm', 'cancel', 'show'],
    template: `
    <div :class="['crystal-floating-modal', show == true ? 'open' : '']">
      <div class="modal-center">
        <div class="modal">
          <slot></slot>
        </div>
      </div>
    </div>
    `,
    methods: {
        getOpenStatus(){
            return this.showMenu;
        },
        loadEmit (emit) {
            console.log(emit)
            this.$emit(emit, this.originalObject)
            this.originalObject.showMenuLateral = false
        }
    },
});