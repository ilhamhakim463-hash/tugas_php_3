<?php
// Definisi class Node
class Node {
    public $data;
    public $next;

    public function __construct($data) {
        $this->data = $data;
        $this->next = null;
    }
}

// Definisi class SingleLinkedList
class SingleLinkedList {
    public $head;

    public function __construct() {
        $this->head = null;
    }

    // Menambah node di akhir list
    public function add($data) {
        $newNode = new Node($data);
        if ($this->head == null) {
            $this->head = $newNode;
        } else {
            $current = $this->head;
            while ($current->next != null) {
                $current = $current->next;
            }
            $current->next = $newNode;
        }
    }

    // Menampilkan seluruh isi linked list
    public function display() {
        $current = $this->head;
        echo "Isi Linked List: ";
        while ($current != null) {
            echo $current->data . " -> ";
            $current = $current->next;
        }
        echo "null<br>";
    }
}

// Membuat linked list dan menambah 3 node
$list = new SingleLinkedList();
$list->add(10);
$list->add(20);
$list->add(30);

// Menampilkan isi linked list
$list->display();
?>
