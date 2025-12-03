<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$conn = getConnection();

switch($method) {
    case 'GET':
        if(isset($_GET['id'])) {
            $stmt = $conn->prepare("SELECT * FROM kasir_pelanggan WHERE PelangganID = ?");
            $stmt->execute([$_GET['id']]);
            $customer = $stmt->fetch();
            
            if($customer) {
                sendResponse($customer);
            } else {
                sendResponse(['error' => 'Pelanggan tidak ditemukan'], 404);
            }
        } else {
            $stmt = $conn->query("SELECT * FROM kasir_pelanggan ORDER BY NamaPelanggan ASC");
            $customers = $stmt->fetchAll();
            sendResponse($customers);
        }
        break;
        
    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);
        
        $stmt = $conn->prepare(
            "INSERT INTO kasir_pelanggan (NamaPelanggan, Alamat, NomorTelepon) VALUES (?, ?, ?)"
        );
        $stmt->execute([
            $data['NamaPelanggan'],
            $data['Alamat'],
            $data['NomorTelepon']
        ]);
        
        sendResponse([
            'success' => true,
            'id' => $conn->lastInsertId(),
            'message' => 'Pelanggan berhasil ditambahkan'
        ], 201);
        break;
        
    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);
        
        $stmt = $conn->prepare(
            "UPDATE kasir_pelanggan SET NamaPelanggan = ?, Alamat = ?, NomorTelepon = ? WHERE PelangganID = ?"
        );
        $stmt->execute([
            $data['NamaPelanggan'],
            $data['Alamat'],
            $data['NomorTelepon'],
            $data['PelangganID']
        ]);
        
        sendResponse([
            'success' => true,
            'message' => 'Pelanggan berhasil diupdate'
        ]);
        break;
        
    case 'DELETE':
        $data = json_decode(file_get_contents('php://input'), true);
        
        $stmt = $conn->prepare("DELETE FROM kasir_pelanggan WHERE PelangganID = ?");
        $stmt->execute([$data['PelangganID']]);
        
        sendResponse([
            'success' => true,
            'message' => 'Pelanggan berhasil dihapus'
        ]);
        break;
}
?>