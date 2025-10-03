<?php
class Form {
    var $fields = array();
    var $action;
    var $submit = "";
    var $jumField = 0;

    function __construct($action, $submit) {
        $this->action = $action;
        $this->submit = $submit;
    }

    function addText($name, $label) {
        $this->fields[$this->jumField] = array(
            'type' => 'text',
            'name' => $name,
            'label' => $label
        );
        $this->jumField++;
    }

    function addPassword($name, $label) {
        $this->fields[$this->jumField] = array(
            'type' => 'password',
            'name' => $name,
            'label' => $label
        );
        $this->jumField++;
    }

    function addTextarea($name, $label) {
        $this->fields[$this->jumField] = array(
            'type' => 'textarea',
            'name' => $name,
            'label' => $label
        );
        $this->jumField++;
    }

    function addRadio($name, $label, $options = array()) {
        $this->fields[$this->jumField] = array(
            'type' => 'radio',
            'name' => $name,
            'label' => $label,
            'options' => $options
        );
        $this->jumField++;
    }

    function addCheckbox($name, $label, $options = array()) {
        $this->fields[$this->jumField] = array(
            'type' => 'checkbox',
            'name' => $name,
            'label' => $label,
            'options' => $options
        );
        $this->jumField++;
    }

    function addDropdown($name, $label, $options = array()) {
        $this->fields[$this->jumField] = array(
            'type' => 'dropdown',
            'name' => $name,
            'label' => $label,
            'options' => $options
        );
        $this->jumField++;
    }

    function displayForm() {
        echo "<form action='".$this->action."' method='post'>";
        echo "<table width='100%' cellpadding='5'>";
        for ($i=0; $i<$this->jumField; $i++) {
            echo "<tr><td align='right'>".$this->fields[$i]['label']."</td><td>";
            switch ($this->fields[$i]['type']) {
                case 'text':
                case 'password':
                    echo "<input type='".$this->fields[$i]['type']."' name='".$this->fields[$i]['name']."'>";
                    break;
                case 'textarea':
                    echo "<textarea name='".$this->fields[$i]['name']."' rows='4' cols='30'></textarea>";
                    break;
                case 'radio':
                    foreach ($this->fields[$i]['options'] as $opt) {
                        echo "<input type='radio' name='".$this->fields[$i]['name']."' value='".$opt."'> ".$opt." ";
                    }
                    break;
                case 'checkbox':
                    foreach ($this->fields[$i]['options'] as $opt) {
                        echo "<input type='checkbox' name='".$this->fields[$i]['name']."[]' value='".$opt."'> ".$opt." ";
                    }
                    break;
                case 'dropdown':
                    echo "<select name='".$this->fields[$i]['name']."'>";
                    foreach ($this->fields[$i]['options'] as $opt) {
                        echo "<option value='".$opt."'>".$opt."</option>";
                    }
                    echo "</select>";
                    break;
            }
            echo "</td></tr>";
        }
        echo "<tr><td></td><td><input type='submit' name='tombol' value='".$this->submit."'></td></tr>";
        echo "</table>";
        echo "</form>";
    }
}
?>
