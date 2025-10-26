<?php

class Device {
    protected string $brand;
    protected string $model;
    protected int $price;

    public function __construct(string $brand , string $model , int $price)
    {
        $this->brand = $brand;
        $this->model = $model;
        $this->price = $price;
    }

    public function get_Summary() {
        return $this->brand . " " . $this->model . " " . $this->price;
    }
}

class Phone extends Device {
    public int $simCount;
    
    public function __construct(string $brand , string $model , int $price , int $simCount)
    {
        parent::__construct($brand , $model , $price ,);
        $this->simCount = $simCount;
    }

    public function get_Summary() {
        return " PHONE: " . $this->brand . " MODEL :" . $this->model . " PRICE :" . $this->price ;
    }
}
$phone1 = new Phone(" IPHONE", " 17  ",300000000  , 2);
$phone2 = new phone("SAMSUNG" , "S24ULTRA",70000000 , 2);

echo $phone1->get_Summary();
echo "<br>";
echo $phone2->get_Summary();
?>
