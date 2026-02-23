<?php

class Company
{
	public string $name;
	public string $location;
	public int $tot_employees;

	public const COST_PER_EMPLOYEE = 30000;

	public function __construct(string $name, string $location, int $tot_employees = 0)
	{
		$this->name = $name;
		$this->location = $location;
		$this->tot_employees = $tot_employees;
	}

	public function printOfficeInfo(): void
	{
		if ($this->tot_employees > 0) {
			echo "L'ufficio {$this->name} con sede in {$this->location} ha ben {$this->tot_employees} dipendenti" . PHP_EOL;
			return;
		}

		echo "L'ufficio {$this->name} con sede in {$this->location} non ha dipendenti" . PHP_EOL;
	}

	public function getAnnualExpense(): float
	{
		return $this->tot_employees * self::COST_PER_EMPLOYEE;
	}

	public function printAnnualExpense(): void
	{
		$annualExpense = $this->getAnnualExpense();
		echo "Spesa annuale {$this->name}: {$annualExpense} euro" . PHP_EOL;
	}

	public static function calculateTotalExpenses(array $companies): float
	{
		$total = 0;

		foreach ($companies as $company) {
			if ($company instanceof self) {
				$total += $company->getAnnualExpense();
			}
		}

		return $total;
	}

	public static function printTotalExpenses(array $companies): void
	{
		$total = self::calculateTotalExpenses($companies);
		echo "Spesa annuale totale di tutte le aziende: {$total} euro" . PHP_EOL;
	}
}

$companies = [
	new Company('Aulab', 'Italia', 50),
	new Company('TechNova', 'Germania', 120),
	new Company('CodeWorks', 'Spagna', 0),
	new Company('ByteForge', 'Francia', 35),
	new Company('CloudNest', 'USA', 200),
];

foreach ($companies as $company) {
	$company->printOfficeInfo();
	$company->printAnnualExpense();
	echo PHP_EOL;
}

Company::printTotalExpenses($companies);
