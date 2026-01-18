<?php
// Definisi class Stack
class Stack {
    private $stack;

    public function __construct() {
        $this->stack = array();
    }

    // Menambah data ke stack (push)
    public function push($data) {
        array_push($this->stack, $data);
    }

    // Menghapus data teratas dari stack (pop)
    public function pop() {
        if (!$this->isEmpty()) {
            return array_pop($this->stack);
        }
        return null;
    }

    // Mengecek apakah stack kosong
    public function isEmpty() {
        return empty($this->stack);
    }

    // Menampilkan isi stack
    public function display() {
        echo "Isi Stack: ";
        if ($this->isEmpty()) {
            echo "Stack kosong<br>";
        } else {
            echo implode(" -> ", $this->stack) . "<br>";
        }
    }
}

// Membuat stack dan menambah data 10, 20, 30
$stack = new Stack();
$stack->push(10);
$stack->push(20);
$stack->push(30);

// Menghapus 1 data teratas (30)
$removed = $stack->pop();
echo "Data yang dihapus: " . $removed . "<br>";

// Menampilkan isi stack
$stack->display();
?>
