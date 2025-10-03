<?php
class Form {
    private $action;
    private $submitLabel;
    private $fields = array();

    // Konstruktor
    public function __construct($action, $submitLabel) {
        $this->action = $action;
        $this->submitLabel = $submitLabel;
    }

    // Tambah field input text
    public function addText($name, $label) {
        $this->fields[] = "<label>$label</label><br><input type='text' name='$name' required><br><br>";
    }

    // Tambah field textarea
    public function addTextarea($name, $label) {
        $this->fields[] = "<label>$label</label><br><textarea name='$name'></textarea><br><br>";
    }

    // Tambah dropdown
    public function addDropdown($name, $label, $options) {
        $dropdown = "<label>$label</label><br><select name='$name'>";
        foreach ($options as $opt) {
            $dropdown .= "<option value='$opt'>$opt</option>";
        }
        $dropdown .= "</select><br><br>";
        $this->fields[] = $dropdown;
    }

    // Tambah radio button
    public function addRadio($name, $label, $options) {
        $radio = "<label>$label</label><br>";
        foreach ($options as $opt) {
            $radio .= "<input type='radio' name='$name' value='$opt'> $opt ";
        }
        $radio .= "<br><br>";
        $this->fields[] = $radio;
    }

    // Tambah checkbox
    public function addCheckbox($name, $label, $options) {
        $checkbox = "<label>$label</label><br>";
        foreach ($options as $opt) {
            $checkbox .= "<input type='checkbox' name='{$name}[]' value='$opt'> $opt ";
        }
        $checkbox .= "<br><br>";
        $this->fields[] = $checkbox;
    }

    // Tambah password
    public function addPassword($name, $label) {
        $this->fields[] = "<label>$label</label><br><input type='password' name='$name'><br><br>";
    }

    // Tampilkan form
    public function displayForm() {
        echo "<form method='POST' action='{$this->action}'>";
        foreach ($this->fields as $field) {
            echo $field;
        }
        echo "<input type='submit' value='{$this->submitLabel}'>";
        echo "</form>";
    }
}
?>
