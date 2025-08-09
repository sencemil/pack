<?php 
$pages = intdiv($this->rec_size , 500);
for($i=1;$i<=$pages;$i++) {
    $a=$i*500;
    echo '<a href="'.URL.'aprocess/update_pages/500:'.($a-500).'">Sayfa '.$i.'</a></br>';
}
if ($a<$this->rec_size) {
    $b=$this->rec_size-$a;
    echo '<a href="'.URL.'aprocess/update_pages/500:'.($this->rec_size-$b).'">Sayfa '.($pages+1).'</a></br>';
}
?>