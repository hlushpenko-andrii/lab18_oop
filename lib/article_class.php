<?php
// Клас роботи зі статтями бази даних (Рисунок 22 методички)
require_once "global_class.php";

class Article extends GlobalClass {

	public function __construct($db) {
		parent::__construct("articles", $db);
	}

	// отримати всі статті, відсортовані за датою (спочатку нові)
	public function getAllSortDate() {
		return $this->getAll("date", false);
	}

	// отримати всі статті конкретного розділу, відсортовані за датою
	public function getAllOnSectionID($section_id) {
		return $this->getAllOnField("section_id", $section_id, "date", false);
	}

	// процедура пошуку інформації по заголовку статті та її тексту (Рисунок 22)
	public function searchArticles($words) {
		return $this->search($words, array("title", "full_text"));
	}
}
?>
