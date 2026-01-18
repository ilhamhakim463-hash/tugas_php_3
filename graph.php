<?php
// Definisi class Graph menggunakan adjacency list
class Graph {
    private $adjList;

    public function __construct() {
        $this->adjList = array();
    }

    // Menambah node
    public function addNode($node) {
        if (!isset($this->adjList[$node])) {
            $this->adjList[$node] = array();
        }
    }

    // Menambah edge antara dua node
    public function addEdge($node1, $node2) {
        $this->addNode($node1);
        $this->addNode($node2);
        if (!in_array($node2, $this->adjList[$node1])) {
            array_push($this->adjList[$node1], $node2);
        }
    }

    // Menampilkan hubungan antar node
    public function display() {
        echo "Hubungan antar node:<br>";
        foreach ($this->adjList as $node => $neighbors) {
            echo $node . " -> " . implode(", ", $neighbors) . "<br>";
        }
    }
}

// Membuat graph
$graph = new Graph();
$graph->addNode('A');
$graph->addNode('B');
$graph->addNode('C');

// A terhubung ke B dan C
$graph->addEdge('A', 'B');
$graph->addEdge('A', 'C');

// Menampilkan hubungan antar node
$graph->display();
?>
