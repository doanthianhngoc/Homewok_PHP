<?php
class Xe {
    public string $ten;
    public int $tocdo;
    
    public function chay():void{
    echo "Xe $this->ten đang chạy với tốc độ $this->tocdo km/h";

    }
}
$xe1=new Xe();
$xe1->ten="Toyota";
$xe1->tocdo=120;
$xe1->chay();
?>