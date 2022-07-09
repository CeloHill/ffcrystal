Vue.component('crystal-floating-menu', {
    props: ['options', 'originalObject', 'showMenu', 'index'],
    template: `
    <div :class="['crystal-floating-menu', showMenu == true ? 'open' : '']">
      <div class="options" v-for="(option, index2) in options">
        <div class="icone"><i :class="option.icon"></i></div>
        <div class="title" @click.stop="loadEmit(option.emit)">{{ option.title }}</div>
      </div>
    </div>
    `,
    methods: {
        getOpenStatus(){
            return this.showMenu;
        },
        loadEmit (emit) {
            this.$emit(emit, this.originalObject, this.index)
            this.originalObject.showMenuLateral = false
        }
    },
});