<?php

class Company{
    public $name;
    public $location;
    public $tot_employees;
    public static $avg_salary = 1500;
    public static $total = 0;

    public function __construct($_name , $_sede , $_dipendenti)
    {
        $this->name = $_name;
        $this->location = $_sede;
        $this->tot_employees = $_dipendenti;
        
    }

    public function checkIfGreater($int1, $int2){ 
        if ($int1 > $int2){;
        return true;
    }
    return false;
    }

    public function printCheckEmployess($num = 0){
        if ($this->checkIfGreater($this->tot_employees , $num)){
            echo "L'azienda $this->name con sede in $this->location ha ben $this->tot_employees dipendenti";
        } else {
            echo "L'azienda $this->name con sede in $this->location non ha abbastanza dipendenti";
    

        }
    }
    public function calculateAnnualCost($int){
        return $this->tot_employees * (self::$avg_salary * $int);
    }
    public function printCalculateCost($month = 12 ){
        echo "=====> $this->name <=====\n";
        echo " Il costo annuale dell'ufficio $this->name e di ".$this->calculateAnnualCost($month) ." euro\n";
    }

    public function calculateProgessiveCost($month = 12){
        return self::$total+= $this->calculateAnnualCost($month);

    }
    public static function printCalculateTotal(){
        echo "La holding ha una previsone di spesa pari a: ".self::$total ."euro\n";
    }
}

$company1 = new Company ('Aulab' , 'Italia' , 50);

$company2 = new Company ('Ford' , 'America' , 0);

$company3 = new Company ('Ferrari' , 'Italia' , 30);

$company4 = new Company ('Amazon' , 'Giappone' , 100);

$company5 = new Company ('Coca-Cola' , 'Italia' , 60);


$companies = [$company1, $company2, $company3, $company4, $company5];

foreach ($companies as $company){
    $company->printCheckEmployess();
    $company->printCalculateCost();
    $company->calculateProgessiveCost();
}

Company::printCalculateTotal();
