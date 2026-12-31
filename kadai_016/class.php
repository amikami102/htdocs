<?php
class Food {
    private string $name;
    private int $price;

    public function set_properties(string $name, int $price) {
        $this->name = $name;
        $this->price = $price;
    }
    public function show_price() {
        echo $this->price;
    }
}

class Animal {
    private string $name;
    private int $height;
    private int $weight;
    
    public function set_properties(string $name, int $height, int $weight) {
        $this->name = $name;
        $this->height = $height;
        $this->weight = $weight;
    }
    
    public function show_height() {
        echo $this->height;
    }
}

$potato = new Food();
$potato->set_properties('potato', 250);
$dog = new Animal();
$dog->set_properties('dog', 60, 5000);
print_r($potato);
print_r($dog);
$potato->show_price();
echo '<br>';
$dog->show_height();
?>