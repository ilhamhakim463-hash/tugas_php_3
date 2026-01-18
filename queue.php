<?php
// Definisi class Queue
class Queue {
    private $queue;

    public function __construct() {
        $this->queue = array();
    }

    // Menambah data ke queue (enqueue)
    public function enqueue($data) {
        array_push($this->queue, $data);
    }

    // Menghapus data paling depan dari queue (dequeue)
    public function dequeue() {
        if (!$this->isEmpty()) {
            return array_shift($this->queue);
        }
        return null;
    }

    // Mengecek apakah queue kosong
    public function isEmpty() {
        return empty($this->queue);
    }

    // Menampilkan isi queue
    public function display() {
        echo "Isi Queue: ";
        if ($this->isEmpty()) {
            echo "Queue kosong<br>";
        } else {
            echo implode(" <- ", $this->queue) . "<br>";
        }
    }
}

// Membuat queue dan menambah data A, B, C
$queue = new Queue();
$queue->enqueue('A');
$queue->enqueue('B');
$queue->enqueue('C');

// Menghapus 1 data paling depan (A)
$removed = $queue->dequeue();
echo "Data yang dihapus: " . $removed . "<br>";

// Menampilkan isi queue
$queue->display();
?>
