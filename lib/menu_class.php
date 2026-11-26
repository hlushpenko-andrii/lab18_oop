<?php
// Клас обробки пунктів меню (Рисунок 9 методички)
require_once "global_class.php";

class Menu extends GlobalClass {
	public function __construct($db) {
		parent::__construct("menu", $db);
	}
}
?>
