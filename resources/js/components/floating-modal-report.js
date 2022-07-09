Vue.component('crystal-floating-modal-report', {
    props: ['showReport', 'area', 'id', 'author', 'reported', 'originalObject', 'index'],
    template: `
    <div :class="['crystal-floating-modal-report']" v-if="showReport">
      <div :class="['crystal-floating-modal', 'open']">
        <div class="modal-center">
          <div class="modal">
            <div class="slot-inside" style="width:450px">
              <h3>O que aconteceu?</h3>
              <p>Escolha a opção que melhor descreve a o tipo de denúncia a ser feita.</p>
              <div class="line-buttons">
                <span class="bt confirm" @click="sendReport" style="width:100%; margin-bottom:10px">Conteúdo racista</span>
              </div>
              <div class="line-buttons">                
                <span class="bt confirm" @click="sendReport" style="width:100%; margin-bottom:10px">Conteúdo enganoso</span>
              </div>
              <div class="line-buttons">                
                <span class="bt confirm" @click="sendReport" style="width:100%; margin-bottom:10px">Conteúdo suspeito ou spam</span>
              </div>
              <div class="line-buttons">                
                <span class="bt confirm" @click="sendReport" style="width:100%; margin-bottom:10px">Alto risco de se lesionar ou levar ao suicídio</span>
              </div>
              <div class="line-buttons">                
                <span class="bt" @click="$emit('close', originalObject, index)" style="width:100%; margin-bottom:10px">Cancelar</span>
              </div>
            </div>
          </div>
        </div>            
      </div>
    </div>
    `,
    methods: {
      sendReport () {
        this.$emit('close', originalObject, index)
      },
      closeModalReport () {
        this.showReport = false
      }
    },
});