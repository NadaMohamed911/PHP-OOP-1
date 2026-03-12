<?php

class Person{


public $name;
protected $age;


function __construct($name, $age){


$this->name =$name;
$this->age =$age;

}

function displayInfo(){

//echo "the name is {$this->name} and the age is {$this->age} ";


}


function __destruct(){

echo "object is destroyed";



}


}



class Student extends person{

private $studentId;
public $grade;


function __construct($name, $age ,$grade,$studentId){

parent::__construct($name,$age);

$this->studentId =$studentId;

$this->grade =$grade;

}

function printStudent(){

$this->displayInfo();

//echo"age is {$this->studentId} and grad is {$this->grade}";

echo " Name:{$this->name} - Age:{$this->age} - studentId:{$this->studentId} -   grad:{$this->grade} ";

}

}


class Teacher extends Person{

public $subject;

function __construct($name,$age,$subject){


parent::__construct($name,$age);


$this->subject= $subject;

}

function printTeacher(){



$this-> displayInfo();


echo " Name:{$this->name} - Age:{$this->age} - subject: {$this->subject}";


}

}





$student1 = new Student("Nada",19,"A",911);
$student1->printStudent();

echo "<br>";

$teacher1 = new Teacher("Ahmed",40,"Math");
$teacher1->printTeacher();