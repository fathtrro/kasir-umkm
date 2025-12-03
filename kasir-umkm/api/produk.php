<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$conn = getConnection();

switch($method) {
    case 'GET':
        if(isset($_GET['id'])) {
            // Get single product
            $stmt = $conn->prepare("SELECT * FROM kasir_produk WHERE ProdukID = ?");
            $stmt->execute([$_GET['id']]);
            $product = $stmt->fetch();
            
            if($product) {
                sendResponse($product);
            } else {
                sendResponse(['error' => 'Produk tidak ditemukan'], 404);
            }
        } else {
            // Get all products
            $stmt = $conn->query("SELECT * FROM kasir_produk ORDER BY NamaProduk ASC");
            $products = $stmt->fetchAll();
            sendResponse($products);
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        
        $stmt = $conn->prepare(
            "INSERT INTO kasir_produk (NamaProduk, Harga, Stok) VALUES (?, ?, ?)"
        );
        $stmt->execute([
            $data['NamaProduk'],
            $data['Harga'],
            $data['Stok']
        ]);
        
        sendResponse([
            'success' => true,
            'id' => $conn->lastInsertId(),
            'message' => 'Produk berhasil ditambahkan'
        ], 201);
        break;
        
    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        
        $stmt = $conn->prepare(
            "UPDATE kasir_produk SET NamaProduk = ?, Harga = ?, Stok = ? WHERE ProdukID = ?"
        );
        $stmt->execute([
            $data['NamaProduk'],
            $data['Harga'],
            $data['Stok'],
            $data['ProdukID']
        ]);
        
        sendResponse([
            'success' => true,
            'message' => 'Produk berhasil diupdate'
        ]);
        break;
        
    case 'DELETE':
        $data = json_decode(file_get_contents('php://input'), true);
        
        $stmt = $conn->prepare("DELETE FROM kasir_produk WHERE ProdukID = ?");
        $stmt->execute([$data['ProdukID']]);
        
        sendResponse([
            'success' => true,
            'message' => 'Produk berhasil dihapus'
        ]);
        break;
}
?>