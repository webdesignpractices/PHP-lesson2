<?php
class Employee {
    public $name;
    public $hourlyWage;

    public function __construct($name,$hourlyWage){
        $this->name = $name;
        $this->hourlyWage = $hourlyWage;
    }

    public function getPay($hours){
        return $hours * $this->hourlyWage;
    }
}
class Payroll {
    private $items = [];

    public function addEmployee($employee){
        $this->items[] = $employee;
    }

    public function calculateTotal($hours){
        $total = 0;
            foreach($this->items as $item){
            
            $subtotal = $item->getPay($hours);
            $total += $subtotal;
        }
        return $total;
    }       

}

$emp = new Payroll();

$emp->addEmployee(new Employee('田中',1600));
$emp->addEmployee(new Employee('佐藤',1300));
$emp->addEmployee(new Employee('鈴木',1800));

$total = $emp->calculateTotal(160);

echo "給与合計:".number_format($total)."円" .PHP_EOL;