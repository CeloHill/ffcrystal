<?php class Solution {

  /**
  * @param Integer[][] $points
  * @return Integer
  */
  function maxPoints($points) {
    //$points[[1,1],[2,2],[3,3]]
    //count($points);
    // foreach($points as $point){
      
    // }

    // print_r($points);
    $max = 0;
    for($i=0; $i < count($points); $i++){
      for($j=($i+1); $j < count($points); $j++){
        $counter = 0;
        print_r($points[$i]);
        print_r($points[$j]);

        foreach($points as $point){
          if($this->checkPointLine($points[$i], $points[$j], $point)){
            $counter++;
          }
        }
        if($max < $counter) {
          $max = $counter;
        }
      }
    }

    return $max;
  }

  function checkPointLine($point_1, $point_2, $point_3) {

  }

}
$teste = [[1,1],[2,2],[3,3]];
$points = new Solution();
$points->maxPoints($teste);