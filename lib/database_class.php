<?php
// Клас для роботи з базою даних.
// У методичці використовувалися функції mysql_*, які видалені у PHP 7+,
// тому тут сучасний аналог - MySQLi. Всі назви методів збережені.
require_once "config_class.php";

class Database {
	private $mysqli; // об'єкт з'єднання з MySQL
	private $config; // об'єкт класу Config

	public function __construct() {
		$this->config = new Config();
		$this->mysqli = new mysqli(
			$this->config->host,
			$this->config->user,
			$this->config->password,
			$this->config->db
		);
		if ($this->mysqli->connect_error) {
			exit("Помилка підключення до бази даних: " . $this->mysqli->connect_error);
		}
		$this->mysqli->set_charset("utf8mb4");
	}

	// Виконання довільного SQL-запиту
	private function query($query) {
		$result = $this->mysqli->query($query);
		if (!$result) {
			exit("Помилка SQL-запиту: " . $this->mysqli->error . " (" . $query . ")");
		}
		return $result;
	}

	// Універсальний SELECT: будує запит з полів $fields, умови $where, сортування $order
	public function select($table_name, $fields, $where = "", $order = "", $up = true, $limit = "") {
		$query = "SELECT ";
		$i = 0;
		foreach ($fields as $field) {
			if ($i > 0) $query .= ", ";
			$query .= $field;
			$i++;
		}
		$query .= " FROM " . $this->config->db_prefix . $table_name;
		if ($where != "") $query .= " WHERE " . $where;
		if ($order != "") $query .= " ORDER BY " . $order . ($up ? " ASC" : " DESC");
		if ($limit != "") $query .= " LIMIT " . $limit;
		$result = $this->query($query);
		$data = array();
		while ($row = $result->fetch_assoc()) $data[] = $row;
		$result->free();
		return $data;
	}

	// INSERT нового запису: $new_values - асоціативний масив "поле" => "значення"
	public function insert($table_name, $new_values) {
		$fields = "";
		$values = "";
		$i = 0;
		foreach ($new_values as $field => $value) {
			if ($i > 0) {
				$fields .= ", ";
				$values .= ", ";
			}
			$fields .= "`" . $field . "`";
			$values .= "'" . addslashes($value) . "'";
			$i++;
		}
		return $this->query("INSERT INTO " . $this->config->db_prefix . $table_name . " (" . $fields . ") VALUES (" . $values . ")");
	}

	// UPDATE за довільною умовою
	public function update($table_name, $upd_fields, $where) {
		$query = "UPDATE " . $this->config->db_prefix . $table_name . " SET ";
		$i = 0;
		foreach ($upd_fields as $field => $value) {
			if ($i > 0) $query .= ", ";
			$query .= "`" . $field . "` = '" . addslashes($value) . "'";
			$i++;
		}
		$query .= " WHERE " . $where;
		return $this->query($query);
	}

	// UPDATE запису за ідентифікатором id
	public function updateOnID($table_name, $id, $upd_fields) {
		if (!$this->existsID($table_name, $id)) return false;
		return $this->update($table_name, $upd_fields, "`id` = '" . (int)$id . "'");
	}

	// DELETE за довільною умовою
	public function delete($table_name, $where) {
		return $this->query("DELETE FROM " . $this->config->db_prefix . $table_name . " WHERE " . $where);
	}

	// Видалення всіх записів таблиці
	public function deleteAll($table_name) {
		return $this->query("TRUNCATE TABLE " . $this->config->db_prefix . $table_name);
	}

	// Видалення запису таблиці по його ID
	public function deleteOnID($table_name, $id) {
		if (!$this->existsID($table_name, $id)) return false;
		return $this->delete($table_name, "`id` = '" . (int)$id . "'");
	}

	// Вибірка поля по його унікальному ідентифікатору: getField($table, $field_out, $field_in, $value_in)
	public function getField($table_name, $field_out, $field_in, $value_in) {
		$data = $this->select($table_name, array($field_out), "`" . $field_in . "` = '" . addslashes($value_in) . "' LIMIT 1");
		if (count($data) == 0) return false;
		return $data[0][$field_out];
	}

	// Вибірка поля по ідентифікатору id
	public function getFieldOnID($table_name, $id, $field) {
		if (!$this->existsID($table_name, $id)) return false;
		return $this->getField($table_name, $field, "id", $id);
	}

	// Встановлення значення поля по ідентифікатору id
	public function setFieldOnID($table_name, $id, $field, $value) {
		if (!$this->existsID($table_name, $id)) return false;
		return $this->updateOnID($table_name, $id, array($field => $value));
	}

