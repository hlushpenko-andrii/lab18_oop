<?php
// Клас сторінки результатів пошуку по сайту (Рисунок 21 методички)
require_once "shablon_class.php";

class SearchContent extends Modules {

	private $words;

	public function __construct($db) {
		parent::__construct($db);
		$this->words = (isset($this->data["words"])) ? $this->data["words"] : "";
	}

	protected function getTitle() {
		return "Результати пошуку: ".$this->words;
	}

	protected function getDescription() {
		return $this->words;
	}

	protected function getKeyWords() {
		return mb_strtolower($this->words);
	}

	protected function getMiddle() {
		$results = $this->article->searchArticles($this->words);
		if ($results === false) return $this->getTemplate("search_notfound");
		$text = "";
		for ($i = 0; $i < count($results); $i++) {
			$str["link"] = $this->config->address."?view=article&id=".$results[$i]["id"];
			$str["title"] = $results[$i]["title"];
			$text .= $this->getReplaceTemplate($str, "search_item");
		}
		$new_sr["search_item"] = $text;
		$new_sr["words"] = $this->words;
		return $this->getReplaceTemplate($new_sr, "search_result");
	}
}
?>
