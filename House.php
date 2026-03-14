<?php

class House{

public $name;
public $price;
public $address;
public $phone;
public $image;
public $bedrooms;
public $bathrooms;

public function __construct($name,$price,$address,$phone,$image,$bedrooms,$bathrooms){

$this->name = $name;
$this->price = $price;
$this->address = $address;
$this->phone = $phone;
$this->image = $image;
$this->bedrooms = $bedrooms;
$this->bathrooms = $bathrooms;

}

}

?>