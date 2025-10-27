<?php

class Student {
    public $name;
    public $age;
    public static $count = 0; 

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
        self::$count++; 
    }

    public function study() {
        echo "$this->name сейчас учится.\n";
    }

    public function sayHello() {
        echo "Привет! Меня зовут $this->name, мне $this->age лет.\n";
    }

    public static function showCount() {
        echo "Создано студентов: " . self::$count . "\n";
    }
}

class Car {
    public $brand;
    public $fuel = 0;
    public static $maxFuel = 50; 

    public function __construct($brand) {
        $this->brand = $brand;
    }

    public function refuel($liters) {
        if ($this->fuel + $liters > self::$maxFuel) {
            $this->fuel = self::$maxFuel;
            echo "Бак переполнен! Установлено максимальное значение.\n";
        } else {
            $this->fuel += $liters;
        }
    }

    public function drive() {
        if ($this->fuel > 0) {
            echo "Машина {$this->brand} поехала!\n";
            $this->fuel -= 5; 
        } else {
            echo "Нет топлива, нужно заправиться!\n";
        }
    }
}


class Television {
    public $brand;
    public $isOn = false;
    public static $maxVolume = 100;

    public function __construct($brand) {
        $this->brand = $brand;
    }

    public function turnOn() {
        $this->isOn = true;
        echo "Телевизор {$this->brand} включен.\n";
    }

    public function turnOff() {
        $this->isOn = false;
        echo "Телевизор {$this->brand} выключен.\n";
    }

    public static function info() {
        echo "Максимальная громкость для всех телевизоров: " . self::$maxVolume . "\n";
    }
}



$student1 = new Student("Иван", 20);
$student1->sayHello();
$student1->study();
Student::showCount();

echo "\n";

$car1 = new Car("Toyota");
$car1->refuel(30);
$car1->drive();
echo "Осталось топлива: {$car1->fuel} литров\n";

echo "\n";

$tv1 = new Television("Samsung");
$tv1->turnOn();
Television::info();
$tv1->turnOff();