	// Отримання цілого запису таблиці по id
	public function getElementOnID($table_name, $id) {
		if (!$this->existsID($table_name, $id)) return false;
		$data = $this->select($table_name, array("*"), "`id` = '" . (int)$id . "'");
		return $data[0];
	}

	// Отримання всіх записів із таблиці (з сортуванням по полю $order)
	public function getAll($table_name, $order = "", $up = true) {
		return $this->select($table_name, array("*"), "", $order, $up);
	}

	// Отримання всіх записів по відповідному полю із заданим значенням
	public function getAllOnField($table_name, $field, $value, $order, $up) {
		return $this->select($table_name, array("*"), "`" . $field . "` = '" . addslashes($value) . "'", $order, $up);
	}

	// Виведення числа випадкових елементів ($count штук)
	public function getRandomElements($table_name, $count) {
		return $this->select($table_name, array("*"), "", "RAND()", true, (int)$count);
	}

	// Отримання ID останнього вставленого запису
	public function getLastID($table_name) {
		$data = $this->select($table_name, array("MAX(`id`)"));
		return $data[0]["MAX(`id`)"];
	}

	// Повернення кількості елементів таблиці
	public function getCount($table_name) {
		$data = $this->select($table_name, array("COUNT(`id`)"));
		return $data[0]["COUNT(`id`)"];
	}

	// Перевірка існування поля із заданим значенням
	public function isExists($table_name, $field, $value) {
		$data = $this->select($table_name, array("id"), "`" . $field . "` = '" . addslashes($value) . "'");
		return (count($data) != 0);
	}

	// Перевірка коректності та наявності ідентифікатора в таблиці
	public function existsID($table_name, $id) {
		if (!is_numeric($id)) return false;
		if ((int)$id <= 0) return false;
		$data = $this->select($table_name, array("id"), "`id` = '" . (int)$id . "'");
		return (count($data) != 0);
	}

	// Реалізація пошуку інформації в базі даних (Рисунок 24 методички)
	public function search($table_name, $words, $fields) {
		$words = mb_strtolower($words);          // приводимо запит до нижнього регістру
		$words = trim($words);                    // прибираємо зайві пробіли по краях
		$words = quotemeta($words);               // екрануємо спецсимволи регулярних виразів
		if ($words == "") return false;
		$where = "";
		$arraywords = explode(" ", $words);
		$logic = " OR";                           // логіка пошуку: "АБО" за всіма полями
		foreach ($arraywords as $key => $value) {
			if (isset($arraywords[$key - 1])) $where .= $logic;
			for ($i = 0; $i < count($fields); $i++) {
				$where .= " `" . $fields[$i] . "` LIKE '%" . addslashes($value) . "%'";
				if (($i + 1) != count($fields)) $where .= " OR";
			}
		}
		$results = $this->select($table_name, array("*"), $where);
		if (!$results) return false;
		$k = 0;
		$data = array();
		for ($i = 0; $i < count($results); $i++) {
			for ($j = 0; $j < count($fields); $j++) {
				$results[$i][$fields[$j]] = mb_strtolower(strip_tags($results[$i][$fields[$j]]));
			}
			$data[$k] = $results[$i];
			$data[$k]["relevant"] = $this->getRelevantForSearch($results[$i], $fields, $words);
			$k++;
		}
		$data = $this->orderResultSearch($data, "relevant");
		return $data;
	}

	// підрахунок релевантності: скільки разів слова запиту зустрічаються у полях запису
	private function getRelevantForSearch($result, $fields, $words) {
		$relevant = 0;
		$arraywords = explode(" ", $words);
		for ($i = 0; $i < count($fields); $i++) {
			for ($j = 0; $j < count($arraywords); $j++) {
				$relevant += substr_count($result[$fields[$i]], $arraywords[$j]);
			}
		}
		return $relevant;
	}

	// сортування результатів пошуку за спаданням релевантності (сорт. обміном)
	private function orderResultSearch($data, $order) {
		for ($i = 0; $i < count($data) - 1; $i++) {
			$k = $i;
			for ($j = $i + 1; $j < count($data); $j++) {
				if ($data[$j][$order] > $data[$k][$order]) $k = $j;
			}
			$temp = $data[$k];
			$data[$k] = $data[$i];
			$data[$i] = $temp;
		}
		return $data;
	}

	// створюємо функцію, що здійснює закриття бази даних (деструктор)
	public function __destruct() {
		if ($this->mysqli) $this->mysqli->close();
	}
}
?>
