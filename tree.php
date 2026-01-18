<?php
// Definisi class Node
class Node {
    public $data;
    public $left;
    public $right;

    public function __construct($data) {
        $this->data = $data;
        $this->left = null;
        $this->right = null;
    }
}

// Definisi class BinaryTree
class BinaryTree {
    public $root;

    public function __construct() {
        $this->root = null;
    }

    // Menambah root
    public function setRoot($data) {
        $this->root = new Node($data);
    }

    // Menambah child kiri
    public function setLeft($data) {
        if ($this->root != null) {
            $this->root->left = new Node($data);
        }
    }

    // Menambah child kanan
    public function setRight($data) {
        if ($this->root != null) {
            $this->root->right = new Node($data);
        }
    }

    // Menampilkan semua data menggunakan inorder traversal
    public function display($node) {
        if ($node != null) {
            $this->display($node->left);
            echo $node->data . " ";
            $this->display($node->right);
        }
    }

    // Method untuk menampilkan semua data
    public function displayAll() {
        echo "Isi Binary Tree (Inorder): ";
        $this->display($this->root);
        echo "<br>";
    }
}

// Membuat binary tree
$tree = new BinaryTree();
$tree->setRoot(1);  // Root
$tree->setLeft(2);  // Child kiri
$tree->setRight(3); // Child kanan

// Menampilkan semua data
$tree->displayAll();
?>
