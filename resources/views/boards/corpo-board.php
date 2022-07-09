<script src="<?=$this->getSite('url')?>resources/js/components/forms/comment/form-comment.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
<script src="<?=$this->getSite('url')?>resources/js/components/boards/board-body.js<?php if($_SERVER['HTTP_HOST'] == 'localhost'){echo '?v=' . rand(0, 999999);}else{echo '?v=' . CGV; }?>"></script>
<div id="crystalBoard">
  <crystal-board :area="<?=(empty($area) ? 0 : $area)?>" :board="<?=(empty($board) ? '0' : $board)?>" site_url="<?=$this->getSite('url')?>" :user_id="'<?=(isset($_SESSION['users_id']) ? $_SESSION['users_id'] : '')?>'" :user_avatar="'<?=(isset($_SESSION['avatar']) ? $_SESSION['avatar'] : '')?>'"></crystal-board>
</div>
<script>
  docReady(function(event) {
    var crystalBoard = new Vue({
      el: '#crystalBoard'
    })
  })
</script>