<?php
// Клас роботи з розділами бази даних (Рисунок 6 методички)
require_once "global_class.php";

class Section extends GlobalClass {
	public function __construct($db) {
		parent::__construct("sections", $db);
	}
}
?>
