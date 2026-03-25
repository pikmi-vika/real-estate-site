<?php

class ContactInformation {
    public $name;
    public $email;
    public $birthDate;
    public $message;

    public function __construct($name, $email, $birthDate, $message) {
        $this->name = $name;
        $this->email = $email;
        $this->birthDate = $birthDate;
        $this->message = $message;
    }

    public function toHtmlTable() {
        return "
        <table border='1' cellpadding='8' cellspacing='0'>
            <tr>
                <th>Поле</th>
                <th>Значення</th>
            </tr>
            <tr>
                <td>Ім'я</td>
                <td>{$this->name}</td>
            </tr>
            <tr>
                <td>Email</td>
                <td>{$this->email}</td>
            </tr>
            <tr>
                <td>Дата народження</td>
                <td>{$this->birthDate}</td>
            </tr>
            <tr>
                <td>Повідомлення</td>
                <td>{$this->message}</td>
            </tr>
        </table>
        ";
    }
}

?>