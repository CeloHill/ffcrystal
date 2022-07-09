Vue.component('crystal-switch', {
    props: ['textTrue', 'textFalse', 'model', 'disabled', 'prop'],
    template: `
    <div class="crystal-switch">
      <span @click="$emit('changeValue', model ? false : true, prop)" :class="['switch-body', model ? 'state-true' : '']">
        <span class="inner-circle"></span>
      </span>
    </div>
    `
});